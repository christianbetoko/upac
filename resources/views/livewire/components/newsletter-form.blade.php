<div class="upac-nl is-{{ $variant }}">
    <div class="upac-nl-text">
        <span class="upac-nl-icon" aria-hidden="true"><i class="ri-mail-star-line"></i></span>
        <div>
            <h3>Restez informé(e) de la vie de l'UPAC</h3>
            <p>Actualités, événements, dates d'inscription et communiqués importants, directement dans votre boîte mail.</p>
        </div>
    </div>

    <div class="upac-nl-action" aria-live="polite">
        @if($state === 'sent')
            <div class="upac-nl-done">
                <i class="ri-mail-check-line" aria-hidden="true"></i>
                <div>
                    <strong>Vérifiez votre boîte mail</strong>
                    <span>Cliquez sur le lien reçu pour confirmer votre inscription (pensez aux spams).</span>
                </div>
                <button type="button" wire:click="again" aria-label="Inscrire une autre adresse"><i class="ri-refresh-line"></i></button>
            </div>
        @elseif($state === 'already')
            <div class="upac-nl-done">
                <i class="ri-checkbox-circle-line" aria-hidden="true"></i>
                <div>
                    <strong>Vous êtes déjà abonné(e) !</strong>
                    <span>Cette adresse reçoit déjà notre newsletter.</span>
                </div>
                <button type="button" wire:click="again" aria-label="Inscrire une autre adresse"><i class="ri-refresh-line"></i></button>
            </div>
        @else
            <form wire:submit="subscribe" class="upac-nl-form" novalidate>
                <label class="visually-hidden" for="nl-email-{{ $this->getId() }}">Votre adresse email</label>
                <div class="upac-nl-field {{ $errors->has('email') ? 'has-error' : '' }}">
                    <i class="ri-at-line" aria-hidden="true"></i>
                    <input id="nl-email-{{ $this->getId() }}" type="email" wire:model="email" placeholder="Votre adresse email" autocomplete="email" required>
                    <button type="submit" wire:loading.attr="disabled" wire:target="subscribe">
                        <span wire:loading.remove wire:target="subscribe">S'abonner</span>
                        <span wire:loading wire:target="subscribe"><i class="ri-loader-4-line upac-nl-spin"></i></span>
                        <i class="ri-send-plane-2-line" wire:loading.remove wire:target="subscribe" aria-hidden="true"></i>
                    </button>
                </div>
                {{-- Piège à robots : invisible pour les visiteurs --}}
                <input type="text" wire:model="website" tabindex="-1" autocomplete="off" aria-hidden="true" class="upac-nl-hp">
                @error('email')
                    <small class="upac-nl-error"><i class="ri-error-warning-line"></i> {{ $message }}</small>
                @else
                    <small class="upac-nl-note"><i class="ri-shield-check-line"></i> Pas de spam. Désinscription en un clic à tout moment.</small>
                @enderror
            </form>
        @endif
    </div>

    @once
    <style>
        .upac-nl { --yellow: var(--rs-theme-yellow, var(--upac-yellow)); --blue: var(--rs-theme-blue, var(--upac-blue)); display: grid; grid-template-columns: 1fr minmax(320px, 470px); align-items: center; gap: 28px 40px; }
        .upac-nl-text { display: flex; align-items: center; gap: 20px; }
        .upac-nl-icon { flex: none; display: inline-flex; width: 64px; height: 64px; align-items: center; justify-content: center; border-radius: 20px; background: var(--yellow); color: var(--upac-navy); font-size: 30px; box-shadow: 0 16px 30px -14px rgba(253,199,47,.7); }
        .upac-nl h3 { margin: 0 0 6px; font-size: clamp(20px, 2vw, 25px); line-height: 1.25; }
        .upac-nl p { margin: 0; font-size: 15px; line-height: 1.6; }
        .upac-nl-field { position: relative; display: flex; align-items: center; padding: 6px; border-radius: 60px; background: #fff; box-shadow: 0 18px 40px -26px rgba(0,0,0,.6); transition: box-shadow .25s; }
        .upac-nl-field:focus-within { box-shadow: 0 0 0 4px rgba(253,199,47,.45); }
        .upac-nl-field.has-error { box-shadow: 0 0 0 3px rgba(215,20,26,.55); }
        .upac-nl-field > i { padding: 0 6px 0 14px; color: var(--blue); font-size: 19px; }
        .upac-nl-field input { flex: 1; min-width: 0; height: 46px; border: 0; background: transparent; font-size: 15.5px; color: var(--upac-ink); }
        .upac-nl-field input:focus { outline: none; }
        .upac-nl-field button { flex: none; display: inline-flex; align-items: center; gap: 8px; height: 48px; padding: 0 22px; border: 0; border-radius: 50px; background: var(--blue); color: #fff; font-weight: 700; font-size: 15px; transition: background-color .3s, color .3s; }
        .upac-nl-field button:hover { background: var(--yellow); color: var(--upac-navy); }
        .upac-nl-field button:disabled { opacity: .7; }
        .upac-nl-spin { display: inline-block; animation: upac-nl-spin .8s linear infinite; }
        @keyframes upac-nl-spin { to { transform: rotate(360deg); } }
        .upac-nl-hp { position: absolute; left: -9999px; width: 1px; height: 1px; opacity: 0; }
        .upac-nl-note, .upac-nl-error { display: flex; align-items: center; gap: 6px; margin: 10px 0 0 14px; font-size: 13px; }
        .upac-nl-error { color: #ff8a8e; font-weight: 600; }
        .upac-nl-done { display: flex; align-items: center; gap: 14px; padding: 16px 18px; border-radius: 20px; animation: upac-nl-in .5s cubic-bezier(.2,.8,.2,1); }
        @keyframes upac-nl-in { from { opacity: 0; transform: translateY(10px) scale(.98); } }
        .upac-nl-done > i { flex: none; font-size: 32px; color: #3ee07f; }
        .upac-nl-done strong { display: block; font-size: 16px; }
        .upac-nl-done span { display: block; font-size: 13.5px; line-height: 1.5; }
        .upac-nl-done button { flex: none; margin-left: auto; display: inline-flex; width: 38px; height: 38px; align-items: center; justify-content: center; border: 0; border-radius: 50%; font-size: 17px; }

        /* Variante pied de page (fond sombre) */
        .upac-nl.is-footer { padding: 34px 38px; border-radius: 28px; background: linear-gradient(120deg, rgba(255,255,255,.09), rgba(255,255,255,.03)); border: 1px solid rgba(255,255,255,.1); }
        .upac-nl.is-footer h3 { color: #fff; }
        .upac-nl.is-footer p, .upac-nl.is-footer .upac-nl-note { color: rgba(255,255,255,.65); }
        .upac-nl.is-footer .upac-nl-done { background: rgba(255,255,255,.08); color: #fff; }
        .upac-nl.is-footer .upac-nl-done span { color: rgba(255,255,255,.7); }
        .upac-nl.is-footer .upac-nl-done button { background: rgba(255,255,255,.1); color: #fff; }

        /* Variante carte (fond bleu, dans les pages) */
        .upac-nl.is-card { position: relative; overflow: hidden; padding: 40px 44px; border-radius: 30px; background: radial-gradient(600px 300px at 100% 0%, rgba(253,199,47,.22), transparent 60%), linear-gradient(130deg, var(--upac-navy), var(--upac-blue)); color: #fff; }
        .upac-nl.is-card h3 { color: #fff; }
        .upac-nl.is-card p, .upac-nl.is-card .upac-nl-note { color: rgba(255,255,255,.72); }
        .upac-nl.is-card .upac-nl-field button { background: var(--yellow); color: var(--upac-navy); }
        .upac-nl.is-card .upac-nl-field button:hover { background: #fff; }
        .upac-nl.is-card .upac-nl-done { background: rgba(255,255,255,.1); }
        .upac-nl.is-card .upac-nl-done span { color: rgba(255,255,255,.75); }
        .upac-nl.is-card .upac-nl-done button { background: rgba(255,255,255,.14); color: #fff; }

        @media (max-width: 991px) { .upac-nl { grid-template-columns: 1fr; } }
        @media (max-width: 575px) {
            .upac-nl.is-footer, .upac-nl.is-card { padding: 26px 20px; border-radius: 22px; }
            .upac-nl-text { flex-direction: column; align-items: flex-start; gap: 14px; }
            .upac-nl-icon { width: 54px; height: 54px; font-size: 26px; border-radius: 16px; }
            .upac-nl-field button { padding: 0 16px; }
            .upac-nl-field button > span:first-child { display: none; }
            .upac-nl-note, .upac-nl-error { margin-left: 4px; }
        }
    </style>
    @endonce
</div>
