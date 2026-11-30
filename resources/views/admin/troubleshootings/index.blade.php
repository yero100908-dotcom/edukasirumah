@extends('layouts.admin')

@section('title', 'Diagnosa Masalah Rumah — RumahCraft')
@section('page_title', 'Manajemen Diagnosa & Troubleshooting')

@section('content')
<div class="space-y-8" x-data="{ 
    editModalOpen: false, 
    editItem: { id: null, title: '', zone: 'Struktur & Pondasi', zone_slug: 'struktur', urgency_level: 'Sedang', symptoms: '', causes: '', emergency_fix: '', permanent_fix: '', article_slug: '', order: 0 },
    openEdit(item) {
        this.editItem = JSON.parse(JSON.stringify(item));
        this.editModalOpen = true;
    }
}">

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        <!-- KOLOM KIRI: DAFTAR KASUS MASALAH (7/12) -->
        <div class="lg:col-span-7 bg-white border border-slate-200 rounded-2xl shadow-xs overflow-hidden space-y-0">
            <div class="p-5 border-b border-slate-100 flex items-center justify-between">
                <div>
                    <h2 class="font-display font-bold text-sm uppercase tracking-wider text-slate-900">
                        Kasus Diagnosa Aktif
                    </h2>
                    <span class="text-xs text-slate-500">Tampil langsung di halaman publik /panduan-masalah</span>
                </div>
                <span class="text-xs font-bold text-[#C2410C] bg-orange-50 px-2.5 py-1 rounded-lg border border-orange-200">
                    {{ $troubleshootings->total() }} Kasus
                </span>
            </div>

            <div class="divide-y divide-slate-100">
                @forelse($troubleshootings as $item)
                    <div class="p-5 hover:bg-slate-50/70 transition-colors space-y-3">
                        <div class="flex items-start justify-between gap-3">
                            <div class="space-y-1 flex-1">
                                <div class="flex items-center gap-2 flex-wrap">
                                    <span class="text-[10px] font-bold px-2 py-0.5 rounded uppercase tracking-wider {{ $item->urgency_level === 'Kritis' ? 'bg-rose-100 text-rose-800' : ($item->urgency_level === 'Sedang' ? 'bg-amber-100 text-amber-800' : 'bg-emerald-100 text-emerald-800') }}">
                                        {{ $item->urgency_level }}
                                    </span>
                                    <span class="text-[10px] font-medium text-slate-500 bg-slate-100 px-2 py-0.5 rounded">
                                        {{ $item->zone }}
                                    </span>
                                    <span class="text-[10px] text-slate-400 font-mono">
                                        Urutan: #{{ $item->order }}
                                    </span>
                                </div>
                                <h3 class="font-bold text-sm text-slate-900 leading-snug">
                                    {{ $item->title }}
                                </h3>
                            </div>

                            <div class="flex items-center space-x-1 shrink-0">
                                <button 
                                    type="button" 
                                    @click="openEdit({{ json_encode($item) }})"
                                    class="p-2 text-slate-500 hover:text-[#C2410C] hover:bg-orange-50 rounded-lg transition-colors" 
                                    title="Edit Kasus">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                </button>
                                <form action="{{ route('admin.troubleshootings.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Hapus diagnosa masalah ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-2 text-slate-400 hover:text-rose-600 hover:bg-rose-50 rounded-lg transition-colors" title="Hapus Kasus">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                    </button>
                                </form>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 text-xs bg-slate-50/80 p-3 rounded-xl border border-slate-100">
                            <div>
                                <span class="font-bold text-slate-700 block text-[11px] mb-0.5">Gejala &amp; Tanda:</span>
                                <p class="text-slate-600 line-clamp-2 leading-relaxed">{{ $item->symptoms }}</p>
                            </div>
                            <div>
                                <span class="font-bold text-emerald-800 block text-[11px] mb-0.5">Solusi Permanen:</span>
                                <p class="text-slate-600 line-clamp-2 leading-relaxed">{{ $item->permanent_fix }}</p>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="p-8 text-center text-slate-400 text-sm">
                        Belum ada data diagnosa masalah. Tambahkan kasus baru di formulir sebelah kanan.
                    </div>
                @endforelse
            </div>

            @if($troubleshootings->hasPages())
                <div class="p-4 border-t border-slate-100">
                    {{ $troubleshootings->links() }}
                </div>
            @endif
        </div>

        <!-- KOLOM KANAN: FORM TAMBAH KASUS BARU (5/12) -->
        <div class="lg:col-span-5 bg-white border border-slate-200 rounded-2xl p-6 shadow-xs space-y-4">
            <h3 class="font-display font-bold text-sm uppercase tracking-wider text-slate-900 pb-2 border-b border-slate-100">
                + Tambah Diagnosa Masalah Baru
            </h3>

            <form action="{{ route('admin.troubleshootings.store') }}" method="POST" class="space-y-4 text-xs">
                @csrf

                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Judul Masalah <span class="text-rose-500">*</span></label>
                    <input type="text" name="title" required placeholder="Cth: Dinding Retak Rambut di Plesteran" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-800 focus:outline-none focus:bg-white focus:ring-1 focus:ring-[#C2410C]">
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">Zona Bangunan <span class="text-rose-500">*</span></label>
                        <select name="zone_slug" required class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-800">
                            <option value="struktur">Struktur &amp; Pondasi</option>
                            <option value="lantai">Lantai &amp; Keramik</option>
                            <option value="pipa">Pipa &amp; Sanitasi</option>
                            <option value="atap">Atap &amp; Plafon</option>
                        </select>
                        <input type="hidden" name="zone" value="Struktur & Pondasi">
                    </div>
                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">Tingkat Urgensi <span class="text-rose-500">*</span></label>
                        <select name="urgency_level" required class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-800">
                            <option value="Sedang">Sedang (Perlu Perhatian)</option>
                            <option value="Kritis">Kritis (Risiko Struktural)</option>
                            <option value="Ringan">Ringan (Estetika)</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Gejala &amp; Tanda Lapangan <span class="text-rose-500">*</span></label>
                    <textarea name="symptoms" rows="2" required placeholder="Deskripsikan tampilan visual atau bunyi..." class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-800 focus:outline-none focus:bg-white"></textarea>
                </div>

                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Akar Penyebab Teknis <span class="text-rose-500">*</span></label>
                    <textarea name="causes" rows="2" required placeholder="Penyebab material, tanah, atau pemasangan..." class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-800 focus:outline-none focus:bg-white"></textarea>
                </div>

                <div>
                    <label class="block font-semibold text-amber-800 mb-1">Tindakan Darurat Pertama <span class="text-rose-500">*</span></label>
                    <textarea name="emergency_fix" rows="2" required placeholder="Langkah sementara untuk menahan risiko..." class="w-full px-3 py-2 bg-amber-50/60 border border-amber-200 rounded-xl text-xs text-slate-800 focus:outline-none focus:bg-white"></textarea>
                </div>

                <div>
                    <label class="block font-semibold text-emerald-800 mb-1">Solusi Rekonstruksi Permanen <span class="text-rose-500">*</span></label>
                    <textarea name="permanent_fix" rows="2" required placeholder="Prosedur perbaikan baku SNI..." class="w-full px-3 py-2 bg-emerald-50/60 border border-emerald-200 rounded-xl text-xs text-slate-800 focus:outline-none focus:bg-white"></textarea>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">Hubungkan ke Panduan</label>
                        <select name="article_slug" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-800">
                            <option value="">-- Pilih Panduan (Opsional) --</option>
                            @foreach($articles as $art)
                                <option value="{{ $art->slug }}">{{ Str::limit($art->title, 35) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">Nomor Urut Tampil</label>
                        <input type="number" name="order" value="0" min="0" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-800">
                    </div>
                </div>

                <button type="submit" class="w-full py-2.5 px-4 bg-[#C2410C] hover:bg-[#9A3412] text-white font-bold rounded-xl text-xs transition-colors shadow-2xs">
                    + Simpan &amp; Tayangkan di Publik
                </button>
            </form>
        </div>
    </div>

    <!-- MODAL EDIT DIAGNOSA (ALPINE.JS) -->
    <div x-show="editModalOpen" x-cloak class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
        <div class="bg-white border border-slate-200 rounded-2xl max-w-2xl w-full p-6 shadow-2xl space-y-4 max-h-[90vh] overflow-y-auto" @click.away="editModalOpen = false">
            <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                <h3 class="font-display font-bold text-sm text-slate-900">
                    Edit Kasus Diagnosa Masalah
                </h3>
                <button type="button" @click="editModalOpen = false" class="text-slate-400 hover:text-slate-700 text-lg font-bold">&times;</button>
            </div>

            <form :action="'{{ url('admin/troubleshootings') }}/' + editItem.id" method="POST" class="space-y-4 text-xs">
                @csrf
                @method('PUT')

                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Judul Masalah</label>
                    <input type="text" name="title" x-model="editItem.title" required class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-800">
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">Zona Bangunan</label>
                        <select name="zone_slug" x-model="editItem.zone_slug" required class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-800">
                            <option value="struktur">Struktur &amp; Pondasi</option>
                            <option value="lantai">Lantai &amp; Keramik</option>
                            <option value="pipa">Pipa &amp; Sanitasi</option>
                            <option value="atap">Atap &amp; Plafon</option>
                        </select>
                        <input type="hidden" name="zone" :value="editItem.zone_slug === 'struktur' ? 'Struktur & Pondasi' : (editItem.zone_slug === 'lantai' ? 'Lantai & Keramik' : (editItem.zone_slug === 'pipa' ? 'Instalasi Pipa & Sanitasi' : 'Atap & Plafon'))">
                    </div>
                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">Tingkat Urgensi</label>
                        <select name="urgency_level" x-model="editItem.urgency_level" required class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-800">
                            <option value="Sedang">Sedang (Perlu Perhatian)</option>
                            <option value="Kritis">Kritis (Risiko Struktural)</option>
                            <option value="Ringan">Ringan (Estetika)</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Gejala &amp; Tanda</label>
                    <textarea name="symptoms" rows="2" x-model="editItem.symptoms" required class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-800"></textarea>
                </div>

                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Akar Penyebab</label>
                    <textarea name="causes" rows="2" x-model="editItem.causes" required class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-800"></textarea>
                </div>

                <div>
                    <label class="block font-semibold text-amber-800 mb-1">Tindakan Darurat</label>
                    <textarea name="emergency_fix" rows="2" x-model="editItem.emergency_fix" required class="w-full px-3 py-2 bg-amber-50/60 border border-amber-200 rounded-xl text-xs text-slate-800"></textarea>
                </div>

                <div>
                    <label class="block font-semibold text-emerald-800 mb-1">Solusi Permanen</label>
                    <textarea name="permanent_fix" rows="2" x-model="editItem.permanent_fix" required class="w-full px-3 py-2 bg-emerald-50/60 border border-emerald-200 rounded-xl text-xs text-slate-800"></textarea>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">Hubungkan ke Panduan</label>
                        <select name="article_slug" x-model="editItem.article_slug" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-800">
                            <option value="">-- Pilih Panduan (Opsional) --</option>
                            @foreach($articles as $art)
                                <option value="{{ $art->slug }}">{{ Str::limit($art->title, 35) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">Urutan Tampil</label>
                        <input type="number" name="order" x-model="editItem.order" min="0" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-800">
                    </div>
                </div>

                <div class="flex items-center justify-end gap-2 pt-3 border-t border-slate-100">
                    <button type="button" @click="editModalOpen = false" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-xl font-medium">Batal</button>
                    <button type="submit" class="px-4 py-2 bg-[#C2410C] hover:bg-[#9A3412] text-white rounded-xl font-bold shadow-xs">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection
