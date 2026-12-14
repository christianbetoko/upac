@php($photo = $img($data['photo'] ?? null))
<div class="container">
    <figure class="upac-pg-quote-box upac-reveal">
        <i class="ri-double-quotes-l"></i>
        <blockquote>{{ $data['text'] ?? '' }}</blockquote>
        @if(filled($data['author'] ?? null))
        <figcaption class="upac-pg-quote-author">
            @if($photo)<img src="{{ $photo }}" alt="{{ $data['author'] }}" loading="lazy">@endif
            <span class="d-block">
                <strong>{{ $data['author'] }}</strong>
                @if(filled($data['role'] ?? null))<span>{{ $data['role'] }}</span>@endif
            </span>
        </figcaption>
        @endif
    </figure>
</div>
