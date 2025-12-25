<?php

namespace App\Livewire;

use Livewire\Component;
use Illuminate\Support\Facades\Auth;

class UserDashboard extends Component
{
    public int $listingsCount = 0;
    public int $favouritesCount = 0;

    public function mount(): void
    {
        $user = Auth::user();
        $this->listingsCount = $user->listings()->count();
        $this->favouritesCount = $user->favourites()->count();
    }

    public function render()
    {
        return view('livewire.user-dashboard')
            ->layout('components.layouts.app', ['title' => 'Dashboard']);
    }
}
