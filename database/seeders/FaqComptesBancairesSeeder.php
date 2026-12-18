<?php

namespace Database\Seeders;

use App\Models\CategoryFaq;
use App\Models\CompteBancaire;
use App\Models\Faq;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Cache;

/**
 * FAQ « Frais & paiements » sur les comptes bancaires, rédigée à partir des comptes actifs du backoffice
 * (Finance → Comptes Bancaires). Relancer ce seeder après une modification des comptes met les réponses à jour.
 *
 *   php artisan db:seed --class=FaqComptesBancairesSeeder --force
 */
class FaqComptesBancairesSeeder extends Seeder
{
    public function run(): void
    {
        $category = CategoryFaq::firstOrCreate(['name' => 'Frais & paiements'], ['icon' => 'ri-money-dollar-circle-line', 'status' => true]);
        $accounts = CompteBancaire::public()->get();
        $mail = \App\Support\Brand::email() ?: 'info@upac-rdc.com';
        $tel = \App\Support\Brand::phone() ?: '+243 897 014 134';

        $list = fn (bool $en) => '<ul>' . $accounts->map(function (CompteBancaire $a) use ($en) {
            $details = [($en ? 'account number' : 'numéro de compte') . ' : <strong>' . e($a->number) . '</strong>'];
            if ($a->currency) {
                $details[] = ($en ? 'currency' : 'devise') . ' : ' . e($a->currency);
            }
            if ($a->swift) {
                $details[] = 'SWIFT/BIC : ' . e($a->swift);
            }
            if ($a->iban) {
                $details[] = 'IBAN : ' . e($a->iban);
            }

            return '<li><strong>' . e($a->name) . '</strong> (' . ($en ? 'holder' : 'titulaire') . ' : ' . e($a->holderLabel()) . ') — ' . implode(', ', $details) . '</li>';
        })->implode('') . '</ul>';

        $faqs = [];

        if ($accounts->isNotEmpty()) {
            $faqs[] = [
                'q' => 'Quels sont les comptes bancaires officiels de l\'UPAC ?',
                'a' => '<p>Les frais d\'inscription et les frais académiques peuvent être versés sur ' . ($accounts->count() > 1 ? 'les comptes officiels suivants' : 'le compte officiel suivant') . ' :</p>' . $list(false)
                    . '<p>Indiquez toujours votre nom complet et votre code de dossier (ou votre numéro matricule) sur le bordereau. Ces comptes sont aussi affichés, avec un bouton pour copier le numéro, sur la page <a href="/universite/frais-et-bourses#comment-payer">Frais et bourses</a>.</p>',
                'en_q' => 'What are UPAC\'s official bank accounts?',
                'en_a' => '<p>Application and tuition fees can be paid into the following official account' . ($accounts->count() > 1 ? 's' : '') . ':</p>' . $list(true)
                    . '<p>Always write your full name and your application code (or student ID number) on the deposit slip. These accounts are also shown, with a button to copy the number, on the <a href="/en/universite/frais-et-bourses#comment-payer">Fees and scholarships</a> page.</p>',
            ];
            $faqs[] = [
                'q' => 'Comment payer par virement ou dépôt bancaire ?',
                'a' => '<ol><li>Versez le montant sur l\'un des <a href="/universite/frais-et-bourses#comment-payer">comptes officiels de l\'UPAC</a>, en agence ou par virement.</li><li>Indiquez comme référence votre nom complet et votre code de dossier (ou votre numéro matricule si vous êtes déjà étudiant).</li><li>Envoyez une photo du bordereau à ' . e($mail) . ' pour accélérer la validation.</li></ol><p>Les frais d\'inscription peuvent aussi être payés en ligne (Mobile Money ou carte) depuis le <a href="/admission">formulaire d\'admission</a>, avec un reçu immédiat.</p>',
                'en_q' => 'How do I pay by bank transfer or deposit?',
                'en_a' => '<ol><li>Pay the amount into one of <a href="/en/universite/frais-et-bourses#comment-payer">UPAC\'s official accounts</a>, at a branch or by transfer.</li><li>Use your full name and your application code (or your student ID number if you are already enrolled) as the reference.</li><li>Send a photo of the deposit slip to ' . e($mail) . ' to speed up validation.</li></ol><p>Application fees can also be paid online (Mobile Money or card) from the <a href="/en/admission">application form</a>, with an instant receipt.</p>',
            ];
        }

        $faqs[] = [
            'q' => 'Comment éviter les arnaques au paiement des frais ?',
            'a' => '<p>L\'UPAC ne vous demandera jamais de payer sur un autre compte, ni sur un numéro Mobile Money personnel, par WhatsApp, SMS, appel ou email. Seuls les comptes affichés sur le site officiel <strong>upac.ac.cd</strong> sont valables, et le paiement en ligne se fait uniquement depuis le <a href="/admission">formulaire d\'admission</a>. En cas de doute, contactez-nous avant de payer au ' . e($tel) . ' ou à ' . e($mail) . '.</p>',
            'en_q' => 'How can I avoid fee payment scams?',
            'en_a' => '<p>UPAC will never ask you to pay into another account, or to a personal Mobile Money number, by WhatsApp, text, phone call or email. Only the accounts shown on the official website <strong>upac.ac.cd</strong> are valid, and online payment is only made from the <a href="/en/admission">application form</a>. If in doubt, contact us before paying on ' . e($tel) . ' or at ' . e($mail) . '.</p>',
        ];

        foreach ($faqs as $faq) {
            Faq::updateOrCreate(['question' => $faq['q']], [
                'category_id' => $category->id,
                'answer' => $faq['a'],
                'status' => true,
                'translations' => ['en' => ['question' => $faq['en_q'], 'answer' => $faq['en_a']]],
            ]);
        }

        // Plus de compte actif : la question sur les comptes est masquée plutôt que laissée avec d'anciens numéros
        if ($accounts->isEmpty()) {
            Faq::whereIn('question', ['Quels sont les comptes bancaires officiels de l\'UPAC ?', 'Comment payer par virement ou dépôt bancaire ?'])->update(['status' => false]);
        }

        Cache::forget('chatbot.knowledge');
        Cache::forget('chatbot.free-entries');
    }
}
