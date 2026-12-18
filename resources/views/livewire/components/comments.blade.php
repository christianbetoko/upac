{{-- Commentaires modérés : seuls les commentaires approuvés au backoffice sont affichés. --}}
<section class="upac-cmt" id="commentaires" aria-labelledby="upac-cmt-title">
    <h2 id="upac-cmt-title" class="upac-cmt-title">
        <i class="ri-chat-3-line" aria-hidden="true"></i> {{ __('Commentaires') }}
        @if($total)<span class="upac-cmt-count">{{ $total }}</span>@endif
    </h2>

    @if($comments->isNotEmpty())
        <ol class="upac-cmt-list">
            @foreach($comments as $comment)
                <li class="upac-cmt-item" wire:key="cmt-{{ $comment->id }}">
                    <span class="upac-cmt-avatar" aria-hidden="true">{{ mb_strtoupper(mb_substr($comment->author_name, 0, 1)) }}</span>
                    <div class="upac-cmt-body">
                        <div class="upac-cmt-head">
                            <strong>{{ $comment->author_name }}</strong>
                            <time datetime="{{ ($comment->approved_at ?? $comment->created_at)->toIso8601String() }}">{{ $comment->created_at->translatedFormat('j F Y') }}</time>
                        </div>
                        <p>{!! nl2br(e($comment->content)) !!}</p>
                        @if($comment->admin_reply)
                            <div class="upac-cmt-reply">
                                <strong><i class="ri-reply-line" aria-hidden="true"></i> {{ __('Réponse de l\'UPAC') }}</strong>
                                <p>{!! nl2br(e($comment->admin_reply)) !!}</p>
                            </div>
                        @endif
                    </div>
                </li>
            @endforeach
        </ol>
        @if($total > $comments->count())
            <button type="button" class="upac-cmt-more" wire:click="more">{{ __('Voir plus de commentaires') }}</button>
        @endif
    @else
        <p class="upac-cmt-empty">{{ __('Aucun commentaire pour le moment. Soyez le premier à réagir !') }}</p>
    @endif

    @if($sent)
        <div class="upac-cmt-sent" role="status">
            <i class="ri-checkbox-circle-line" aria-hidden="true"></i>
            <div>
                <strong>{{ __('Merci pour votre commentaire !') }}</strong>
                <p>{{ __('Il sera publié après validation par notre équipe.') }}</p>
                <button type="button" wire:click="$set('sent', false)">{{ __('Écrire un autre commentaire') }}</button>
            </div>
        </div>
    @elseif($targetId)
        <form class="upac-cmt-form" wire:submit="submit" novalidate>
            <h3>{{ __('Laisser un commentaire') }}</h3>
            <p class="upac-cmt-note">{{ __('Votre adresse email ne sera jamais publiée. Les commentaires sont publiés après validation par notre équipe.') }}</p>
            <input type="text" wire:model="website" class="upac-cmt-hp" tabindex="-1" autocomplete="off" aria-hidden="true">
            <div class="upac-cmt-row">
                <label>
                    <span>{{ __('Nom') }} *</span>
                    <input type="text" wire:model="name" maxlength="80" autocomplete="name">
                    @error('name')<small class="upac-cmt-error">{{ $message }}</small>@enderror
                </label>
                <label>
                    <span>{{ __('Email') }} *</span>
                    <input type="email" wire:model="email" maxlength="160" autocomplete="email">
                    @error('email')<small class="upac-cmt-error">{{ $message }}</small>@enderror
                </label>
            </div>
            <label>
                <span>{{ __('Commentaire') }} *</span>
                <textarea wire:model="content" rows="4" maxlength="2000"></textarea>
                @error('content')<small class="upac-cmt-error">{{ $message }}</small>@enderror
            </label>
            <label class="upac-cmt-consent">
                <input type="checkbox" wire:model="consent">
                <span>{{ __('J\'accepte que mon nom et mon commentaire soient publiés après validation, et que mes données soient traitées selon la') }} <a href="{{ route('page', 'politique-de-confidentialite') }}" target="_blank">{{ __('politique de confidentialité') }}</a>.</span>
            </label>
            @error('consent')<small class="upac-cmt-error">{{ $message }}</small>@enderror
            <button type="submit" class="upac-cmt-submit" wire:loading.attr="disabled" wire:target="submit">
                <span wire:loading.remove wire:target="submit">{{ __('Envoyer mon commentaire') }}</span>
                <span wire:loading wire:target="submit">{{ __('Envoi en cours…') }}</span>
            </button>
        </form>
    @endif

    @once
        <style>
            .upac-cmt { margin-top: 40px; padding: 30px 32px; border-radius: 22px; background: #fff; box-shadow: 0 10px 30px -24px rgba(0, 31, 56, .45); color: #1d2433; text-align: left; }
            .upac-cmt-title { display: flex; align-items: center; gap: 10px; margin: 0 0 20px; font-size: 22px; color: var(--upac-navy, #001F38); }
            .upac-cmt-title i { color: #b9860a; }
            .upac-cmt-count { padding: 2px 10px; border-radius: 50px; background: #fff6dd; color: #8a6406; font-size: 14px; }
            .upac-cmt-list { list-style: none; margin: 0 0 18px; padding: 0; display: grid; gap: 18px; }
            .upac-cmt-item { display: flex; gap: 14px; }
            .upac-cmt-avatar { flex: none; display: inline-grid; place-items: center; width: 42px; height: 42px; border-radius: 50%; background: var(--upac-navy, #001F38); color: #fff; font-weight: 700; }
            .upac-cmt-body { flex: 1; min-width: 0; }
            .upac-cmt-head { display: flex; flex-wrap: wrap; gap: 4px 12px; align-items: baseline; }
            .upac-cmt-head strong { color: var(--upac-navy, #001F38); }
            .upac-cmt-head time { font-size: 13px; color: #8a94a6; }
            .upac-cmt-body p { margin: 4px 0 0; line-height: 1.6; word-wrap: break-word; }
            .upac-cmt-reply { margin-top: 10px; padding: 12px 14px; border-left: 3px solid var(--upac-yellow, #f5b81c); border-radius: 0 12px 12px 0; background: #f7f9fc; }
            .upac-cmt-reply strong { font-size: 14px; color: #0b4a86; }
            .upac-cmt-more { margin-bottom: 18px; padding: 9px 18px; border: 2px solid #e1e6ee; border-radius: 50px; background: #fff; font-weight: 600; color: var(--upac-navy, #001F38); cursor: pointer; }
            .upac-cmt-empty { margin: 0 0 18px; color: #6b7587; }
            .upac-cmt-form { display: grid; gap: 14px; padding-top: 20px; border-top: 1px solid #eef1f5; }
            .upac-cmt-form h3 { margin: 0; font-size: 18px; color: var(--upac-navy, #001F38); }
            .upac-cmt-note { margin: 0; font-size: 13.5px; color: #6b7587; }
            .upac-cmt-row { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; }
            .upac-cmt-form label > span { display: block; margin-bottom: 6px; font-weight: 600; font-size: 14px; }
            .upac-cmt-form input[type=text], .upac-cmt-form input[type=email], .upac-cmt-form textarea { width: 100%; padding: 11px 14px; border: 1px solid #d5dce7; border-radius: 12px; font-size: 15px; font-family: inherit; outline: none; background: #fff; }
            .upac-cmt-form input:focus, .upac-cmt-form textarea:focus { border-color: var(--upac-navy, #001F38); }
            .upac-cmt-consent { display: flex; gap: 10px; align-items: flex-start; font-size: 14px; color: #4d5767; }
            /* Le thème masque les cases à cocher natives (main.css) : on rend celle-ci visible */
            .upac-cmt-consent input[type=checkbox] { display: inline-block !important; flex: none; width: 18px; height: 18px; margin: 3px 0 0; appearance: auto; -webkit-appearance: checkbox; accent-color: var(--upac-navy, #001F38); cursor: pointer; }
            .upac-cmt-consent { cursor: pointer; }
            .upac-cmt-consent a { color: #0b4a86; text-decoration: underline; }
            .upac-cmt-error { display: block; margin-top: 4px; color: #b42318; font-weight: 600; }
            .upac-cmt-submit { justify-self: start; padding: 12px 24px; border: 0; border-radius: 50px; background: var(--upac-yellow, #f5b81c); color: var(--upac-navy, #001F38); font-weight: 700; cursor: pointer; }
            .upac-cmt-submit:disabled { opacity: .6; }
            .upac-cmt-hp { position: absolute !important; left: -9999px !important; width: 1px; height: 1px; opacity: 0; }
            .upac-cmt-sent { display: flex; gap: 14px; padding: 18px 20px; border-radius: 16px; background: #ecfdf3; color: #054f31; }
            .upac-cmt-sent i { font-size: 30px; color: #12b76a; }
            .upac-cmt-sent p { margin: 2px 0 8px; }
            .upac-cmt-sent button { padding: 0; border: 0; background: none; color: #0b4a86; font-weight: 600; text-decoration: underline; cursor: pointer; }
            @media (max-width: 575px) { .upac-cmt { padding: 22px 18px; } .upac-cmt-row { grid-template-columns: 1fr; } }
        </style>
    @endonce
</section>
