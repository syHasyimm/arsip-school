{{-- Sidebar Navigation --}}
<aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'" class="fixed top-0 left-0 z-40 w-64 h-screen transition-transform lg:translate-x-0">
    <div class="flex flex-col h-full bg-surface-container-low dark:bg-gray-800">

        {{-- Logo --}}
        <div class="flex items-center gap-3 px-5 py-5 border-b border-gray-200 dark:border-gray-700">
            <div class="w-9 h-9 bg-gradient-to-br from-primary to-primary-container rounded-xl flex items-center justify-center shadow-ambient">
                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"/></svg>
            </div>
            <div>
                <h1 class="text-sm font-bold text-gray-900 dark:text-white leading-tight">E-Arsip</h1>
                <p class="text-[10px] text-gray-500 dark:text-gray-400">SDN 001 Kepenuhan</p>
            </div>
            {{-- Close button (mobile) --}}
            <button @click="sidebarOpen = false" class="lg:hidden ml-auto p-1 text-gray-400 hover:text-gray-600 dark:hover:text-gray-300">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>

        {{-- Navigation --}}
        <nav class="flex-1 px-3 py-4 overflow-y-auto space-y-1">
            {{-- Main Menu --}}
            <p class="px-3 mb-2 text-[11px] font-semibold text-gray-400 dark:text-gray-500 uppercase tracking-wider">Menu Utama</p>

            <a href="{{ route('dashboard') }}" wire:navigate class="flex items-center gap-3 px-3 py-2.5 text-sm rounded-xl transition-all duration-150 {{ request()->routeIs('dashboard') ? 'bg-surface-container-lowest dark:bg-gray-700 text-primary dark:text-gray-100 font-semibold shadow-ambient' : 'text-secondary dark:text-gray-300 hover:bg-surface-container-highest dark:hover:bg-gray-700/50' }}">
                <svg class="w-5 h-5 {{ request()->routeIs('dashboard') ? 'text-blue-600 dark:text-blue-400' : 'text-gray-400 dark:text-gray-500' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                Dashboard
            </a>

            <a href="{{ route('archives.index') }}" wire:navigate class="flex items-center gap-3 px-3 py-2.5 text-sm rounded-xl transition-all duration-150 {{ request()->routeIs('archives.*') ? 'bg-surface-container-lowest dark:bg-gray-700 text-primary dark:text-gray-100 font-semibold shadow-ambient' : 'text-secondary dark:text-gray-300 hover:bg-surface-container-highest dark:hover:bg-gray-700/50' }}">
                <svg class="w-5 h-5 {{ request()->routeIs('archives.*') ? 'text-blue-600 dark:text-blue-400' : 'text-gray-400 dark:text-gray-500' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z"/></svg>
                Arsip Saya
            </a>

            {{-- Admin Only --}}
            @if(auth()->user()->isAdmin())
            <div class="pt-4 mt-4 border-t border-gray-200 dark:border-gray-700">
                <p class="px-3 mb-2 text-[11px] font-semibold text-gray-400 dark:text-gray-500 uppercase tracking-wider">Admin</p>

                <a href="{{ route('admin.archives') }}" wire:navigate class="flex items-center gap-3 px-3 py-2.5 text-sm rounded-xl transition-all duration-150 {{ request()->routeIs('admin.archives') ? 'bg-blue-50 dark:bg-blue-900/30 text-blue-700 dark:text-blue-400 font-semibold shadow-sm' : 'text-gray-600 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700/50' }}">
                    <svg class="w-5 h-5 {{ request()->routeIs('admin.archives') ? 'text-blue-600 dark:text-blue-400' : 'text-gray-400 dark:text-gray-500' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"/></svg>
                    Semua Arsip
                </a>

                <a href="{{ route('admin.categories') }}" wire:navigate class="flex items-center gap-3 px-3 py-2.5 text-sm rounded-xl transition-all duration-150 {{ request()->routeIs('admin.categories') ? 'bg-blue-50 dark:bg-blue-900/30 text-blue-700 dark:text-blue-400 font-semibold shadow-sm' : 'text-gray-600 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700/50' }}">
                    <svg class="w-5 h-5 {{ request()->routeIs('admin.categories') ? 'text-blue-600 dark:text-blue-400' : 'text-gray-400 dark:text-gray-500' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A2 2 0 013 12V7a4 4 0 014-4z"/></svg>
                    Kategori
                </a>

                <a href="{{ route('admin.users') }}" wire:navigate class="flex items-center gap-3 px-3 py-2.5 text-sm rounded-xl transition-all duration-150 {{ request()->routeIs('admin.users') ? 'bg-blue-50 dark:bg-blue-900/30 text-blue-700 dark:text-blue-400 font-semibold shadow-sm' : 'text-gray-600 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700/50' }}">
                    <svg class="w-5 h-5 {{ request()->routeIs('admin.users') ? 'text-blue-600 dark:text-blue-400' : 'text-gray-400 dark:text-gray-500' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"/></svg>
                    Kelola User
                </a>

                <a href="{{ route('admin.logs') }}" wire:navigate class="flex items-center gap-3 px-3 py-2.5 text-sm rounded-xl transition-all duration-150 {{ request()->routeIs('admin.logs') ? 'bg-blue-50 dark:bg-blue-900/30 text-blue-700 dark:text-blue-400 font-semibold shadow-sm' : 'text-gray-600 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700/50' }}">
                    <svg class="w-5 h-5 {{ request()->routeIs('admin.logs') ? 'text-blue-600 dark:text-blue-400' : 'text-gray-400 dark:text-gray-500' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/></svg>
                    Log Aktivitas
                </a>
            </div>
            @endif
        </nav>

        {{-- User Profile Bottom --}}
        <div class="px-3 py-4 border-t border-gray-200 dark:border-gray-700">
            <a href="{{ route('profile') }}" wire:navigate class="flex items-center gap-3 px-3 py-2.5 rounded-xl hover:bg-gray-100 dark:hover:bg-gray-700/50 transition-all duration-150">
                <div class="w-8 h-8 bg-gradient-to-br from-blue-500 to-purple-500 rounded-lg flex items-center justify-center text-white font-semibold text-xs shadow">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-medium text-gray-900 dark:text-white truncate">{{ auth()->user()->name }}</p>
                    <p class="text-[11px] text-gray-500 dark:text-gray-400 truncate capitalize">{{ auth()->user()->role }}</p>
                </div>
            </a>
        </div>
    </div>
</aside>
