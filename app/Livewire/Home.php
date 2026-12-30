<?php

namespace App\Livewire;

use Livewire\Component;

class Home extends Component
{
    public function render()
    {
        return view('livewire.home', [
            'socials' => config('portfolio.socials'),
            'stack' => [
                ['name' => 'Laravel',      'icon' => 'laravel.png',      'glow' => 'rgba(255,45,32,.28)'],
                ['name' => 'React',        'icon' => 'react.png',        'glow' => null],
                ['name' => 'React Native', 'icon' => 'react.png', 'glow' => null],
                ['name' => 'Next.js',      'icon' => 'nextjs.png',       'glow' => null],
                ['name' => 'Tailwind CSS', 'icon' => 'tailwind-css.png',  'glow' => null],
                ['name' => 'PostgreSQL',   'icon' => 'postgre-sql.png',   'glow' => null],
                ['name' => 'MySQL',        'icon' => 'my-sql.png',        'glow' => 'rgba(0,200,180,.22)'],
                ['name' => 'Prisma',       'icon' => 'prisma.png',       'glow' => null],
            ],
        ]);
    }
}