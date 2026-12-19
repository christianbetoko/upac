<?php

namespace App\Livewire;

use Carbon\Carbon;
use App\Models\Enterprise;
use App\Models\Faculty;
use App\Models\Department;
use App\Models\Level;
use App\Models\Admission; // Assure-toi que ce modèle existe
use Livewire\Attributes\Computed;
use Livewire\WithFileUploads;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\Attributes\Validate;
use App\Services\AdmissionPaymentService;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Livewire\Attributes\Locked;
#[Title('Admission - U.PA.C')]
class AdmissionPage extends Component
{
    use \App\Livewire\Concerns\WithUpacAlerts, \App\Livewire\Concerns\ThrottlesSubmissions;
    use WithFileUploads;

    // --- Envoi du dossier et paiement des frais d'inscription ---
    /** 'submit' : envoyer le dossier seulement ; 'pay' : envoyer et payer les frais */
    public string $submission_mode = 'pay';

    public string $payment_method = 'mobile_money'; // 'mobile_money' ou 'card'

    public ?string $payment_phone = null;

    /** Code du dossier envoyé (affiche l'écran de suivi au lieu du formulaire). */
    #[Locked]
    public ?string $dossierCode = null;

    /** Vrai pendant l'attente de validation du paiement Mobile Money sur le téléphone. */
    #[Locked]
    public bool $waitingPayment = false;

    #[Locked]
    public int $pollCount = 0;

    /** Vérifications automatiques (toutes les 10 s) avant d'arrêter d'attendre : ~3 min. */
    protected const MAX_POLLS = 18;
    // 1. Informations Personnelles & Photo
    #[Validate('nullable|image|max:10240')] 
    public $photo;

    #[Validate('required|string|max:255')]
    public $first_name;

    #[Validate('required|string|max:255')]
    public $last_name;

    #[Validate('nullable|string|max:255')]
    public $middle_name;

    /** Valeurs possibles gérées dans le backoffice (Listes de référence › Genres). */
    public $gender;

    #[Validate('required|email|max:255')]
    public $email;

    #[Validate('required|numeric')]
    public $phone;

    #[Validate('required|date')]
    public $birth_date; // Attention à la coquille de ta migration 'bith_date' (sans 'r') lors de l'insertion

    // 2. Informations Scolaires (Secondaires - Requis)
    #[Validate('required|string|max:255')]
    public $school_name;

    #[Validate('required|string|max:255')]
    public $school_option;

    #[Validate('required|string|max:4')] // Ex: 2024
    public $school_grad_year;

    #[Validate('required|numeric|min:50|max:100')]
    public $school_percentage;

    #[Validate('nullable|file|mimes:pdf,jpg,jpeg,png|max:10240')]
    public $school_file;

    // 3. Informations Universitaires Antérieures (Optionnelles - Nullable)
    #[Validate('nullable|string|max:255')]
    public $university_name;

    #[Validate('nullable|string|max:255')]
    public $university_option;

    #[Validate('nullable|string|max:4')]
    public $university_grad_year;

    #[Validate('nullable|string|max:255')]
    public $university_mention;

    #[Validate('nullable|numeric|min:50|max:100')]
    public $university_percentage;

    #[Validate('nullable|file|mimes:pdf,jpg,jpeg,png|max:10240')]
    public $university_file;

    // 4. Choix Académiques U.PA.C
    #[Validate('required|string|max:255')]
    public $selected_program;
   
    #[Validate('required|string|max:255')]
    public $selected_level;



    #[Validate('nullable|file|mimes:pdf,jpg,jpeg,png|max:10240')]
    public $national_id;

    #[Validate('nullable|file|mimes:pdf,jpg,jpeg,png|max:10240')]
    public $birth_certificate;

    #[Validate('nullable|file|mimes:pdf,jpg,jpeg,png|max:10240')]
    public $good_conduct_certificate;

    #[Computed()]
    public function departments(){
        return Department::where('status', true)->get();
    } 
  
    #[Computed()]
    public function levels(){
        return Level::where('department_id', $this->selected_program)->where('status', true)->get();
    }  

    public function updatedSelectedProgram(){
        $this->selected_level = null;
    }  

    /** Filière proposée par le quiz d'orientation (lien « Candidater dans cette filière »). */
    public ?string $suggestedProgram = null;

