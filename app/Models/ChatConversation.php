<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\MassPrunable;
use Illuminate\Database\Eloquent\Model;

/** Conversation d'un visiteur avec l'assistant du site. */
class ChatConversation extends Model
{
    use MassPrunable;

    protected $fillable = [
        'token', 'visitor_hash', 'messages', 'message_count', 'mode',
        'input_tokens', 'output_tokens', 'cache_read_tokens', 'cache_write_tokens', 'page_url',
    ];

    protected $casts = [
        'messages' => 'array',
    ];

    /** Conservation : 90 jours. */
    public function prunable(): Builder
    {
        return static::where('created_at', '<', now()->subDays(90));
    }

    public function firstQuestion(): string
    {
        foreach ($this->messages ?? [] as $m) {
            if (($m['role'] ?? '') === 'user') {
                return (string) $m['text'];
            }
        }

        return '';
    }

    /** Coût estimé en dollars, selon les tarifs publics du modèle configuré (indicatif). */
    public function estimatedCost(): float
    {
        [$in, $out] = match (true) {
            str_contains((string) config('services.chatbot.model'), 'haiku') => [0.10, 0.50],
            str_contains((string) config('services.chatbot.model'), 'sonnet') => [2.00, 10.00],
            default => [4.00, 20.00],
        };

        return ($this->input_tokens * $in + $this->output_tokens * $out
            + $this->cache_read_tokens * $in * 0.05 + $this->cache_write_tokens * $in * 2) / 1_000_000;
    }
}
