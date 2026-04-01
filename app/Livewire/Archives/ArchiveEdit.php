<?php

namespace App\Livewire\Archives;

use App\Models\Archive;
use App\Models\Category;
use App\Services\ActivityLogService;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class ArchiveEdit extends Component
{
    public Archive $archive;
    public string $title = '';
    public string $document_number = '';
    public string $description = '';
    public string $category_id = '';
    public ?string $issue_date = null;
    public ?string $expiry_date = null;

    public function mount(Archive $archive)
    {
        $this->authorize('update', $archive);
        $this->archive = $archive;
        $this->title = $archive->title;
        $this->document_number = $archive->document_number ?? '';
        $this->description = $archive->description ?? '';
        $this->category_id = (string) $archive->category_id;
        $this->issue_date = $archive->issue_date?->format('Y-m-d');
        $this->expiry_date = $archive->expiry_date?->format('Y-m-d');
    }

    protected function rules(): array
    {
        return [
            'title' => 'required|string|max:255',
            'document_number' => 'nullable|string|max:100',
            'description' => 'nullable|string|max:1000',
            'category_id' => 'required|exists:categories,id',
            'issue_date' => 'nullable|date',
            'expiry_date' => 'nullable|date|after_or_equal:issue_date',
        ];
    }

    public function save()
    {
        $this->validate();

        $this->archive->update([
            'title' => $this->title,
            'document_number' => $this->document_number ?: null,
            'description' => $this->description ?: null,
            'category_id' => $this->category_id,
            'issue_date' => $this->issue_date ?: null,
            'expiry_date' => $this->expiry_date ?: null,
        ]);

        /** @var \App\Models\User $user */
        $user = Auth::user();
        ActivityLogService::log($user, 'edit', $this->archive, 'Mengedit dokumen: ' . $this->archive->title);

        $this->dispatch('toast', message: 'Arsip berhasil diperbarui!', type: 'success');

        return $this->redirect(route('archives.show', $this->archive), navigate: true);
    }

    public function render()
    {
        return view('livewire.archives.archive-edit', [
            'categories' => Category::orderBy('sort_order')->get(),
        ]);
    }
}
