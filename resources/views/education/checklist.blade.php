@extends('layouts.app')

@section('title', 'Checklist Perawatan Rutin & Estimasi Umur Pakai Komponen — RumahCraft')
@section('meta_description', 'Jadwal inspeksi dan perawatan mandiri rumah: checklist bulanan, 6 bulanan, dan tahunan beserta estimasi umur pakai komponen seperti waterproofing, nat keramik, pipa, dan cat.')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-8 py-8 sm:py-12 space-y-12">

    <!-- BREADCRUMB -->
    <nav class="flex items-center space-x-2 text-xs text-slate-500 font-medium">
        <a href="{{ route('home') }}" class="hover:text-[#C2410C] transition-colors">Beranda</a>
        <span class="text-slate-300">/</span>
        <a href="{{ route('education.index') }}" class="hover:text-[#C2410C] transition-colors">Pusat Edukasi</a>
        <span class="text-slate-300">/</span>
        <span class="text-slate-800 font-semibold">Checklist Perawatan Rutin</span>
    </nav>

    <!-- HEADER -->
    <header class="bg-white border border-slate-200 rounded-2xl p-6 sm:p-10 shadow-xs space-y-4">
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-6">
            <div class="max-w-3xl space-y-3">
                <div class="inline-flex items-center space-x-2 px-3 py-1 rounded-md bg-orange-50 border border-orange-200/60 text-[#C2410C] text-xs font-bold uppercase tracking-wider">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
                    </svg>
                    <span>Program Perawatan Preventif Mandiri</span>
                </div>

                <h1 class="font-editorial text-3xl sm:text-4xl font-bold text-slate-900 leading-tight">
                    Checklist Perawatan Rutin &amp; Estimasi Umur Pakai Komponen
                </h1>

                <p class="text-slate-600 text-sm sm:text-base leading-relaxed font-sans">
                    Rumah yang awet membutuhkan perawatan terjadwal, bukan hanya saat sudah rusak parah. Panduan ini menyusun daftar inspeksi berdasarkan interval waktu dan menginformasikan kapan komponen rumah perlu diganti sebelum mengakibatkan kerusakan berantai.
                </p>
            </div>

            <!-- Kartu Statistik Penghematan -->
            <div class="lg:w-64 bg-orange-50 border border-orange-200/60 rounded-xl p-5 text-center space-y-2 shrink-0">
                <span class="font-editorial text-5xl font-bold text-[#C2410C]">80%</span>
                <p class="text-xs text-slate-700 font-sans leading-relaxed">
                    Estimasi penghematan biaya perbaikan melalui program perawatan preventif berkala dibandingkan perbaikan darurat setelah kerusakan parah.
                </p>
                <span class="text-[11px] font-bold text-slate-500 uppercase tracking-wider">— Studi Pemeliharaan Hunian SNI</span>
            </div>
        </div>

        <!-- Navigasi Pintasan Checklist -->
        <div class="pt-4 border-t border-slate-100 flex flex-wrap gap-2 text-xs">
            <span class="font-semibold text-slate-500 self-center">Lompat ke:</span>
            <a href="#checklist-bulanan" class="px-3 py-1.5 bg-slate-50 hover:bg-orange-50 hover:text-[#C2410C] hover:border-orange-200 border border-slate-200 rounded-lg text-slate-600 font-medium transition-colors">&bull; Bulanan</a>
            <a href="#checklist-semesteran" class="px-3 py-1.5 bg-slate-50 hover:bg-orange-50 hover:text-[#C2410C] hover:border-orange-200 border border-slate-200 rounded-lg text-slate-600 font-medium transition-colors">&bull; 6 Bulanan</a>
            <a href="#checklist-tahunan" class="px-3 py-1.5 bg-slate-50 hover:bg-orange-50 hover:text-[#C2410C] hover:border-orange-200 border border-slate-200 rounded-lg text-slate-600 font-medium transition-colors">&bull; Tahunan</a>
            <a href="#umur-komponen" class="px-3 py-1.5 bg-slate-50 hover:bg-orange-50 hover:text-[#C2410C] hover:border-orange-200 border border-slate-200 rounded-lg text-slate-600 font-medium transition-colors">&bull; Umur Pakai Komponen</a>
        </div>
    </header>

    <!-- 3 PERIODE CHECKLIST INTERAKTIF -->
    @foreach($checklists as $period_key => $period)
        @php
            $periodThemes = [
                'bulanan' => ['header_bg' => 'bg-slate-900', 'badge_bg' => 'bg-orange-500/20 text-orange-400', 'border' => 'border-slate-800'],
                'semesteran' => ['header_bg' => 'bg-[#0F4C5C]', 'badge_bg' => 'bg-emerald-400/20 text-emerald-300', 'border' => 'border-[#0F4C5C]'],
                'tahunan' => ['header_bg' => 'bg-[#1E293B]', 'badge_bg' => 'bg-amber-400/20 text-amber-300', 'border' => 'border-slate-800'],
            ];
            $t = $periodThemes[$period_key] ?? $periodThemes['bulanan'];
        @endphp

        <section id="checklist-{{ $period_key }}" class="bg-white border border-slate-200 rounded-2xl overflow-hidden shadow-2xs" x-data="{ checkedItems: [] }">

            <!-- Header Periode -->
            <div class="{{ $t['header_bg'] }} p-5 sm:p-6 text-white border-b {{ $t['border'] }}">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div>
                        <div class="flex items-center gap-2 mb-1">
                            <span class="text-[10px] font-bold uppercase tracking-widest px-2 py-0.5 rounded {{ $t['badge_bg'] }}">
                                Siklus Perawatan
                            </span>
                        </div>
                        <h2 class="font-display font-extrabold text-lg uppercase tracking-wide">
                            {{ $period['period'] }}
                        </h2>
                        <p class="text-white/80 text-xs sm:text-sm mt-0.5 leading-relaxed">
                            {{ $period['desc'] }}
                        </p>
                    </div>

                    <div class="bg-white/10 border border-white/15 backdrop-blur-xs px-4 py-2 rounded-xl text-xs font-semibold text-white shrink-0 flex items-center gap-2">
                        <span>Penyelesaian:</span>
                        <span class="font-mono font-bold text-sm text-orange-300" x-text="checkedItems.length + ' / {{ count($period['items']) }}'"></span>
                    </div>
                </div>

                <!-- Progress Bar -->
                <div class="mt-4 h-1.5 bg-white/15 rounded-full overflow-hidden">
                    <div class="h-full bg-[#C2410C] rounded-full transition-all duration-500"
                         :style="'width: ' + Math.round((checkedItems.length / {{ count($period['items']) }}) * 100) + '%'">
                    </div>
                </div>
            </div>

            <!-- Daftar Item Checklist -->
            <div class="p-5 sm:p-6 space-y-2.5">
                @foreach($period['items'] as $item)
                    <label class="p-3.5 sm:p-4 rounded-xl border border-slate-200/80 hover:border-orange-200 hover:bg-orange-50/20 transition-all flex items-start space-x-3.5 cursor-pointer select-none group">
                        <input 
                            type="checkbox" 
                            value="{{ $item['id'] }}" 
                            x-model="checkedItems"
                            class="mt-1 w-4 h-4 rounded text-[#C2410C] focus:ring-[#C2410C] border-slate-300 shrink-0 accent-[#C2410C]">
                        <div class="flex-1 min-w-0">
                            <span class="text-xs sm:text-sm text-slate-700 leading-relaxed font-sans">
                                {{ $item['task'] }}
                            </span>
                        </div>
                        <svg class="w-4 h-4 shrink-0 mt-1 text-[#C2410C] opacity-0 transition-opacity" :class="checkedItems.includes('{{ $item['id'] }}') ? 'opacity-100' : 'opacity-0'" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                        </svg>
                    </label>
                @endforeach
            </div>

            <!-- Footer Tombol Reset -->
            <div class="px-5 sm:px-6 pb-5 sm:pb-6 flex items-center justify-between">
                <button type="button"
                    @click="checkedItems = []"
                    class="text-xs font-semibold text-slate-400 hover:text-slate-600 inline-flex items-center gap-1 transition-colors">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                    </svg>
                    Reset Checklist
                </button>
                <div class="text-xs text-slate-400 flex items-center gap-1.5">
                    <svg class="w-3.5 h-3.5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    Data centang tersimpan hanya selama sesi browser ini.
                </div>
            </div>

        </section>
    @endforeach

    <!-- TABEL ESTIMASI UMUR PAKAI KOMPONEN RUMAH -->
    <section id="umur-komponen" class="space-y-5">
        <div class="flex items-center justify-between border-b border-slate-200 pb-2.5">
            <div class="flex items-center space-x-2">
                <span class="w-2.5 h-2.5 rounded-xs bg-[#0F4C5C]"></span>
                <h2 class="font-display font-extrabold text-sm sm:text-base uppercase tracking-wider text-slate-900">
                    Tabel Estimasi Umur Pakai &amp; Jadwal Penggantian Komponen
                </h2>
            </div>
        </div>
        <p class="text-xs text-slate-500">Referensi siklus hidup material dan komponen rumah tangga berdasarkan kondisi penggunaan standar Indonesia</p>

        <!-- Desktop Table -->
        <div class="hidden md:block bg-white border border-slate-200 rounded-2xl overflow-hidden shadow-xs">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="bg-slate-50 border-b border-slate-200 text-slate-500 uppercase tracking-wider font-semibold">
                        <tr>
                            <th class="py-3.5 px-6 w-64">Komponen Rumah</th>
                            <th class="py-3.5 px-4 w-36">Estimasi Umur Pakai</th>
                            <th class="py-3.5 px-4">Indikator Sudah Perlu Diganti</th>
                            <th class="py-3.5 px-4">Tindakan yang Disarankan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($lifespans as $ls)
                            <tr class="hover:bg-slate-50/70 transition-colors">
                                <td class="py-4 px-6">
                                    <span class="font-semibold text-slate-900 block">{{ $ls['component'] }}</span>
                                </td>
                                <td class="py-4 px-4">
                                    <span class="px-2.5 py-1 bg-orange-50 border border-orange-200/60 text-[#C2410C] font-mono font-bold rounded-md text-[11px]">
                                        {{ $ls['lifespan'] }}
                                    </span>
                                </td>
                                <td class="py-4 px-4 max-w-xs">
                                    <p class="text-slate-600 leading-relaxed font-sans text-xs">{{ $ls['indicator'] }}</p>
                                </td>
                                <td class="py-4 px-4 max-w-xs">
                                    <p class="text-slate-700 leading-relaxed font-sans text-xs">{{ $ls['action'] }}</p>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Mobile Card Layout -->
        <div class="md:hidden space-y-4">
            @foreach($lifespans as $ls)
                <div class="bg-white border border-slate-200 rounded-xl p-5 shadow-2xs space-y-3">
                    <div class="flex items-start justify-between gap-2">
                        <h4 class="font-semibold text-slate-900 text-sm leading-snug">{{ $ls['component'] }}</h4>
                        <span class="px-2 py-1 bg-orange-50 border border-orange-200/60 text-[#C2410C] font-mono font-bold rounded-md text-[10px] shrink-0">
                            {{ $ls['lifespan'] }}
                        </span>
                    </div>
                    <div class="pt-2 border-t border-slate-100 space-y-1.5">
                        <p class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Indikator Penggantian:</p>
                        <p class="text-xs text-slate-600 leading-relaxed">{{ $ls['indicator'] }}</p>
                    </div>
                    <div class="pt-2 border-t border-slate-100 space-y-1.5">
                        <p class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Tindakan Disarankan:</p>
                        <p class="text-xs text-slate-700 leading-relaxed">{{ $ls['action'] }}</p>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Catatan Bawah -->
        <div class="p-4 bg-blue-50/70 border border-blue-200/60 rounded-xl text-xs text-slate-700 flex items-start gap-2.5">
            <svg class="w-4 h-4 text-blue-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            <span>
                <strong>Catatan Penting:</strong> Angka estimasi umur pakai di atas berdasarkan kondisi iklim tropis Indonesia, bukan negara 4 musim. Paparan UV intens, kelembapan tinggi, dan siklus hujan-panas harian mempercepat penuaan material antara 20 hingga 40 persen dibandingkan angka garansi pabrikan.
            </span>
        </div>
    </section>

    <!-- NAVIGASI BAWAH -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
        <a href="{{ route('education.troubleshooting') }}" class="p-5 bg-white border border-slate-200 rounded-2xl hover:border-slate-300 transition-all flex items-center space-x-4 group shadow-2xs">
            <div class="w-10 h-10 rounded-lg bg-rose-50 flex items-center justify-center shrink-0">
                <svg class="w-5 h-5 text-rose-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                </svg>
            </div>
            <div>
                <h4 class="font-display font-bold text-sm text-slate-900 group-hover:text-[#C2410C] transition-colors">Ada Kerusakan? Gunakan Matriks Diagnosa</h4>
                <p class="text-xs text-slate-500 mt-0.5">Identifikasi gejala, akar masalah, dan solusi permanen.</p>
            </div>
        </a>
        <a href="{{ route('education.index') }}" class="p-5 bg-white border border-slate-200 rounded-2xl hover:border-slate-300 transition-all flex items-center space-x-4 group shadow-2xs">
            <div class="w-10 h-10 rounded-lg bg-orange-50 flex items-center justify-center shrink-0">
                <svg class="w-5 h-5 text-[#C2410C]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/>
                </svg>
            </div>
            <div>
                <h4 class="font-display font-bold text-sm text-slate-900 group-hover:text-[#C2410C] transition-colors">Kembali ke Direktori Pusat Edukasi</h4>
                <p class="text-xs text-slate-500 mt-0.5">Jelajahi 4 pilar konstruksi dan panduan teknis lengkap.</p>
            </div>
        </a>
    </div>

</div>
@endsection
