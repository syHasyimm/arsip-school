<?php

namespace App\Services;

use App\Models\Archive;
use Illuminate\Support\Facades\Storage;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class QrCodeService
{
    /**
     * Generate a unique validation hash for an archive.
     */
    public static function generateHash(Archive $archive): string
    {
        $data = $archive->file_path . '|' . $archive->created_at->timestamp . '|' . $archive->user_id;
        return hash('sha256', $data);
    }

    /**
     * Generate a QR Code SVG image for an archive and save to storage.
     * Returns the relative path of the saved QR code image.
     */
    public static function generateQrCode(Archive $archive): string
    {
        $url = config('app.url') . '/verify/' . $archive->validation_hash;

        $qrSvg = QrCode::format('svg')
            ->size(300)
            ->margin(1)
            ->errorCorrection('H')
            ->generate($url);

        $filename = 'qrcodes/' . $archive->validation_hash . '.svg';
        Storage::disk('public')->put($filename, $qrSvg);

        return $filename;
    }

    /**
     * Generate inline SVG QR code string (for embedding in pages).
     */
    public static function generateInlineSvg(string $url, int $size = 200): string
    {
        return QrCode::format('svg')
            ->size($size)
            ->margin(1)
            ->errorCorrection('H')
            ->generate($url);
    }
}
