@extends('layouts.app')

@section('title', 'About Us — Tentang RumahCraft Edukasi Konstruksi & Perawatan')
@section('meta_description', 'Mengenal RumahCraft: portal jurnal dan referensi edukasi teknik konstruksi sipil, standar SNI, utilitas perpipaan, dan panduan perawatan hunian mandiri.')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-14 space-y-10">

    <!-- Breadcrumb & Header -->
    <div class="space-y-3 pb-6 border-b border-slate-200">
        <nav class="flex items-center space-x-2 text-xs text-slate-500">
            <a href="{{ route('home') }}" class="hover:text-[#C2410C] transition-colors">Beranda</a>
            <span>/</span>
            <span class="text-slate-800 font-semibold">About Us</span>
        </nav>
        <span class="text-[11px] font-bold uppercase tracking-widest text-[#C2410C] block">Profil Lembaga &amp; Redaksi</span>
        <h1 class="font-editorial text-3xl sm:text-4xl font-bold text-slate-900 tracking-tight leading-tight">
            Tentang RUMAH<span class="text-[#C2410C]">CRAFT</span>
        </h1>
        <p class="text-slate-600 text-sm sm:text-base leading-relaxed">
            Menjembatani standar keilmuan teknik sipil &amp; arsitektur dengan kebutuhan nyata pemilik rumah dan praktisi lapangan di Indonesia.
        </p>
    </div>

    <!-- Misi & Nilai Inti -->
    <section class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-2xs space-y-2.5">
            <div class="w-10 h-10 rounded-xl bg-orange-50 text-[#C2410C] flex items-center justify-center font-bold text-lg">
                01
            </div>
            <h3 class="font-display font-bold text-base text-slate-900">Verifikasi Standar SNI</h3>
            <p class="text-xs text-slate-600 leading-relaxed">
                Seluruh panduan mengacu pada Standar Nasional Indonesia (SNI 2847 Struktur Beton, SNI 8153 Plumbing) dan best practice konstruksi tropis.
            </p>
        </div>
        <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-2xs space-y-2.5">
            <div class="w-10 h-10 rounded-xl bg-cyan-50 text-[#0F4C5C] flex items-center justify-center font-bold text-lg">
                02
            </div>
            <h3 class="font-display font-bold text-base text-slate-900">Praktis &amp; Teruji Lapangan</h3>
            <p class="text-xs text-slate-600 leading-relaxed">
                Bahasa teknis diterjemahkan ke dalam panduan langkah-demi-langkah, rasio adukan nyata, dan diagnosa visual yang mudah dipahami pemilik rumah.
            </p>
        </div>
        <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-2xs space-y-2.5">
            <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-700 flex items-center justify-center font-bold text-lg">
                03
            </div>
            <h3 class="font-display font-bold text-base text-slate-900">Akses Bebas &amp; Independen</h3>
            <p class="text-xs text-slate-600 leading-relaxed">
                Seluruh artikel dan arsip teknis terbuka untuk publik tanpa paywall demi keselamatan bangunan dan ketahanan hunian masyarakat luas.
            </p>
        </div>
    </section>

    <!-- Narasi Editorial Lengkap -->
    <section class="bg-white border border-slate-200 rounded-2xl p-6 sm:p-10 shadow-2xs space-y-6 text-sm text-slate-700 leading-relaxed">
        <h2 class="font-editorial text-2xl font-bold text-slate-900 pb-3 border-b border-slate-100">
            Latar Belakang Berdirinya RumahCraft
        </h2>
        
        <p>
            Membangun atau merenovasi rumah sering kali menjadi investasi terbesar seumur hidup bagi sebagian besar keluarga Indonesia. Sayangnya, minimnya literasi teknis sering berujung pada kerugian besar: dinding retak karena pondasi yang salah hitung, pipa saluran dapur yang mampet berulang kali akibat kemiringan yang keliru, hingga atap dak beton yang bocor merusak plafon interior.
        </p>

        <p>
            <strong>RumahCraft</strong> didirikan sebagai pusat rujukan independen yang memadukan wawasan akademis teknik sipil dengan pengalaman tukang ahli di lapangan. Kami percaya bahwa setiap pemilik rumah berhak mengetahui standar mutu konstruksi yang benar sebelum dan sesudah menyewa jasa kontraktor maupun tukang harian.
        </p>

        <div class="bg-slate-50 border-l-4 border-[#C2410C] p-5 rounded-r-xl space-y-2 my-6">
            <span class="font-bold text-slate-900 block text-xs uppercase tracking-wider">Komitmen Kurasi Redaksi:</span>
            <p class="text-xs text-slate-600 leading-relaxed">
                "Setiap materi panduan, matriks diagnosa masalah, dan takaran adukan semen melalui tahapan validasi oleh praktisi teknik sipil berlisensi sebelum dipublikasikan ke publik."
            </p>
        </div>

        <h3 class="font-display font-bold text-lg text-slate-900 pt-2">
            Pilar Pembahasan Utama Kami
        </h3>
        <ul class="space-y-2 list-disc list-inside text-slate-600">
            <li><strong>Konstruksi &amp; Pondasi:</strong> Daya dukung tanah, galian batu kali, cakar ayam, sloof bertulang, dan kolom praktis tahan gempa.</li>
            <li><strong>Keramik &amp; Lantai:</strong> Pemasangan granit presisi, mortar thinbed instan, nat kedap air elastis, dan pencegahan popping.</li>
            <li><strong>Instalasi Pipa &amp; Sanitasi:</strong> Slope kemiringan buangan air kotor, sistem pipa hawa (venting), grease trap, dan septic tank ramah lingkungan.</li>
            <li><strong>Perawatan Hunian:</strong> Deteksi dini rembesan air, jadwal kuras berkala, dan panduan umur pakai material hunian tropis.</li>
        </ul>
    </section>

    <!-- Tim Redaksi & Kontak Singkat -->
    <section class="bg-slate-900 text-white rounded-2xl p-6 sm:p-8 space-y-4">
        <span class="text-[10px] font-bold uppercase tracking-widest text-[#C2410C] block">Dewan Redaksi &amp; Praktisi Teknis</span>
        <h3 class="font-display font-bold text-xl text-white">Ingin Berkonsultasi atau Menyampaikan Masukan?</h3>
        <p class="text-sm text-slate-400 max-w-2xl leading-relaxed">
            Tim redaksi RumahCraft menyambut diskusi terbuka, ralat teknis, dan pertanyaan konstruksi dari para pembaca di seluruh Indonesia.
        </p>
        <div class="pt-2 flex flex-wrap gap-3">
            <a href="{{ route('pages.contact') }}" class="px-5 py-2.5 bg-[#C2410C] hover:bg-[#9A3412] text-white font-bold text-xs uppercase tracking-wider rounded-xl transition-colors shadow-sm">
                Hubungi Redaksi &rarr;
            </a>
            <a href="{{ route('pages.career') }}" class="px-5 py-2.5 bg-white/10 hover:bg-white/20 text-white font-bold text-xs uppercase tracking-wider rounded-xl transition-colors">
                Gabung Jadi Kontributor
            </a>
        </div>
    </section>

</div>
@endsection
