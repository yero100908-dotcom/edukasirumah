@extends('layouts.app')

@section('title', 'Advertise — Kerjasama Edukasi & Publikasi Mitra RumahCraft')
@section('meta_description', 'Peluang kemitraan, publikasi informasi material bangunan, dan kerjasama periklanan berbasis edukasi teknis bersama RumahCraft.')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-14 space-y-10">

    <!-- Breadcrumb & Header -->
    <div class="space-y-3 pb-6 border-b border-slate-200">
        <nav class="flex items-center space-x-2 text-xs text-slate-500">
            <a href="{{ route('home') }}" class="hover:text-[#C2410C] transition-colors">Beranda</a>
            <span>/</span>
            <span class="text-slate-800 font-semibold">Advertise</span>
        </nav>
        <span class="text-[11px] font-bold uppercase tracking-widest text-[#C2410C] block">Kerjasama &amp; Kemitraan Industri</span>
        <h1 class="font-editorial text-3xl sm:text-4xl font-bold text-slate-900 tracking-tight leading-tight">
            Iklan &amp; Kolaborasi Edukasi di RUMAH<span class="text-[#C2410C]">CRAFT</span>
        </h1>
        <p class="text-slate-600 text-sm sm:text-base leading-relaxed">
            Menghubungkan produsen material bangunan, semen, keramik, pipa sanitasi, dan alat konstruksi langsung dengan audiens pemilik rumah dan praktisi lapangan yang tepat sasaran.
        </p>
    </div>

    <!-- Profil Audiens -->
    <section class="grid grid-cols-1 sm:grid-cols-3 gap-6">
        <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-2xs space-y-2">
            <span class="text-xs font-bold uppercase tracking-wider text-slate-400">Pembaca Bulanan</span>
            <div class="font-display font-extrabold text-2xl text-slate-900">150.000+</div>
            <p class="text-xs text-slate-500">Pemilik rumah yang aktif merenovasi, membangun, dan mencari solusi kerusakan.</p>
        </div>
        <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-2xs space-y-2">
            <span class="text-xs font-bold uppercase tracking-wider text-slate-400">Target Relevan</span>
            <div class="font-display font-extrabold text-2xl text-[#C2410C]">85% Intent Tinggi</div>
            <p class="text-xs text-slate-500">Mencari spesifikasi produk konkret (tipe pipa, semen waterproofing, nat epoksi).</p>
        </div>
        <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-2xs space-y-2">
            <span class="text-xs font-bold uppercase tracking-wider text-slate-400">Segmen Audiens</span>
            <div class="font-display font-extrabold text-2xl text-slate-900">B2C &amp; B2B</div>
            <p class="text-xs text-slate-500">Pemilik hunian mandiri, tukang ahli, mandor proyek, dan drafter/arsitek muda.</p>
        </div>
    </section>

    <!-- Format Kolaborasi yang Tersedia -->
    <section class="bg-white border border-slate-200 rounded-2xl p-6 sm:p-10 shadow-2xs space-y-8">
        <div>
            <h2 class="font-editorial text-2xl font-bold text-slate-900">Format Kerjasama Publikasi</h2>
            <p class="text-xs text-slate-500 mt-1">Kami mengutamakan konten edukatif yang memberi nilai nyata bagi pembaca, bukan iklan pop-up yang mengganggu.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="border border-slate-200 rounded-xl p-5 space-y-2 hover:border-orange-300 transition-colors">
                <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-orange-100 text-[#C2410C] uppercase tracking-wider">Format Utama</span>
                <h3 class="font-bold text-base text-slate-900">Sponsored Technical Guide</h3>
                <p class="text-xs text-slate-600 leading-relaxed">
                    Ulasan teknis mendalam tentang pengaplikasian material mitra (misal: teknik aplikasi semen waterproofing merk X pada dak beton) dengan standar editorial ketat.
                </p>
            </div>

            <div class="border border-slate-200 rounded-xl p-5 space-y-2 hover:border-orange-300 transition-colors">
                <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-blue-100 text-blue-700 uppercase tracking-wider">Edukasi Spesifik</span>
                <h3 class="font-bold text-base text-slate-900">Rubrik Khusus &amp; Infografis SNI</h3>
                <p class="text-xs text-slate-600 leading-relaxed">
                    Pemasangan tabel spesifikasi produk mitra di dalam artikel diagnosa masalah atau glosarium teknis yang relevan.
                </p>
            </div>

            <div class="border border-slate-200 rounded-xl p-5 space-y-2 hover:border-orange-300 transition-colors">
                <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-100 text-emerald-700 uppercase tracking-wider">Display Bersih</span>
                <h3 class="font-bold text-base text-slate-900">Banner Penempatan Terkurasi</h3>
                <p class="text-xs text-slate-600 leading-relaxed">
                    Penempatan spanduk statis visual di sidebar artikel dan halaman pilar teknis tanpa pop-up yang merusak pengalaman baca pembaca.
                </p>
            </div>

            <div class="border border-slate-200 rounded-xl p-5 space-y-2 hover:border-orange-300 transition-colors">
                <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-purple-100 text-purple-700 uppercase tracking-wider">Distribusi Digital</span>
                <h3 class="font-bold text-base text-slate-900">Katalog Material Terverifikasi</h3>
                <p class="text-xs text-slate-600 leading-relaxed">
                    Pencantuman lembar data teknis (TDS) dan katalog brosur resmi mitra yang dapat diunduh gratis oleh pembaca.
                </p>
            </div>
        </div>

        <!-- Pedoman Etika Iklan -->
        <div class="bg-amber-50 border border-amber-200 rounded-xl p-5 space-y-2 text-xs text-amber-900 leading-relaxed">
            <span class="font-bold block text-sm">Prinsip Etika Periklanan RumahCraft:</span>
            <p>
                Setiap materi bersponsor wajib diberi penanda jelas <em>(Sponsored Content / Kemitraan Informasi)</em>. Kami tidak menerima produk yang tidak memenuhi standar kelayakan bangunan, material daur ulang berbahaya, maupun klaim pemasaran yang menyesatkan keselamatan penghuni rumah.
            </p>
        </div>
    </section>

    <!-- Hubungi Tim Pemasaran & Media Kit -->
    <section class="bg-slate-900 text-white rounded-2xl p-6 sm:p-8 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-6">
        <div class="space-y-1">
            <h3 class="font-display font-bold text-lg text-white">Dapatkan Proposal Kerjasama &amp; Media Kit</h3>
            <p class="text-xs text-slate-400">Kirimkan profil produk Anda dan tim bisnis kami akan menyiapkan proposal tayang yang disesuaikan.</p>
        </div>
        <a href="{{ route('pages.contact') }}" class="shrink-0 px-6 py-3 bg-[#C2410C] hover:bg-[#9A3412] text-white font-bold text-xs uppercase tracking-wider rounded-xl transition-colors shadow-sm">
            Ajukan Kerjasama Media &rarr;
        </a>
    </section>

</div>
@endsection
