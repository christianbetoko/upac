<div class="container">
    @include('livewire.pages.blocks._heading', ['center' => true])
    <div class="upac-pg-people">
        @foreach($data['items'] ?? [] as $person)
        @php($photo = $img($person['photo'] ?? null))
        <article class="upac-pg-person upac-reveal" style="--d: {{ ($loop->index % 4) * 70 }}ms">
            <div class="upac-pg-person-photo">
                @if($photo)
                    <img src="{{ $photo }}" alt="{{ $person['name'] ?? '' }}" loading="lazy">
                @else
                    <span class="upac-pg-person-initials">{{ \Illuminate\Support\Str::of($person['name'] ?? '?')->replaceMatches('/^(Prof\.?|Professeur|C\.T|Madame|Monsieur|SEM)\s+/i', '')->explode(' ')->map(fn ($w) => mb_substr($w, 0, 1))->take(2)->join('') }}</span>
                @endif
            </div>
            <h3>{{ $person['name'] ?? '' }}</h3>
            @if(filled($person['role'] ?? null))<p>{{ $person['role'] }}</p>@endif
            @if(filled($person['group'] ?? null))<span class="upac-pg-person-group">{{ $person['group'] }}</span>@endif
        </article>
        @endforeach
    </div>
</div>
