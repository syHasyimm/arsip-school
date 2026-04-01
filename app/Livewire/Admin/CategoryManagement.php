<?php

namespace App\Livewire\Admin;

use App\Models\Category;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class CategoryManagement extends Component
{
    public string $name = '';
    public string $description = '';
    public ?int $editingId = null;

    public function save()
    {
        $this->validate(['name' => 'required|string|max:100']);

        if ($this->editingId) {
            $category = Category::findOrFail($this->editingId);
            $category->update(['name' => $this->name, 'description' => $this->description ?: null]);
            $this->dispatch('toast', message: 'Kategori berhasil diperbarui!', type: 'success');
        } else {
            Category::create(['name' => $this->name, 'description' => $this->description ?: null]);
            $this->dispatch('toast', message: 'Kategori berhasil ditambahkan!', type: 'success');
        }

        $this->reset(['name', 'description', 'editingId']);
    }

    public function edit(int $id)
    {
        $category = Category::findOrFail($id);
        $this->editingId = $category->id;
        $this->name = $category->name;
        $this->description = $category->description ?? '';
    }

    public function cancelEdit()
    {
        $this->reset(['name', 'description', 'editingId']);
    }

    public function deleteCategory(int $id)
    {
        $category = Category::findOrFail($id);
        if ($category->archives()->count() > 0) {
            $this->dispatch('toast', message: 'Kategori tidak bisa dihapus karena masih memiliki arsip.', type: 'error');
            return;
        }
        $category->delete();
        $this->dispatch('toast', message: 'Kategori berhasil dihapus!', type: 'success');
    }

    public function render()
    {
        return view('livewire.admin.category-management', [
            'categories' => Category::withCount('archives')->orderBy('sort_order')->get(),
        ]);
    }
}
