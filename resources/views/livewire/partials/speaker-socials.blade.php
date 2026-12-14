@php
    $links = collect([
        'linkedin' => 'ri-linkedin-fill',
        'facebook' => 'ri-facebook-fill',
        'twitter' => 'ri-twitter-x-line',
        'instagram' => 'ri-instagram-line',
        'youtube' => 'ri-youtube-fill',
        'tiktok' => 'ri-tiktok-fill',
    ])->filter(fn ($icon, $field) => filled($speaker->{$field}));
@endphp
@if($links->isNotEmpty())
<div class="upac-speaker-socials">
    @foreach($links as $field => $icon)
        <a href="{{ $speaker->{$field} }}" target="_blank" rel="noopener" aria-label="{{ ucfirst($field) }} de {{ $speaker->name }}"><i class="{{ $icon }}"></i></a>
    @endforeach
</div>
@endif
