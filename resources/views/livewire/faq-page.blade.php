<main>
    <!-- breadcrumb area start -->
    <section class="rs-breadcrumb-area rs-breadcrumb-one p-relative section-space" wire:ignore>
        <div class="rs-breadcrumb-bg-thumb include-bg" data-background="{{ asset('assets/upacvue.jpg') }}"></div>
        <div class="rs-breadcrumb-shape">
            <img src="{{ asset('assets/images/shape/arrow-shape-two.webp') }}" alt="image">
        </div>
        <div class="container-fluid g-0">
            <div class="row">
                <div class="col-xl-6 col-lg-10">
                    <div class="rs-breadcrumb-wrapper">
                        <div class="rs-breadcrumb-menu">
                            <nav>
                                <ul>
                                    <li class="rs-breadcumb-item">
                                        <a href="{{ route('home') }}">Accueil</a>
                                        <span class="rs-breadcrumb-icon">
                                            <svg class="e-font-icon-svg e-fas-angle-double-right" viewBox="0 0 448 512" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M224.3 273l-136 136c-9.4 9.4-24.6 9.4-33.9 0l-22.6-22.6c-9.4-9.4-9.4-24.6 0-33.9l96.4-96.4-96.4-96.4c-9.4-9.4-9.4-24.6 0-33.9L54.3 103c9.4-9.4 24.6-9.4 33.9 0l136 136c9.5 9.4 9.5 24.6.1 34zm192-34l-136-136c-9.4-9.4-24.6-9.4-33.9 0l-22.6 22.6c-9.4 9.4-9.4 24.6 0 33.9l96.4 96.4-96.4 96.4c-9.4 9.4-9.4 24.6 0 33.9l22.6 22.6c9.4 9.4 24.6 9.4 33.9 0l136-136c9.4-9.2 9.4-24.4 0-33.8z"></path>
                                            </svg>
                                        </span>
                                    </li>
                                    <li class="rs-breadcumb-item">Foire aux Questions (FAQ)</li>
                                </ul>
                            </nav>
                        </div>
                        <div class="rs-breadcrumb-title-wrapper">
                            <h1 class="rs-breadcrumb-title">Foire aux Questions (FAQ)</h1>
                            <span class="rs-breadcrumb-line"></span>
                        </div>
                        <p class="rs-breadcrumb-desc">Questions fréquentes et réponses détaillées</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- breadcrumb area end -->

    <!-- faq area start -->
    <section class="rs-faq-area section-space bg-primary rs-faq-two upac-faq">
        <div class="container">
            <div class="upac-faq__intro">
                <span class="upac-faq__eyebrow">Besoin d’aide ?</span>
                <h2 class="upac-faq__title">Comment pouvons-nous vous aider&nbsp;?</h2>
                <p class="upac-faq__description">Parcourez les thèmes ci-dessous pour trouver rapidement les réponses à vos questions.</p>
            </div>

            @php
                $currentCategory = $categories->firstWhere('id', $activeCategoryId);
            @endphp

            @if ($categories->isNotEmpty())
                <div class="row g-4 g-xl-5 align-items-start">
                    <div class="col-xl-4 col-lg-5">
                        <aside class="upac-faq__sidebar">
                            <div class="upac-faq__sidebar-heading">
                                <span class="upac-faq__sidebar-icon" aria-hidden="true"><i class="ri-list-check-2"></i></span>
                                <div>
                                    <h3>Parcourir par thème</h3>
                                    <p>{{ $categories->count() }} {{ $categories->count() === 1 ? 'thème' : 'thèmes' }} disponibles</p>
                                </div>
                            </div>
                            <nav aria-label="Thèmes des questions fréquentes">
                                <ul class="nav nav-pills upac-faq__categories">
                                    @foreach ($categories as $category)
                                        <li class="nav-item" wire:key="cat-tab-{{ $category->id }}">
                                            <button
                                                class="nav-link {{ $activeCategoryId === $category->id ? 'active' : '' }}"
                                                type="button"
                                                aria-pressed="{{ $activeCategoryId === $category->id ? 'true' : 'false' }}"
                                                wire:click="selectCategory({{ $category->id }})"
                                                wire:loading.attr="disabled"
                                                wire:target="selectCategory"
                                            >
                                                <span class="upac-faq__category-icon" aria-hidden="true">
                                                    @if ($category->icon)
                                                        <i class="{{ $category->icon }}"></i>
                                                    @else
                                                        <i class="ri-question-line"></i>
                                                    @endif
                                                </span>
                                                <span class="upac-faq__category-name">{{ $category->name }}</span>
                                                <span class="upac-faq__category-count">{{ $category->faqs->count() }}</span>
                                            </button>
                                        </li>
                                    @endforeach
                                </ul>
                            </nav>
                        </aside>
                    </div>

                    <div class="col-xl-8 col-lg-7">
                        @if ($currentCategory && $currentCategory->faqs->isNotEmpty())
                            <div class="upac-faq__content" wire:key="faq-list-cat-{{ $currentCategory->id }}">
                                <div class="upac-faq__content-heading">
                                    <div>
                                        <span class="upac-faq__content-eyebrow">Questions fréquentes</span>
                                        <h3>{{ $currentCategory->name }}</h3>
                                    </div>
                                    <span class="upac-faq__total">{{ $currentCategory->faqs->count() }} {{ $currentCategory->faqs->count() === 1 ? 'question' : 'questions' }}</span>
                                </div>

                                <div class="rs-accordion-three">
                                    <div class="accordion-wrapper">
                                        <div class="accordion" id="accordion-faq-{{ $currentCategory->id }}">
                                            @foreach ($currentCategory->faqs as $faq)
                                                <div class="rs-accordion-item {{ $loop->first ? 'active' : '' }}" wire:key="faq-item-{{ $faq->id }}">
                                                    <h4 class="accordion-header" id="heading-{{ $faq->id }}">
                                                        <button
                                                            class="accordion-button {{ $loop->first ? '' : 'collapsed' }}"
                                                            type="button"
                                                            data-bs-toggle="collapse"
                                                            data-bs-target="#collapse-{{ $faq->id }}"
                                                            aria-expanded="{{ $loop->first ? 'true' : 'false' }}"
                                                            aria-controls="collapse-{{ $faq->id }}"
                                                        >
                                                            <span class="upac-faq__question-index" aria-hidden="true">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                                                            <span class="upac-faq__question">{{ $faq->question }}</span>
                                                            <span class="accordion-icon" aria-hidden="true">
                                                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 11 15">
                                                                    <path d="M0.0175781 9.56403V8.72934C2.97994 8.56955 4.53369 10.3852 4.98798 11.3026V0.54895H5.89635V11.3026C7.11473 9.10081 9.47347 8.55811 10.907 8.73049V9.55706C7.3714 9.19949 5.90086 12.8809 5.89635 14.4554H4.99641C4.46504 9.88737 1.14729 9.38262 0.0175781 9.56403Z"></path>
                                                                </svg>
                                                            </span>
                                                        </button>
                                                    </h4>
                                                    <div
                                                        id="collapse-{{ $faq->id }}"
                                                        class="accordion-collapse collapse {{ $loop->first ? 'show' : '' }}"
                                                        aria-labelledby="heading-{{ $faq->id }}"
                                                        data-bs-parent="#accordion-faq-{{ $currentCategory->id }}"
                                                    >
                                                        <div class="accordion-body">
                                                            {!! $faq->answer !!}
                                                        </div>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @else
                            <div class="upac-faq__empty">
                                <span class="upac-faq__empty-icon" aria-hidden="true"><i class="ri-chat-3-line"></i></span>
                                <h3>{{ $currentCategory ? 'Aucune question pour le moment' : 'Choisissez un thème' }}</h3>
                                <p>{{ $currentCategory ? 'Les réponses de cette catégorie seront bientôt disponibles.' : 'Sélectionnez un thème pour consulter les questions fréquentes.' }}</p>
                            </div>
                        @endif
                    </div>
                </div>
            @else
                <div class="upac-faq__empty">
                    <span class="upac-faq__empty-icon" aria-hidden="true"><i class="ri-chat-3-line"></i></span>
                    <h3>Les réponses arrivent bientôt</h3>
                    <p>Aucune question fréquente n’est disponible pour le moment. Notre équipe reste à votre écoute.</p>
                    <a class="upac-faq__contact" href="{{ route('contact') }}">Contacter l’équipe <i class="ri-arrow-right-line" aria-hidden="true"></i></a>
                </div>
            @endif
        </div>
    </section>
    <!-- faq area end -->

    <style>
        .upac-faq {
            --faq-ink: #172b4d;
            --faq-muted: #748094;
            --faq-accent: var(--rs-theme-blue, #005a9c);
            background: #f5f7fb;
        }

        .upac-faq__intro {
            max-width: 700px;
            margin: 0 auto 48px;
            text-align: center;
        }

        .upac-faq__eyebrow,
        .upac-faq__content-eyebrow {
            display: inline-block;
            margin-bottom: 10px;
            color: var(--faq-accent);
            font-size: 12px;
            font-weight: 700;
            letter-spacing: .14em;
            text-transform: uppercase;
        }

        .upac-faq__title {
            margin-bottom: 12px;
            color: var(--faq-ink);
            font-size: clamp(28px, 4vw, 42px);
            font-weight: 700;
            line-height: 1.2;
        }

        .upac-faq__description {
            margin: 0;
            color: var(--faq-muted);
            font-size: 16px;
            line-height: 1.7;
        }

        .upac-faq__sidebar,
        .upac-faq__content,
        .upac-faq__empty {
            border: 1px solid #e8edf4;
            border-radius: 16px;
            background: #fff;
            box-shadow: 0 14px 40px rgba(23, 43, 77, .06);
        }

        .upac-faq__sidebar {
            position: sticky;
            top: 24px;
            padding: 24px;
        }

        .upac-faq__sidebar-heading {
            display: flex;
            align-items: center;
            gap: 14px;
            margin-bottom: 20px;
            padding-bottom: 20px;
            border-bottom: 1px solid #edf0f5;
        }

        .upac-faq__sidebar-icon,
        .upac-faq__category-icon,
        .upac-faq__empty-icon {
            display: inline-grid;
            flex: 0 0 auto;
            place-items: center;
            color: var(--faq-accent);
            background: #edf5fc;
        }

        .upac-faq__sidebar-icon {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            font-size: 21px;
        }

        .upac-faq__sidebar-heading h3,
        .upac-faq__content-heading h3,
        .upac-faq__empty h3 {
            margin: 0;
            color: var(--faq-ink);
            font-size: 18px;
            font-weight: 700;
        }

        .upac-faq__sidebar-heading p {
            margin: 4px 0 0;
            color: var(--faq-muted);
            font-size: 13px;
        }

        .upac-faq__categories {
            display: grid;
            gap: 8px;
        }

        .upac-faq__categories .nav-link {
            display: flex;
            align-items: center;
            gap: 12px;
            width: 100%;
            min-height: 54px;
            padding: 9px 12px;
            border: 1px solid transparent;
            border-radius: 10px;
            background: transparent;
            color: #43516a;
            font-size: 14px;
            font-weight: 600;
            text-align: left;
            transition: background .2s ease, color .2s ease, border-color .2s ease;
        }

        .upac-faq__categories .nav-link:hover,
        .upac-faq__categories .nav-link:focus-visible {
            border-color: #e4edf7;
            background: #f6f9fc;
            color: var(--faq-accent);
        }

        .upac-faq__categories .nav-link.active {
            border-color: var(--faq-accent);
            background: var(--faq-accent);
            color: #fff;
        }

        .upac-faq__categories .nav-link:disabled {
            cursor: wait;
            opacity: .7;
        }

        .upac-faq__category-icon {
            width: 34px;
            height: 34px;
            border-radius: 9px;
            font-size: 17px;
        }

        .upac-faq__categories .active .upac-faq__category-icon {
            background: rgba(255, 255, 255, .16);
            color: #fff;
        }

        .upac-faq__category-name {
            flex: 1;
            line-height: 1.35;
        }

        .upac-faq__category-count {
            display: inline-grid;
            min-width: 26px;
            height: 26px;
            place-items: center;
            padding: 0 7px;
            border-radius: 20px;
            background: #eef1f5;
            color: #66748a;
            font-size: 12px;
            font-weight: 700;
        }

        .upac-faq__categories .active .upac-faq__category-count {
            background: rgba(255, 255, 255, .18);
            color: #fff;
        }

        .upac-faq__content {
            padding: 28px 32px;
        }

        .upac-faq__content-heading {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            gap: 16px;
            margin-bottom: 18px;
            padding-bottom: 22px;
            border-bottom: 1px solid #edf0f5;
        }

        .upac-faq__content-eyebrow {
            margin-bottom: 6px;
            font-size: 11px;
        }

        .upac-faq__content-heading h3 {
            font-size: 24px;
        }

        .upac-faq__total {
            flex: 0 0 auto;
            padding: 7px 11px;
            border-radius: 20px;
            background: #edf5fc;
            color: var(--faq-accent);
            font-size: 12px;
            font-weight: 700;
        }

        .upac-faq .rs-accordion-three .rs-accordion-item,
        .upac-faq .rs-accordion-three .rs-accordion-item:first-child {
            padding: 0;
            border: 0;
        }

        .upac-faq .rs-accordion-three .rs-accordion-item:not(:last-child) {
            margin-bottom: 10px;
        }

        .upac-faq .rs-accordion-three .accordion-button {
            position: relative;
            min-height: 68px;
            padding: 17px 52px 17px 16px;
            border: 1px solid #edf0f5;
            border-radius: 10px;
            background: #fff;
            color: var(--faq-ink);
            font-size: 15px;
            font-weight: 600;
            line-height: 1.5;
            text-align: left;
        }

        .upac-faq .rs-accordion-three .accordion-button:not(.collapsed) {
            padding-bottom: 17px;
            border-color: #dce9f5;
            border-radius: 10px 10px 0 0;
            background: #f8fbfe;
            color: var(--faq-accent);
        }

        .upac-faq .rs-accordion-three .accordion-button:focus-visible {
            outline: 3px solid rgba(0, 90, 156, .2);
            outline-offset: 2px;
        }

        .upac-faq__question-index {
            flex: 0 0 auto;
            color: #a0aabb;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: .04em;
        }

        .upac-faq__question {
            flex: 1;
        }

        .upac-faq .rs-accordion-three .accordion-icon {
            inset-inline-end: 18px;
        }

        .upac-faq .rs-accordion-three .accordion-icon svg {
            width: 10px;
        }

        .upac-faq .rs-accordion-three .accordion-icon svg path {
            fill: currentColor;
        }

        .upac-faq .rs-accordion-three .accordion-body {
            padding: 8px 20px 20px 48px;
            border: 1px solid #dce9f5;
            border-top: 0;
            color: #59677d;
            font-size: 15px;
            line-height: 1.8;
            font-style: normal;
        }

        .upac-faq .rs-accordion-three .accordion-collapse.show .accordion-body {
            border-radius: 0 0 10px 10px;
        }

        .upac-faq__empty {
            padding: 48px 28px;
            text-align: center;
        }

        .upac-faq__empty-icon {
            width: 58px;
            height: 58px;
            margin-bottom: 16px;
            border-radius: 18px;
            font-size: 27px;
        }

        .upac-faq__empty p {
            max-width: 460px;
            margin: 9px auto 0;
            color: var(--faq-muted);
            line-height: 1.7;
        }

        .upac-faq__contact {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            margin-top: 20px;
            color: var(--faq-accent);
            font-weight: 700;
        }

        @media (max-width: 991px) {
            .upac-faq__sidebar {
                position: static;
            }

            .upac-faq__categories {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 575px) {
            .upac-faq__intro {
                margin-bottom: 30px;
                text-align: left;
            }

            .upac-faq__sidebar,
            .upac-faq__content {
                padding: 20px;
            }

            .upac-faq__categories {
                grid-template-columns: 1fr;
            }

            .upac-faq__content-heading {
                align-items: flex-start;
                flex-direction: column;
            }

            .upac-faq .rs-accordion-three .accordion-button {
                min-height: 62px;
                padding: 14px 42px 14px 12px;
                font-size: 14px;
            }

            .upac-faq .rs-accordion-three .accordion-icon {
                inset-inline-end: 14px;
            }

            .upac-faq .rs-accordion-three .accordion-body {
                padding: 8px 14px 18px;
                font-size: 14px;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            .upac-faq *,
            .upac-faq *::before,
            .upac-faq *::after {
                scroll-behavior: auto !important;
                transition-duration: .01ms !important;
                animation-duration: .01ms !important;
                animation-iteration-count: 1 !important;
            }
        }
    </style>
</main>