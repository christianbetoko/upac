@php
    $members = \App\Models\Member::forBlock($data);
    $cards = $members->mapWithKeys(fn ($m) => [$m->id => $m->toCard()]);
@endphp
<div class="container" x-data="{ cards: @js($cards), open: null }" @keydown.escape.window="open = null">
    @include('livewire.pages.blocks._heading', ['center' => true])
    <div class="upac-pg-people">
        @foreach($members as $member)
        @php($clickable = $member->hasProfile() || $member->department || $member->country)
        <article class="upac-pg-person upac-reveal {{ $clickable ? 'is-clickable' : '' }}" style="--d: {{ ($loop->index % 4) * 70 }}ms"
            @if($clickable) role="button" tabindex="0" @click="open = {{ $member->id }}" @keydown.enter="open = {{ $member->id }}" aria-label="Voir la fiche de {{ $member->name }}" @endif>
            <div class="upac-pg-person-photo">
                @if($member->photoUrl())
                    <img src="{{ $member->photoUrl() }}" alt="{{ $member->name }}" loading="lazy">
                @else
                    <span class="upac-pg-person-initials">{{ $member->initials() }}</span>
                @endif
                @if($clickable)<span class="upac-pg-person-more"><i class="ri-user-search-line" aria-hidden="true"></i> {{ __('Voir la fiche') }}</span>@endif
            </div>
            <h3>{{ $member->name }}</h3>
            @if($member->role)<p>{{ $member->role }}</p>@endif
            @if($member->department)<span class="upac-pg-person-group">{{ $member->department }}</span>@endif
            @if(filled($member->headline))<p class="upac-pg-person-headline">{{ $member->headline }}</p>@endif
        </article>
        @endforeach
    </div>

    <template x-teleport="body">
        <div class="upac-pg-member-modal" x-show="open !== null" x-transition.opacity x-cloak @click.self="open = null" role="dialog" aria-modal="true">
            <template x-if="open !== null">
                <div class="upac-pg-member-modal-card">
                    <button type="button" class="upac-pg-member-modal-close" @click="open = null" aria-label="{{ __('Fermer') }}"><i class="ri-close-line"></i></button>
                    <div class="upac-pg-member-modal-photo">
                        <template x-if="cards[open].photo"><img :src="cards[open].photo" :alt="cards[open].name"></template>
                        <template x-if="!cards[open].photo"><span class="upac-pg-person-initials" x-text="cards[open].initials"></span></template>
                    </div>
                    <div class="upac-pg-member-modal-body">
                        <h3 x-text="cards[open].name"></h3>
                        <p class="upac-pg-profile-role" x-show="cards[open].role" x-text="cards[open].role"></p>
                        <ul class="upac-pg-facts-list">
                            <template x-for="fact in cards[open].facts.filter(f => f[1] !== 'Fonction')" :key="fact[1]">
                                <li><i :class="fact[0]" aria-hidden="true"></i><span><small x-text="fact[1]"></small><span x-text="fact[2]"></span></span></li>
                            </template>
                        </ul>
                        <p class="upac-pg-facts-headline" x-show="cards[open].headline" x-text="cards[open].headline"></p>
                        <div class="upac-pg-facts-bio-text" x-show="cards[open].bio" x-text="cards[open].bio"></div>
                    </div>
                </div>
            </template>
        </div>
    </template>
</div>
