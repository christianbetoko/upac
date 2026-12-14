<div>
    <!-- Body main wrapper start -->
    <main>

        <!-- breadcrumb area start -->
        <section class="rs-breadcrumb-area rs-breadcrumb-one p-relative section-space" wire:ignore>
            <div class="rs-breadcrumb-bg-thumb include-bg" data-background="{{asset('assets/upacvue.jpg')}}">
            </div>
            <div class="rs-breadcrumb-shape">
                <img src="{{asset('assets/images/shape/arrow-shape-two.webp')}}" alt="image">
            </div>
            <div class="container-fluid g-0">
                <div class="row">
                    <div class="col-xl-5 col-lg-6">
                        <div class="rs-breadcrumb-wrapper">
                            <div class="rs-breadcrumb-menu">
                                <nav>
                                    <ul>
                                        <li class="rs-breadcumb-item">
                                            <a href="{{route('home')}}">
                                                Accueil
                                            </a>
                                            <span class="rs-breadcrumb-icon">
                                    <svg class="e-font-icon-svg e-fas-angle-double-right" viewBox="0 0 448 512"
                                       xmlns="http://www.w3.org/2000/svg">
                                       <path
                                          d="M224.3 273l-136 136c-9.4 9.4-24.6 9.4-33.9 0l-22.6-22.6c-9.4-9.4-9.4-24.6 0-33.9l96.4-96.4-96.4-96.4c-9.4-9.4-9.4-24.6 0-33.9L54.3 103c9.4-9.4 24.6-9.4 33.9 0l136 136c9.5 9.4 9.5 24.6.1 34zm192-34l-136-136c-9.4-9.4-24.6-9.4-33.9 0l-22.6 22.6c-9.4 9.4-9.4 24.6 0 33.9l96.4 96.4-96.4 96.4c-9.4 9.4-9.4 24.6 0 33.9l22.6 22.6c9.4 9.4 24.6 9.4 33.9 0l136-136c9.4-9.2 9.4-24.4 0-33.8z">
                                       </path>
                                    </svg>
                                 </span>
                                        </li>
                                        <li class="rs-breadcumb-item">
                                            Communiqués officiels
                                        </li>
                                    </ul>
                                </nav>
                            </div>
                            <div class="rs-breadcrumb-title-wrapper">
                                <h1 class="rs-breadcrumb-title">Communiqués officiels</h1>
                                <span class="rs-breadcrumb-line"></span>
                            </div>
                            <p class="rs-breadcrumb-desc">Retrouvez les communiqués et notes officielles de l'Université Panafricaine du Congo, à lire en ligne ou à télécharger.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- breadcrumb area end -->

        <!-- communiques area start -->
        <section class="rs-research-area bg-primary rs-research-one has-theme-blue section-space">
            <div class="container">
                <div class="row g-4 mb-40 align-items-center">
                    <div class="col-lg-5">
                        <div class="upac-com-search">
                            <i class="ri-search-line"></i>
                            <input type="search" wire:model.live.debounce.400ms="search" placeholder="Rechercher un communiqué (objet, référence...)">
                        </div>
                    </div>
                    <div class="col-lg-7">
                        @if($categories->count() > 1)
                        <div class="upac-com-filters">
                            <button type="button" wire:click="setCategory('')" class="upac-com-filter {{ $category === '' ? 'is-active' : '' }}">Tous</button>
                            @foreach($categories as $key => $label)
                            <button type="button" wire:click="setCategory('{{ $key }}')" class="upac-com-filter {{ $category === $key ? 'is-active' : '' }}">{{ $label }}</button>
                            @endforeach
                        </div>
                        @endif
                    </div>
                </div>

                <div class="row">
                    <div class="col-xl-12">
                        @if($communiques->isNotEmpty())
                        <div class="rs-research-wrapper" wire:loading.class="opacity-50" wire:target="search,setCategory,gotoPage,nextPage,previousPage">
                            @foreach($communiques as $communique)
                            <div class="rs-research-item" wire:key="communique-{{ $communique->id }}">
                                <div class="rs-research-content-wrapper">
                                    <div class="rs-research-content-inner">
                                        <span class="rs-research-meta">
                                            <i class="ri-calendar-line"></i>{{ $communique->published_at->translatedFormat('d F Y') }}
                                            @if($communique->is_pinned)
                                                <span class="upac-com-pin"><i class="ri-pushpin-2-fill"></i> Important</span>
                                            @endif
                                        </span>
                                        <h5 class="rs-research-title">
                                            <a href="{{ route('communique-details', $communique->slug) }}">{{ $communique->title }}</a>
                                        </h5>
                                        <span class="rs-research-author">
                                            @if($communique->reference){{ $communique->reference }} — @endif{{ $communique->categoryLabel() }}
                                        </span>
                                        @if($communique->excerpt())
                                        <p class="upac-com-excerpt">{{ $communique->excerpt(160) }}</p>
                                        @endif
                                    </div>
                                    <div class="rs-research-btn upac-com-actions">
                                        <a class="rs-btn has-icon hover-yellow" href="{{ route('communique-details', $communique->slug) }}">
                                            <span class="btn-text-wrap">
                                                <span class="text-default">Lire en ligne</span>
                                                <span class="text-hover">Lire en ligne</span>
                                            </span>
                                            <span class="icon-box"><i class="ri-eye-line"></i></span>
                                        </a>
                                        @if($communique->hasDocument())
                                        <a class="upac-com-download" href="{{ route('communique-download', $communique->slug) }}" title="Télécharger le document">
                                            <i class="ri-download-2-line"></i> Télécharger
                                        </a>
                                        @endif
                                    </div>
                                </div>
                                <a href="{{ route('communique-details', $communique->slug) }}" class="rs-research-thumb upac-com-thumb">
                                    <i class="{{ $communique->isPdf() ? 'ri-file-pdf-2-line' : ($communique->isImage() ? 'ri-image-line' : 'ri-file-text-line') }}"></i>
                                    <span class="upac-com-thumb-label">Communiqué officiel</span>
                                    <span class="upac-com-thumb-cat">{{ $communique->categoryLabel() }}</span>
                                </a>
                            </div>
                            @endforeach
                        </div>

                        <div class="pagination-wrapper mt-40">
                            <div class="common-pagination text-start">
                                {{ $communiques->links() }}
                            </div>
                        </div>
                        @else
                        <div class="upac-com-empty">
                            <i class="ri-file-search-line"></i>
                            @if($search !== '' || $category !== '')
                                <p>Aucun communiqué ne correspond à votre recherche.</p>
                                <button type="button" wire:click="$set('search', ''); setCategory('')" class="rs-btn has-theme-yellow mt-10">Voir tous les communiqués</button>
                            @else
                                <p>Aucun communiqué publié pour le moment.</p>
                            @endif
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </section>
        <!-- communiques area end -->

    </main>
    <!-- Body main wrapper end -->

    <style>
        .upac-com-search { position: relative; }
        .upac-com-search i { position: absolute; left: 18px; top: 50%; transform: translateY(-50%); color: var(--rs-theme-blue, #003A65); font-size: 18px; }
        .upac-com-search input { width: 100%; height: 54px; border-radius: 8px; border: 1px solid var(--rs-border-primary, #ddd); background: #fff; padding: 0 18px 0 48px; }
        .upac-com-search input:focus { border-color: var(--rs-theme-blue, #003A65); outline: none; }
        .upac-com-filters { display: flex; flex-wrap: wrap; gap: 8px; justify-content: flex-end; }
        @media (max-width: 991px) { .upac-com-filters { justify-content: flex-start; } }
        .upac-com-filter { padding: 8px 16px; border-radius: 30px; border: 1px solid var(--rs-theme-blue, #003A65); background: transparent; color: var(--rs-theme-blue, #003A65); font-size: 14px; font-weight: 600; transition: all .25s; }
        .upac-com-filter:hover, .upac-com-filter.is-active { background: var(--rs-theme-blue, #003A65); color: #fff; }
        .upac-com-pin { margin-left: 10px; color: #c0392b; font-weight: 600; }
        .upac-com-excerpt { margin: 8px 0 0; font-size: 15px; }
        .upac-com-actions { display: flex; flex-direction: column; align-items: flex-start; gap: 12px; }
        .upac-com-actions .icon-box i { font-size: 18px; }
        .upac-com-download { font-weight: 600; color: var(--rs-theme-blue, #003A65); }
        .upac-com-download:hover { color: var(--rs-theme-yellow, #FDC72F); }
        .upac-com-thumb { height: 180px; display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 6px; background: linear-gradient(135deg, var(--rs-theme-blue, #003A65), #0b5a94); color: #fff; text-align: center; padding: 20px; }
        .upac-com-thumb i { font-size: 54px; line-height: 1; transition: transform .6s ease; }
        .upac-com-thumb:hover { color: #fff; }
        .upac-com-thumb:hover i { transform: scale(1.12); }
        .upac-com-thumb-label { font-weight: 700; text-transform: uppercase; letter-spacing: 1px; font-size: 13px; }
        .upac-com-thumb-cat { font-size: 13px; opacity: .8; }
        @media (max-width: 991px) { .upac-com-thumb { height: 140px; } }
        .upac-com-empty { text-align: center; padding: 60px 20px; background: #fff; border: 1px dashed var(--rs-border-primary, #ddd); border-radius: 15px; }
        .upac-com-empty i { font-size: 44px; color: var(--rs-theme-blue, #003A65); display: block; margin-bottom: 10px; }
        .upac-com-empty p { font-size: 18px; font-weight: 600; color: var(--rs-title-tertiary, #051435); }
    </style>
</div>
