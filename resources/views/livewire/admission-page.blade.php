  <!-- Body main wrapper start -->
   <main class="bg-primary upac-admission">

        @php($academicYear = now()->month >= 7 ? now()->year : now()->year - 1)
        <x-upac-hero
            :kicker="__('Admissions') . ' ' . $academicYear . '-' . ($academicYear + 1)"
            :title="__('Votre avenir commence <em>ici</em>')"
            :subtitle="__('Constituez votre dossier en ligne en une quinzaine de minutes, réglez les frais d\'inscription en toute sécurité et suivez votre candidature par email.')"
            :image="asset('storage/pages/seed/amphitheatre.jpg')"
            :crumbs="['Admission']"
            wave="var(--upac-mist)">
            <div class="upac-hero-stats">
                <span><i class="ri-computer-line"></i>{{ __('Dossier 100 % en ligne') }}</span>
                <span><i class="ri-wallet-3-line"></i>{{ __('Frais d\'inscription :') }} <strong>{{ $fee }}</strong></span>
                <span><i class="ri-graduation-cap-line"></i><strong>{{ $this->departments->count() }}</strong> {{ __('filières') }}</span>
            </div>
        </x-upac-hero>

        <!-- Parcours de candidature -->
        <section class="upac-adm-steps" wire:ignore aria-label="{{ __('Étapes de la candidature') }}">
            <div class="container">
                <ol>
                    <li style="--d: 0ms"><span class="upac-adm-step-num">01</span><i class="ri-edit-2-line" aria-hidden="true"></i><strong>{{ __('Remplissez') }}</strong><small>{{ __('Identité, études et filière choisie') }}</small></li>
                    <li style="--d: 90ms"><span class="upac-adm-step-num">02</span><i class="ri-upload-cloud-2-line" aria-hidden="true"></i><strong>{{ __('Joignez vos pièces') }}</strong><small>Diplôme, pièce d'identité… (PDF ou photo)</small></li>
                    <li style="--d: 180ms"><span class="upac-adm-step-num">03</span><i class="ri-secure-payment-line" aria-hidden="true"></i><strong>Envoyez &amp; payez</strong><small>{{ $fee }} par Mobile Money, carte ou au guichet</small></li>
                    <li style="--d: 270ms"><span class="upac-adm-step-num">04</span><i class="ri-mail-check-line" aria-hidden="true"></i><strong>{{ __('Recevez la réponse') }}</strong><small>{{ __('Carte d\'admission et suivi par email') }}</small></li>
                </ol>
            </div>
        </section>

        <!-- scholarship area start -->
        <section class="rs-scholarships-area upac-adm-body" id="candidature">
            <div class="container">

                <div class="row g-5">
                    <div class="col-xl-8 col-lg-8">
                        <div class="rs-contact-three">
                            <div class="rs-contact-form-wrapper upac-admission__form-card">
                                @if(! $dossierCode)
                                <div class="upac-admission__form-intro">
                                    <span class="upac-admission__eyebrow">{{ __('Candidature en ligne') }}</span>
                                    <h2>{{ __('Constituez votre dossier d’admission') }}</h2>
                                    <p>Complétez les informations ci-dessous. Les champs marqués d’un astérisque (*) sont obligatoires.</p>
                                </div>
                               
                               <form wire:submit.prevent='envoyer' class="upac-admission__form">
    
   
     <h5 id="sec-identite" class="form-title upac-admission__section-title mb-20">
                                    {{ __('Informations personnelles') }}
                                </h5>
    <div class="row justify-content-center mb-4">
    <div class="col-md-6 text-center">
        <label class="form-label fw-semibold text-dark d-block mb-3" style="font-size: 15px;">
            {{ __('Photo d\'identité / Profil') }} 
        </label>
        
        <div class="mb-3 d-flex justify-content-center">
            <div class="upac-admission__photo-preview d-flex align-items-center justify-content-center shadow-sm position-relative">
                @if ($photo)
                    <img src="{{ $photo->temporaryUrl() }}" alt="{{ __('Aperçu') }}" style="width: 100%; height: 100%; object-fit: cover;">
                @else
                    <span class="text-muted" style="font-size: 13px;">{{ __('Aucun aperçu') }}</span>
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
                    <label for="first_name">{{ __('Prénom') }}<span>*</span></label>
                </div>
                <div class="rs-contact-input">
                    <input id="first_name" wire:model="first_name" type="text" placeholder="{{ __('Votre prénom') }}">
              
                </div>
                @error('first_name') <span class="text-danger small">{{ $message }}</span> @enderror
            </div>
        </div>

        <div class="col-md-6">
            <div class="rs-contact-input-box">
                <div class="rs-contact-input-title">
                    <label for="last_name">{{ __('Nom') }}<span>*</span></label>
                </div>
                <div class="rs-contact-input">
                    <input id="last_name" wire:model="last_name" type="text" placeholder="{{ __('Votre nom') }}">
                </div>
                @error('last_name') <span class="text-danger small">{{ $message }}</span> @enderror
            </div>
        </div>

        <div class="col-md-6">
            <div class="rs-contact-input-box">
                <div class="rs-contact-input-title">
                    <label for="middle_name">{{ __('Postnom') }}</label>
                </div>
                <div class="rs-contact-input">
                    <input id="middle_name" wire:model="middle_name" type="text" placeholder="{{ __('Votre postnom') }}">
                </div>
                @error('middle_name') <span class="text-danger small">{{ $message }}</span> @enderror
            </div>
        </div>

        <div class="col-md-6">
            <div class="rs-contact-input-box">
                <div class="rs-contact-input-title">
                    <label for="email">{{ __('Adresse Email') }}<span>*</span></label>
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
                    <label for="phone">{{ __('Téléphone') }}<span>*</span></label>
                </div>
                <div class="rs-contact-input">
                    <input id="phone" wire:model="phone" type="text" placeholder="{{ __('Ex: +243...') }}">
                </div>
                @error('phone') <span class="text-danger small">{{ $message }}</span> @enderror
            </div>
        </div>

        <div class="col-md-6">
            <div class="rs-contact-input-box">
                <div class="rs-contact-input-title">
                    <label for="rs-date">{{ __('Date de naissance') }}<span>*</span></label>
                </div>
                <div class="rs-contact-input">
                    <input id="rs-date" wire:model.live="birth_date" name="date" type="text" placeholder="{{ __('Sélectionnez votre date de naissance') }}" autocomplete="off">
               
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
            <option value="">{{ __('Sélectionner le genre') }}</option>
            @foreach(\App\Models\LookupOption::options('gender') as $value => $label)
                <option value="{{ $value }}">{{ $label }}</option>
            @endforeach
        </select>
    </div>
    @error('gender') 
        <div class="invalid-feedback mt-1" style="font-size: 13px;">{{ $message }}</div> 
    @enderror
