<?php

namespace App\Livewire\Components;

use App\Models\ChatConversation;
use App\Support\Chatbot\Assistant;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Livewire\Attributes\On;
use Livewire\Component;

/**
 * Bulle de discussion avec l'assistant du site (Will).
 * La conversation suit le visiteur de page en page (session) ; aucune requête
 * en base tant qu'il n'écrit pas.
 */
class Chatbot extends Component
{
    public bool $open = false;

    /** @var array<int, array{role: string, text: string}> */
    public array $messages = [];

    public string $question = '';

    /** Champ piège anti-robots (invisible pour les humains). */
    public string $website = '';

    public function mount(): void
    {
        $this->messages = session('chatbot.messages', []);
    }

    public function toggle(): void
    {
        $this->open = ! $this->open;
    }

    /** Depuis la recherche du site : ouvre Will et lui pose la question. */
    #[On('will-ask')]
    public function askFromSearch(string $question): void
    {
        $question = trim(mb_substr(strip_tags($question), 0, 300));
        $this->open = true;
        if ($question !== '') {
            $this->ask($question);
        }
    }

    public function ask(string $text): void
    {
        $this->question = $text;
        $this->send();
    }

    public function send(): void
    {
        $question = trim(preg_replace('/\s+/u', ' ', $this->question));
        $this->question = '';

        if ($question === '' || $this->website !== '') {
            return;
        }
        $question = mb_substr($question, 0, 500);

        $key = 'chatbot:' . sha1((string) request()->ip());
        $max = max(1, (int) config('services.chatbot.max_per_hour', 30));
        if (RateLimiter::tooManyAttempts($key, $max)) {
            $this->messages[] = ['role' => 'user', 'text' => $question];
            $this->messages[] = ['role' => 'assistant', 'text' => __('Vous avez envoyé beaucoup de messages. Merci de patienter un peu, ou contactez-nous via la [page Contact](:url).', ['url' => route('contact')])];
            $this->remember();

            return;
        }
        RateLimiter::hit($key, 3600);

        $reply = Assistant::reply($this->messages, $question);
        $this->messages[] = ['role' => 'user', 'text' => $question];
        $this->messages[] = ['role' => 'assistant', 'text' => $reply['text']];
        $this->messages = array_slice($this->messages, -30);
        $this->remember();
        $this->log($reply);
    }

    public function restart(): void
    {
        $this->messages = [];
        session()->forget(['chatbot.messages', 'chatbot.token']);
    }

    protected function remember(): void
    {
        session(['chatbot.messages' => $this->messages]);
    }

    protected function log(array $reply): void
    {
        try {
            $token = session('chatbot.token') ?? tap((string) Str::uuid(), fn ($t) => session(['chatbot.token' => $t]));
            $conversation = ChatConversation::firstOrNew(['token' => $token]);
            $usage = $reply['usage'];
            $conversation->fill([
                'visitor_hash' => hash('sha256', request()->ip() . '|' . config('app.key')),
                'messages' => $this->messages,
                'message_count' => count(array_filter($this->messages, fn ($m) => $m['role'] === 'user')),
                'mode' => $reply['mode'],
                'input_tokens' => $conversation->input_tokens + ($usage['input'] ?? 0),
                'output_tokens' => $conversation->output_tokens + ($usage['output'] ?? 0),
                'cache_read_tokens' => $conversation->cache_read_tokens + ($usage['cache_read'] ?? 0),
                'cache_write_tokens' => $conversation->cache_write_tokens + ($usage['cache_write'] ?? 0),
                'page_url' => $conversation->page_url ?? mb_substr((string) url()->previous(), 0, 255),
            ])->save();
        } catch (\Throwable $e) {
            report($e);
        }
    }

    /** Markdown minimal (gras, liens, listes) en HTML sûr : tout le reste est échappé. */
    public static function format(string $text): string
    {
        $html = e($text);
        $html = preg_replace('/\*\*(.+?)\*\*/s', '<strong>$1</strong>', $html);
        $html = preg_replace_callback('/\[([^\]]+)\]\(((?:https?:\/\/|\/)[^\s)]+)\)/', function ($m) {
            $url = html_entity_decode($m[2], ENT_QUOTES);
            $internal = str_starts_with($url, '/') || str_starts_with($url, url('/'));

            return '<a href="' . e($url) . '"' . ($internal ? '' : ' target="_blank" rel="noopener nofollow"') . '>' . $m[1] . '</a>';
        }, $html);
        $lines = preg_split('/\R/', $html);
        $out = '';
        $inList = false;
        foreach ($lines as $line) {
            if (preg_match('/^\s*[-•*]\s+(.*)$/', $line, $m)) {
                $out .= ($inList ? '' : '<ul>') . '<li>' . $m[1] . '</li>';
                $inList = true;
                continue;
            }
            if ($inList) {
                $out .= '</ul>';
                $inList = false;
            }
            $out .= trim($line) === '' ? '' : '<p>' . $line . '</p>';
        }

        return $out . ($inList ? '</ul>' : '');
    }

    public function render()
    {
        // Relais vers un conseiller : WhatsApp au numéro de l'université, avec la dernière question pré-remplie
        $whatsapp = null;
        if ($this->open && $this->messages) {
            $phone = \App\Models\Enterprise::current()?->phones()[0] ?? null;
            if ($phone) {
                $last = collect($this->messages)->where('role', 'user')->last()['text'] ?? '';
                $whatsapp = 'https://wa.me/' . preg_replace('/^0/', '243', preg_replace('/[^0-9]/', '', $phone))
                    . '?text=' . rawurlencode(__('Bonjour, je viens du site de l\'UPAC.') . ' ' . $last);
            }
        }

        return view('livewire.components.chatbot', [
            'name' => Assistant::name(),
            'enabled' => (bool) config('services.chatbot.enabled', true),
            'whatsapp' => $whatsapp,
        ]);
    }
}
