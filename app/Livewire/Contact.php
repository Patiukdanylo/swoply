<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\Attributes\Rule;
use Illuminate\Support\Facades\Auth;

class Contact extends Component
{
    #[Rule('required|string|max:255')]
    public string $name = '';

    #[Rule('required|email|max:255')]
    public string $email = '';

    #[Rule('required|string|max:255')]
    public string $subject = '';

    #[Rule('required|string|min:10|max:2000')]
    public string $message = '';

    public bool $submitted = false;

    public function mount()
    {
        if (Auth::check()) {
            $this->name = Auth::user()->name;
            $this->email = Auth::user()->email;
        }
    }

    public function submit()
    {
        $this->validate();

        // Here you could send an email, save to database, etc.
        // For now, we'll just show a success message
        
        $this->submitted = true;
        $this->reset(['subject', 'message']);
    }

    public function render()
    {
        $layout = Auth::check() ? 'components.layouts.app' : 'components.layouts.marketplace';
        
        return view('livewire.contact')
            ->layout($layout, ['title' => 'Contact Us']);
    }
}
