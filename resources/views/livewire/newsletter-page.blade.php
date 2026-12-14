@php
    $screens = [
        'confirmed' => ['ri-mail-check-line', 'is-ok', 'Inscription confirmée !', 'Merci ! Vous recevrez désormais les actualités, événements et communiqués importants de l\'Université Panafricaine du Congo.'],
        'resubscribed' => ['ri-mail-check-line', 'is-ok', 'Heureux de vous revoir !', 'Votre abonnement à la newsletter de l\'UPAC est de nouveau actif.'],
        'ask' => ['ri-mail-close-line', 'is-warn', 'Se désinscrire de la newsletter ?', 'Vous ne recevrez plus nos actualités ni nos communiqués par email. Vous pourrez vous réabonner à tout moment.'],
        'unsubscribed' => ['ri-mail-forbid-line', 'is-muted', 'Vous êtes désinscrit(e)', 'Votre adresse ne recevra plus la newsletter de l\'UPAC. Nous espérons vous revoir bientôt.'],
        'invalid' => ['ri-link-unlink', 'is-warn', 'Lien invalide ou expiré', 'Ce lien ne correspond à aucune inscription. Vous pouvez vous inscrire à nouveau depuis le bas de n\'importe quelle page du site.'],
    ];
    [$icon, $tone, $heading, $text] = $screens[$result] ?? $screens['invalid'];
@endphp

<div>
    <x-upac-hero
        kicker="Newsletter"
        title="La lettre d'information <em>de l'UPAC</em>"
        :image="asset('storage/pages/seed/facade-upac.jpg')"
        :crumbs="['Newsletter']" />

    <main class="upac-nlp">
        <div class="container">
            <div class="upac-nlp-card {{ $tone }}" wire:key="nl-{{ $result }}">
                <span class="upac-nlp-icon" aria-hidden="true"><i class="{{ $icon }}"></i></span>
                <h2>{{ $heading }}</h2>
                <p>{{ $text }}</p>

                <div class="upac-nlp-actions">
                    @if($result === 'ask')
                        <button type="button" wire:click="unsubscribe" class="upac-nlp-btn is-danger" wire:loading.attr="disabled">
                            <i class="ri-logout-box-r-line" aria-hidden="true"></i> Confirmer la désinscription
                        </button>
                        <a href="{{ route('home') }}" class="upac-nlp-btn is-ghost">Rester abonné(e)</a>
                    @elseif($result === 'unsubscribed')
                        <button type="button" wire:click="resubscribe" class="upac-nlp-btn" wire:loading.attr="disabled">
                            <i class="ri-refresh-line" aria-hidden="true"></i> Me réabonner
                        </button>
                        <a href="{{ route('home') }}" class="upac-nlp-btn is-ghost">Retour à l'accueil</a>
                    @else
                        <a href="{{ route('blog') }}" class="upac-nlp-btn"><i class="ri-article-line" aria-hidden="true"></i> Lire nos actualités</a>
                        <a href="{{ route('events') }}" class="upac-nlp-btn is-ghost">Voir les événements</a>
                    @endif
                </div>
            </div>
        </div>
    </main>

    <style>
        .upac-nlp { padding: 10px 0 110px; background: var(--upac-cream); }
        .upac-nlp-card { position: relative; max-width: 640px; margin: -40px auto 0; padding: 50px 44px; border-radius: 30px; background: #fff; text-align: center; box-shadow: 0 40px 80px -50px rgba(0,31,56,.6); animation: upac-nlp-in .7s cubic-bezier(.2,.8,.2,1) both; }
        @keyframes upac-nlp-in { from { opacity: 0; transform: translateY(24px); } }
        .upac-nlp-icon { display: inline-flex; width: 96px; height: 96px; align-items: center; justify-content: center; margin-bottom: 22px; border-radius: 50%; font-size: 44px; }
        .upac-nlp-card.is-ok .upac-nlp-icon { background: rgba(21,166,86,.12); color: var(--upac-green); box-shadow: 0 0 0 12px rgba(21,166,86,.06); }
        .upac-nlp-card.is-warn .upac-nlp-icon { background: rgba(253,199,47,.2); color: #b7860a; box-shadow: 0 0 0 12px rgba(253,199,47,.08); }
        .upac-nlp-card.is-muted .upac-nlp-icon { background: var(--upac-cream); color: var(--upac-blue); }
        .upac-nlp-card h2 { margin: 0 0 12px; font-size: clamp(26px, 3vw, 34px); color: var(--upac-ink); }
        .upac-nlp-card p { max-width: 480px; margin: 0 auto; font-size: 16.5px; line-height: 1.7; color: var(--upac-muted); }
        .upac-nlp-actions { display: flex; flex-wrap: wrap; justify-content: center; gap: 12px; margin-top: 30px; }
        .upac-nlp-btn { display: inline-flex; align-items: center; gap: 8px; padding: 14px 24px; border: 0; border-radius: 50px; background: var(--upac-blue); color: #fff; font-weight: 700; transition: background-color .3s, color .3s, transform .3s; }
        .upac-nlp-btn:hover { background: var(--upac-yellow); color: var(--upac-navy); transform: translateY(-2px); }
        .upac-nlp-btn.is-ghost { background: var(--upac-cream); color: var(--upac-blue); }
        .upac-nlp-btn.is-danger { background: var(--upac-red); }
        .upac-nlp-btn.is-danger:hover { background: #a80f14; color: #fff; }
        @media (max-width: 575px) { .upac-nlp-card { padding: 36px 22px; border-radius: 24px; } }
    </style>
</div>
