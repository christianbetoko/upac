@if(filled($data['eyebrow'] ?? null) || filled($data['title'] ?? null) || filled($data['intro'] ?? null))
<div class="upac-pg-head {{ ($center ?? false) ? 'upac-pg-head-center' : '' }} upac-reveal">
    @if(filled($data['eyebrow'] ?? null))<span class="upac-pg-eyebrow">{{ $data['eyebrow'] }}</span>@endif
    @if(filled($data['title'] ?? null))<h2 class="upac-pg-h2">{{ $data['title'] }}</h2>@endif
    @if(filled($data['intro'] ?? null))<p class="upac-pg-intro">{{ $data['intro'] }}</p>@endif
</div>
@endif
