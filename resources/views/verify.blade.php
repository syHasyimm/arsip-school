<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Verifikasi Dokumen — E-Arsip SDN 001 Kepenuhan</title>
    <meta name="description" content="Halaman verifikasi keaslian dokumen digital E-Arsip Guru SDN 001 Kepenuhan">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css'])
</head>
<body class="bg-gray-50 font-sans antialiased min-h-screen flex items-center justify-center p-4">
    <div class="w-full max-w-lg">
        {{-- Logo --}}
        <div class="text-center mb-8">
            <div class="w-14 h-14 mx-auto bg-gradient-to-br from-blue-600 to-indigo-600 rounded-2xl flex items-center justify-center shadow-xl shadow-blue-500/20 mb-4">
                <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"/></svg>
            </div>
            <h1 class="text-xl font-bold text-gray-900">E-Arsip SDN 001 Kepenuhan</h1>
            <p class="text-sm text-gray-500 mt-1">Verifikasi Keaslian Dokumen</p>
        </div>

        @if($found)
            {{-- Verified Document --}}
            <div class="bg-white rounded-2xl shadow-xl border border-gray-100 overflow-hidden">
                {{-- Status Banner --}}
                @if($archive->is_verified)
                    <div class="bg-gradient-to-r from-emerald-500 to-green-500 px-6 py-4 text-white text-center">
                        <svg class="w-10 h-10 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                        <p class="text-lg font-bold">✅ Dokumen Terverifikasi</p>
                        <p class="text-emerald-100 text-sm mt-1">Dokumen ini telah diverifikasi keasliannya</p>
                    </div>
                @else
                    <div class="bg-gradient-to-r from-amber-500 to-orange-500 px-6 py-4 text-white text-center">
                        <svg class="w-10 h-10 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <p class="text-lg font-bold">⏳ Menunggu Verifikasi</p>
                        <p class="text-amber-100 text-sm mt-1">Dokumen belum diverifikasi oleh admin</p>
                    </div>
                @endif

                {{-- Document Details --}}
                <div class="p-6">
                    <dl class="space-y-4">
                        <div class="flex justify-between border-b border-gray-100 pb-3">
                            <dt class="text-sm text-gray-500">Nama Guru</dt>
                            <dd class="text-sm font-semibold text-gray-900 text-right">{{ $archive->user->name ?? '-' }}</dd>
                        </div>
                        <div class="flex justify-between border-b border-gray-100 pb-3">
                            <dt class="text-sm text-gray-500">NIP</dt>
                            <dd class="text-sm font-semibold text-gray-900 text-right">{{ $archive->user->nip ?? '-' }}</dd>
                        </div>
                        <div class="flex justify-between border-b border-gray-100 pb-3">
                            <dt class="text-sm text-gray-500">Judul Dokumen</dt>
                            <dd class="text-sm font-semibold text-gray-900 text-right max-w-[60%]">{{ $archive->title }}</dd>
                        </div>
                        <div class="flex justify-between border-b border-gray-100 pb-3">
                            <dt class="text-sm text-gray-500">No. Dokumen</dt>
                            <dd class="text-sm font-semibold text-gray-900 text-right">{{ $archive->document_number ?? '-' }}</dd>
                        </div>
                        <div class="flex justify-between border-b border-gray-100 pb-3">
                            <dt class="text-sm text-gray-500">Kategori</dt>
                            <dd class="text-sm font-semibold text-gray-900 text-right">{{ $archive->category->name ?? '-' }}</dd>
                        </div>
                        @if($archive->issue_date)
                        <div class="flex justify-between border-b border-gray-100 pb-3">
                            <dt class="text-sm text-gray-500">Tanggal Terbit</dt>
                            <dd class="text-sm font-semibold text-gray-900 text-right">{{ $archive->issue_date->format('d M Y') }}</dd>
                        </div>
                        @endif
                        @if($archive->is_verified)
                        <div class="flex justify-between border-b border-gray-100 pb-3">
                            <dt class="text-sm text-gray-500">Diverifikasi oleh</dt>
                            <dd class="text-sm font-semibold text-gray-900 text-right">{{ $archive->verifier->name ?? '-' }}</dd>
                        </div>
                        <div class="flex justify-between">
                            <dt class="text-sm text-gray-500">Tanggal Verifikasi</dt>
                            <dd class="text-sm font-semibold text-gray-900 text-right">{{ $archive->verified_at->format('d M Y H:i') }}</dd>
                        </div>
                        @endif
                    </dl>
                </div>
            </div>
        @else
            {{-- Not Found --}}
            <div class="bg-white rounded-2xl shadow-xl border border-gray-100 overflow-hidden">
                <div class="bg-gradient-to-r from-red-500 to-rose-500 px-6 py-4 text-white text-center">
                    <svg class="w-10 h-10 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.34 16.5c-.77.833.192 2.5 1.732 2.5z"/></svg>
                    <p class="text-lg font-bold">❌ Tidak Ditemukan</p>
                </div>
                <div class="p-6 text-center">
                    <p class="text-sm text-gray-600">{{ $message }}</p>
                </div>
            </div>
        @endif

        <p class="text-center text-xs text-gray-400 mt-6">© {{ date('Y') }} E-Arsip SDN 001 Kepenuhan</p>
    </div>
</body>
</html>
