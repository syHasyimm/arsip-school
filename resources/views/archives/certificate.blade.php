<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Salinan Arsip — {{ $archive->title }}</title>
    @vite(['resources/css/app.css'])
    <style>
        @media print {
            body { -webkit-print-color-adjust: exact !important; print-color-adjust: exact !important; }
            .no-print { display: none !important; }
        }
        @page { margin: 1.5cm; size: A4 portrait; }
        .qr-container svg { width: 100%; height: 100%; }
    </style>
</head>
<body class="bg-white min-h-screen">

    {{-- Print Button (hidden when printing) --}}
    <div class="no-print fixed bottom-4 right-4 sm:top-4 sm:bottom-auto sm:right-4 z-50 flex flex-col sm:flex-row gap-2">
        <button onclick="window.print()" class="inline-flex items-center gap-2 px-5 py-2.5 bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white text-sm font-medium rounded-xl transition-all shadow-lg cursor-pointer">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
            Cetak / Print
        </button>
        <a href="{{ route('archives.show', $archive) }}" class="inline-flex items-center gap-2 px-5 py-2.5 bg-white border border-gray-300 text-gray-700 text-sm font-medium rounded-xl hover:bg-gray-50 transition shadow-sm">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            Kembali
        </a>
    </div>

    {{-- Certificate Content --}}
    <div class="max-w-[210mm] mx-auto p-8" id="certificate">

        {{-- Header --}}
        <div class="text-center border-b-4 border-double border-gray-800 pb-6 mb-8">
            <div class="flex items-center justify-center gap-4 mb-3">
                <div class="w-16 h-16 bg-gradient-to-br from-blue-600 to-indigo-600 rounded-2xl flex items-center justify-center shadow-lg">
                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"/></svg>
                </div>
            </div>
            <h1 class="text-2xl font-bold text-gray-900 tracking-wide">SDN 001 KEPENUHAN</h1>
            <p class="text-sm text-gray-600 mt-1">Sistem Arsip Digital Guru</p>
            <div class="mt-3 inline-flex items-center gap-2 px-4 py-1.5 bg-blue-50 rounded-full">
                <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                <span class="text-sm font-semibold text-blue-700">SALINAN ARSIP DIGITAL</span>
            </div>
        </div>

        {{-- Document Info --}}
        <div class="mb-8">
            <h2 class="text-lg font-bold text-gray-900 mb-4 flex items-center gap-2">
                <span class="w-1 h-6 bg-blue-600 rounded-full"></span>
                Informasi Dokumen
            </h2>
            <table class="w-full text-sm">
                <tbody>
                    <tr class="border-b border-gray-100">
                        <td class="py-3 w-44 text-gray-500 font-medium">Judul Dokumen</td>
                        <td class="py-3 text-gray-900 font-semibold">{{ $archive->title }}</td>
                    </tr>
                    <tr class="border-b border-gray-100">
                        <td class="py-3 text-gray-500 font-medium">No. Dokumen</td>
                        <td class="py-3 text-gray-900">{{ $archive->document_number ?? '-' }}</td>
                    </tr>
                    <tr class="border-b border-gray-100">
                        <td class="py-3 text-gray-500 font-medium">Kategori</td>
                        <td class="py-3 text-gray-900">{{ $archive->category->name ?? '-' }}</td>
                    </tr>
                    <tr class="border-b border-gray-100">
                        <td class="py-3 text-gray-500 font-medium">Nama Guru</td>
                        <td class="py-3 text-gray-900 font-semibold">{{ $archive->user->name ?? '-' }}</td>
                    </tr>
                    <tr class="border-b border-gray-100">
                        <td class="py-3 text-gray-500 font-medium">NIP</td>
                        <td class="py-3 text-gray-900">{{ $archive->user->nip ?? '-' }}</td>
                    </tr>
                    @if($archive->issue_date)
                    <tr class="border-b border-gray-100">
                        <td class="py-3 text-gray-500 font-medium">Tanggal Terbit</td>
                        <td class="py-3 text-gray-900">{{ $archive->issue_date->format('d F Y') }}</td>
                    </tr>
                    @endif
                    <tr class="border-b border-gray-100">
                        <td class="py-3 text-gray-500 font-medium">Tanggal Upload</td>
                        <td class="py-3 text-gray-900">{{ $archive->created_at->format('d F Y, H:i') }} WIB</td>
                    </tr>
                    <tr class="border-b border-gray-100">
                        <td class="py-3 text-gray-500 font-medium">Tipe File</td>
                        <td class="py-3 text-gray-900 uppercase">{{ $archive->file_type }} ({{ $archive->file_size_formatted }})</td>
                    </tr>
                </tbody>
            </table>
        </div>

        {{-- Verification Status --}}
        <div class="mb-8">
            <h2 class="text-lg font-bold text-gray-900 mb-4 flex items-center gap-2">
                <span class="w-1 h-6 bg-blue-600 rounded-full"></span>
                Status Verifikasi
            </h2>
            @if($archive->is_verified)
                <div class="flex items-center gap-4 p-4 bg-emerald-50 border border-emerald-200 rounded-xl">
                    <div class="w-12 h-12 bg-emerald-100 rounded-full flex items-center justify-center shrink-0">
                        <svg class="w-6 h-6 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                    </div>
                    <div>
                        <p class="text-base font-bold text-emerald-800">✅ TERVERIFIKASI</p>
                        <p class="text-sm text-emerald-600">Diverifikasi oleh: {{ $archive->verifier->name ?? '-' }}</p>
                        <p class="text-sm text-emerald-600">Tanggal: {{ $archive->verified_at?->format('d F Y, H:i') }} WIB</p>
                    </div>
                </div>
            @else
                <div class="flex items-center gap-4 p-4 bg-amber-50 border border-amber-200 rounded-xl">
                    <div class="w-12 h-12 bg-amber-100 rounded-full flex items-center justify-center shrink-0">
                        <svg class="w-6 h-6 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <div>
                        <p class="text-base font-bold text-amber-800">⏳ MENUNGGU VERIFIKASI</p>
                        <p class="text-sm text-amber-600">Dokumen ini belum diverifikasi oleh admin</p>
                    </div>
                </div>
            @endif
        </div>

        {{-- QR Code Verification Section --}}
        <div class="mb-8">
            <h2 class="text-lg font-bold text-gray-900 mb-4 flex items-center gap-2">
                <span class="w-1 h-6 bg-blue-600 rounded-full"></span>
                Kode Verifikasi Keaslian
            </h2>
            <div class="border-2 border-gray-200 rounded-2xl overflow-hidden">
                <div class="bg-gray-50 px-6 py-3 border-b border-gray-200">
                    <p class="text-xs text-gray-500 font-semibold uppercase tracking-wider">Scan QR Code untuk Verifikasi Dokumen</p>
                </div>
                <div class="p-6 flex flex-col sm:flex-row items-center sm:items-start gap-8">
                    {{-- QR Code --}}
                    <div class="shrink-0 flex flex-col items-center">
                        <div class="qr-container w-48 h-48 bg-white border-2 border-gray-300 rounded-xl p-2 shadow-sm">
                            @if($qrCodeSvg)
                                {!! $qrCodeSvg !!}
                            @elseif($archive->qr_code_path)
                                <img src="{{ asset('storage/' . $archive->qr_code_path) }}" alt="QR Code" class="w-full h-full object-contain">
                            @else
                                <div class="w-full h-full flex items-center justify-center text-gray-400 text-xs">QR tidak tersedia</div>
                            @endif
                        </div>
                        <p class="text-[10px] text-gray-400 mt-2 text-center">Pindai dengan kamera HP</p>
                    </div>

                    {{-- Verification Details --}}
                    <div class="flex-1 space-y-4">
                        <div>
                            <p class="text-sm text-gray-700 leading-relaxed">
                                Pindai <strong>QR Code</strong> di samping menggunakan kamera handphone atau aplikasi QR scanner untuk
                                memverifikasi keaslian dokumen ini secara online.
                            </p>
                        </div>

                        <div class="space-y-3 bg-gray-50 rounded-xl p-4">
                            <div>
                                <p class="text-[10px] text-gray-400 uppercase tracking-wider font-bold mb-1">Hash Validasi</p>
                                <p class="text-xs text-gray-700 font-mono break-all bg-white px-3 py-2 rounded-lg border border-gray-200 select-all">{{ $archive->validation_hash }}</p>
                            </div>
                            <div>
                                <p class="text-[10px] text-gray-400 uppercase tracking-wider font-bold mb-1">URL Verifikasi</p>
                                <p class="text-xs text-blue-600 font-mono break-all bg-white px-3 py-2 rounded-lg border border-gray-200 select-all">{{ route('verify', $archive->validation_hash) }}</p>
                            </div>
                        </div>

                        <p class="text-[10px] text-gray-400 leading-relaxed">
                            Dokumen ini terdaftar dalam sistem E-Arsip Digital SDN 001 Kepenuhan.
                            Keaslian dokumen dapat diverifikasi melalui URL di atas atau dengan memindai QR Code.
                        </p>
                    </div>
                </div>
            </div>
        </div>

        {{-- Description --}}
        @if($archive->description)
        <div class="mb-8">
            <h2 class="text-lg font-bold text-gray-900 mb-4 flex items-center gap-2">
                <span class="w-1 h-6 bg-blue-600 rounded-full"></span>
                Deskripsi
            </h2>
            <p class="text-sm text-gray-700 leading-relaxed bg-gray-50 p-4 rounded-xl border border-gray-200">{{ $archive->description }}</p>
        </div>
        @endif

        {{-- Footer --}}
        <div class="mt-12 pt-6 border-t-2 border-gray-200">
            <div class="flex items-center justify-between text-xs text-gray-400">
                <div>
                    <p>Dicetak pada: {{ now()->format('d F Y, H:i') }} WIB</p>
                    <p>Dokumen ini digenerate otomatis oleh sistem E-Arsip SDN 001 Kepenuhan</p>
                </div>
                <div class="text-right">
                    <p class="font-semibold text-gray-500">E-Arsip Digital</p>
                    <p>SDN 001 Kepenuhan</p>
                </div>
            </div>
        </div>
    </div>

</body>
</html>
