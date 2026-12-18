<?php

namespace Database\Seeders;

/** Textes anglais utilisés par EnglishContentSeeder (clés = textes français actuels). */
class EnglishContent
{
    public static function menu(): array
    {
        return [
            'Accueil' => 'Home', "L'université" => 'University', 'Qui sommes-nous ?' => 'Who we are', 'À propos' => 'About us',
            'Historique' => 'History', "15 ans de l'UPAC" => '15 years of UPAC', 'Politique générale' => 'General policy',
            'Symbolisme & identité' => 'Symbols & identity', 'Ouverture internationale' => 'International outlook', 'Nos alumni' => 'Our alumni',
            'Organisation' => 'Organisation', 'Organisation administrative' => 'Administration', 'Stratégies pédagogiques' => 'Teaching approach',
            'Le système LMD' => 'The LMD system', 'Gouvernance' => 'Governance', 'La présidence' => 'The Chairman', 'Le Rectorat' => 'The Rectorate',
            'Le Secrétariat général' => 'The General Secretariat', 'Les Services académiques' => 'Academic services', 'La Coopération internationale' => 'International cooperation',
            'Campus' => 'Campus', 'Plan d\'accès et visite' => 'Getting here & campus tour', 'Bibliothèque & salles informatiques' => 'Library & computer rooms',
            'Restaurant universitaire' => 'University restaurant', 'Associations' => 'Student associations', 'Logement' => 'Housing',
            'Formations' => 'Programs', 'Cursus LMD' => 'LMD degrees', 'Filières' => 'Programs', 'Formations continues' => 'Continuing education',
            'Séminaires & ateliers' => 'Seminars & workshops', 'Certifications' => 'Certifications', 'Formations professionnelles courtes' => 'Short professional courses',
            'Cours de langues' => 'Language courses', "S'orienter" => 'Find your way', 'Quelle filière pour moi ?' => 'Which program for me?',
            'Procédure d\'admission' => 'How to apply', 'Admissions' => 'Admissions', 'Candidater' => 'Apply', 'Déposer ma candidature' => 'Submit my application',
            'Frais et bourses' => 'Fees & scholarships', 'Calendrier académique' => 'Academic calendar', "S'informer" => 'Learn more',
            'Étudiants internationaux' => 'International students', 'Questions fréquentes' => 'FAQ', 'Plan d\'accès' => 'How to get here',
            'Services' => 'Services', 'Carrières : stages et emplois' => 'Careers: internships & jobs', 'Vérifier un diplôme' => 'Verify a degree',
            'Espace étudiant (ENT)' => 'Student portal', 'Recherche' => 'Research', 'La recherche à l\'UPAC' => 'Research at UPAC',
            'Publications & revues' => 'Publications & journals', 'Coopération internationale' => 'International cooperation',
            'Actualités & médias' => 'News & media', 'Actualités' => 'News', 'À la une (toutes les infos)' => 'Featured (all news)',
            'Communiqués officiels' => 'Official announcements', 'Agenda & événements' => 'Events', 'Médias' => 'Media', 'Galerie photos' => 'Photo gallery',
            'Galerie vidéos' => 'Video gallery', 'Ressources de marque' => 'Brand resources', 'Podcasts & interviews' => 'Podcasts & interviews', 'Contact' => 'Contact',
        ];
    }

    public static function menuPromos(): array
    {
        return [
            'Année académique {annee}' => ['tag' => 'Applications open', 'title' => 'Academic year {annee}', 'cta' => 'Apply now'],
            '15 ans de l\'UPAC : Noces de cristal' => ['tag' => 'Anniversary', 'title' => '15 years of UPAC: Crystal anniversary', 'cta' => 'Discover'],
            'Génie Informatique & Intelligence Artificielle' => ['tag' => 'Featured', 'title' => 'Computer Engineering & Artificial Intelligence', 'cta' => 'Discover the program'],
        ];
    }

    public static function faqs(): array
    {
        return EnglishFaqs::all();
    }

    public static function faqCategories(): array
    {
        return [
            'Admission & inscription' => 'Admission & registration', 'Frais & paiements' => 'Fees & payments', 'Formations & filières' => 'Programs',
            'Système LMD & études' => 'LMD system & studies', 'Bourses' => 'Scholarships', 'Vie étudiante & campus' => 'Student life & campus',
            'Étudiants internationaux' => 'International students', 'L\'université' => 'The university', 'Contact' => 'Contact', 'Académique' => 'Academics',
        ];
    }

