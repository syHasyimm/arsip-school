<?php

namespace App\Livewire\Admin;

use App\Models\Archive;
use App\Models\Category;
use App\Models\User;
use App\Services\ActivityLogService;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.app')]
class AllArchives extends Component
{
    use WithPagination;

    public string $search = '';
    public string $categoryFilter = '';
    public string $verificationFilter = '';
    public int $perPage = 10;

    public function updatingSearch() { $this->resetPage(); }

    public function verifyArchive(int $id)
    {
        /** @var User $currentUser */
        $currentUser = Auth::user();
        $archive = Archive::findOrFail($id);
        $archive->update([
            'is_verified' => true,
            'verified_by' => $currentUser->id,
            'verified_at' => now(),
        ]);
        ActivityLogService::log($currentUser, 'verify', $archive, 'Memverifikasi dokumen: ' . $archive->title);
        $this->dispatch('toast', message: 'Dokumen berhasil diverifikasi!', type: 'success');
    }

    public function unverifyArchive(int $id)
    {
        $archive = Archive::findOrFail($id);
        $archive->update(['is_verified' => false, 'verified_by' => null, 'verified_at' => null]);
        $this->dispatch('toast', message: 'Verifikasi dokumen dicabut.', type: 'warning');
    }

    public function render()
    {
        $archives = Archive::with(['user', 'category'])
            ->when($this->search, fn($q) => $q->where(function ($q) {
                $q->where('title', 'like', '%'.$this->search.'%')
                  ->orWhere('document_number', 'like', '%'.$this->search.'%')
                  ->orWhereHas('user', fn($q) => $q->where('name', 'like', '%'.$this->search.'%'));
            }))
            ->when($this->categoryFilter, fn($q) => $q->where('category_id', $this->categoryFilter))
            ->when($this->verificationFilter !== '', fn($q) => $q->where('is_verified', $this->verificationFilter === '1'))
            ->latest()
            ->paginate($this->perPage);

        return view('livewire.admin.all-archives', [
            'archives' => $archives,
            'categories' => Category::orderBy('sort_order')->get(),
        ]);
    }
}