    public function mount(): void
    {
        $slug = request()->query('filiere');
        if (is_string($slug) && $slug !== '' && blank($this->selected_program)) {
            $department = Department::where('status', true)->where('slug', $slug)->first();
            if ($department) {
                $this->selected_program = (string) $department->id;
                $this->suggestedProgram = $department->tr('name');
            }
        }

        // Retour depuis la page de paiement par carte, ou lien « Payer en ligne » reçu par email
        $code = request()->query('dossier');
        if (! is_string($code) || $code === '') {
            return;
        }

        $admission = Admission::where('code', $code)->first();
        if (! $admission) {
            $this->livewireAlert()->title('Dossier introuvable.')->text('Vérifiez le lien reçu par email.')->warning()->show();

            return;
        }

        $this->dossierCode = $admission->code;
        // Le numéro n'est pas pré-rempli : quiconque possède le lien du dossier le verrait.
        $this->payment_phone = '';
        $retour = request()->query('retour');

        if ($retour === 'cancel') {
            $this->livewireAlert()->title('Le paiement a été annulé.')->text('Votre dossier est bien enregistré : vous pouvez payer quand vous le souhaitez.')->warning()->show();

            return;
        }

        $status = app(AdmissionPaymentService::class)->sync($admission);

        if ($status === 'pending') {
            // Une demande est en cours chez FlexPay : on continue de vérifier automatiquement
            $this->waitingPayment = true;
        } elseif ($retour && $status === 'paid') {
            $this->alertSuccess('Paiement confirmé !', null, 'Les frais d\'inscription de votre dossier <b>' . e($admission->code) . '</b> sont réglés. Votre reçu vous a été envoyé par email.');
        } elseif ($retour && $status === 'review') {
            $this->alertWarning('Paiement reçu, vérification en cours', 'Le service Finance contrôle votre paiement. Vous recevrez votre reçu par email.');
        } elseif ($retour === 'decline' || ($retour && in_array($status, ['failed', 'expired'], true))) {
            $this->alertError('Le paiement n\'a pas abouti', ($this->lastPayment?->failure_reason ?: 'La banque a refusé la transaction.') . ' Réessayez ou choisissez un autre moyen de paiement.');
        }
    }

    #[Computed()]
    public function dossier(): ?Admission
    {
        return $this->dossierCode ? Admission::with(['department', 'level'])->where('code', $this->dossierCode)->first() : null;
    }

    /** Dernière tentative de paiement du dossier (motif d'échec, reçu…). */
    #[Computed()]
    public function lastPayment(): ?\App\Models\Payment
    {
        return $this->dossier?->payments()->latest('id')->first();
    }

    #[Computed()]
    public function receiptUrl(): ?string
    {
        return $this->dossier?->payments()->paid()->latest('id')->first()?->receiptUrl();
    }

    public function getRemainingSecondsProperty(): int
    {
        return max(0, (self::MAX_POLLS - $this->pollCount) * 10);
    }

    public function getWaitingExpiredProperty(): bool
    {
        return $this->pollCount >= self::MAX_POLLS;
    }

    /** Règles dynamiques (complètent les attributs #[Validate]) : listes gérées dans le backoffice. */
    protected function rules(): array
    {
        return [
            'gender' => ['required', \Illuminate\Validation\Rule::in(array_keys(\App\Models\LookupOption::options('gender')))],
        ];
    }

    /** Messages de validation en français (la langue de l'application est l'anglais). */
    protected function messages(): array
    {
        return [
            'required' => 'Le champ « :attribute » est obligatoire.',
            'email' => 'Cette adresse email n\'est pas valide.',
            'numeric' => 'Le champ « :attribute » doit être un nombre.',
            'date' => 'Cette date n\'est pas valide.',
            'string' => 'Le champ « :attribute » n\'est pas valide.',
            'image' => 'Le fichier doit être une image (JPG, PNG…).',
            'file' => 'Le fichier n\'a pas pu être lu.',
            'mimes' => 'Formats acceptés : :values.',
            'school_percentage.min' => 'Le pourcentage doit être d\'au moins :min %.',
            'school_percentage.max' => 'Le pourcentage ne peut pas dépasser :max %.',
            'university_percentage.min' => 'Le pourcentage doit être d\'au moins :min %.',
            'university_percentage.max' => 'Le pourcentage ne peut pas dépasser :max %.',
            'max.file' => 'Le fichier ne doit pas dépasser 10 Mo.',
            'max.string' => 'Le champ « :attribute » est trop long.',
        ];
    }

    protected function validationAttributes(): array
    {
        return [
            'first_name' => 'prénom', 'last_name' => 'nom', 'middle_name' => 'postnom', 'gender' => 'genre',
            'email' => 'adresse email', 'phone' => 'téléphone', 'birth_date' => 'date de naissance',
            'school_name' => 'école secondaire', 'school_option' => 'option', 'school_grad_year' => 'année d\'obtention',
            'school_percentage' => 'pourcentage', 'university_name' => 'université', 'university_option' => 'filière',
            'university_grad_year' => 'année d\'obtention', 'university_mention' => 'mention', 'university_percentage' => 'pourcentage',
            'selected_program' => 'filière souhaitée', 'selected_level' => 'niveau', 'photo' => 'photo',
            'payment_phone' => 'numéro Mobile Money', 'payment_method' => 'moyen de paiement',
        ];
    }

