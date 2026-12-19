{{-- Page d'accueil : bandeau défilant --}}
@php($marquee = $home->strings('marquee.items'))
@if($marquee)
<div class="upac-hm-marquee" aria-hidden="true">
    <div class="upac-hm-marquee-track">
        @foreach([1, 2] as $copy)
            @foreach($marquee as $item)
                <span>{{ $item }}</span><i class="ri-star-s-fill"></i>
            @endforeach
        @endforeach
    </div>
</div>
@endif
