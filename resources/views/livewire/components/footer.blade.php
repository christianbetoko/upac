 <!-- footer area start -->
    <footer class="rs-footer-area rs-footer-one upac-footer">
        <div class="rs-footer-shape">
            <img src="{{asset('assets/images/shape/arrow-shape.webp')}}" alt="image">
        </div>
        <div class="container">
            <div class="row">
                <div class="col-xl-12">
                    <div class="rs-footer-wrapper">
                        <div class="rs-footer-left">
                            <div class="rs-footer-widget footer-1-col-1">
                                <div class="rs-footer-widget-logo">
                                    <a href="{{route('home')}}"><img height="100" src="{{asset('storage/'. $enterprise->logo_without_bg)}}" alt="{{ $enterprise->name }}"></a>
                                </div>
                                <div class="rs-footer-widget-content">
                                     <div>
                                        <div class="rs-footer-content-item">
                                            <span></span>
                                            <a href="">{{ $enterprise->address }}</a>
                                        </div>
                                        
                                    </div>
                                    <div class="rs-footer-widget-contact-info">
                                        
                                        @if($enterprise->phones())
                                        <div class="rs-footer-content-item">
                                            <span>Téléphone:</span>
                                            @foreach($enterprise->phones() as $phone)<a href="{{ $enterprise->telLink($phone) }}">{{ $phone }}</a>@if(! $loop->last)<br>@endif @endforeach
                                        </div>
                                        @endif
                                        @if($enterprise->email)
                                        <div class="rs-footer-content-item">
                                            <span>Email:</span>
                                            <a href="mailto:{{ $enterprise->email }}">{{ $enterprise->email }}</a>
                                        </div>
                                        @endif
                                    </div>
                                    <div class="rs-footer-app-badges">
                                        <a href="#">
                                            <img src="{{asset('assets/images/icon/icon-04.webp')}}" alt="Google Play">
                                        </a>
                                        <a href="#">
                                            <img src="{{asset('assets/images/icon/icon-05.webp')}}" alt="App Store">
                                        </a>
                                    </div>
                                    <div class="rs-footer-widget-social">
                                        <span class="rs-footer-social-title">Réseaux sociaux:</span>
                                        <div class="rs-footer-social theme-social has-radius-none has-medium">
