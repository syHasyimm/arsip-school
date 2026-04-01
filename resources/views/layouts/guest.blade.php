<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'E-Arsip SDN 001 Kepenuhan') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased text-gray-900 bg-gray-50 flex min-h-screen selection:bg-blue-500 selection:text-white">

        {{-- Left side: Branding / Illustration (Hidden on Mobile) --}}
        <div class="hidden lg:flex lg:w-1/2 relative bg-gradient-to-br from-blue-600 via-indigo-700 to-purple-800 overflow-hidden items-center justify-center">
            <!-- Decorative circles -->
            <div class="absolute top-0 left-0 w-full h-full overflow-hidden opacity-20 pointer-events-none">
                <div class="absolute -top-[20%] -left-[10%] w-[70%] h-[70%] rounded-full bg-white blur-[100px]"></div>
                <div class="absolute bottom-[10%] -right-[20%] w-[60%] h-[60%] rounded-full bg-blue-400 blur-[80px]"></div>
            </div>

            <!-- Content -->
            <div class="relative z-10 p-12 text-white max-w-xl">
                <div class="w-20 h-20 bg-white/10 backdrop-blur-sm shadow-xl rounded-2xl flex items-center justify-center mb-10 border border-white/20">
                    <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"></path></svg>
                </div>
                <h1 class="text-4xl md:text-5xl font-bold tracking-tight mb-6 leading-tight">
                    Sistem Arsip Digital<br>Guru SDN 001
                </h1>
                <p class="text-lg text-blue-100 font-medium leading-relaxed mb-8">
                    Platform penyimpanan dan pengelolaan dokumen portofolio guru yang aman, modern, dan terintegrasi dengan validasi QR Code.
                </p>

                <div class="flex items-center gap-4 text-sm font-medium text-blue-200 bg-white/5 backdrop-blur-md px-6 py-3 rounded-full border border-white/10">
                    <svg class="w-5 h-5 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    Aman & Terenkripsi
                </div>
            </div>
        </div>

        {{-- Right side: Form (Full width on Mobile) --}}
        <div class="flex-1 flex flex-col justify-center py-12 px-4 sm:px-6 lg:flex-none lg:px-20 xl:px-24 bg-white relative">

            <!-- Mobile Only Header -->
            <div class="lg:hidden absolute top-6 left-6 flex items-center gap-3">
                <div class="w-10 h-10 bg-gradient-to-br from-blue-600 to-indigo-600 rounded-xl flex items-center justify-center shadow-md">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"></path></svg>
                </div>
                <span class="font-bold text-gray-900 tracking-wide text-lg">E-Arsip 001</span>
            </div>

            <div class="mx-auto w-full max-w-sm lg:w-96 mt-12 lg:mt-0">
                {{ $slot }}
            </div>
            
            <div class="absolute bottom-6 w-full text-center left-0 lg:text-left lg:left-20 text-xs text-gray-500 font-medium">
                &copy; {{ date('Y') }} E-Arsip Digital SDN 001 Kepenuhan.
            </div>
        </div>

    </body>
</html>
