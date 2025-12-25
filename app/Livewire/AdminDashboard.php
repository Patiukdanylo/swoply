<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\User;
use App\Models\Product;

class AdminDashboard extends Component
{
    public int $totalUsers = 0;
    public int $totalListings = 0;

    public function mount(): void
    {
        $this->totalUsers = User::count();
        $this->totalListings = Product::count();
    }

    public function render()
    {
        return view('livewire.admin-dashboard')
            ->layout('components.layouts.app', ['title' => 'Admin Dashboard']);
    }
}
