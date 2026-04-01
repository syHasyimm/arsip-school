<?php

namespace App\Livewire\Archives;

use App\Models\Archive;
use App\Models\Category;
use App\Services\ActivityLogService;
use App\Services\QrCodeService;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Storage;

#[Layout('layouts.app')]
class ArchiveCreate extends Component
{
    use WithFileUploads;

    public string $title = '';
    public string $document_number = '';
    public string $description = '';
    public string $category_id = '';
    public ?string $issue_date = null;
    public ?string $expiry_date = null;
    public $file;

    protected function rules(): array
    {
        return [
            'title' => 'required|string|max:255',
            'document_number' => 'nullable|string|max:100',
            'description' => 'nullable|string|max:1000',
            'category_id' => 'required|exists:categories,id',
            'issue_date' => 'nullable|date',
            'expiry_date' => 'nullable|date|after_or_equal:issue_date',
            'file' => 'required|file|mimes:pdf,jpg,jpeg,png|max:10240',
        ];
    }

    protected function messages(): array
    {
        return [
            'title.required' => 'Judul dokumen wajib diisi.',
            'category_id.required' => 'Kategori wajib dipilih.',
            'file.required' => 'File dokumen wajib diunggah.',
            'file.mimes' => 'File harus berformat PDF, JPG, JPEG, atau PNG.',
            'file.max' => 'Ukuran file maksimal 10 MB.',
        ];
    }

    public function save()
    {
        $this->validate();

        /** @var \App\Models\User $user */
        $user = Auth::user();

        // Store file
        $filePath = $this->file->store('archives/' . $user->id, 'local');
        $fileName = $this->file->getClientOriginalName();
        $fileSize = $this->file->getSize();
        $fileType = strtolower($this->file->getClientOriginalExtension());

        // Create archive
        $archive = Archive::create([
            'user_id' => $user->id,
            'category_id' => $this->category_id,
            'title' => $this->title,
            'document_number' => $this->document_number ?: null,
            'description' => $this->description ?: null,
            'file_path' => $filePath,
            'file_name' => $fileName,
            'file_size' => $fileSize,
            'file_type' => $fileType,
            'issue_date' => $this->issue_date ?: null,
            'expiry_date' => $this->expiry_date ?: null,
            'validation_hash' => 'temp', // will be updated
            'status' => 'active',
        ]);

        // Generate hash & QR
        $hash = QrCodeService::generateHash($archive);
        $archive->update(['validation_hash' => $hash]);

        try {
            $qrPath = QrCodeService::generateQrCode($archive);
            $archive->update(['qr_code_path' => $qrPath]);
        } catch (\Exception $e) {
            // QR generation failed, continue without it
        }

        // Log activity
        ActivityLogService::log($user, 'upload', $archive, 'Mengupload dokumen: ' . $archive->title);

        $this->dispatch('toast', message: 'Arsip berhasil diupload!', type: 'success');

        return $this->redirect(route('archives.show', $archive), navigate: true);
    }

    public function render()
    {
        return view('livewire.archives.archive-create', [
            'categories' => Category::orderBy('sort_order')->get(),
        ]);
    }
}
