<?php

namespace App\Livewire;

use App\Models\Event;
use App\Models\EventParticipant;
use App\Models\Social;
use App\Services\EventPaymentService;
use App\Services\FlexPayService;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;
use Livewire\Attributes\Locked;
use Livewire\Attributes\Title;
use Livewire\Attributes\Validate;
use Livewire\Component;

#[Title('Événement - U.PA.C')]
class EventDetailsPage extends Component
{
    use \App\Livewire\Concerns\WithUpacAlerts;

    #[Locked]
    public string $slug;

    // Formulaire d'inscription
    #[Validate('required|string|max:255')]
    public $first_name;

    #[Validate('required|string|max:255')]
    public $last_name;

    #[Validate('required|email|max:255')]
    public $email;

    #[Validate('required|string|min:9|max:20')]
    public $phone;

    #[Validate('required|in:mobile_money,card')]
    public $payment_method = 'mobile_money';

    #[Validate('accepted')]
    public $terms = false;

    /** Référence d'une inscription payante en attente de validation Mobile Money. */
    #[Locked]
    public ?string $pendingReference = null;

    #[Locked]
    public int $pollCount = 0;

    /** Référence de l'inscription confirmée (affiche l'écran de succès). */
    #[Locked]
    public ?string $confirmedReference = null;

    /** Nombre de vérifications automatiques (toutes les 10 s) avant d'arrêter d'attendre : ~3 min. */
    protected const MAX_POLLS = 18;

    public function mount(string $slug): void
    {
        $this->slug = $slug;
        $event = $this->event();

        // Compteur de vues : une fois par session
        $viewedKey = 'event_viewed_' . $event->id;
        if (! session()->has($viewedKey)) {
            $event->increment('views_count');
            session()->put($viewedKey, true);
        }

        // Retour depuis la page de paiement par carte FlexPay
        $reference = request()->query('ref');
        $retour = request()->query('retour');
        if ($reference && $retour) {
            $this->handleCardReturn($event, $reference, $retour);
        }
    }

    protected function event(): Event
    {
        return Event::published()->where('slug', $this->slug)->firstOrFail();
    }

    protected function handleCardReturn(Event $event, string $reference, string $retour): void
    {
        $participant = $event->participants()->where('reference', $reference)->first();
        if (! $participant) {
            return;
        }

        if ($retour === 'cancel') {
            $this->livewireAlert()->title('Le paiement a été annulé.')->text('Vous pouvez réessayer quand vous le souhaitez.')->warning()->show();

            return;
        }

        $status = app(EventPaymentService::class)->sync($participant);

        if ($status === 'paid') {
            $this->confirmedReference = $participant->reference;
            $this->alertRegistered($event, $participant->reference, true);
        } elseif ($status === 'failed' || $retour === 'decline') {
            $this->livewireAlert()->title('Le paiement a échoué.')->text('Veuillez réessayer ou choisir un autre moyen de paiement.')->error()->show();
        } else {
            // Paiement accepté côté banque mais pas encore confirmé par FlexPay : on continue de vérifier
            $this->pendingReference = $participant->reference;
        }
    }

