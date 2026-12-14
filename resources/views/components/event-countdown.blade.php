{{--
    Compte à rebours vers le début d'un événement (mis à jour chaque seconde).
    Utilisation : <x-event-countdown :event="$event" /> ; variante compacte : <x-event-countdown :event="$event" compact />
--}}
@props(['event', 'compact' => false])

@if($event->startsAt() && $event->startsAt()->isFuture())
<div {{ $attributes->merge(['class' => 'upac-countdown' . ($compact ? ' is-compact' : '')]) }}
     data-countdown="{{ $event->startsAt()->toIso8601String() }}" wire:ignore>
    @foreach(['days' => 'Jours', 'hours' => 'Heures', 'minutes' => 'Min', 'seconds' => 'Sec'] as $unit => $label)
    <div class="upac-countdown-box">
        <span class="upac-countdown-value" data-unit="{{ $unit }}">--</span>
        <span class="upac-countdown-label">{{ $label }}</span>
    </div>
    @endforeach
</div>

@once
<style>
    .upac-countdown { display: flex; gap: 10px; }
    .upac-countdown-box { min-width: 72px; padding: 12px 8px 10px; text-align: center; border-radius: 12px; background: rgba(255, 255, 255, .1); border: 1px solid rgba(255, 255, 255, .18); backdrop-filter: blur(6px); }
    .upac-countdown-value { display: block; font-family: var(--rs-ff-title); font-size: 30px; font-weight: 700; line-height: 1; color: #fff; font-variant-numeric: tabular-nums; }
    .upac-countdown-label { display: block; margin-top: 6px; font-size: 11px; letter-spacing: 1.5px; text-transform: uppercase; color: rgba(255, 255, 255, .7); }
    .upac-countdown.is-compact { gap: 6px; }
    .upac-countdown.is-compact .upac-countdown-box { min-width: 0; flex: 1; padding: 10px 4px 8px; background: var(--rs-bg-primary, var(--upac-cream)); border-color: transparent; }
    .upac-countdown.is-compact .upac-countdown-value { font-size: 22px; color: var(--rs-theme-blue, var(--upac-blue)); }
    .upac-countdown.is-compact .upac-countdown-label { color: var(--rs-text-secondary, var(--upac-muted)); font-size: 10px; }
    @media (max-width: 575px) { .upac-countdown-box { min-width: 0; flex: 1; } .upac-countdown-value { font-size: 24px; } }
</style>
<script>
    // Un seul minuteur pour toute la page : relit le DOM à chaque seconde, donc survit aux mises à jour Livewire
    if (!window.upacCountdownTimer) {
        const pad = (n) => String(n).padStart(2, '0');
        const tick = () => {
            document.querySelectorAll('[data-countdown]').forEach((el) => {
                let diff = Math.max(0, Math.floor((new Date(el.dataset.countdown) - Date.now()) / 1000));
                const values = {
                    days: Math.floor(diff / 86400),
                    hours: Math.floor(diff % 86400 / 3600),
                    minutes: Math.floor(diff % 3600 / 60),
                    seconds: diff % 60,
                };
                el.querySelectorAll('[data-unit]').forEach((span) => {
                    const v = values[span.dataset.unit];
                    span.textContent = span.dataset.unit === 'days' ? v : pad(v);
                });
                el.classList.toggle('is-done', diff === 0);
            });
        };
        tick();
        window.upacCountdownTimer = setInterval(tick, 1000);
    }
</script>
@endonce
@endif
