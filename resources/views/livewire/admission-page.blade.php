  <!-- Body main wrapper start -->
   <main class="bg-primary upac-admission">

          <!-- breadcrumb area start -->
        <section class="rs-breadcrumb-area rs-breadcrumb-one p-relative section-space" wire:ignore>
            <div class="rs-breadcrumb-bg-thumb include-bg" data-background="{{asset('assets/upacvue.jpg')}}">
            </div>
             <div class="rs-breadcrumb-shape">
                <img src="{{asset('assets/images/shape/arrow-shape-two.webp')}}" alt="image">
            </div>
            <div class="container-fluid g-0">
                <div class="row">
                    <div class="col-xl-6 col-lg-10">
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
                                            Admission et inscription
                                        </li>
                                    </ul>
                                </nav>
                            </div>
                            <div class="rs-breadcrumb-title-wrapper">
                                <h1 class="rs-breadcrumb-title">Admission et inscription</h1>
                                <span class="rs-breadcrumb-line"></span>
                            </div>
                            <p class="rs-breadcrumb-desc">Inscrivez-vous dès maintenant pour rejoindre notre communauté étudiante</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- breadcrumb area end -->

        <!-- scholarship area start -->
        <section class="rs-scholarships-area bg-primary section-space-bottom">
            <div class="container">
               {{--  <div class="row">
                    <div class="col-xl-12">
                        <div class="rs-sec-wrapper mb-40">
                            <h3 class="section-title mb-20 has-theme-blue"> Postulez dès maintenant</h3>
                           

                            <p class="section-desc">Les coûts de nos programmes sont étudiés pour rester transparents, compétitifs et accessibles aux étudiants de tous horizons. Chaque programme académique comprend les frais de scolarité, les frais d'inscription et les ressources d'apprentissage essentielles, garantissant ainsi aux étudiants une formation de haute qualité et un accompagnement académique complet. Les coûts peuvent varier selon le type de programme, la charge de cours et le mode d'apprentissage (sur campus, hybride ou en ligne). Notre objectif est d'offrir une valeur exceptionnelle grâce à des installations modernes, un corps professoral expert et des programmes alignés sur les exigences du marché, afin que votre investissement dans l'éducation soit à la fois porteur de sens et tourné vers l'avenir.</p>
                        </div>
                    </div>
                </div> --}}
                <br>
                <div class="row g-5">
                    <div class="col-xl-8 col-lg-8">
                        <div class="rs-contact-three">
                            <div class="rs-contact-form-wrapper upac-admission__form-card">
                                <div class="upac-admission__form-intro">
                                    <span class="upac-admission__eyebrow">Candidature en ligne</span>
                                    <h2>Constituez votre dossier d’admission</h2>
                                    <p>Complétez les informations ci-dessous. Les champs marqués d’un astérisque (*) sont obligatoires.</p>
                                </div>
                               
                               <form wire:submit.prevent='envoyer' class="upac-admission__form">
    
   
     <h5 class="form-title upac-admission__section-title rs-split-text-enable split-in-left mb-20">
                                    Informations personnelles
                                </h5>
    <div class="row justify-content-center mb-4">
    <div class="col-md-6 text-center">
        <label class="form-label fw-semibold text-dark d-block mb-3" style="font-size: 15px;">
            Photo d'identité / Profil 
        </label>
        
        <div class="mb-3 d-flex justify-content-center">
            <div class="upac-admission__photo-preview d-flex align-items-center justify-content-center shadow-sm position-relative">
                @if ($photo)
                    <img src="{{ $photo->temporaryUrl() }}" alt="Aperçu" style="width: 100%; height: 100%; object-fit: cover;">
                @else
                    <span class="text-muted" style="font-size: 13px;">Aucun aperçu</span>
                @endif

                {{-- <div wire:loading wire:target="photo" class="position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center justify-content-center" style="background: rgba(255,255,255,0.8);">
                    <div class="spinner-border spinner-border-sm text-primary" role="status"></div>
                </div> --}}
            </div>
        </div>

        <div class="d-inline-block text-start w-100" style="max-width: 350px;">
            <input type="file" id="photo" wire:model="photo" accept="image/*" class="form-control @error('photo') is-invalid @enderror" style="font-size: 14px; border-radius: 6px;">
            @error('photo') 
                <div class="invalid-feedback text-center mt-1" style="font-size: 13px;">{{ $message }}</div> 
            @enderror
        </div>
        
        <div class="form-text text-muted mt-1" style="font-size: 12px;">
            Image de profil (max. 10 Mo)
        </div>
    </div>
