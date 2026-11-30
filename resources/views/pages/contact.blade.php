@extends('layouts.app')

@section('title', 'Hubungi Kami — Redaksi & Layanan Pembaca RumahCraft')
@section('meta_description', 'Kontak kantor redaksi, layanan hak jawab, penawaran kerjasama media, dan pertanyaan seputar panduan konstruksi RumahCraft.')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-14 space-y-10">

    <!-- Breadcrumb & Header -->
    <div class="space-y-3 pb-6 border-b border-slate-200">
        <nav class="flex items-center space-x-2 text-xs text-slate-500 font-medium">
            <a href="{{ route('home') }}" class="hover:text-[#C2410C] transition-colors">Beranda</a>
            <span class="text-slate-300">/</span>
            <span class="text-slate-800 font-semibold">Contact Us</span>
        </nav>
        <span class="text-[11px] font-bold uppercase tracking-widest text-[#C2410C] block">Pusat Komunikasi &amp; Korespondensi</span>
        <h1 class="font-editorial text-3xl sm:text-4xl font-bold text-slate-900 tracking-tight leading-tight">
            Hubungi Tim RUMAH<span class="text-[#C2410C]">CRAFT</span>
        </h1>
        <p class="text-slate-600 text-sm sm:text-base leading-relaxed">
            Punya pertanyaan seputar artikel perbaikan rumah, masukan verifikasi teknis, atau peluang kerjasama publikasi? Sampaikan kepada tim redaksi kami.
        </p>
    </div>

    <!-- Flash Pesan Sukses -->
    @if(session('success'))
        <div class="p-4 bg-emerald-50 border border-emerald-200 rounded-xl text-emerald-800 text-xs sm:text-sm flex items-start gap-3">
            <svg class="w-5 h-5 text-emerald-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            <div>
                <strong class="font-bold block">Pesan Berhasil Dikirimkan!</strong>
                <span>{{ session('success') }}</span>
            </div>
        </div>
    @endif

    <div class="grid grid-cols-1 md:grid-cols-12 gap-8 items-start">

        <!-- Kolom Kiri: Informasi Kantor & Saluran Resmi -->
        <div class="md:col-span-5 space-y-5">
            
            <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-2xs space-y-4">
                <h3 class="font-display font-bold text-base text-slate-900 border-b border-slate-100 pb-3 flex items-center gap-2">
                    <svg class="w-4 h-4 text-[#C2410C]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                    <span>Kantor Redaksi</span>
                </h3>
                <p class="text-xs text-slate-600 leading-relaxed">
                    <strong>PT Rumahcraft Media Nusantara</strong><br>
                    Gedung Graha Literasi Konstruksi Lt. 4<br>
                    Jl. RC Veteran No. 88, Bintaro, Pesanggrahan<br>
                    Jakarta Selatan 12330, DKI Jakarta
                </p>
                <div class="text-xs text-slate-500 pt-2 border-t border-slate-100 space-y-1">
                    <p><strong>Jam Operasional Redaksi:</strong></p>
                    <p>Senin – Jumat: 09.00 – 17.30 WIB</p>
                </div>
            </div>

            <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-2xs space-y-3 text-xs">
                <h3 class="font-display font-bold text-sm text-slate-900 border-b border-slate-100 pb-2">Departemen Khusus</h3>
                <div class="space-y-2">
                    <div>
                        <span class="text-slate-400 block text-[11px]">Redaksi &amp; Hak Jawab:</span>
                        <a href="mailto:redaksi@rumahcraft.id" class="font-semibold text-slate-800 hover:text-[#C2410C]">redaksi@rumahcraft.id</a>
                    </div>
                    <div>
                        <span class="text-slate-400 block text-[11px]">Kerjasama Iklan:</span>
                        <a href="mailto:iklan@rumahcraft.id" class="font-semibold text-slate-800 hover:text-[#C2410C]">iklan@rumahcraft.id</a>
                    </div>
                    <div>
                        <span class="text-slate-400 block text-[11px]">Perlindungan Data (DPO):</span>
                        <a href="mailto:privacy@rumahcraft.id" class="font-semibold text-slate-800 hover:text-[#C2410C]">privacy@rumahcraft.id</a>
                    </div>
                    <div class="pt-2 border-t border-slate-100">
                        <span class="text-slate-400 block text-[11px]">WhatsApp Hotline (Chat):</span>
                        <span class="font-bold text-[#0F4C5C]">+62 812-8899-7700</span>
                    </div>
                </div>
            </div>

        </div>

        <!-- Kolom Kanan: Formulir Kirim Pesan Terstruktur -->
        <div class="md:col-span-7 bg-white border border-slate-200 rounded-2xl p-6 sm:p-8 shadow-2xs">
            <h2 class="font-editorial text-2xl font-bold text-slate-900 mb-1">Kirimkan Pesan Langsung</h2>
            <p class="text-xs text-slate-500 mb-6">Koresponden kami akan merespons pesan Anda dalam kurun 1x24 jam kerja.</p>

            <form action="{{ route('pages.contact.submit') }}" method="POST" class="space-y-4">
                @csrf

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="name" class="block text-xs font-bold text-slate-700 mb-1">Nama Lengkap *</label>
                        <input type="text" id="name" name="name" required value="{{ old('name') }}" placeholder="Contoh: Budi Santoso"
                            class="w-full text-xs px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:outline-none focus:ring-1 focus:ring-[#C2410C] focus:border-[#C2410C] transition-all">
                        @error('name')<p class="text-[11px] text-rose-600 mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="email" class="block text-xs font-bold text-slate-700 mb-1">Alamat Email *</label>
                        <input type="email" id="email" name="email" required value="{{ old('email') }}" placeholder="budi@example.com"
                            class="w-full text-xs px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:outline-none focus:ring-1 focus:ring-[#C2410C] focus:border-[#C2410C] transition-all">
                        @error('email')<p class="text-[11px] text-rose-600 mt-1">{{ $message }}</p>@enderror
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="category" class="block text-xs font-bold text-slate-700 mb-1">Kategori Kepentingan *</label>
                        <select id="category" name="category" class="w-full text-xs px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:outline-none focus:ring-1 focus:ring-[#C2410C] focus:border-[#C2410C] transition-all">
                            <option value="Pertanyaan Edukasi / Teknis">Pertanyaan Edukasi / Teknis</option>
                            <option value="Kemitraan Iklan & Sponsorship">Kemitraan Iklan &amp; Sponsorship</option>
                            <option value="Koreksi Data / Hak Jawab">Koreksi Data / Hak Jawab</option>
                            <option value="Pengajuan Naskah Kontributor">Pengajuan Naskah Kontributor</option>
                            <option value="Lainnya">Lainnya</option>
                        </select>
                    </div>
                    <div>
                        <label for="subject" class="block text-xs font-bold text-slate-700 mb-1">Subjek / Topik *</label>
                        <input type="text" id="subject" name="subject" required value="{{ old('subject') }}" placeholder="Inti pesan Anda"
                            class="w-full text-xs px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:outline-none focus:ring-1 focus:ring-[#C2410C] focus:border-[#C2410C] transition-all">
                        @error('subject')<p class="text-[11px] text-rose-600 mt-1">{{ $message }}</p>@enderror
                    </div>
                </div>

                <div>
                    <label for="message" class="block text-xs font-bold text-slate-700 mb-1">Uraian Pesan *</label>
                    <textarea id="message" name="message" rows="5" required placeholder="Tuliskan pertanyaan detail mengenai masalah bangunan atau permohonan kerjasama Anda..."
                        class="w-full text-xs px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:outline-none focus:ring-1 focus:ring-[#C2410C] focus:border-[#C2410C] transition-all">{{ old('message') }}</textarea>
                    @error('message')<p class="text-[11px] text-rose-600 mt-1">{{ $message }}</p>@enderror
                </div>

                <div class="pt-2">
                    <button type="submit" class="w-full sm:w-auto px-6 py-3 bg-[#C2410C] hover:bg-[#9A3412] text-white font-bold text-xs uppercase tracking-wider rounded-xl transition-colors shadow-sm">
                        Kirim Pesan Sekarang &rarr;
                    </button>
                </div>
            </form>
        </div>

    </div>

</div>
@endsection
