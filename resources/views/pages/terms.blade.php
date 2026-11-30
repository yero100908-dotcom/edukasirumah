@extends('layouts.app')

@section('title', 'Ketentuan Penggunaan — Syarat & Tata Tertib Portal RumahCraft')
@section('meta_description', 'Ketentuan penggunaan, batasan tanggung jawab teknis konstruksi, dan hak cipta materi edukasi RumahCraft.')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-14 space-y-10">

    <!-- Breadcrumb & Header -->
    <div class="space-y-3 pb-6 border-b border-slate-200">
        <nav class="flex items-center space-x-2 text-xs text-slate-500 font-medium">
            <a href="{{ route('home') }}" class="hover:text-[#C2410C] transition-colors">Beranda</a>
            <span class="text-slate-300">/</span>
            <span class="text-slate-800 font-semibold">Ketentuan Penggunaan</span>
        </nav>
        <span class="text-[11px] font-bold uppercase tracking-widest text-[#C2410C] block">Pedoman Hukum &amp; Layanan</span>
        <h1 class="font-editorial text-3xl sm:text-4xl font-bold text-slate-900 tracking-tight leading-tight">
            Ketentuan Penggunaan (Terms of Service)
        </h1>
        <p class="text-slate-600 text-sm sm:text-base leading-relaxed">
            Tata tertib akses informasi, batasan tanggung jawab teknis, dan etika pemanfaatan seluruh panduan, kalkulator, serta materi edukasi konstruksi di platform RumahCraft.
        </p>
        <div class="pt-2 flex flex-wrap items-center gap-4 text-xs text-slate-400">
            <span>Terakhir diperbarui: 26 November 2026</span>
            <span>&bull;</span>
            <span>Kepatuhan: Hukum Positif RI &amp; Standar Nasional Indonesia</span>
        </div>
    </div>

    <!-- Kotak Catatan Kunci / Disclaimer Teknis -->
    <div class="bg-amber-50 border border-amber-200 rounded-2xl p-5 sm:p-6 space-y-2 text-xs sm:text-sm text-amber-950 leading-relaxed">
        <div class="flex items-center space-x-2 font-display font-bold text-amber-900">
            <svg class="w-4 h-4 text-amber-700 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            <span>Pemberitahuan Penting Batasan Rekomendasi Lapangan:</span>
        </div>
        <p>
            Seluruh panduan di RumahCraft disusun berdasarkan standar teknik sipil dan literatur SNI untuk tujuan edukasi publik. Mengingat variasi daya dukung tanah, kualitas air tanah, serta iklim mikro setempat, pembaca disarankan tetap berkonsultasi dengan insinyur struktur berlisensi untuk pekerjaan struktural berisiko tinggi.
        </p>
    </div>

    <!-- Butir-Butir Ketentuan Rapi & Berwibawa -->
    <div class="space-y-6 text-sm text-slate-700 leading-relaxed font-sans">

        <!-- 1. Ruang Lingkup -->
        <section class="bg-white border border-slate-200 rounded-2xl p-6 sm:p-8 shadow-2xs space-y-3">
            <div class="flex items-center space-x-3">
                <span class="w-8 h-8 rounded-lg bg-orange-50 text-[#C2410C] font-bold text-sm flex items-center justify-center font-mono">01</span>
                <h2 class="font-editorial text-xl font-bold text-slate-900">Definisi Layanan &amp; Ruang Lingkup</h2>
            </div>
            <p>
                RumahCraft adalah portal referensi edukasi independen yang mempublikasikan jurnal teknik hunian, diagnosa kerusakan fisik bangunan, kalkulasi kebutuhan material, serta glosarium terminologi pertukangan. Layanan ini dapat diakses secara terbuka tanpa kewajiban biaya langganan.
            </p>
        </section>

        <!-- 2. Hak Kekayaan Intelektual -->
        <section class="bg-white border border-slate-200 rounded-2xl p-6 sm:p-8 shadow-2xs space-y-3">
            <div class="flex items-center space-x-3">
                <span class="w-8 h-8 rounded-lg bg-orange-50 text-[#C2410C] font-bold text-sm flex items-center justify-center font-mono">02</span>
                <h2 class="font-editorial text-xl font-bold text-slate-900">Hak Cipta &amp; Lisensi Konten</h2>
            </div>
            <p>
                Seluruh naskah, diagram alir diagnosa, infografis takaran adukan semen, dan materi multimedia yang diterbitkan di platform ini dilindungi oleh Undang-Undang Republik Indonesia Nomor 28 Tahun 2014 tentang Hak Cipta.
            </p>
            <ul class="list-disc list-inside space-y-1.5 text-slate-600 pl-2">
                <li><strong>Pengutipan Editorial:</strong> Diperkenankan mengutip cuplikan materi maksimal 25% dari total isi artikel dengan menyertakan kredit eksplisit dan tautan aktif (dofollow link) ke artikel rujukan asli di RumahCraft.</li>
                <li><strong>Larangan Scraping Otomatis:</strong> Dilarang mengambil data secara massal menggunakan bot, spider, scraper, atau perangkat otomatisasi tanpa izin tertulis dari manajemen redaksi RumahCraft.</li>
            </ul>
        </section>

        <!-- 3. Batasan Tanggung Jawab -->
        <section class="bg-white border border-slate-200 rounded-2xl p-6 sm:p-8 shadow-2xs space-y-3">
            <div class="flex items-center space-x-3">
                <span class="w-8 h-8 rounded-lg bg-orange-50 text-[#C2410C] font-bold text-sm flex items-center justify-center font-mono">03</span>
                <h2 class="font-editorial text-xl font-bold text-slate-900">Batasan Tanggung Jawab Teknis</h2>
            </div>
            <p>
                RumahCraft tidak bertanggung jawab atas kegagalan konstruksi, retak struktural, kebocoran lanjutan, atau kerugian finansial yang diakibatkan oleh salah interpretasi atas instruksi artikel, kekeliruan mutu material yang dibeli mandiri oleh pembaca, maupun kelalaian pelaksana di lapangan.
            </p>
            <p>
                Pekerjaan yang melibatkan keselamatan jiwa (seperti instalasi panel listrik utama, pembongkaran dinding penahan beban, atau pengecoran dak gantung) wajib dilakukan di bawah pengawasan tenaga ahli bersertifikasi K3 Konstruksi.
            </p>
        </section>

        <!-- 4. Etika Partisipasi -->
        <section class="bg-white border border-slate-200 rounded-2xl p-6 sm:p-8 shadow-2xs space-y-3">
            <div class="flex items-center space-x-3">
                <span class="w-8 h-8 rounded-lg bg-orange-50 text-[#C2410C] font-bold text-sm flex items-center justify-center font-mono">04</span>
                <h2 class="font-editorial text-xl font-bold text-slate-900">Etika Partisipasi &amp; Komentar Pembaca</h2>
            </div>
            <p>
                Kolom komentar dan forum tanya jawab dirancang sebagai ruang diskusi yang konstruktif dan santun. Redaksi berhak menyunting atau menghapus komentar yang mengandung:
            </p>
            <ul class="list-disc list-inside space-y-1 text-slate-600 pl-2">
                <li>Tautan promosi spam atau penipuan (phishing).</li>
                <li>Ujaran kebencian, pelecehan, atau sentimen SARA.</li>
                <li>Anjuran teknik berbahaya yang bertentangan dengan standar keselamatan umum.</li>
            </ul>
        </section>

        <!-- 5. Hukum yang Berlaku -->
        <section class="bg-white border border-slate-200 rounded-2xl p-6 sm:p-8 shadow-2xs space-y-3">
            <div class="flex items-center space-x-3">
                <span class="w-8 h-8 rounded-lg bg-orange-50 text-[#C2410C] font-bold text-sm flex items-center justify-center font-mono">05</span>
                <h2 class="font-editorial text-xl font-bold text-slate-900">Hukum yang Berlaku &amp; Domisili Hukum</h2>
            </div>
            <p>
                Ketentuan Penggunaan ini diatur dan ditafsirkan berdasarkan hukum Negara Kesatuan Republik Indonesia. Setiap sengketa yang timbul diselesaikan melalui musyawarah mufakat, atau melalui pengadilan negeri yang berwenang di wilayah hukum Jakarta Selatan.
            </p>
        </section>

    </div>

    <!-- Hubungi Bagian Legal -->
    <div class="bg-slate-900 text-white rounded-2xl p-6 sm:p-8 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-6">
        <div class="space-y-1">
            <h3 class="font-display font-bold text-lg text-white">Pertanyaan Mengenai Ketentuan Layanan?</h3>
            <p class="text-xs text-slate-400">Tim kepatuhan hukum dan redaksi kami siap melayani pertanyaan Anda.</p>
        </div>
        <a href="{{ route('pages.contact') }}" class="shrink-0 px-6 py-3 bg-[#C2410C] hover:bg-[#9A3412] text-white font-bold text-xs uppercase tracking-wider rounded-xl transition-colors shadow-sm">
            Hubungi Redaksi &rarr;
        </a>
    </div>

</div>
@endsection