</div>
<hr class="mb-4">
                                <div class="row">
        <div class="col-md-6">
            <div class="rs-contact-input-box">
                <div class="rs-contact-input-title">
                    <label for="first_name">Prénom<span>*</span></label>
                </div>
                <div class="rs-contact-input">
                    <input id="first_name" wire:model="first_name" type="text" placeholder="Votre prénom">
              
                </div>
                @error('first_name') <span class="text-danger small">{{ $message }}</span> @enderror
            </div>
        </div>

        <div class="col-md-6">
            <div class="rs-contact-input-box">
                <div class="rs-contact-input-title">
                    <label for="last_name">Nom<span>*</span></label>
                </div>
                <div class="rs-contact-input">
                    <input id="last_name" wire:model="last_name" type="text" placeholder="Votre nom">
                </div>
                @error('last_name') <span class="text-danger small">{{ $message }}</span> @enderror
            </div>
        </div>

        <div class="col-md-6">
            <div class="rs-contact-input-box">
                <div class="rs-contact-input-title">
                    <label for="middle_name">Postnom</label>
                </div>
                <div class="rs-contact-input">
                    <input id="middle_name" wire:model="middle_name" type="text" placeholder="Votre postnom">
                </div>
                @error('middle_name') <span class="text-danger small">{{ $message }}</span> @enderror
            </div>
        </div>

        <div class="col-md-6">
            <div class="rs-contact-input-box">
                <div class="rs-contact-input-title">
                    <label for="email">Adresse Email<span>*</span></label>
                </div>
                <div class="rs-contact-input">
                    <input id="email" wire:model="email" type="email" placeholder="Ex: nom@domaine.com">
                </div>
                @error('email') <span class="text-danger small">{{ $message }}</span> @enderror
            </div>
        </div>

        <div class="col-md-6">
            <div class="rs-contact-input-box">
                <div class="rs-contact-input-title">
                    <label for="phone">Téléphone<span>*</span></label>
                </div>
                <div class="rs-contact-input">
                    <input id="phone" wire:model="phone" type="text" placeholder="Ex: +243...">
                </div>
                @error('phone') <span class="text-danger small">{{ $message }}</span> @enderror
            </div>
        </div>

        <div class="col-md-6">
            <div class="rs-contact-input-box">
                <div class="rs-contact-input-title">
                    <label for="rs-date">Date de naissance<span>*</span></label>
                </div>
                <div class="rs-contact-input">
                    <input id="rs-date" wire:model.live="birth_date" name="date" type="text" placeholder="Sélectionnez votre date de naissance" autocomplete="off">
               
                </div>
                @error('birth_date') <span class="text-danger small">{{ $message }}</span> @enderror
            </div>
        </div>

        <div class="col-md-6 mb-4">
    <label for="gender" class="form-label fw-semibold text-dark mb-2" style="font-size: 15px;">
        Genre (Sexe) <span class="text-danger">*</span>
    </label>
    <div class="position-relative">
        <select id="gender" 
                wire:model="gender" 
                class="form-select @error('gender') is-invalid @enderror">
            <option value="">Sélectionner le genre</option>
            <option value="M">Masculin</option>
            <option value="F">Féminin</option>
        </select>
    </div>
    @error('gender') 
        <div class="invalid-feedback mt-1" style="font-size: 13px;">{{ $message }}</div> 
    @enderror