</div>
    </div>

    
    
    <div class="row">
        <div class="col-md-12" >
            <h5 id="sec-secondaire" class="form-title upac-admission__section-title mt-20 mb-20">
        {{ __('Informations scolaires') }}
    </h5>
            <div class="row">
                
        <div class="col-md-6">
            <div class="rs-contact-input-box">
                <div class="rs-contact-input-title">
                    <label for="school_name">{{ __('École secondaire') }}<span>*</span></label>
                </div>
                <div class="rs-contact-input">
                    <input id="school_name" wire:model="school_name" type="text" placeholder="{{ __('Nom de l\'école d\'origine') }}">
                </div>
                @error('school_name') <span class="text-danger small">{{ $message }}</span> @enderror
            </div>
        </div>
         <div class="col-md-6">
            <div class="rs-contact-input-box">
                <div class="rs-contact-input-title">
                    <label for="school_option">{{ __('Option') }}<span>*</span></label>
                </div>
                <div class="rs-contact-input">
                    <input id="school_option" wire:model="school_option" type="text" placeholder="{{ __('Option suivie à l\'école secondaire') }}">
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
                    <input id="school_grad_year" wire:model="school_grad_year" type="number" min="1960" max="3000" placeholder="{{ __('Ex: 2022') }}">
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
                    <input id="school_percentage" wire:model="school_percentage" type="number" step="0.01" min="50" max="100" placeholder="{{ __('Ex: 65') }}">
                </div>
                @error('school_percentage') <span class="text-danger small">{{ $message }}</span> @enderror
            </div>
        </div>
        <div class="form-group mb-30">
        <label for="school_file">Attestation ou Diplôme d'État (Fichier PDF/Image)</label>
        <input type="file" id="school_file" wire:model="school_file" class="file-input">
        
        <div wire:loading wire:target="school_file" class="text-info small mt-1">
            {{ __('Téléchargement du fichier en cours...') }}
        </div>
        @error('school_file') <span class="text-danger small d-block">{{ $message }}</span> @enderror
    </div>
        </div>
        </div>
        <hr></hr>
        <div class="col-md-12" >
            <h5 id="sec-universite" class="form-title upac-admission__section-title mt-20 mb-20">
        {{ __('Informations académiques si applicable') }}
    </h5>
            <div class="row">
            
        <div class="col-md-6">
            <div class="rs-contact-input-box">
                <div class="rs-contact-input-title">
                    <label for="university_name">Université (Précédente)</label>
                </div>
                <div class="rs-contact-input">
                    <input id="university_name" wire:model="university_name" type="text" placeholder="{{ __('Si applicable') }}">
                </div>
                @error('university_name') <span class="text-danger small">{{ $message }}</span> @enderror
            </div>
        </div>
 <div class="col-md-6">
            <div class="rs-contact-input-box">
                <div class="rs-contact-input-title">
                    <label for="university_option">{{ __('Filière') }}</label>
                </div>
                <div class="rs-contact-input">
                    <input id="university_option" wire:model="university_option" type="text" placeholder="{{ __('Nom de la filière suivie à l\'université') }}">
                </div>
                @error('university_option') <span class="text-danger small">{{ $message }}</span> @enderror
            </div>
        </div>
        <div class="col-md-6">
            <div class="rs-contact-input-box">
                <div class="rs-contact-input-title">
                    <label for="university_grad_year">{{ __('Année d\'obtention') }}</label>
                </div>
                <div class="rs-contact-input">
                    <input id="university_grad_year" wire:model="university_grad_year" type="number" min="1960" max="2026" placeholder="{{ __('Ex: 2025') }}">
                </div>
                @error('university_grad_year') <span class="text-danger small">{{ $message }}</span> @enderror
            </div>
        </div>

        <div class="col-md-6 mb-4">
    <label for="university_mention" class="form-label fw-semibold text-dark mb-2" style="font-size: 15px;">
        {{ __('Mention obtenue') }}
    </label>
    <div class="position-relative">
        <select id="university_mention" 
                    wire:model="university_mention"
                    class="form-select @error('university_mention') is-invalid @enderror">
            <option value="">{{ __('Sélectionner la mention') }}</option>
            <option value="Grande Distinction">{{ __('Grande Distinction') }}</option>
            <option value="Distinction">{{ __('Distinction') }}</option>
            <option value="Satisfaction">{{ __('Satisfaction') }}</option>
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
                    <input id="university_percentage" wire:model="university_percentage" type="number" step="0.01" min="50" max="100" placeholder="{{ __('Ex: 72') }}">
                </div>
                @error('university_percentage') <span class="text-danger small">{{ $message }}</span> @enderror
            </div>
        </div>
        <div class="form-group mb-30">
        <label for="university_file">Attestation ou Diplôme (Fichier PDF/Image)</label>
        <input type="file" id="university_file" wire:model="university_file" class="file-input">
        
        <div wire:loading wire:target="university_file" class="text-info small mt-1">
            {{ __('Téléchargement du fichier en cours...') }}
        </div>
        @error('university_file') <span class="text-danger small d-block">{{ $message }}</span> @enderror
    </div>
        </div>
        </div>
    </div>

    <h5 id="sec-filiere" class="form-title upac-admission__section-title mt-20 mb-20">
        {{ __('Programme d\'Études Choisi') }}
    </h5>
    
    @if($suggestedProgram)
        <div class="upac-admission-suggest" role="note">
            <i class="ri-compass-3-line" aria-hidden="true"></i>
            <span>{!! __('Filière proposée par votre quiz d\'orientation : <strong>:filiere</strong>. Vous pouvez la changer à tout moment.', ['filiere' => e($suggestedProgram)]) !!}</span>
        </div>
        <style>
            .upac-admission-suggest { display: flex; gap: 12px; align-items: center; margin: -6px 0 18px; padding: 12px 16px; border-radius: 14px; background: #fff6dd; color: #4a3d10; font-size: 15px; }
            .upac-admission-suggest i { font-size: 22px; color: #b9860a; }
        </style>
    @endif

    <div class="row">
    <div class="col-md-6 mb-4">
        <label for="selected_program" class="form-label fw-semibold text-dark mb-2" style="font-size: 15px;">
            {{ __('Programme / Filière') }} <span class="text-danger">*</span>
        </label>
        <div class="position-relative">
            <select id="selected_program" 
                    wire:model.live="selected_program" 
                    class="form-select @error('selected_program') is-invalid @enderror">
               
                    <option value="">{{ __('Sélectionnez une filière') }}</option>
                @foreach ($this->departments as $department)
                    <option value="{{ $department->id }}" wire:key="dept-{{ $department->id }}" @selected((string) $department->id === (string) $selected_program)>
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
            {{ __('Niveau ciblé') }} <span class="text-danger">*</span>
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

     <h5 id="sec-documents" class="form-title upac-admission__section-title mt-20 mb-20">
       {{ __('Autres documents') }} 
    </h5>
     <div class="row">
   
        
        <div class="form-group mb-30">
        <label for="national_id">Pièce d'identité / Passeport (Fichier PDF/Image)</label>
        <input type="file" id="national_id" wire:model="national_id" class="file-input">
        
        <div wire:loading wire:target="national_id" class="text-info small mt-1">
            {{ __('Téléchargement du fichier en cours...') }}
        </div>
        @error('national_id') <span class="text-danger small d-block">{{ $message }}</span> @enderror
    </div>
<div class="form-group mb-30">
        <label for="birth_certificate">Certificat de naissance (Fichier PDF/Image)</label>
        <input type="file" id="birth_certificate" wire:model="birth_certificate" class="file-input">
        
        <div wire:loading wire:target="birth_certificate" class="text-info small mt-1">
            {{ __('Téléchargement du fichier en cours...') }}
        </div>
        @error('birth_certificate') <span class="text-danger small d-block">{{ $message }}</span> @enderror
    </div>
    
    <div class="form-group mb-30">
        <label for="good_conduct_certificate">Certificat de bonne conduite, vie et mœurs (Fichier PDF/Image)</label>
        <input type="file" id="good_conduct_certificate" wire:model="good_conduct_certificate" class="file-input">
        
        <div wire:loading wire:target="good_conduct_certificate" class="text-info small mt-1">
            {{ __('Téléchargement du fichier en cours...') }}
        </div>
        @error('good_conduct_certificate') <span class="text-danger small d-block">{{ $message }}</span> @enderror
    </div>
     </div>
    
    <!-- Envoi du dossier et frais d'inscription -->
    <h5 class="form-title upac-admission__section-title mt-20 mb-20" id="paiement">
        Envoi du dossier &amp; frais d'inscription
    </h5>

    @if($paymentAvailable)
    <div class="upac-pay-modes" role="radiogroup" aria-label="{{ __('Mode d\'envoi') }}">
        <label class="upac-pay-mode {{ $submission_mode === 'pay' ? 'is-active' : '' }}">
            <input type="radio" wire:model.live="submission_mode" value="pay">
            <span class="upac-pay-mode-icon"><i class="ri-secure-payment-line" aria-hidden="true"></i></span>
            <span class="upac-pay-mode-text">
                <strong>{{ __('Envoyer et payer maintenant') }}</strong>
                <small>{{ __('Réglez les frais d\'inscription de') }} <b>{{ $fee }}</b> {{ __('en ligne : votre dossier est complet tout de suite.') }}</small>
            </span>
            <span class="upac-pay-mode-badge">{{ __('Recommandé') }}</span>
        </label>
        <label class="upac-pay-mode {{ $submission_mode === 'submit' ? 'is-active' : '' }}">
            <input type="radio" wire:model.live="submission_mode" value="submit">
            <span class="upac-pay-mode-icon"><i class="ri-send-plane-line" aria-hidden="true"></i></span>
            <span class="upac-pay-mode-text">
                <strong>{{ __('Envoyer mon dossier seulement') }}</strong>
                <small>{{ __('Vous paierez les :fee plus tard, en ligne (lien reçu par email) ou au guichet de l\'université.', ['fee' => $fee]) }}</small>
            </span>
        </label>
    </div>

    @if($submission_mode === 'pay')
        @include('livewire.partials.admission-payment-fields')
    @endif
    @else
    <p class="upac-pay-note"><i class="ri-information-line" aria-hidden="true"></i> {{ __('Les frais d\'inscription de') }} <b>{{ $fee }}</b> se règlent au guichet de l'université (paiement en ligne momentanément indisponible).</p>
    @endif

    <div class="rs-contact-btn">
        <button type="submit" wire:loading.attr="disabled" wire:target="envoyer" class="rs-btn hover-yellow radius-6 w-100">
            <span wire:loading.remove wire:target="envoyer">
                @if($paymentAvailable && $submission_mode === 'pay')
                    <i class="ri-lock-line" aria-hidden="true"></i> Envoyer mon dossier et payer {{ $fee }}
                @else
                    Envoyer ma candidature
                @endif
            </span>
            <span wire:loading wire:target="envoyer">{{ __('Traitement en cours...') }}</span>
        </button>
    </div>
</form>
                                @else
                                    @include('livewire.partials.admission-dossier')
                                @endif
                                <div id="form-messages"></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-4 col-lg-4">
                        <aside class="upac-adm-side">
                            @if(! $dossierCode)
                            <!-- Progression du dossier (calculée en direct depuis le formulaire) -->
                            <div class="upac-adm-card upac-adm-progress" x-data="{
                                    groups: [
                                        { id: 'sec-identite', label: 'Identité', fields: ['first_name', 'last_name', 'email', 'phone', 'birth_date', 'gender'] },
                                        { id: 'sec-secondaire', label: 'Études secondaires', fields: ['school_name', 'school_option', 'school_grad_year', 'school_percentage'] },
                                        { id: 'sec-universite', label: 'Parcours universitaire', fields: [], optional: true },
                                        { id: 'sec-filiere', label: 'Filière & niveau', fields: ['selected_program', 'selected_level'] },
                                        { id: 'sec-documents', label: 'Pièces jointes', fields: [], optional: true },
                                    ],
                                    filled(f) { const v = $wire[f]; return v !== null && v !== undefined && String(v).trim() !== ''; },
                                    done(g) { return g.fields.filter((f) => this.filled(f)).length; },
                                    get total() { return this.groups.reduce((n, g) => n + g.fields.length, 0); },
                                    get count() { return this.groups.reduce((n, g) => n + this.done(g), 0); },
                                    get percent() { return Math.round(this.count / this.total * 100); },
                                    go(id) { const el = document.getElementById(id); if (el) window.scrollTo({ top: el.getBoundingClientRect().top + window.scrollY - 130, behavior: 'smooth' }); },
                                }">
                                <div class="upac-adm-progress-head">
                                    <div class="upac-adm-ring" :style="`--p: ${percent}`">
                                        <span x-text="percent + '%'">0%</span>
                                    </div>
                                    <div>
                                        <strong>{{ __('Votre dossier') }}</strong>
                                        <small x-text="percent === 100 ? 'Prêt à être envoyé !' : (total - count) + ' champ' + (total - count > 1 ? 's' : '') + ' obligatoire' + (total - count > 1 ? 's' : '') + ' restant' + (total - count > 1 ? 's' : '')">{{ __('Champs obligatoires à remplir') }}</small>
                                    </div>
                                </div>
                                <ul>
                                    <template x-for="g in groups" :key="g.id">
                                        <li>
                                            <button type="button" @click="go(g.id)" :class="{ 'is-done': !g.optional && done(g) === g.fields.length, 'is-optional': g.optional }">
                                                <i :class="g.optional ? 'ri-checkbox-blank-circle-line' : (done(g) === g.fields.length ? 'ri-checkbox-circle-fill' : 'ri-checkbox-blank-circle-line')" aria-hidden="true"></i>
                                                <span x-text="g.label"></span>
                                                <small x-text="g.optional ? 'facultatif' : done(g) + '/' + g.fields.length"></small>
                                            </button>
                                        </li>
                                    </template>
                                </ul>
                            </div>
                            @endif

                            <!-- Frais d'inscription -->
                            <div class="upac-adm-card upac-adm-fee">
                                <span class="upac-adm-fee-label">{{ __('Frais d\'inscription') }}</span>
                                <strong class="upac-adm-fee-amount">{{ $fee }}</strong>
                                <p>{{ __('Payables à l\'envoi du dossier, plus tard en ligne via le lien reçu par email, ou au guichet de l\'université.') }}</p>
                                <div class="upac-adm-fee-ways">
                                    <span><i class="ri-smartphone-line" aria-hidden="true"></i> {{ __('Mobile Money') }}</span>
                                    <span><i class="ri-bank-card-line" aria-hidden="true"></i> {{ __('Visa / Mastercard') }}</span>
                                    <span><i class="ri-store-2-line" aria-hidden="true"></i> {{ __('Guichet') }}</span>
                                </div>
                                <small><i class="ri-shield-check-line" aria-hidden="true"></i> {{ __('Paiement sécurisé par FlexPay') }}</small>
                                @if(\App\Models\CompteBancaire::public()->exists())
                                    <a href="{{ route('page', 'frais-et-bourses') }}#comment-payer" class="upac-adm-fee-bank"><i class="ri-bank-line" aria-hidden="true"></i> {{ __('Virement bancaire : voir nos comptes officiels') }}</a>
                                @endif
                            </div>

                            <!-- Pièces à préparer -->
                            <div class="upac-adm-card upac-adm-docs" wire:ignore>
                                <h3><i class="ri-folder-check-line" aria-hidden="true"></i> {{ __('Pièces à préparer') }}</h3>
                                <ul>
                                    <li>{{ __('Photo d\'identité récente') }}</li>
                                    <li>{{ __('Diplôme ou attestation d\'État') }}</li>
                                    <li>{{ __('Pièce d\'identité ou passeport') }}</li>
                                    <li>{{ __('Acte de naissance') }}</li>
                                    <li>{{ __('Certificat de bonne vie et mœurs') }}</li>
                                </ul>
                                <small>{{ __('PDF, JPG ou PNG, 10 Mo maximum par fichier. Les pièces jointes sont facultatives pour envoyer le dossier, mais elles accélèrent son étude.') }}</small>
                            </div>

                            <!-- Aide -->
                            <div class="upac-adm-card upac-adm-help" wire:ignore>
                                <div class="upac-adm-help-top">
                                    @if($enterprise?->logo_without_bg)
                                        <img src="{{ asset('storage/' . $enterprise->logo_without_bg) }}" alt="" width="54" height="54">
                                    @endif
                                    <div>
                                        <strong>{{ __('Besoin d\'aide ?') }}</strong>
                                        <small>{{ __('Le Service des Admissions vous répond.') }}</small>
                                    </div>
                                </div>
                                @foreach($enterprise?->phones() ?? [] as $phone)
                                    <a href="{{ $enterprise->telLink($phone) }}"><i class="ri-phone-line" aria-hidden="true"></i> {{ $phone }}</a>
                                @endforeach
                                @if($enterprise?->email)
                                    <a href="mailto:{{ $enterprise->email }}"><i class="ri-mail-line" aria-hidden="true"></i> {{ $enterprise->email }}</a>
                                @endif
                                <a href="{{ route('contact') }}" class="upac-adm-help-btn">{{ __('Nous écrire') }} <i class="ri-arrow-right-up-line" aria-hidden="true"></i></a>
                            </div>
                        </aside>
                    </div>
                </div>
            </div>
        </section>
        <!-- Questions fréquentes -->
        <section class="upac-adm-faq" wire:ignore>
            <div class="container">
                <div class="upac-adm-faq-grid">
                    <div>
                        <span class="upac-admission__eyebrow">{{ __('Questions fréquentes') }}</span>
                        <h2>{{ __('Tout savoir avant de postuler') }}</h2>
                        <p>{{ __('Une autre question ? Consultez la') }} <a href="{{ route('faq') }}">{{ __('FAQ complète') }}</a> {{ __('ou') }} <a href="{{ route('contact') }}">{{ __('écrivez-nous') }}</a>.</p>
                    </div>
                    <div class="upac-adm-faq-list">
                        <details open>
                            <summary>{{ __('Puis-je envoyer mon dossier sans payer tout de suite ?') }}</summary>
                            <p>Oui. Choisissez « Envoyer mon dossier seulement » : vous recevrez par email un lien pour payer les {{ $fee }} plus tard, ou vous pourrez les régler au guichet avec votre code de dossier. Le dossier est étudié dès réception des frais.</p>
                        </details>
                        <details>
                            <summary>{{ __('Comment se passe le paiement Mobile Money ?') }}</summary>
                            <p>{{ __('Indiquez le numéro qui paie : une demande de confirmation s\'affiche sur le téléphone. Saisissez votre code PIN, la page se met à jour toute seule et un reçu vous est envoyé par email.') }}</p>
                        </details>
                        <details>
                            <summary>{{ __('Je n\'ai pas encore tous mes documents, que faire ?') }}</summary>
                            <p>Les pièces jointes sont facultatives à l'envoi. Vous pourrez les présenter au Service des Admissions ; les joindre en ligne accélère toutefois l'étude de votre dossier.</p>
                        </details>
                        <details>
                            <summary>{{ __('Quand vais-je recevoir une réponse ?') }}</summary>
                            <p>{{ __('Dès l\'envoi, vous recevez par email votre code de dossier et votre carte d\'admission. La décision vous est ensuite communiquée par email ou par téléphone après étude du dossier.') }}</p>
                        </details>
                    </div>
                </div>
            </div>
        </section>

        <!-- scholarship area end -->

        <style>
            .upac-admission {
                --admission-blue: var(--rs-theme-blue, var(--upac-blue));
                --admission-ink: #1d2c43;
                --admission-muted: #69778c;
                --admission-border: #e2e8f0;
            }

            .upac-admission .rs-scholarships-area {
                background: var(--upac-mist);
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
                border-bottom: 1px solid var(--upac-mist);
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
                background: var(--upac-mist);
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
                border-top: 1px solid var(--upac-mist);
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

            /* ---- Envoi du dossier & paiement des frais ---- */
            .upac-pay-modes { display: grid; gap: 12px; margin-bottom: 18px; }
            .upac-pay-mode { position: relative; display: flex; align-items: center; gap: 16px; padding: 18px 20px; border: 1.5px solid var(--admission-border); border-radius: 16px; background: #fff; cursor: pointer; transition: border-color .25s, box-shadow .25s, background-color .25s; }
            .upac-pay-mode:hover { border-color: #b9c9db; }
            .upac-pay-mode.is-active { border-color: var(--admission-blue); background: #f5f9fd; box-shadow: 0 0 0 4px rgba(0,58,101,.08); }
            .upac-pay-mode input, .upac-pay-method input { position: absolute; opacity: 0; pointer-events: none; }
            .upac-pay-mode-icon { flex: none; display: inline-flex; width: 48px; height: 48px; align-items: center; justify-content: center; border-radius: 14px; background: var(--upac-mist); color: var(--admission-blue); font-size: 23px; transition: background-color .25s, color .25s; }
            .upac-pay-mode.is-active .upac-pay-mode-icon { background: var(--admission-blue); color: var(--upac-yellow); }
            .upac-pay-mode-text strong { display: block; color: var(--admission-ink); font-size: 16px; }
            .upac-pay-mode-text small { display: block; margin-top: 3px; color: var(--admission-muted); font-size: 13.5px; line-height: 1.5; }
            .upac-pay-mode-badge { margin-left: auto; align-self: flex-start; padding: 4px 10px; border-radius: 20px; background: var(--upac-yellow); color: var(--upac-navy); font-size: 11.5px; font-weight: 700; white-space: nowrap; }
            .upac-pay-box { margin-bottom: 26px; padding: 20px; border-radius: 16px; background: #f6f8fb; }
            .upac-pay-methods { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; }
            .upac-pay-method { position: relative; display: flex; align-items: center; gap: 12px; padding: 14px 16px; border: 1.5px solid var(--admission-border); border-radius: 14px; background: #fff; cursor: pointer; transition: border-color .25s, box-shadow .25s; }
            .upac-pay-method > i { font-size: 24px; color: var(--admission-blue); }
            .upac-pay-method strong { display: block; color: var(--admission-ink); font-size: 15px; }
            .upac-pay-method small { display: block; color: var(--admission-muted); font-size: 12.5px; }
            .upac-pay-method.is-active { border-color: var(--admission-blue); box-shadow: 0 0 0 3px rgba(0,58,101,.1); }
            .upac-pay-phone { margin-top: 16px; }
            .upac-pay-phone label { display: block; margin-bottom: 8px; color: var(--admission-ink); font-size: 14px; font-weight: 600; }
            .upac-pay-phone label span { color: var(--upac-red); }
            .upac-pay-phone-field { position: relative; }
            .upac-pay-phone-field i { position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: var(--admission-blue); }
            .upac-pay-phone-field input { width: 100%; height: 50px; padding: 0 14px 0 40px; border: 1px solid var(--admission-border); border-radius: 10px; background: #fff; }
            .upac-pay-phone-field input:focus { outline: none; border-color: var(--admission-blue); box-shadow: 0 0 0 3px rgba(0,58,101,.1); }
            .upac-pay-phone small { display: block; margin-top: 6px; color: var(--admission-muted); font-size: 12.5px; }
            .upac-pay-note { display: flex; gap: 8px; margin: 14px 0 0; color: var(--admission-muted); font-size: 13.5px; }
            .upac-pay-note i { color: var(--admission-blue); font-size: 17px; }
            .upac-pay-modes + .rs-contact-btn, .upac-pay-note + .rs-contact-btn { margin-top: 10px; }

            /* ---- Écran de suivi du dossier ---- */
            .upac-dossier { animation: upac-dossier-in .6s cubic-bezier(.2,.8,.2,1) both; }
            @keyframes upac-dossier-in { from { opacity: 0; transform: translateY(16px); } }
            .upac-dossier-head { text-align: center; padding-bottom: 26px; border-bottom: 1px solid var(--upac-mist); }
            .upac-dossier-icon { display: inline-flex; width: 86px; height: 86px; align-items: center; justify-content: center; margin-bottom: 16px; border-radius: 50%; font-size: 40px; }
            .upac-dossier-icon.is-ok { background: rgba(21,166,86,.12); color: var(--upac-green); box-shadow: 0 0 0 10px rgba(21,166,86,.06); }
            .upac-dossier-icon.is-sent { background: var(--upac-mist); color: var(--admission-blue); box-shadow: 0 0 0 10px rgba(0,58,101,.04); }
            .upac-dossier-icon.is-warn { background: #fff4d6; color: #b7860a; }
            .upac-dossier-head .upac-admission__eyebrow { display: block; }
            .upac-dossier-head h2 { margin: 6px 0 10px; color: var(--admission-ink); font-size: clamp(24px, 3vw, 30px); }
            .upac-dossier-head p { margin: 0 auto 16px; max-width: 460px; color: var(--admission-muted); font-size: 15px; }
            .upac-dossier-code { display: inline-flex; align-items: center; gap: 12px; padding: 8px 8px 8px 20px; border: 1.5px dashed #b9c9db; border-radius: 14px; background: #f6f8fb; }
            .upac-dossier-code strong { font-family: ui-monospace, Menlo, Consolas, monospace; font-size: 22px; letter-spacing: 2px; color: var(--admission-blue); }
            .upac-dossier-code button { display: inline-flex; align-items: center; gap: 5px; padding: 8px 14px; border: 0; border-radius: 10px; background: var(--admission-blue); color: #fff; font-size: 13px; font-weight: 700; }
            .upac-dossier-program { display: block; margin-top: 14px; color: var(--admission-muted); font-size: 14px; }
            .upac-dossier-pay { margin-top: 26px; padding: 22px; border-radius: 18px; background: #fff8e6; border: 1px solid #fbe4a6; }
            .upac-dossier-pay.is-paid { background: #eaf8f0; border-color: #bfe8cf; }
            .upac-dossier-pay.is-failed { background: #fdeeee; border-color: #f5c6c7; }
            .upac-dossier-status { display: flex; align-items: flex-start; gap: 14px; }
            .upac-dossier-status > i { flex: none; font-size: 30px; color: #b7860a; }
            .upac-dossier-pay.is-paid .upac-dossier-status > i { color: var(--upac-green); }
            .upac-dossier-pay.is-failed .upac-dossier-status > i { color: var(--upac-red); }
            .upac-dossier-status strong { display: block; margin-bottom: 3px; color: var(--admission-ink); font-size: 17px; }
            .upac-dossier-status span { display: block; color: #4d5b6d; font-size: 14px; line-height: 1.55; }
            .upac-dossier-status .upac-dossier-reason { margin: 4px 0 6px; padding: 8px 12px; border-radius: 10px; background: rgba(255,255,255,.7); color: #8a1c1f; font-weight: 600; }
            .upac-dossier-countdown { display: block; margin-top: 8px; color: var(--admission-muted); font-size: 12.5px; font-variant-numeric: tabular-nums; }
            .upac-dossier-spinner { flex: none; width: 30px; height: 30px; border-radius: 50%; border: 3px solid rgba(0,58,101,.15); border-top-color: var(--admission-blue); animation: upac-dossier-spin .9s linear infinite; }
            @keyframes upac-dossier-spin { to { transform: rotate(360deg); } }
            .upac-dossier-form { margin-top: 18px; }
            .upac-dossier-form .upac-pay-box { background: #fff; margin-bottom: 14px; }
            .upac-dossier-actions { display: flex; flex-wrap: wrap; gap: 10px; margin-top: 16px; }
            .upac-dossier-btn { display: inline-flex; align-items: center; justify-content: center; gap: 8px; padding: 13px 22px; border: 0; border-radius: 50px; background: var(--admission-blue); color: #fff; font-weight: 700; transition: background-color .25s, color .25s; }
            .upac-dossier-btn:hover { background: var(--upac-yellow); color: var(--upac-navy); }
            .upac-dossier-btn.is-ghost { background: #fff; color: var(--admission-blue); border: 1px solid #d6e0ea; }
            .upac-dossier-btn.is-pay { width: 100%; padding: 16px; font-size: 16px; }
            .upac-dossier-btn:disabled { opacity: .7; }
            .upac-dossier-foot { display: flex; flex-wrap: wrap; justify-content: center; gap: 22px; margin-top: 26px; }
            .upac-dossier-link { display: inline-flex; align-items: center; gap: 5px; border: 0; background: none; padding: 0; color: var(--admission-blue); font-weight: 700; font-size: 14.5px; }
            @media (max-width: 575px) {
                .upac-pay-methods { grid-template-columns: 1fr; }
                .upac-pay-mode { align-items: flex-start; padding: 16px; }
                .upac-pay-mode-badge { position: absolute; top: -10px; right: 14px; }
                .upac-dossier-code strong { font-size: 18px; letter-spacing: 1px; }
            }

            /* =========== Refonte 2026 : en-tête, étapes, colonne latérale, FAQ =========== */
            .upac-admission { background: var(--upac-mist); }
            .upac-admission .upac-hero { padding-bottom: 190px; }

            /* Étapes, posées à cheval sur l'en-tête */
            .upac-adm-steps { position: relative; z-index: 2; margin-top: -150px; }
            .upac-adm-steps ol { display: grid; grid-template-columns: repeat(4, 1fr); gap: 16px; margin: 0; padding: 0; list-style: none; counter-reset: none; }
            .upac-adm-steps li { position: relative; padding: 26px 24px 24px; border-radius: 22px; background: rgba(255,255,255,.96); box-shadow: 0 30px 60px -38px rgba(0,31,56,.55); animation: upac-adm-up .8s cubic-bezier(.2,.8,.2,1) var(--d) both; transition: transform .4s cubic-bezier(.2,.8,.2,1), box-shadow .4s; }
            .upac-adm-steps li:hover { transform: translateY(-6px); box-shadow: 0 36px 60px -34px rgba(0,31,56,.6); }
            @keyframes upac-adm-up { from { opacity: 0; transform: translateY(30px); } }
            .upac-adm-steps li::after { content: ""; position: absolute; top: 50%; right: -12px; width: 8px; height: 8px; border-top: 2px solid #c9d6e3; border-right: 2px solid #c9d6e3; transform: translateY(-50%) rotate(45deg); }
            .upac-adm-steps li:last-child::after { display: none; }
            .upac-adm-step-num { position: absolute; top: 18px; right: 20px; font-family: var(--rs-ff-title); font-size: 34px; font-weight: 700; line-height: 1; color: transparent; -webkit-text-stroke: 1.2px #c9d6e3; }
            .upac-adm-steps li > i { display: inline-flex; width: 52px; height: 52px; align-items: center; justify-content: center; margin-bottom: 16px; border-radius: 16px; background: var(--admission-blue); color: var(--upac-yellow); font-size: 24px; }
            .upac-adm-steps li:nth-child(3) > i { background: var(--upac-yellow); color: var(--upac-navy); }
            .upac-adm-steps strong { display: block; color: var(--admission-ink); font-size: 17px; }
            .upac-adm-steps small { display: block; margin-top: 4px; color: var(--admission-muted); font-size: 13.5px; line-height: 1.5; }

            /* Corps */
            .upac-admission .upac-adm-body { padding: 60px 0 90px; background: transparent; }
            .upac-admission .rs-contact-three .rs-contact-form-wrapper { border: 0; border-radius: 28px; box-shadow: 0 40px 80px -56px rgba(0,31,56,.55); }
            .upac-admission__form-intro { position: relative; padding-left: 0; }
            .upac-admission__form-intro h2 { font-family: var(--rs-ff-title); }
            .upac-admission__section-title { scroll-margin-top: 130px; }

            /* Colonne latérale */
            .upac-adm-side { position: sticky; top: 110px; display: grid; gap: 18px; }
            .upac-adm-card { padding: 24px; border-radius: 24px; background: #fff; box-shadow: 0 24px 50px -40px rgba(0,31,56,.5); }
            .upac-adm-progress-head { display: flex; align-items: center; gap: 16px; padding-bottom: 18px; margin-bottom: 8px; border-bottom: 1px solid var(--upac-mist); }
            .upac-adm-ring { --p: 0; flex: none; position: relative; display: grid; place-items: center; width: 74px; height: 74px; border-radius: 50%; background: conic-gradient(var(--upac-green) calc(var(--p) * 1%), #e8eef5 0); transition: background .5s; }
            .upac-adm-ring::before { content: ""; position: absolute; inset: 7px; border-radius: 50%; background: #fff; }
            .upac-adm-ring span { position: relative; font-family: var(--rs-ff-title); font-size: 18px; font-weight: 700; color: var(--admission-ink); }
            .upac-adm-progress-head strong { display: block; color: var(--admission-ink); font-size: 18px; }
            .upac-adm-progress-head small { display: block; color: var(--admission-muted); font-size: 13.5px; }
            .upac-adm-progress ul { margin: 0; padding: 0; list-style: none; }
            .upac-adm-progress button { display: flex; align-items: center; gap: 10px; width: 100%; padding: 10px 8px; border: 0; border-radius: 12px; background: none; text-align: left; color: var(--admission-ink); font-size: 14.5px; font-weight: 600; transition: background-color .2s; }
            .upac-adm-progress button:hover { background: var(--upac-mist); }
            .upac-adm-progress button i { font-size: 19px; color: #c2cfdc; transition: color .3s, transform .3s; }
            .upac-adm-progress button.is-done i { color: var(--upac-green); transform: scale(1.1); }
            .upac-adm-progress button small { margin-left: auto; color: var(--admission-muted); font-size: 12.5px; font-weight: 600; }
            .upac-adm-progress button.is-optional span { color: var(--admission-muted); }

            .upac-adm-fee { position: relative; overflow: hidden; background: radial-gradient(400px 220px at 100% 0%, rgba(253,199,47,.25), transparent 60%), linear-gradient(140deg, var(--upac-navy), var(--upac-blue)); color: #fff; }
            .upac-adm-fee-label { font-size: 12px; font-weight: 700; letter-spacing: 2px; text-transform: uppercase; color: var(--upac-yellow); }
            .upac-adm-fee-amount { display: block; margin: 6px 0 8px; font-family: var(--rs-ff-title); font-size: 46px; line-height: 1; color: #fff; }
            .upac-adm-fee p { margin: 0 0 16px; color: rgba(255,255,255,.75); font-size: 14px; line-height: 1.6; }
            .upac-adm-fee-ways { display: flex; flex-wrap: wrap; gap: 6px; margin-bottom: 14px; }
            .upac-adm-fee-ways span { display: inline-flex; align-items: center; gap: 5px; padding: 6px 11px; border-radius: 20px; background: rgba(255,255,255,.1); font-size: 12.5px; font-weight: 600; }
            .upac-adm-fee-bank { display: flex; align-items: center; gap: 6px; margin-top: 10px; color: var(--upac-yellow, #FDC72F); font-size: 13.5px; font-weight: 700; text-decoration: none; }
            .upac-adm-fee-bank:hover { color: #fff; }
            .upac-adm-fee > small { display: flex; align-items: center; gap: 6px; color: rgba(255,255,255,.6); font-size: 12.5px; }

            .upac-adm-docs h3 { display: flex; align-items: center; gap: 8px; margin: 0 0 14px; font-size: 18px; color: var(--admission-ink); }
            .upac-adm-docs h3 i { color: var(--admission-blue); }
            .upac-adm-docs ul { margin: 0 0 12px; padding: 0; list-style: none; display: grid; gap: 9px; }
            .upac-adm-docs li { display: flex; align-items: center; gap: 9px; color: #3c4a5c; font-size: 14.5px; }
            .upac-adm-docs li::before { content: ""; flex: none; width: 18px; height: 18px; border-radius: 6px; background: var(--upac-mist) url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24'%3E%3Cpath fill='%23003A65' d='M10 15.17 19.19 6l1.42 1.41L10 18 3.39 11.39 4.8 9.98z'/%3E%3C/svg%3E") center / 13px no-repeat; }
            .upac-adm-docs small { display: block; color: var(--admission-muted); font-size: 12.5px; line-height: 1.55; }

            .upac-adm-help-top { display: flex; align-items: center; gap: 12px; margin-bottom: 14px; }
            .upac-adm-help-top img { flex: none; object-fit: contain; }
            .upac-adm-help-top strong { display: block; color: var(--admission-ink); font-size: 17px; }
            .upac-adm-help-top small { color: var(--admission-muted); font-size: 13px; }
            .upac-adm-help > a { display: flex; align-items: center; gap: 8px; padding: 7px 0; color: #3c4a5c; font-size: 14.5px; font-weight: 600; word-break: break-word; }
            .upac-adm-help > a i { color: var(--admission-blue); }
            .upac-adm-help > a:hover { color: var(--admission-blue); }
            .upac-adm-help > a.upac-adm-help-btn { justify-content: center; margin-top: 10px; padding: 13px; border-radius: 50px; background: var(--upac-mist); color: var(--admission-blue); transition: background-color .25s, color .25s; }
            .upac-adm-help > a.upac-adm-help-btn:hover { background: var(--admission-blue); color: #fff; }
            .upac-adm-help > a.upac-adm-help-btn:hover i { color: var(--upac-yellow); }

            /* FAQ */
            .upac-adm-faq { padding: 0 0 110px; }
            .upac-adm-faq-grid { display: grid; grid-template-columns: 1fr 1.5fr; gap: 50px; padding: 50px; border-radius: 30px; background: #fff; box-shadow: 0 40px 80px -60px rgba(0,31,56,.5); }
            .upac-adm-faq h2 { margin: 8px 0 12px; font-size: clamp(26px, 3vw, 36px); color: var(--admission-ink); }
            .upac-adm-faq-grid > div:first-child p { color: var(--admission-muted); }
            .upac-adm-faq-grid > div:first-child a { font-weight: 700; color: var(--admission-blue); border-bottom: 2px solid var(--upac-yellow); }
            .upac-adm-faq-list { display: grid; gap: 10px; }
            .upac-adm-faq details { border: 1px solid #e8eef5; border-radius: 16px; background: #fbfcfe; transition: background-color .25s, border-color .25s; }
            .upac-adm-faq details[open] { background: #fff; border-color: #cfdbe7; box-shadow: 0 16px 30px -26px rgba(0,31,56,.5); }
            .upac-adm-faq summary { position: relative; padding: 18px 52px 18px 20px; list-style: none; cursor: pointer; color: var(--admission-ink); font-weight: 700; font-size: 15.5px; }
            .upac-adm-faq summary::-webkit-details-marker { display: none; }
            .upac-adm-faq summary::after { content: "+"; position: absolute; right: 18px; top: 50%; display: grid; place-items: center; width: 26px; height: 26px; border-radius: 50%; background: var(--upac-mist); color: var(--admission-blue); font-size: 18px; transform: translateY(-50%); transition: transform .3s, background-color .3s, color .3s; }
            .upac-adm-faq details[open] summary::after { content: "–"; background: var(--admission-blue); color: #fff; }
            .upac-adm-faq details p { margin: 0; padding: 0 20px 18px; color: #4d5b6d; font-size: 14.5px; line-height: 1.7; }

            @media (max-width: 1199px) {
                .upac-adm-steps ol { grid-template-columns: repeat(2, 1fr); }
                .upac-adm-steps li::after { display: none; }
            }
            @media (max-width: 991px) {
                .upac-adm-side { position: static; }
                .upac-adm-faq-grid { grid-template-columns: 1fr; gap: 26px; padding: 34px 26px; }
            }
            @media (max-width: 575px) {
                .upac-admission .upac-hero { padding-bottom: 150px; }
                .upac-adm-steps { margin-top: -110px; }
                .upac-adm-steps ol { grid-template-columns: 1fr 1fr; gap: 10px; }
                .upac-adm-steps li { padding: 18px 16px; border-radius: 18px; }
                .upac-adm-steps li > i { width: 42px; height: 42px; font-size: 20px; margin-bottom: 10px; border-radius: 12px; }
                .upac-adm-step-num { font-size: 24px; top: 14px; right: 14px; }
                .upac-adm-steps strong { font-size: 15px; }
                .upac-adm-steps small { font-size: 12.5px; }
                .upac-admission .upac-adm-body { padding: 40px 0 60px; }
                .upac-admission .rs-contact-three .rs-contact-form-wrapper { border-radius: 22px; }
                .upac-adm-faq-grid { border-radius: 22px; padding: 26px 18px; }
            }
            @media (prefers-reduced-motion: reduce) { .upac-adm-steps li { animation: none; } }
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