    public static function departments(): array
    {
        return [
            'architecture' => ['name' => 'Architecture', 'tagline' => 'Designing spaces and cities that serve the people who live in them.',
                'description' => 'The Architecture program trains, within the LMD system, professionals able to design and represent architectural projects, from sketch to model, taking into account uses, building techniques and the environment.'],
            'genie-informatique-ia' => ['name' => 'Computer Engineering & Artificial Intelligence', 'tagline' => 'Designing, securing and making tomorrow\'s digital systems intelligent.',
                'description' => 'From application development to cybersecurity and artificial intelligence, the program trains, within the LMD system, computer scientists who are operational from the Bachelor\'s degree and security experts at Master\'s level.'],
            'droit' => ['name' => 'Law', 'tagline' => 'Understanding, defending and advancing the rule of law.',
                'description' => 'The Law program trains, within the LMD system, rigorous lawyers able to analyse texts, reason about concrete situations and advise individuals, companies and institutions.'],
            'relations-internationales' => ['name' => 'International Relations', 'tagline' => 'Making sense of the world and giving Africa a voice.',
                'description' => 'The International Relations program trains, within the LMD system, professionals able to analyse the political, economic and diplomatic issues of today\'s world, with a particular focus on Africa and its place in the world.'],
            'economie' => ['name' => 'Economics', 'tagline' => 'Analysing, deciding and creating value for development.',
                'description' => 'The Economics program trains, within the LMD system, economists and managers able to analyse data, understand how markets work and inform the decisions of companies and public authorities.'],
            'medecine-humaine' => ['name' => 'Medicine', 'tagline' => 'Caring with science, rigour and humanity.',
                'description' => 'The Medicine program prepares future doctors through training that combines basic sciences, clinical teaching and internships, to provide competent and ethical care.'],
            'sciences-de-sante-biologie-clinique' => ['name' => 'Health Sciences / Clinical Biology', 'tagline' => 'In the laboratory, at the heart of diagnosis and care.',
                'description' => 'The Health Sciences / Clinical Biology program trains, within the LMD system, health and laboratory professionals able to perform the biological analyses that guide patient diagnosis and follow-up.'],
            'communication' => ['name' => 'Communication', 'tagline' => 'Informing, persuading and connecting organisations with their audiences.',
                'description' => 'The Communication program trains, within the LMD system, communicators able to design messages, manage the image of organisations and master both traditional and digital media.'],
        ];
    }

    public static function faculties(): array
    {
        return [
            'Faculté des Sciences et Techniques' => 'Faculty of Science and Technology',
            'Faculté de Droit, Économie, Relations internationales et Communication' => 'Faculty of Law, Economics, International Relations and Communication',
            'Faculté de Médecine et Sciences de santé' => 'Faculty of Medicine and Health Sciences',
        ];
    }

    public static function lookups(): array
    {
        return [
            'program_degree' => ['licence' => 'Bachelor\'s degree', 'master' => 'Master\'s degree', 'doctorat' => 'Doctorate', 'certificat' => 'Certificate'],
            'job_type' => ['stage' => 'Internship', 'emploi' => 'Job', 'recrutement_upac' => 'Working at UPAC'],
            'document_type' => ['diplome' => 'Degree', 'releve_notes' => 'Transcript', 'attestation_reussite' => 'Certificate of completion', 'attestation_frequentation' => 'Certificate of attendance'],
            'communique_category' => ['academique' => 'Academic', 'administratif' => 'Administrative', 'admissions' => 'Admissions & registration', 'autre' => 'Other', 'examens' => 'Exams & results', 'vie_etudiante' => 'Student life'],
            'album_category' => ['academique' => 'Academic life', 'campus' => 'Campus life', 'ceremonies' => 'Ceremonies & graduations', 'evenements' => 'Events & conferences', 'partenariats' => 'Visits & partnerships', 'sport_culture' => 'Sport & culture'],
            'video_category' => ['campus' => 'Campus life', 'ceremonies' => 'Ceremonies', 'conferences' => 'Conferences & debates', 'cours' => 'Lessons & tutorials', 'institutionnel' => 'Corporate films', 'temoignages' => 'Testimonials'],
            'publication_type' => ['actes' => 'Conference proceedings', 'article' => 'Research article', 'chapitre' => 'Book chapter', 'ouvrage' => 'Book', 'rapport' => 'Study report', 'revue' => 'Journal issue', 'these' => 'Thesis & dissertation'],
            'podcast_type' => ['interview' => 'Interview', 'podcast' => 'Podcast'],
            'speaker_role' => ['guest' => 'Guest', 'keynote' => 'Keynote speaker', 'moderator' => 'Moderator', 'panelist' => 'Panellist'],
            'course_unit_type' => ['decouverte' => 'Discovery units', 'majeure' => 'Major units', 'mineure' => 'Minor units', 'stage' => 'Internships & projects'],
            'member_category' => ['academique' => 'Academic staff', 'administration' => 'Administrative staff', 'direction' => 'Leadership & governance'],
            'gender' => ['F' => 'Female', 'M' => 'Male'],
            'brand_asset_category' => ['autre' => 'Other resources', 'charte' => 'Brand guidelines', 'logo' => 'Logos', 'modele' => 'Document templates', 'photo' => 'Official photos', 'presentation' => 'Presentations'],
        ];
    }

