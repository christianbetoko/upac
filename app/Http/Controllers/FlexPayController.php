<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Admission;
use App\Services\FlexPayService;
use App\Services\EventPaymentService;
use App\Models\EventParticipant;
use Illuminate\Support\Facades\Log;

class FlexPayController extends Controller
{
    /**
     * Webhook de confirmation (callback) envoyé par FlexPaie en tâche de fond
     */
    public function handleCallback(Request $request, EventPaymentService $eventPayment, FlexPayService $flexPay)
    {
        Log::info('Callback FlexPay reçu :', $request->all());

        // Le champ "code" de la requête n'est pas utilisé pour décider : le statut est revérifié chez FlexPay.
        $orderNumber = $request->input('orderNumber');
        $reference = $request->input('reference');

        // --- Inscriptions aux événements ---
        // Le statut n'est pas pris depuis la requête : on le revérifie auprès de FlexPay.
        $participant = null;
        if ($reference) {
            $participant = EventParticipant::where('reference', $reference)->first();
        }
        if (! $participant && $orderNumber) {
            $participant = EventParticipant::where('order_number', $orderNumber)->first();
        }
        if ($participant) {
            if ($orderNumber && ! $participant->order_number) {
                $participant->update(['order_number' => $orderNumber]);
            }
            $eventPayment->sync($participant);

            return response()->json(['status' => 'received'], 200);
        }

        // --- Admissions ---
        // Même principe : on ne fait pas confiance au "code" reçu, on interroge FlexPay
        // avec le numéro de commande enregistré chez nous pour ce dossier.
        if ($orderNumber || $reference) {
            $admission = Admission::query()
                ->when($orderNumber, fn ($q) => $q->where('order_number', $orderNumber))
                ->when(! $orderNumber, fn ($q) => $q->where('code', $reference))
                ->first();

            if ($admission && $admission->payment_status !== 'paid') {
                if (! $admission->order_number) {
                    Log::warning('Callback FlexPay : dossier d\'admission sans numéro de commande, ignoré.', ['code' => $admission->code]);
                } else {
                    $status = $flexPay->transactionStatus($admission->order_number);

                    if ($status === 'paid') {
                        $admission->update([
                            'payment_status' => 'paid',
                            'status'         => 'approved'
                        ]);

                        // Envoi de l'email de confirmation
                        try {
                            \Illuminate\Support\Facades\Mail::to($admission->email)
                                ->send(new \App\Mail\AdmissionConfirmationMail($admission));
                        } catch (\Exception $e) {
                            Log::error("Échec d'envoi de l'email : " . $e->getMessage());
                        }
                    } elseif ($status === 'failed') {
                        $admission->update(['payment_status' => 'failed']);
                    }
                    // 'pending' : on ne change rien, un prochain callback ou une vérification confirmera
                }
            }
        }

        return response()->json(['status' => 'received'], 200);
    }

    public function approve()
    {
        return redirect()->route('home')->with('success', 'Votre paiement a été effectué avec succès !');
    }

    public function cancel()
    {
        return redirect()->route('admission')->with('error', 'Le paiement a été annulé.');
    }

    public function decline()
    {
        return redirect()->route('admission')->with('error', 'Le paiement a échoué. Veuillez réessayer.');
    }
}