<?php

namespace App\Http\Controllers;

use App\Models\Admission;
use App\Models\EventParticipant;
use App\Models\Payment;
use App\Services\PaymentManager;
use App\Support\PaymentReceipt;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class FlexPayController extends Controller
{
    /**
     * Webhook envoyé par FlexPay en tâche de fond.
     * Le contenu de la requête n'est jamais cru : il sert seulement à retrouver la transaction,
     * dont le statut est ensuite revérifié directement auprès de FlexPay.
     */
    public function handleCallback(Request $request, PaymentManager $payments)
    {
        $orderNumber = (string) $request->input('orderNumber', '');
        $reference = (string) $request->input('reference', '');

        Log::info('Callback FlexPay reçu', ['reference' => $reference, 'orderNumber' => $orderNumber, 'code' => $request->input('code')]);

        $payment = Payment::query()
            ->where(function ($q) use ($orderNumber, $reference) {
                if ($orderNumber !== '') {
                    $q->orWhere('order_number', $orderNumber);
                }
                if ($reference !== '') {
                    $q->orWhere('reference', $reference);
                }
            })
            ->when($orderNumber === '' && $reference === '', fn ($q) => $q->whereRaw('1 = 0'))
            ->latest('id')
            ->first();

        if (! $payment) {
            Log::warning('Callback FlexPay : transaction inconnue', ['reference' => $reference, 'orderNumber' => $orderNumber]);

            return response()->json(['status' => 'ignored'], 200);
        }

        // Le numéro de commande n'est complété que s'il manque et que la référence correspond exactement.
        if (! $payment->order_number && $orderNumber !== '' && $payment->reference === $reference) {
            $payment->update(['order_number' => $orderNumber, 'status' => $payment->status === 'initiated' ? 'pending' : $payment->status]);
        }

        // Une transaction déjà expirée reste vérifiable : la confirmation tardive est acceptée.
        if ($payment->status === 'expired') {
            $payment->update(['status' => 'pending']);
        }

        $payments->sync($payment);

        return response()->json(['status' => 'received'], 200);
    }

    /**
     * Pages de retour génériques (anciens liens) : on ne confirme rien sans vérification.
     * Si la référence est connue, on renvoie vers l'écran de suivi qui revérifie chez FlexPay.
     */
    public function approve(Request $request)
    {
        return $this->backTo($request, 'approve')
            ?? redirect()->route('home')->with('info', 'Merci ! Votre paiement est en cours de vérification. Vous recevrez un reçu par email dès sa confirmation.');
    }

    public function cancel(Request $request)
    {
        return $this->backTo($request, 'cancel')
            ?? redirect()->route('home')->with('error', 'Le paiement a été annulé.');
    }

    public function decline(Request $request)
    {
        return $this->backTo($request, 'decline')
            ?? redirect()->route('home')->with('error', 'Le paiement a été refusé. Vous pouvez réessayer.');
    }

    /** Reçu PDF d'un paiement confirmé, via un lien signé (envoyé par email / affiché après paiement). */
    public function receipt(Request $request, string $payment)
    {
        $payment = Payment::where('reference', $payment)->firstOrFail();
        abort_unless($payment->isPaid(), 404);

        return PaymentReceipt::pdf($payment)->stream(PaymentReceipt::filename($payment));
    }

    protected function backTo(Request $request, string $retour)
    {
        $reference = (string) ($request->query('reference') ?? $request->query('ref', ''));
        if ($reference === '') {
            return null;
        }

        $payment = Payment::with('payable')->where('reference', $reference)->first();
        $payable = $payment?->payable;

        if ($payable instanceof Admission) {
            return redirect()->to(route('admission', ['dossier' => $payable->code]) . '&retour=' . $retour);
        }
        if ($payable instanceof EventParticipant && $payable->event) {
            return redirect()->to(route('event-details', $payable->event->slug) . '?ref=' . $payable->reference . '&retour=' . $retour);
        }

        return null;
    }
}
