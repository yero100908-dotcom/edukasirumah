@extends('layouts.app')

@section('title', 'Pedoman Pemberitaan Media Siber — RumahCraft')
@section('meta_description', 'Pedoman Pemberitaan Media Siber RumahCraft yang mematuhi standar Dewan Pers dan Undang-Undang No. 40 Tahun 1999 tentang Pers.')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-14 space-y-10">

    <!-- Breadcrumb & Header -->
    <div class="space-y-3 pb-6 border-b border-slate-200">
        <nav class="flex items-center space-x-2 text-xs text-slate-500 font-medium">
            <a href="{{ route('home') }}" class="hover:text-[#C2410C] transition-colors">Beranda</a>
            <span class="text-slate-300">/</span>
            <span class="text-slate-800 font-semibold">Pedoman Media Siber</span>
        </nav>
        <span class="text-[11px] font-bold uppercase tracking-widest text-emerald-700 block">Standar Dewan Pers RI No. 1/Peraturan-DP/III/2012</span>
        <h1 class="font-editorial text-3xl sm:text-4xl font-bold text-slate-900 tracking-tight leading-tight">
            Pedoman Pemberitaan Media Siber
        </h1>
        <p class="text-slate-600 text-sm sm:text-base leading-relaxed">
            Sebagai media publikasi teknis dan edukasi arsitektur hunian, RumahCraft menegakkan asas kemerdekaan pers, keberimbangan naskah, dan verifikasi faktual sesuai ketetapan Dewan Pers Republik Indonesia.
        </p>
        <div class="pt-2 flex flex-wrap items-center gap-4 text-xs text-slate-400">
            <span>Diterbitkan: Redaksi RumahCraft Nusantara</span>
            <span>&bull;</span>
            <span>Landasan: UU No. 40 Tahun 1999 tentang Pers</span>
        </div>
    </div>

    <!-- Butir-Butir Pedoman Resmi -->
    <div class="space-y-6 text-sm text-slate-700 leading-relaxed font-sans">

        <!-- 1. Ruang Lingkup -->
        <section class="bg-white border border-slate-200 rounded-2xl p-6 sm:p-8 shadow-2xs space-y-3">
            <h2 class="font-editorial text-xl font-bold text-slate-900">1. Ruang Lingkup &amp; Penerapan</h2>
            <p>
                Media Siber adalah segala bentuk media yang menggunakan wahana internet dan melaksanakan kegiatan jurnalistik serta memenuhi persyaratan Undang-Undang Pers dan Standar Perusahaan Pers. Pedoman ini berlaku bagi seluruh jurnalis, editor teknis, dan kontributor naskah di RumahCraft.
            </p>
        </section>

        <!-- 2. Verifikasi dan Keberimbangan -->
        <section class="bg-white border border-slate-200 rounded-2xl p-6 sm:p-8 shadow-2xs space-y-3">
            <h2 class="font-editorial text-xl font-bold text-slate-900">2. Verifikasi dan Keberimbangan Berita</h2>
            <ul class="list-disc list-inside space-y-2 text-slate-600 pl-2">
                <li>Setiap artikel studi kasus, investigasi cacat struktur bangunan, maupun ulasan material wajib melalui tahap verifikasi silang (cross-check) dengan literatur standar SNI atau laboratorium uji bahan independen.</li>
                <li>Pemberitaan yang memuat ulasan produk atau potensi kegagalan material wajib mengedepankan prinsip keberimbangan (cover both sides) dengan membuka ruang konfirmasi kepada pihak produsen atau asosiasi terkait.</li>
                <li>Ulasan artikel edukasi wajib membedakan secara tegas antara opini ahli, data empiris pengujian, dan materi periklanan bersponsor.</li>
            </ul>
        </section>

        <!-- 3. Konten Buatan Pengguna -->
        <section class="bg-white border border-slate-200 rounded-2xl p-6 sm:p-8 shadow-2xs space-y-3">
            <h2 class="font-editorial text-xl font-bold text-slate-900">3. Isi Buatan Pengguna (User Generated Content)</h2>
            <p>
                RumahCraft menyediakan rubrik diskusi komentar pada artikel teknis. Redaksi mewajibkan pengguna untuk tidak memuat konten yang mengandung fitnah, kebohongan, SARA, atau anjuran tindakan modifikasi struktur yang melanggar keselamatan publik.
            </p>
            <p class="text-xs text-slate-500">
                Redaksi akan menyunting atau menghapus isi buatan pengguna yang diadukan masyarakat dalam kurun waktu selambat-lambatnya 2 x 24 jam setelah pengaduan tervalidasi.
            </p>
        </section>

        <!-- 4. Ralat, Koreksi, dan Hak Jawab -->
        <section class="bg-white border border-slate-200 rounded-2xl p-6 sm:p-8 shadow-2xs space-y-3">
            <h2 class="font-editorial text-xl font-bold text-slate-900">4. Ralat, Koreksi, dan Hak Jawab</h2>
            <ul class="list-disc list-inside space-y-1.5 text-slate-600 pl-2">
                <li>Ralat, koreksi, dan hak jawab mengacu pada Undang-Undang Pers, Kode Etik Jurnalistik, dan Pedoman ini.</li>
                <li>Koreksi teknis langsung ditautkan pada artikel bersangkutan dengan mencantumkan keterangan waktu ralat secara jelas.</li>
                <li>Hak Jawab dilayani secara proporsional pada kesempatan pertama penerimaan surat aduan resmi dari pemohon.</li>
            </ul>
        </section>

        <!-- 5. Pencabutan Berita -->
        <section class="bg-white border border-slate-200 rounded-2xl p-6 sm:p-8 shadow-2xs space-y-3">
            <h2 class="font-editorial text-xl font-bold text-slate-900">5. Pencabutan Berita</h2>
            <p>
                Artikel yang telah dipublikasikan tidak dapat dicabut karena alasan penyensoran dari pihak luar, kecuali terkait masalah privasi anak di bawah umur, kesusilaan, atau atas rekomendasi resmi dari Dewan Pers Republik Indonesia. Pencabutan berita wajib disertai penjelasan publik pada URL bersangkutan.
            </p>
        </section>

    </div>

    <!-- Kotak Layanan Pengaduan & Hak Jawab -->
    <div class="bg-slate-900 text-white rounded-2xl p-6 sm:p-8 space-y-4">
        <span class="text-[10px] font-bold uppercase tracking-widest text-[#C2410C] block">Saluran Resmi Ombudsman Redaksi</span>
        <h3 class="font-display font-bold text-xl text-white">Layanan Hak Jawab &amp; Pengaduan Pers</h3>
        <p class="text-sm text-slate-300 max-w-2xl leading-relaxed">
            Jika Anda mendapati kekeliruan data teknis, pelanggaran kode etik jurnalistik, atau hendak menggunakan Hak Jawab atas pemberitaan RumahCraft, silakan sampaikan secara tertulis kepada kami:
        </p>
        <div class="pt-2 flex flex-wrap gap-3 text-xs font-mono">
            <span class="px-3 py-2 bg-slate-800 border border-slate-700 rounded-lg text-slate-200">Email: redaksi@rumahcraft.id</span>
            <span class="px-3 py-2 bg-slate-800 border border-slate-700 rounded-lg text-slate-200">Subjek: [PENGADUAN PERS / HAK JAWAB]</span>
        </div>
    </div>

</div>
@endsection
