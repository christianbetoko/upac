{{-- Portrait d'un membre : photo + fiche complète (fonction, service, pays, accroche, biographie). --}}
@php
    $member = \App\Models\Member::findActive($data['member_id'] ?? null);
    $right = ($data['photo_position'] ?? 'left') === 'right';
@endphp
@if($member)
<div class="container">
    <div class="upac-pg-profile {{ $right ? 'is-right' : '' }} upac-reveal">
        <div class="upac-pg-profile-photo">
            @if($member->photoUrl())
                <img src="{{ $member->photoUrl() }}" alt="{{ $member->name }}" loading="lazy">
            @else
                <span class="upac-pg-person-initials">{{ $member->initials() }}</span>
            @endif
            @if($member->categoryLabel())
                <span class="upac-pg-profile-tag">{{ $member->categoryLabel() }}</span>
            @endif
        </div>
        <div class="upac-pg-profile-body">
            @include('livewire.pages.blocks._heading')
            <h3 class="upac-pg-profile-name">{{ $member->name }}</h3>
            @if($member->role)<p class="upac-pg-profile-role">{{ $member->role }}</p>@endif
            @include('livewire.pages.blocks._member-facts', ['member' => $member, 'skip' => ['Fonction', 'Catégorie']])
            @if(filled($data['content'] ?? null))
                <div class="upac-pg-rich">{!! str($data['content'])->sanitizeHtml() !!}</div>
            @endif
            @if(filled($data['button_label'] ?? null) && filled($data['button_url'] ?? null))
                <a class="rs-btn has-theme-yellow mt-3" href="{{ $data['button_url'] }}">{{ $data['button_label'] }}</a>
            @endif
        </div>
    </div>
</div>
@endif
