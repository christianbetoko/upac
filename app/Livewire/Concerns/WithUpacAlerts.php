<?php

namespace App\Livewire\Concerns;

use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Jantinnerezo\LivewireAlert\Enums\Position;
use Jantinnerezo\LivewireAlert\LivewireAlert;

/**
 * Alertes communes à tous les formulaires du site (LivewireAlert, habillage UPAC).
 *
 * - Un formulaire invalide affiche un « toast » et fait défiler jusqu'au premier champ en erreur.
 * - alertSuccess() / alertError() / alertInfo() / alertWarning() : fenêtres au style du site.
 */
trait WithUpacAlerts
{
    /**
     * Nouvelle alerte rattachée à CE composant. (La façade LivewireAlert garde en mémoire le premier
     * composant rencontré : à éviter quand plusieurs composants sont traités dans la même requête.)
     */
    protected function livewireAlert(): LivewireAlert
    {
        return new LivewireAlert($this);
    }

    /** Titre du toast de validation ; un composant peut redéfinir cette méthode. */
    protected function invalidFormTitle(): string
    {
        return 'Formulaire incomplet';
    }

    public function validate($rules = null, $messages = [], $attributes = [])
    {
        try {
            return parent::validate($rules, $messages, $attributes);
        } catch (ValidationException $e) {
            $this->alertInvalidForm($e);

            throw $e;
        }
    }

    protected function alertInvalidForm(ValidationException $e): void
    {
        $errors = $e->validator->errors();
        $count = count($errors->keys());

        $this->livewireAlert()->title($this->invalidFormTitle())
            ->text($count > 1 ? $count . ' champs sont à corriger.' : Str::limit((string) $errors->first(), 110))
            ->warning()
            ->toast()
            ->position(Position::TopEnd)
            ->timer(5500)
            ->withOptions(['showConfirmButton' => false])
            ->show();

        // Amène le visiteur au premier champ signalé
        $this->js(<<<'JS'
            setTimeout(() => {
                const first = $wire.$el.querySelector('.has-error, .is-invalid, [aria-invalid="true"], .text-danger, .invalid-feedback, .upac-nl-error');
                if (!first) return;
                const field = first.closest('.has-error, .rs-contact-input-box, .mb-3, .col-md-6, .col-12, div') || first;
                field.scrollIntoView({ behavior: 'smooth', block: 'center' });
                field.querySelector('input:not([type=hidden]), select, textarea')?.focus({ preventScroll: true });
            }, 120);
        JS);
    }

    protected function alertSuccess(string $title, ?string $text = null, ?string $html = null, ?int $timer = 7000): void
    {
        $this->upacAlert('success', $title, $text, $html, $timer);
    }

    protected function alertError(string $title, ?string $text = null, ?string $html = null): void
    {
        $this->upacAlert('error', $title, $text, $html, null);
    }

    protected function alertWarning(string $title, ?string $text = null, ?string $html = null): void
    {
        $this->upacAlert('warning', $title, $text, $html, 8000);
    }

    protected function alertInfo(string $title, ?string $text = null, ?string $html = null): void
    {
        $this->upacAlert('info', $title, $text, $html, 7000);
    }

    /** $html doit être du HTML sûr (valeurs échappées avec e()). */
    private function upacAlert(string $type, string $title, ?string $text, ?string $html, ?int $timer): void
    {
        $alert = $this->livewireAlert()->title($title)->{$type}()->timer($timer);

        if ($html !== null) {
            $alert->html($html);
        } elseif ($text !== null) {
            $alert->text($text);
        }

        $alert->show();
    }
}