    public function register(FlexPayService $flexPay, EventPaymentService $eventPayment)
    {
        $event = $this->event();

        // Le moyen de paiement n'est demandé que pour les événements payants
        if ($event->isFree()) {
            $this->payment_method = 'mobile_money';
        }

        $this->validate();

        if (! $event->canRegister()) {
            $this->livewireAlert()->title('Les inscriptions pour cet événement sont fermées.')->error()->show();

            return;
        }

        $existing = $event->participants()->where('email', $this->email)->first();
        if ($existing && $existing->isConfirmed()) {
            $this->addError('email', 'Cet email est déjà inscrit à cet événement.');

            return;
        }

        $data = [
            'reference' => EventParticipant::generateReference(),
            'first_name' => $this->first_name,
            'last_name' => $this->last_name,
            'email' => $this->email,
            'phone' => $this->phone,
            'status' => 'registered',
            'order_number' => null,
            'amount_paid' => null,
            'paid_at' => null,
        ];

        // --- Événement gratuit : inscription immédiate ---
        if ($event->isFree()) {
            $participant = $this->saveParticipant($event, $existing, $data + [
                'payment_status' => 'free',
                'payment_method' => null,
            ]);
            $eventPayment->sendConfirmation($participant);
            $this->confirmedReference = $participant->reference;
            $this->resetForm();
            $this->alertRegistered($event, $participant->reference, false);

            return;
        }

        // --- Événement payant : paiement FlexPay ---
        if (! $flexPay->isConfigured()) {
            $this->livewireAlert()->title('Le paiement en ligne est momentanément indisponible.')->text('Veuillez contacter l\'université.')->error()->show();

            return;
        }

        $participant = $this->saveParticipant($event, $existing, $data + [
            'payment_status' => 'pending',
            'payment_method' => $this->payment_method,
        ]);

        $amount = (float) $event->ticket_price;

        try {
            if ($this->payment_method === 'mobile_money') {
                $response = $flexPay->payMobileMoney($this->phone, $amount, $participant->reference, $event->money);

                if ((string) data_get($response, 'code') === '0' && data_get($response, 'orderNumber')) {
                    $participant->update(['order_number' => $response['orderNumber']]);
                    $this->pendingReference = $participant->reference;
                    $this->pollCount = 0;
                    $this->alertInfo('Validez le paiement sur votre téléphone', null, 'Une demande de <b>' . e($event->priceLabel()) . '</b> vient d\'être envoyée au <b>' . e($this->phone) . '</b>. Saisissez votre code PIN Mobile Money : votre place sera confirmée automatiquement.');

                    return;
                }
            } else {
                $eventUrl = route('event-details', $event->slug);
                $response = $flexPay->payCard(
                    $amount,
                    $participant->reference,
                    $event->money,
                    'Inscription - ' . $event->title,
                    null,
                    [
                        'approve' => $eventUrl . '?ref=' . $participant->reference . '&retour=approve',
                        'cancel' => $eventUrl . '?ref=' . $participant->reference . '&retour=cancel',
                        'decline' => $eventUrl . '?ref=' . $participant->reference . '&retour=decline',
                    ],
                );

                if ((string) data_get($response, 'code') === '0' && data_get($response, 'url')) {
                    $participant->update(['order_number' => data_get($response, 'orderNumber')]);

                    return redirect()->away($response['url']);
                }
            }
        } catch (\Throwable $e) {
            Log::error('Erreur FlexPay inscription événement : ' . $e->getMessage());
            $response = [];
        }

        $participant->update(['payment_status' => 'failed']);
        $this->livewireAlert()->title('La demande de paiement n\'a pas pu être envoyée.')
            ->text(data_get($response, 'message') ?: 'Vérifiez votre numéro et réessayez.')
            ->error()
            ->show();
    }

    /** Appelée toutes les 10 s pendant l'attente de validation Mobile Money. */
    public function checkPayment(EventPaymentService $eventPayment): void
    {
        if (! $this->pendingReference) {
            return;
        }

        $participant = $this->event()->participants()->where('reference', $this->pendingReference)->first();
        if (! $participant) {
            $this->pendingReference = null;

            return;
        }

        $this->pollCount++;
        $status = $eventPayment->sync($participant);

        if ($status === 'paid') {
            $this->confirmedReference = $participant->reference;
            $this->pendingReference = null;
            $this->resetForm();
            $this->alertRegistered($this->event(), $participant->reference, true);
        } elseif ($status === 'failed') {
            $this->pendingReference = null;
            $this->livewireAlert()->title('Le paiement a échoué ou a été refusé.')->text('Vous pouvez réessayer.')->error()->show();
        }
    }

    protected function alertRegistered(Event $event, string $reference, bool $paid): void
    {
        $this->alertSuccess(
            $paid ? 'Paiement reçu, place réservée !' : 'Inscription confirmée !',
            null,
            'Rendez-vous le <b>' . e(ucfirst($event->event_date?->copy()->locale('fr')->translatedFormat('l d F Y') ?? '')) . '</b>' . ($event->timeRange() ? ' · ' . e($event->timeRange()) : '')
                . '<br>Votre référence :<br><span class="upac-swal-code">' . e($reference) . '</span><br><small>Présentez-la à l\'accueil. Un email de confirmation vous a été envoyé.</small>',
            10000,
        );
    }

    public function cancelWaiting(): void
    {
        $this->pendingReference = null;
        $this->pollCount = 0;
    }

    public function getWaitingExpiredProperty(): bool
    {
        return $this->pollCount >= self::MAX_POLLS;
    }

    protected function saveParticipant(Event $event, ?EventParticipant $existing, array $data): EventParticipant
    {
        if ($existing) {
            $existing->update($data);

            return $existing;
        }

        return $event->participants()->create($data);
    }

    protected function resetForm(): void
    {
        $this->reset(['first_name', 'last_name', 'email', 'phone', 'terms']);
        $this->payment_method = 'mobile_money';
    }

    public function render()
    {
        Carbon::setLocale('fr');

        $event = $this->event()->load(['speakers' => fn ($q) => $q->where('event_speakers.status', true)]);
        $socials = Social::where('status', true)->get();
        $otherEvents = Event::published()->upcoming()
            ->where('id', '!=', $event->id)
            ->orderBy('event_date')
            ->take(3)
            ->get();

        return view('livewire.event-details-page', compact('event', 'socials', 'otherEvents'))
            ->title($event->title . ' - U.PA.C');
    }
}
