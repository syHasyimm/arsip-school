<?php

namespace App\Http\Controllers;

use App\Models\Archive;
use App\Services\QrCodeService;
use Illuminate\Support\Facades\Gate;

class ArchiveCertificateController extends Controller
{
    public function show(Archive $archive)
    {
        Gate::authorize('view', $archive);

        $archive->load(['user', 'category', 'verifier']);

        // Generate QR code inline SVG for the certificate
        $qrCodeSvg = null;
        try {
            $verifyUrl = route('verify', $archive->validation_hash);
            $qrCodeSvg = QrCodeService::generateInlineSvg($verifyUrl, 250);
        } catch (\Exception $e) {
            // If QR generation fails, continue without it
        }

        return view('archives.certificate', compact('archive', 'qrCodeSvg'));
    }
}