    /** En-têtes des pages de l'université (le contenu détaillé garde le français tant qu'il n'est pas traduit). */
    public static function pageHeaders(): array
    {
        return [
            'a-propos' => ['title' => 'About UPAC', 'eyebrow' => 'Who we are', 'subtitle' => 'Pan-African University of Congo: elitism, innovation, personal growth. An institution committed to training the leaders Africa needs.'],
            'historique' => ['title' => 'Our history', 'eyebrow' => 'Since 2010', 'subtitle' => 'Since 2010, the Pan-African University of Congo has chosen excellence, innovation and personal growth.'],
            'politique-generale' => ['title' => 'General policy', 'subtitle' => 'Promoting a dynamic, caring university that serves the community: identity, missions, organisation and ambitions of UPAC.'],
            'identite-visuelle' => ['title' => 'Symbols & visual identity', 'subtitle' => '“Elitism, innovation, personal growth” – Duc in altum. What UPAC\'s motto, colours and shapes stand for.'],
            'ouverture-internationale' => ['title' => 'International outlook', 'subtitle' => 'Training, connecting and building the future: UPAC at the heart of an international dynamic.'],
            'alumni' => ['title' => 'They studied at UPAC', 'subtitle' => 'From Benin to Chad, from Bangui to Kinshasa: they studied at UPAC and carry its pan-African ideal today.'],
            'organisation-administrative' => ['title' => 'Administration', 'subtitle' => 'An efficient administration serving academic excellence.'],
            'strategies-pedagogiques' => ['title' => 'Teaching approach', 'subtitle' => 'Semesters, participatory methods, continuous assessment and close links with the professional world: UPAC\'s teaching approach for student success.'],
            'systeme-lmd' => ['title' => 'The LMD system', 'eyebrow' => 'All about the LMD system in the DRC', 'subtitle' => 'Bachelor, Master, Doctorate: three cycles, transferable credits and a competency-based approach. The guide to the reform, by UPAC\'s Rector.'],
            'mot-du-president' => ['title' => 'Message from the Chairman of the Board', 'subtitle' => 'Building the future: the Pan-African University of Congo, a beacon of the LMD system and a driver of development in the DRC.'],
            'mot-du-recteur' => ['title' => 'Message from the Rector', 'subtitle' => 'A commitment to excellence and the future.'],
            'secretariat-general' => ['title' => 'The General Academic Secretariat', 'subtitle' => 'Implementing UPAC\'s vision and organisation for the development of Africa.'],
            'services-academiques' => ['title' => 'Academic services', 'subtitle' => 'A rigorous and transparent academic organisation, serving the success of every student.'],
            'cooperation-internationale' => ['title' => 'International Cooperation Officer', 'subtitle' => 'Training, connecting and building the future: forging partnerships that take UPAC beyond borders.'],
            'infrastructures' => ['title' => 'Our facilities', 'eyebrow' => 'Campus', 'subtitle' => 'Modern facilities for outstanding education.'],
            'upac-15-ans' => ['title' => '15 years of UPAC: Crystal anniversary', 'eyebrow' => 'Anniversary', 'subtitle' => 'Fifteen years serving knowledge, unity and African development. A forerunner of the LMD system in the DRC.'],
            'conditions-d-utilisation' => ['title' => 'Terms of use', 'subtitle' => 'Rules for accessing and using the official website of the Pan-African University of Congo.'],
            'politique-de-confidentialite' => ['title' => 'Privacy policy', 'subtitle' => 'What data UPAC collects on this website, why, how long it is kept and how to exercise your rights.'],
        ];
    }
}
