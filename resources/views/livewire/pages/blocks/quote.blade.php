@php
    $member = \App\Models\Member::findActive($data['member_id'] ?? null);
    $author = $member?->name ?? ($data['author'] ?? null);
    $role = $member ? $member->role : ($data['role'] ?? null);
    $photo = $member?->photoUrl();
@endphp
<div class="container">
    <figure class="upac-pg-quote-box upac-reveal">
        <i class="ri-double-quotes-l"></i>
        <blockquote>{{ $data['text'] ?? '' }}</blockquote>
        @if(filled($author))
        <figcaption class="upac-pg-quote-author">
            @if($photo)<img src="{{ $photo }}" alt="{{ $author }}" loading="lazy">@endif
            <span class="d-block">
                <strong>{{ $author }}</strong>
                @if(filled($role))<span>{{ $role }}</span>@endif
            </span>
        </figcaption>
        @endif
    </figure>
</div>
