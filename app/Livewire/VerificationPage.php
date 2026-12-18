<?php

namespace App\Livewire;

use App\Models\Diploma;
use Illuminate\Support\Facades\RateLimiter;
use Livewire\Attributes\Title;
use Livewire\Component;

/**
 * Vérification d'un diplôme ou d'une attestation par son code (ou le QR code imprimé).
 * Limitée à 20 vérifications par minute et par adresse, pour empêcher d'essayer des codes en masse.
 */
#[Title('Vérifier un diplôme - U.PA.C')]
class VerificationPage extends Component
{
    public string $code = '';

    public ?string $searched = null;

    public ?array $result = null;

    public bool $throttled = false;

    public function mount(?string $code = null): void
    {
        if ($code) {
            $this->code = $code;
            $this->check();
        }
    }

    public function check(): void
    {
        $this->validate(['code' => 'required|string|max:40'], ['code.required' => 'Saisissez le code imprimé sur le document.']);

        $key = 'verify:' . sha1((string) request()->ip());
        if (RateLimiter::tooManyAttempts($key, 20)) {
            $this->throttled = true;
            $this->result = null;

            return;
        }
        RateLimiter::hit($key, 60);
        $this->throttled = false;

        $code = Diploma::normalize($this->code);
        $this->searched = $code;
        $diploma = Diploma::with('department:id,name')->where('code', $code)->first();

        if (! $diploma) {
            $this->result = ['state' => 'unknown'];

            return;
        }

        $diploma->forceFill(['checks_count' => $diploma->checks_count + 1, 'last_checked_at' => now()])->saveQuietly();

        // Seules les informations imprimées sur le document sont affichées (jamais les notes internes)
        $this->result = [
            'state' => $diploma->isValid() ? 'valid' : 'revoked',
            'code' => $diploma->code,
            'type' => $diploma->typeLabel(),
            'holder' => $diploma->holder_name,
            'program' => $diploma->program_title,
            'department' => $diploma->department?->name,
            'mention' => $diploma->mention,
            'year' => $diploma->academic_year,
            'issued' => $diploma->issued_at?->translatedFormat('j F Y'),
            'reason' => $diploma->isValid() ? null : $diploma->revoked_reason,
        ];
    }

    public function render()
    {
        return view('livewire.verification-page');
    }
}
