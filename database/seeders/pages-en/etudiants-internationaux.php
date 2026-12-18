<?php
return [
    'title' => 'International students',
    'eyebrow' => 'Studying in Kinshasa',
    'subtitle' => 'From Benin to Chad, from Bangui to Brazzaville: UPAC welcomes students from all over Africa.',
    'meta_description' => 'Studying at the Pan-African University of Congo from abroad: application, diploma equivalence, support and international partnerships.',
    'sections' => [
        ['type' => 'text', 'data' => [
            'eyebrow' => 'A pan-African university', 'title' => 'Welcome to UPAC',
            'content' => '<p>True to its pan-African vocation, the Pan-African University of Congo welcomes students from all over Africa: <strong>Benin, Chad, Central African Republic, Congo-Brazzaville</strong>… Our alumni now hold positions of responsibility in their countries.</p><p>Read their stories on the <a href="/en/universite/alumni">alumni</a> page.</p>',
            'image' => '15ans-partenaires-italiens', 'image_position' => 'right', 'background' => 'white',
        ]],
        ['type' => 'timeline', 'data' => [
            'eyebrow' => 'Your steps', 'title' => 'Applying from abroad', 'background' => 'light',
            'items' => [
                ['date' => '1', 'title' => 'Online application', 'text' => 'Fill in the application form and attach your secondary school diploma and your passport.'],
                ['date' => '2', 'title' => 'Equivalence review', 'text' => 'Foreign diplomas are reviewed case by case by the admissions office.'],
                ['date' => '3', 'title' => 'Fee payment', 'text' => '50 USD, payable online by bank card or Mobile Money.'],
                ['date' => '4', 'title' => 'Arrival and file submission', 'text' => 'The paper file is submitted in person on the Mont-Ngafula campus.'],
            ],
        ]],
        ['type' => 'cards', 'data' => [
            'eyebrow' => 'Open to the world', 'title' => 'A connected university', 'style' => 'icon', 'columns' => 3, 'background' => 'white',
            'items' => [
                ['icon' => 'ri-global-line', 'title' => 'South-South and North-South cooperation', 'text' => 'Agreement with Sona College of Technology (India), partnership with the Islamic University of Congo, closer ties with Cuban and Japanese universities.'],
                ['icon' => 'ri-user-voice-line', 'title' => 'Visiting professors', 'text' => 'Lecturers from partner African and European universities teach in our programs.'],
                ['icon' => 'ri-graduation-cap-line', 'title' => 'LMD degrees', 'text' => 'Degrees that comply with the Bachelor-Master-Doctorate system, recognisable internationally.'],
            ],
        ]],
        ['type' => 'cta', 'data' => [
            'title' => 'Preparing your arrival', 'text' => 'Equivalence, residence, accommodation: the admissions office answers your questions by email (info@upac-rdc.com) or on WhatsApp at +243 897 014 134.',
            'button_label' => 'Write to us', 'button_url' => '/en/contact', 'image' => 'facade-upac',
        ]],
    ],
];