</div>
    </div>

    
    
    <div class="row">
        <div class="col-md-12" >
            <h5 class="form-title upac-admission__section-title rs-split-text-enable split-in-left mt-20 mb-20">
        Informations scolaires
    </h5>
            <div class="row">
                
        <div class="col-md-6">
            <div class="rs-contact-input-box">
                <div class="rs-contact-input-title">
                    <label for="school_name">École secondaire<span>*</span></label>
                </div>
                <div class="rs-contact-input">
                    <input id="school_name" wire:model="school_name" type="text" placeholder="Nom de l'école d'origine">
                </div>
                @error('school_name') <span class="text-danger small">{{ $message }}</span> @enderror
            </div>
        </div>
         <div class="col-md-6">
            <div class="rs-contact-input-box">
                <div class="rs-contact-input-title">
                    <label for="school_option">Option<span>*</span></label>
                </div>
                <div class="rs-contact-input">
                    <input id="school_option" wire:model="school_option" type="text" placeholder="Option suivie à l'école secondaire">
                </div>
                @error('school_option') <span class="text-danger small">{{ $message }}</span> @enderror
            </div>
        </div>

        <div class="col-md-6">
            <div class="rs-contact-input-box">
                <div class="rs-contact-input-title">
                    <label for="school_grad_year">Année Obtention (Diplôme)<span>*</span></label>
                </div>
                <div class="rs-contact-input">
                    <input id="school_grad_year" wire:model="school_grad_year" type="number" min="1960" max="3000" placeholder="Ex: 2022">
                </div>
                @error('school_grad_year') <span class="text-danger small">{{ $message }}</span> @enderror
            </div>
        </div>

        <div class="col-md-6">
            <div class="rs-contact-input-box">
                <div class="rs-contact-input-title">
                    <label for="school_percentage">Pourcentage d'État (%)<span>*</span></label>
                </div>
                <div class="rs-contact-input">
                    <input id="school_percentage" wire:model="school_percentage" type="number" step="0.01" min="50" max="100" placeholder="Ex: 65">
                </div>
                @error('school_percentage') <span class="text-danger small">{{ $message }}</span> @enderror
            </div>
        </div>
        <div class="form-group mb-30">
        <label for="school_file">Attestation ou Diplôme d'État (Fichier PDF/Image)</label>
        <input type="file" id="school_file" wire:model="school_file" class="file-input">
        
        <div wire:loading wire:target="school_file" class="text-info small mt-1">
            Téléchargement du fichier en cours...
        </div>
        @error('school_file') <span class="text-danger small d-block">{{ $message }}</span> @enderror
    </div>
        </div>
        </div>
        <hr></hr>
        <div class="col-md-12" >
            <h5 class="form-title upac-admission__section-title rs-split-text-enable split-in-left mt-20 mb-20">
        Informations académiques si applicable
    </h5>
            <div class="row">
            
        <div class="col-md-6">
            <div class="rs-contact-input-box">
                <div class="rs-contact-input-title">
                    <label for="university_name">Université (Précédente)</label>
                </div>
                <div class="rs-contact-input">
                    <input id="university_name" wire:model="university_name" type="text" placeholder="Si applicable">
                </div>
                @error('university_name') <span class="text-danger small">{{ $message }}</span> @enderror
            </div>
        </div>
 <div class="col-md-6">
            <div class="rs-contact-input-box">
                <div class="rs-contact-input-title">
                    <label for="university_option">Filière</label>
                </div>
                <div class="rs-contact-input">
                    <input id="university_option" wire:model="university_option" type="text" placeholder="Nom de la filière suivie à l'université">
                </div>
                @error('university_option') <span class="text-danger small">{{ $message }}</span> @enderror
            </div>
        </div>
        <div class="col-md-6">
            <div class="rs-contact-input-box">
                <div class="rs-contact-input-title">
                    <label for="university_grad_year">Année d'obtention</label>
                </div>
                <div class="rs-contact-input">
                    <input id="university_grad_year" wire:model="university_grad_year" type="number" min="1960" max="2026" placeholder="Ex: 2025">
                </div>
                @error('university_grad_year') <span class="text-danger small">{{ $message }}</span> @enderror
            </div>
        </div>

        <div class="col-md-6 mb-4">
    <label for="university_mention" class="form-label fw-semibold text-dark mb-2" style="font-size: 15px;">
        Mention obtenue
    </label>
    <div class="position-relative">
        <select id="university_mention" 
                    wire:model="university_mention"
                    class="form-select @error('university_mention') is-invalid @enderror">
            <option value="">Sélectionner la mention</option>
            <option value="Grande Distinction">Grande Distinction</option>
            <option value="Distinction">Distinction</option>
            <option value="Satisfaction">Satisfaction</option>
        </select>
    </div>
    @error('university_mention') 
        <div class="invalid-feedback mt-1" style="font-size: 13px;">{{ $message }}</div> 
    @enderror
