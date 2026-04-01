<?php

namespace App\Livewire\Archives;

use App\Models\Archive;
use App\Services\QrCodeService;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class ArchiveShow extends Component
{
    public Archive $archive;

    public function mount(Archive $archive)
    {
        $this->authorize('view', $archive);
        $this->archive = $archive->load(['user', 'category', 'verifier']);
    }

    public function render()
    {
        // Generate inline SVG QR code for display
        $qrCodeSvg = null;
        if ($this->archive->validation_hash) {
            try {
                $verifyUrl = route('verify', $this->archive->validation_hash);
                $qrCodeSvg = QrCodeService::generateInlineSvg($verifyUrl, 180);
            } catch (\Exception $e) {
                // Fallback: use stored QR image
            }
        }

        return view('livewire.archives.archive-show', compact('qrCodeSvg'));
    }
}
