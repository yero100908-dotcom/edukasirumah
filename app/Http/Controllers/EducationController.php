<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Category;
use App\Models\Glossary;
use App\Models\MaintenanceChecklist;
use App\Models\Troubleshooting;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EducationController extends Controller
{
    /**
     * Peta alias slug kategori agar fleksibel dan ramah URL.
     */
    protected array $slugAliases = [
        'struktur-pondasi' => 'konstruksi-pondasi',
        'konstruksi-pondasi' => 'konstruksi-pondasi',
        'pipa-drainase' => 'instalasi-pipa-sanitasi',
        'instalasi-pipa-sanitasi' => 'instalasi-pipa-sanitasi',
        'finishing-proteksi' => 'keramik-lantai',
        'keramik-lantai' => 'keramik-lantai',
        'perawatan-rutin' => 'perawatan-rumah-tangga',
        'perawatan-rumah-tangga' => 'perawatan-rumah-tangga',
    ];

    /**
     * Master Direktori & Indeks Edukasi RumahCraft (/edukasi).
     */
    public function index(): View
    {
        $categories = Category::withCount(['articles' => fn ($q) => $q->published()])->get();

        // 4 Pilar Edukasi Utama beserta metadata kurasinya
        $pillars = [
            [
                'slug' => 'struktur-pondasi',
                'db_slug' => 'konstruksi-pondasi',
                'title' => 'Struktur & Pondasi',
                'tagline' => 'Ketahanan Beban, Tulangan Sloof & Kestabilan Tanah',
                'description' => 'Panduan komprehensif penentuan tipe pondasi batu kali, bore pile, footplat, sloof bertulang, kolom praktis, dan pencegahan dinding retak akibat tanah labil.',
                'subtopics' => ['Pondasi Batu Kali & Cakar Ayam', 'Sloof Praktis & Balok Gantung', 'Kolom & Ring Balk', 'Dinding Anti Retak Rambut', 'Karakteristik & Uji Tanah'],
                'color' => '#C2410C',
                'badge' => 'SNI 2847 Struktur Beton',
            ],
            [
                'slug' => 'pipa-drainase',
                'db_slug' => 'instalasi-pipa-sanitasi',
                'title' => 'Instalasi Pipa & Drainase',
                'tagline' => 'Gradien Gravitasi, Sirkulasi Venting & Bebas Sumbatan',
                'description' => 'Standarisasi kemiringan jalur buangan air kotor, pipa hawa pencegah bau got, sistem pemisah lemak (grease trap), serta instalasi air bersih bertekanan stabil.',
                'subtopics' => ['Kemiringan Jalur Buangan (1-2%)', 'Pipa Hawa (Vent Pipe) Anti Siphon', 'Grease Trap & Saluran Lemak', 'Bak Kontrol & Pipa Resapan', 'Pipa Suplai Air Bersih & Pompa'],
                'color' => '#0F4C5C',
                'badge' => 'SNI 8153 Sistem Plumbing',
            ],
            [
                'slug' => 'finishing-proteksi',
                'db_slug' => 'keramik-lantai',
                'title' => 'Finishing & Proteksi Bangunan',
                'tagline' => 'Presisi Keramik/Granit, Nat Tahan Jamur & Waterproofing',
                'description' => 'Teknik pemasangan lantai tanpa kopong, mortar perekat instan, aplikasi lapisan kedap air di kamar mandi dan dak atap, serta pencegahan rembesan dinding transram.',
                'subtopics' => ['Pemasangan Granit & Keramik Anti Kopong', 'Nat Kedap Air & Anti Jamur', 'Waterproofing Dak & Kamar Mandi', 'Plesteran Transram Anti Rembes', 'Perawatan Permukaan & Cat'],
                'color' => '#2A5C82',
                'badge' => 'Standar Presisi Material',
            ],
            [
                'slug' => 'perawatan-rutin',
                'db_slug' => 'perawatan-rumah-tangga',
                'title' => 'Perawatan Rutin (Maintenance)',
                'tagline' => 'Checklist Berkala, Deteksi Dini & Umur Pakai Komponen',
                'description' => 'Jadwal inspeksi berkala mandiri, prosedur kuras berkala pipa dan grease trap, pembersihan talang atap jelang musim hujan, dan estimasi usia material rumah.',
                'subtopics' => ['Checklist Inspeksi Bulanan & Tahunan', 'Perawatan Pipa & Pembersihan Lemak', 'Inspeksi Bocor Atap & Talang Air', 'Pengecekan Kebocoran Air Mandiri', 'Estimasi Umur Pakai Komponen'],
                'color' => '#15803D',
                'badge' => 'Pemeliharaan Preventif',
            ],
        ];

        // Hitung artikel published per pilar
        foreach ($pillars as &$p) {
            $cat = $categories->firstWhere('slug', $p['db_slug']);
            $p['articles_count'] = $cat ? $cat->articles_count : 0;
            $p['category_id'] = $cat ? $cat->id : null;
        }

        // Ambil 6 panduan terpopuler lintas edukasi
        $featuredGuides = Article::published()
            ->with(['category', 'tags'])
            ->orderByDesc('views_count')
            ->take(6)
            ->get();

        return view('education.index', compact('pillars', 'featuredGuides', 'categories'));
    }

    /**
     * Halaman Pilar / Kategori Edukasi Spesifik (/edukasi/{slug}).
     */
    public function category(Request $request, string $slug): View
    {
        $dbSlug = $this->slugAliases[$slug] ?? $slug;
        $category = Category::where('slug', $dbSlug)->firstOrFail();

        // Ambil data kurasi teknis khusus pilar ini
        $curation = $this->getPillarCuration($dbSlug);

        // Ambil artikel dalam kategori ini
        $query = Article::published()
            ->where('category_id', $category->id)
            ->with(['tags', 'admin']);

        // Filter kata kunci dalam kategori jika ada
        $q = trim((string) $request->input('q', ''));
        if (!empty($q)) {
            $query->where(function ($sub) use ($q) {
                $sub->where('title', 'like', "%{$q}%")
                    ->orWhere('excerpt', 'like', "%{$q}%")
                    ->orWhere('content', 'like', "%{$q}%");
            });
        }

        // Filter tag jika dipilih
        $tagSlug = $request->input('tag');
        if (!empty($tagSlug)) {
            $query->whereHas('tags', fn ($t) => $t->where('slug', $tagSlug));
        }

        $articles = $query->latest('published_at')->paginate(9)->withQueryString();

        // Kategori lain untuk navigasi silang
        $otherCategories = Category::where('id', '!=', $category->id)
            ->withCount(['articles' => fn ($q) => $q->published()])
            ->get();

        return view('education.category', compact(
            'category',
            'curation',
            'articles',
            'q',
            'tagSlug',
            'otherCategories',
            'slug'
        ));
    }

    /**
     * Halaman Pusat Diagnosa Masalah Rumah & Troubleshooting (/panduan-masalah).
     */
    public function troubleshooting(Request $request): View
    {
        $selectedZone = $request->input('zona', 'all');
        $query = Troubleshooting::where('is_active', true)->orderBy('order');

        if ($selectedZone !== 'all') {
            $query->where('zone_slug', $selectedZone);
        }

        $issues = $query->get()->toArray();
        if (empty($issues) && Troubleshooting::count() === 0) {
            $issues = $this->getTroubleshootingData();
            if ($selectedZone !== 'all') {
                $issues = array_filter($issues, fn ($i) => $i['zone_slug'] === $selectedZone);
            }
        }

        return view('education.troubleshooting', compact('issues', 'selectedZone'));
    }

    /**
     * Halaman Glosarium Istilah Teknis Konstruksi & Utilitas (/glosarium).
     */
    public function glossary(Request $request): View
    {
        $selectedLetter = strtoupper(trim((string) $request->input('huruf', 'all')));
        $query = Glossary::where('is_active', true)->orderBy('term');

        if ($selectedLetter !== 'ALL' && !empty($selectedLetter)) {
            $query->where('letter', $selectedLetter);
        }

        $terms = $query->get()->toArray();
        if (empty($terms) && Glossary::count() === 0) {
            $terms = $this->getGlossaryData();
            if ($selectedLetter !== 'ALL' && !empty($selectedLetter)) {
                $terms = array_filter($terms, fn ($t) => strtoupper(substr($t['term'], 0, 1)) === $selectedLetter);
            }
        }

        return view('education.glossary', compact('terms', 'selectedLetter'));
    }

    /**
     * Halaman Checklist Perawatan Rutin & Estimasi Umur Pakai (/checklist-perawatan).
     */
    public function maintenanceChecklist(): View
    {
        $checklists = $this->getMaintenanceChecklistData();
        $dbItems = MaintenanceChecklist::where('is_active', true)->orderBy('order')->get();

        if ($dbItems->isNotEmpty()) {
            foreach ($dbItems as $dbItem) {
                $periodKey = $dbItem->period === 'enam_bulanan' ? 'semesteran' : $dbItem->period;
                if (isset($checklists[$periodKey])) {
                    $taskText = $dbItem->title . ($dbItem->description ? ': ' . $dbItem->description : '');
                    $exists = false;
                    foreach ($checklists[$periodKey]['items'] as $it) {
                        if (str_contains($it['task'] ?? '', $dbItem->title)) {
                            $exists = true;
                            break;
                        }
                    }
                    if (!$exists) {
                        $checklists[$periodKey]['items'][] = [
                            'id' => 'db-' . $dbItem->id,
                            'task' => $taskText,
                        ];
                    }
                }
            }
        }

        $lifespans = $this->getComponentLifespans();

        return view('education.checklist', compact('checklists', 'lifespans'));
    }

    /**
     * Database kurasi teknis pilar edukasi.
     */
    protected function getPillarCuration(string $dbSlug): array
    {
        $data = [
            'konstruksi-pondasi' => [
                'pillar_name' => 'Struktur & Pondasi',
                'hero_subtitle' => 'Kaidah Beban, Kedalaman Galian, Tulangan Sloof & Kestabilan Tanah',
                'summary' => 'Struktur adalah tulang punggung sebuah rumah. Setiap retak atau kemiringan yang muncul pada dinding bukan semata-mata masalah plesteran, melainkan indikasi dari pergerakan tanah atau ketidaksempurnaan sambungan sloof dan pondasi. Halaman ini merangkum kaidah mekanika dasar, standar pembesian, dan komposisi campuran cor yang wajib dipatuhi.',
                'standards' => [
                    ['parameter' => 'Kedalaman Pondasi Batu Kali', 'value' => '60 — 100 cm', 'note' => 'Wajib mencapai lapisan tanah keras (padas/lempung padat)'],
                    ['parameter' => 'Rasio Campuran Sloof Bertulang', 'value' => '1 : 2 : 3', 'note' => '1 Semen : 2 Pasir Cor : 3 Split (K-175 hingga K-225)'],
                    ['parameter' => 'Panjang Lewatan Tulangan (Overlap)', 'value' => '40 x Diameter', 'note' => 'Besi 10mm overlap min. 40cm pada sambungan sudut/balok'],
                    ['parameter' => 'Plesteran Dinding Transram Kedap Air', 'value' => 'Rasio 1 : 2', 'note' => 'Setinggi 20-30 cm di atas lantai untuk cegah air tanah naik'],
                ],
                'checklists' => [
                    'Pastikan galian pondasi bersih dari humus dan lumpur sebelum gelar pasir urug setebal 5-10 cm.',
                    'Gunakan pasangan batu kosong (aanstamping) tanpa spesi semen di dasar pondasi sebagai drainase air tanah.',
                    'Besi tulangan utama minimal 4 batang diameter 10mm dengan sengkang (begel) diameter 6mm berjarak 15 cm.',
                    'Selalu buat angkur besi penjangkar dari pondasi batu kali yang terikat ke tulangan sloof setiap jarak 1 - 1.5 meter.',
                    'Lakukan pemadatan tanah urug berlapis (maksimal 20cm per lapis) dengan alat pemadat/stamper sebelum cor lantai kerja.',
                ],
                'common_failures' => [
                    [
                        'issue' => 'Retak Miring/Diagonal 45° pada Sudut Pintu/Jendela',
                        'cause' => 'Penurunan pondasi sepihak (*differential settlement*) akibat tanah labil atau ketiadaan balok lintel/kolom praktis.',
                        'urgency' => 'Kritis',
                    ],
                    [
                        'issue' => 'Retak Rambut Horizontal Sejajar Lantai',
                        'cause' => 'Penyusutan spesi plesteran atau ketidakterikatan dinding bata dengan sloof akibat kurang angkur.',
                        'urgency' => 'Sedang',
                    ],
                    [
                        'issue' => 'Dinding Bawah Lembab & Cat Mengelupas',
                        'cause' => 'Tidak dipasang adukan transram kedap air (1:2) di atas sloof, menyebabkan air tanah merembes secara kapiler.',
                        'urgency' => 'Sedang',
                    ],
                ],
            ],

            'instalasi-pipa-sanitasi' => [
                'pillar_name' => 'Instalasi Pipa & Drainase',
                'hero_subtitle' => 'Kemiringan Gradien, Pipa Hawa, Perangkap Bau & Pencegahan Lemak',
                'summary' => 'Kegagalan instalasi pipa adalah momok terbesar pemilik rumah karena biayanya yang mahal saat harus membongkar keramik lantai. Mengalirkan air limbah bukan hanya soal gravitasi, melainkan keseimbangan tekanan udara dan pemisahan kotoran padat serta lemak dapur sebelum masuk ke jalur kota.',
                'standards' => [
                    ['parameter' => 'Kemiringan Ideal Pipa Air Kotor', 'value' => '1% — 2%', 'note' => 'Turun 1 sampai 2 cm per 1 meter panjang pipa horizontal'],
                    ['parameter' => 'Diameter Minimum Pipa Kloset', 'value' => '3 — 4 Inch (D/AW)', 'note' => 'Gunakan pipa tebal tipe D atau AW agar tidak mudah retak'],
                    ['parameter' => 'Elevasi Pipa Hawa (Vent Pipe)', 'value' => 'Min. +15 cm', 'note' => 'Lebih tinggi dari bibir overflow wastafel/kloset'],
                    ['parameter' => 'Radius Sudut Belokan Pipa', 'value' => 'Maks. 45 Derajat', 'note' => 'Gunakan 2x Knee 45° alih-alih 1x Knee 90° tajam'],
                ],
                'checklists' => [
                    'Jalur pipa air kotor horizontal wajib memiliki kemiringan teratur 1-2 cm per meter, jangan bergelombang.',
                    'Setiap belokan tajam harus menggunakan fitting Knee 45 derajat (atau gabungan 2x 45) agar aliran tidak terhambat.',
                    'Pipa pembuangan wastafel dapur wajib dilengkapi Grease Trap sebelum dialirkan ke saluran drainase luar.',
                    'Wajib memasang pipa ventilasi udara (vent pipe) tegak lurus ke atas atap agar air siphon tidak tersedot dan bau got tidak keluar.',
                    'Sediakan lubang kontrol pembersih (Clean Out) di setiap ujung jalur pipa panjang atau percabangan utama.',
                ],
                'common_failures' => [
                    [
                        'issue' => 'Saluran Wastafel Dapur Mampet Berulang',
                        'cause' => 'Pembekuan minyak goreng/lemak hewani di dinding pipa PVC karena dibilas langsung dengan sabun tanpa grease trap.',
                        'urgency' => 'Kritis',
                    ],
                    [
                        'issue' => 'Kloset Berbunyi "Glek-Glek" & Bau Got Masuk',
                        'cause' => 'Ketiadaan vent pipe sehingga terjadi tekanan negatif (*siphon effect*) yang menyedot air genangan penyekat bau.',
                        'urgency' => 'Sedang',
                    ],
                    [
                        'issue' => 'Air Menggenang Lama di Lantai Kamar Mandi',
                        'cause' => 'Kemiringan lantai plesteran kurang dari 1% mengarah ke floor drain atau pipa pembuang terlalu datar.',
                        'urgency' => 'Ringan',
                    ],
                ],
            ],

            'keramik-lantai' => [
                'pillar_name' => 'Finishing & Proteksi Bangunan',
                'hero_subtitle' => 'Pemasangan Granit/Keramik, Perekat Mortar, Nat Kedap Air & Lapisan Waterproofing',
                'summary' => 'Finishing adalah wajah dari hunian yang bersentuhan langsung dengan aktivitas harian penghuni. Pemasangan keramik bukan sekadar memasang kotak secara lurus, namun menyangkut manajemen kelembapan, rongga udara di balik ubin, serta elastisitas sambungan nat saat menghadapi pemuaian suhu.',
                'standards' => [
                    ['parameter' => 'Lebar Celah Nat Minimal Granit', 'value' => '1.5 — 2.0 mm', 'note' => 'Mencegah ubin meledak (popping) saat siang hari terik'],
                    ['parameter' => 'Perendaman Keramik Konvensional', 'value' => '30 — 60 Menit', 'note' => 'Kecuali homogeneous tile / granit yang wajib pakai mortar instan'],
                    ['parameter' => 'Aplikasi Waterproofing Semen Dak', 'value' => '2 Lapis Bersilang', 'note' => 'Lapisan kedua diaplikasikan tegak lurus arah lapisan pertama'],
                    ['parameter' => 'Kemiringan Lantai Kamar Mandi', 'value' => 'Min. 1% — 1.5%', 'note' => 'Air harus mengalir bebas ke floor drain tanpa genangan'],
                ],
                'checklists' => [
                    'Uji ketukan keramik setelah 24 jam pemasangan; seluruh permukaan tidak boleh bersuara kopong/nyaring.',
                    'Untuk granit atau ubin berukuran besar (60x60 ke atas), selalu gunakan mortar instan thinbed dan trowel bergigi.',
                    'Jangan mengisi semen nat sebelum mortar perekat mengering sempurna (minimal 24 hingga 48 jam).',
                    'Di area basah (kamar mandi/balkon), waterproofing wajib dinaikkan setinggi 20-30 cm di dinding keliling (plint).',
                    'Gunakan pengisi nat berbasis epoxy atau semen polimer anti-jamur untuk area basah dan lantai dapur.',
                ],
                'common_failures' => [
                    [
                        'issue' => 'Keramik Meledak dan Terangkat dari Lantai (Popping)',
                        'cause' => 'Pemasangan adukan kopong dipadu ketiadaan celah nat (nat terlalu rapat) sehingga ubin memuai saling dorong.',
                        'urgency' => 'Kritis',
                    ],
                    [
                        'issue' => 'Rembesan Air Tembus ke Dinding Ruang Sebelah Kamar Mandi',
                        'cause' => 'Lapisan waterproofing kamar mandi tidak dinaikkan ke dinding plint atau nat semen telah retak terkikis air sabun.',
                        'urgency' => 'Kritis',
                    ],
                    [
                        'issue' => 'Nat Keramik Cepat Menghitam & Berlumut',
                        'cause' => 'Penggunaan bubuk semen putih biasa tanpa polimer anti-jamur di lingkungan yang lembab terus menerus.',
                        'urgency' => 'Ringan',
                    ],
                ],
            ],

            'perawatan-rumah-tangga' => [
                'pillar_name' => 'Perawatan Rutin (Maintenance)',
                'hero_subtitle' => 'Checklist Berkala, Deteksi Dini Kebocoran & Siklus Umur Komponen',
                'summary' => 'Rumah yang awet bukan dibangun lalu dibiarkan begitu saja. Kerusakan struktural bernilai puluhan juta rupiah umumnya bermula dari rembesan kecil atau tumpukan sampah yang diabaikan selama berbulan-bulan. Perawatan rutin preventif terbukti menghemat hingga 80% biaya perbaikan jangka panjang.',
                'standards' => [
                    ['parameter' => 'Interval Kuras Perangkap Lemak', 'value' => '1 — 2 Minggu Sekali', 'note' => 'Angkat lapisan lemak padat mengambang sebelum mengeras'],
                    ['parameter' => 'Inspeksi Talang & Dak Beton Atap', 'value' => '2 Kali Setahun', 'note' => 'Menjelang awal musim hujan (Oktober) dan akhir (April)'],
                    ['parameter' => 'Pengecekan Kebocoran Pipa Tersembunyi', 'value' => '1 Bulan Sekali', 'note' => 'Uji putaran meteran PDAM saat seluruh kran ditutup rapat'],
                    ['parameter' => 'Siklus Repaint & Sealer Eksterior', 'value' => '3 — 5 Tahun', 'note' => 'Perbarui sebelum cat mengapur atau timbul retak rambut'],
                ],
                'checklists' => [
                    'Lakukan dry wiping (lap tisu) pada wajan dan piring berminyak sebelum dicuci dengan air sabun.',
                    'Bersihkan saringan kotoran floor drain kamar mandi dari rambut rontok setiap minggu.',
                    'Periksa dak atap beton dari genangan air atau retak rambut sebelum musim penghujan tiba.',
                    'Putar seluruh stopkeran dan valve air utama secara berkala agar mekanisme katup tidak macet akibat karat.',
                    'Periksa elastisitas karet seal kloset duduk untuk mencegah kebocoran tangki air pembilas yang tidak disadari.',
                ],
                'common_failures' => [
                    [
                        'issue' => 'Plafon Gypsum Jebol Mendadak Akibat Air Rembes',
                        'cause' => 'Talang seng/karpet atap berlubang atau dak beton tersumbat dedaunan kering yang tidak dibersihkan.',
                        'urgency' => 'Kritis',
                    ],
                    [
                        'issue' => 'Tagihan Air PDAM Membengkak Tajam',
                        'cause' => 'Kebocoran halus pada pelampung toren air atau seal katup kloset yang terus menetes 24 jam.',
                        'urgency' => 'Sedang',
                    ],
                    [
                        'issue' => 'Lantai Kayu / Parquet Menggelembung & Lapuk',
                        'cause' => 'Kondensasi udara lembab lantai atau rembesan pipa instalasi di balik dinding yang lambat terdeteksi.',
                        'urgency' => 'Sedang',
                    ],
                ],
            ],
        ];

        return $data[$dbSlug] ?? $data['konstruksi-pondasi'];
    }

    /**
     * Data Pusat Diagnosa Masalah Rumah (Troubleshooting Hub).
     */
    protected function getTroubleshootingData(): array
    {
        return [
            [
                'id' => 'prob-1',
                'zone' => 'Struktur & Dinding',
                'zone_slug' => 'struktur',
                'title' => 'Retak Rambut Diagonal 45 Derajat pada Dinding Bata',
                'severity' => 'Kritis',
                'symptoms' => 'Muncul garis retak miring dari sudut kusen pintu/jendela menjalar ke bawah atau ke sudut ruangan.',
                'root_cause' => 'Penurunan tanah sepihak (differential settlement) yang menekan pondasi, atau ketiadaan balok lintel penahan beban di atas kusen.',
                'quick_action' => 'Beri tanda pensil dan tanggal di ujung garis retak untuk memantau apakah retakan masih bergerak/bertambah lebar.',
                'permanent_fix' => 'Suntik epoxy injection jika struktur stabil, pasang kolom praktis tambahan atau perkuat perkuatan pondasi setempat dengan cakar ayam bila tanah amblas.',
                'related_article_slug' => 'anatomi-pondasi-batu-kali-kokoh-mencegah-dinding-retak-rambut',
            ],
            [
                'id' => 'prob-2',
                'zone' => 'Lantai & Keramik',
                'zone_slug' => 'lantai',
                'title' => 'Keramik Meledak, Terangkat, atau Kopong (Popping)',
                'severity' => 'Kritis',
                'symptoms' => 'Ubin keramik bersuara nyaring saat diinjak, mendadak terangkat membentuk busur tenda, atau meledak dengan suara keras.',
                'root_cause' => 'Pemuaian suhu panas tanpa adanya celah nat pemuaian (*expansion joint*), serta penggunaan adukan pasir semen manual yang tidak merata di bawah keramik.',
                'quick_action' => 'Amankan pecahan keramik tajam, tutupi area terbuka dengan triplek atau terpal agar tidak melukai penghuni rumah.',
                'permanent_fix' => 'Bongkar ubin yang kopong hingga ke lapisan dasar plesteran, pasang kembali menggunakan mortar instan khusus keramik, dan sisakan nat minimal 1.5 - 2 mm.',
                'related_article_slug' => 'teknik-pemasangan-keramik-lantai-anti-kopong-popping',
            ],
            [
                'id' => 'prob-3',
                'zone' => 'Pipa & Saluran',
                'zone_slug' => 'pipa',
                'title' => 'Saluran Pembuangan Wastafel Dapur Mampet & Menggenang',
                'severity' => 'Sedang',
                'symptoms' => 'Air cucian piring turun sangat lambat, mengeluarkan gelembung udara berbau busuk lemak masakan.',
                'root_cause' => 'Pengendapan minyak goreng dan sisa kuah berlemak yang membeku menjadi gumpalan sabun padat (fatberg) di dalam pipa PVC.',
                'quick_action' => 'Siram dengan air panas mendidih dicampur sabun cuci piring pekat, gunakan plunger (pompa karet sedot) untuk melonggarkan sumbatan.',
                'permanent_fix' => 'Pasang Grease Trap portabel di bawah bak cuci piring dan ubah kemiringan pipa buangan menjadi minimal 1-2 cm per meter lari.',
                'related_article_slug' => 'cara-benar-mengelola-lemak-sisa-makanan-cuci-piring-bebas-mampet',
            ],
            [
                'id' => 'prob-4',
                'zone' => 'Pipa & Saluran',
                'zone_slug' => 'pipa',
                'title' => 'Kloset Berbunyi "Glek-Glek" & Bau Got Tercium di Kamar Mandi',
                'severity' => 'Sedang',
                'symptoms' => 'Saat kloset disiram, air di floor drain atau wastafel ikut bergetar dan tercium aroma gas septic tank yang menusuk hidung.',
                'root_cause' => 'Jalur pembuangan tidak memiliki pipa ventilasi (vent pipe), sehingga aliran air kotor menyedot air genangan P-trap hingga kering (efek siphon).',
                'quick_action' => 'Siram air bersih ke dalam seluruh lubang floor drain dan wastafel agar leher angsa terisi air kembali sebagai penyekat bau.',
                'permanent_fix' => 'Pasang pipa hawa vertikal (Vent Pipe) berdiameter minimal 1.5 - 2 inch dari jalur utama menuju udara terbuka di atas atap rumah.',
                'related_article_slug' => 'panduan-standar-pemasangan-pipa-hawa-vent-pipe-anti-sedot-air-sifon',
            ],
            [
                'id' => 'prob-5',
                'zone' => 'Struktur & Dinding',
                'zone_slug' => 'struktur',
                'title' => 'Dinding Bawah Lembab, Berjamur, dan Cat Mengelupas',
                'severity' => 'Sedang',
                'symptoms' => 'Dinding pada ketinggian 0 - 40 cm di atas lantai terasa dingin, basah, plesteran berpasir, dan cat bergelembung lalu rontok.',
                'root_cause' => 'Gaya kapilaritas air tanah (rising damp) yang meresap naik akibat tidak dipasangnya plesteran transram 1:2 di atas balok sloof.',
                'quick_action' => 'Kupas cat yang rontok dan pasang kipas angin/dehumidifier untuk mengeringkan sementara dinding.',
                'permanent_fix' => 'Bobok plesteran lama setinggi 50 cm, aplikasikan dampproofing barrier (injeksi silane atau plesteran semen kedap air 1:2) sebelum dicat ulang dengan breathable masonry paint.',
                'related_article_slug' => 'cara-mengatasi-dinding-lembab-dan-cat-mengelupas-akibat-rembesan-air-tanah-1795494687',
            ],
            [
                'id' => 'prob-6',
                'zone' => 'Atap & Plafon',
                'zone_slug' => 'atap',
                'title' => 'Dak Atap Beton Bocor & Plafon Gypsum Bernoda Kuning Cokelat',
                'severity' => 'Kritis',
                'symptoms' => 'Tetesan air muncul saat hujan lebat, permukaan dak beton tergenang, plafon gypsum melandut atau berjamur.',
                'root_cause' => 'Retak rambut pada plat beton dak, kemiringan dak tidak mengarah ke pipa talang (*water ponding*), atau lapisan waterproofing yang getas dimakan sinar UV.',
                'quick_action' => 'Tampung tetesan air dengan ember dan lubangi kecil gypsum yang melandut agar beban air tidak meruntuhkan plafon seisi ruangan.',
                'permanent_fix' => 'Kupas waterproofing lama, tambal retak dengan sealant elastomeric/grout, buat plesteran screed kemiringan 1-2%, lalu aplikasikan 2 lapis waterproofing polyurethane tahan UV dengan penguat serat fiber.',
                'related_article_slug' => 'panduan-memilih-nat-keramik-perawatan-area-basah-anti-jamur',
            ],
        ];
    }

    /**
     * Data Glosarium Istilah Teknis Konstruksi & Utilitas (A - Z).
     */
    protected function getGlossaryData(): array
    {
        return [
            [
                'term' => 'Aanstamping',
                'category' => 'Struktur & Pondasi',
                'definition' => 'Susunan batu kali kosong yang dipasang tegak tanpa spesi adukan semen di dasar pondasi, berfungsi sebagai lapisan drainase peredam gerakan air tanah.',
                'example' => 'Ketebalan aanstamping umumnya dibuat 15 hingga 20 cm di atas pasir urug.',
            ],
            [
                'term' => 'Bekisting (Formwork)',
                'category' => 'Struktur & Pondasi',
                'definition' => 'Cetakan sementara yang dibuat dari papan kayu, multiplex, atau baja untuk menahan beton segar sampai mengeras mencapai kekuatan mandiri.',
                'example' => 'Bekisting balok baru boleh dibongkar setelah umur beton mencapai 21 - 28 hari.',
            ],
            [
                'term' => 'Clean Out (CO)',
                'category' => 'Instalasi Pipa & Sanitasi',
                'definition' => 'Tutup ulir kedap air pada pipa pembuangan yang dapat dibuka sewaktu-waktu untuk memasukkan kawat pembersih saat pipa mengalami sumbatan.',
                'example' => 'Clean Out wajib dipasang pada ujung saluran pembuangan utama dapur dan toilet.',
            ],
            [
                'term' => 'Expansion Joint (Tali Air Pemuaian)',
                'category' => 'Finishing & Lantai',
                'definition' => 'Celah terencana yang diisi material elastis (silicone sealant) di antara bidang keramik atau beton luas agar material dapat memuai dan menyusut tanpa retak.',
                'example' => 'Lantai granit luas wajib diberi expansion joint setiap bentang 5 hingga 6 meter.',
            ],
            [
                'term' => 'Grease Trap',
                'category' => 'Instalasi Pipa & Sanitasi',
                'definition' => 'Kotak perangkap lemak berskat yang memanfaatkan perbedaan massa jenis air dan minyak untuk mencegah lemak masakan masuk ke saluran pembuangan kota.',
                'example' => 'Grease trap stainless diletakkan persis di bawah bak cuci piring dapur.',
            ],
            [
                'term' => 'Kolom Praktis',
                'category' => 'Struktur & Pondasi',
                'definition' => 'Tiang beton bertulang berukuran seukuran tebal dinding bata (11x11 atau 15x15 cm) yang berfungsi mengikat dinding agar tidak roboh akibat gaya gempa atau angin.',
                'example' => 'Kolom praktis wajib dipasang setiap luas dinding mencapai 9 hingga 12 meter persegi.',
            ],
            [
                'term' => 'Mortar Instan',
                'category' => 'Finishing & Lantai',
                'definition' => 'Campuran siap pakai semen, pasir silika tergradasi presisi, dan aditif kimia polimer yang hanya perlu ditambahkan air bersih untuk merekatkan ubin atau hebel.',
                'example' => 'Pemasangan granit ukuran 60x60 ke atas wajib menggunakan mortar instan thinbed.',
            ],
            [
                'term' => 'P-Trap (Leher Angsa / Sifon)',
                'category' => 'Instalasi Pipa & Sanitasi',
                'definition' => 'Lekukan pipa pembuangan menyerupai huruf P atau U yang menampung air bersih sebagai penyekat udara agar gas beracun dan bau septic tank tidak masuk ke ruangan.',
                'example' => 'Setiap floor drain dan wastafel wajib memiliki P-Trap yang selalu terisi air.',
            ],
            [
                'term' => 'Popping',
                'category' => 'Finishing & Lantai',
                'definition' => 'Peristiwa meledak, terangkat, atau terlepasnya ubin keramik dari lantai akibat pemuaian suhu, perekat kopong, atau ketiadaan celah nat yang memadai.',
                'example' => 'Popping kerap terjadi pada musim kemarau saat perbedaan suhu siang dan malam sangat tajam.',
            ],
            [
                'term' => 'Ring Balk (Balok Gantung)',
                'category' => 'Struktur & Pondasi',
                'definition' => 'Balok beton bertulang horizontal yang dipasang di bagian paling atas dinding bata untuk mengunci seluruh kolom dan menjadi tumpuan rangka atap.',
                'example' => 'Ring balk mengikat seluruh ujung atas dinding menjadi satu kesatuan kaku.',
            ],
            [
                'term' => 'Sloof',
                'category' => 'Struktur & Pondasi',
                'definition' => 'Balok beton bertulang yang dipasang secara horizontal di atas pondasi batu kali untuk meratakan beban dinding dan mengikat kolom agar tidak bergerak sendiri-sendiri.',
                'example' => 'Ukuran sloof rumah satu lantai umumnya 15x20 cm dengan 4 batang tulangan 10mm.',
            ],
            [
                'term' => 'Transram',
                'category' => 'Struktur & Pondasi',
                'definition' => 'Pasangan bata dan plesteran dengan perbandingan adukan semen kaya (1 semen : 2 pasir) yang kedap air untuk mencegah rambatan kapiler air tanah ke dinding.',
                'example' => 'Transram dipasang setinggi 20-30 cm di atas lantai, atau 1.5 - 2 meter di area shower kamar mandi.',
            ],
            [
                'term' => 'Vent Pipe (Pipa Hawa)',
                'category' => 'Instalasi Pipa & Sanitasi',
                'definition' => 'Pipa vertikal yang menghubungkan saluran pembuangan air limbah dengan udara luar atap untuk menyeimbangkan tekanan atmosfer dan mencegah air P-Trap tersedot.',
                'example' => 'Vent pipe mencegah kloset mengeluarkan suara gelembung udara berbau saat disiram.',
            ],
            [
                'term' => 'Waterpass',
                'category' => 'Alat & Standar',
                'definition' => 'Alat ukur kerataan bidang horizontal dan vertikal yang menggunakan tabung cairan berisi gelembung udara presisi.',
                'example' => 'Tukang menggunakan waterpass untuk memastikan kemiringan pipa 1% dan kerataan permukaan keramik.',
            ],
            [
                'term' => 'Waterproofing',
                'category' => 'Finishing & Proteksi',
                'definition' => 'Lapisan kedap air yang diaplikasikan pada permukaan beton atau dinding (berbasis semen, bitumen, akrilik, atau polyurethane) untuk mencegah rembesan air.',
                'example' => 'Waterproofing dak atap wajib dilindungi plesteran screed agar tidak rusak terjemur matahari.',
            ],
        ];
    }

    /**
     * Data Checklist Perawatan Rutin & Estimasi Umur Pakai.
     */
    protected function getMaintenanceChecklistData(): array
    {
        return [
            'bulanan' => [
                'period' => 'Checklist Bulanan (Rutinitas Ringan)',
                'desc' => 'Tindakan pencegahan dini untuk mencegah penumpukan kotoran dan sumbatan saluran.',
                'items' => [
                    ['id' => 'm1', 'task' => 'Kuras & bersihkan endapan lemak pada wadah Grease Trap wastafel dapur.'],
                    ['id' => 'm2', 'task' => 'Angkat saringan floor drain kamar mandi dan bersihkan gumpalan rambut rontok.'],
                    ['id' => 'm3', 'task' => 'Uji kebocoran pipa tersembunyi: tutup semua kran, amati apakah jarum meteran PDAM tetap berputar.'],
                    ['id' => 'm4', 'task' => 'Bilas saluran pembuangan dapur dengan 1 teko air panas mendidih untuk melarutkan sisa lemak.'],
                    ['id' => 'm5', 'task' => 'Periksa apakah ada rembesan air pada stopkeran wastafel, selang fleksibel, atau kloset.'],
                ],
            ],
            'semesteran' => [
                'period' => 'Checklist 6 Bulanan (Tengah Tahunan)',
                'desc' => 'Pembersihan area luar ruangan dan pencegahan kebocoran atap sebelum musim hujan.',
                'items' => [
                    ['id' => 's1', 'task' => 'Bersihkan dak atap beton dan talang air dari endapan pasir, lumut, dan daun kering.'],
                    ['id' => 's2', 'task' => 'Periksa kondisi nat keramik di area basah kamar mandi; tambal jika ada celah nat yang rontok.'],
                    ['id' => 's3', 'task' => 'Buka tutup Clean Out (CO) dan siram dengan selang air bertekanan untuk membilas endapan pipa.'],
                    ['id' => 's4', 'task' => 'Periksa sealant silikon di sekeliling bak cuci piring, kusen aluminium, dan kaca jendela luar.'],
                    ['id' => 's5', 'task' => 'Beri pelumas pelindung karat pada engsel pintu utama, gembok pagar, dan rel pintu geser.'],
                ],
            ],
            'tahunan' => [
                'period' => 'Checklist Tahunan (Inspeksi Menyeluruh)',
                'desc' => 'Audit ketahanan struktur, instalasi utilitas listrik, dan perlindungan eksterior rumah.',
                'items' => [
                    ['id' => 'y1', 'task' => 'Inspeksi seluruh dinding rumah dari tanda-tanda retak rambut baru atau penurunan pondasi.'],
                    ['id' => 'y2', 'task' => 'Periksa permukaan dak beton dan genteng; aplikasikan ulang lapisan waterproofing jika getas.'],
                    ['id' => 'y3', 'task' => 'Buka bak kontrol luar dan periksa ketinggian lumpur septic tank; jadwalkan sedot bila penuh.'],
                    ['id' => 'y4', 'task' => 'Periksa kondisi plafon gypsum di seluruh ruangan dari kemungkinan noda rembesan atap tersembunyi.'],
                    ['id' => 'y5', 'task' => 'Uji tombol pengaman ELCB / MCB pada panel listrik rumah untuk memastikan proteksi anti sengatan.'],
                ],
            ],
        ];
    }

    /**
     * Data Estimasi Umur Pakai Komponen Rumah & Indikator Penggantian.
     */
    protected function getComponentLifespans(): array
    {
        return [
            [
                'component' => 'Waterproofing Dak Beton (Semen/Akrilik)',
                'lifespan' => '3 — 5 Tahun',
                'indicator' => 'Permukaan mengapur, mengelupas, atau timbul retak rambut yang rembes saat hujan deras.',
                'action' => 'Kupas lapisan getas, tambal retak dengan sealant, lapisi 2x waterproofing baru berserat fiber.',
            ],
            [
                'component' => 'Nat Keramik Kamar Mandi (Tile Grout)',
                'lifespan' => '3 — 6 Tahun',
                'indicator' => 'Garis nat menghitam berjamur permanen, terkikis cekung, atau air merembes ke dinding sebelah.',
                'action' => 'Kikis nat lama sedalam 2-3 mm dengan kape nat, isi ulang dengan semen nat epoxy tahan asam kimia.',
            ],
            [
                'component' => 'Sealant Silikon Kusen & Sanitary',
                'lifespan' => '2 — 4 Tahun',
                'indicator' => 'Silikon mengeras, menguning, retak, atau terlepas dari celah aluminium/keramik.',
                'action' => 'Kupas bersih silikon lama dengan cutter, bersihkan residu dengan alkohol, aplikasikan silikon netral baru.',
            ],
            [
                'component' => 'Cat Tembok Eksterior Weatherproof',
                'lifespan' => '4 — 7 Tahun',
                'indicator' => 'Warna memudar, serbuk cat menempel di tangan saat diraba (chalking), atau timbul jamur jamur hitam.',
                'action' => 'Cuci dinding dengan waterjet bertekanan, lapisi wall sealer/primer alkali, timpa 2 lapis cat eksterior.',
            ],
            [
                'component' => 'Selang Fleksibel & Valve Stopkeran',
                'lifespan' => '3 — 5 Tahun',
                'indicator' => 'Anyaman kawat baja berkarat, karet seal di dalam mengeras dan menetes halus tanpa henti.',
                'action' => 'Ganti selang fleksibel baru berlapis stainless 304 dan beri seal tape pada drat penyambung.',
            ],
            [
                'component' => 'Pipa PVC Saluran Pembuangan (Tipe AW/D)',
                'lifespan' => '15 — 25 Tahun',
                'indicator' => 'Pipa rapuh getas terkena paparan sinar matahari langsung atau sambungan lem pipa bocor.',
                'action' => 'Ganti bagian pipa yang getas, gunakan sambungan soket baru dan lem PVC berkualitas tinggi.',
            ],
        ];
    }
}