</div>

        <div class="col-md-6">
            <div class="rs-contact-input-box">
                <div class="rs-contact-input-title">
                    <label for="university_percentage">Pourcentage (%)</label>
                </div>
                <div class="rs-contact-input">
                    <input id="university_percentage" wire:model="university_percentage" type="number" step="0.01" min="50" max="100" placeholder="Ex: 72">
                </div>
                @error('university_percentage') <span class="text-danger small">{{ $message }}</span> @enderror
            </div>
        </div>
        <div class="form-group mb-30">
        <label for="university_file">Attestation ou Diplôme (Fichier PDF/Image)</label>
        <input type="file" id="university_file" wire:model="university_file" class="file-input">
        
        <div wire:loading wire:target="university_file" class="text-info small mt-1">
            Téléchargement du fichier en cours...
        </div>
        @error('university_file') <span class="text-danger small d-block">{{ $message }}</span> @enderror
    </div>
        </div>
        </div>
    </div>

    <h5 class="form-title upac-admission__section-title rs-split-text-enable split-in-left mt-20 mb-20">
        Programme d'Études Choisi
    </h5>
    
    <div class="row">
    <div class="col-md-6 mb-4">
        <label for="selected_program" class="form-label fw-semibold text-dark mb-2" style="font-size: 15px;">
            Programme / Filière <span class="text-danger">*</span>
        </label>
        <div class="position-relative">
            <select id="selected_program" 
                    wire:model.live="selected_program" 
                    class="form-select @error('selected_program') is-invalid @enderror">
               
                    <option value="">Sélectionnez une filière</option>
                @foreach ($this->departments as $department)
                    <option value="{{ $department->id }}" wire:key="dept-{{ $department->id }}">
                        {{ $department->name }}
                    </option>
                @endforeach
            </select>
        </div>
        @error('selected_program') 
            <div class="invalid-feedback mt-1" style="font-size: 13px;">{{ $message }}</div> 
        @enderror
    </div>

    <div class="col-md-6 mb-4" wire:key="container-levels-{{ count($this->levels) }}">
        <label for="selected_level" class="form-label fw-semibold text-dark mb-2" style="font-size: 15px;">
            Niveau ciblé <span class="text-danger">*</span>
        </label>
        <div class="position-relative">
            <select id="selected_level" 
                    wire:model="selected_level" 
                    class="form-select @error('selected_level') is-invalid @enderror"
                    {{ count($this->levels) == 0 ? 'disabled' : '' }}>
                <option value="">
                    {{ count($this->levels) == 0 ? 'Veuillez d\'abord choisir une filière' : 'Sélectionnez le niveau' }}
                </option>
                @foreach ($this->levels as $level)
                    <option value="{{ $level->id }}" wire:key="level-{{ $level->id }}">
                        {{ $level->name }}
                    </option>
                @endforeach
            </select>
        </div>
        @error('selected_level') 
            <div class="invalid-feedback mt-1" style="font-size: 13px;">{{ $message }}</div> 
        @enderror
    </div>
</div>

     <h5 class="form-title upac-admission__section-title rs-split-text-enable split-in-left mt-20 mb-20">
       Autres documents 
    </h5>
     <div class="row">
   
        
        <div class="form-group mb-30">
        <label for="national_id">Pièce d'identité / Passeport (Fichier PDF/Image)</label>
        <input type="file" id="national_id" wire:model="national_id" class="file-input">
        
        <div wire:loading wire:target="national_id" class="text-info small mt-1">
            Téléchargement du fichier en cours...
        </div>
        @error('national_id') <span class="text-danger small d-block">{{ $message }}</span> @enderror
    </div>
<div class="form-group mb-30">
        <label for="birth_certificate">Certificat de naissance (Fichier PDF/Image)</label>
        <input type="file" id="birth_certificate" wire:model="birth_certificate" class="file-input">
        
        <div wire:loading wire:target="birth_certificate" class="text-info small mt-1">
            Téléchargement du fichier en cours...
        </div>
        @error('birth_certificate') <span class="text-danger small d-block">{{ $message }}</span> @enderror
    </div>
    
    <div class="form-group mb-30">
        <label for="good_conduct_certificate">Certificat de bonne conduite, vie et mœurs (Fichier PDF/Image)</label>
        <input type="file" id="good_conduct_certificate" wire:model="good_conduct_certificate" class="file-input">
        
        <div wire:loading wire:target="good_conduct_certificate" class="text-info small mt-1">
            Téléchargement du fichier en cours...
        </div>
        @error('good_conduct_certificate') <span class="text-danger small d-block">{{ $message }}</span> @enderror
    </div>
     </div>
    
    <!-- <h5 class="form-title rs-split-text-enable split-in-left mt-20 mb-20">
    Mode de paiement
