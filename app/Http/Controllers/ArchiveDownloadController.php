<?php

namespace App\Http\Controllers;

use App\Models\Archive;
use App\Services\ActivityLogService;
use App\Services\QrCodeService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use ZipArchive;

class ArchiveDownloadController extends Controller
{
    /**
     * Download archive file bundled with certificate in a ZIP.
     */
    public function download(Request $request, Archive $archive)
    {
        Gate::authorize('download', $archive);

        if (!Storage::disk('local')->exists($archive->file_path)) {
            abort(404, 'File tidak ditemukan.');
        }

        $archive->load(['user', 'category', 'verifier']);

        // Generate certificate HTML
        $certificateHtml = $this->generateCertificateHtml($archive);

        // Create temp ZIP
        $zipFileName = 'arsip_' . \Illuminate\Support\Str::slug($archive->title) . '_' . date('Ymd') . '.zip';
        $zipPath = storage_path('app/temp/' . $zipFileName);

        // Ensure temp directory exists
        if (!is_dir(storage_path('app/temp'))) {
            mkdir(storage_path('app/temp'), 0755, true);
        }

        $zip = new ZipArchive();
        if ($zip->open($zipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
            abort(500, 'Gagal membuat file ZIP.');
        }

        // Add original file
        $originalFilePath = Storage::disk('local')->path($archive->file_path);
        $zip->addFile($originalFilePath, $archive->file_name);

        // Add certificate HTML
        $zip->addFromString('Salinan_Arsip_' . \Illuminate\Support\Str::slug($archive->title) . '.html', $certificateHtml);

        $zip->close();

        // Log the download activity
        ActivityLogService::log(
            $request->user(),
            'download',
            $archive,
            'Mengunduh dokumen: ' . $archive->title
        );

        // Stream download and cleanup
        return response()->download($zipPath, $zipFileName)->deleteFileAfterSend(true);
    }

    /**
     * Generate a self-contained HTML certificate for the archive.
     */
    private function generateCertificateHtml(Archive $archive): string
    {
        // Generate inline SVG QR code
        $qrCodeSvg = '';
        try {
            $verifyUrl = route('verify', $archive->validation_hash);
            $qrCodeSvg = QrCodeService::generateInlineSvg($verifyUrl, 250);
        } catch (\Exception $e) {
            $qrCodeSvg = '<p style="color:#999;font-size:12px;">QR Code tidak tersedia</p>';
        }

        $verifiedHtml = $archive->is_verified
            ? '<div style="display:flex;align-items:center;gap:16px;padding:16px;background:#ecfdf5;border:1px solid #a7f3d0;border-radius:12px;margin-bottom:24px">
                    <div style="width:48px;height:48px;background:#d1fae5;border-radius:50%;display:flex;align-items:center;justify-content:center;flex-shrink:0">
                        <svg width="24" height="24" fill="none" stroke="#059669" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                    </div>
                    <div>
                        <p style="font-weight:700;color:#065f46;font-size:16px;margin:0">✅ TERVERIFIKASI</p>
                        <p style="font-size:13px;color:#047857;margin:4px 0 0 0">Diverifikasi oleh: ' . e($archive->verifier->name ?? '-') . '</p>
                        <p style="font-size:13px;color:#047857;margin:2px 0 0 0">Tanggal: ' . ($archive->verified_at?->format('d F Y, H:i') ?? '-') . ' WIB</p>
                    </div>
               </div>'
            : '<div style="display:flex;align-items:center;gap:16px;padding:16px;background:#fffbeb;border:1px solid #fde68a;border-radius:12px;margin-bottom:24px">
                    <div style="width:48px;height:48px;background:#fef3c7;border-radius:50%;display:flex;align-items:center;justify-content:center;flex-shrink:0">
                        <svg width="24" height="24" fill="none" stroke="#d97706" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <div>
                        <p style="font-weight:700;color:#92400e;font-size:16px;margin:0">⏳ MENUNGGU VERIFIKASI</p>
                        <p style="font-size:13px;color:#b45309;margin:4px 0 0 0">Dokumen ini belum diverifikasi oleh admin</p>
                    </div>
               </div>';

        $descriptionHtml = $archive->description
            ? '<div style="margin-bottom:32px"><h2 style="font-size:18px;font-weight:700;color:#111;margin-bottom:16px;display:flex;align-items:center;gap:8px"><span style="width:4px;height:24px;background:#2563eb;border-radius:2px;display:inline-block"></span>Deskripsi</h2><p style="font-size:14px;color:#374151;line-height:1.6;background:#f9fafb;padding:16px;border-radius:12px;border:1px solid #e5e7eb">' . e($archive->description) . '</p></div>'
            : '';

        $issueDateRow = $archive->issue_date
            ? '<tr style="border-bottom:1px solid #f3f4f6"><td style="padding:12px 0;width:180px;color:#6b7280;font-weight:500;font-size:14px">Tanggal Terbit</td><td style="padding:12px 0;color:#111;font-size:14px">' . $archive->issue_date->format('d F Y') . '</td></tr>'
            : '';

        return '<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Salinan Arsip — ' . e($archive->title) . '</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif; background: #fff; color: #111; }
        @media print { .no-print { display: none !important; } }
        @page { margin: 1.5cm; size: A4 portrait; }
        .container { max-width: 800px; margin: 0 auto; padding: 32px; }
        table { width: 100%; border-collapse: collapse; }
        .qr-box svg { width: 100%; height: 100%; }
    </style>
</head>
<body>
    <div class="no-print" style="position:fixed;top:16px;right:16px;z-index:50">
        <button onclick="window.print()" style="padding:10px 20px;background:linear-gradient(135deg,#2563eb,#4f46e5);color:#fff;border:none;border-radius:12px;font-size:14px;font-weight:500;cursor:pointer;box-shadow:0 4px 14px rgba(37,99,235,.3)">🖨 Cetak / Print</button>
    </div>

    <div class="container">
        <div style="text-align:center;border-bottom:4px double #1f2937;padding-bottom:24px;margin-bottom:32px">
            <h1 style="font-size:24px;font-weight:700;letter-spacing:1px;color:#111">SDN 001 KEPENUHAN</h1>
            <p style="font-size:14px;color:#6b7280;margin-top:4px">Sistem Arsip Digital Guru</p>
            <div style="margin-top:12px;display:inline-flex;align-items:center;gap:8px;padding:6px 16px;background:#eff6ff;border-radius:999px">
                <span style="font-size:14px;font-weight:600;color:#1d4ed8">📄 SALINAN ARSIP DIGITAL</span>
            </div>
        </div>

        <div style="margin-bottom:32px">
            <h2 style="font-size:18px;font-weight:700;color:#111;margin-bottom:16px;display:flex;align-items:center;gap:8px"><span style="width:4px;height:24px;background:#2563eb;border-radius:2px;display:inline-block"></span>Informasi Dokumen</h2>
            <table>
                <tr style="border-bottom:1px solid #f3f4f6"><td style="padding:12px 0;width:180px;color:#6b7280;font-weight:500;font-size:14px">Judul Dokumen</td><td style="padding:12px 0;color:#111;font-size:14px;font-weight:600">' . e($archive->title) . '</td></tr>
                <tr style="border-bottom:1px solid #f3f4f6"><td style="padding:12px 0;color:#6b7280;font-weight:500;font-size:14px">No. Dokumen</td><td style="padding:12px 0;color:#111;font-size:14px">' . e($archive->document_number ?? '-') . '</td></tr>
                <tr style="border-bottom:1px solid #f3f4f6"><td style="padding:12px 0;color:#6b7280;font-weight:500;font-size:14px">Kategori</td><td style="padding:12px 0;color:#111;font-size:14px">' . e($archive->category->name ?? '-') . '</td></tr>
                <tr style="border-bottom:1px solid #f3f4f6"><td style="padding:12px 0;color:#6b7280;font-weight:500;font-size:14px">Nama Guru</td><td style="padding:12px 0;color:#111;font-size:14px;font-weight:600">' . e($archive->user->name ?? '-') . '</td></tr>
                <tr style="border-bottom:1px solid #f3f4f6"><td style="padding:12px 0;color:#6b7280;font-weight:500;font-size:14px">NIP</td><td style="padding:12px 0;color:#111;font-size:14px">' . e($archive->user->nip ?? '-') . '</td></tr>
                ' . $issueDateRow . '
                <tr style="border-bottom:1px solid #f3f4f6"><td style="padding:12px 0;color:#6b7280;font-weight:500;font-size:14px">Tanggal Upload</td><td style="padding:12px 0;color:#111;font-size:14px">' . $archive->created_at->format('d F Y, H:i') . ' WIB</td></tr>
                <tr style="border-bottom:1px solid #f3f4f6"><td style="padding:12px 0;color:#6b7280;font-weight:500;font-size:14px">Tipe File</td><td style="padding:12px 0;color:#111;font-size:14px;text-transform:uppercase">' . e($archive->file_type) . ' (' . $archive->file_size_formatted . ')</td></tr>
            </table>
        </div>

        <div style="margin-bottom:32px">
            <h2 style="font-size:18px;font-weight:700;color:#111;margin-bottom:16px;display:flex;align-items:center;gap:8px"><span style="width:4px;height:24px;background:#2563eb;border-radius:2px;display:inline-block"></span>Status Verifikasi</h2>
            ' . $verifiedHtml . '
        </div>

        <div style="margin-bottom:32px">
            <h2 style="font-size:18px;font-weight:700;color:#111;margin-bottom:16px;display:flex;align-items:center;gap:8px"><span style="width:4px;height:24px;background:#2563eb;border-radius:2px;display:inline-block"></span>Kode Verifikasi Keaslian</h2>
            <div style="border:2px solid #e5e7eb;border-radius:16px;overflow:hidden">
                <div style="background:#f9fafb;padding:12px 24px;border-bottom:1px solid #e5e7eb">
                    <p style="font-size:11px;color:#6b7280;font-weight:600;letter-spacing:1px;text-transform:uppercase">Scan QR Code untuk Verifikasi Dokumen</p>
                </div>
                <div style="padding:24px;display:flex;align-items:flex-start;gap:32px">
                    <div style="flex-shrink:0;display:flex;flex-direction:column;align-items:center">
                        <div class="qr-box" style="width:192px;height:192px;background:#fff;border:2px solid #d1d5db;border-radius:12px;padding:8px">
                            ' . $qrCodeSvg . '
                        </div>
                        <p style="font-size:10px;color:#9ca3af;margin-top:8px;text-align:center">Pindai dengan kamera HP</p>
                    </div>
                    <div style="flex:1">
                        <p style="font-size:14px;color:#374151;line-height:1.6;margin-bottom:16px">Pindai <strong>QR Code</strong> di samping menggunakan kamera handphone atau aplikasi QR scanner untuk memverifikasi keaslian dokumen ini secara online.</p>
                        <div style="background:#f9fafb;border-radius:12px;padding:16px">
                            <div style="margin-bottom:12px">
                                <p style="font-size:10px;color:#9ca3af;text-transform:uppercase;letter-spacing:1px;font-weight:700;margin-bottom:4px">Hash Validasi</p>
                                <p style="font-size:12px;color:#374151;font-family:monospace;word-break:break-all;background:#fff;padding:8px 12px;border-radius:8px;border:1px solid #e5e7eb">' . e($archive->validation_hash) . '</p>
                            </div>
                            <div>
                                <p style="font-size:10px;color:#9ca3af;text-transform:uppercase;letter-spacing:1px;font-weight:700;margin-bottom:4px">URL Verifikasi</p>
                                <p style="font-size:12px;color:#2563eb;font-family:monospace;word-break:break-all;background:#fff;padding:8px 12px;border-radius:8px;border:1px solid #e5e7eb">' . route('verify', $archive->validation_hash) . '</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        ' . $descriptionHtml . '

        <div style="margin-top:48px;padding-top:24px;border-top:2px solid #e5e7eb;display:flex;justify-content:space-between;font-size:11px;color:#9ca3af">
            <div>
                <p>Dicetak pada: ' . now()->format('d F Y, H:i') . ' WIB</p>
                <p>Dokumen ini digenerate otomatis oleh sistem E-Arsip SDN 001 Kepenuhan</p>
            </div>
            <div style="text-align:right">
                <p style="font-weight:600;color:#6b7280">E-Arsip Digital</p>
                <p>SDN 001 Kepenuhan</p>
            </div>
        </div>
    </div>
</body>
</html>';
    }
}
