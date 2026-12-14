@php($image = $img($data['image'] ?? null))
<div class="container">
    <div class="upac-pg-cta-box upac-reveal {{ $image ? 'has-image' : '' }}" @if($image) style="background-image: url('{{ $image }}')" @endif>
        <div>
            <h2>{{ $data['title'] ?? '' }}</h2>
            @if(filled($data['text'] ?? null))<p>{{ $data['text'] }}</p>@endif
        </div>
        @if(filled($data['button_label'] ?? null) && filled($data['button_url'] ?? null))
            <a href="{{ $data['button_url'] }}" class="rs-btn has-theme-yellow">{{ $data['button_label'] }}
                
            </a>
        @endif
    </div>
</div>
