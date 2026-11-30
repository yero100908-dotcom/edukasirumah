@extends('layouts.app')

@section('title', 'Pusat & Direktori Edukasi Konstruksi Hunian — RumahCraft')
@section('meta_description', 'Direktori edukasi teknis bangunan terstruktur: struktur pondasi, instalasi pipa & drainase, finishing keramik, serta perawatan rutin rumah tangga.')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-8 py-8 sm:py-12 space-y-12">

    <!-- BREADCRUMB -->
    <nav class="flex items-center space-x-2 text-xs text-slate-500 font-medium">
        <a href="{{ route('home') }}" class="hover:text-[#C2410C] transition-colors">Beranda</a>
        <span class="text-slate-300">/</span>
        <span class="text-slate-800 font-semibold">Pusat Edukasi</span>
    </nav>

    <!-- HEADER EDITORIAL DIREKTORI EDUKASI -->
    <header class="bg-white border border-slate-200 rounded-2xl p-6 sm:p-10 shadow-xs relative overflow-hidden">
        <div class="max-w-3xl space-y-3 relative z-10">
            <div class="inline-flex items-center space-x-2 px-3 py-1 rounded-md bg-orange-50 border border-orange-200/60 text-[#C2410C] text-xs font-bold uppercase tracking-wider">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                </svg>
                <span>Direktori Kurikulum Teknis Hunian</span>
            </div>

            <h1 class="font-editorial text-3xl sm:text-4xl font-bold text-slate-900 leading-tight">
                Standar Pengetahuan Praktis Konstruksi &amp; Perawatan Rumah
            </h1>

            <p class="text-slate-600 text-sm sm:text-base leading-relaxed font-sans">
                Navigasi terstruktur panduan teknis yang disusun berdasarkan prinsip mekanika teknik, standar SNI bangunan gedung, serta metode pengerjaan teruji di lapangan. Tanpa jargon rumit, bebas iklan, dan mudah dipraktikkan langsung oleh pemilik rumah maupun pelaksana lapangan.
            </p>
        </div>

        <!-- Watermark Grafis Halus -->
        <div class="absolute -right-8 -bottom-10 opacity-5 pointer-events-none select-none hidden lg:block">
            <svg class="w-80 h-80 text-slate-900" fill="currentColor" viewBox="0 0 24 24">
                <path d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
            </svg>
        </div>
    </header>

    <!-- 4 PILAR UTAMA EDUKASI (GRID 2x2 YANG KOKOH & BERWIBAWA) -->
    <section class="space-y-6">
        <div class="flex items-center justify-between border-b border-slate-200 pb-3">
            <div>
                <h2 class="font-display font-extrabold text-base uppercase tracking-wider text-slate-900">
                    4 Pilar Spesialisasi Pembahasan
                </h2>
                <p class="text-xs text-slate-500 mt-0.5">Pilih bidang spesifikasi teknis untuk menjelajahi parameter dan panduan lengkap</p>
            </div>
            <a href="{{ route('search') }}" class="text-xs font-semibold text-[#C2410C] hover:underline hidden sm:inline-block">
                Lihat Seluruh Indeks Panduan &rarr;
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 sm:gap-8">
            @foreach($pillars as $p)
                <article class="bg-white border border-slate-200/90 rounded-2xl p-6 sm:p-7 hover:border-slate-300 transition-all shadow-2xs group flex flex-col justify-between relative overflow-hidden">
                    <div class="space-y-4">
                        
                        <div class="flex items-center justify-between">
                            <span class="px-2.5 py-1 text-[10px] font-bold uppercase tracking-wider rounded-md border" style="background-color: {{ $p['color'] }}15; color: {{ $p['color'] }}; border-color: {{ $p['color'] }}30;">
                                {{ $p['badge'] }}
                            </span>
                            <span class="text-xs font-mono font-bold text-slate-500">
                                {{ $p['articles_count'] }} Panduan Tersedia
                            </span>
                        </div>

                        <div>
                            <h3 class="font-editorial text-2xl font-bold text-slate-900 group-hover:text-[#C2410C] transition-colors leading-snug">
                                <a href="{{ route('education.category', $p['slug']) }}">
                                    {{ $p['title'] }}
                                </a>
                            </h3>
                            <span class="text-xs font-semibold text-slate-500 block mt-1">
                                {{ $p['tagline'] }}
                            </span>
                        </div>

                        <p class="text-slate-600 text-xs sm:text-sm leading-relaxed">
                            {{ $p['description'] }}
                        </p>

                        <!-- Sub-topik Pembahasan Kunci -->
                        <div class="pt-3 border-t border-slate-100 space-y-2">
                            <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider block">
                                Topik Inti yang Dipelajari:
                            </span>
                            <div class="flex flex-wrap gap-1.5">
                                @foreach($p['subtopics'] as $sub)
                                    <span class="px-2.5 py-1 bg-slate-50 border border-slate-200/80 rounded-md text-[11px] text-slate-700 font-medium">
                                        {{ $sub }}
                                    </span>
                                @endforeach
                            </div>
                        </div>

                    </div>

                    <div class="pt-6 mt-6 border-t border-slate-100 flex items-center justify-between">
                        <a href="{{ route('education.category', $p['slug']) }}" class="inline-flex items-center space-x-2 text-xs font-bold text-[#C2410C] hover:text-[#9A3412] transition-colors">
                            <span>Buka Direktori {{ $p['title'] }}</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                            </svg>
                        </a>
                        <span class="text-[11px] text-slate-400">Verifikasi Lapangan &amp; SNI</span>
                    </div>
                </article>
            @endforeach
        </div>
    </section>

    <!-- 3 RUBRIK PRAKTIS EKSKLUSIF (PANDUAN MASALAH, GLOSARIUM, CHECKLIST) -->
    <section class="bg-slate-900 text-white rounded-2xl p-6 sm:p-10 space-y-8">
        <div class="max-w-3xl space-y-2">
            <span class="text-xs font-bold uppercase tracking-widest text-orange-400">Perangkat Bantu &amp; Diagnosa Lapangan</span>
            <h2 class="font-editorial text-2xl sm:text-3xl font-bold">
                Solusi Cepat Kendala Hunian &amp; Pemahaman Istilah Konstruksi
            </h2>
            <p class="text-slate-300 text-xs sm:text-sm leading-relaxed">
                Manfaatkan matriks pemecahan masalah rumah tangga, kamus istilah sipil-arsitektur, dan checklist berkala untuk menghemat biaya perbaikan hingga puluhan juta rupiah.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
            <!-- 1. Panduan Masalah / Troubleshooting -->
            <a href="{{ route('education.troubleshooting') }}" class="group p-5 bg-slate-800/80 hover:bg-slate-800 border border-slate-700 rounded-xl transition-all flex flex-col justify-between space-y-4 shadow-sm">
                <div class="space-y-2.5">
                    <div class="w-10 h-10 rounded-lg bg-orange-500/20 text-orange-400 flex items-center justify-center font-bold">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                        </svg>
                    </div>
                    <h3 class="font-display font-bold text-base text-white group-hover:text-orange-400 transition-colors">
                        Pusat Diagnosa Masalah Rumah
                    </h3>
                    <p class="text-xs text-slate-300 leading-relaxed">
                        Gejala klinis, akar penyebab teknis, pertolongan darurat, dan solusi permanen untuk dinding retak, pipa mampet, keramik popping, dan dak rembes.
                    </p>
                </div>
                <span class="text-xs font-bold text-orange-400 inline-flex items-center gap-1 group-hover:underline">
                    Buka Matriks Masalah &rarr;
                </span>
            </a>

            <!-- 2. Glosarium Istilah Teknis -->
            <a href="{{ route('education.glossary') }}" class="group p-5 bg-slate-800/80 hover:bg-slate-800 border border-slate-700 rounded-xl transition-all flex flex-col justify-between space-y-4 shadow-sm">
                <div class="space-y-2.5">
                    <div class="w-10 h-10 rounded-lg bg-emerald-500/20 text-emerald-400 flex items-center justify-center font-bold">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                        </svg>
                    </div>
                    <h3 class="font-display font-bold text-base text-white group-hover:text-emerald-400 transition-colors">
                        Glosarium Istilah Konstruksi (A-Z)
                    </h3>
                    <p class="text-xs text-slate-300 leading-relaxed">
                        Kamus istilah sipil dan sanitasi dalam bahasa awam yang jelas: Sloof, Transram, Bekisting, P-Trap, Vent Pipe, Popping, Grease Trap, Waterpass, dll.
                    </p>
                </div>
                <span class="text-xs font-bold text-emerald-400 inline-flex items-center gap-1 group-hover:underline">
                    Cari Istilah Teknis &rarr;
                </span>
            </a>

            <!-- 3. Checklist Perawatan Berkala -->
            <a href="{{ route('education.checklist') }}" class="group p-5 bg-slate-800/80 hover:bg-slate-800 border border-slate-700 rounded-xl transition-all flex flex-col justify-between space-y-4 shadow-sm">
                <div class="space-y-2.5">
                    <div class="w-10 h-10 rounded-lg bg-orange-500/20 text-orange-400 flex items-center justify-center font-bold">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
                        </svg>
                    </div>
                    <h3 class="font-display font-bold text-base text-white group-hover:text-orange-400 transition-colors">
                        Checklist Perawatan Rutin &amp; Umur Pakai
                    </h3>
                    <p class="text-xs text-slate-300 leading-relaxed">
                        Jadwal inspeksi bulanan, 6 bulanan, tahunan yang dapat dicentang langsung, plus tabel estimasi umur pakai komponen rumah (pipa, seal, waterproofing).
                    </p>
                </div>
                <span class="text-xs font-bold text-orange-400 inline-flex items-center gap-1 group-hover:underline">
                    Buka Checklist Perawatan &rarr;
                </span>
            </a>
        </div>
    </section>

    <!-- PANDUAN TERPOPULER LINTAS EDUKASI -->
    <section class="space-y-6">
        <div class="flex items-center justify-between border-b border-slate-200 pb-3">
            <div>
                <h2 class="font-display font-extrabold text-base uppercase tracking-wider text-slate-900">
                    Panduan Paling Sering Dipelajari di Lapangan
                </h2>
                <p class="text-xs text-slate-500 mt-0.5">Materi edukasi dengan tingkat implementasi dan pencarian tertinggi</p>
            </div>
            <a href="{{ route('search', ['sort' => 'terpopuler']) }}" class="text-xs font-semibold text-[#C2410C] hover:underline">
                Urutkan Berdasarkan Pembaca &rarr;
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 sm:gap-8">
            @foreach($featuredGuides as $art)
                <article class="bg-white border border-slate-200/90 rounded-2xl overflow-hidden hover:border-slate-300 transition-all flex flex-col justify-between group shadow-2xs">
                    <div>
                        <!-- Header Thumbnail Proporsional -->
                        <a href="{{ route('articles.show', $art->slug) }}" class="relative aspect-video w-full overflow-hidden bg-slate-900 block group-hover:opacity-95">
                            <img 
                                src="{{ $art->thumbnail_url }}" 
                                alt="{{ $art->thumbnail_alt }}" 
                                loading="lazy"
                                onerror="this.onerror=null;this.src='{{ asset('images/dummy/default-architecture.svg') }}';"
                                class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                            
                            <div class="absolute top-3 left-3">
                                <span class="px-2.5 py-1 bg-slate-900/85 backdrop-blur-xs text-white text-[10px] font-bold uppercase tracking-wider rounded-md">
                                    {{ $art->category->name }}
                                </span>
                            </div>

                            <div class="absolute bottom-2.5 right-2.5">
                                <span class="px-2 py-0.5 bg-black/60 backdrop-blur-xs text-white/90 text-[10px] font-mono rounded">
                                    {{ $art->reading_time }} mnt baca
                                </span>
                            </div>
                        </a>

                        <div class="p-5 sm:p-6 space-y-2.5">
                            <h3 class="font-editorial font-bold text-base sm:text-lg text-slate-900 group-hover:text-[#C2410C] transition-colors leading-snug line-clamp-2">
                                <a href="{{ route('articles.show', $art->slug) }}" title="{{ $art->title }}">
                                    {{ $art->title }}
                                </a>
                            </h3>

                            <p class="text-slate-600 text-xs sm:text-sm leading-relaxed font-sans line-clamp-3">
                                {{ $art->excerpt }}
                            </p>
                        </div>
                    </div>

                    <div class="px-5 sm:px-6 py-3.5 bg-slate-50/80 border-t border-slate-100 flex items-center justify-between text-xs text-slate-500">
                        <div class="flex flex-wrap gap-1">
                            @foreach($art->tags->take(2) as $t)
                                <span class="px-2 py-0.5 rounded bg-white border border-slate-200 text-[10px] text-slate-600">
                                    #{{ $t->name }}
                                </span>
                            @endforeach
                        </div>
                        <span class="text-[11px] text-slate-400 font-mono">
                            {{ number_format($art->views_count, 0, ',', '.') }} baca
                        </span>
                    </div>
                </article>
            @endforeach
        </div>
    </section>

</div>
@endsection