    protected function paymentRules(): array
    {
        return [
            'payment_method' => 'required|in:mobile_money,card',
            'payment_phone' => 'required_if:payment_method,mobile_money|nullable|string|min:9|max:20|regex:/^[0-9+\s().-]+$/',
        ];
    }

    protected function paymentMessages(): array
    {
        return [
            'payment_method.required' => 'Choisissez un moyen de paiement.',
            'payment_method.in' => 'Choisissez un moyen de paiement.',
            'payment_phone.required_if' => 'Indiquez le numéro Mobile Money qui va payer.',
            'payment_phone.min' => 'Ce numéro de téléphone est trop court.',
            'payment_phone.max' => 'Ce numéro de téléphone est trop long.',
            'payment_phone.regex' => 'Ce numéro de téléphone n\'est pas valide.',
        ];
    }

    protected static function generateCode(): string
    {
        do {
            $random = Str::upper(Str::random(6));
            $code = substr($random, 0, 3) . 'UPAC' . substr($random, 3);
        } while (Admission::where('code', $code)->exists());

        return $code;
    }

    /**
     * Traitement de la soumission du formulaire
     */
    public function envoyer(AdmissionPaymentService $payments)
    {
        $this->submission_mode = $this->submission_mode === 'submit' || ! $payments->isAvailable() ? 'submit' : 'pay';
        if ($this->submission_mode === 'pay' && blank($this->payment_phone)) {
            $this->payment_phone = $this->phone;
        }

        // 1. Validation globale de tous les champs selon les attributs #[Validate]
        $this->validate();
        if ($this->submission_mode === 'pay') {
            $this->validate($this->paymentRules(), $this->paymentMessages());
        }

        if ($this->tooManySubmissions('admission', 3, 3600)) {
            return;
        }

        // 2. Traitement des fichiers (Uploads)
        // Photo : disque public (carte d'admission, backoffice). Pièces justificatives : disque PRIVÉ, jamais servies sur le web.
        $store = fn ($file, string $dir) => $file ? $file->store($dir, 'local') : null;
        $photoPath = $this->photo ? $this->photo->store('admissions/photos', 'public') : null;
        $schoolFilePath = $store($this->school_file, 'admissions/documents_scolaires');
        $universityFilePath = $store($this->university_file, 'admissions/documents_universitaires');
        $nationalIdPath = $store($this->national_id, 'admissions/documents_personnels');
        $birthCertificatePath = $store($this->birth_certificate, 'admissions/documents_personnels');
        $goodConductCertificatePath = $store($this->good_conduct_certificate, 'admissions/documents_personnels');

        try {
            $formattedBirthDate = Carbon::parse($this->birth_date)->format('Y-m-d');
        } catch (\Exception $e) {
            $this->addError('birth_date', 'Le format de la date de naissance est invalide.');

            return;
        }

        // 3. Création de l'enregistrement en base de données
        $admission = Admission::create([
            'code'                  => self::generateCode(),
            'first_name'            => $this->first_name,
            'last_name'             => $this->last_name,
            'middle_name'           => $this->middle_name,
            'email'                 => $this->email,
            'phone'                 => $this->phone,
            'gender'                => $this->gender,
            'birth_date'            => $formattedBirthDate,
            'photo'                 => $photoPath,
            'school_name'           => $this->school_name,
            'school_option'         => $this->school_option,
            'school_grad_year'      => $this->school_grad_year,
            'school_percentage'     => $this->school_percentage,
            'school_file'           => $schoolFilePath,
            'university_name'       => $this->university_name,
            'university_option'     => $this->university_option,
            'university_grad_year'  => $this->university_grad_year,
            'university_mention'    => $this->university_mention,
            'university_percentage' => $this->university_percentage,
            'university_file'       => $universityFilePath,
            'department_id'         => $this->selected_program,
            'level_id'              => $this->selected_level,
            'national_id'           => $nationalIdPath,
            'birth_certificate'     => $birthCertificatePath,
            'good_conduct_certificate' => $goodConductCertificatePath,
            'status'                => 'pending',
            'payment_status'        => 'unpaid',
            'order_number'          => null,
        ]);

        $this->dossierCode = $admission->code;
        $paymentPhone = $this->payment_phone;
        $this->resetForm();
        $this->payment_phone = $paymentPhone;

        // 4. Paiement des frais d'inscription, si demandé
        $result = $this->submission_mode === 'pay'
            ? $payments->start($admission, $this->payment_method, $paymentPhone)
            : null;

        // 5. Email de confirmation du dossier (carte d'admission en pièce jointe) ;
        //    il indique s'il reste des frais à payer et donne le lien de paiement.
        $this->sendDossierMail($admission->fresh());

        if ($result === null) {
            $this->alertSuccess(
                'Dossier envoyé !',
                null,
                'Votre candidature est bien enregistrée. Conservez votre code de dossier :<br><span class="upac-swal-code">' . e($admission->code) . '</span><br><small>Un email de confirmation vous a été envoyé.</small>',
                9000,
            );

            return;
        }

        return $this->handlePaymentResult($result);
    }

