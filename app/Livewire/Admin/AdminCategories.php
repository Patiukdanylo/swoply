<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use App\Models\Category;
use Illuminate\Support\Str;

class AdminCategories extends Component
{
    public bool $showModal = false;
    public ?int $editingId = null;
    public string $name = '';
    public string $slug = '';

    protected function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:categories,slug,' . $this->editingId,
        ];
    }

    public function updatedName(): void
    {
        if (!$this->editingId) {
            $this->slug = Str::slug($this->name);
        }
    }

    public function create(): void
    {
        $this->reset(['editingId', 'name', 'slug']);
        $this->showModal = true;
    }

    public function edit(int $id): void
    {
        $category = Category::findOrFail($id);
        $this->editingId = $category->id;
        $this->name = $category->name;
        $this->slug = $category->slug;
        $this->showModal = true;
    }

    public function save(): void
    {
        $this->validate();

        if ($this->editingId) {
            $category = Category::findOrFail($this->editingId);
            $category->update([
                'name' => $this->name,
                'slug' => $this->slug,
            ]);
            session()->flash('success', 'Category updated successfully.');
        } else {
            Category::create([
                'name' => $this->name,
                'slug' => $this->slug,
            ]);
            session()->flash('success', 'Category created successfully.');
        }

        $this->closeModal();
    }

    public function delete(int $id): void
    {
        $category = Category::findOrFail($id);
        
        if ($category->products()->count() > 0) {
            session()->flash('error', 'Cannot delete category with existing listings.');
            return;
        }
        
        $category->delete();
        session()->flash('success', 'Category deleted successfully.');
    }

    public function closeModal(): void
    {
        $this->showModal = false;
        $this->reset(['editingId', 'name', 'slug']);
        $this->resetValidation();
    }

    public function render()
    {
        $categories = Category::withCount('products')->orderBy('name')->get();

        return view('livewire.admin.admin-categories', [
            'categories' => $categories,
        ])->layout('components.layouts.app', ['title' => 'Manage Categories']);
    }
}
