<?php

namespace App\Http\Controllers;

use App\Models\Archive;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;

class ArchivePreviewController extends Controller
{
    /**
     * Stream the archive file for inline preview (PDF viewer, image tag).
     */
    public function preview(Archive $archive)
    {
        Gate::authorize('view', $archive);

        if (!Storage::disk('local')->exists($archive->file_path)) {
            abort(404, 'File tidak ditemukan.');
        }

        $filePath = Storage::disk('local')->path($archive->file_path);
        // Use native mime_content_type to avoid Intelephense contract lint error
        $mimeType = mime_content_type($filePath);

        return response()->file($filePath, [
            'Content-Type' => $mimeType,
            'Content-Disposition' => 'inline; filename="' . $archive->file_name . '"',
        ]);
    }
}
