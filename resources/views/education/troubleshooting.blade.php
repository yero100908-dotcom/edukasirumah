@extends('layouts.app')

@section('title', 'Pusat Diagnosa Masalah Rumah — Panduan Troubleshooting RumahCraft')
@section('meta_description', 'Matriks diagnosa masalah umum rumah: retak dinding, keramik popping, pipa mampet, dak bocor — gejala, akar penyebab, pertolongan darurat, dan solusi permanen.')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-8 py-8 sm:py-12 space-y-10">

    <!-- BREADCRUMB -->
    <nav class="flex items-center space-x-2 text-xs text-slate-500 font-medium">
        <a href="{{ route('home') }}" class="hover:text-[#C2410C] transition-colors">Beranda</a>
        <span class="text-slate-300">/</span>
        <a href="{{ route('education.index') }}" class="hover:text-[#C2410C] transition-colors">Pusat Edukasi</a>
        <span class="text-slate-300">/</span>
        <span class="text-slate-800 font-semibold">Diagnosa Masalah Rumah</span>
    </nav>

    <!-- HEADER -->
    <header class="bg-white border border-slate-200 rounded-2xl p-6 sm:p-10 shadow-xs space-y-4">
        <div class="max-w-3xl space-y-3">
            <div class="inline-flex items-center space-x-2 px-3 py-1 rounded-md bg-orange-50 border border-orange-200/60 text-[#C2410C] text-xs font-bold uppercase tracking-wider">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                </svg>
                <span>Matriks Diagnosa &amp; Solusi Teknis</span>
            </div>

            <h1 class="font-editorial text-3xl sm:text-4xl font-bold text-slate-900 leading-tight">
                Pusat Diagnosa Masalah Rumah Tangga
            </h1>

            <p class="text-slate-600 text-sm sm:text-base leading-relaxed font-sans">
                Identifikasi gejala kerusakan struktural dan utilitas, pahami akar penyebab teknis, dan terapkan solusi permanen yang tepat — dari retak dinding hingga bocor dak atap.
            </p>
        </div>

        <!-- Filter Zona Masalah -->
        <div class="pt-4 border-t border-slate-100 flex flex-wrap gap-2 text-xs">
            <span class="font-semibold text-slate-500 self-center mr-1">Filter Zona Masalah:</span>
            @php
                $zones = [
                    'all' => 'Semua Zona',
                    'struktur' => 'Struktur & Dinding',
                    'lantai' => 'Lantai & Keramik',
                    'pipa' => 'Pipa & Saluran',
                    'atap' => 'Atap & Plafon',
                ];
            @endphp
            @foreach($zones as $zoneSlug => $zoneLabel)
                <a href="{{ route('education.troubleshooting', ['zona' => $zoneSlug]) }}"
                   class="px-3 py-1.5 rounded-lg border font-medium transition-colors {{ $selectedZone === $zoneSlug ? 'bg-[#C2410C] text-white border-[#C2410C]' : 'bg-slate-50 border-slate-200 text-slate-600 hover:bg-slate-100 hover:border-slate-300' }}">
                    {{ $zoneLabel }}
                </a>
            @endforeach
        </div>
    </header>

    <!-- MATRIKS MASALAH (ACCORDION STYLE) -->
    <section class="space-y-5" x-data="{ openItem: null }">

        @php $issueList = is_array($issues) ? $issues : array_values($issues); @endphp

        @foreach($issueList as $idx => $issue)
            <div class="bg-white border rounded-2xl overflow-hidden shadow-2xs transition-all {{ $issue['severity'] === 'Kritis' ? 'border-rose-200/80' : 'border-slate-200/90' }}"
                 x-data="{ open: false }">

                <!-- Header (Klik untuk Expand) -->
                <button type="button"
                    @click="open = !open"
                    class="w-full text-left p-5 sm:p-6 flex items-start justify-between gap-4 group">

                    <div class="flex items-start gap-4 flex-1 min-w-0">
                        <!-- Nomor & Badge Urgency -->
                        <div class="shrink-0 flex flex-col items-center gap-1.5 pt-0.5">
                            <span class="font-display font-black text-2xl text-slate-200 leading-none">
                                {{ str_pad($idx + 1, 2, '0', STR_PAD_LEFT) }}
                            </span>
                            <span class="px-1.5 py-0.5 rounded text-[9px] font-bold uppercase tracking-wider {{ $issue['severity'] === 'Kritis' ? 'bg-rose-100 text-rose-700' : ($issue['severity'] === 'Sedang' ? 'bg-amber-100 text-amber-700' : 'bg-slate-100 text-slate-600') }}">
                                {{ $issue['severity'] }}
                            </span>
                        </div>

                        <!-- Judul & Zona -->
                        <div class="min-w-0">
                            <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider block mb-1">
                                Zona: {{ $issue['zone'] }}
                            </span>
                            <h3 class="font-editorial text-lg sm:text-xl font-bold text-slate-900 group-hover:text-[#C2410C] transition-colors leading-snug">
                                {{ $issue['title'] }}
                            </h3>
                            <p class="text-xs text-slate-500 mt-1 leading-relaxed font-sans">
                                <strong>Gejala:</strong> {{ $issue['symptoms'] }}
                            </p>
                        </div>
                    </div>

                    <!-- Ikon Toggle -->
                    <div class="shrink-0 w-7 h-7 rounded-lg bg-slate-100 group-hover:bg-orange-50 flex items-center justify-center transition-colors mt-0.5">
                        <svg class="w-4 h-4 text-slate-500 group-hover:text-[#C2410C] transition-all" :class="open ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </div>
                </button>

                <!-- Panel Detail (Expandable) -->
                <div x-show="open" x-collapse class="border-t border-slate-100">
                    <div class="p-5 sm:p-6 grid grid-cols-1 md:grid-cols-3 gap-5">

                        <!-- Akar Masalah -->
                        <div class="space-y-2 p-4 bg-slate-50 rounded-xl border border-slate-200/80">
                            <div class="flex items-center space-x-2">
                                <div class="w-6 h-6 rounded-md bg-slate-200 flex items-center justify-center">
                                    <svg class="w-3.5 h-3.5 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"/>
                                    </svg>
                                </div>
                                <span class="text-xs font-bold text-slate-700 uppercase tracking-wider">Akar Penyebab</span>
                            </div>
                            <p class="text-sm text-slate-700 leading-relaxed font-sans">
                                {{ $issue['root_cause'] }}
                            </p>
                        </div>

                        <!-- Pertolongan Darurat -->
                        <div class="space-y-2 p-4 bg-amber-50 rounded-xl border border-amber-200/60">
                            <div class="flex items-center space-x-2">
                                <div class="w-6 h-6 rounded-md bg-amber-200 flex items-center justify-center">
                                    <svg class="w-3.5 h-3.5 text-amber-800" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                                    </svg>
                                </div>
                                <span class="text-xs font-bold text-amber-800 uppercase tracking-wider">Pertolongan Darurat</span>
                            </div>
                            <p class="text-sm text-amber-900 leading-relaxed font-sans">
                                {{ $issue['quick_action'] }}
                            </p>
                        </div>

                        <!-- Solusi Permanen -->
                        <div class="space-y-2 p-4 bg-emerald-50 rounded-xl border border-emerald-200/60">
                            <div class="flex items-center space-x-2">
                                <div class="w-6 h-6 rounded-md bg-emerald-200 flex items-center justify-center">
                                    <svg class="w-3.5 h-3.5 text-emerald-800" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                </div>
                                <span class="text-xs font-bold text-emerald-800 uppercase tracking-wider">Solusi Permanen</span>
                            </div>
                            <p class="text-sm text-emerald-900 leading-relaxed font-sans">
                                {{ $issue['permanent_fix'] }}
                            </p>
                        </div>

                    </div>

                    @if(!empty($issue['related_article_slug']))
                        <div class="px-5 sm:px-6 pb-5 sm:pb-6">
                            <a href="{{ route('articles.show', $issue['related_article_slug']) }}"
                               class="inline-flex items-center space-x-2 px-4 py-2 bg-white hover:bg-orange-50 border border-slate-200 hover:border-[#C2410C]/40 rounded-lg text-xs font-bold text-slate-800 hover:text-[#C2410C] transition-all shadow-2xs">
                                <svg class="w-4 h-4 text-[#C2410C]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                                </svg>
                                <span>Baca Panduan Teknis Lengkap Terkait Masalah Ini</span>
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                                </svg>
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        @endforeach
    </section>

    <!-- CTA Navigasi ke Glosarium & Checklist -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
        <a href="{{ route('education.glossary') }}" class="p-5 bg-white border border-slate-200 rounded-2xl hover:border-slate-300 transition-all flex items-center space-x-4 group shadow-2xs">
            <div class="w-10 h-10 rounded-lg bg-emerald-50 flex items-center justify-center shrink-0">
                <svg class="w-5 h-5 text-emerald-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                </svg>
            </div>
            <div>
                <h4 class="font-display font-bold text-sm text-slate-900 group-hover:text-[#C2410C] transition-colors">Glosarium Istilah Teknis Konstruksi (A-Z)</h4>
                <p class="text-xs text-slate-500 mt-0.5">Pahami makna Sloof, Transram, Grease Trap, P-Trap, dan 20+ istilah lainnya</p>
            </div>
        </a>
        <a href="{{ route('education.checklist') }}" class="p-5 bg-white border border-slate-200 rounded-2xl hover:border-slate-300 transition-all flex items-center space-x-4 group shadow-2xs">
            <div class="w-10 h-10 rounded-lg bg-blue-50 flex items-center justify-center shrink-0">
                <svg class="w-5 h-5 text-blue-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
                </svg>
            </div>
            <div>
                <h4 class="font-display font-bold text-sm text-slate-900 group-hover:text-[#C2410C] transition-colors">Checklist Perawatan Rutin &amp; Umur Pakai Komponen</h4>
                <p class="text-xs text-slate-500 mt-0.5">Jadwal inspeksi bulanan, 6 bulanan, dan tahunan yang dapat dicentang</p>
            </div>
        </a>
    </div>

</div>
@endsection

@push('scripts')
{{-- Alpine Collapse Plugin untuk animasi accordion --}}
<script defer src="https://cdn.jsdelivr.net/npm/@alpinejs/collapse@3.x.x/dist/cdn.min.js"></script>
@endpush
