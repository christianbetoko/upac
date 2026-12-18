<?php
return [
    'title' => 'Fees & scholarships',
    'eyebrow' => 'Funding your studies',
    'subtitle' => 'Registration fee, payment methods, tuition fees and scholarships: what you need to know.',
    'meta_description' => '50 USD registration fee, payment by Mobile Money or card, tuition fees and the Kwame Nkrumah scholarship competition at the Pan-African University of Congo.',
    'sections' => [
        ['type' => 'stats', 'data' => ['background' => 'white', 'items' => [
            ['value' => '50', 'suffix' => ' USD', 'label' => 'Registration fee'],
            ['value' => '4', 'suffix' => '', 'label' => 'Mobile Money operators accepted'],
            ['value' => '24', 'suffix' => '/7', 'label' => 'Secure online payment'],
        ]]],
        ['type' => 'cards', 'data' => [
            'eyebrow' => 'Registration fee', 'title' => 'Pay online or at the cash desk', 'style' => 'icon', 'columns' => 3, 'background' => 'light',
            'items' => [
                ['icon' => 'ri-smartphone-line', 'title' => 'Mobile Money', 'text' => 'M-Pesa, Orange Money, Airtel Money or Afrimoney: simply approve the request on your phone.'],
                ['icon' => 'ri-bank-card-line', 'title' => 'Bank card', 'text' => 'Visa or Mastercard, on the secure FlexPay payment page.'],
                ['icon' => 'ri-store-2-line', 'title' => 'At the cash desk', 'text' => 'Send your application now and pay later, at the university\'s cash desk or with the link you receive by email.'],
            ],
        ]],
        ['type' => 'text', 'data' => [
            'eyebrow' => 'Good to know', 'title' => 'Receipt, security and tuition fees',
            'content' => '<ul><li><strong>A PDF receipt</strong> is emailed to you as soon as the payment is confirmed.</li><li><strong>Your bank details are never stored</strong> by UPAC: payments are processed by FlexPay.</li><li><strong>Tuition fees</strong> depend on the program and the level of study. For the exact amount and payment terms, contact the admissions office.</li></ul>',
            'background' => 'white',
        ]],
        ['type' => 'text', 'data' => [
            'eyebrow' => 'Scholarships', 'title' => 'The Kwame Nkrumah Scholarship Competition',
            'content' => '<p>Dedicated to the memory and pan-African vision of excellence of President Kwame Nkrumah, this scholarship supports deserving, high-potential students who wish to pursue top-level studies at UPAC.</p><p>The procedure is <strong>entirely online</strong>. Calls for applications and the competition registration form are published in the <a href="/en/blog">news</a> section of the website.</p>',
            'image' => '15ans-collation-2024-2025', 'image_position' => 'right', 'background' => 'light',
        ]],
        ['type' => 'cta', 'data' => [
            'title' => 'A question about fees?', 'text' => 'The admissions office is available Monday to Saturday, at +243 897 014 134 or via the Contact page.',
            'button_label' => 'Contact us', 'button_url' => '/en/contact', 'image' => 'facade-upac',
        ]],
    ],
];
