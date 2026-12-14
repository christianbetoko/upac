@php($members = \App\Models\Member::forBlock($data))
<div class="container">
    @include('livewire.pages.blocks._heading', ['center' => true])
    <div class="upac-pg-people">
        @foreach($members as $member)
        <article class="upac-pg-person upac-reveal" style="--d: {{ ($loop->index % 4) * 70 }}ms">
            <div class="upac-pg-person-photo">
                @if($member->photoUrl())
                    <img src="{{ $member->photoUrl() }}" alt="{{ $member->name }}" loading="lazy">
                @else
                    <span class="upac-pg-person-initials">{{ $member->initials() }}</span>
                @endif
            </div>
            <h3>{{ $member->name }}</h3>
            @if($member->role)<p>{{ $member->role }}</p>@endif
            @if($member->department)<span class="upac-pg-person-group">{{ $member->department }}</span>@endif
        </article>
        @endforeach
    </div>
</div>
