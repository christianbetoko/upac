{{-- Assistant du site (Will) : bulle en bas à droite, conversation conservée de page en page. --}}
<div class="upac-chat {{ $open ? 'is-open' : '' }}" @if(! $enabled) hidden @endif
     x-data="{ talking: false, timer: null }"
     x-init="$watch('$wire.messages', (list) => {
         $nextTick(() => { const b = $refs.body; if (b) b.scrollTop = b.scrollHeight });
         const last = list && list.length ? list[list.length - 1] : null;
         if (last && last.role !== 'user') {
             talking = true; clearTimeout(timer);
             timer = setTimeout(() => talking = false, Math.min(6000, Math.max(1600, (last.text || '').length * 30)));
         }
     })">

    @if($open)
        <section class="upac-chat-panel" role="dialog" aria-label="Discussion avec {{ $name }}, assistant de l'UPAC">
            <header class="upac-chat-head">
                <span class="upac-chat-avatar" aria-hidden="true" :class="{ 'is-talking': talking }" wire:loading.class="is-talking" wire:target="send, ask">@include('partials.will-robot', ['size' => 30])</span>
                <div class="upac-chat-title">
                    <strong>{{ $name }}</strong>
                    <span wire:loading.remove wire:target="send, ask"><i class="upac-chat-dot"></i> <span x-text="talking ? @js(__('répond…')) : @js(__('Assistant virtuel de l\'UPAC'))">{{ __('Assistant virtuel de l\'UPAC') }}</span></span>
                    <span wire:loading wire:target="send, ask"><i class="upac-chat-dot"></i> {{ __('écrit…') }}</span>
                </div>
                @if($messages)
                    <button type="button" class="upac-chat-icon" wire:click="restart" title="{{ __('Nouvelle conversation') }}" aria-label="{{ __('Nouvelle conversation') }}"><i class="ri-refresh-line"></i></button>
                @endif
                <button type="button" class="upac-chat-icon" wire:click="toggle" aria-label="{{ __('Fermer la discussion') }}"><i class="ri-close-line"></i></button>
            </header>

            <div class="upac-chat-body" x-ref="body" x-init="$el.scrollTop = $el.scrollHeight" aria-live="polite">
                <div class="upac-chat-msg is-bot">
                    <p>{{ __('Mbote ! Je suis') }} <strong>{{ $name }}</strong>{{ __(', l\'assistant virtuel de l\'Université Panafricaine du Congo. Posez-moi vos questions sur les formations, l\'admission ou la vie à l\'UPAC.') }}</p>
                </div>

                @foreach($messages as $message)
                    <div class="upac-chat-msg {{ $message['role'] === 'user' ? 'is-user' : 'is-bot' }}" wire:key="chat-{{ $loop->index }}">
                        @if($message['role'] === 'user')
                            <p>{{ $message['text'] }}</p>
                        @else
                            {!! \App\Livewire\Components\Chatbot::format($message['text']) !!}
                        @endif
                    </div>
                @endforeach

                <div class="upac-chat-typing is-talking" wire:loading.flex wire:target="send, ask">
                    <span class="upac-chat-typing-bot" aria-hidden="true">@include('partials.will-robot', ['size' => 26])</span>
                    <div class="upac-chat-msg is-bot is-typing" aria-label="{{ $name }} {{ __('écrit…') }}">
                        <span></span><span></span><span></span>
                    </div>
                </div>

                @if(! $messages)
                    <div class="upac-chat-suggestions" wire:loading.remove wire:target="send, ask">
                        @foreach(['Comment s\'inscrire ?', 'Quelles filières proposez-vous ?', 'Combien coûte l\'inscription ?', 'Où se trouve l\'université ?'] as $suggestion)
                            <button type="button" wire:click="ask(@js($suggestion))">{{ $suggestion }}</button>
                        @endforeach
                    </div>
                @endif
            </div>

            @if($whatsapp)
                <a class="upac-chat-human" href="{{ $whatsapp }}" target="_blank" rel="noopener">
                    <i class="ri-whatsapp-line" aria-hidden="true"></i> {{ __('Parler à un conseiller sur WhatsApp') }}
                </a>
            @endif

            <form class="upac-chat-form" wire:submit="send">
                <input type="text" wire:model="website" class="upac-chat-hp" tabindex="-1" autocomplete="off" aria-hidden="true">
                <label for="upac-chat-input" class="visually-hidden">{{ __('Votre question') }}</label>
                <input id="upac-chat-input" type="text" wire:model="question" maxlength="500" placeholder="{{ __('Écrivez votre question…') }}" autocomplete="off" required
                       wire:loading.attr="disabled" wire:target="send, ask" x-init="$el.focus()">
                <button type="submit" aria-label="{{ __('Envoyer') }}" wire:loading.attr="disabled" wire:target="send, ask"><i class="ri-send-plane-2-fill"></i></button>
            </form>
            <p class="upac-chat-note">{{ $name }} peut se tromper : vérifiez les informations importantes auprès de l'université.</p>
        </section>
    @endif

    <button type="button" class="upac-chat-launcher" wire:click="toggle" aria-label="{{ $open ? 'Fermer la discussion' : 'Discuter avec ' . $name . ', l\'assistant de l\'UPAC' }}" aria-expanded="{{ $open ? 'true' : 'false' }}">
        @if($open)
            <i class="ri-close-line" aria-hidden="true"></i>
        @else
            <span class="upac-chat-launcher-bot">@include('partials.will-robot', ['size' => 34])<span class="upac-chat-launcher-online" aria-hidden="true"></span></span>
        @endif
        @unless($open)<span class="upac-chat-launcher-label">{{ __('Une question ?') }}</span>@endunless
    </button>

    @once
        <style>
            /* Au-dessus du bouton « haut de page » du thème (42 px, à 20 px du bas et du bord droit) */
            .upac-chat { position: fixed; right: 20px; bottom: 78px; z-index: 9990; font-family: inherit; --chat-navy: var(--upac-navy, #001F38); --chat-yellow: var(--upac-yellow, #f5b81c); }
            .upac-chat-launcher { display: inline-flex; align-items: center; gap: 10px; height: 58px; padding: 0 22px 0 18px; border: 0; border-radius: 50px; background: var(--chat-navy); color: #fff; font-weight: 700; font-size: 15px; box-shadow: 0 14px 30px -10px rgba(0, 31, 56, .6); cursor: pointer; transition: transform .25s, box-shadow .25s; }
            .upac-chat-launcher i { font-size: 26px; color: var(--chat-yellow); }
            .upac-chat-launcher:hover { transform: translateY(-3px); box-shadow: 0 18px 34px -10px rgba(0, 31, 56, .7); }
            .upac-chat.is-open .upac-chat-launcher { width: 58px; padding: 0; justify-content: center; }
            .upac-chat-panel { position: absolute; right: 0; bottom: 74px; width: 380px; max-width: calc(100vw - 32px); height: min(600px, calc(100vh - 175px)); display: flex; flex-direction: column; overflow: hidden; border-radius: 22px; background: #fff; box-shadow: 0 30px 70px -20px rgba(0, 31, 56, .45); animation: upacChatIn .25s ease-out; }
            @keyframes upacChatIn { from { opacity: 0; transform: translateY(14px) scale(.98); } to { opacity: 1; transform: none; } }
            .upac-chat-head { display: flex; align-items: center; gap: 12px; padding: 16px 16px 16px 18px; background: linear-gradient(135deg, var(--chat-navy), #0b4a86); color: #fff; }
            .upac-chat-avatar { flex: none; display: inline-flex; align-items: center; justify-content: center; width: 44px; height: 44px; border-radius: 50%; background: rgba(255, 255, 255, .12); box-shadow: inset 0 0 0 1px rgba(255, 255, 255, .2); }
            .upac-chat-launcher-bot { position: relative; display: inline-flex; transition: transform .4s cubic-bezier(.34, 1.56, .64, 1); }
            .upac-chat-launcher:hover .upac-chat-launcher-bot { transform: rotate(-12deg) scale(1.08); }
            .upac-chat-launcher-online { position: absolute; right: -1px; bottom: 2px; width: 11px; height: 11px; border-radius: 50%; background: #3ddc84; box-shadow: 0 0 0 2px var(--chat-navy); }
            .upac-chat-launcher-online::after { content: ''; position: absolute; inset: 0; border-radius: 50%; background: #3ddc84; animation: upacChatOnline 2s ease-out infinite; }
            @keyframes upacChatOnline { from { transform: scale(1); opacity: .7; } to { transform: scale(2.4); opacity: 0; } }
            .upac-chat-title { flex: 1; min-width: 0; line-height: 1.25; }
            .upac-chat-title strong { display: block; font-size: 16px; color: #fff; }
            .upac-chat-title span { font-size: 12.5px; color: rgba(255, 255, 255, .8); }
            .upac-chat-dot { display: inline-block; width: 8px; height: 8px; margin-right: 4px; border-radius: 50%; background: #3ddc84; vertical-align: middle; }
            .upac-chat-icon { display: inline-flex; align-items: center; justify-content: center; width: 34px; height: 34px; border: 0; border-radius: 50%; background: rgba(255, 255, 255, .12); color: #fff; font-size: 18px; cursor: pointer; }
            .upac-chat-icon:hover { background: rgba(255, 255, 255, .24); }
            .upac-chat-body { flex: 1; overflow-y: auto; padding: 18px 16px; background: #f5f7fb; display: flex; flex-direction: column; gap: 10px; overscroll-behavior: contain; }
            .upac-chat-msg { max-width: 86%; padding: 11px 14px; border-radius: 16px; font-size: 14.5px; line-height: 1.55; color: #1d2433; word-wrap: break-word; }
            .upac-chat-msg p { margin: 0 0 6px; } .upac-chat-msg p:last-child { margin-bottom: 0; }
            .upac-chat-msg ul { margin: 4px 0 6px; padding-left: 18px; } .upac-chat-msg li { margin-bottom: 3px; }
            .upac-chat-msg a { color: #0b4a86; font-weight: 600; text-decoration: underline; }
            .upac-chat-msg.is-bot { align-self: flex-start; background: #fff; border-bottom-left-radius: 4px; box-shadow: 0 2px 6px rgba(0, 31, 56, .06); }
            .upac-chat-msg.is-user { align-self: flex-end; background: var(--chat-navy); color: #fff; border-bottom-right-radius: 4px; }
            /* Le thème colore les paragraphes en gris : on force le blanc dans les bulles du visiteur */
            .upac-chat-msg.is-user, .upac-chat-msg.is-user p, .upac-chat-msg.is-user a { color: #fff !important; }
            .upac-chat-typing { align-self: flex-start; align-items: flex-end; gap: 8px; }
            .upac-chat-typing-bot { flex: none; display: grid; place-items: center; width: 34px; height: 34px; border-radius: 50%; background: var(--chat-navy); box-shadow: 0 4px 10px -4px rgba(0, 31, 56, .5); }
            .upac-chat-typing .upac-chat-msg.is-typing { display: flex; }
            .upac-chat-msg.is-typing { gap: 5px; align-items: center; padding: 14px 16px; }
            .upac-chat-msg.is-typing span { width: 7px; height: 7px; border-radius: 50%; background: #9aa6b8; animation: upacChatDot 1.2s infinite ease-in-out; }
            .upac-chat-msg.is-typing span:nth-child(2) { animation-delay: .15s; } .upac-chat-msg.is-typing span:nth-child(3) { animation-delay: .3s; }
            @keyframes upacChatDot { 0%, 80%, 100% { opacity: .3; transform: translateY(0); } 40% { opacity: 1; transform: translateY(-4px); } }
            .upac-chat-suggestions { display: flex; flex-wrap: wrap; gap: 8px; margin-top: 4px; }
            .upac-chat-suggestions button { padding: 8px 13px; border: 1px solid #cfd8e6; border-radius: 50px; background: #fff; color: var(--chat-navy); font-size: 13.5px; font-weight: 600; cursor: pointer; transition: background .2s, border-color .2s; }
            .upac-chat-suggestions button:hover { background: #fff6dd; border-color: var(--chat-yellow); }
            .upac-chat-form { display: flex; gap: 8px; padding: 12px; border-top: 1px solid #e6ebf2; background: #fff; }
            .upac-chat-form input[type=text] { flex: 1; min-width: 0; height: 44px; padding: 0 14px; border: 1px solid #d5dce7; border-radius: 50px; font-size: 14.5px; outline: none; }
            .upac-chat-form input[type=text]:focus { border-color: var(--chat-navy); }
            .upac-chat-form button { flex: none; width: 44px; height: 44px; border: 0; border-radius: 50%; background: var(--chat-yellow); color: var(--chat-navy); font-size: 19px; cursor: pointer; }
            .upac-chat-form button:disabled, .upac-chat-form input:disabled { opacity: .6; }
            .upac-chat-hp { position: absolute !important; left: -9999px !important; width: 1px; height: 1px; opacity: 0; }
            .upac-chat-human { display: flex; align-items: center; justify-content: center; gap: 8px; margin: 0; padding: 9px 12px; border-top: 1px solid #e6ebf2; background: #f3fbf6; color: #128c4a; font-size: 13.5px; font-weight: 700; text-decoration: none; }
            .upac-chat-human:hover { background: #e4f6ea; color: #0d6e3a; }
            .upac-chat-human i { font-size: 18px; }
            .upac-chat-note { margin: 0; padding: 0 14px 10px; background: #fff; font-size: 11.5px; color: #7a8699; text-align: center; }
            @media (max-width: 575px) {
                .upac-chat { right: 20px; bottom: 76px; }
                .upac-chat-launcher-label { display: none; }
                .upac-chat-launcher { width: 56px; height: 56px; padding: 0; justify-content: center; }
                .upac-chat-panel { position: fixed; inset: 0; width: 100%; max-width: none; height: 100%; border-radius: 0; bottom: 0; }
                .upac-chat.is-open .upac-chat-launcher { display: none; }
            }
            @media (prefers-reduced-motion: reduce) { .upac-chat-panel, .upac-chat-msg.is-typing span, .upac-chat-launcher-online::after { animation: none; } }
        </style>
    @endonce
</div>
