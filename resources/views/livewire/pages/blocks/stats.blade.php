<div class="container">
    <div class="upac-pg-stats upac-reveal">
        @foreach($data['items'] ?? [] as $stat)
        <div class="upac-pg-stat">
            <strong><span @if(is_numeric($stat['value'] ?? null)) data-count="{{ $stat['value'] }}" @endif>{{ $stat['value'] ?? '' }}</span>@if(filled($stat['suffix'] ?? null))<small>{{ $stat['suffix'] }}</small>@endif</strong>
            <span>{{ $stat['label'] ?? '' }}</span>
        </div>
        @endforeach
    </div>
</div>