@if($socials->isNotEmpty())
@foreach($socials as $social)
                                            <a href="{{ $social->url }}" target="_blank">

                                                <i class="{{ $social->icon }}"></i>
                                            </a>
                                                @endforeach
                                                @endif
                                           
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="rs-footer-right">
                            <div class="rs-footer-widget-wrapper">
                                <div class="rs-footer-widget footer-1-col-2">
                                    <h5 class="rs-footer-widget-title">Notre Université​</h5>
                                    <div class="rs-footer-widget-link">
                                        <ul>
                                            <li><a href="{{route('home')}}">Accueil</a></li>
                                            <li><a href="{{route('faq')}}">Foire aux questions</a></li>
                                            <li><a href="{{route('contact')}}">Contact</a></li>
                                            
                                        </ul>
                                    </div>
                                </div>
                                <div class="rs-footer-widget footer-1-col-3">
                                    <h5 class="rs-footer-widget-title">Liens utiles</h5>
                                    <div class="rs-footer-widget-link">
                                        <ul>
                                            <li><a href="#">Annuaires</a></li>
                                            <li><a href="#">Registre des laureats</a></li>
                                            
                                        </ul>
                                    </div>
                                </div>
                                <div class="rs-footer-widget footer-1-col-4">
                                    <h5 class="rs-footer-widget-title">Newsletter</h5>
                                    <div class="rs-cta-input">
                                        <input id="email2" name="name" type="text" placeholder="Votre adresse mail">
                                        <button type="submit" class="rs-square-btn has-icon has-transparent is-white">
                                            <span class="icon-box">
                                 <svg class="icon-first" width="16" height="16" viewBox="0 0 16 16"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path
                                       d="M12.0743 8.70831L0.916528 8.70831L0.916528 6.87526L12.0737 6.87461L7.15722 1.95816L8.45358 0.661793L15.5836 7.79179L8.45358 14.9218L7.15722 13.6254L12.0743 8.70831Z"
                                       fill="white"></path>
                                 </svg>

                                 <svg class="icon-second" width="16" height="16" viewBox="0 0 16 16"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path
                                       d="M12.0743 8.70831L0.916528 8.70831L0.916528 6.87526L12.0737 6.87461L7.15722 1.95816L8.45358 0.661793L15.5836 7.79179L8.45358 14.9218L7.15722 13.6254L12.0743 8.70831Z"
                                       fill="white"></path>
                                 </svg>
                              </span>
                                        </button>
                                        <div class="rs-form-check">
                                            <input id="remeber" type="checkbox">
                                            <label for="remeber">Je suis d'accord avec la politique de confidentialité</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="rs-footer-copyright-area rs-copyright-one">
                                <div class="rs-footer-copyright-wrapper">
                                    <div class="rs-footer-copyright-right">
                                        <div class="rs-footer-copyright-item">
                                            <div class="rs-footer-copyright">
                                                <p class="underline">Copyright © <span id="year">2026</span> Université Panafricaine du Congo.
                                                     Propulsé par <a target="_blank" href="https://christianbetoko.dev">Christian Betoko</a>  </p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="rs-footer-copyright-left">
                                        <div class="rs-footer-copyright-item">
                                            <div class="rs-footer-copyright-link">
                                                <a href="terms-conditions.html">Conditions d'utilisation</a>
                                            </div>
                                        </div>
                                        <div class="rs-footer-copyright-item">
                                            <div class="rs-footer-copyright-link">
                                                <a href="privacy-policy.html">Politique de confidentialité</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </footer>
    <style>
        .upac-footer {
            background: linear-gradient(135deg, var(--rs-theme-blue, #003a65), var(--rs-theme-blue-two, #07294d));
        }

        .upac-footer::before {
            background-image: linear-gradient(115deg, rgba(0, 25, 48, .42), rgba(0, 58, 101, .12));
        }

        .upac-footer .rs-footer-shape {
            opacity: .14;
            pointer-events: none;
        }

        .upac-footer .rs-footer-wrapper {
            grid-template-columns: minmax(0, .85fr) minmax(0, 1.6fr);
            align-items: start;
            gap: clamp(32px, 5vw, 72px);
            padding-top: 76px;
        }

        .upac-footer .rs-footer-widget-content {
            display: flex;
            flex-direction: column;
            align-items: flex-start;
            gap: 22px;
            margin-top: 24px;
        }

        .upac-footer .rs-footer-widget-contact-info {
            display: flex;
            flex-wrap: wrap;
            gap: 18px 30px;
            margin: 0;
        }

        .upac-footer .rs-footer-content-item {
            gap: 4px;
        }

        .upac-footer .rs-footer-content-item span {
            color: rgba(255, 255, 255, .68);
        }

        .upac-footer .rs-footer-app-badges {
            margin: 0;
        }

        .upac-footer .rs-footer-widget-social {
            flex-wrap: wrap;
        }

        .upac-footer .rs-footer-social a {
            transition: background-color .2s ease, color .2s ease, transform .2s ease;
        }

        .upac-footer .rs-footer-social a:hover {
            color: var(--rs-theme-blue, #003a65);
            background-color: var(--rs-theme-yellow, #fdc72f);
            transform: translateY(-2px);
        }

        .upac-footer .rs-footer-widget-wrapper {
            grid-template-columns: repeat(3, minmax(0, 1fr));
            align-items: start;
            gap: clamp(20px, 3vw, 42px);
        }

        .upac-footer .rs-footer-widget-title {
            margin-bottom: 20px;
        }

        .upac-footer .rs-footer-widget-link a,
        .upac-footer .rs-footer-copyright-link a {
            transition: color .2s ease;
        }

        .upac-footer .rs-footer-widget-link a:hover,
        .upac-footer .rs-footer-copyright-link a:hover {
            color: var(--rs-theme-yellow, #fdc72f);
        }

        .upac-footer .rs-cta-input {
            width: 100%;
        }

        .upac-footer .rs-cta-input input {
            width: 100%;
            border: 1px solid rgba(255, 255, 255, .2);
            border-radius: 8px;
            background: rgba(0, 25, 48, .38);
        }

        .upac-footer .rs-cta-input button {
            background: var(--rs-theme-yellow, #fdc72f);
        }

        .upac-footer .rs-cta-input button svg path {
            fill: var(--rs-theme-blue, #003a65);
        }

        .upac-footer .rs-footer-copyright-wrapper {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px 24px;
            border-top: 1px solid rgba(255, 255, 255, .16);
            padding: 22px 0;
        }

        .upac-footer .rs-footer-copyright-left {
            display: flex;
            flex-wrap: wrap;
            gap: 8px 24px;
        }

        @media (max-width: 991px) {
            .upac-footer .rs-footer-wrapper {
                grid-template-columns: minmax(0, 1fr);
                gap: 36px;
                padding-top: 60px;
            }

            .upac-footer .rs-footer-widget-content {
                display: flex;
            }
        }

        @media (max-width: 575px) {
            .upac-footer .rs-footer-widget-wrapper {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .upac-footer .rs-footer-widget-wrapper > :last-child {
                grid-column: 1 / -1;
            }

            .upac-footer .rs-footer-copyright-wrapper,
            .upac-footer .rs-footer-copyright-left {
                justify-content: flex-start;
            }
        }

        @media (max-width: 380px) {
            .upac-footer .rs-footer-widget-wrapper {
                grid-template-columns: minmax(0, 1fr);
            }

            .upac-footer .rs-footer-widget-wrapper > :last-child {
                grid-column: auto;
            }
        }
    </style>
    <!-- footer area end -->
