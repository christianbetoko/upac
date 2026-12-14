@php
    $photo = $img($data['photo'] ?? null);
    $right = ($data['photo_position'] ?? 'left') === 'right';
@endphp
<div class="container">
    <div class="row g-4 g-lg-5 align-items-start {{ $right ? 'flex-row-reverse' : '' }}">
        <div class="col-lg-5">
            <div class="upac-pg-sticky">
                <div class="upac-pg-portrait upac-reveal">
                    @if($photo)
                        <img src="{{ $photo }}" alt="{{ $data['name'] ?? '' }}" loading="lazy">
                    @else
                        <div class="upac-pg-person-photo" style="aspect-ratio: 4/5; border-radius: 26px"><span class="upac-pg-person-initials">{{ \Illuminate\Support\Str::of($data['name'] ?? '?')->explode(' ')->map(fn ($w) => mb_substr($w, 0, 1))->take(2)->join('') }}</span></div>
                    @endif
                    <div class="upac-pg-portrait-card">
                        <strong>{{ $data['name'] ?? '' }}</strong>
                        @if(filled($data['role'] ?? null))<span>{{ $data['role'] }}</span>@endif
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-7">
            @include('livewire.pages.blocks._heading')
            @if(filled($data['quote'] ?? null))
                <p class="upac-pg-pullquote upac-reveal">{{ $data['quote'] }}</p>
            @endif
            @if(filled($data['content'] ?? null))
                <div class="upac-pg-rich upac-reveal">{!! str($data['content'])->sanitizeHtml() !!}</div>
            @endif
        </div>
    </div>
</div>
