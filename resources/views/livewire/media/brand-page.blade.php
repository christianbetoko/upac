<div>
    @include('partials.upac-media')

    <x-upac-hero
        :kicker="__('Médiathèque')"
        :title="__('Ressources <em>de marque</em>')"
        :subtitle="__('Logos, couleurs et modèles officiels de l\'UPAC : tout ce qu\'il faut pour communiquer aux couleurs de l\'université, en toute cohérence.')"
        :image="asset('storage/pages/seed/facade-upac.jpg')"
        :crumbs="['Médias', 'Ressources de marque']" />

    <main class="upac-md upac-br">
        {{-- Logos --}}
        <section class="upac-md-section">
            <div class="container">
                <div class="upac-md-head">
                    <div>
                        <span class="upac-md-kicker">{{ __('Notre signature') }}</span>
                        <h2>{{ __('Le logo de l\'UPAC') }}</h2>
                    </div>
                    @if($identityPage)
                        <a href="{{ route('page', $identityPage->slug) }}" class="upac-list-btn"><i class="ri-palette-line"></i> {{ __('Comprendre notre identité visuelle') }}</a>
                    @endif
                </div>

                <div class="upac-br-assets">
                    @forelse($assets->get('logo', collect()) as $asset)
                        @include('livewire.media.partials.brand-asset', ['asset' => $asset])
                    @empty
                        @foreach($fallbackLogos as $logo)
                            <article class="upac-br-asset">
                                <div class="upac-br-preview is-{{ $logo['bg'] }}">
                                    <img src="{{ asset('storage/' . $logo['path']) }}" alt="{{ $logo['title'] }}" loading="lazy">
                                </div>
                                <div class="upac-br-asset-body">
                                    <h3>{{ $logo['title'] }}</h3>
                                    <span class="upac-br-asset-meta">{{ strtoupper(pathinfo($logo['path'], PATHINFO_EXTENSION)) }}</span>
                                    <a href="{{ asset('storage/' . $logo['path']) }}" download="logo-upac.{{ pathinfo($logo['path'], PATHINFO_EXTENSION) }}" class="upac-br-dl"><i class="ri-download-2-line"></i> {{ __('Télécharger') }}</a>
                                </div>
                            </article>
                        @endforeach
                    @endforelse
                </div>

                <div class="upac-br-rules">
                    <div class="upac-br-rule is-do">
                        <h3><i class="ri-checkbox-circle-fill"></i> {{ __('À faire') }}</h3>
                        <ul>
                            <li>{{ __('Utiliser uniquement les fichiers officiels téléchargés sur cette page.') }}</li>
                            <li>{{ __('Préserver une zone de protection autour du logo, au moins égale à la hauteur du « U ».') }}</li>
                            <li>{{ __('Choisir la version détourée blanche sur les fonds sombres ou photographiques.') }}</li>
                            <li>{{ __('Respecter les proportions : redimensionner en gardant le rapport largeur / hauteur.') }}</li>
                        </ul>
                    </div>
                    <div class="upac-br-rule is-dont">
                        <h3><i class="ri-close-circle-fill"></i> {{ __('À éviter') }}</h3>
                        <ul>
                            <li>{{ __('Déformer, étirer, incliner ou faire pivoter le logo.') }}</li>
                            <li>Modifier ses couleurs ou lui ajouter des effets (ombre, contour, dégradé).</li>
                            <li>{{ __('Le placer sur un fond chargé qui nuit à sa lisibilité.') }}</li>
                            <li>{{ __('Recomposer le logo ou en extraire une partie.') }}</li>
                        </ul>
                    </div>
                </div>
            </div>
        </section>

        {{-- Couleurs --}}
        <section class="upac-md-section is-white">
            <div class="container">
                <div class="upac-md-head">
                    <div>
                        <span class="upac-md-kicker">{{ __('Palette officielle') }}</span>
                        <h2>{{ __('Nos couleurs') }}</h2>
                    </div>
                    <p class="upac-br-hint"><i class="ri-cursor-line"></i> {{ __('Cliquez sur un code pour le copier.') }}</p>
                </div>
                <div class="upac-br-colors">
                    @foreach($colors as $color)
                        <article class="upac-br-color" x-data="upacCopy('{{ $color['hex'] }}')">
                            <button type="button" class="upac-br-swatch {{ $color['dark'] ? 'is-dark' : '' }}" style="background: {{ $color['hex'] }}" @click="copy()" :aria-label="done ? 'Copié' : 'Copier {{ $color['hex'] }}'">
                                <span x-show="!done"><i class="ri-file-copy-line"></i> {{ $color['hex'] }}</span>
                                <span x-show="done" x-cloak><i class="ri-check-line"></i> {{ __('Copié !') }}</span>
                            </button>
                            <div class="upac-br-color-body">
                                <h3>{{ $color['name'] }}</h3>
                                <dl>
                                    <div><dt>{{ __('HEX') }}</dt><dd>{{ $color['hex'] }}</dd></div>
                                    <div><dt>{{ __('RVB') }}</dt><dd>{{ $color['rgb'] }}</dd></div>
                                </dl>
                                <p>{{ $color['role'] }}</p>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- Autres ressources --}}
        @php($others = $assets->except('logo'))
        <section class="upac-md-section">
            <div class="container">
                <div class="upac-md-head">
                    <div>
                        <span class="upac-md-kicker">{{ __('Kit de communication') }}</span>
                        <h2>Modèles &amp; documents</h2>
                    </div>
                </div>

                @forelse($others as $category => $items)
                    <h3 class="upac-br-cat">{{ \App\Models\LookupOption::label('brand_asset_category', $category) }}</h3>
                    <div class="upac-br-assets">
                        @foreach($items as $asset)
                            @include('livewire.media.partials.brand-asset', ['asset' => $asset])
                        @endforeach
                    </div>
                @empty
                    <div class="upac-list-empty">
                        <i class="ri-folder-open-line" aria-hidden="true"></i>
                        <h3>{{ __('Le kit complet arrive bientôt') }}</h3>
                        <p>{{ __('Charte graphique, modèles de présentation et de documents seront disponibles ici prochainement.') }}</p>
                    </div>
                @endforelse

                <aside class="upac-br-contact">
                    <i class="ri-mail-send-line" aria-hidden="true"></i>
                    <div>
                        <h3>{{ __('Besoin d\'un autre format ou d\'une validation ?') }}</h3>
                        <p>{{ __('Partenaires, journalistes, étudiants : le service communication vous accompagne pour tout usage de la marque UPAC.') }}</p>
                    </div>
                    <a href="{{ route('contact') }}" class="upac-list-btn is-yellow">{{ __('Contacter la communication') }} <i class="ri-arrow-right-line"></i></a>
                </aside>
            </div>
        </section>
    </main>

    <style>
        .upac-br-assets { display: grid; grid-template-columns: repeat(auto-fill, minmax(min(100%, 260px), 1fr)); gap: 22px; margin-bottom: 40px; }
        .upac-br-asset { display: flex; flex-direction: column; overflow: hidden; border-radius: var(--upac-radius); background: #fff; box-shadow: 0 24px 50px -38px rgba(0, 31, 56, .55); transition: transform .4s var(--upac-ease); }
        .upac-br-asset:hover { transform: translateY(-5px); }
        .upac-br-preview { display: grid; place-items: center; aspect-ratio: 4 / 3; padding: 28px; background: var(--upac-cream); }
        .upac-br-preview.is-dark { background: var(--upac-navy); }
        .upac-br-preview.is-yellow { background: var(--upac-yellow); }
        .upac-br-preview img { max-width: 100%; max-height: 100%; object-fit: contain; }
        .upac-br-preview i { font-size: 64px; color: var(--upac-blue); opacity: .5; }
        .upac-br-preview.is-dark i { color: #fff; }
        .upac-br-asset-body { display: flex; flex: 1; flex-direction: column; padding: 20px 22px 22px; }
        .upac-br-asset-body h3 { margin: 0 0 6px; font-size: 18px; }
        .upac-br-asset-body p { margin: 0 0 12px; font-size: 14px; line-height: 1.55; color: var(--upac-muted); }
        .upac-br-asset-meta { font-size: 12.5px; font-weight: 700; letter-spacing: 1px; color: var(--upac-muted); }
        .upac-br-dl { display: inline-flex; align-items: center; justify-content: center; gap: 8px; margin-top: auto; padding: 11px 16px; border-radius: 40px; background: var(--upac-mist); color: var(--upac-blue); font-weight: 700; transition: background-color .25s, color .25s; }
        .upac-br-asset-meta + .upac-br-dl, p + .upac-br-dl { margin-top: 16px; }
        .upac-br-dl:hover { background: var(--upac-blue); color: #fff; }

        .upac-br-rules { display: grid; grid-template-columns: 1fr 1fr; gap: 22px; }
        .upac-br-rule { padding: 28px 30px; border-radius: var(--upac-radius); background: #fff; border-top: 4px solid var(--upac-green); box-shadow: var(--upac-shadow); }
        .upac-br-rule.is-dont { border-top-color: var(--upac-red); }
        .upac-br-rule h3 { display: flex; align-items: center; gap: 10px; margin: 0 0 14px; font-size: 20px; }
        .upac-br-rule.is-do h3 i { color: var(--upac-green); }
        .upac-br-rule.is-dont h3 i { color: var(--upac-red); }
        .upac-br-rule ul { margin: 0; padding-left: 20px; color: var(--upac-muted); line-height: 1.75; }

        .upac-br-hint { margin: 0; color: var(--upac-muted); font-size: 14px; }
        .upac-br-colors { display: grid; grid-template-columns: repeat(5, 1fr); gap: 18px; }
        .upac-br-color { overflow: hidden; border-radius: var(--upac-radius); background: #fff; border: 1px solid var(--upac-line); }
        .upac-br-swatch { display: flex; align-items: flex-end; width: 100%; height: 150px; padding: 16px; border: 0; color: var(--upac-navy); font-weight: 700; font-size: 15px; text-align: left; cursor: copy; transition: filter .25s; }
        .upac-br-swatch.is-dark { color: #fff; }
        .upac-br-swatch:hover { filter: saturate(1.15) brightness(1.05); }
        .upac-br-swatch span { display: inline-flex; align-items: center; gap: 7px; padding: 6px 12px; border-radius: 30px; background: rgba(255,255,255,.2); backdrop-filter: blur(4px); }
        .upac-br-color-body { padding: 18px; }
        .upac-br-color-body h3 { margin: 0 0 10px; font-size: 17px; }
        .upac-br-color-body dl { display: grid; gap: 4px; margin: 0 0 10px; font-size: 13px; }
        .upac-br-color-body dl div { display: flex; justify-content: space-between; gap: 8px; }
        .upac-br-color-body dt { font-weight: 700; color: var(--upac-muted); }
        .upac-br-color-body dd { margin: 0; font-family: ui-monospace, Consolas, monospace; color: var(--upac-ink); }
        .upac-br-color-body p { margin: 0; font-size: 13.5px; line-height: 1.5; color: var(--upac-muted); }

        .upac-br-cat { margin: 0 0 18px; font-size: 22px; }
        .upac-br-contact { display: flex; align-items: center; gap: 24px; margin-top: 20px; padding: 30px 34px; border-radius: var(--upac-radius); background: linear-gradient(120deg, var(--upac-navy), var(--upac-blue)); color: #fff; }
        .upac-br-contact > i { flex: none; display: grid; place-items: center; width: 64px; height: 64px; border-radius: 50%; background: rgba(255,255,255,.1); color: var(--upac-yellow); font-size: 28px; }
        .upac-br-contact div { flex: 1; }
        .upac-br-contact h3 { margin: 0 0 6px; color: #fff; font-size: 21px; }
        .upac-br-contact p { margin: 0; color: rgba(255,255,255,.75); }

        @media (max-width: 1199px) { .upac-br-colors { grid-template-columns: repeat(3, 1fr); } }
        @media (max-width: 767px) {
            .upac-br-rules { grid-template-columns: 1fr; }
            .upac-br-colors { grid-template-columns: repeat(2, 1fr); gap: 12px; }
            .upac-br-swatch { height: 110px; font-size: 13.5px; }
            .upac-br-contact { flex-direction: column; align-items: flex-start; padding: 26px; }
        }
    </style>
</div>
