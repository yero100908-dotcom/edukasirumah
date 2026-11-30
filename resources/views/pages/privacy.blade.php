@extends('layouts.app')

@section('title', 'Kebijakan Data Pribadi — Privasi Pembaca RumahCraft')
@section('meta_description', 'Kebijakan privasi dan perlindungan data pribadi pengunjung serta kontributor RumahCraft sesuai UU PDP No. 27 Tahun 2022.')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-14 space-y-10">

    <!-- Breadcrumb & Header -->
    <div class="space-y-3 pb-6 border-b border-slate-200">
        <nav class="flex items-center space-x-2 text-xs text-slate-500 font-medium">
            <a href="{{ route('home') }}" class="hover:text-[#C2410C] transition-colors">Beranda</a>
            <span class="text-slate-300">/</span>
            <span class="text-slate-800 font-semibold">Kebijakan Data Pribadi</span>
        </nav>
        <span class="text-[11px] font-bold uppercase tracking-widest text-[#0F4C5C] block">Kepatuhan UU RI No. 27 Tahun 2022</span>
        <h1 class="font-editorial text-3xl sm:text-4xl font-bold text-slate-900 tracking-tight leading-tight">
            Kebijakan Privasi &amp; Data Pribadi
        </h1>
        <p class="text-slate-600 text-sm sm:text-base leading-relaxed">
            Komitmen transparansi kami dalam mengumpulkan, mengelola, dan melindungi informasi pribadi pembaca, kontributor, dan mitra di lingkungan digital RumahCraft.
        </p>
        <div class="pt-2 flex flex-wrap items-center gap-4 text-xs text-slate-400">
            <span>Berlaku sejak: 26 November 2026</span>
            <span>&bull;</span>
            <span>Pengendali Data: PT Rumahcraft Media Nusantara</span>
        </div>
    </div>

    <!-- Ringkasan Komitmen Perlindungan -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
        <div class="bg-white border border-slate-200 rounded-2xl p-5 shadow-2xs space-y-2">
            <div class="w-8 h-8 rounded-lg bg-emerald-50 text-emerald-700 font-bold flex items-center justify-center text-xs">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
            </div>
            <h3 class="font-display font-bold text-sm text-slate-900">Tanpa Penjualan Data</h3>
            <p class="text-xs text-slate-500 leading-relaxed">Kami tidak pernah menjual, menyewakan, atau memperdagangkan data pembaca kepada broker periklanan pihak ketiga.</p>
        </div>
        <div class="bg-white border border-slate-200 rounded-2xl p-5 shadow-2xs space-y-2">
            <div class="w-8 h-8 rounded-lg bg-blue-50 text-blue-700 font-bold flex items-center justify-center text-xs">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
            </div>
            <h3 class="font-display font-bold text-sm text-slate-900">Enkripsi &amp; Keamanan</h3>
            <p class="text-xs text-slate-500 leading-relaxed">Seluruh transmisi web diamankan menggunakan standar enkripsi SSL/TLS 256-bit dan proteksi CSRF ketat.</p>
        </div>
        <div class="bg-white border border-slate-200 rounded-2xl p-5 shadow-2xs space-y-2">
            <div class="w-8 h-8 rounded-lg bg-orange-50 text-[#C2410C] font-bold flex items-center justify-center text-xs">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
            </div>
            <h3 class="font-display font-bold text-sm text-slate-900">Hak Akses &amp; Hapus</h3>
            <p class="text-xs text-slate-500 leading-relaxed">Pembaca berhak meminta peninjauan, koreksi, maupun penghapusan data formulir kontak kapan pun.</p>
        </div>
    </div>

    <!-- Rincian Kebijakan -->
    <div class="space-y-6 text-sm text-slate-700 leading-relaxed font-sans">

        <section class="bg-white border border-slate-200 rounded-2xl p-6 sm:p-8 shadow-2xs space-y-3">
            <h2 class="font-editorial text-xl font-bold text-slate-900 flex items-center gap-2">
                <span class="w-2 h-2 rounded-full bg-[#0F4C5C]"></span>
                1. Data yang Kami Kumpulkan
            </h2>
            <p>
                Pengumpulan data dilakukan secara proporsional sesuai kebutuhan operasional layanan edukasi:
            </p>
            <ul class="list-disc list-inside space-y-1.5 text-slate-600 pl-2">
                <li><strong>Data yang Diberikan Sukarela:</strong> Nama lengkap, alamat email, dan nomor telepon yang Anda cantumkan pada formulir kontak redaksi, pengajuan naskah kontributor, atau permohonan media kit.</li>
                <li><strong>Data Teknis Otomatis:</strong> Alamat IP yang disamarkan (anonymized), tipe peramban, resolusi layar, dan waktu akses untuk keperluan audit performa server dan keamanan.</li>
            </ul>
        </section>

        <section class="bg-white border border-slate-200 rounded-2xl p-6 sm:p-8 shadow-2xs space-y-3">
            <h2 class="font-editorial text-xl font-bold text-slate-900 flex items-center gap-2">
                <span class="w-2 h-2 rounded-full bg-[#0F4C5C]"></span>
                2. Tujuan Penggunaan Informasi
            </h2>
            <ul class="list-disc list-inside space-y-1.5 text-slate-600 pl-2">
                <li>Menjawab pertanyaan teknis dan korespondensi yang Anda kirimkan ke tim redaksi.</li>
                <li>Memvalidasi keaslian laporan hak jawab atau koreksi konten sesuai Pedoman Media Siber.</li>
                <li>Mendeteksi serta mencegah serangan keamanan siber (seperti bot spam komentar dan percobaan intrusi server).</li>
                <li>Menyempurnakan relevansi artikel berdasarkan topik yang paling sering dibaca pengunjung.</li>
            </ul>
        </section>

        <section class="bg-white border border-slate-200 rounded-2xl p-6 sm:p-8 shadow-2xs space-y-3">
            <h2 class="font-editorial text-xl font-bold text-slate-900 flex items-center gap-2">
                <span class="w-2 h-2 rounded-full bg-[#0F4C5C]"></span>
                3. Kebijakan Cookie &amp; Cache Peramban
            </h2>
            <p>
                RumahCraft hanya menggunakan <em>first-party cookies</em> yang bersifat esensial: token keamanan sesi (CSRF Protection) dan preferensi antarmuka pengguna (seperti status checkbox perawatan rumah). Kami tidak menanamkan cookie pelacak lintas-situs (cross-site tracking) untuk iklan invasif.
            </p>
        </section>

        <section class="bg-white border border-slate-200 rounded-2xl p-6 sm:p-8 shadow-2xs space-y-3">
            <h2 class="font-editorial text-xl font-bold text-slate-900 flex items-center gap-2">
                <span class="w-2 h-2 rounded-full bg-[#0F4C5C]"></span>
                4. Saluran Hak Pemilik Data Pribadi
            </h2>
            <p>
                Sesuai dengan ketentuan Undang-Undang Perlindungan Data Pribadi (UU PDP), pembaca dapat mengajukan permohonan penghapusan riwayat korespondensi atau perbaikan identitas melalui Pejabat Pelindung Data Pribadi (Data Protection Officer) kami di:
            </p>
            <div class="p-4 bg-slate-50 border border-slate-200 rounded-xl flex items-center justify-between text-xs sm:text-sm">
                <span class="font-mono text-slate-700">Email DPO: privacy@rumahcraft.id</span>
                <a href="mailto:privacy@rumahcraft.id" class="font-bold text-[#C2410C] hover:underline">Kirim Permohonan &rarr;</a>
            </div>
        </section>

    </div>

</div>
@endsection
