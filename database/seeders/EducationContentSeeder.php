<?php

namespace Database\Seeders;

use App\Models\Glossary;
use App\Models\MaintenanceChecklist;
use App\Models\Troubleshooting;
use Illuminate\Database\Seeder;

class EducationContentSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Data Diagnosa Masalah / Troubleshooting
        $issues = [
            [
                'title' => 'Dinding Retak Diagonal di Dekat Sudut Kusen Pintu/Jendela',
                'zone' => 'Struktur & Pondasi',
                'zone_slug' => 'struktur',
                'urgency_level' => 'Kritis',
                'symptoms' => 'Muncul garis retak miring 45 derajat dari sudut kusen pintu/jendela menjalar ke arah bawah atau atas. Pintu terasa seret atau sulit ditutup.',
                'causes' => 'Penurunan pondasi setempat (differential settlement) pada satu sisi tanah, atau tiadanya kolom praktis pengikat di tepi bukaan dinding.',
                'emergency_fix' => 'Tandai ujung retakan dengan spidol bertanggal. Amati apakah retakan memanjang lebih dari 1 mm per minggu (pantau pergerakan aktif).',
                'permanent_fix' => 'Suntik epoxy/injeksi semen grouting jika retak non-struktural, atau perkuatan pondasi bawah (underpinning) dan penambahan kolom penguat di tepi kusen.',
                'article_slug' => 'anatomi-pondasi-batu-kali-yang-kokoh-mencegah-dinding-retak-rambut-di-tanah-labil',
                'order' => 1,
            ],
            [
                'title' => 'Keramik Lantai Menggelembung, Bersuara Kopong & Meledak (Popping)',
                'zone' => 'Lantai & Keramik',
                'zone_slug' => 'lantai',
                'urgency_level' => 'Sedang',
                'symptoms' => 'Keramik lantai terangkat membentuk busur tenda, berbunyi nyaring "teng-teng" saat diketok koin, dan akhirnya pecah retak serempak.',
                'causes' => 'Tidak adanya celah muai (expansion joint) pada perimeter ruangan, pemasangan tanpa nat yang cukup lebar, atau spesi semen kurang rekat.',
                'emergency_fix' => 'Beri lakban silang pada keramik yang terangkat agar pecahan tidak mencelat melukai kaki saat meledak mendadak.',
                'permanent_fix' => 'Bongkar keramik yang kopong, bersihkan dasar plesteran, dan pasang kembali menggunakan perekat mortar instan tipis (thinbed) dengan spasi nat minimal 2-3 mm.',
                'article_slug' => 'teknik-pemasangan-keramik-lantai-agar-tidak-kopong-dan-terangkat-popping',
                'order' => 2,
            ],
            [
                'title' => 'Bau Busuk Selokan Menguar dari Floor Drain Kamar Mandi',
                'zone' => 'Instalasi Pipa & Sanitasi',
                'zone_slug' => 'pipa',
                'urgency_level' => 'Sedang',
                'symptoms' => 'Kamar mandi selalu berbau gas got menyengat terutama saat malam hari atau setelah toilet dibilas air dalam volume besar.',
                'causes' => 'Air perangkap leher angsa (water seal trap) pada floor drain kering atau tersedot keluar karena instalasi pipa tidak memiliki pipa hawa (vent pipe).',
                'emergency_fix' => 'Siram floor drain dengan 2 gayung air bersih agar leher angsa terisi kembali sebagai penyekat gas selokan.',
                'permanent_fix' => 'Ganti saringan floor drain dengan tipe mangkok katup magnetik (smart drain anti-odor) dan pasang pipa vent vertikal menembus atap.',
                'article_slug' => 'panduan-standar-pemasangan-pipa-hawa-vent-pipe-anti-sedot-air-sifon',
                'order' => 3,
            ],
            [
                'title' => 'Air Sink Cuci Piring Mengalir Sangat Lambat & Terkadang Meluap',
                'zone' => 'Instalasi Pipa & Sanitasi',
                'zone_slug' => 'pipa',
                'urgency_level' => 'Sedang',
                'symptoms' => 'Air cucian piring menggenang di bak cuci, terdengar suara "gug-gug-gug" dari saringan, dan air limbah meluap dari sambungan bawah bak.',
                'causes' => 'Gumpalan minyak masakan dan lemak beku mengeras di sepanjang dinding pipa PVC berdiameter kecil (< 2 inci) atau pipa minim kemiringan.',
                'emergency_fix' => 'Tuang 2 panci air panas bersuhu 60-70°C dicampur sabun cuci piring pekat untuk melarutkan kerak lemak lunak permukaan.',
                'permanent_fix' => 'Gunakan kawat spiral pembersih pipa (drain snake), pasang unit grease trap portabel di bawah sink cuci piring, dan ganti pipa minimal 2.5 inci.',
                'article_slug' => 'cara-benar-mengelola-lemak-dan-sisa-makanan-saat-mencuci-piring-agar-pipa-dapur-tidak-mampet',
                'order' => 4,
            ],
            [
                'title' => 'Dinding Bawah Lembab, Jamuran & Cat Menggelembung Mengelupas',
                'zone' => 'Struktur & Pondasi',
                'zone_slug' => 'struktur',
                'urgency_level' => 'Sedang',
                'symptoms' => 'Cat menggelembung dan rontok seperti bedak di ketinggian 20-50 cm dari lantai, permukaan dingin lembap, dan tercium bau apek.',
                'causes' => 'Naiknya air tanah secara kapiler (rising damp) akibat lapisan plesteran transram kedap air (1 semen : 2 pasir) tidak ada atau retak.',
                'emergency_fix' => 'Kikis seluruh cat yang mengelupas dengan kape besi, biarkan dinding terbuka agar kelembaban terbebas ke udara ruangan.',
                'permanent_fix' => 'Kupas plesteran dinding hingga bata terlihat setinggi 50 cm dari lantai, lapisi semen waterproofing kristalisasi, plester ulang campuran kedap air.',
                'article_slug' => 'cara-mengatasi-dinding-lembab-dan-cat-mengelupas-akibat-rembesan-air-tanah-1795494687',
                'order' => 5,
            ],
            [
                'title' => 'Dak Beton Lantai Atas Rembes Menetes Menghitamkan Plafon Gypsum',
                'zone' => 'Finishing & Proteksi',
                'zone_slug' => 'atap',
                'urgency_level' => 'Kritis',
                'symptoms' => 'Muncul bercak air melingkar kuning kecokelatan di plafon gypsum lantai bawah saat hujan lebat, lama-kelamaan plafon melengkung dan jebol.',
                'causes' => 'Retak rambut pada plat dak beton lantai atas, kemiringan dak kurang curam (air menggenang), atau lapisan waterproofing telah lapuk terpapar UV.',
                'emergency_fix' => 'Lubangi titik terendah plafon gypsum dengan obeng agar air keluar terkontrol ke ember dan tidak menjalar merusak rangka plafon.',
                'permanent_fix' => 'Bersihkan permukaan dak dari lumut, temukan retak rambut, oles semen waterproofing berbasis polyurethane atau semen elastis serat fiber.',
                'article_slug' => 'panduan-memilih-nat-keramik-dan-perawatan-area-basah-agar-tidak-mudah-berjamur',
                'order' => 6,
            ],
        ];

        foreach ($issues as $issue) {
            Troubleshooting::updateOrCreate(
                ['title' => $issue['title']],
                $issue
            );
        }

        // 2. Data Glosarium Istilah Teknis
        $terms = [
            [
                'term' => 'Aanstamping',
                'category' => 'Struktur & Pondasi',
                'definition' => 'Pasangan batu kali kosong (tanpa adukan semen) yang disusun tegak di bawah pondasi utama, berfungsi mendistribusikan beban ke tanah serta menjadi saluran drainase air tanah.',
                'example' => 'Tukang menata batu kali berdiri setebal 20 cm untuk aanstamping sebelum memasang adukan pondasi.',
            ],
            [
                'term' => 'Bak Kontrol',
                'category' => 'Pipa & Drainase',
                'definition' => 'Kotak beton tertutup dengan dasar cekung yang dipasang pada belokan atau percabangan jalur pipa limbah untuk mempermudah pemantauan dan pembersihan endapan.',
                'example' => 'Bak kontrol wajib dibuat setiap jarak 6 meter pada saluran pipa buangan mendatar.',
            ],
            [
                'term' => 'Bore Pile',
                'category' => 'Struktur & Pondasi',
                'definition' => 'Jenis pondasi dalam berbentuk silinder beton bertulang yang dicor di tempat setelah tanah dibor hingga mencapai lapisan tanah keras.',
                'example' => 'Pada lahan sempit berimpitan dengan tetangga, pondasi bore pile dipilih karena minim getaran.',
            ],
            [
                'term' => 'Cleanout',
                'category' => 'Pipa & Drainase',
                'definition' => 'Fitting pipa PVC bertutup ulir kedap udara yang dipasang pada jalur buangan sebagai akses masuk kawat pembersih saat terjadi penyumbatan lemak.',
                'example' => 'Buka tutup cleanout di samping dinding dapur untuk melancarkan pipa tanpa membongkar keramik.',
            ],
            [
                'term' => 'DPC (Damp Proof Course)',
                'category' => 'Finishing & Proteksi',
                'definition' => 'Lapisan kedap air horizontal (berupa plesteran transram 1:2 atau lembaran aspal/bitumen) yang dipasang di atas sloof agar air tanah tidak merambat naik ke dinding.',
                'example' => 'Pemasangan DPC yang benar mencegah cat dinding menggelembung dan jamuran di musim hujan.',
            ],
            [
                'term' => 'Expansion Joint',
                'category' => 'Finishing & Proteksi',
                'definition' => 'Celah dilatasi elastis yang diisi dengan sealant silikon pada sela keramik atau dak beton untuk memberi ruang pemuaian suhu tanpa menyebabkan popping.',
                'example' => 'Setiap bentang lantai granit lebih dari 5 meter harus diberi expansion joint minimal 6 mm.',
            ],
            [
                'term' => 'Grease Trap',
                'category' => 'Pipa & Drainase',
                'definition' => 'Alat penyaring fisik berbentuk kotak bersekat yang memisahkan minyak dan lemak masakan dari air limbah dapur berdasarkan perbedaan berat jenis.',
                'example' => 'Kuras endapan lemak di dalam grease trap minimal dua minggu sekali ke kantong sampah kering.',
            ],
            [
                'term' => 'Kemiringan Saluran (Slope)',
                'category' => 'Pipa & Drainase',
                'definition' => 'Gradien kemiringan jalur buangan air limbah mendatar (standar 1-2%, atau turun 1-2 cm per meter panjang pipa) agar air dan kotoran padat mengalir seimbang.',
                'example' => 'Pipa limbah terlalu curam membuat air mengalir cepat meninggalkan kotoran padat mengering di pipa.',
            ],
            [
                'term' => 'Kolom Praktis',
                'category' => 'Struktur & Pondasi',
                'definition' => 'Tiang beton bertulang berdimensi minimal 11x11 cm atau 15x15 cm yang dipasang pada dinding bata setiap luasan maksimal 9-12 m² untuk menahan beban geser gempa.',
                'example' => 'Dinding tanpa kolom praktis rentan roboh saat terjadi gempa bumi berkekuatan sedang.',
            ],
            [
                'term' => 'Mortar Perekat Instan (Thinbed)',
                'category' => 'Finishing & Proteksi',
                'definition' => 'Campuran semen, pasir silika bergradasi presisi, dan aditif polimer sintetis yang hanya membutuhkan tambahan air untuk menempelkan keramik/granit secara kuat.',
                'example' => 'Gunakan roskam bergerigi saat mengaplikasikan mortar thinbed agar kontak rekat mencapai 100%.',
            ],
            [
                'term' => 'Nat Epoksi (Epoxy Grout)',
                'category' => 'Finishing & Proteksi',
                'definition' => 'Bahan pengisi sela keramik berbahan dasar resin epoksi dua komponen yang 100% kedap air, tahan cairan kimia pembersih keras, dan anti-jamur selamanya.',
                'example' => 'Area bilas shower yang sering lembap ideal menggunakan nat epoksi agar tidak perlu diisi ulang tiap tahun.',
            ],
            [
                'term' => 'Pipa Hawa (Vent Pipe)',
                'category' => 'Pipa & Drainase',
                'definition' => 'Pipa vertikal yang terhubung ke sistem pembuangan air kotor menuju atap terbuka untuk menyeimbangkan tekanan udara pipa dan mencegah efek hisap sifon.',
                'example' => 'Pemasangan vent pipe mencegah bau selokan menyengat masuk ke dalam kamar tidur utama.',
            ],
            [
                'term' => 'Popping Lantai',
                'category' => 'Finishing & Proteksi',
                'definition' => 'Fenomena terangkat dan pecahnya ubin keramik secara tiba-tiba akibat tekanan muai panas tanah yang tidak terakomodasi oleh celah nat yang cukup.',
                'example' => 'Keramik lantai dapur mengalami popping saat siang hari terik karena nat terisi semen padat tanpa celah.',
            ],
            [
                'term' => 'Sloof Bertulang',
                'category' => 'Struktur & Pondasi',
                'definition' => 'Balok beton horizontal yang bertumpu di atas pondasi batu kali, bertugas mengunci pergerakan pondasi dan meratakan beban dinding bata ke seluruh pondasi.',
                'example' => 'Ukuran sloof untuk rumah 1 lantai umumnya 15x20 cm dengan tulangan utama 4 buah besi diameter 10 mm.',
            ],
            [
                'term' => 'Transram',
                'category' => 'Struktur & Pondasi',
                'definition' => 'Pasangan bata dengan spesi adukan semen pasir kedap air (rasio 1:2) setinggi 20-40 cm di atas sloof lantai untuk memutus perambatan air tanah kapiler.',
                'example' => 'Dinding kamar mandi wajib memakai plesteran transram setinggi 150 cm dari lantai.',
            ],
            [
                'term' => 'Water Seal Trap (Leher Angsa)',
                'category' => 'Pipa & Drainase',
                'definition' => 'Lekukan pipa berbentuk huruf P atau S yang menampung genangan air bersih sebagai penghalang fisik masuknya gas beracun dan serangga dari selokan.',
                'example' => 'Pastikan leher angsa floor drain selalu tergenang air agar nyamuk dan bau got tidak naik.',
            ],
            [
                'term' => 'Waterproofing Elastis',
                'category' => 'Finishing & Proteksi',
                'definition' => 'Cairan pelapis polimer akrilik atau semen fleksibel yang membentuk membran kedap air lentur untuk menutupi retak rambut pada area basah dan dak atap.',
                'example' => 'Aplikasikan waterproofing elastis minimal 2 lapis secara menyilang (arah horizontal lalu vertikal).',
            ],
        ];

        foreach ($terms as $t) {
            Glossary::updateOrCreate(
                ['term' => $t['term']],
                [
                    'category' => $t['category'],
                    'definition' => $t['definition'],
                    'example' => $t['example'],
                    'is_active' => true,
                ]
            );
        }

        // 3. Data Checklist Perawatan Berkala
        $checklists = [
            // Bulanan
            [
                'period' => 'bulanan',
                'title' => 'Inspeksi & Kuras Siphon Bak Cuci Piring',
                'description' => 'Buka mangkok leher angsa siphon di bawah bak cuci piring. Buang endapan lemak kental dan bilas dengan air panas bersabun.',
                'guide_steps' => "Siapkan ember di bawah siphon.\nPutar tutup ulir leher angsa perlahan.\nKeluarkan gumpalan lemak dan kotoran.\nPasang kembali cincin karet (O-ring) dengan kencang agar tidak bocor.",
                'order' => 1,
            ],
            [
                'period' => 'bulanan',
                'title' => 'Pembersihan Saringan Floor Drain Kamar Mandi',
                'description' => 'Angkat saringan penutup floor drain, bersihkan lilitan rambut rontok dan lumut yang menghambat laju buangan air.',
                'guide_steps' => "Kait saringan dengan kawat.\nBersihkan rambut dan residu sabun.\nSemprotkan air bertekanan ke lubang pembuangan.\nPastikan mangkok perangkap air (water seal) terpasang kembali.",
                'order' => 2,
            ],
            [
                'period' => 'bulanan',
                'title' => 'Pengecekan Kebocoran Tersembunyi (Meteran PDAM / Pompa)',
                'description' => 'Tutup semua kran air di dalam rumah selama 30 menit. Amati baling-baling meteran air: jika tetap berputar, ada kebocoran pipa bawah tanah.',
                'guide_steps' => "Pastikan tidak ada orang yang membuka kran atau menyiram toilet.\nPeriksa jarum meteran air PDAM atau saklar otomatis pompa air.\nJika pompa sering berderik sendiri tanpa kran terbuka, cek pipa distribusi.",
                'order' => 3,
            ],

            // Enam Bulanan
            [
                'period' => 'enam_bulanan',
                'title' => 'Pembersihan Talang Jurai & Corong Saluran Air Hujan (Roof Drain)',
                'description' => 'Keluarkan serpihan daun kering, lumut, dan kotoran burung dari talang atap seng/PVC sebelum menyumbat pipa tegak saat hujan pertama.',
                'guide_steps' => "Gunakan tangga kokoh dan kenakan sepatu anti-slip.\nKeluarkan daun kering dengan sekop plastik kecil.\nBilas dengan selang air ke arah corong pembuangan.\nPasang kawat saringan kubah (wire dome strainer) di mulut pipa tegak.",
                'order' => 4,
            ],
            [
                'period' => 'enam_bulanan',
                'title' => 'Pemeriksaan Garis Nat Keramik Kamar Mandi & Dapur',
                'description' => 'Telusuri garis nat di sekeliling lantai shower dan bak cuci. Kerok bagian yang berlubang, berlumut hitam, atau retak rambut.',
                'guide_steps' => "Kerok nat yang keropos dengan kape pengikis nat.\nBersihkan debu dan keringkan 1x24 jam.\nIsi ulang menggunakan pasta nat polimer khusus area basah atau epoxy grout.\nLap permukaan keramik dengan spons lembap.",
                'order' => 5,
            ],
            [
                'period' => 'enam_bulanan',
                'title' => 'Kuras & Pembersihan Tangki Toren Penampungan Air Bersih',
                'description' => 'Buka kran kuras pembuangan dasar tangki toren. Gosok dinding dalam dengan spons halus untuk mengangkat endapan lumpur halus.',
                'guide_steps' => "Matikan saklar pelampung otomatis (radar toren).\nBuka kran drainase dasar tangki.\nGosok dinding toren dengan tongkat pel spons.\nBilas hingga air jernih sebelum diisi kembali.",
                'order' => 6,
            ],

            // Tahunan
            [
                'period' => 'tahunan',
                'title' => 'Inspeksi Retak Struktural & Garis Plafon Gypsum',
                'description' => 'Catat setiap retak baru di atas kusen pintu, sambungan dinding dengan kolom, dan plafon bawah dak beton pasca pergantian musim.',
                'guide_steps' => "Periksa seluruh sudut kusen dan sambungan kolom.\nFoto garis retak dan ukur lebarnya dengan mistar milimeter.\nJika retak lebih dari 2 mm atau miring diagonal menjalar, panggil ahli struktur.\nJika hanya retak rambut pada cat, dempul dengan compound gypsum elastis.",
                'order' => 7,
            ],
            [
                'period' => 'tahunan',
                'title' => 'Pelapisan Ulang Waterproofing Dak Beton Terbuka',
                'description' => 'Periksa apakah lapisan membran waterproofing dak atap sudah mengelupas atau getas terpapar sinar matahari dan panas tropis.',
                'guide_steps' => "Sikat bersih dak dari debu, lumut, dan genangan air.\nPeriksa sambungan dinding pembatas (parapet) dan pasang plint semen cembung.\nOleskan primer waterproofing pengikat dasar.\nLapiskan cat waterproofing poliuretan atau semen fleksibel 2 kali menyilang.",
                'order' => 8,
            ],
            [
                'period' => 'tahunan',
                'title' => 'Pengecekan Ketinggian Lumpur Septic Tank & Sumur Resapan',
                'description' => 'Buka tutup bak kontrol septic tank dengan tongkat pengukur untuk mendeteksi batas ketebalan lumpur tinja sebelum meluap ke saluran warga.',
                'guide_steps' => "Buka tutup lubang intip septic tank di halaman.\nMasukkan tongkat berskala yang dibalut kain putih ke dasar tangki.\nJika endapan lumpur sudah melebihi 2/3 kapasitas tangki, segera hubungi jasa sedot tinja resmi.\nTuang bakteri pengurai biologis secara berkala.",
                'order' => 9,
            ],
        ];

        foreach ($checklists as $c) {
            MaintenanceChecklist::updateOrCreate(
                ['title' => $c['title']],
                $c
            );
        }
    }
}
