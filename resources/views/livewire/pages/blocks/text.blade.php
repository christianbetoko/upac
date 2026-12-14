@php
    $pos = $data['image_position'] ?? 'right';
    $image = $img($data['image'] ?? null);
    $side = $image && $pos !== 'top';
@endphp
<div class="container">
    @if($image && $pos === 'top')
        <figure class="upac-pg-figure upac-reveal mb-5">
            <img src="{{ $image }}" alt="{{ $data['image_caption'] ?? $data['title'] ?? '' }}" loading="lazy">
            @if(filled($data['image_caption'] ?? null))<figcaption>{{ $data['image_caption'] }}</figcaption>@endif
        </figure>
    @endif
    <div class="row g-4 g-lg-5 align-items-center {{ $pos === 'left' ? 'is-left flex-row-reverse' : '' }}">
        <div class="{{ $side ? 'col-lg-6' : 'col-lg-10 col-xl-9 mx-auto' }}">
            @include('livewire.pages.blocks._heading')
            @if(filled($data['content'] ?? null))
                <div class="upac-pg-rich upac-reveal">{!! str($data['content'])->sanitizeHtml() !!}</div>
            @endif
        </div>
        @if($side)
        <div class="col-lg-6">
            <figure class="upac-pg-figure upac-reveal" style="--d: 120ms">
                <img src="{{ $image }}" alt="{{ $data['image_caption'] ?? $data['title'] ?? '' }}" loading="lazy">
                @if(filled($data['image_caption'] ?? null))<figcaption>{{ $data['image_caption'] }}</figcaption>@endif
            </figure>
        </div>
        @endif
    </div>
</div>
