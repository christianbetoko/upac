<?php
return [
    'title' => 'Academic calendar',
    'eyebrow' => '2026-2027',
    'subtitle' => 'The key stages of the academic year, from registration to the final board decisions.',
    'meta_description' => 'UPAC academic calendar 2026-2027: registration, start of the year on 19 October 2026, semesters, exam sessions and board decisions.',
    'sections' => [
        ['type' => 'timeline', 'data' => [
            'eyebrow' => '2026-2027', 'title' => 'Key stages of the year', 'background' => 'white',
            'items' => [
                ['date' => '12 July 2026', 'title' => 'Applications open', 'text' => 'Rector\'s announcement: applications open from Bachelor\'s to Master\'s level, for day and evening classes.'],
                ['date' => '19 October 2026', 'title' => 'Start of the academic year', 'text' => 'Official resumption of academic, scientific and administrative activities (announcement No. 034/RECT/2026).'],
                ['date' => 'First semester', 'title' => 'Classes and continuous assessment', 'text' => '14 to 16 weeks of classes, 20 to 25 hours a week, with tests, practical work and presentations.'],
                ['date' => 'End of semester 1', 'title' => 'First exam session', 'text' => 'Assessment of every course unit of the semester.'],
                ['date' => 'Second semester', 'title' => 'Classes, internships and projects', 'text' => 'Same organisation as the first semester, with internships and dissertations depending on the program.'],
                ['date' => 'End of the year', 'title' => 'Resits and board decisions', 'text' => 'Resits for units not passed, then board decisions: passed, passed with credits carried over, deferred or repeat year.'],
            ],
        ]],
        ['type' => 'text', 'data' => [
            'eyebrow' => 'Exact dates', 'title' => 'Where can I find the dates of each session?',
            'content' => '<p>The exact dates of exam sessions, board meetings and holidays are set by the academic services and published in the <a href="/en/communiques">official announcements</a>. Subscribe to the newsletter to receive them by email.</p>',
            'background' => 'light',
        ]],
    ],
];
