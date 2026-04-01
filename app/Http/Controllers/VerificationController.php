<?php

namespace App\Http\Controllers;

use App\Models\Archive;
use Illuminate\Http\Request;

class VerificationController extends Controller
{
    /**
     * Display the public verification page for a document.
     */
    public function verify(string $hash)
    {
        $archive = Archive::withTrashed()
            ->with(['user', 'category', 'verifier'])
            ->where('validation_hash', $hash)
            ->first();

        if (!$archive || $archive->trashed()) {
            return view('verify', [
                'found' => false,
                'message' => 'Dokumen tidak ditemukan atau telah dihapus.',
            ]);
        }

        return view('verify', [
            'found' => true,
            'archive' => $archive,
        ]);
    }
}
