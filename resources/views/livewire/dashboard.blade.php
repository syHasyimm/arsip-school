@section('title', 'Dashboard')

<div>
    {{-- Stats Cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
        @if($isAdmin)
            {{-- Admin Stats --}}
            <div class="bg-surface-container-lowest dark:bg-gray-800 rounded-2xl p-5 shadow-ambient hover:shadow-lg transition-shadow">
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 bg-blue-100 dark:bg-blue-900/30 rounded-xl flex items-center justify-center">
                        <svg class="w-6 h-6 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"/></svg>
                    </div>
                    <div>
                        <p class="text-2xl font-bold text-gray-900 dark:text-white">{{ $stats['total_archives'] }}</p>
                        <p class="text-sm text-gray-500 dark:text-gray-400">Total Arsip</p>
                    </div>
                </div>
            </div>
            <div class="bg-surface-container-lowest dark:bg-gray-800 rounded-2xl p-5 shadow-ambient hover:shadow-lg transition-shadow">
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 bg-purple-100 dark:bg-purple-900/30 rounded-xl flex items-center justify-center">
                        <svg class="w-6 h-6 text-purple-600 dark:text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"/></svg>
                    </div>
                    <div>
                        <p class="text-2xl font-bold text-gray-900 dark:text-white">{{ $stats['total_users'] }}</p>
                        <p class="text-sm text-gray-500 dark:text-gray-400">Total Guru</p>
                    </div>
                </div>
            </div>
            <div class="bg-surface-container-lowest dark:bg-gray-800 rounded-2xl p-5 shadow-ambient hover:shadow-lg transition-shadow">
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 bg-amber-100 dark:bg-amber-900/30 rounded-xl flex items-center justify-center">
                        <svg class="w-6 h-6 text-amber-600 dark:text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A2 2 0 013 12V7a4 4 0 014-4z"/></svg>
                    </div>
                    <div>
                        <p class="text-2xl font-bold text-gray-900 dark:text-white">{{ $stats['total_categories'] }}</p>
                        <p class="text-sm text-gray-500 dark:text-gray-400">Kategori</p>
                    </div>
                </div>
            </div>
            <div class="bg-surface-container-lowest dark:bg-gray-800 rounded-2xl p-5 shadow-ambient hover:shadow-lg transition-shadow">
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 bg-emerald-100 dark:bg-emerald-900/30 rounded-xl flex items-center justify-center">
                        <svg class="w-6 h-6 text-emerald-600 dark:text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <div>
                        <p class="text-2xl font-bold text-gray-900 dark:text-white">{{ $stats['verified_archives'] }}</p>
                        <p class="text-sm text-gray-500 dark:text-gray-400">Terverifikasi</p>
                    </div>
                </div>
            </div>
        @else
            {{-- Guru Stats --}}
            <div class="bg-surface-container-lowest dark:bg-gray-800 rounded-2xl p-5 shadow-ambient hover:shadow-lg transition-shadow">
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 bg-blue-100 dark:bg-blue-900/30 rounded-xl flex items-center justify-center">
                        <svg class="w-6 h-6 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z"/></svg>
                    </div>
                    <div>
                        <p class="text-2xl font-bold text-gray-900 dark:text-white">{{ $stats['total_archives'] }}</p>
                        <p class="text-sm text-gray-500 dark:text-gray-400">Arsip Saya</p>
                    </div>
                </div>
            </div>
            <div class="bg-surface-container-lowest dark:bg-gray-800 rounded-2xl p-5 shadow-ambient hover:shadow-lg transition-shadow">
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 bg-amber-100 dark:bg-amber-900/30 rounded-xl flex items-center justify-center">
                        <svg class="w-6 h-6 text-amber-600 dark:text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A2 2 0 013 12V7a4 4 0 014-4z"/></svg>
                    </div>
                    <div>
                        <p class="text-2xl font-bold text-gray-900 dark:text-white">{{ $stats['total_categories'] }}</p>
                        <p class="text-sm text-gray-500 dark:text-gray-400">Kategori Digunakan</p>
                    </div>
                </div>
            </div>
            <div class="bg-surface-container-lowest dark:bg-gray-800 rounded-2xl p-5 shadow-ambient hover:shadow-lg transition-shadow">
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 bg-emerald-100 dark:bg-emerald-900/30 rounded-xl flex items-center justify-center">
                        <svg class="w-6 h-6 text-emerald-600 dark:text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <div>
                        <p class="text-2xl font-bold text-gray-900 dark:text-white">{{ $stats['verified_archives'] }}</p>
                        <p class="text-sm text-gray-500 dark:text-gray-400">Terverifikasi</p>
                    </div>
                </div>
            </div>
            <div class="bg-surface-container-lowest dark:bg-gray-800 rounded-2xl p-5 shadow-ambient hover:shadow-lg transition-shadow">
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 bg-orange-100 dark:bg-orange-900/30 rounded-xl flex items-center justify-center">
                        <svg class="w-6 h-6 text-orange-600 dark:text-orange-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <div>
                        <p class="text-2xl font-bold text-gray-900 dark:text-white">{{ $stats['pending_archives'] }}</p>
                        <p class="text-sm text-gray-500 dark:text-gray-400">Menunggu Verifikasi</p>
                    </div>
                </div>
            </div>
        @endif
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- Recent Archives --}}
        <div class="lg:col-span-2 bg-surface-container-lowest dark:bg-gray-800 rounded-2xl shadow-ambient">
            <div class="flex items-center justify-between px-6 py-4 border-b border-gray-100 dark:border-gray-700">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Arsip Terbaru</h3>
                <a href="{{ route('archives.index') }}" wire:navigate class="text-sm font-semibold text-primary dark:text-gray-300 hover:underline">Lihat Semua →</a>
            </div>
            @if($recentArchives->isEmpty())
                <div class="p-12 text-center">
                    <svg class="w-16 h-16 mx-auto text-gray-300 dark:text-gray-600 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z"/></svg>
                    <p class="text-gray-500 dark:text-gray-400 text-sm">Belum ada arsip.</p>
                    @if(!$isAdmin)
                        <a href="{{ route('archives.create') }}" wire:navigate class="inline-flex items-center gap-2 mt-4 px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-xl transition shadow-sm">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                            Upload Arsip Baru
                        </a>
                    @endif
                </div>
            @else
                <div class="space-y-4 px-6 pb-6">
                    @foreach($recentArchives as $archive)
                        <div class="flex items-center gap-4 px-4 py-4 bg-surface-container-low hover:bg-surface-container-highest dark:bg-gray-700/30 rounded-xl transition">
                            <div class="w-10 h-10 rounded-xl flex items-center justify-center shrink-0
                                {{ $archive->file_type === 'pdf' ? 'bg-red-100 dark:bg-red-900/30' : 'bg-green-100 dark:bg-green-900/30' }}">
                                @if($archive->file_type === 'pdf')
                                    <svg class="w-5 h-5 text-red-600 dark:text-red-400" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M4 4a2 2 0 012-2h4.586A2 2 0 0112 2.586L15.414 6A2 2 0 0116 7.414V16a2 2 0 01-2 2H6a2 2 0 01-2-2V4z" clip-rule="evenodd"/></svg>
                                @else
                                    <svg class="w-5 h-5 text-green-600 dark:text-green-400" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M4 3a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V5a2 2 0 00-2-2H4zm12 12H4l4-8 3 6 2-4 3 6z" clip-rule="evenodd"/></svg>
                                @endif
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-sm font-medium text-gray-900 dark:text-white truncate">{{ $archive->title }}</p>
                                <p class="text-xs text-gray-500 dark:text-gray-400">
                                    {{ $archive->category->name ?? '-' }}
                                    @if($isAdmin && $archive->user)
                                        · {{ $archive->user->name }}
                                    @endif
                                    · {{ $archive->created_at->diffForHumans() }}
                                </p>
                            </div>
                            <div class="shrink-0">
                                @if($archive->is_verified)
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 text-xs font-medium bg-emerald-100 dark:bg-emerald-900/30 text-emerald-700 dark:text-emerald-400 rounded-full">
                                        <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                                        Verified
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 text-xs font-medium bg-amber-100 dark:bg-amber-900/30 text-amber-700 dark:text-amber-400 rounded-full">
                                        <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"/></svg>
                                        Pending
                                    </span>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        {{-- Archives by Category --}}
        <div class="bg-surface-container-lowest dark:bg-gray-800 rounded-2xl shadow-ambient">
            <div class="px-6 py-4 border-b border-gray-100 dark:border-gray-700">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Arsip per Kategori</h3>
            </div>
            <div class="p-6 space-y-4">
                @foreach($archivesByCategory as $category)
                    <div>
                        <div class="flex items-center justify-between mb-1.5">
                            <span class="text-sm text-gray-600 dark:text-gray-300">{{ $category->name }}</span>
                            <span class="text-sm font-semibold text-gray-900 dark:text-white">{{ $category->archives_count }}</span>
                        </div>
                        @php $maxCount = $archivesByCategory->max('archives_count') ?: 1; @endphp
                        <div class="w-full bg-gray-200 dark:bg-gray-700 rounded-full h-2">
                            <div class="bg-gradient-to-r from-primary to-primary-container h-2 rounded-full transition-all duration-500" style="width: {{ ($category->archives_count / $maxCount) * 100 }}%"></div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    {{-- Quick Action for Guru --}}
    @if(!$isAdmin)
        <div class="mt-6">
            <a href="{{ route('archives.create') }}" wire:navigate class="inline-flex items-center gap-2 px-6 py-3 bg-gradient-to-r from-primary to-primary-container hover:from-primary-container hover:to-primary text-white font-medium rounded-xl transition-all shadow-ambient hover:shadow-lg">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Upload Arsip Baru
            </a>
        </div>
    @endif
</div>
