@extends('layouts.app')

@section('title', $curation['pillar_name'] . ' — Standar Teknis & Direktori Edukasi RumahCraft')
@section('meta_description', Str::limit($curation['summary'], 155))

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-8 py-8 sm:py-12 space-y-12">

    <!-- BREADCRUMB -->
    <nav class="flex items-center space-x-2 text-xs text-slate-500 font-medium">
        <a href="{{ route('home') }}" class="hover:text-[#C2410C] transition-colors">Beranda</a>
        <span class="text-slate-300">/</span>
        <a href="{{ route('education.index') }}" class="hover:text-[#C2410C] transition-colors">Pusat Edukasi</a>
        <span class="text-slate-300">/</span>
        <span class="text-slate-800 font-semibold">{{ $curation['pillar_name'] }}</span>
    </nav>

    <!-- HEADER EDITORIAL SPESIALISASI -->
    <header class="bg-white border border-slate-200 rounded-2xl p-6 sm:p-10 shadow-xs space-y-6">
        <div class="flex flex-col lg:flex-row lg:items-start justify-between gap-6">
            <div class="max-w-3xl space-y-3">
                <div class="inline-flex items-center space-x-2 px-3 py-1 rounded-md bg-orange-50 border border-orange-200/60 text-[#C2410C] text-xs font-bold uppercase tracking-wider">
                    <span class="w-2 h-2 rounded-full bg-[#C2410C]"></span>
                    <span>Bidang Spesialisasi Konstruksi</span>
                </div>

                <h1 class="font-editorial text-3xl sm:text-4xl lg:text-[2.65rem] font-bold text-slate-900 leading-tight">
                    {{ $curation['pillar_name'] }}
                </h1>
                
                <p class="text-base sm:text-lg font-editorial italic text-slate-700">
                    "{{ $curation['hero_subtitle'] }}"
                </p>

                <p class="text-slate-600 text-sm sm:text-base leading-relaxed font-sans pt-1">
                    {{ $curation['summary'] }}
                </p>
            </div>

            <div class="lg:w-72 bg-slate-50 border border-slate-200/90 rounded-xl p-5 space-y-3 shrink-0 text-xs">
                <span class="font-display font-bold uppercase tracking-wider text-slate-900 block text-[11px] pb-2 border-b border-slate-200">
                    Statistik &amp; Status Pilar
                </span>
                <div class="flex items-center justify-between text-slate-600">
                    <span>Panduan Terpublikasi</span>
                    <strong class="text-slate-900 font-mono">{{ $category->articles()->published()->count() }} Dokumen</strong>
                </div>
                <div class="flex items-center justify-between text-slate-600">
                    <span>Akurasi Acuan</span>
                    <strong class="text-emerald-700 font-semibold">Standar SNI</strong>
                </div>
                <div class="flex items-center justify-between text-slate-600">
                    <span>Akses Pembaca</span>
                    <strong class="text-[#C2410C]">Bebas Biaya</strong>
                </div>
                <div class="pt-2">
                    <a href="#daftar-panduan" class="w-full block text-center py-2 bg-slate-900 hover:bg-slate-800 text-white font-semibold rounded-lg transition-colors">
                        Jelajahi Panduan Lapangan &darr;
                    </a>
                </div>
            </div>
        </div>

        <!-- Tombol Navigasi Pintasan Cepat Dalam Halaman -->
        <div class="pt-4 border-t border-slate-100 flex flex-wrap gap-2 text-xs">
            <a href="#standar-teknis" class="px-3 py-1.5 bg-slate-100 hover:bg-orange-50 hover:text-[#C2410C] rounded-lg text-slate-700 font-medium transition-colors">
                &bull; Parameter Angka &amp; SNI
            </a>
            <a href="#checklist-inspeksi" class="px-3 py-1.5 bg-slate-100 hover:bg-orange-50 hover:text-[#C2410C] rounded-lg text-slate-700 font-medium transition-colors">
                &bull; Checklist Inspeksi Lapangan
            </a>
            <a href="#kegagalan-umum" class="px-3 py-1.5 bg-slate-100 hover:bg-orange-50 hover:text-[#C2410C] rounded-lg text-slate-700 font-medium transition-colors">
                &bull; Kasus Rusak Paling Sering
            </a>
            <a href="#daftar-panduan" class="px-3 py-1.5 bg-slate-100 hover:bg-orange-50 hover:text-[#C2410C] rounded-lg text-slate-700 font-medium transition-colors">
                &bull; Seluruh Artikel Panduan ({{ $articles->total() }})
            </a>
        </div>
    </header>

    <!-- SEKSI 1: PARAMETER & STANDAR TEKNIS KUNCI (BENCHMARK) -->
    <section id="standar-teknis" class="space-y-4">
        <div class="flex items-center space-x-2 border-b border-slate-200 pb-2.5">
            <span class="w-2.5 h-2.5 rounded-xs bg-[#C2410C]"></span>
            <h2 class="font-display font-extrabold text-sm sm:text-base uppercase tracking-wider text-slate-900">
                Standar Teknis Kunci (Quick Reference Benchmark)
            </h2>
        </div>
        <p class="text-xs text-slate-500">Angka acuan dan formula baku yang wajib dijadikan pegangan mandor maupun pemilik rumah</p>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 pt-2">
            @foreach($curation['standards'] as $std)
                <div class="bg-white border border-slate-200/90 rounded-xl p-5 space-y-2 shadow-2xs">
                    <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider block">
                        {{ $std['parameter'] }}
                    </span>
                    <div class="text-xl sm:text-2xl font-editorial font-bold text-[#C2410C]">
                        {{ $std['value'] }}
                    </div>
                    <p class="text-xs text-slate-600 leading-relaxed font-sans pt-1 border-t border-slate-100">
                        {{ $std['note'] }}
                    </p>
                </div>
            @endforeach
        </div>
    </section>

    <!-- SEKSI 2: CHECKLIST INSPEKSI PRAKTIS DI LAPANGAN (INTERAKTIF DENGAN ALPINE.JS) -->
    <section id="checklist-inspeksi" class="bg-white border border-slate-200 rounded-2xl p-6 sm:p-8 shadow-xs space-y-6" x-data="{ checkedItems: [] }">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-slate-100 pb-4">
            <div>
                <div class="inline-flex items-center space-x-1.5 text-emerald-700 text-xs font-bold uppercase tracking-wider mb-1">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <span>Audit Pengawasan Tukang Mandiri</span>
                </div>
                <h2 class="font-editorial text-2xl font-bold text-slate-900">
                    Checklist Kualitas Mutu Kerja Lapangan
                </h2>
                <p class="text-xs text-slate-500">Centang poin berikut saat meninjau proses pengerjaan di rumah Anda</p>
            </div>
            
            <!-- Indikator Progres -->
            <div class="bg-slate-50 border border-slate-200 px-4 py-2 rounded-xl text-xs font-semibold text-slate-700 shrink-0 flex items-center gap-2">
                <span>Terverifikasi:</span>
                <span class="font-mono text-[#C2410C] font-bold" x-text="checkedItems.length + ' / {{ count($curation['checklists']) }}'"></span>
            </div>
        </div>

        <div class="space-y-3">
            @foreach($curation['checklists'] as $idx => $chk)
                <label class="p-3.5 sm:p-4 rounded-xl border border-slate-200/80 hover:border-orange-200 hover:bg-orange-50/20 transition-all flex items-start space-x-3.5 cursor-pointer select-none">
                    <input 
                        type="checkbox" 
                        value="{{ $idx }}" 
                        x-model="checkedItems"
                        class="mt-1 w-4 h-4 rounded text-[#C2410C] focus:ring-[#C2410C] border-slate-300">
                    <div class="flex-1 text-xs sm:text-sm text-slate-700 leading-relaxed font-sans">
                        <strong class="text-slate-900 font-semibold block text-[11px] uppercase tracking-wider text-slate-400 mb-0.5">Poin Inspeksi 0{{ $idx + 1 }}</strong>
                        {{ $chk }}
                    </div>
                </label>
            @endforeach
        </div>

        <div class="p-3.5 bg-orange-50/70 border border-orange-200/60 rounded-xl text-xs text-slate-700 flex items-start gap-2.5">
            <svg class="w-4 h-4 text-[#C2410C] shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            <span>
                <strong>Catatan Pengawasan:</strong> Bila ada salah satu poin di atas yang dilanggar tukang, minta perbaikan segera sebelum dilakukan pengecoran atau penutupan keramik. Memperbaiki saat masih terbuka menghemat 90% waktu dan biaya dibandingkan membongkar ulang.
            </span>
        </div>
    </section>

    <!-- SEKSI 3: KASUS KEGAGALAN PALING SERING TERJADI (COMMON FAILURES) -->
    <section id="kegagalan-umum" class="space-y-4">
        <div class="flex items-center justify-between border-b border-slate-200 pb-2.5">
            <div class="flex items-center space-x-2">
                <span class="w-2.5 h-2.5 rounded-xs bg-rose-600"></span>
                <h2 class="font-display font-extrabold text-sm sm:text-base uppercase tracking-wider text-slate-900">
                    Kasus &amp; Masalah yang Paling Sering Terjadi
                </h2>
            </div>
            <a href="{{ route('education.troubleshooting') }}" class="text-xs font-semibold text-[#C2410C] hover:underline">
                Buka Seluruh Matriks Masalah &rarr;
            </a>
        </div>
        <p class="text-xs text-slate-500">Kenali gejala awal sebelum berkembang menjadi kerusakan struktural yang berbiaya mahal</p>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-5 pt-2">
            @foreach($curation['common_failures'] as $cf)
                <div class="bg-white border border-slate-200 rounded-xl p-5 space-y-3 shadow-2xs flex flex-col justify-between">
                    <div class="space-y-2">
                        <div class="flex items-center justify-between">
                            <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider {{ $cf['urgency'] === 'Kritis' ? 'bg-rose-50 text-rose-700 border border-rose-200' : 'bg-amber-50 text-amber-700 border border-amber-200' }}">
                                Urgensi {{ $cf['urgency'] }}
                            </span>
                        </div>
                        <h3 class="font-editorial font-bold text-base text-slate-900 leading-snug">
                            {{ $cf['issue'] }}
                        </h3>
                        <p class="text-xs text-slate-600 leading-relaxed font-sans">
                            <strong class="text-slate-800">Akar Masalah:</strong> {{ $cf['cause'] }}
                        </p>
                    </div>

                    <div class="pt-3 border-t border-slate-100">
                        <a href="{{ route('education.troubleshooting') }}" class="text-xs font-bold text-[#C2410C] hover:underline inline-flex items-center gap-1">
                            <span>Pelajari Diagnosa Solusi</span> &rarr;
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    <!-- SEKSI 4: DAFTAR PANDUAN TEKNIS LENGKAP DALAM PILAR INI -->
    <section id="daftar-panduan" class="space-y-6 pt-4">
        
        <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-2xs space-y-4">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <h2 class="font-editorial text-2xl font-bold text-slate-900">
                        Arsip Panduan Teknis {{ $curation['pillar_name'] }}
                    </h2>
                    <p class="text-xs text-slate-500 mt-0.5">
                        Menampilkan <strong>{{ $articles->total() }}</strong> panduan terverifikasi redaksi
                    </p>
                </div>

                <!-- Form Pencarian Khusus Kategori Ini -->
                <form action="{{ route('education.category', $slug) }}" method="GET" class="relative sm:w-80">
                    <input 
                        type="text" 
                        name="q" 
                        value="{{ $q }}" 
                        placeholder="Cari dalam {{ $curation['pillar_name'] }}..." 
                        class="w-full pl-9 pr-4 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-1 focus:ring-[#C2410C]">
                    <svg class="w-4 h-4 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                </form>
            </div>
        </div>

        @if($articles->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 sm:gap-8">
                @foreach($articles as $art)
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
                                        {{ $category->name }}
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

            <!-- Paginasi -->
            <div class="pt-6">
                {{ $articles->links() }}
            </div>
        @else
            <div class="bg-white border border-slate-200 rounded-xl p-10 text-center space-y-3">
                <p class="text-sm text-slate-600 font-medium">Belum ada panduan dengan kata kunci pencarian tersebut dalam bidang {{ $curation['pillar_name'] }}.</p>
                <a href="{{ route('education.category', $slug) }}" class="text-xs font-bold text-[#C2410C] hover:underline">
                    Reset Pencarian &rarr;
                </a>
            </div>
        @endif

    </section>

    <!-- SEKSI 5: NAVIGASI SILANG KE PILAR LAINNYA -->
    <section class="bg-white border border-slate-200 rounded-2xl p-6 sm:p-8 space-y-4">
        <h3 class="font-display font-bold text-xs uppercase tracking-wider text-slate-900">
            Telusuri Pilar Edukasi Konstruksi Lainnya
        </h3>
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            @foreach($otherCategories as $oc)
                <a href="{{ route('education.category', $oc->slug) }}" class="p-4 rounded-xl border border-slate-100 hover:border-orange-200 hover:bg-orange-50/40 transition-all flex items-center justify-between group">
                    <div>
                        <h4 class="font-bold text-sm text-slate-900 group-hover:text-[#C2410C] transition-colors">
                            {{ $oc->name }}
                        </h4>
                        <span class="text-xs text-slate-400 mt-0.5 block">
                            {{ $oc->articles_count }} Panduan Praktis
                        </span>
                    </div>
                    <svg class="w-4 h-4 text-slate-400 group-hover:text-[#C2410C] group-hover:translate-x-1 transition-all" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                    </svg>
                </a>
            @endforeach
        </div>
    </section>

</div>
@endsection
