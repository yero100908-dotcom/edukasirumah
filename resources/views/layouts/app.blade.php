<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'RumahCraft — Panduan Praktis Konstruksi, Perawatan Hunian & Sanitasi')</title>
    <meta name="description" content="@yield('meta_description', 'Portal edukasi teknis bangunan, instalasi sanitasi, dan perawatan rumah tangga berbahasa Indonesia dengan standar arsitektur dan konstruksi presisi.')">

    <!-- Tipografi Berkarakter: Lora, Plus Jakarta Sans, Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Lora:ital,wght@0,500;0,600;0,700;1,400;1,500&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">

    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.8/dist/cdn.min.js"></script>

    <!-- Tailwind CSS (Vite or Fallback CDN) -->
    @if(file_exists(public_path('build/manifest.json')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <script src="https://cdn.tailwindcss.com"></script>
        <script>
            tailwind.config = {
                theme: {
                    extend: {
                        colors: {
                            terracotta: '#C2410C',
                            'terracotta-dark': '#9A3412',
                            forest: '#0F4C5C',
                            alabaster: '#FAF9F6',
                            charcoal: '#1E293B',
                        },
                        fontFamily: {
                            editorial: ['Lora', 'Georgia', 'serif'],
                            display: ['Plus Jakarta Sans', 'sans-serif'],
                            sans: ['Inter', 'sans-serif'],
                        }
                    }
                }
            }
        </script>
        <link rel="stylesheet" href="{{ asset('resources/css/app.css') }}">
    @endif

    <style>
        [x-cloak] { display: none !important; }
        body { background-color: #FAF9F6; color: #1E293B; font-family: 'Inter', sans-serif; }
        .font-editorial { font-family: 'Lora', Georgia, serif; }
        .font-display { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
    @stack('styles')
</head>
<body class="bg-[#FAF9F6] text-slate-800 antialiased flex flex-col min-h-screen selection:bg-orange-100 selection:text-orange-900" x-data="{ searchModalOpen: false, mobileMenuOpen: false, toastMessage: '', toastVisible: false, showToast(msg) { this.toastMessage = msg; this.toastVisible = true; setTimeout(() => { this.toastVisible = false }, 3500); } }">

    <!-- Quickbar Pintasan Khusus Staf Admin Terautentikasi -->
    @if(Auth::guard('admin')->check())
        <div class="bg-slate-900 text-slate-300 text-xs py-2 px-4 sm:px-8 border-b border-slate-800">
            <div class="max-w-7xl mx-auto flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                <div class="flex items-center space-x-2">
                    <span class="inline-block w-2 h-2 rounded-full bg-emerald-400"></span>
                    <span>Sesi Admin Aktif: <strong class="text-white">{{ Auth::guard('admin')->user()->name }}</strong> ({{ strtoupper(Auth::guard('admin')->user()->role) }})</span>
                </div>
                <div class="flex items-center space-x-3 text-[11px]">
                    <a href="{{ route('admin.dashboard') }}" class="text-orange-400 hover:text-orange-300 font-semibold flex items-center gap-1">
                        <span>Panel Dashboard Redaksi</span> &rarr;
                    </a>
                    <span class="text-slate-700">|</span>
                    <a href="{{ route('admin.articles.create') }}" class="px-2.5 py-1 bg-[#C2410C] hover:bg-[#9A3412] text-white rounded font-medium transition-colors">
                        + Tulis Panduan Baru
                    </a>
                </div>
            </div>
        </div>
    @endif

    <!-- Top Bar Edisi & Tanggal -->
    <div class="border-b border-slate-200/80 bg-white/70 text-xs text-slate-500 py-1.5 px-4 sm:px-8">
        <div class="max-w-7xl mx-auto flex justify-between items-center tracking-wide">
            <div class="flex items-center space-x-3">
                <span class="inline-block w-2 h-2 rounded-full bg-emerald-600"></span>
                <span class="font-medium text-slate-700">Jurnal & Panduan Terverifikasi</span>
                <span class="text-slate-300">|</span>
                <span class="hidden sm:inline">Edisi Arsitektur & Perawatan Hunian Indonesia</span>
            </div>
            <div class="flex items-center space-x-4 text-[11px] text-slate-500">
                <span>{{ \Carbon\Carbon::now()->locale('id')->isoFormat('dddd, D MMMM Y') }}</span>
                <span class="text-slate-300">|</span>
                <span class="text-slate-600 font-medium">Bebas Iklan & Akses Terbuka</span>
            </div>
        </div>
    </div>

    <!-- Header Minimalis & Berwibawa -->
    <header class="sticky top-0 z-40 bg-white/95 backdrop-blur-md border-b border-slate-200 transition-all shadow-[0_1px_3px_rgba(0,0,0,0.02)]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-20 flex items-center justify-between gap-4">
            
            <!-- Logo Kiri -->
            <div class="flex items-center space-x-3 shrink-0">
                <a href="{{ route('home') }}" class="group flex flex-col">
                    <span class="font-display font-extrabold text-xl sm:text-2xl tracking-tight text-slate-900 group-hover:text-[#C2410C] transition-colors leading-none">
                        RUMAH<span class="text-[#C2410C]">CRAFT</span>
                    </span>
                    <span class="text-[9px] sm:text-[10px] font-semibold uppercase tracking-[0.14em] text-slate-500 mt-1 whitespace-nowrap">
                        EDUKASI KONSTRUKSI &amp; PERAWATAN
                    </span>
                </a>
            </div>

            <!-- Navigasi Utama Tengah (Single-Line, Anti-Wrap, Terstruktur Rapi) -->
            <nav class="hidden lg:flex items-center space-x-1 xl:space-x-2 text-[13px] font-medium text-slate-600">
                <!-- Beranda -->
                <a href="{{ route('home') }}" 
                   class="px-3.5 py-2 rounded-xl transition-all whitespace-nowrap {{ request()->routeIs('home') ? 'text-[#C2410C] font-semibold bg-orange-50/80 border border-orange-200/60 shadow-2xs' : 'hover:text-[#C2410C] hover:bg-slate-50 text-slate-700' }}">
                    Beranda
                </a>

                <!-- Dropdown Kategori Topik -->
                <div class="relative" x-data="{ catOpen: false }" @mouseenter="catOpen = true" @mouseleave="catOpen = false">
                    <button 
                        @click="catOpen = !catOpen" 
                        type="button" 
                        class="px-3.5 py-2 rounded-xl transition-all whitespace-nowrap inline-flex items-center gap-1.5 {{ (request('category') && request()->routeIs('search')) ? 'text-[#C2410C] font-semibold bg-orange-50/80 border border-orange-200/60 shadow-2xs' : 'hover:text-[#C2410C] hover:bg-slate-50 text-slate-700' }}">
                        <span>Kategori Topik</span>
                        <svg class="w-3.5 h-3.5 transition-transform duration-200" :class="catOpen ? 'rotate-180 text-[#C2410C]' : 'text-slate-400'" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>

                    <!-- Menu Dropdown Kategori -->
                    <div 
                        x-show="catOpen" 
                        x-cloak 
                        x-transition:enter="transition ease-out duration-150"
                        x-transition:enter-start="opacity-0 translate-y-1 scale-95"
                        x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                        x-transition:leave="transition ease-in duration-100"
                        x-transition:leave-start="opacity-100 translate-y-0 scale-100"
                        x-transition:leave-end="opacity-0 translate-y-1 scale-95"
                        class="absolute left-0 top-full pt-2 w-80 sm:w-96 z-50">
                        <div class="bg-white border border-slate-200 rounded-2xl shadow-xl overflow-hidden p-3 space-y-1">
                            <div class="px-3 py-1.5 border-b border-slate-100 flex items-center justify-between">
                                <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Kanal Spesialisasi Pembahasan</span>
                                <span class="text-[10px] text-slate-400 font-medium">{{ isset($navCategories) ? $navCategories->count() : 4 }} Kategori</span>
                            </div>

                            <div class="pt-1 space-y-1 max-h-[360px] overflow-y-auto">
                                @forelse($navCategories ?? [] as $navCat)
                                    <a href="{{ route('search', ['category' => $navCat->slug]) }}" class="flex items-start gap-3 p-2.5 rounded-xl hover:bg-orange-50/70 group transition-all">
                                        <div class="w-8 h-8 rounded-lg bg-orange-100 text-[#C2410C] flex items-center justify-center shrink-0 mt-0.5 group-hover:scale-105 group-hover:bg-[#C2410C] group-hover:text-white transition-all shadow-2xs">
                                            {!! $navCat->icon ?? '<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>' !!}
                                        </div>
                                        <div class="min-w-0 flex-1">
                                            <div class="flex items-center justify-between gap-1">
                                                <span class="text-xs font-bold text-slate-800 group-hover:text-[#C2410C] transition-colors truncate">{{ $navCat->name }}</span>
                                                <span class="text-[10px] px-1.5 py-0.2 rounded bg-slate-100 text-slate-600 font-medium shrink-0">{{ $navCat->articles_count }}</span>
                                            </div>
                                            <p class="text-[11px] text-slate-500 leading-snug mt-0.5 line-clamp-1">{{ $navCat->description }}</p>
                                        </div>
                                    </a>
                                @empty
                                    <div class="p-3 text-xs text-slate-400 text-center">Belum ada kategori</div>
                                @endforelse
                            </div>

                            <div class="pt-2 border-t border-slate-100 mt-1">
                                <a href="{{ route('search') }}" class="flex items-center justify-between px-3 py-2 text-xs font-semibold text-[#C2410C] hover:bg-orange-50 rounded-lg transition-colors">
                                    <span>Jelajahi Semua Arsip Panduan</span>
                                    <span>&rarr;</span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Dropdown Pusat Edukasi -->
                <div class="relative" x-data="{ eduOpen: false }" @mouseenter="eduOpen = true" @mouseleave="eduOpen = false">
                    <button
                        @click="eduOpen = !eduOpen"
                        type="button"
                        class="px-3.5 py-2 rounded-xl transition-all whitespace-nowrap inline-flex items-center gap-1.5 {{ request()->routeIs('education.*') && !request()->routeIs('education.troubleshooting') ? 'text-[#C2410C] font-semibold bg-orange-50/80 border border-orange-200/60 shadow-2xs' : 'hover:text-[#C2410C] hover:bg-slate-50 text-slate-700' }}">
                        <span>Pusat Edukasi</span>
                        <svg class="w-3.5 h-3.5 transition-transform duration-200" :class="eduOpen ? 'rotate-180 text-[#C2410C]' : 'text-slate-400'" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>

                    <!-- Menu Dropdown Edukasi -->
                    <div
                        x-show="eduOpen"
                        x-cloak
                        x-transition:enter="transition ease-out duration-150"
                        x-transition:enter-start="opacity-0 translate-y-1 scale-95"
                        x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                        x-transition:leave="transition ease-in duration-100"
                        x-transition:leave-start="opacity-100 translate-y-0 scale-100"
                        x-transition:leave-end="opacity-0 translate-y-1 scale-95"
                        class="absolute left-0 top-full pt-2 w-80 sm:w-96 z-50">
                        <div class="bg-white border border-slate-200 rounded-2xl shadow-xl overflow-hidden p-3 space-y-1">
                            <div class="px-3 py-1.5 border-b border-slate-100 flex items-center justify-between">
                                <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Pusat Rujukan Teknis Terstruktur</span>
                                <span class="text-[10px] text-emerald-600 font-semibold bg-emerald-50 px-2 py-0.5 rounded">Standar SNI</span>
                            </div>

                            <div class="pt-1 space-y-1">
                                <!-- Hub Edukasi -->
                                <a href="{{ route('education.index') }}" class="flex items-start gap-3 p-2.5 rounded-xl hover:bg-orange-50/70 group transition-all">
                                    <div class="w-8 h-8 rounded-lg bg-orange-100 text-[#C2410C] flex items-center justify-center shrink-0 mt-0.5 group-hover:scale-105 group-hover:bg-[#C2410C] group-hover:text-white transition-all">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                                    </div>
                                    <div class="min-w-0 flex-1">
                                        <div class="flex items-center justify-between">
                                            <span class="text-xs font-bold text-slate-800 group-hover:text-[#C2410C] transition-colors">Hub 4 Pilar Edukasi</span>
                                            <span class="text-[10px] text-[#C2410C] font-semibold">Utama</span>
                                        </div>
                                        <p class="text-[11px] text-slate-500 leading-snug mt-0.5">Struktur, Pipa, Finishing &amp; Pemeliharaan Rumah</p>
                                    </div>
                                </a>

                                <!-- Glosarium Istilah Teknis -->
                                <a href="{{ route('education.glossary') }}" class="flex items-start gap-3 p-2.5 rounded-xl hover:bg-blue-50/70 group transition-all">
                                    <div class="w-8 h-8 rounded-lg bg-blue-100 text-blue-700 flex items-center justify-center shrink-0 mt-0.5 group-hover:scale-105 group-hover:bg-blue-600 group-hover:text-white transition-all">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                                    </div>
                                    <div class="min-w-0 flex-1">
                                        <div class="flex items-center justify-between">
                                            <span class="text-xs font-bold text-slate-800 group-hover:text-blue-700 transition-colors">Glosarium Istilah A–Z</span>
                                            <span class="text-[10px] px-1.5 py-0.5 rounded bg-blue-100 text-blue-800 font-medium">Kamus</span>
                                        </div>
                                        <p class="text-[11px] text-slate-500 leading-snug mt-0.5">Kamus istilah teknis konstruksi &amp; arsitektur</p>
                                    </div>
                                </a>

                                <!-- Checklist Perawatan -->
                                <a href="{{ route('education.checklist') }}" class="flex items-start gap-3 p-2.5 rounded-xl hover:bg-emerald-50/70 group transition-all">
                                    <div class="w-8 h-8 rounded-lg bg-emerald-100 text-emerald-700 flex items-center justify-center shrink-0 mt-0.5 group-hover:scale-105 group-hover:bg-emerald-600 group-hover:text-white transition-all">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/></svg>
                                    </div>
                                    <div class="min-w-0 flex-1">
                                        <div class="flex items-center justify-between">
                                            <span class="text-xs font-bold text-slate-800 group-hover:text-emerald-700 transition-colors">Checklist Perawatan Berkala</span>
                                            <span class="text-[10px] px-1.5 py-0.5 rounded bg-emerald-100 text-emerald-800 font-medium">Jadwal</span>
                                        </div>
                                        <p class="text-[11px] text-slate-500 leading-snug mt-0.5">Panduan inspeksi bulanan, tahunan &amp; usia komponen</p>
                                    </div>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Diagnosa Masalah (Direct Highlight Link) -->
                <a href="{{ route('education.troubleshooting') }}" 
                   class="px-3.5 py-2 rounded-xl transition-all whitespace-nowrap inline-flex items-center gap-1.5 {{ request()->routeIs('education.troubleshooting') ? 'text-amber-800 font-semibold bg-amber-50 border border-amber-200/80 shadow-2xs' : 'hover:text-amber-700 hover:bg-amber-50/50 text-slate-700' }}">
                    <span class="w-2 h-2 rounded-full bg-amber-500"></span>
                    <span>Diagnosa Masalah</span>
                </a>

                <!-- Indeks Panduan Lengkap -->
                <a href="{{ route('search') }}" 
                   class="px-3.5 py-2 rounded-xl transition-all whitespace-nowrap {{ (request()->routeIs('search') && !request('category')) ? 'text-[#C2410C] font-semibold bg-orange-50/80 border border-orange-200/60 shadow-2xs' : 'hover:text-[#C2410C] hover:bg-slate-50 text-slate-700' }}">
                    Indeks Panduan
                </a>
            </nav>

            <!-- Kanan: Tombol Pencarian Cepat & Mobile Toggle -->
            <div class="flex items-center space-x-2.5 shrink-0">
                <button 
                    @click="searchModalOpen = true" 
                    type="button" 
                    class="flex items-center space-x-2 px-3 py-2 sm:px-3.5 sm:py-2 bg-slate-50 hover:bg-slate-100 border border-slate-200 rounded-xl text-slate-500 hover:text-slate-800 text-xs transition-all shadow-2xs"
                    title="Cari panduan teknis...">
                    <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                    <span class="hidden sm:inline font-normal text-slate-500">Cari panduan...</span>
                    <kbd class="hidden md:inline-block px-1.5 py-0.5 text-[10px] font-semibold text-slate-400 bg-white border border-slate-200 rounded shadow-2xs font-mono">Ctrl K</kbd>
                </button>

                <!-- Tombol Mobile Menu -->
                <button 
                    @click="mobileMenuOpen = !mobileMenuOpen" 
                    type="button" 
                    class="lg:hidden p-2 rounded-xl text-slate-600 hover:text-slate-900 hover:bg-slate-100 focus:outline-none transition-colors border border-slate-200">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path x-show="!mobileMenuOpen" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                        <path x-show="mobileMenuOpen" x-cloak stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

        </div>

        <!-- Mobile Navigation Menu Dropdown -->
        <div x-show="mobileMenuOpen" x-cloak class="lg:hidden border-t border-slate-200 bg-white px-4 py-5 space-y-4 text-sm shadow-xl max-h-[85vh] overflow-y-auto">
            <!-- Form Pencarian Cepat Mobile -->
            <form action="{{ route('search') }}" method="GET" class="relative">
                <input 
                    type="text" 
                    name="q" 
                    placeholder="Cari solusi masalah bangunan..." 
                    class="w-full pl-9 pr-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-1 focus:ring-[#C2410C]">
                <svg class="w-4 h-4 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
            </form>

            <div class="space-y-4 pt-1 text-slate-700">
                <!-- Nav Utama -->
                <div class="space-y-1 font-medium">
                    <a href="{{ route('home') }}" class="block px-3 py-2 rounded-xl hover:bg-slate-50 {{ request()->routeIs('home') ? 'text-[#C2410C] font-semibold bg-orange-50/70' : '' }}">
                        Beranda
                    </a>
                    <a href="{{ route('education.troubleshooting') }}" class="flex items-center justify-between px-3 py-2 rounded-xl hover:bg-amber-50/70 {{ request()->routeIs('education.troubleshooting') ? 'text-amber-800 font-semibold bg-amber-50' : '' }}">
                        <span class="flex items-center gap-2">
                            <span class="w-2 h-2 rounded-full bg-amber-500"></span>
                            <span>Diagnosa Masalah Rumah</span>
                        </span>
                        <span class="text-[10px] px-1.5 py-0.5 rounded bg-amber-100 text-amber-800 font-semibold">Solusi Cepat</span>
                    </a>
                </div>

                <!-- Kategori Topik -->
                <div class="border-t border-slate-100 pt-3">
                    <span class="block px-3 text-[10px] font-bold uppercase tracking-wider text-slate-400 mb-1.5">Kategori Pembahasan</span>
                    <div class="space-y-1">
                        @foreach($navCategories ?? [] as $navCat)
                            <a href="{{ route('search', ['category' => $navCat->slug]) }}" class="flex items-center justify-between px-3 py-2 rounded-xl text-xs hover:bg-slate-50 {{ request('category') === $navCat->slug ? 'text-[#C2410C] font-semibold bg-orange-50/70' : '' }}">
                                <span class="flex items-center gap-2">
                                    <span class="w-1.5 h-1.5 rounded-full bg-[#C2410C]"></span>
                                    <span>{{ $navCat->name }}</span>
                                </span>
                                <span class="text-[10px] text-slate-400">{{ $navCat->articles_count }}</span>
                            </a>
                        @endforeach
                    </div>
                </div>

                <!-- Pusat Edukasi Teknis -->
                <div class="border-t border-slate-100 pt-3">
                    <span class="block px-3 text-[10px] font-bold uppercase tracking-wider text-slate-400 mb-1.5">Pusat Edukasi &amp; Alat Bantu</span>
                    <div class="space-y-1">
                        <a href="{{ route('education.index') }}" class="block px-3 py-2 rounded-xl text-xs font-semibold text-[#C2410C] hover:bg-orange-50/70 {{ request()->routeIs('education.index') ? 'bg-orange-50' : '' }}">
                            Hub 4 Pilar Edukasi Teknis &rarr;
                        </a>
                        <a href="{{ route('education.glossary') }}" class="block px-3 py-2 rounded-xl text-xs hover:bg-slate-50 {{ request()->routeIs('education.glossary') ? 'text-blue-700 font-semibold bg-blue-50' : '' }}">
                            Glosarium Istilah A–Z
                        </a>
                        <a href="{{ route('education.checklist') }}" class="block px-3 py-2 rounded-xl text-xs hover:bg-slate-50 {{ request()->routeIs('education.checklist') ? 'text-emerald-700 font-semibold bg-emerald-50' : '' }}">
                            Checklist Perawatan Berkala
                        </a>
                    </div>
                </div>

                <div class="pt-2">
                    <a href="{{ route('search') }}" class="block w-full text-center py-2.5 px-4 rounded-xl font-semibold text-xs text-white bg-[#C2410C] hover:bg-[#9A3412] shadow-xs transition-colors">
                        Jelajahi Semua Arsip Panduan
                    </a>
                </div>
            </div>
        </div>
    </header>

    <!-- Konten Utama Halaman -->
    <main class="flex-grow">
        @yield('content')
    </main>

    <!-- Footer Editorial & Berwibawa -->
    <footer class="bg-white border-t border-slate-200 mt-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-8 py-16">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-10">
                
                <!-- Kolom Brand & Nilai -->
                <div class="md:col-span-2 space-y-4">
                    <div class="flex flex-col">
                        <span class="font-display font-extrabold text-2xl tracking-tight text-slate-900">
                            RUMAH<span class="text-[#C2410C]">CRAFT</span>
                        </span>
                        <span class="text-[10px] font-medium uppercase tracking-[0.14em] text-slate-500 mt-0.5">
                            EDUKASI KONSTRUKSI DAN PERAWATAN RUMAH
                        </span>
                    </div>
                    <p class="text-sm text-slate-600 leading-relaxed max-w-md">
                        Pusat referensi dan jurnal teknik konstruksi sipil, metode pemasangan finishing, sistem utilitas pipa sanitasi, serta perawatan rumah tangga mandiri dengan standar keamanan dan ketahanan jangka panjang.
                    </p>
                    <div class="flex items-center space-x-2 text-xs text-slate-500 pt-2">
                        <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                        </svg>
                        <span>Materi disusun & divalidasi oleh praktisi teknik sipil & arsitektur bangunan.</span>
                    </div>
                </div>

                <!-- Direktori Kategori -->
                <div>
                    <h4 class="font-display font-bold text-xs uppercase tracking-wider text-slate-900 mb-4">
                        Kategori Pembahasan
                    </h4>
                    <ul class="space-y-2.5 text-sm text-slate-600">
                        <li>
                            <a href="{{ route('search', ['category' => 'konstruksi-pondasi']) }}" class="hover:text-[#C2410C] transition-colors">
                                Konstruksi & Pondasi
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('search', ['category' => 'keramik-lantai']) }}" class="hover:text-[#C2410C] transition-colors">
                                Keramik & Lantai
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('search', ['category' => 'instalasi-pipa-sanitasi']) }}" class="hover:text-[#C2410C] transition-colors">
                                Instalasi Pipa & Sanitasi
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('search', ['category' => 'perawatan-rumah-tangga']) }}" class="hover:text-[#C2410C] transition-colors">
                                Perawatan Rumah Tangga
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('education.index') }}" class="hover:text-[#C2410C] transition-colors font-semibold text-[#C2410C]">
                                ↗ Pusat Edukasi Teknis
                            </a>
                        </li>
                    </ul>
                </div>

                <!-- Prinsip & Navigasi Cepat -->
                <div>
                    <h4 class="font-display font-bold text-xs uppercase tracking-wider text-slate-900 mb-4">
                        Indeks Panduan
                    </h4>
                    <ul class="space-y-2.5 text-sm text-slate-600">
                        <li><a href="{{ route('search', ['sort' => 'terpopuler']) }}" class="hover:text-[#C2410C] transition-colors">Panduan Terpopuler</a></li>
                        <li><a href="{{ route('search') }}" class="hover:text-[#C2410C] transition-colors">Pencarian Lengkap</a></li>
                        <li><a href="{{ route('search', ['tag' => 'anti-mampet']) }}" class="hover:text-[#C2410C] transition-colors">Topik Anti Mampet</a></li>
                        <li><a href="{{ route('search', ['tag' => 'pondasi-kokoh']) }}" class="hover:text-[#C2410C] transition-colors">Topik Pondasi Kokoh</a></li>
                        <li><a href="{{ route('education.troubleshooting') }}" class="hover:text-[#C2410C] transition-colors">Diagnosa Masalah Rumah</a></li>
                        <li><a href="{{ route('education.glossary') }}" class="hover:text-[#C2410C] transition-colors">Glosarium Teknis A–Z</a></li>
                        <li><a href="{{ route('education.checklist') }}" class="hover:text-[#C2410C] transition-colors">Checklist Perawatan</a></li>
                    </ul>
                </div>

            </div>
        </div>

        <!-- Bar Navigasi Media Siber & Regulasi (Sesuai Standar Jaringan Media Nasional) -->
        <div class="bg-slate-950 text-slate-300 border-t border-slate-800">
            <div class="max-w-7xl mx-auto px-4 sm:px-8 py-8">
                <!-- Row 1: Navigasi Halaman Utama Media -->
                <div class="flex flex-wrap items-center justify-center gap-x-6 sm:gap-x-8 gap-y-3 text-xs sm:text-sm font-display font-medium text-slate-300 mb-6">
                    <a href="{{ route('pages.about') }}" class="hover:text-white transition-colors py-1">
                        About Us
                    </a>
                    <a href="{{ route('pages.advertise') }}" class="hover:text-white transition-colors py-1">
                        Advertise
                    </a>
                    <a href="{{ route('pages.terms') }}" class="hover:text-white transition-colors py-1">
                        Ketentuan Penggunaan
                    </a>
                    <a href="{{ route('pages.privacy') }}" class="hover:text-white transition-colors py-1">
                        Kebijakan Data Pribadi
                    </a>
                    <a href="{{ route('pages.cyber_guidelines') }}" class="hover:text-white transition-colors py-1">
                        Pedoman Media Siber
                    </a>
                    <a href="{{ route('pages.career') }}" class="hover:text-white transition-colors py-1">
                        Career
                    </a>
                    <a href="{{ route('pages.contact') }}" class="hover:text-white transition-colors py-1">
                        Contact Us
                    </a>
                </div>

                <!-- Divider Halus -->
                <div class="w-full border-t border-slate-800/80 my-5"></div>

                <!-- Row 2: Copyright & Akses Privacy Policy & Panel Redaksi -->
                <div class="flex flex-col md:flex-row items-center justify-between text-xs text-slate-400 gap-4 text-center md:text-left">
                    <p class="leading-relaxed">
                        Copyright &copy; {{ date('Y') }} <strong class="text-slate-200">RUMAHCRAFT</strong> (Edukasi Konstruksi & Perawatan Rumah). All Rights Reserved.
                    </p>
                    <div class="flex flex-wrap items-center justify-center gap-x-4 gap-y-2 text-xs text-slate-400">
                        <a href="{{ route('pages.privacy') }}" class="hover:text-white text-slate-300 transition-colors font-medium">
                            Privacy Policy
                        </a>
                        <span class="text-slate-600 hidden sm:inline">&bull;</span>
                        <a href="{{ route('pages.terms') }}" class="hover:text-white transition-colors">
                            Syarat Layanan
                        </a>
                        <span class="text-slate-600 hidden sm:inline">&bull;</span>
                        <span class="text-slate-500">Terbuka untuk Publik</span>
                        <span class="text-slate-600 hidden sm:inline">&bull;</span>
                        <a href="{{ route('admin.login') }}" class="hover:text-white text-slate-400 transition-colors" title="Akses Tim Redaksi">
                            Panel Redaksi
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <!-- Search Modal (Alpine.js) -->
    <div 
        x-show="searchModalOpen" 
        x-cloak 
        @keydown.window.escape="searchModalOpen = false"
        @keydown.window.ctrl.k.prevent="searchModalOpen = true"
        @keydown.window.cmd.k.prevent="searchModalOpen = true"
        class="fixed inset-0 z-50 overflow-y-auto"
        role="dialog" 
        aria-modal="true">
        
        <div class="min-h-screen px-4 text-center flex items-start justify-center pt-20 sm:pt-28">
            <!-- Backdrop -->
            <div 
                x-show="searchModalOpen" 
                x-transition:enter="ease-out duration-200"
                x-transition:enter-start="opacity-0"
                x-transition:enter-end="opacity-100"
                x-transition:leave="ease-in duration-150"
                x-transition:leave-start="opacity-100"
                x-transition:leave-end="opacity-0"
                @click="searchModalOpen = false"
                class="fixed inset-0 bg-slate-900/40 backdrop-blur-xs transition-opacity"></div>

            <!-- Dialog Modal Box -->
            <div 
                x-show="searchModalOpen"
                x-transition:enter="ease-out duration-200"
                x-transition:enter-start="opacity-0 scale-95"
                x-transition:enter-end="opacity-100 scale-100"
                x-transition:leave="ease-in duration-150"
                x-transition:leave-start="opacity-100 scale-100"
                x-transition:leave-end="opacity-0 scale-95"
                class="relative bg-white rounded-xl max-w-2xl w-full text-left overflow-hidden shadow-2xl border border-slate-200 z-10">
                
                <form action="{{ route('search') }}" method="GET" class="p-4 sm:p-6 border-b border-slate-100">
                    <div class="relative flex items-center">
                        <svg class="w-5 h-5 text-slate-400 absolute left-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                        <input 
                            type="text" 
                            name="q" 
                            placeholder="Cari topik masalah (cth: pipa mampet, pondasi batu kali, popping keramik)..." 
                            class="w-full pl-11 pr-12 py-3 bg-slate-50 border border-slate-200 rounded-lg text-slate-800 placeholder-slate-400 text-sm focus:outline-none focus:ring-2 focus:ring-[#C2410C]/20 focus:border-[#C2410C]"
                            autofocus>
                        <button type="submit" class="absolute right-2 px-3 py-1.5 bg-[#C2410C] text-white text-xs font-semibold rounded-md hover:bg-[#9A3412] transition-colors">
                            Cari
                        </button>
                    </div>
                </form>

                <!-- Saran Topik Cepat -->
                <div class="p-4 sm:p-6 bg-slate-50/70 text-xs text-slate-600">
                    <span class="font-semibold text-slate-700 block mb-2">Topik Masalah Sering Dicari:</span>
                    <div class="flex flex-wrap gap-1.5">
                        <a href="{{ route('search', ['tag' => 'anti-mampet']) }}" class="px-2.5 py-1 bg-white border border-slate-200 rounded-md hover:border-[#C2410C] hover:text-[#C2410C] transition-colors">
                            Anti Mampet
                        </a>
                        <a href="{{ route('search', ['tag' => 'keramik-kopong']) }}" class="px-2.5 py-1 bg-white border border-slate-200 rounded-md hover:border-[#C2410C] hover:text-[#C2410C] transition-colors">
                            Keramik Kopong
                        </a>
                        <a href="{{ route('search', ['tag' => 'pondasi-kokoh']) }}" class="px-2.5 py-1 bg-white border border-slate-200 rounded-md hover:border-[#C2410C] hover:text-[#C2410C] transition-colors">
                            Pondasi Kokoh
                        </a>
                        <a href="{{ route('search', ['tag' => 'grease-trap']) }}" class="px-2.5 py-1 bg-white border border-slate-200 rounded-md hover:border-[#C2410C] hover:text-[#C2410C] transition-colors">
                            Grease Trap
                        </a>
                        <a href="{{ route('search', ['tag' => 'kemiringan-pipa']) }}" class="px-2.5 py-1 bg-white border border-slate-200 rounded-md hover:border-[#C2410C] hover:text-[#C2410C] transition-colors">
                            Kemiringan Pipa
                        </a>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <!-- Toast Notification (Alpine.js) -->
    <div 
        x-show="toastVisible" 
        x-cloak
        x-transition:enter="ease-out duration-300"
        x-transition:enter-start="opacity-0 translate-y-4"
        x-transition:enter-end="opacity-100 translate-y-0"
        x-transition:leave="ease-in duration-200"
        x-transition:leave-start="opacity-100 translate-y-0"
        x-transition:leave-end="opacity-0 translate-y-4"
        class="fixed bottom-6 right-6 z-50 bg-slate-900 text-white px-5 py-3 rounded-lg shadow-xl text-sm flex items-center space-x-3 border border-slate-800">
        <svg class="w-5 h-5 text-emerald-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
        </svg>
        <span x-text="toastMessage"></span>
    </div>

    @stack('scripts')
</body>
</html>