</h5>


<div class="row mb-4">
    <div class="col-md-6 mb-3">
        <label class="form-check-label d-flex align-items-center border p-3 rounded cursor-pointer">
            <input type="radio" wire:model.live="payment_method" value="mobile_money" class="form-check-input me-2">
            <span><strong>Mobile Money</strong> (M-Pesa, Orange Money, Airtel Money, Africell)</span>
        </label>
    </div>
    <div class="col-md-6 mb-3">
        <label class="form-check-label d-flex align-items-center border p-3 rounded cursor-pointer">
            <input type="radio" wire:model.live="payment_method" value="card" class="form-check-input me-2">
            <span><strong>Carte Bancaire</strong> (Visa / Mastercard)</span>
        </label>
    </div>
</div> -->

    <div class="rs-contact-btn">
        <button type="submit" wire:loading.attr="disabled" class="rs-btn hover-yellow radius-6 w-100">
            <span wire:loading.remove wire:target="envoyer">Soumettre ma candidature</span>
            <span wire:loading wire:target="envoyer">Traitement en cours...</span>
        </button>
    </div>
</form>
                                <div id="form-messages"></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-4 col-lg-4" wire:ignore>
                        <div class="rs-sidebar-sticky">
                            <div class="rs-cta-two">
                                <div class="rs-cta-bg-thumb include-bg" data-background="{{asset('assets/upacvue.jpg')}}">
                                </div>
                                <div class="rs-cta-content">
                                    <div class="rs-cta-icon">
                                        <img src="{{asset('storage/'.$enterprise->logo_without_bg)}}" alt="{{$enterprise->name}}">
                                    </div>
                                    <h6 class="rs-cta-title">Vous avez besoin d'aide ?</h6>
                                    <div class="rs-cta-contact">
                                        @foreach($enterprise->phones() as $phone)
                                        <a href="{{ $enterprise->telLink($phone) }}" class="contact-phone">
                                            {{ $phone }}
                                        </a>
                                        @endforeach

                                        @if($enterprise->email)
                                        <a href="mailto:{{$enterprise->email}}" class="contact-email">
                                            {{$enterprise->email}}
                                        </a>
                                        @endif
                                    </div>
                                    <div class="rs-cta-btn">
                                        <a class="rs-btn has-icon has-bg-white hover-yellow" href="{{route('contact')}}">
                                            <span class="btn-text-wrap">
                                    <span class="text-default">Contacter maintenant</span>
                                            <span class="text-hover">Contacter maintenant</span>
                                            </span>
                                            <span class="icon-box has-rotate">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 18 15">
                                       <path
                                          d="M10.5 7.5C10.5 8.32843 9.82843 9 9 9C8.17157 9 7.5 8.32843 7.5 7.5C7.5 6.67157 8.17157 6 9 6C9.82843 6 10.5 6.67157 10.5 7.5Z">
                                       </path>
                                       <path
                                          d="M10.5 13.5C10.5 14.3284 9.82843 15 9 15C8.17157 15 7.5 14.3284 7.5 13.5C7.5 12.6716 8.17157 12 9 12C9.82843 12 10.5 12.6716 10.5 13.5Z">
                                       </path>
                                       <path
                                          d="M3 7.5C3 8.32843 2.32843 9 1.5 9C0.671573 9 0 8.32843 0 7.5C0 6.67157 0.671573 6 1.5 6C2.32843 6 3 6.67157 3 7.5Z">
                                       </path>
                                       <path
                                          d="M18 7.5C18 8.32843 17.3284 9 16.5 9C15.6716 9 15 8.32843 15 7.5C15 6.67157 15.6716 6 16.5 6C17.3284 6 18 6.67157 18 7.5Z">
                                       </path>
                                       <path
                                          d="M10.5 1.5C10.5 2.32843 9.82843 3 9 3C8.17157 3 7.5 2.32843 7.5 1.5C7.5 0.671573 8.17157 0 9 0C9.82843 0 10.5 0.671573 10.5 1.5Z">
                                       </path>
                                    </svg>
                                 </span>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- scholarship area end -->

        <style>
            .upac-admission {
                --admission-blue: var(--rs-theme-blue, #003a65);
                --admission-ink: #1d2c43;
                --admission-muted: #69778c;
                --admission-border: #e2e8f0;
            }

            .upac-admission .rs-scholarships-area {
                background: #f4f7fb;
            }

            .upac-admission .rs-contact-three .rs-contact-form-wrapper {
                padding: clamp(22px, 3.5vw, 42px);
                border: 1px solid rgba(226, 232, 240, .9);
                border-radius: 18px;
                background: #fff;
                box-shadow: 0 18px 55px rgba(24, 45, 74, .08);
            }

            .upac-admission__form-intro {
                margin-bottom: 30px;
                padding: 0 0 24px;
                border-bottom: 1px solid #edf1f6;
            }

            .upac-admission__eyebrow {
                display: inline-block;
                margin-bottom: 8px;
                color: var(--admission-blue);
                font-size: 11px;
                font-weight: 700;
                letter-spacing: .14em;
                text-transform: uppercase;
            }

            .upac-admission__form-intro h2 {
                margin: 0 0 8px;
                color: var(--admission-ink);
                font-size: clamp(24px, 3vw, 32px);
                font-weight: 700;
                line-height: 1.25;
            }

            .upac-admission__form-intro p {
                margin: 0;
                color: var(--admission-muted);
                font-size: 14px;
                line-height: 1.65;
            }

            .upac-admission__form {
                counter-reset: admission-section;
            }

            .upac-admission__section-title {
                display: flex;
                align-items: center;
                gap: 13px;
                margin: 28px 0 18px;
                padding: 15px 17px;
                border: 1px solid #e8eef5;
                border-left: 3px solid var(--admission-blue);
                border-radius: 0 10px 10px 0;
                background: linear-gradient(100deg, #f3f8fc, #fff 85%);
                color: var(--admission-ink);
                font-size: 17px;
                font-weight: 700;
                line-height: 1.4;
            }

            .upac-admission__section-title::before {
                counter-increment: admission-section;
                content: counter(admission-section, decimal-leading-zero);
                display: inline-grid;
                flex: 0 0 34px;
                width: 34px;
                height: 34px;
                place-items: center;
                border-radius: 9px;
                background: #e4eff8;
                color: var(--admission-blue);
                font-size: 12px;
                font-weight: 800;
                letter-spacing: .03em;
            }

            .upac-admission__form .rs-contact-input-box {
                margin-bottom: 17px;
            }

            .upac-admission__form .rs-contact-input-title label,
            .upac-admission__form > .row label,
            .upac-admission__form .form-group label {
                color: #34445c;
                font-size: 14px;
                font-weight: 600;
            }

            .upac-admission__form .rs-contact-input-title label span,
            .upac-admission__form .text-danger {
                color: #c23a48;
            }

            .upac-admission__form .rs-contact-input input,
            .upac-admission__form .form-select,
            .upac-admission__form .form-control,
            .upac-admission__form .file-input {
                width: 100%;
                min-height: 50px;
                padding: 12px 15px;
                border: 1px solid #dce3ec;
                border-radius: 9px;
                background-color: #fbfcfe;
                color: var(--admission-ink);
                font-size: 14px;
                line-height: 1.4;
                transition: border-color .2s ease, box-shadow .2s ease, background-color .2s ease;
            }

            .upac-admission__form .rs-contact-input input::placeholder,
            .upac-admission__form .form-control::placeholder {
                color: #9aa5b5;
            }

            .upac-admission__form .rs-contact-input input:focus,
            .upac-admission__form .form-select:focus,
            .upac-admission__form .form-control:focus,
            .upac-admission__form .file-input:focus {
                border-color: #7aa9cd;
                background-color: #fff;
                box-shadow: 0 0 0 4px rgba(0, 90, 156, .1);
                outline: 0;
            }

            .upac-admission__form .form-select:disabled {
                background-color: #f0f3f7;
                color: #8a96a7;
                cursor: not-allowed;
            }

            .upac-admission__form .nice-select {
                min-height: 50px;
                border: 1px solid #dce3ec;
                border-radius: 9px;
                background-color: #fbfcfe;
                color: var(--admission-ink);
                line-height: 48px;
            }

            .upac-admission__form .nice-select:focus,
            .upac-admission__form .nice-select.open {
                border-color: #7aa9cd;
                box-shadow: 0 0 0 4px rgba(0, 90, 156, .1);
            }

            .upac-admission__photo-preview {
                width: 142px;
                height: 142px;
                overflow: hidden;
                border: 4px solid #fff;
                border-radius: 50%;
                background: #eef3f8;
                box-shadow: 0 0 0 1px #dce4ee, 0 8px 22px rgba(25, 45, 70, .12);
            }

            .upac-admission__form .form-group {
                flex: 0 0 100%;
                max-width: 100%;
                margin-bottom: 18px;
                padding: 16px;
                border: 1px dashed #d4dfeb;
                border-radius: 10px;
                background: #f9fbfd;
            }

            .upac-admission__form .form-group label {
                display: block;
                margin-bottom: 9px;
            }

            .upac-admission__form .form-group input[type="file"],
            .upac-admission__form input[type="file"].form-control,
            .upac-admission__form input[type="file"].file-input {
                min-height: auto;
                padding: 9px;
                background: #fff;
                cursor: pointer;
            }

            .upac-admission__form input[type="file"]::file-selector-button {
                margin: -4px 12px -4px -4px;
                padding: 9px 13px;
                border: 0;
                border-radius: 6px;
                background: #e8f1f8;
                color: var(--admission-blue);
                font-weight: 600;
                cursor: pointer;
            }

            .upac-admission__form .form-text {
                color: var(--admission-muted) !important;
                font-size: 12px;
            }

            .upac-admission__form .text-danger.small {
                display: inline-block;
                margin-top: 5px;
                font-weight: 500;
            }

            .upac-admission__form .rs-contact-btn {
                margin-top: 26px;
                padding-top: 22px;
                border-top: 1px solid #edf1f6;
            }

            .upac-admission__form .rs-contact-btn .rs-btn {
                min-height: 56px;
                border-radius: 10px;
                font-size: 15px;
                font-weight: 700;
                box-shadow: 0 8px 20px rgba(0, 58, 101, .16);
            }

            .upac-admission__form .rs-contact-btn .rs-btn:disabled {
                cursor: wait;
                opacity: .7;
                box-shadow: none;
            }

            .upac-admission .rs-sidebar-sticky {
                position: sticky;
                top: 24px;
            }

            .upac-admission .rs-cta-two {
                min-height: 420px;
                overflow: hidden;
                border-radius: 16px;
                box-shadow: 0 18px 45px rgba(17, 38, 64, .16);
            }

            @media (max-width: 991px) {
                .upac-admission .rs-sidebar-sticky {
                    position: static;
                }

                .upac-admission .rs-cta-two {
                    min-height: 340px;
                }
            }

            @media (max-width: 575px) {
                .upac-admission .rs-contact-three .rs-contact-form-wrapper {
                    padding: 20px 16px;
                    border-radius: 14px;
                }

                .upac-admission__form-intro {
                    margin-bottom: 22px;
                    padding-bottom: 18px;
                }

                .upac-admission__section-title {
                    gap: 10px;
                    padding: 12px;
                    font-size: 15px;
                }

                .upac-admission__photo-preview {
                    width: 122px;
                    height: 122px;
                }
            }

            @media (prefers-reduced-motion: reduce) {
                .upac-admission__form *,
                .upac-admission__form *::before,
                .upac-admission__form *::after {
                    transition-duration: .01ms !important;
                    animation-duration: .01ms !important;
                    animation-iteration-count: 1 !important;
                }
            }
        </style>
 
    </main>
    <!-- Body main wrapper end -->
    <script>
    document.addEventListener('livewire:navigated', () => {
        destroyNiceSelect();
    });

    document.addEventListener('DOMContentLoaded', () => {
        destroyNiceSelect();
    });

    function destroyNiceSelect() {
        if (typeof $.fn.niceSelect !== 'undefined') {
            // On détruit l'effet de nice-select uniquement sur nos deux sélecteurs d'admission
            $('#selected_program').niceSelect('destroy');
            $('#selected_level').niceSelect('destroy');
            $('#gender').niceSelect('destroy'); // Ajouté ici
            $('#university_mention').niceSelect('destroy'); // Ajouté ici
        }
    }
</script> 

