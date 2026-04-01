<?php

namespace App\Livewire\Admin;

use App\Models\ActivityLog;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.app')]
class ActivityLogs extends Component
{
    use WithPagination;

    public string $search = '';
    public string $actionFilter = '';

    public function updatingSearch() { $this->resetPage(); }
    public function updatingActionFilter() { $this->resetPage(); }

    public function render()
    {
        $logs = ActivityLog::with(['user', 'archive'])
            ->when($this->search, fn($q) => $q->where(function ($q) {
                $q->where('description', 'like', '%'.$this->search.'%')
                  ->orWhereHas('user', fn($q) => $q->where('name', 'like', '%'.$this->search.'%'));
            }))
            ->when($this->actionFilter, fn($q) => $q->where('action', $this->actionFilter))
            ->latest('created_at')
            ->paginate(20);

        $actions = ActivityLog::select('action')->distinct()->pluck('action');

        return view('livewire.admin.activity-logs', compact('logs', 'actions'));
    }
}
