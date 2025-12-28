<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Rule;

#[Layout('components.layouts.marketplace')]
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
        if (auth()->check()) {
            $this->name = auth()->user()->name;
            $this->email = auth()->user()->email;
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
        return view('livewire.contact');
    }
}
