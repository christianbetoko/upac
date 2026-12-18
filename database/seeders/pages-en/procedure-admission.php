<?php
return [
    'title' => 'How to apply',
    'eyebrow' => 'Admissions 2026-2027',
    'subtitle' => 'From your online application to submitting your file on campus: every step to join the Pan-African University of Congo.',
    'meta_description' => 'How to enroll at UPAC: requirements, documents, 50 USD fee, online application and file submission at the Mont-Ngafula campus.',
    'sections' => [
        ['type' => 'text', 'data' => [
            'eyebrow' => 'Applications open', 'title' => 'Joining UPAC in 2026-2027',
            'content' => '<p>Applications for the <strong>2026-2027</strong> academic year are open <strong>from Bachelor\'s to Master\'s level</strong>, for <strong>day and evening classes</strong>, in our eight programs: Architecture, Computer Engineering, Economics, Law, International Relations, Communication, Health Sciences and Medicine.</p><p>Places are limited, so we encourage applicants to prepare their file without delay.</p>',
            'image' => 'affiche-inscriptions', 'image_position' => 'right', 'background' => 'white',
        ]],
        ['type' => 'timeline', 'data' => [
            'eyebrow' => 'Step by step', 'title' => 'Your application in 4 steps', 'background' => 'light',
            'items' => [
                ['date' => 'Step 1', 'title' => 'Fill in the online form', 'text' => 'Identity, secondary education, any previous university studies and chosen program, on the Admission page of the website.'],
                ['date' => 'Step 2', 'title' => 'Attach your documents', 'text' => 'Secondary school diploma or certificate, ID, birth certificate, certificate of good conduct: as PDF files or photos.'],
                ['date' => 'Step 3', 'title' => 'Pay the application fee', 'text' => '50 USD, online by Mobile Money or bank card, or later at the university\'s cash desk. A receipt is sent to you by email.'],
                ['date' => 'Step 4', 'title' => 'Submit your file on campus', 'text' => 'In person, at the admissions office on the Mont-Ngafula campus. The decision and your admission card are sent to you by email.'],
            ],
        ]],
        ['type' => 'cards', 'data' => [
            'eyebrow' => 'Admission requirements', 'title' => 'Documents to provide', 'style' => 'icon', 'columns' => 3, 'background' => 'white',
            'items' => [
                ['icon' => 'ri-award-line', 'title' => 'Secondary school diploma', 'text' => 'Diplôme d\'État or its equivalent.'],
                ['icon' => 'ri-camera-line', 'title' => 'Two passport photos', 'text' => 'Recent, passport format.'],
                ['icon' => 'ri-file-list-3-line', 'title' => 'Report cards', 'text' => 'Report cards for the last two years of secondary school.'],
                ['icon' => 'ri-user-heart-line', 'title' => 'Certificates', 'text' => 'Birth certificate and certificate of good conduct.'],
                ['icon' => 'ri-money-dollar-circle-line', 'title' => 'Registration fee', 'text' => '50 USD, payable online or at the cash desk.'],
                ['icon' => 'ri-draft-line', 'title' => 'Special registrations', 'text' => 'A duly signed transcript, for applicants who already have a university background.'],
            ],
        ]],
        ['type' => 'cards', 'data' => [
            'eyebrow' => 'Entry requirements', 'title' => 'Bachelor\'s or Master\'s?', 'style' => 'number', 'columns' => 2, 'background' => 'light',
            'items' => [
                ['title' => 'Entering a Bachelor\'s program', 'text' => 'Hold the Congolese secondary school diploma or an equivalent qualification. Some programs, such as Computer Engineering, recommend a science or technical background.'],
                ['title' => 'Entering a Master\'s program', 'text' => 'Hold a Bachelor\'s degree in a field related to the chosen Master\'s. Direct entry into the second year is possible by decision of the admissions board.'],
            ],
        ]],
        ['type' => 'cta', 'data' => [
            'title' => 'Ready to join us?', 'text' => 'Apply online now. Still unsure which program to choose? Take our orientation quiz.',
            'button_label' => 'Submit my application', 'button_url' => '/en/admission', 'image' => 'facade-upac',
        ]],
    ],
];
