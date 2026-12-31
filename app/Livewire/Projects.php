<?php

namespace App\Livewire;

use Livewire\Component;

class Projects extends Component
{
    public function render()
    {
        return view('livewire.projects', [
            /*
             |--------------------------------------------------------------
             | One array per project. To add a project, copy one block.
             |--------------------------------------------------------------
             | type    : 'mobile' or 'web' (changes the badge icon)
             | badge   : the text inside the badge
             | images  : files inside public/images/projects/ (1 image = no slider,
             |           2 or more = they fade into each other automatically)
             | tech    : name + icon file inside public/images/tech/
             | url     : live link, or null  -> "View Project" becomes disabled
             | github  : GitHub link, or null -> "View on GitHub" becomes disabled
             | video   : file inside storage/app/public/ (for example
             |           'projects/cloudvault.mp4'), or null -> "Watch Live Video"
             |           becomes disabled
             */
            'projects' => [
                // 1. project
                [
                    'type' => 'mobile',
                    'badge' => 'Mobile App',
                    'title' => 'Cloud Vault Bank',
                    'description' => 'A modern banking mobile app for managing accounts, making transactions and accessing secure banking services.',
                    'images' => ['cloudvault-mobile.jpg'],
                    'tech' => [
                        ['name' => 'React Native', 'icon' => 'reactnative.png'],
                        ['name' => 'Expo', 'icon' => 'expo.png'],
                        ['name' => 'Laravel', 'icon' => 'laravel.png'],
                        ['name' => 'Tailwind CSS', 'icon' => 'tailwind-css.png'],
                        ['name' => 'Prisma','icon' => 'prisma.png'],
                        ['name' => 'PostgreSQL', 'icon' => 'postgre-sql.png'],
                        ['name' => 'Firebase', 'icon' => 'firebase.png'],
                    ],
                    'url' => null,
                    'github' => null,
                    'video' => null,
                ],
                // 2. project
                [
                    'type' => 'web',
                    'badge' => 'Web Project',
                    'title' => 'Sky Travel',
                    'description' => 'A complete travel and mobility platform for flights, cars, hotels and more.',
                    'images' => ['sky (1).png', 'sky (2).png', 'sky (3).png', 'sky (4).png', 'sky (5).png'],
                    'tech' => [
                        ['name' => 'Tailwind CSS', 'icon' => 'tailwind-css.png'],
                        ['name' => 'Laravel',  'icon' => 'laravel.png'],
                        ['name' => 'MySQL',   'icon' => 'my-sql.png'],
                        ['name' => 'Alpine.js',  'icon' => 'alpines.png'],
                        ['name' => 'Livewire',  'icon' => 'livewire.png'],
                    ],
                    'url' => 'https://skytravle.devcloud.top',
                    'github' => null,
                    'video' => null,
                ],
                // 3. project
                [
                    'type' => 'web',
                    'badge' => 'Web Project',
                    'title' => 'Fu Nexus Portal',
                    'description' => 'A comprehensive university portal for student registration, academic records, results and campus services.',
                    'images' => ['nexus-dashboard.png',"nexus-registration.png", "nexus-login.png", "nexus-result.png"],
                    'tech' => [
                        ['name' => 'Next.js', 'icon' => 'nextjs.png'],
                        ['name' => 'Prisma','icon' => 'prisma.png'],
                        ['name' => 'PostgreSQL', 'icon' => 'postgre-sql.png'],
                        ['name' => 'Tailwind CSS', 'icon' => 'tailwind-css.png'],
                        ['name' => 'TypeScript', 'icon' => 'typescript.png'],
                        ['name' => 'Firebase',  'icon' => 'firebase.png'],
                    ],
                    'url' => "https://nexus.devcloud.top",
                    'github' => null,
                    'video' => "nexus.mp4",
                ],
                // 4. project
                [
                    'type' => 'web',
                    'badge' => 'Web Project',
                    'title' => 'CoreX-Business',
                    'description' => 'A business management platform designed to streamline operations and improve business productivity.',
                    'images' => ['coreX-banner.png','coreX-form.png', 'coreX-news.png', 'coreX-services.png'],
                    'tech' => [
                        ['name' => 'HTML5',  'icon' => 'html.png'],
                        ['name' => 'MySQL',   'icon' => 'my-sql.png'],
                        ['name' => 'JavaScript', 'icon' => 'javascript.png'],
                        ['name' => 'PHP',  'icon' => 'php.png'],
                        ['name' => 'Tailwind CSS', 'icon' => 'tailwind-css.png'],
                    ],
                    'url' => "https://corex.devcloud.top",
                    'github' => "https://github.com/Adams899591/CoreX.Business",
                    'video' => "coreX.mp4",
                ],
                // 5. project
                [
                    'type' => 'web',
                    'badge' => 'Web Project',
                    'title' => 'Dine With Esty',
                    'description' => 'A modern restaurant platform for exploring meals, viewing menus and managing food orders.',
                    'images' => ['esty-dashboard.png', 'esty-shop.png', 'esty-single1.png', 'esty-single.png', 'esty-admin.png', 'esty-admin2.png'],
                    'tech' => [
                        ['name' => 'HTML5',  'icon' => 'html.png'],
                        ['name' => 'MySQL',   'icon' => 'my-sql.png'],
                        ['name' => 'JavaScript', 'icon' => 'javascript.png'],
                        ['name' => 'PHP',  'icon' => 'php.png'],
                        ['name' => 'Tailwind CSS', 'icon' => 'tailwind-css.png'],
                    ],
                    'url' => "https://esty.devcloud.top",
                    'github' => null,
                    'video' => "esty.mp4",
                ],
                // 6. project
                [
                    'type' => 'web',
                    'badge' => 'Web Project',
                    'title' => 'DevLux Estate',
                    'description' => 'A real estate platform for exploring properties and connecting buyers with property opportunities.',
                    'images' => ['luxEstate-home.png', 'luxEstate-property.png', 'luxEstate-property2.png', 'luxEstate-shop.png'],
                    'tech' => [
                        ['name' => 'Tailwind CSS', 'icon' => 'tailwind-css.png'],
                        ['name' => 'Laravel',  'icon' => 'laravel.png'],
                        ['name' => 'MySQL',   'icon' => 'my-sql.png'],
                        ['name' => 'Alpine.js',  'icon' => 'alpines.png'],
                    ],
                    'url' => "https://estate-website-rosy.vercel.app/DevLux/home",
                    'github' => "https://github.com/Adams899591/Estate.website",
                    'video' => "luxEstate.mp4",
                ],
                // 7. project
                [
                    'type' => 'web',
                    'badge' => 'Web Project',
                    'title' => 'Cartevo',
                    'description' => 'A modern e-commerce platform for browsing products, shopping online and managing orders.',
                    'images' => ['cartevo1.png', 'cartevo2.png', 'cartevo3.png', 'cartevo4.png', 'cartevo5.png'],
                    'tech' => [
                        ['name' => 'HTML5',  'icon' => 'html.png'],
                        ['name' => 'MySQL',   'icon' => 'my-sql.png'],
                        ['name' => 'JavaScript', 'icon' => 'javascript.png'],
                        ['name' => 'PHP',  'icon' => 'php.png'],
                        ['name' => 'CSS3', 'icon' => 'css.png'],
                    ],
                    'url' => "https://cartevo.devcloud.top",
                    'github' => "https://github.com/Adams899591/E-Commerce.Cartevo",
                    'video' => "cartevo.mp4",
                ],
                // 8. project
                [
                    'type' => 'web',
                    'badge' => 'Web Project',
                    'title' => 'CoreStack Stu Portal',
                    'description' => 'A student management portal for accessing academic information and managing school activities.',
                    'images' => ['corstack-profile.png', 'corstack-payment.png', 'corstack-dashboard.png', 'corstack-result.png'],
                    'tech' => [
                        ['name' => 'Tailwind CSS', 'icon' => 'tailwind-css.png'],
                        ['name' => 'Laravel',  'icon' => 'laravel.png'],
                        ['name' => 'MySQL',   'icon' => 'my-sql.png'],
                        ['name' => 'Alpine.js',  'icon' => 'alpines.png'],
                        ['name' => 'Livewire',  'icon' => 'livewire.png'],
                    ],
                    'url' => null,
                    'github' => null,
                    'video' => null,
                ],
                // 9. project
                [
                    'type' => 'web',
                    'badge' => 'Web Project',
                    'title' => 'Portfolio 1 (One)',
                    'description' => 'A personal developer portfolio showcasing projects, technical skills and professional experience.',
                    'images' => ['portfolio1-skills.png', 'portfolio1-about.png', 'portfolio1-home.png', 'portfolio1-contact.png'],
                    'tech' => [
                        ['name' => 'Tailwind CSS', 'icon' => 'tailwind-css.png'],
                        ['name' => 'Laravel',  'icon' => 'laravel.png'],
                        ['name' => 'Alpine.js',  'icon' => 'alpines.png'],
                        ['name' => 'Livewire',  'icon' => 'livewire.png'],
                    ],
                    'url' => "https://dev-adams-portfolio.vercel.app/portfolio/home",
                    'github' => "https://github.com/Adams899591/Dev.adams.portfolio",
                    'video' => "portfolio1.mp4",
                ],
                // 10. project
                [
                    'type' => 'web',
                    'badge' => 'Web Project',
                    'title' => 'Analyze Admission Trends',
                    'description' => 'A data visualisation dashboard for analysing university admission trends through interactive charts.',
                    'images' => ['trends-5.png', 'trends-4.png', 'trends-3.png', 'trends-2.png', 'trends-1.png'],
                    'tech' => [
                        ['name' => 'Tailwind CSS', 'icon' => 'tailwind-css.png'],
                        ['name' => 'Laravel',  'icon' => 'laravel.png'],
                        ['name' => 'MySQL',   'icon' => 'my-sql.png'],
                        ['name' => 'Alpine.js',  'icon' => 'alpines.png'],
                        ['name' => 'Livewire',  'icon' => 'livewire.png'],
                    ],
                    'url' => null,
                    'github' => null,
                    'video' => "trends.mp4",
                ],
                // 11. project
                [
                    'type' => 'mobile',
                    'badge' => 'Mobile App',
                    'title' => 'Learn Laravel Offline Desktop',
                    'description' => 'An offline desktop learning application for studying Laravel concepts and practising with quizzes.',
                    'images' => ['laravel-desktop2.png', 'laravel-desktop3.png', 'laravel-desktop4.png', 'laravel-desktop5.png'],
                    'tech' => [
                        ['name' => 'React',  'icon' => 'react.png'],
                        ['name' => 'Tailwind CSS',  'icon' => 'tailwind-css.png'],
                        ['name' => 'Electron',   'icon' => 'electron.png'],
                    ],
                    'url' => null,
                    'github' => null,
                    'video' => "laravel-desktop.mp4",
                ],
                // 12. project
                [
                    'type' => 'mobile',
                    'badge' => 'Mobile App',
                    'title' => 'TechQuiz',
                    'description' => 'An interactive quiz app featuring past questions and answers across different technology fields.',
                    'images' => ['tech-mobile.jpg'],
                    'tech' => [
                        ['name' => 'React Native', 'icon' => 'reactnative.png'],
                        ['name' => 'Expo', 'icon' => 'expo.png'],
                        ['name' => 'TypeScript', 'icon' => 'typescript.png'],
                        ['name' => 'Tailwind CSS', 'icon' => 'tailwind-css.png'],
                    ],
                    'url' => null,
                    'github' => null,
                    'video' => null,
                ],
                // 13. project
                [
                    'type' => 'mobile',
                    'badge' => 'Mobile App',
                    'title' => 'Learn Laravel Offline Mobile',
                    'description' => 'An offline mobile learning application for studying Laravel concepts and practising with quizzes.',
                    'images' => ['laravel-mobile.jpg'],
                    'tech' => [
                        ['name' => 'React Native', 'icon' => 'reactnative.png'],
                        ['name' => 'Expo', 'icon' => 'expo.png'],
                        ['name' => 'TypeScript', 'icon' => 'typescript.png'],
                        ['name' => 'Tailwind CSS', 'icon' => 'tailwind-css.png'],
                    ],
                    'url' => null,
                    'github' => null,
                    'video' => null,
                ],
                // 14. project
                [
                    'type' => 'mobile',
                    'badge' => 'Mobile App',
                    'title' => 'SQL Learning',
                    'description' => 'An interactive SQL learning app for writing queries, practising database operations and improving SQL skills.',
                    'images' => ['sql-mobile.jpg'],
                    'tech' => [
                        ['name' => 'React Native', 'icon' => 'reactnative.png'],
                        ['name' => 'Expo', 'icon' => 'expo.png'],
                        ['name' => 'TypeScript', 'icon' => 'typescript.png'],
                        ['name' => 'Tailwind CSS', 'icon' => 'tailwind-css.png'],  
                    ],
                    'url' => null,
                    'github' => null,
                    'video' => null,
                ],
                // 15. project
                [
                    'type' => 'mobile',
                    'badge' => 'Mobile App',
                    'title' => 'UTME Mobile',
                    'description' => 'A UTME preparation app for practising examination questions, taking mock tests and tracking performance.',
                    'images' => ['utme-mobile.jpg'],
                    'tech' => [
                        ['name' => 'React Native', 'icon' => 'reactnative.png'],
                        ['name' => 'Expo', 'icon' => 'expo.png'],
                        ['name' => 'TypeScript', 'icon' => 'typescript.png'],
                        ['name' => 'Tailwind CSS', 'icon' => 'tailwind-css.png'],
                        ['name' => 'Laravel',  'icon' => 'laravel.png'],
                        ['name' => 'MySQL',  'icon' => 'my-sql.png'],
                    ],
                    'url' => null,
                    'github' => null,
                    'video' => null,
                ],
                // 16. project
                [
                    'type' => 'web',
                    'badge' => 'Web Project',
                    'title' => 'Portfolio 2027',
                    'description' => 'A personal developer portfolio showcasing projects, technical skills and professional experience.',
                    'images' => ['portfolio (1).png', 'portfolio (2).png', 'portfolio (3).png', 'portfolio (4).png', 'portfolio (5).png', 'portfolio (6).png', 'portfolio (7).png'],
                    'tech' => [
                        ['name' => 'Tailwind CSS', 'icon' => 'tailwind-css.png'],
                        ['name' => 'Laravel',  'icon' => 'laravel.png'],
                        ['name' => 'Alpine.js',  'icon' => 'alpines.png'],
                        ['name' => 'Livewire',  'icon' => 'livewire.png'],
                    ],
                    'url' => "https://devcloud.top",
                    'github' => null,
                    'video' => "portfolio 2027.mp4",
                ],
            ],
        ]);
    }
}
