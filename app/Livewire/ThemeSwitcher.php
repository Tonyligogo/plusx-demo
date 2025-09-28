<?php

namespace App\Livewire;

use Livewire\Component;

class ThemeSwitcher extends Component
{
    public $theme = 'system';

    public function mount()
    {
        // Get theme from session or default to system
        $this->theme = session('theme', 'system');
    }

    public function setTheme($theme)
    {
        $this->theme = $theme;
        session(['theme' => $theme]);
        
        // Dispatch browser event to update theme
        $this->dispatch('theme-changed', theme: $theme);
    }
    public function render()
    {
        return view('livewire.theme-switcher');
    }
}
