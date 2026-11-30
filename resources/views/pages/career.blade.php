@extends('layouts.app')

@section('title', 'Karir & Kontributor Ahli — Bergabung Bersama RumahCraft')
@section('meta_description', 'Peluang karir penuh waktu dan program kontributor teknisi sipil, arsitek, dan editor konstruksi di RumahCraft.')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-14 space-y-10">

    <!-- Breadcrumb & Header -->
    <div class="space-y-3 pb-6 border-b border-slate-200">
        <nav class="flex items-center space-x-2 text-xs text-slate-500 font-medium">
            <a href="{{ route('home') }}" class="hover:text-[#C2410C] transition-colors">Beranda</a>
            <span class="text-slate-300">/</span>
            <span class="text-slate-800 font-semibold">Career</span>
        </nav>
        <span class="text-[11px] font-bold uppercase tracking-widest text-[#C2410C] block">Peluang Karir &amp; Kontributor Ahli</span>
        <h1 class="font-editorial text-3xl sm:text-4xl font-bold text-slate-900 tracking-tight leading-tight">
            Bangun Literasi Bangunan Indonesia Bersama RUMAH<span class="text-[#C2410C]">CRAFT</span>
        </h1>
        <p class="text-slate-600 text-sm sm:text-base leading-relaxed">
            Kami adalah kolektif insinyur sipil, arsitek, praktisi konstruksi lapangan, dan editor teknis yang mendedikasikan ilmu untuk menghadirkan panduan hunian yang aman, terstandarisasi SNI, dan mudah dipraktikkan.
        </p>
    </div>

    <!-- Nilai Budaya Kerja -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
        <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-2xs space-y-2.5">
            <div class="w-10 h-10 rounded-xl bg-orange-50 text-[#C2410C] flex items-center justify-center font-bold text-lg">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <h3 class="font-display font-bold text-base text-slate-900">Integritas Teknis</h3>
            <p class="text-xs text-slate-600 leading-relaxed">
                Tidak ada kompromi pada keselamatan struktur. Semua ulasan material dan metode uji dianalisis secara objektif berdasarkan standar uji SNI.
            </p>
        </div>
        <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-2xs space-y-2.5">
            <div class="w-10 h-10 rounded-xl bg-cyan-50 text-[#0F4C5C] flex items-center justify-center font-bold text-lg">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
            </div>
            <h3 class="font-display font-bold text-base text-slate-900">Kerja Fleksibel (Hybrid)</h3>
            <p class="text-xs text-slate-600 leading-relaxed">
                Kami menghargai ketajaman analisis struktural dan kedalaman riset teknis di atas sekadar jam duduk kantor yang kaku.
            </p>
        </div>
        <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-2xs space-y-2.5">
            <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-700 flex items-center justify-center font-bold text-lg">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
            </div>
            <h3 class="font-display font-bold text-base text-slate-900">Dampak Publik Nyata</h3>
            <p class="text-xs text-slate-600 leading-relaxed">
                Panduan yang Anda tulis langsung menyelamatkan ribuan pemilik hunian dari pembengkakan biaya renovasi dan kebocoran menahun.
            </p>
        </div>
    </div>

    <!-- Posisi Terbuka -->
    <div class="bg-white border border-slate-200 rounded-2xl p-6 sm:p-8 shadow-2xs space-y-6">
        <div>
            <h2 class="font-editorial text-2xl font-bold text-slate-900">Posisi &amp; Peluang Terbuka</h2>
            <p class="text-xs text-slate-500 mt-1">Bergabung dalam tim inti redaksi atau jadilah kontributor ahli berkala.</p>
        </div>

        <div class="divide-y divide-slate-100">
            <!-- 1 -->
            <div class="py-5 first:pt-0 last:pb-0 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div class="space-y-1.5">
                    <div class="flex items-center gap-2">
                        <span class="text-[10px] font-bold uppercase tracking-wider px-2 py-0.5 rounded bg-orange-100 text-[#C2410C]">Full-time &bull; Hybrid</span>
                        <span class="text-xs text-slate-400">Teknik Sipil / Struktur</span>
                    </div>
                    <h3 class="font-display font-bold text-base text-slate-900">Lead Civil Engineer &amp; Content Reviewer</h3>
                    <p class="text-xs text-slate-600">Bertanggung jawab mereviu akurasi SNI pada artikel konstruksi pondasi, dak beton gantung, dan pembesian.</p>
                </div>
                <a href="mailto:karir@rumahcraft.id?subject=Lamaran: Lead Civil Engineer" class="shrink-0 px-4 py-2 bg-slate-900 hover:bg-[#C2410C] text-white text-xs font-semibold rounded-lg transition-colors">
                    Kirim Lamaran &rarr;
                </a>
            </div>

            <!-- 2 -->
            <div class="py-5 first:pt-0 last:pb-0 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div class="space-y-1.5">
                    <div class="flex items-center gap-2">
                        <span class="text-[10px] font-bold uppercase tracking-wider px-2 py-0.5 rounded bg-cyan-100 text-[#0F4C5C]">Freelance &bull; Remote</span>
                        <span class="text-xs text-slate-400">Arsitektur &amp; Sanitasi</span>
                    </div>
                    <h3 class="font-display font-bold text-base text-slate-900">Kontributor Ahli Arsitektur Tropis &amp; Plumbing</h3>
                    <p class="text-xs text-slate-600">Menulis studi kasus perpipaan sanitasi, tata udara ventilasi silang, dan pemilihan material finishing tahan lembap.</p>
                </div>
                <a href="mailto:karir@rumahcraft.id?subject=Lamaran: Kontributor Arsitektur" class="shrink-0 px-4 py-2 bg-slate-900 hover:bg-[#C2410C] text-white text-xs font-semibold rounded-lg transition-colors">
                    Kirim Lamaran &rarr;
                </a>
            </div>

            <!-- 3 -->
            <div class="py-5 first:pt-0 last:pb-0 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div class="space-y-1.5">
                    <div class="flex items-center gap-2">
                        <span class="text-[10px] font-bold uppercase tracking-wider px-2 py-0.5 rounded bg-emerald-100 text-emerald-800">Full-time &bull; Jakarta</span>
                        <span class="text-xs text-slate-400">Jurnalistik &amp; Media</span>
                    </div>
                    <h3 class="font-display font-bold text-base text-slate-900">Senior Technical Content Editor</h3>
                    <p class="text-xs text-slate-600">Mengolah data teknis rumit menjadi panduan praktis bergaya editorial renyah yang ramah bagi pembaca pemula.</p>
                </div>
                <a href="mailto:karir@rumahcraft.id?subject=Lamaran: Technical Editor" class="shrink-0 px-4 py-2 bg-slate-900 hover:bg-[#C2410C] text-white text-xs font-semibold rounded-lg transition-colors">
                    Kirim Lamaran &rarr;
                </a>
            </div>
        </div>
    </div>

    <!-- CTA Kontributor Mandiri -->
    <div class="bg-slate-900 text-white rounded-2xl p-6 sm:p-8 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-6">
        <div class="space-y-1">
            <h3 class="font-display font-bold text-lg text-white">Praktisi atau Mandor Berpengalaman?</h3>
            <p class="text-xs text-slate-400">Kami membuka naskah studi kasus lapangan dengan honorarium kompetitif dan profil penulis terverifikasi.</p>
        </div>
        <a href="{{ route('pages.contact') }}" class="shrink-0 px-6 py-3 bg-[#C2410C] hover:bg-[#9A3412] text-white font-bold text-xs uppercase tracking-wider rounded-xl transition-colors shadow-sm">
            Kirim Draf Tulisan &rarr;
        </a>
    </div>

</div>
@endsection
