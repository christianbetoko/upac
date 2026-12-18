{{-- Will, l'assistant de l'UPAC : petit robot (tête jaune, visière bleu nuit, yeux qui clignent). --}}
<svg class="will-bot {{ $class ?? '' }}" viewBox="0 0 48 48" width="{{ $size ?? 32 }}" height="{{ $size ?? 32 }}" aria-hidden="true" focusable="false">
    <line x1="24" y1="6" x2="24" y2="12" stroke="#FDC72F" stroke-width="2.4" stroke-linecap="round"/>
    <circle class="will-bot-antenna" cx="24" cy="5" r="3.2" fill="#FF5A5F"/>
    <rect x="4.5" y="21" width="5" height="11" rx="2.5" fill="#F5A623"/>
    <rect x="38.5" y="21" width="5" height="11" rx="2.5" fill="#F5A623"/>
    <rect x="8.5" y="11.5" width="31" height="29" rx="11" fill="#FDC72F"/>
    <rect x="12.5" y="17.5" width="23" height="13.5" rx="6.75" fill="#001F38"/>
    <g class="will-bot-eyes">
        <ellipse cx="19" cy="24.2" rx="2.7" ry="3.1" fill="#6FE7FF"/>
        <ellipse cx="29" cy="24.2" rx="2.7" ry="3.1" fill="#6FE7FF"/>
    </g>
    <path d="M20 35.2 Q24 38 28 35.2" fill="none" stroke="#001F38" stroke-width="2.2" stroke-linecap="round"/>
</svg>
@once
    <style>
        .will-bot { display: block; overflow: visible; }
        .will-bot-eyes { transform-box: fill-box; transform-origin: center; animation: will-bot-blink 4.5s infinite; }
        .will-bot-antenna { transform-box: fill-box; transform-origin: center; animation: will-bot-ping 2.4s ease-in-out infinite; }
        @keyframes will-bot-blink { 0%, 92%, 100% { transform: scaleY(1); } 95% { transform: scaleY(.1); } }
        @keyframes will-bot-ping { 0%, 100% { transform: scale(1); filter: none; } 50% { transform: scale(1.25); filter: drop-shadow(0 0 3px #FF5A5F); } }
        @media (prefers-reduced-motion: reduce) { .will-bot-eyes, .will-bot-antenna { animation: none; } }
    </style>
@endonce
