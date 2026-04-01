<?php

namespace App\Livewire\Archives;

use App\Models\Archive;
use App\Models\Category;
use App\Services\ActivityLogService;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.app')]
class ArchiveList extends Component
{
    use WithPagination;

    public string $search = '';
    public string $categoryFilter = '';
    public string $verificationFilter = '';
    public string $sortBy = 'created_at';
    public string $sortDir = 'desc';
    public int $perPage = 10;

    protected $queryString = [
        'search' => ['except' => ''],
        'categoryFilter' => ['except' => ''],
        'verificationFilter' => ['except' => ''],
    ];

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingCategoryFilter()
    {
        $this->resetPage();
    }

    public function updatingVerificationFilter()
    {
        $this->resetPage();
    }

    public function sort(string $column)
    {
        if ($this->sortBy === $column) {
            $this->sortDir = $this->sortDir === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortBy = $column;
            $this->sortDir = 'asc';
        }
    }

    public function deleteArchive(int $id)
    {
        $archive = Archive::findOrFail($id);
        $this->authorize('delete', $archive);

        /** @var \App\Models\User $currentUser */
        $currentUser = Auth::user();
        ActivityLogService::log($currentUser, 'delete', $archive, 'Menghapus dokumen: ' . $archive->title);
        $archive->delete();

        $this->dispatch('toast', message: 'Arsip berhasil dihapus.', type: 'success');
    }

    public function render()
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        $query = Archive::with(['category', 'user'])
            ->when(!$user->isAdmin(), fn($q) => $q->where('user_id', $user->id))
            ->when($this->search, fn($q) => $q->where(function ($q) {
                $q->where('title', 'like', '%' . $this->search . '%')
                  ->orWhere('document_number', 'like', '%' . $this->search . '%');
            }))
            ->when($this->categoryFilter, fn($q) => $q->where('category_id', $this->categoryFilter))
            ->when($this->verificationFilter !== '', fn($q) => $q->where('is_verified', $this->verificationFilter === '1'))
            ->orderBy($this->sortBy, $this->sortDir);

        return view('livewire.archives.archive-list', [
            'archives' => $query->paginate($this->perPage),
            'categories' => Category::orderBy('sort_order')->get(),
        ]);
    }
}
