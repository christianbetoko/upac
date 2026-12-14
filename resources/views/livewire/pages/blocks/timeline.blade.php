<div class="container">
    @include('livewire.pages.blocks._heading', ['center' => true])
    <div class="upac-pg-timeline">
        @foreach($data['items'] ?? [] as $step)
        <div class="upac-pg-step upac-reveal">
            <span class="upac-pg-step-date">{{ $step['date'] ?? '' }}</span>
            <h3>{{ $step['title'] ?? '' }}</h3>
            @if(filled($step['text'] ?? null))<p>{{ $step['text'] }}</p>@endif
        </div>
        @endforeach
    </div>
</div>
