{{-- Fiche d'un membre : fonction, service, pays, accroche et biographie (tirés de « Membres de l'UPAC »). --}}
@php
    $skip = $skip ?? [];
    $facts = array_values(array_filter($member->facts(), fn ($f) => ! in_array($f[1], $skip, true)));
    $bioLong = mb_strlen(strip_tags((string) $member->bio)) > 420;
@endphp
<div class="upac-pg-facts {{ $class ?? '' }}">
    @if($facts)
    <ul class="upac-pg-facts-list">
        @foreach($facts as [$icon, $label, $value])
            <li><i class="{{ $icon }}" aria-hidden="true"></i><span><small>{{ $label }}</small>{{ $value }}</span></li>
        @endforeach
    </ul>
    @endif
    @if(filled($member->headline))
        <p class="upac-pg-facts-headline">{{ $member->headline }}</p>
    @endif
    @if(filled($member->bio))
        <div class="upac-pg-facts-bio" @if($bioLong) x-data="{ open: false }" :class="{ 'is-open': open }" @endif>
            <div class="upac-pg-facts-bio-text">{!! nl2br(e($member->bio)) !!}</div>
            @if($bioLong)
                <button type="button" class="upac-pg-facts-more" @click="open = !open" x-text="open ? 'Réduire' : 'Lire la suite'">{{ __('Lire la suite') }}</button>
            @endif
        </div>
    @endif
</div>
