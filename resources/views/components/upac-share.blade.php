{{--
    Boutons de partage (Facebook, WhatsApp, LinkedIn, X, copie du lien, partage natif sur mobile).
    <x-upac-share :url="url()->current()" :title="$post->title" />
--}}
@props(['url', 'title', 'label' => 'Partager'])

@php
    $u = urlencode($url);
    $t = urlencode($title);
@endphp

<div {{ $attributes->merge(['class' => 'upac-share']) }}
     x-data="{ copied: false, canShare: !!navigator.share,
        async copy() { try { await navigator.clipboard.writeText(@js($url)); } catch (e) {} this.copied = true; setTimeout(() => this.copied = false, 1800); },
        native() { navigator.share({ title: @js($title), url: @js($url) }).catch(() => {}); } }">
    @if($label)<span class="upac-share-label">{{ $label }}</span>@endif
    <div class="upac-share-btns">
        <a href="https://www.facebook.com/sharer/sharer.php?u={{ $u }}" target="_blank" rel="noopener" class="is-fb" aria-label="Partager sur Facebook"><i class="ri-facebook-fill"></i></a>
        <a href="https://wa.me/?text={{ $t }}%20{{ $u }}" target="_blank" rel="noopener" class="is-wa" aria-label="Partager sur WhatsApp"><i class="ri-whatsapp-line"></i></a>
        <a href="https://www.linkedin.com/sharing/share-offsite/?url={{ $u }}" target="_blank" rel="noopener" class="is-in" aria-label="Partager sur LinkedIn"><i class="ri-linkedin-fill"></i></a>
        <a href="https://twitter.com/intent/tweet?url={{ $u }}&text={{ $t }}" target="_blank" rel="noopener" class="is-x" aria-label="Partager sur X"><i class="ri-twitter-x-line"></i></a>
        <button type="button" @click="copy()" :class="{ 'is-done': copied }" aria-label="Copier le lien">
            <i :class="copied ? 'ri-check-line' : 'ri-link'"></i>
        </button>
        <button type="button" x-show="canShare" x-cloak @click="native()" aria-label="Plus d'options de partage"><i class="ri-share-forward-line"></i></button>
    </div>
    <span class="upac-share-toast" x-show="copied" x-cloak x-transition.opacity>Lien copié !</span>
</div>

@once
<style>
    .upac-share { position: relative; display: flex; flex-wrap: wrap; align-items: center; gap: 12px; }
    .upac-share-label { font-size: 13px; font-weight: 700; letter-spacing: 1.5px; text-transform: uppercase; color: var(--muted, var(--upac-muted)); }
    .upac-share-btns { display: flex; flex-wrap: wrap; gap: 8px; }
    .upac-share-btns a, .upac-share-btns button { display: grid; place-items: center; width: 42px; height: 42px; border: 0; border-radius: 50%; background: var(--upac-cream); color: var(--upac-blue); font-size: 18px; transition: transform .25s, background-color .25s, color .25s; }
    .upac-share-btns a:hover, .upac-share-btns button:hover { transform: translateY(-3px); color: #fff; }
    .upac-share-btns .is-fb:hover { background: #1877f2; } .upac-share-btns .is-wa:hover { background: #25d366; }
    .upac-share-btns .is-in:hover { background: #0a66c2; } .upac-share-btns .is-x:hover { background: #111; }
    .upac-share-btns button:hover, .upac-share-btns button.is-done { background: var(--upac-blue); color: var(--upac-yellow); }
    .upac-share-toast { position: absolute; top: -38px; right: 0; padding: 6px 12px; border-radius: 10px; background: var(--upac-navy); color: #fff; font-size: 12.5px; font-weight: 600; }
</style>
@endonce
