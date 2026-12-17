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
    use \App\Livewire\Concerns\WithUpacAlerts, \App\Livewire\Concerns\ThrottlesSubmissions;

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

    /** Lien signé vers le reçu PDF de l'inscription confirmée (événements payants). */
    public function getReceiptUrlProperty(): ?string
    {
        if (! $this->confirmedReference) {
            return null;
        }
        $participant = $this->event()->participants()->where('reference', $this->confirmedReference)->first();

        return $participant?->payments()->paid()->latest('id')->first()?->receiptUrl();
    }

    public function getRemainingSecondsProperty(): int
    {
        return max(0, (self::MAX_POLLS - $this->pollCount) * 10);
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
        } elseif ($status === 'review') {
            $this->alertWarning('Paiement reçu, vérification en cours', 'Le service Finance contrôle votre paiement. Vous recevrez votre confirmation par email.');
        } elseif (in_array($status, ['failed', 'expired'], true) || $retour === 'decline') {
            $reason = app(EventPaymentService::class)->latestPayment($participant)?->failure_reason;
            $this->alertError('Le paiement n\'a pas abouti', ($reason ?: 'La banque a refusé la transaction.') . ' Réessayez ou choisissez un autre moyen de paiement.');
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

        if ($this->tooManySubmissions('event', 5, 600)) {
            return;
        }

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

        // --- Événement payant : paiement FlexPay (chaque tentative est journalisée) ---
        if (! $eventPayment->isAvailable()) {
            $this->livewireAlert()->title('Le paiement en ligne est momentanément indisponible.')->text('Veuillez contacter l\'université.')->error()->show();

            return;
        }

        $participant = $this->saveParticipant($event, $existing, $data + [
            'payment_status' => 'pending',
            'payment_method' => $this->payment_method,
        ]);

        $result = $eventPayment->start($participant, $this->payment_method, $this->phone);

        if ($result['type'] === 'redirect') {
            return redirect()->away($result['url']);
        }

        if ($result['type'] === 'push') {
            $this->pendingReference = $participant->reference;
            $this->pollCount = 0;
            $this->alertInfo('Validez le paiement sur votre téléphone', null, 'Une demande de <b>' . e($event->priceLabel()) . '</b> vient d\'être envoyée au <b>' . e($result['payment']->maskedPhone()) . '</b>. Saisissez votre code PIN Mobile Money : votre place sera confirmée automatiquement.');

            return;
        }

        $this->alertError('La demande de paiement n\'a pas abouti', $result['message'] ?? 'Vérifiez votre numéro et réessayez.');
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
        } elseif (in_array($status, ['failed', 'expired'], true)) {
            $this->pendingReference = null;
            $reason = $eventPayment->latestPayment($participant)?->failure_reason;
            $this->alertError($status === 'expired' ? 'Délai de validation dépassé' : 'Le paiement n\'a pas abouti', ($reason ?: 'Aucun montant n\'a été débité.') . ' Vous pouvez réessayer.');
        } elseif ($status === 'review') {
            $this->pendingReference = null;
            $this->alertWarning('Paiement reçu, vérification en cours', 'Le service Finance contrôle votre paiement. Vous recevrez votre confirmation par email.');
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
