<?php

namespace App\Livewire;

use Livewire\Component;

class About extends Component
{
    public function render()
    {
        return view('livewire.about', [
            'about' => "I'm Usman Adams, a final-year Computer Science student and full-stack developer. "
                . "I design and build fast, reliable web and mobile applications with Laravel, React, React Native and Next.js, "
                . "turning ideas into polished products that solve real problems.",
        ]);
    }
}