@php($style = $data['style'] ?? 'icon')
<div class="container">
    @include('livewire.pages.blocks._heading', ['center' => true])
    <div class="upac-pg-cards" style="--cols: {{ (int) ($data['columns'] ?? 3) ?: 3 }}">
        @foreach($data['items'] ?? [] as $item)
        <article class="upac-pg-card upac-reveal" style="--d: {{ ($loop->index % 4) * 80 }}ms">
            @if($style === 'number')
                <span class="upac-pg-card-num">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
            @elseif($style === 'color')
                <span class="upac-pg-card-swatch" style="background: {{ preg_match('/^#[0-9a-f]{3,8}$/i', $item['color'] ?? '') ? $item['color'] : 'var(--upac-blue)' }}"></span>
            @elseif(filled($item['icon'] ?? null))
                <span class="upac-pg-card-icon"><i class="{{ preg_replace('/[^a-z0-9\- ]/i', '', $item['icon']) }}"></i></span>
            @endif
            <h3>{{ $item['title'] ?? '' }}</h3>
            @if(filled($item['text'] ?? null))<p>{{ $item['text'] }}</p>@endif
        </article>
        @endforeach
    </div>
</div>
