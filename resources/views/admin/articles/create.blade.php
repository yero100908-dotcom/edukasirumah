@extends('layouts.admin')

@section('title', 'Tulis Panduan Baru — RumahCraft')
@section('page_title', 'Tulis Panduan Teknis Baru')

@section('content')
<div class="max-w-6xl mx-auto space-y-6" x-data="articleEditor()">

    <!-- Header Atas: Navigasi Balik & Breadcrumb -->
    <div class="flex items-center justify-between pb-3 border-b border-slate-200">
        <a href="{{ route('admin.articles.index') }}" class="text-xs font-semibold text-slate-600 hover:text-[#2A5C82] flex items-center gap-1.5 transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            <span>Kembali ke Daftar Panduan</span>
        </a>
        <div class="hidden sm:flex items-center gap-2 text-xs text-slate-400">
            <span>Editor Redaksi Standar SNI</span>
            <span>•</span>
            <span class="text-emerald-600 font-medium flex items-center gap-1">
                <span class="w-2 h-2 rounded-full bg-emerald-500"></span> Siap Publikasi
            </span>
        </div>
    </div>

    @if($errors->any())
        <div class="p-4 bg-rose-50 border border-rose-200 rounded-xl text-xs text-rose-800 space-y-1 shadow-2xs">
            <strong class="font-bold flex items-center gap-1.5 text-rose-900 text-sm mb-1">
                <svg class="w-4 h-4 text-rose-600" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                </svg>
                Periksa kembali isian formulir:
            </strong>
            @foreach($errors->all() as $error)
                <div class="pl-5">• {{ $error }}</div>
            @endforeach
        </div>
    @endif

    <form 
        action="{{ route('admin.articles.store') }}" 
        method="POST" 
        enctype="multipart/form-data" 
        class="space-y-8"
        id="article-form">
        @csrf

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-8 items-start">
            
            <!-- KOLOM KIRI: EDITOR KONTEN UTAMA (8/12) -->
            <div class="lg:col-span-8 bg-white border border-slate-200 rounded-2xl p-5 sm:p-7 shadow-xs space-y-6">
                
                <!-- Judul Artikel -->
                <div class="space-y-1.5">
                    <label for="article_title" class="block text-xs font-bold uppercase tracking-wider text-slate-800">
                        Judul Panduan Teknis <span class="text-rose-500">*</span>
                    </label>
                    <input 
                        type="text" 
                        name="title" 
                        id="article_title" 
                        x-model="articleTitle"
                        placeholder="Contoh: Anatomi Pondasi Batu Kali yang Kokoh untuk Mencegah Retak Rambut" 
                        class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-base font-semibold text-slate-900 placeholder-slate-400 focus:outline-none focus:bg-white focus:ring-2 focus:ring-[#2A5C82]/20 focus:border-[#2A5C82] transition-all"
                        required>
                    <div class="text-[11px] text-slate-500 flex items-center gap-1.5 font-mono pt-1">
                        <span class="text-slate-400">Pratinjau Slug:</span>
                        <span class="text-[#2A5C82] font-semibold bg-orange-50 px-2 py-0.5 rounded border border-orange-200/60" x-text="slugPreview() || 'judul-panduan-otomatis'"></span>
                    </div>
                </div>

                <!-- Excerpt (Ringkasan 2 Kalimat) -->
                <div class="space-y-1.5">
                    <div class="flex items-center justify-between">
                        <label for="excerpt" class="block text-xs font-bold uppercase tracking-wider text-slate-800">
                            Ringkasan Masalah &amp; Solusi (Excerpt) <span class="text-rose-500">*</span>
                        </label>
                        <span class="text-[11px] text-slate-400">Maksimal 2 kalimat padat</span>
                    </div>
                    <textarea 
                        name="excerpt" 
                        id="excerpt" 
                        rows="2" 
                        placeholder="Uraikan inti masalah struktural di lapangan dan prinsip solusi teknis yang akan dipaparkan..."
                        class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-xs sm:text-sm text-slate-800 placeholder-slate-400 focus:outline-none focus:bg-white focus:ring-2 focus:ring-[#2A5C82]/20 focus:border-[#2A5C82] transition-all"
                        required>{{ old('excerpt') }}</textarea>
                </div>

                <!-- Rich Text Editor dengan Toolbar & Tab Mode -->
                <div class="space-y-2">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-800">
                            Isi Materi Panduan Teknis <span class="text-rose-500">*</span>
                        </label>
                        
                        <!-- Tab Toggle: Mode Tulis vs Pratinjau -->
                        <div class="flex items-center bg-slate-100 p-0.5 rounded-lg text-xs font-medium self-start sm:self-auto">
                            <button 
                                type="button" 
                                @click="activeTab = 'write'" 
                                :class="activeTab === 'write' ? 'bg-white text-slate-900 shadow-2xs font-bold' : 'text-slate-500 hover:text-slate-900'"
                                class="px-3 py-1 rounded-md transition-all">
                                Mode Tulis
                            </button>
                            <button 
                                type="button" 
                                @click="activeTab = 'preview'" 
                                :class="activeTab === 'preview' ? 'bg-white text-[#2A5C82] shadow-2xs font-bold' : 'text-slate-500 hover:text-slate-900'"
                                class="px-3 py-1 rounded-md transition-all">
                                Pratinjau Tampilan
                            </button>
                        </div>
                    </div>

                    <!-- Editor Box -->
                    <div class="border border-slate-200 rounded-xl overflow-hidden shadow-2xs bg-white">
                        
                        <!-- Toolbar Editor Bersih & Presisi -->
                        <div x-show="activeTab === 'write'" class="border-b border-slate-200 bg-slate-50/90 p-2.5 flex flex-wrap items-center gap-1.5 text-xs text-slate-700 select-none">
                            
                            <!-- Headings & Format Dasar -->
                            <div class="flex items-center gap-1 pr-1.5 border-r border-slate-200">
                                <button type="button" @click="insertFormat('<h2>', '</h2>')" class="px-2.5 py-1.5 bg-white hover:bg-slate-100 border border-slate-200 rounded-md font-bold text-slate-800 shadow-2xs transition-colors" title="Heading 2 (Bab Utama)">
                                    H2
                                </button>
                                <button type="button" @click="insertFormat('<h3>', '</h3>')" class="px-2.5 py-1.5 bg-white hover:bg-slate-100 border border-slate-200 rounded-md font-bold text-slate-800 shadow-2xs transition-colors" title="Heading 3 (Rincian)">
                                    H3
                                </button>
                                <button type="button" @click="insertFormat('<strong>', '</strong>')" class="px-2.5 py-1.5 bg-white hover:bg-slate-100 border border-slate-200 rounded-md font-bold text-slate-800 shadow-2xs transition-colors" title="Tebal (Bold)">
                                    B
                                </button>
                                <button type="button" @click="insertFormat('<em>', '</em>')" class="px-2.5 py-1.5 bg-white hover:bg-slate-100 border border-slate-200 rounded-md italic font-serif text-slate-800 shadow-2xs transition-colors" title="Miring (Italic)">
                                    I
                                </button>
                            </div>

                            <!-- List -->
                            <div class="flex items-center gap-1 pr-1.5 border-r border-slate-200">
                                <button type="button" @click="insertList('ul')" class="px-2.5 py-1.5 bg-white hover:bg-slate-100 border border-slate-200 rounded-md text-slate-700 shadow-2xs transition-colors flex items-center gap-1" title="Daftar Titik">
                                    <span>&bull;</span> <span>Bullet</span>
                                </button>
                                <button type="button" @click="insertList('ol')" class="px-2.5 py-1.5 bg-white hover:bg-slate-100 border border-slate-200 rounded-md text-slate-700 shadow-2xs transition-colors flex items-center gap-1" title="Daftar Nomor">
                                    <span>1.</span> <span>Angka</span>
                                </button>
                            </div>

                            <!-- Blok Khusus Edukasi Teknis -->
                            <div class="flex items-center gap-1 pr-1.5 border-r border-slate-200">
                                <button type="button" @click="insertBlock('tools')" class="px-2.5 py-1.5 bg-slate-800 hover:bg-slate-900 text-white rounded-md font-medium text-[11px] shadow-2xs transition-colors flex items-center gap-1" title="Sisipkan Kotak Alat & Spesifikasi Bahan">
                                    <span>🛠️ + Alat &amp; Bahan</span>
                                </button>
                                <button type="button" @click="insertBlock('steps')" class="px-2.5 py-1.5 bg-[#0F4C5C] hover:bg-[#0c3c49] text-white rounded-md font-medium text-[11px] shadow-2xs transition-colors flex items-center gap-1" title="Sisipkan Kotak Langkah Kerja">
                                    <span>📋 + Langkah Kerja</span>
                                </button>
                                <button type="button" @click="insertBlock('warning')" class="px-2.5 py-1.5 bg-[#2A5C82] hover:bg-[#1E4360] text-white rounded-md font-medium text-[11px] shadow-2xs transition-colors flex items-center gap-1" title="Sisipkan Kotak Peringatan Teknis">
                                    <span>⚠️ + Peringatan Fatal</span>
                                </button>
                            </div>

                            <!-- Upload Gambar Khusus Editor -->
                            <label class="px-2.5 py-1.5 bg-white hover:bg-slate-100 border border-slate-200 rounded-md cursor-pointer font-medium text-[11px] text-slate-700 shadow-2xs inline-flex items-center gap-1 transition-colors">
                                <svg class="w-3.5 h-3.5 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                                <span>Unggah Foto</span>
                                <input type="file" accept="image/*" class="hidden" @change="handleImageUpload($event)">
                            </label>
                        </div>

                        <!-- Mode Tulis (Textarea) -->
                        <div x-show="activeTab === 'write'">
                            <textarea 
                                name="content" 
                                id="article-content" 
                                x-model="articleContent"
                                rows="18" 
                                class="w-full p-4 sm:p-5 font-mono text-xs sm:text-sm text-slate-800 placeholder-slate-400 focus:outline-none focus:bg-slate-50/30 leading-relaxed border-0 resize-y"
                                placeholder="Gunakan H2 untuk bab utama, H3 untuk rincian, dan tombol template di toolbar atas..."
                                required></textarea>
                            <div class="px-4 py-2.5 bg-slate-50 border-t border-slate-100 text-[11px] text-slate-500 flex items-center justify-between">
                                <span>Tip: Tag &lt;h2&gt; dan &lt;h3&gt; akan otomatis membentuk Daftar Isi di halaman publik.</span>
                                <span class="font-mono text-slate-400" x-text="(articleContent ? articleContent.length : 0) + ' karakter'"></span>
                            </div>
                        </div>

                        <!-- Mode Pratinjau Tampilan Langsung -->
                        <div x-show="activeTab === 'preview'" class="p-6 sm:p-8 bg-white min-h-[400px]">
                            <div class="prose max-w-none article-prose" x-html="articleContent || '<p class=\'text-slate-400 italic text-sm\'>Konten masih kosong. Tulis materi terlebih dahulu di tab Mode Tulis.</p>'"></div>
                        </div>

                    </div>
                </div>

            </div>

            <!-- KOLOM KANAN: PENGATURAN METADATA & PUBLIKASI (4/12) -->
            <div class="lg:col-span-4 space-y-6">
                
                <!-- KARTU PUBLIKASI -->
                <div class="bg-white border border-slate-200 rounded-2xl p-5 sm:p-6 shadow-xs space-y-4">
                    <h3 class="font-display font-bold text-xs uppercase tracking-wider text-slate-900 pb-3 border-b border-slate-100 flex items-center justify-between">
                        <span>Status Publikasi</span>
                        <span class="w-2.5 h-2.5 rounded-full" :class="articleStatus === 'published' ? 'bg-emerald-500 animate-pulse' : (articleStatus === 'scheduled' ? 'bg-blue-500' : 'bg-slate-400')"></span>
                    </h3>

                    <div>
                        <label for="status" class="block text-xs font-semibold text-slate-700 mb-1.5">
                            Pilih Status Penerbitan
                        </label>
                        <select 
                            name="status" 
                            id="status" 
                            x-model="articleStatus"
                            class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-semibold text-slate-800 focus:outline-none focus:bg-white focus:ring-1 focus:ring-[#2A5C82]">
                            <option value="published">Tayang Sekarang (Published)</option>
                            <option value="scheduled">Jadwalkan Tayang (Scheduled)</option>
                            <option value="draft">Simpan Draf (Draft)</option>
                        </select>
                    </div>

                    <!-- Keterangan Status Langsung -->
                    <div x-show="articleStatus === 'published'" class="p-2.5 rounded-lg bg-emerald-50 border border-emerald-200 text-[11px] text-emerald-800 flex items-start gap-2">
                        <svg class="w-4 h-4 text-emerald-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        <span>Panduan akan <strong>langsung tayang di beranda publik</strong> dan dapat dibaca oleh pengunjung seketika.</span>
                    </div>

                    <!-- Input Jadwal Tayang (hanya aktif jika status = scheduled) -->
                    <div x-show="articleStatus === 'scheduled'" x-cloak class="space-y-1.5 pt-1">
                        <label for="published_at" class="block text-xs font-semibold text-slate-700">
                            Waktu &amp; Tanggal Tayang
                        </label>
                        <input 
                            type="datetime-local" 
                            name="published_at" 
                            id="published_at" 
                            :disabled="articleStatus !== 'scheduled'"
                            value="{{ old('published_at', now()->addDay()->format('Y-m-d\TH:i')) }}"
                            class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-800">
                        <span class="text-[11px] text-blue-700 block">Panduan akan otomatis tayang saat waktu di atas tercapai.</span>
                    </div>

                    <div x-show="articleStatus === 'draft'" x-cloak class="p-2.5 rounded-lg bg-slate-100 border border-slate-200 text-[11px] text-slate-600">
                        <span>Disimpan sebagai <strong>draf internal</strong>. Pengunjung umum belum dapat melihat artikel ini.</span>
                    </div>

                    <div class="pt-2">
                        <button type="submit" class="w-full py-3 px-4 bg-[#2A5C82] hover:bg-[#1E4360] text-white text-xs font-extrabold uppercase tracking-wider rounded-xl shadow-xs transition-all flex items-center justify-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                            <span>Simpan &amp; Publikasikan</span>
                        </button>
                    </div>
                </div>

                <!-- KARTU KATEGORI & TAG -->
                <div class="bg-white border border-slate-200 rounded-2xl p-5 sm:p-6 shadow-xs space-y-4">
                    <h3 class="font-display font-bold text-xs uppercase tracking-wider text-slate-900 pb-3 border-b border-slate-100">
                        Kategori &amp; Tag Topik
                    </h3>

                    <div>
                        <label for="category_id" class="block text-xs font-semibold text-slate-700 mb-1.5">
                            Kategori Pembahasan <span class="text-rose-500">*</span>
                        </label>
                        <select 
                            name="category_id" 
                            id="category_id" 
                            class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-semibold text-slate-800 focus:outline-none focus:bg-white focus:ring-1 focus:ring-[#2A5C82]"
                            required>
                            <option value="">-- Pilih Kategori --</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>
                                    {{ $cat->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Pilihan Tag -->
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-2">
                            Pilih Tag yang Sesuai
                        </label>
                        <div class="max-h-36 overflow-y-auto space-y-1.5 p-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs">
                            @foreach($tags as $t)
                                <label class="flex items-center space-x-2 cursor-pointer select-none hover:text-slate-900 text-slate-700">
                                    <input 
                                        type="checkbox" 
                                        name="tags[]" 
                                        value="{{ $t->id }}" 
                                        {{ in_array($t->id, old('tags', [])) ? 'checked' : '' }}
                                        class="rounded border-slate-300 text-[#2A5C82] focus:ring-[#2A5C82]">
                                    <span>#{{ $t->name }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>

                    <!-- Input Tambah Tag Baru -->
                    <div>
                        <label for="new_tags" class="block text-xs font-semibold text-slate-700 mb-1.5">
                            Tambah Tag Baru (Pisahkan Koma)
                        </label>
                        <input 
                            type="text" 
                            name="new_tags" 
                            id="new_tags" 
                            value="{{ old('new_tags') }}"
                            placeholder="Contoh: Sloof Gantung, Waterproofing" 
                            class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-800 placeholder-slate-400 focus:outline-none focus:bg-white focus:ring-1 focus:ring-[#2A5C82]">
                    </div>
                </div>

                <!-- KARTU THUMBNAIL (GAMBAR SAMPUL & DUMMY VISUAL) -->
                <div class="bg-white border border-slate-200 rounded-2xl p-5 sm:p-6 shadow-xs space-y-4">
                    <h3 class="font-display font-bold text-xs uppercase tracking-wider text-slate-900 pb-3 border-b border-slate-100 flex items-center justify-between">
                        <span>Gambar Sampul (Thumbnail)</span>
                        <span class="text-[10px] text-emerald-600 bg-emerald-50 px-2 py-0.5 rounded font-bold">Fallback Siap</span>
                    </h3>

                    <!-- Upload File Gambar Baru -->
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1.5">
                            Unggah File Gambar
                        </label>
                        <input 
                            type="file" 
                            name="thumbnail" 
                            id="thumbnail" 
                            accept="image/*"
                            @change="previewThumbnail($event)"
                            class="block w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-slate-100 file:text-slate-700 hover:file:bg-slate-200 cursor-pointer">
                        <span class="text-[11px] text-slate-400 block mt-1.5">Format JPG, PNG, WebP, atau SVG (Maksimal 5MB).</span>
                    </div>

                    <!-- Input Opsi Path / URL Gambar Eksternal -->
                    <div>
                        <label for="thumbnail_url_input" class="block text-xs font-semibold text-slate-700 mb-1">
                            Atau Masukkan URL / Path Gambar
                        </label>
                        <input 
                            type="text" 
                            name="thumbnail_url_input" 
                            id="thumbnail_url_input" 
                            value="{{ old('thumbnail_url_input') }}"
                            placeholder="Contoh: https://domain.com/foto.jpg atau images/dummy/default-construction.svg" 
                            class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-800 placeholder-slate-400 focus:outline-none focus:bg-white focus:ring-1 focus:ring-[#2A5C82]">
                    </div>

                    <!-- Alt Text / Keterangan Gambar -->
                    <div>
                        <label for="thumbnail_alt" class="block text-xs font-semibold text-slate-700 mb-1">
                            Keterangan Gambar (Alt Text)
                        </label>
                        <input 
                            type="text" 
                            name="thumbnail_alt" 
                            id="thumbnail_alt" 
                            value="{{ old('thumbnail_alt') }}"
                            placeholder="Deskripsi singkat gambar untuk aksesibilitas..." 
                            class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-800 placeholder-slate-400 focus:outline-none focus:bg-white focus:ring-1 focus:ring-[#2A5C82]">
                    </div>

                    <!-- Pratinjau Gambar yang Dipilih -->
                    <div x-show="thumbUrl" x-cloak class="mt-2 pt-2 border-t border-slate-100">
                        <span class="text-xs font-semibold text-slate-600 block mb-1.5">Pratinjau Gambar Baru:</span>
                        <img :src="thumbUrl" class="w-full h-36 object-cover rounded-xl border border-slate-200 shadow-2xs">
                    </div>

                    <!-- Keterangan Dummy Otomatis -->
                    <div x-show="!thumbUrl" class="p-3 bg-slate-50 border border-slate-200/80 rounded-xl text-[11px] text-slate-600 space-y-1">
                        <span class="font-bold text-slate-800 block">✓ Gambar Dummy Otomatis:</span>
                        <p>Jika dikosongkan, sistem otomatis menerapkan gambar vektor teknis RumahCraft sesuai kategori yang dipilih sehingga tidak akan pernah menampilkan gambar kosong/rusak.</p>
                    </div>

                    <!-- Pengaturan Popularitas & Urutan 5 Edukasi Teratas -->
                    <div class="pt-3 border-t border-slate-100">
                        <label for="views_count" class="block text-xs font-semibold text-slate-700 mb-1">
                            Popularitas / Angka Pembaca Awal
                        </label>
                        <input 
                            type="number" 
                            name="views_count" 
                            id="views_count" 
                            min="0"
                            value="{{ old('views_count', 0) }}"
                            class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-800 focus:outline-none focus:bg-white focus:ring-1 focus:ring-[#2A5C82]">
                        <span class="text-[10px] text-slate-400 block mt-1">Mempengaruhi urutan pemeringkatan di <strong>5 Edukasi Teratas &amp; Relevan</strong>.</span>
                    </div>
                </div>

            </div>

        </div>

    </form>

</div>
@endsection

@push('scripts')
<script>
function articleEditor() {
    return {
        articleTitle: @js(old('title', '')),
        articleContent: @js(old('content', '')),
        articleStatus: @js(old('status', 'published')),
        activeTab: 'write',
        thumbUrl: null,

        slugPreview() {
            if (!this.articleTitle) return '';
            return this.articleTitle.toString().toLowerCase()
                .trim()
                .replace(/[^\w\s-]/g, '')
                .replace(/[\s_-]+/g, '-')
                .replace(/^-+|-+$/g, '');
        },

        insertFormat(openTag, closeTag) {
            const textarea = document.getElementById('article-content');
            if (!textarea) return;
            const start = textarea.selectionStart;
            const end = textarea.selectionEnd;
            const text = textarea.value;
            const selected = text.substring(start, end) || 'Teks judul atau penjelasan';
            
            textarea.value = text.substring(0, start) + openTag + selected + closeTag + text.substring(end);
            this.articleContent = textarea.value;
            textarea.focus();
            textarea.setSelectionRange(start + openTag.length, start + openTag.length + selected.length);
        },

        insertList(type) {
            const textarea = document.getElementById('article-content');
            if (!textarea) return;
            const start = textarea.selectionStart;
            const end = textarea.selectionEnd;
            const text = textarea.value;
            
            let listHtml = '';
            if (type === 'ul') {
                listHtml = '\n<ul>\n    <li>Poin spesifikasi teknis satu</li>\n    <li>Poin spesifikasi teknis dua</li>\n</ul>\n';
            } else {
                listHtml = '\n<ol>\n    <li>Langkah kerja nomor satu</li>\n    <li>Langkah kerja nomor dua</li>\n</ol>\n';
            }

            textarea.value = text.substring(0, start) + listHtml + text.substring(end);
            this.articleContent = textarea.value;
            textarea.focus();
        },

        insertBlock(type) {
            const textarea = document.getElementById('article-content');
            if (!textarea) return;
            const start = textarea.selectionStart;
            const end = textarea.selectionEnd;
            const text = textarea.value;

            let blockHtml = '';
            if (type === 'tools') {
                blockHtml = '\n<div class="edu-box-tools">\n    <h3 class="font-semibold text-slate-800 text-base mb-2">Spesifikasi Alat & Komposisi Bahan</h3>\n    <ul class="list-disc list-inside space-y-1 text-slate-700 text-sm">\n        <li>Item alat/bahan 1: Standar spesifikasi...</li>\n        <li>Item alat/bahan 2: Komposisi adukan...</li>\n    </ul>\n</div>\n';
            } else if (type === 'steps') {
                blockHtml = '\n<div class="edu-box-steps">\n    <ol class="list-decimal list-inside space-y-2 text-slate-700 text-sm">\n        <li><strong>Tahap 1:</strong> Deskripsi langkah pengerjaan lapangan...</li>\n        <li><strong>Tahap 2:</strong> Prosedur pemasangan dan penguncian...</li>\n    </ol>\n</div>\n';
            } else if (type === 'warning') {
                blockHtml = '\n<div class="edu-box-warning">\n    <h3 class="font-semibold text-amber-900 text-base mb-1">Peringatan Teknis & Kesalahan Fatal</h3>\n    <p class="text-sm text-slate-700">Hindari kesalahan berikut karena berisiko merusak daya dukung struktur...</p>\n</div>\n';
            }

            textarea.value = text.substring(0, start) + blockHtml + text.substring(end);
            this.articleContent = textarea.value;
            textarea.focus();
        },

        handleImageUpload(event) {
            const file = event.target.files[0];
            if (!file) return;

            const formData = new FormData();
            formData.append('image', file);
            formData.append('_token', '{{ csrf_token() }}');

            fetch('{{ route('admin.upload.image') }}', {
                method: 'POST',
                body: formData
            })
            .then(res => res.json())
            .then(data => {
                if (data.success && data.url) {
                    const imgHtml = `\n<img src="${data.url}" alt="Ilustrasi Teknis Lapangan" class="rounded-lg border border-slate-200 my-4 max-w-full" />\n`;
                    const textarea = document.getElementById('article-content');
                    if (textarea) {
                        const start = textarea.selectionStart;
                        textarea.value = textarea.value.substring(0, start) + imgHtml + textarea.value.substring(start);
                        this.articleContent = textarea.value;
                    }
                } else {
                    alert('Gagal mengunggah foto: ' + (data.message || 'Format tidak didukung'));
                }
            })
            .catch(() => alert('Terjadi gangguan jaringan saat mengunggah foto.'));
        },

        previewThumbnail(event) {
            const file = event.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = (e) => {
                    this.thumbUrl = e.target.result;
                };
                reader.readAsDataURL(file);
            }
        }
    };
};


</script>
@endpush
