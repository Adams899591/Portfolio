<?php

namespace App\Livewire;

use Livewire\Component;

class Skills extends Component
{
    public function render()
    {
        return view('livewire.skills', [
            // To add a card, copy one line and change it. The icon is a file in public/images/tech/
            'skills' => [
                ['name' => 'Laravel',      'desc' => 'PHP Framework',     'icon' => 'laravel.png'],
                ['name' => 'React',        'desc' => 'Modern UI Library', 'icon' => 'react.png'],
                ['name' => 'Next.js',      'desc' => 'React Framework',   'icon' => 'nextjs.png'],
                ['name' => 'Tailwind CSS', 'desc' => 'Utility-First CSS', 'icon' => 'tailwind-css.png'],
                ['name' => 'Electron',     'desc' => 'Desktop Apps',          'icon' => 'electron.png'],
                ['name' => 'React Native', 'desc' => 'Mobile App Development', 'icon' => 'reactnative.png'],
                ['name' => 'JavaScript',   'desc' => 'Interactivity & Logic', 'icon' => 'javascript.png'],
                ['name' => 'HTML5',        'desc' => 'Structure & Markup',     'icon' => 'html.png'],
                ['name' => 'CSS3',         'desc' => 'Styling & Design',       'icon' => 'css.png'],
                ['name' => 'Prisma',       'desc' => 'Modern Database ORM',    'icon' => 'prisma.png'],
                ['name' => 'MySQL',        'desc' => 'Relational Database',    'icon' => 'my-sql.png'],
                ['name' => 'Expo',         'desc' => 'React Native Platform',  'icon' => 'expo.png'],
                ['name' => 'Alpine.js',    'desc' => 'Lightweight JavaScript', 'icon' => 'alpines.png'],
                ['name' => 'PostgreSQL', 'desc' => 'Advanced Database', 'icon' => 'postgre-sql.png'],
                ['name' => 'TypeScript', 'desc' => 'Typed JavaScript', 'icon' => 'typescript.png'],
                ['name' => 'PHP', 'desc' => 'Server-Side Scripting', 'icon' => 'php.png'],
                ['name' => 'Express.js', 'desc' => 'Backend Web Framework', 'icon' => 'express.png'],
                ['name' => 'Firebase', 'desc' => 'Backend & Auth Platform', 'icon' => 'firebase.png'],
                ['name' => 'GitHub', 'desc' => 'Version Control & Hosting', 'icon' => 'github.png'],
                ['name' => 'Livewire', 'desc' => 'Full-Stack Laravel UI', 'icon' => 'livewire.png'],

            ]
        ]);
    }
}
