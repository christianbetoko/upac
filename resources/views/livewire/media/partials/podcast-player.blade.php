{{--
    Lecteur d'un épisode : audio maison si un fichier est téléversé, sinon lecteur intégré (YouTube, Spotify…).
    @include('livewire.media.partials.podcast-player', ['episode' => $podcast, 'onPlay' => '$wire.played()'])
--}}
@if($episode->audioUrl())
    <div class="upac-au" :class="{ 'is-playing': playing }" x-data="upacAudio(@js($episode->audioUrl()), () => { {{ $onPlay ?? '' }} })">
        <audio x-ref="audio" preload="metadata" src="{{ $episode->audioUrl() }}"></audio>
        <button type="button" class="upac-au-play" @click="toggle()" :aria-label="playing ? 'Pause' : 'Écouter'">
            <i :class="playing ? 'ri-pause-fill' : 'ri-play-fill'" class="ri-play-fill"></i>
        </button>
        <div class="upac-au-main">
            <div class="upac-au-bar" @click="seek($event)" role="slider" aria-label="Progression" :aria-valuenow="Math.round(pct)" aria-valuemin="0" aria-valuemax="100" tabindex="0"
                 @keydown.right.prevent="skip(10)" @keydown.left.prevent="skip(-10)"><span :style="'width:' + pct + '%'"></span></div>
            <div class="upac-au-row">
                <span><span class="upac-au-eq" aria-hidden="true"><i></i><i></i><i></i></span><span x-text="fmt(current)">0:00</span> / <span x-text="duration ? fmt(duration) : @js($episode->duration ?: '--:--')">{{ $episode->duration ?: '--:--' }}</span></span>
                <span class="upac-au-tools">
                    <button type="button" @click="skip(-15)" aria-label="Reculer de 15 secondes"><i class="ri-replay-15-line"></i></button>
                    <button type="button" @click="skip(30)" aria-label="Avancer de 30 secondes"><i class="ri-forward-30-line"></i></button>
                    <button type="button" @click="cycleRate()" aria-label="Vitesse de lecture"><span x-text="rate + '×'">1×</span></button>
                </span>
            </div>
        </div>
    </div>
@elseif($episode->embedUrl())
    <div class="upac-embed {{ $episode->isVideo() ? 'is-video' : 'is-audio' }}">
        <iframe src="{{ $episode->embedUrl() }}" title="{{ $episode->title }}" loading="lazy" allow="autoplay; clipboard-write; encrypted-media; fullscreen; picture-in-picture" allowfullscreen></iframe>
    </div>
@endif
