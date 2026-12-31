<?php

return [
    'socials' => [
        ['name' => 'GitHub',   'icon' => 'github',   'url' => 'https://github.com/Adams899591'],
        ['name' => 'LinkedIn', 'icon' => 'linkedin', 'url' => 'https://www.linkedin.com/in/usman-adams-🇳🇬-7a5900352'],
        ['name' => 'X',        'icon' => 'x',        'url' => null],
        ['name' => 'YouTube',  'icon' => 'youtube',  'url' => null],
    ],

        // Path inside public/ (same file the header's "Download CV" uses)
    'cv' => 'cv/Usman-Adams-CV.pdf',

    'contact' => [
        // The address that receives the "someone used your portfolio" email
        'email' => env('PORTFOLIO_CONTACT_EMAIL', 'usmanadams551@gmail.com'),
        'phone' => '+234 9138011971',
        'phone_link' => '+2349018827571',      // no spaces, with country code
        'whatsapp' => '2349018827571',         // digits only, with country code, no +
        'location' => 'Abuja, Nigeria',
        'github' => 'https://github.com/Adams899591',
        'github_label' => 'github.com/Adams899591',
    ],
];


