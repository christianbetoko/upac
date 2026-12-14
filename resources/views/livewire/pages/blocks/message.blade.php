@php
    $member = \App\Models\Member::findActive($data['member_id'] ?? null);
    $right = ($data['photo_position'] ?? 'left') === 'right';
    $showProfile = $data['show_profile'] ?? true;
    $signature = $data['signature'] ?? true;
@endphp
<div class="container">
    <div class="row g-4 g-lg-5 align-items-start {{ $right ? 'flex-row-reverse' : '' }}">
        @if($member)
        <div class="col-lg-5">
            <div class="upac-pg-sticky">
                <div class="upac-pg-portrait upac-reveal">
                    @if($member->photoUrl())
                        <img src="{{ $member->photoUrl() }}" alt="{{ $member->name }}" loading="lazy">
                    @else
                        <div class="upac-pg-person-photo" style="aspect-ratio: 4/5; border-radius: 26px"><span class="upac-pg-person-initials">{{ $member->initials() }}</span></div>
                    @endif
                    <div class="upac-pg-portrait-card">
                        <strong>{{ $member->name }}</strong>
                        @if($member->role)<span>{{ $member->role }}</span>@endif
                    </div>
                </div>
                @if($showProfile && ($member->hasProfile() || $member->department || $member->country))
                    @include('livewire.pages.blocks._member-facts', ['member' => $member, 'skip' => ['Fonction', 'Catégorie'], 'class' => 'upac-reveal is-under-portrait'])
                @endif
            </div>
        </div>
        @endif
        <div class="{{ $member ? 'col-lg-7' : 'col-lg-10 mx-auto' }}">
            @include('livewire.pages.blocks._heading')
            @if(filled($data['quote'] ?? null))
                <p class="upac-pg-pullquote upac-reveal">{{ $data['quote'] }}</p>
            @endif
            @if(filled($data['content'] ?? null))
                <div class="upac-pg-rich upac-reveal">{!! str($data['content'])->sanitizeHtml() !!}</div>
            @endif
            @if($member && $signature)
                <div class="upac-pg-signature upac-reveal">
                    @if($member->photoUrl())
                        <img src="{{ $member->photoUrl() }}" alt="" loading="lazy">
                    @else
                        <span class="upac-pg-portrait-initials">{{ $member->initials() }}</span>
                    @endif
                    <div>
                        <strong>{{ $member->name }}</strong>
                        @if($member->role)<span>{{ $member->role }}</span>@endif
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
