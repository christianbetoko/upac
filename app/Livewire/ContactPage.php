<?php

namespace App\Livewire;
use Carbon\Carbon;
use Livewire\Component;
use App\Models\Enterprise;
use Livewire\Attributes\Validate;
use Livewire\Attributes\Title;
#[Title('Contact - U.PA.C')]
class ContactPage extends Component
{
    use \App\Livewire\Concerns\WithUpacAlerts, \App\Livewire\Concerns\ThrottlesSubmissions;

     #[Validate('required|string|max:255')]
    public $first_name;

    #[Validate('required|string|max:255')]
    public $last_name;

    #[Validate('required|email|max:255')]
    public $email; 
    #[Validate('required|string|max:255')]
    public $message;
  #[Validate('required|boolean|accepted')]
    public $terms = false;

    /** Le message vient d'être envoyé : la page affiche une confirmation à la place du formulaire. */
    public bool $sent = false;

    protected function messages(): array
    {
        return [
            'first_name.required' => 'Indiquez votre prénom.',
            'last_name.required' => 'Indiquez votre nom.',
            'email.required' => 'Indiquez votre adresse e-mail.',
            'email.email' => 'Cette adresse e-mail n\'est pas valide.',
            'message.required' => 'Écrivez votre message.',
            '*.max' => 'Ce champ est trop long.',
            'terms.accepted' => 'Vous devez accepter les conditions d\'utilisation.',
            'terms.required' => 'Vous devez accepter les conditions d\'utilisation.',
        ];
    }

    public function nouveauMessage(): void
    {
        $this->sent = false;
    }

    /** Champ piège invisible : un humain ne le remplit jamais, un robot si. */
    public string $website = '';

    public function envoyer(){
        if ($this->website !== '') {
            $this->reset(['first_name', 'last_name', 'email', 'message', 'terms', 'website']);

            return;
        }

        $this->validate();

        if ($this->tooManySubmissions('contact', 5, 600)) {
            return;
        }
        // Enregistrer le message dans la base de données
     $message =   \App\Models\ContactMessage::create([
            'first_name' => $this->first_name,
            'last_name' => $this->last_name,
            'email' => $this->email,
            'message' => $this->message,
            'status' => 'new', // Ajouter le statut "new" pour les nouveaux messages
           
        ]);
 $enterprise=Enterprise::first();
        
      
// --- ENVOI DE L'EMAIL AVEC LA CARTE PDF EN PIÈCE JOINTE ---
        try {
            \Illuminate\Support\Facades\Mail::to($message->email)->send(new \App\Mail\MessageConfirmationMail($message));
        } catch (\Exception $e) {
            // Optionnel : Tu peux logger l'erreur si la configuration SMTP échoue temporairement
            \Log::error("Échec d'envoi de l'email de confirmation : " . $e->getMessage());
        }
         try {
            \Illuminate\Support\Facades\Mail::to($enterprise->email)->send(new \App\Mail\MessageToUPACMail($message));
        } catch (\Exception $e) {
            // Optionnel : Tu peux logger l'erreur si la configuration SMTP échoue temporairement
            \Log::error("Échec d'envoi de l'email à l'UPAC : " . $e->getMessage());
        }
        // Afficher un message de succès
       // $this->alert('success', 'Votre message a été envoyé avec succès !');
$this->alertSuccess(
            'Message envoyé !',
            null,
            'Merci <b>' . e($this->first_name) . '</b>, votre message est bien parvenu à l\'UPAC. Nous vous répondrons très vite à l\'adresse <b>' . e($this->email) . '</b>.',
            8000,
        );
        // Réinitialiser les champs du formulaire
  $this->reset(['first_name', 'last_name', 'email', 'message', 'terms']);
        $this->sent = true;
    }

    public function render()
    {
          Carbon::setLocale('fr');
          $enterprise=Enterprise::first();

        return view('livewire.contact-page', compact('enterprise'));
    }
}
