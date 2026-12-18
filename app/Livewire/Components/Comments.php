<?php

namespace App\Livewire\Components;

use App\Models\PublicComment;
use App\Models\User;
use App\Notifications\CommentSubmittedNotification;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\RateLimiter;
use Livewire\Attributes\On;
use Livewire\Component;

/**
 * Commentaires d'un contenu (actualité, communiqué, revue, événement, album, vidéo, podcast).
 * Un commentaire envoyé reste en attente : il n'apparaît qu'une fois approuvé au backoffice.
 */
class Comments extends Component
{
    public string $type = '';

    public ?int $targetId = null;

    public string $name = '';

    public string $email = '';

    public string $content = '';

    public bool $consent = false;

    /** Champ piège anti-robots. */
    public string $website = '';

    public bool $sent = false;

    public int $limit = 10;

    public function mount(string $type, ?int $targetId = null): void
    {
        $this->type = array_key_exists($type, PublicComment::TYPES) ? $type : '';
        $this->targetId = $targetId;
    }

    /** Galerie vidéos : la fenêtre de lecture indique la vidéo ouverte. */
    #[On('comments-target')]
    public function setTarget(string $type, int $id): void
    {
        if ($type === $this->type) {
            $this->targetId = $id;
            $this->sent = false;
            $this->limit = 10;
            $this->resetValidation();
        }
    }

    protected function rules(): array
    {
        return [
            'name' => 'required|string|min:2|max:80',
            'email' => 'required|email|max:160',
            'content' => 'required|string|min:3|max:2000',
            'consent' => 'accepted',
        ];
    }

    protected function messages(): array
    {
        return [
            'name.required' => __('Indiquez votre nom.'),
            'email.required' => __('Indiquez votre adresse email.'),
            'email.email' => __('Adresse email invalide.'),
            'content.required' => __('Écrivez votre commentaire.'),
            'content.min' => __('Votre commentaire est trop court.'),
            'content.max' => __('Votre commentaire ne doit pas dépasser 2 000 caractères.'),
            'consent.accepted' => __('Veuillez accepter pour continuer.'),
        ];
    }

    public function submit(): void
    {
        if ($this->website !== '' || ! $this->type || ! $this->targetId) {
            return;
        }
        $this->validate();

        $key = 'comment:' . sha1((string) request()->ip());
        if (RateLimiter::tooManyAttempts($key, 3)) {
            $this->addError('content', __('Vous avez envoyé plusieurs commentaires en peu de temps. Réessayez dans quelques minutes.'));

            return;
        }
        RateLimiter::hit($key, 600);

        $class = PublicComment::classFor($this->type);
        if (! $class || ! $class::whereKey($this->targetId)->exists()) {
            return;
        }

        $comment = PublicComment::create([
            'commentable_type' => $class,
            'commentable_id' => $this->targetId,
            'author_name' => trim(strip_tags($this->name)),
            'author_email' => mb_strtolower(trim($this->email)),
            'content' => trim(strip_tags($this->content)),
            'status' => 'pending',
            'visitor_hash' => hash('sha256', request()->ip() . '|' . config('app.key')),
            'locale' => app()->getLocale(),
        ]);

        try {
            $admins = User::where('is_admin', true)->get();
            if ($admins->isNotEmpty()) {
                Notification::send($admins, new CommentSubmittedNotification($comment));
            }
        } catch (\Throwable $e) {
            report($e);
        }

        $this->reset(['content', 'consent']);
        $this->sent = true;
    }

    public function more(): void
    {
        $this->limit += 10;
    }

    public function render()
    {
        $class = $this->type ? PublicComment::classFor($this->type) : null;
        $query = $class && $this->targetId
            ? PublicComment::approved()->where('commentable_type', $class)->where('commentable_id', $this->targetId)
            : null;

        return view('livewire.components.comments', [
            'total' => $query ? (clone $query)->count() : 0,
            'comments' => $query ? $query->latest('approved_at')->limit($this->limit)->get() : collect(),
        ]);
    }
}
