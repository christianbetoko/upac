<ul class="multipage-menu">
                                  
                                      <li class="{{ request()->routeIs('home') ? 'active' : '' }}">
                                        <a href="{{route('home')}}">Accueil</a>
                                    </li>
                                    <!-- services menu -->
                                    <li class="menu-item-has-children rs-mega-menu {{ request()->routeIs('page') ? 'active' : '' }}">
                                        <a href="javascript:void(0)">L'université</a>
                                        <ul class="mega-menu mega-grid">
                                            <li class="rs-menu-item">
                                                <a href="#" class="title"><i class="ri-government-line" aria-hidden="true"></i>Qui sommes nous?</a>
                                                <ul>
                                                    <li><a href="{{ \App\Models\Page::link('a-propos') }}">A propos</a></li>
                                                    <li><a href="{{ \App\Models\Page::link('historique') }}">Historique</a></li>
                                                    <li><a href="{{ \App\Models\Page::link('politique-generale') }}">Politique générale</a></li>
                                                    <li><a href="{{ \App\Models\Page::link('identite-visuelle') }}">Symbolisme & identité</a></li>
                                                    <li><a href="{{ \App\Models\Page::link('ouverture-internationale') }}">Ouverture internationale</a></li>
                                                    <li><a href="{{ \App\Models\Page::link('alumni') }}">Nos alumni</a></li>
                                                    

                                                </ul>
                                            </li>
                                            <li class="rs-menu-item">
                                                <a href="#" class="title"><i class="ri-organization-chart" aria-hidden="true"></i>Organisation</a>
                                                <ul>
                                                    <li><a href="{{ \App\Models\Page::link('organisation-administrative') }}">Organisation administrative</a></li>
                                                    <li><a href="{{ \App\Models\Page::link('strategies-pedagogiques') }}">Stratégies pédagogiques</a></li>
                                                    <li><a href="{{ \App\Models\Page::link('systeme-lmd') }}">Le système LMD</a></li>
                                                    
                                                    
                                                </ul>
                                            </li>
                                            <li class="rs-menu-item">
                                                <a href="#" class="title"><i class="ri-shield-star-line" aria-hidden="true"></i>Gouvernance</a>
                                                <ul>
                                                    <li><a href="{{ \App\Models\Page::link('mot-du-president') }}">La présidence</a></li>
                                                    <li><a href="{{ \App\Models\Page::link('mot-du-recteur') }}">Le Rectorat</a></li>
                                                    <li><a href="{{ \App\Models\Page::link('secretariat-general') }}">Le Secrétariat Général</a></li>
                                                    <li><a href="{{ \App\Models\Page::link('services-academiques') }}">Les Services Académiques</a></li>
                                                    <li><a href="{{ \App\Models\Page::link('cooperation-internationale') }}">Les Coopérations internationales</a></li>
                                                    
                                                </ul>
                                            </li>
                                             <li class="rs-menu-item">
                                                <a href="#" class="title"><i class="ri-building-4-line" aria-hidden="true"></i>Campus</a>
                                                <ul>
                                                    <li><a href="{{ \App\Models\Page::link('infrastructures') }}">Bibliothèque (BU)</a></li>
                <li><a href="{{ \App\Models\Page::link('infrastructures') }}">Salles Informatiques</a></li>
                <li><a href="{{ \App\Models\Page::link('restaurant-universitaire') }}">Restaurant Universitaire</a></li>
                  <li><a href="{{ \App\Models\Page::link('associations') }}">Associations</a></li>
               
                <li><a href="{{ \App\Models\Page::link('logement') }}">Logement</a></li>
                                                    
                                                </ul>
                                            </li>
                                            <li class="upac-mega-promo">
                                                @php($upacYear = now()->month >= 7 ? now()->year : now()->year - 1)
                                                <a href="{{ route('admission') }}" class="upac-mega-promo-card" style="--promo-img: url('{{ asset('storage/pages/seed/facade-upac.jpg') }}')">
                                                    <span class="upac-mega-promo-tag">Inscriptions ouvertes</span>
                                                    <strong>Année académique {{ $upacYear }}-{{ $upacYear + 1 }}</strong>
                                                    <span class="upac-mega-promo-link">Je m'inscris <i class="ri-arrow-right-line" aria-hidden="true"></i></span>
                                                </a>
                                            </li>
                                         
                                        </ul>
                                    </li>
                                       <li class="menu-item-has-children rs-mega-menu {{ request()->routeIs('filiere') ? 'active' : '' }}">
                                        <a href="javascript:void(0)">Formations</a>
                                        <ul class="mega-menu mega-grid">
                                            <li class="rs-menu-item">
                                                <a href="#" class="title"><i class="ri-graduation-cap-line" aria-hidden="true"></i>Cursus LMD</a>
                                                <ul>
                                                    @foreach(\App\Models\Department::where('status', true)->orderBy('sort')->orderBy('name')->get(['name', 'slug']) as $filiere)
                                                    <li class="{{ request()->routeIs('filiere') && request()->route('slug') === $filiere->slug ? 'active' : '' }}"><a href="{{ route('filiere', $filiere->slug) }}">{{ $filiere->name }}</a></li>
                                                    @endforeach

                                                </ul>
                                            </li>
                                           
                                            <li class="rs-menu-item">
                                                <a href="#" class="title"><i class="ri-lightbulb-flash-line" aria-hidden="true"></i>Formations continues</a>
                                                                                      <ul>
                                                  <li><a href="#">Séminaires & Ateliers</a></li>
        <li><a href="#">Certifications </a></li>
        <li><a href="#">Formations Professionnelles Courtes</a></li>
        <li><a href="#">Cours de Langues</a></li>  
                                                   
                                                    
                                                </ul>
                                            </li>
                                            <li class="upac-mega-promo">
                                                <a href="{{ route('filiere', 'genie-informatique-ia') }}" class="upac-mega-promo-card is-tech">
                                                    <span class="upac-mega-promo-tag">À la une</span>
                                                    <strong>Génie Informatique & Intelligence Artificielle</strong>
                                                    <span class="upac-mega-promo-link">Découvrir la filière <i class="ri-arrow-right-line" aria-hidden="true"></i></span>
                                                </a>
                                            </li>
                                        </ul>
                                    </li>
                          {{--           <li class="menu-item-has-children">
                                        <a href="javascript:void(0)">Formations continues</a>
                                        <ul class="submenu last-children">
                                           
       
        <li><a href="#">Séminaires & Ateliers</a></li>
        <li><a href="#">Certifications </a></li>
        <li><a href="#">Formations Professionnelles Courtes</a></li>
        <li><a href="#">Cours de Langues</a></li>


                                        </ul>
                                    </li> --}}   
                                  {{--   <li class="menu-item-has-children rs-mega-menu">
                                        <a href="javascript:void(0)">Campus</a>
                                        <ul class="mega-menu mega-grid">
                                            <li class="rs-menu-item">
                                                <a href="#" class="title">Vie Etudiante</a>
                                                <ul>
                                                   <li><a href="{{ \App\Models\Page::link('associations') }}">Associations</a></li>
                <li><a href="#">Événements</a></li>
                <li><a href="{{ \App\Models\Page::link('logement') }}">Logement</a></li>
                                                    

                                                </ul>
                                            </li>
                                            <li class="rs-menu-item">
                                                <a href="#" class="title">Ressources et outils</a>
                                                <ul>
                                                    <li><a href="{{ \App\Models\Page::link('infrastructures') }}">Bibliothèque (BU)</a></li>
                <li><a href="{{ \App\Models\Page::link('infrastructures') }}">Salles Informatiques</a></li>
                <li><a href="{{ \App\Models\Page::link('restaurant-universitaire') }}">Restaurant Universitaire</a></li>
                                                    
                                                    
                                                </ul>
                                            </li>
                                         
                                        </ul>
                                    </li> --}}
                                    <!-- blog menu -->
                                   
                                    <!-- contact menu -->
                                     

                                     <li class="menu-item-has-children {{ request()->routeIs('blog', 'communiques', 'communique-details', 'events', 'event-details') ? 'active' : '' }}">
                                        <a href="javascript:void(0)">Actualités</a>
                                        <ul class="submenu last-children">
                                             <li class="{{ request()->routeIs('blog') ? 'active' : '' }}"><a href="{{ route('blog') }}">À la une (Toutes les infos)</a></li>
        <li class="{{ request()->routeIs('communiques', 'communique-details') ? 'active' : '' }}"><a href="{{ route('communiques') }}">Communiqués Officiels</a></li>
        <li class="{{ request()->routeIs('events', 'event-details') ? 'active' : '' }}"><a href="{{ route('events') }}">Agenda & Événements</a></li>

                                        </ul>
                                    </li>
                                    
                                     <li class="menu-item-has-children {{ request()->routeIs('media.*') ? 'active' : '' }}">
                                        <a href="javascript:void(0)">Médias</a>
                                        <ul class="submenu last-children">
                                             <li class="{{ request()->routeIs('media.photos', 'media.album') ? 'active' : '' }}"><a href="{{ route('media.photos') }}">Galerie Photos</a></li>
                                             <li class="{{ request()->routeIs('media.videos') ? 'active' : '' }}"><a href="{{ route('media.videos') }}">Galerie Vidéos</a></li>
                                             <li class="{{ request()->routeIs('media.brand') ? 'active' : '' }}"><a href="{{ route('media.brand') }}">Ressources de marque</a></li>
                                             <li class="{{ request()->routeIs('media.publications', 'media.publication') ? 'active' : '' }}"><a href="{{ route('media.publications') }}">Publications & Revues</a></li>
                                             <li class="{{ request()->routeIs('media.podcasts', 'media.podcast') ? 'active' : '' }}"><a href="{{ route('media.podcasts') }}">Podcasts & Interviews</a></li>
       
                                        </ul>
                                    </li>
                                    <li class="{{ request()->routeIs('contact') ? 'active' : '' }}">
                                        <a href="{{route('contact')}}">Contact</a>
                                    </li>
                                </ul>