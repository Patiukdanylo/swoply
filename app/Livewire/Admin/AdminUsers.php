<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class AdminUsers extends Component
{
    use WithPagination;

    public string $search = '';
    public string $roleFilter = '';
    public string $sortField = 'created_at';
    public string $sortDirection = 'desc';

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingRoleFilter(): void
    {
        $this->resetPage();
    }

    public function sortBy(string $field): void
    {
        if ($this->sortField === $field) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortField = $field;
            $this->sortDirection = 'asc';
        }
    }

    public function changeRole(int $userId, string $role): void
    {
        if ($userId === Auth::id()) {
            session()->flash('error', 'You cannot change your own role.');
            return;
        }

        $user = User::findOrFail($userId);
        $user->role = $role;
        $user->save();
        
        session()->flash('success', "User role changed to {$role}.");
    }

    public function toggleBan(int $userId): void
    {
        if ($userId === Auth::id()) {
            session()->flash('error', 'You cannot ban yourself.');
            return;
        }

        $user = User::findOrFail($userId);
        $user->banned_at = $user->banned_at ? null : now();
        $user->save();
        
        $status = $user->banned_at ? 'banned' : 'unbanned';
        session()->flash('success', "User has been {$status}.");
    }

    public function deleteUser(int $userId): void
    {
        if ($userId === Auth::id()) {
            session()->flash('error', 'You cannot delete yourself.');
            return;
        }

        $user = User::findOrFail($userId);
        $user->delete();
        
        session()->flash('success', 'User deleted successfully.');
    }

    public function render()
    {
        $users = User::query()
            ->withCount(['listings', 'favourites'])
            ->when($this->search !== '', function ($query) {
                $query->where(function ($q) {
                    $q->where('name', 'like', "%{$this->search}%")
                        ->orWhere('email', 'like', "%{$this->search}%");
                });
            })
            ->when($this->roleFilter !== '', function ($query) {
                $query->where('role', $this->roleFilter);
            })
            ->orderBy($this->sortField, $this->sortDirection)
            ->paginate(15);

        return view('livewire.admin.admin-users', [
            'users' => $users,
        ])->layout('components.layouts.app', ['title' => 'Manage Users']);
    }
}