    /** Paiement des frais d'un dossier déjà envoyé (écran de suivi ou lien reçu par email). */
    public function payNow(AdmissionPaymentService $payments)
    {
        $admission = $this->dossier;
        if (! $admission || $admission->isPaid()) {
            return;
        }

        $this->validate($this->paymentRules(), $this->paymentMessages());

        return $this->handlePaymentResult($payments->start($admission, $this->payment_method, $this->payment_phone));
    }

    protected function handlePaymentResult(array $result)
    {
        unset($this->dossier, $this->lastPayment, $this->receiptUrl);

        if ($result['type'] === 'redirect') {
            return redirect()->away($result['url']);
        }

        if ($result['type'] === 'push') {
            $this->waitingPayment = true;
            $this->pollCount = 0;
            $this->alertInfo('Validez le paiement sur votre téléphone', null, 'Une demande de <b>' . e(\App\Models\Admission::feeLabel()) . '</b> vient d\'être envoyée au <b>' . e($result['payment']->maskedPhone()) . '</b>. Saisissez votre code PIN : cette page se mettra à jour toute seule.');

            return;
        }

        $this->alertError('Le paiement n\'a pas abouti', $result['message'] ?? 'Réessayez dans un instant.');
    }

    /** Appelée toutes les 10 s pendant l'attente de validation Mobile Money. */
    public function checkPayment(AdmissionPaymentService $payments): void
    {
        $admission = $this->dossier;
        if (! $this->waitingPayment || ! $admission) {
            $this->waitingPayment = false;

            return;
        }

        $this->pollCount++;
        $status = $payments->sync($admission);
        unset($this->dossier, $this->lastPayment, $this->receiptUrl);

        if ($status === 'paid') {
            $this->waitingPayment = false;
            $this->alertSuccess('Paiement confirmé !', null, 'Merci ! Les frais d\'inscription du dossier <b>' . e($admission->code) . '</b> sont réglés. Votre reçu arrive par email.');
        } elseif (in_array($status, ['failed', 'expired'], true)) {
            $this->waitingPayment = false;
            $this->alertError($status === 'expired' ? 'Délai de validation dépassé' : 'Le paiement n\'a pas abouti', ($this->lastPayment?->failure_reason ?: 'Aucun montant n\'a été débité.') . ' Vous pouvez réessayer.');
        } elseif ($status === 'review') {
            $this->waitingPayment = false;
            $this->alertWarning('Paiement reçu, vérification en cours', 'Le service Finance contrôle votre paiement. Vous recevrez votre reçu par email.');
        }
    }

    public function retryCheck(): void
    {
        $this->pollCount = 0;
        $this->waitingPayment = true;
    }

    public function stopWaiting(): void
    {
        $this->waitingPayment = false;
        $this->pollCount = 0;
    }

    /** Revenir au formulaire pour déposer un autre dossier. */
    public function nouveauDossier(): void
    {
        $this->reset(['dossierCode', 'waitingPayment', 'pollCount', 'submission_mode', 'payment_method', 'payment_phone']);
        $this->resetErrorBag();
    }

    protected function sendDossierMail(Admission $admission): void
    {
        try {
            Mail::to($admission->email)->send(new \App\Mail\AdmissionConfirmationMail($admission));
        } catch (\Throwable $e) {
            Log::error("Échec d'envoi de l'email d'admission : " . $e->getMessage());
        }
    }

    protected function resetForm(): void
    {
        $this->reset([
            'photo', 'first_name', 'last_name', 'middle_name', 'gender', 'email', 'phone', 'birth_date',
            'school_name', 'school_option', 'school_grad_year', 'school_percentage', 'school_file',
            'university_name', 'university_option', 'university_grad_year', 'university_mention', 'university_percentage', 'university_file',
            'selected_program', 'selected_level',
            'national_id', 'birth_certificate', 'good_conduct_certificate',
        ]);
    }

    public function render()
    {
        Carbon::setLocale('fr');
        $enterprise = Enterprise::first();
        $fee = Admission::feeLabel();
        $paymentAvailable = app(AdmissionPaymentService::class)->isAvailable();

        return view('livewire.admission-page', compact('enterprise', 'fee', 'paymentAvailable'));
    }
}