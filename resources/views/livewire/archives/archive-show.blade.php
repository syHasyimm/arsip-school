@section('title', $archive->title)

<div>
    <div class="max-w-4xl mx-auto">
        {{-- Header --}}
        <div class="flex flex-col sm:flex-row sm:items-center gap-4 sm:gap-3 mb-6">
            <div class="flex items-center gap-3 flex-1">
                <a href="{{ route('archives.index') }}" wire:navigate class="p-2 text-gray-400 hover:text-gray-600 dark:hover:text-gray-300 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-700 transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                </a>
                <div class="flex-1 min-w-0">
                    <h1 class="text-2xl font-bold text-gray-900 dark:text-white truncate">{{ $archive->title }}</h1>
                    <p class="text-sm text-gray-500 dark:text-gray-400 mt-0.5 truncate">{{ $archive->document_number ?? 'Tanpa nomor dokumen' }}</p>
                </div>
            </div>
            <div class="flex flex-col sm:flex-row items-center gap-2 w-full sm:w-auto">
                <a href="{{ route('archives.download', $archive) }}" class="inline-flex items-center justify-center w-full sm:w-auto gap-2 px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-medium rounded-xl transition shadow-sm">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                    Download ZIP
                </a>
                <a href="{{ route('archives.edit', $archive) }}" wire:navigate class="inline-flex items-center justify-center w-full sm:w-auto gap-2 px-4 py-2 bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-300 text-sm font-medium rounded-xl hover:bg-gray-50 dark:hover:bg-gray-700 transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                    Edit
                </a>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            {{-- Document Preview --}}
            <div class="lg:col-span-2 bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-100 dark:border-gray-700">
                    <h3 class="text-sm font-semibold text-gray-900 dark:text-white">Preview Dokumen</h3>
                </div>
                <div class="p-6">
                    @if($archive->file_type === 'pdf')
                        <iframe src="{{ route('archives.preview', $archive) }}#toolbar=0" class="w-full h-[500px] rounded-xl border border-gray-200 dark:border-gray-600" title="PDF Preview"></iframe>
                    @else
                        <div class="flex items-center justify-center bg-gray-50 dark:bg-gray-900 rounded-xl p-4">
                            <img src="{{ route('archives.preview', $archive) }}" alt="{{ $archive->title }}" class="max-w-full max-h-[500px] rounded-lg shadow-lg object-contain">
                        </div>
                    @endif
                </div>
            </div>

            {{-- Details Sidebar --}}
            <div class="space-y-6">
                {{-- Status --}}
                <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 p-6">
                    <h3 class="text-sm font-semibold text-gray-900 dark:text-white mb-4">Status</h3>
                    @if($archive->is_verified)
                        <div class="flex items-center gap-3 p-3 bg-emerald-50 dark:bg-emerald-900/20 rounded-xl">
                            <div class="w-10 h-10 bg-emerald-100 dark:bg-emerald-900/50 rounded-full flex items-center justify-center">
                                <svg class="w-5 h-5 text-emerald-600 dark:text-emerald-400" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                            </div>
                            <div>
                                <p class="text-sm font-semibold text-emerald-700 dark:text-emerald-400">Terverifikasi</p>
                                <p class="text-xs text-emerald-600/70 dark:text-emerald-400/70">{{ $archive->verified_at?->format('d M Y H:i') }}</p>
                            </div>
                        </div>
                    @else
                        <div class="flex items-center gap-3 p-3 bg-amber-50 dark:bg-amber-900/20 rounded-xl">
                            <div class="w-10 h-10 bg-amber-100 dark:bg-amber-900/50 rounded-full flex items-center justify-center">
                                <svg class="w-5 h-5 text-amber-600 dark:text-amber-400" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"/></svg>
                            </div>
                            <div>
                                <p class="text-sm font-semibold text-amber-700 dark:text-amber-400">Menunggu Verifikasi</p>
                                <p class="text-xs text-amber-600/70 dark:text-amber-400/70">Dokumen belum diverifikasi admin</p>
                            </div>
                        </div>
                    @endif
                </div>

                {{-- Info --}}
                <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 p-6">
                    <h3 class="text-sm font-semibold text-gray-900 dark:text-white mb-4">Informasi</h3>
                    <dl class="space-y-3">
                        <div>
                            <dt class="text-xs text-gray-500 dark:text-gray-400">Kategori</dt>
                            <dd class="text-sm text-gray-900 dark:text-white font-medium">{{ $archive->category->name ?? '-' }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs text-gray-500 dark:text-gray-400">Pemilik</dt>
                            <dd class="text-sm text-gray-900 dark:text-white font-medium">{{ $archive->user->name ?? '-' }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs text-gray-500 dark:text-gray-400">Tipe File</dt>
                            <dd class="text-sm text-gray-900 dark:text-white font-medium uppercase">{{ $archive->file_type }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs text-gray-500 dark:text-gray-400">Ukuran</dt>
                            <dd class="text-sm text-gray-900 dark:text-white font-medium">{{ $archive->file_size_formatted }}</dd>
                        </div>
                        @if($archive->issue_date)
                        <div>
                            <dt class="text-xs text-gray-500 dark:text-gray-400">Tanggal Terbit</dt>
                            <dd class="text-sm text-gray-900 dark:text-white font-medium">{{ $archive->issue_date->format('d M Y') }}</dd>
                        </div>
                        @endif
                        <div>
                            <dt class="text-xs text-gray-500 dark:text-gray-400">Diupload</dt>
                            <dd class="text-sm text-gray-900 dark:text-white font-medium">{{ $archive->created_at->format('d M Y H:i') }}</dd>
                        </div>
                    </dl>
                </div>

                {{-- QR Code & Salinan --}}
                @if($archive->validation_hash)
                <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 p-6 text-center">
                    <h3 class="text-sm font-semibold text-gray-900 dark:text-white mb-4">QR Code Verifikasi</h3>

                    {{-- SVG QR Code (scannable) --}}
                    <div class="w-40 h-40 mx-auto mb-3 rounded-lg bg-white p-1.5 border border-gray-200 dark:border-gray-600 [&>svg]:w-full [&>svg]:h-full">
                        @if($qrCodeSvg)
                            {!! $qrCodeSvg !!}
                        @elseif($archive->qr_code_path)
                            <img src="{{ asset('storage/' . $archive->qr_code_path) }}" alt="QR Code" class="w-full h-full object-contain">
                        @else
                            <div class="w-full h-full flex items-center justify-center text-gray-400 text-xs">QR tidak tersedia</div>
                        @endif
                    </div>

                    <p class="text-[10px] text-gray-400 dark:text-gray-500 uppercase tracking-wider font-semibold mb-1">Hash Validasi</p>
                    <p class="text-[11px] text-gray-500 dark:text-gray-400 font-mono break-all bg-gray-50 dark:bg-gray-900 px-2 py-1.5 rounded-lg mb-4">{{ $archive->validation_hash }}</p>

                    <a href="{{ route('archives.certificate', $archive) }}" target="_blank" class="w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 bg-white dark:bg-gray-700 border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-300 text-sm font-medium rounded-xl hover:bg-gray-50 dark:hover:bg-gray-600 transition mb-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                        Lihat Salinan
                    </a>
                    <a href="{{ route('archives.download', $archive) }}" class="w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white text-sm font-medium rounded-xl transition-all shadow-sm">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                        Download Arsip + Salinan
                    </a>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
