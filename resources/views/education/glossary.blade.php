@extends('layouts.app')

@section('title', 'Glosarium Istilah Teknis Konstruksi & Sanitasi — RumahCraft')
@section('meta_description', 'Kamus lengkap istilah teknis konstruksi dan sanitasi dalam Bahasa Indonesia: Sloof, Transram, Grease Trap, P-Trap, Vent Pipe, Popping, Waterproofing, Bekisting, dan lainnya.')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-8 py-8 sm:py-12 space-y-10">

    <!-- BREADCRUMB -->
    <nav class="flex items-center space-x-2 text-xs text-slate-500 font-medium">
        <a href="{{ route('home') }}" class="hover:text-[#C2410C] transition-colors">Beranda</a>
        <span class="text-slate-300">/</span>
        <a href="{{ route('education.index') }}" class="hover:text-[#C2410C] transition-colors">Pusat Edukasi</a>
        <span class="text-slate-300">/</span>
        <span class="text-slate-800 font-semibold">Glosarium Istilah Teknis</span>
    </nav>

    <!-- HEADER -->
    <header class="bg-white border border-slate-200 rounded-2xl p-6 sm:p-10 shadow-xs space-y-5">
        <div class="max-w-3xl space-y-3">
            <div class="inline-flex items-center space-x-2 px-3 py-1 rounded-md bg-orange-50 border border-orange-200/60 text-[#C2410C] text-xs font-bold uppercase tracking-wider">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                </svg>
                <span>Referensi Bahasa &amp; Terminologi Konstruksi</span>
            </div>

            <h1 class="font-editorial text-3xl sm:text-4xl font-bold text-slate-900 leading-tight">
                Glosarium Istilah Teknis Konstruksi &amp; Utilitas
            </h1>

            <p class="text-slate-600 text-sm sm:text-base leading-relaxed font-sans">
                Kamus istilah teknik sipil, arsitektur, dan sanitasi yang disajikan dalam bahasa awam. Memahami terminologi ini membantu pemilik rumah berkomunikasi tepat dengan kontraktor dan menghindari salah tafsir dalam proyek renovasi.
            </p>
        </div>

        <!-- Filter Huruf Awal -->
        @php
            $allLetters = ['A','B','C','D','E','F','G','H','I','J','K','L','M','N','O','P','Q','R','S','T','U','V','W','X','Y','Z'];
            $termLetters = collect($terms)->map(fn($t) => strtoupper(substr($t['term'], 0, 1)))->unique()->values()->toArray();
        @endphp
        <div class="pt-4 border-t border-slate-100">
            <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider block mb-2">Filter berdasarkan Huruf Awal:</span>
            <div class="flex flex-wrap gap-1.5">
                <a href="{{ route('education.glossary') }}"
                   class="w-8 h-8 flex items-center justify-center rounded-lg border text-xs font-bold transition-colors {{ $selectedLetter === 'ALL' ? 'bg-[#C2410C] text-white border-[#C2410C]' : 'bg-slate-50 border-slate-200 text-slate-600 hover:bg-slate-100' }}">
                    All
                </a>
                @foreach($allLetters as $letter)
                    @if(in_array($letter, $termLetters))
                        <a href="{{ route('education.glossary', ['huruf' => $letter]) }}"
                           class="w-8 h-8 flex items-center justify-center rounded-lg border text-xs font-bold transition-colors {{ $selectedLetter === $letter ? 'bg-[#C2410C] text-white border-[#C2410C]' : 'bg-slate-50 border-slate-200 text-slate-700 hover:bg-orange-50 hover:border-orange-200 hover:text-[#C2410C]' }}">
                            {{ $letter }}
                        </a>
                    @else
                        <span class="w-8 h-8 flex items-center justify-center rounded-lg border border-slate-100 text-[11px] text-slate-300 cursor-not-allowed">
                            {{ $letter }}
                        </span>
                    @endif
                @endforeach
            </div>
        </div>
    </header>

    <!-- DAFTAR ISTILAH TEKNIS -->
    @php $sortedTerms = collect($terms)->sortBy('term')->values(); @endphp

    @if($sortedTerms->isEmpty())
        <div class="bg-white border border-slate-200 rounded-xl p-10 text-center space-y-3">
            <p class="text-sm text-slate-600">Tidak ditemukan istilah dengan huruf awal "{{ $selectedLetter }}".</p>
            <a href="{{ route('education.glossary') }}" class="text-xs font-bold text-[#C2410C] hover:underline">Lihat semua istilah &rarr;</a>
        </div>
    @else
        <section class="space-y-6">

            @php
                $grouped = $sortedTerms->groupBy(fn($t) => strtoupper(substr($t['term'], 0, 1)));
            @endphp

            @foreach($grouped as $letter => $termGroup)
                <div class="space-y-3">
                    <!-- Huruf Pembatas -->
                    <div class="flex items-center space-x-3">
                        <span class="font-display font-black text-5xl text-slate-100 leading-none select-none w-12 text-center">
                            {{ $letter }}
                        </span>
                        <div class="flex-1 h-px bg-slate-200"></div>
                    </div>

                    <!-- Kartu Istilah dalam Kelompok Huruf -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 pl-4">
                        @foreach($termGroup as $term)
                            <div class="bg-white border border-slate-200/90 rounded-xl p-5 sm:p-6 space-y-3 shadow-2xs hover:border-slate-300 transition-colors">
                                <div class="flex items-start justify-between gap-3">
                                    <h3 class="font-editorial text-xl font-bold text-slate-900">
                                        {{ $term['term'] }}
                                    </h3>
                                    <span class="px-2.5 py-1 rounded-md bg-orange-50 text-[#C2410C] border border-orange-200/60 text-[10px] font-bold uppercase tracking-wider shrink-0 mt-0.5">
                                        {{ $term['category'] }}
                                    </span>
                                </div>

                                <p class="text-slate-700 text-sm leading-relaxed font-sans">
                                    {{ $term['definition'] }}
                                </p>

                                <div class="pt-3 border-t border-slate-100">
                                    <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider block mb-1">Contoh Penggunaan:</span>
                                    <p class="text-xs text-slate-600 font-sans italic leading-relaxed">
                                        "{{ $term['example'] }}"
                                    </p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endforeach

        </section>
    @endif

    <!-- Panel Navigasi Bawah -->
    <div class="bg-white border border-slate-200 rounded-2xl p-6 sm:p-8 flex flex-col sm:flex-row items-center justify-between gap-5 shadow-2xs">
        <div>
            <h4 class="font-display font-bold text-sm text-slate-900">Belum temukan istilah yang Anda cari?</h4>
            <p class="text-xs text-slate-500 mt-0.5">Coba telusuri seluruh panduan teknis kami melalui halaman pencarian lengkap.</p>
        </div>
        <div class="flex items-center space-x-3 shrink-0">
            <a href="{{ route('search') }}" class="inline-flex items-center space-x-2 px-4 py-2 bg-white hover:bg-slate-50 border border-slate-200 hover:border-slate-300 rounded-xl text-xs font-bold text-slate-800 shadow-2xs transition-colors">
                <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
                <span>Cari di Direktori Panduan</span>
            </a>
            <a href="{{ route('education.troubleshooting') }}" class="inline-flex items-center space-x-2 px-4 py-2 bg-[#C2410C] hover:bg-[#9A3412] text-white rounded-xl text-xs font-bold shadow-xs transition-colors">
                <span>Diagnosa Masalah Rumah</span>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                </svg>
            </a>
        </div>
    </div>

</div>
@endsection
