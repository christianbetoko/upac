<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/** Diplôme ou attestation délivré par l'UPAC, vérifiable en ligne (/verification/{code}). */
class Diploma extends Model
{
    public const STATUSES = ['valid' => 'Authentique', 'revoked' => 'Annulé'];

    /** Caractères du code : sans 0/O, 1/I/L, pour éviter les erreurs de saisie. */
    protected const ALPHABET = 'ABCDEFGHJKMNPQRSTUVWXYZ23456789';

    protected $fillable = [
        'code', 'document_type', 'holder_name', 'student_number', 'degree', 'program_title', 'department_id',
        'mention', 'academic_year', 'issued_at', 'status', 'revoked_reason', 'notes',
    ];

    protected $casts = [
        'issued_at' => 'date',
        'last_checked_at' => 'datetime',
    ];

    protected static function booted(): void
    {
        static::creating(function (Diploma $diploma) {
            $diploma->code = $diploma->code ?: static::newCode();
            $diploma->status = $diploma->status ?: 'valid';
        });
        static::updating(function (Diploma $diploma) {
            if ($diploma->isDirty('code')) {
                $diploma->code = $diploma->getOriginal('code'); // le code imprimé sur le document ne change jamais
            }
        });
    }

    public static function newCode(): string
    {
        do {
            $chars = '';
            for ($i = 0; $i < 8; $i++) {
                $chars .= self::ALPHABET[random_int(0, strlen(self::ALPHABET) - 1)];
            }
            $code = 'UPAC-' . substr($chars, 0, 4) . '-' . substr($chars, 4);
        } while (static::where('code', $code)->exists());

        return $code;
    }

    /** Normalise un code saisi par un visiteur (minuscules, espaces, tirets oubliés). */
    public static function normalize(string $input): string
    {
        $raw = preg_replace('/[^A-Z0-9]/', '', strtoupper($input));
        if (str_starts_with($raw, 'UPAC')) {
            $raw = substr($raw, 4);
        }

        return strlen($raw) === 8 ? 'UPAC-' . substr($raw, 0, 4) . '-' . substr($raw, 4) : strtoupper(trim($input));
    }

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    public function isValid(): bool
    {
        return $this->status === 'valid';
    }

    public function verificationUrl(): string
    {
        return route('verification.show', $this->code);
    }

    public function typeLabel(): string
    {
        return LookupOption::label('document_type', $this->document_type, (string) $this->document_type);
    }

    public function qrSvg(int $size = 220): string
    {
        return (string) \SimpleSoftwareIO\QrCode\Facades\QrCode::format('svg')->size($size)->margin(1)->errorCorrection('M')->generate($this->verificationUrl());
    }
}
