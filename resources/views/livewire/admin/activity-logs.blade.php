@section('title', 'Log Aktivitas')

<div>
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Log Aktivitas</h1>
        <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Pantau semua aktivitas pengguna</p>
    </div>

    <div class="flex flex-col sm:flex-row gap-3 mb-4">
        <div class="relative flex-1 w-full sm:max-w-sm">
            <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            <input wire:model.live.debounce.300ms="search" type="text" placeholder="Cari aktivitas..." class="w-full pl-10 pr-4 py-2.5 text-sm bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-600 rounded-xl focus:ring-2 focus:ring-blue-500 dark:text-gray-200 transition">
        </div>
        <select wire:model.live="actionFilter" class="px-4 py-2.5 text-sm bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-600 rounded-xl focus:ring-2 focus:ring-blue-500 dark:text-gray-200 transition">
            <option value="">Semua Aksi</option>
            @foreach($actions as $action)
                <option value="{{ $action }}">{{ ucfirst($action) }}</option>
            @endforeach
        </select>
    </div>

    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden">
        <div class="divide-y divide-gray-100 dark:divide-gray-700">
            @forelse($logs as $log)
                @php
                    $iconStyles = match($log->action) {
                        'upload'   => ['bg' => 'bg-blue-100 dark:bg-blue-900/30', 'text' => 'text-blue-600 dark:text-blue-400', 'badge' => 'bg-blue-100 text-blue-700 dark:bg-blue-900/30 dark:text-blue-400'],
                        'download' => ['bg' => 'bg-green-100 dark:bg-green-900/30', 'text' => 'text-green-600 dark:text-green-400', 'badge' => 'bg-green-100 text-green-700 dark:bg-green-900/30 dark:text-green-400'],
                        'edit'     => ['bg' => 'bg-amber-100 dark:bg-amber-900/30', 'text' => 'text-amber-600 dark:text-amber-400', 'badge' => 'bg-amber-100 text-amber-700 dark:bg-amber-900/30 dark:text-amber-400'],
                        'delete'   => ['bg' => 'bg-red-100 dark:bg-red-900/30', 'text' => 'text-red-600 dark:text-red-400', 'badge' => 'bg-red-100 text-red-700 dark:bg-red-900/30 dark:text-red-400'],
                        'verify'   => ['bg' => 'bg-emerald-100 dark:bg-emerald-900/30', 'text' => 'text-emerald-600 dark:text-emerald-400', 'badge' => 'bg-emerald-100 text-emerald-700 dark:bg-emerald-900/30 dark:text-emerald-400'],
                        default    => ['bg' => 'bg-gray-100 dark:bg-gray-700', 'text' => 'text-gray-600 dark:text-gray-400', 'badge' => 'bg-gray-100 text-gray-600 dark:bg-gray-700 dark:text-gray-400'],
                    };
                    $iconPath = match($log->action) {
                        'upload'   => 'M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12',
                        'download' => 'M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4',
                        'delete'   => 'M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16',
                        'verify'   => 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z',
                        default    => 'M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z',
                    };
                @endphp

                <div class="flex items-start gap-4 px-6 py-4 hover:bg-gray-50/50 dark:hover:bg-gray-700/20 transition">
                    <div class="w-9 h-9 rounded-full flex items-center justify-center shrink-0 mt-0.5 {{ $iconStyles['bg'] }}">
                        <svg class="w-4 h-4 {{ $iconStyles['text'] }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $iconPath }}"/></svg>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm text-gray-900 dark:text-white">
                            <span class="font-medium">{{ $log->user->name ?? 'Unknown' }}</span>
                            <span class="text-gray-500 dark:text-gray-400">{{ $log->description }}</span>
                        </p>
                        <p class="text-xs text-gray-400 dark:text-gray-500 mt-0.5">{{ $log->created_at->diffForHumans() }} · {{ $log->ip_address }}</p>
                    </div>
                    <span class="inline-flex px-2 py-0.5 text-[10px] font-semibold uppercase tracking-wider rounded {{ $iconStyles['badge'] }}">{{ $log->action }}</span>
                </div>
            @empty
                <div class="px-6 py-12 text-center text-gray-500 dark:text-gray-400 text-sm">Belum ada aktivitas.</div>
            @endforelse
        </div>
        <div class="px-6 py-4 border-t border-gray-100 dark:border-gray-700">{{ $logs->links() }}</div>
    </div>
</div>
