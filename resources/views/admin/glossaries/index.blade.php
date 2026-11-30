@extends('layouts.admin')

@section('title', 'Glosarium Istilah Teknis — RumahCraft')
@section('page_title', 'Kamus Istilah Konstruksi (A–Z)')

@section('content')
<div class="space-y-8" x-data="{ 
    editModalOpen: false, 
    editItem: { id: null, term: '', category: 'Struktur & Pondasi', definition: '', example: '', is_active: true },
    openEdit(item) {
        this.editItem = JSON.parse(JSON.stringify(item));
        this.editModalOpen = true;
    }
}">

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        <!-- KOLOM KIRI: DAFTAR ISTILAH (7/12) -->
        <div class="lg:col-span-7 bg-white border border-slate-200 rounded-2xl shadow-xs overflow-hidden">
            <div class="p-5 border-b border-slate-100 flex items-center justify-between">
                <div>
                    <h2 class="font-display font-bold text-sm uppercase tracking-wider text-slate-900">
                        Istilah Glosarium Aktif
                    </h2>
                    <span class="text-xs text-slate-500">Tampil langsung di halaman publik /glosarium</span>
                </div>
                <span class="text-xs font-bold text-[#C2410C] bg-orange-50 px-2.5 py-1 rounded-lg border border-orange-200">
                    {{ $glossaries->total() }} Istilah
                </span>
            </div>

            <div class="divide-y divide-slate-100">
                @forelse($glossaries as $term)
                    <div class="p-4 hover:bg-slate-50/70 transition-colors flex items-start justify-between gap-4">
                        <div class="space-y-1 flex-1">
                            <div class="flex items-center gap-2">
                                <span class="w-6 h-6 rounded-md bg-orange-100 text-[#C2410C] font-bold text-xs flex items-center justify-center shrink-0">
                                    {{ $term->letter }}
                                </span>
                                <h3 class="font-bold text-sm text-slate-900">
                                    {{ $term->term }}
                                </h3>
                                <span class="text-[10px] px-2 py-0.5 rounded bg-slate-100 text-slate-600 font-medium">
                                    {{ $term->category }}
                                </span>
                            </div>
                            <p class="text-xs text-slate-600 leading-relaxed pl-8">
                                {{ $term->definition }}
                            </p>
                            @if($term->example)
                                <p class="text-[11px] text-slate-400 italic pl-8">
                                    Contoh: "{{ $term->example }}"
                                </p>
                            @endif
                        </div>

                        <div class="flex items-center space-x-1 shrink-0">
                            <button 
                                type="button" 
                                @click="openEdit({{ json_encode($term) }})"
                                class="p-1.5 text-slate-500 hover:text-[#C2410C] hover:bg-orange-50 rounded-lg transition-colors" 
                                title="Edit Istilah">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                            </button>
                            <form action="{{ route('admin.glossaries.destroy', $term->id) }}" method="POST" onsubmit="return confirm('Hapus istilah ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="p-1.5 text-slate-400 hover:text-rose-600 hover:bg-rose-50 rounded-lg transition-colors" title="Hapus Istilah">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                </button>
                            </form>
                        </div>
                    </div>
                @empty
                    <div class="p-8 text-center text-slate-400 text-sm">
                        Belum ada istilah di glosarium.
                    </div>
                @endforelse
            </div>

            @if($glossaries->hasPages())
                <div class="p-4 border-t border-slate-100">
                    {{ $glossaries->links() }}
                </div>
            @endif
        </div>

        <!-- KOLOM KANAN: FORM TAMBAH ISTILAH (5/12) -->
        <div class="lg:col-span-5 bg-white border border-slate-200 rounded-2xl p-6 shadow-xs space-y-4">
            <h3 class="font-display font-bold text-sm uppercase tracking-wider text-slate-900 pb-2 border-b border-slate-100">
                + Tambah Istilah Glosarium Baru
            </h3>

            <form action="{{ route('admin.glossaries.store') }}" method="POST" class="space-y-4 text-xs">
                @csrf

                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Nama Istilah Teknis <span class="text-rose-500">*</span></label>
                    <input type="text" name="term" required placeholder="Cth: Aanstamping, Thinbed, Sloof" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-800 focus:outline-none focus:bg-white focus:ring-1 focus:ring-[#C2410C]">
                </div>

                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Kategori Istilah <span class="text-rose-500">*</span></label>
                    <select name="category" required class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-800">
                        <option value="Struktur & Pondasi">Struktur &amp; Pondasi</option>
                        <option value="Finishing & Proteksi">Finishing &amp; Proteksi</option>
                        <option value="Pipa & Drainase">Pipa &amp; Drainase</option>
                        <option value="Perawatan & Maintenance">Perawatan &amp; Maintenance</option>
                    </select>
                </div>

                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Definisi Teknis Baku <span class="text-rose-500">*</span></label>
                    <textarea name="definition" rows="3" required placeholder="Uraikan pengertian teknis yang mudah dipahami pemilik rumah..." class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-800 focus:outline-none focus:bg-white"></textarea>
                </div>

                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Contoh Penggunaan Lapangan</label>
                    <textarea name="example" rows="2" placeholder="Cth: Tukang menyusun batu kali tegak setebal 20 cm..." class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-800 focus:outline-none focus:bg-white"></textarea>
                </div>

                <button type="submit" class="w-full py-2.5 px-4 bg-[#C2410C] hover:bg-[#9A3412] text-white font-bold rounded-xl text-xs transition-colors shadow-2xs">
                    + Simpan ke Glosarium Publik
                </button>
            </form>
        </div>
    </div>

    <!-- MODAL EDIT ISTILAH -->
    <div x-show="editModalOpen" x-cloak class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
        <div class="bg-white border border-slate-200 rounded-2xl max-w-lg w-full p-6 shadow-2xl space-y-4" @click.away="editModalOpen = false">
            <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                <h3 class="font-display font-bold text-sm text-slate-900">
                    Edit Istilah Glosarium
                </h3>
                <button type="button" @click="editModalOpen = false" class="text-slate-400 hover:text-slate-700 text-lg font-bold">&times;</button>
            </div>

            <form :action="'{{ url('admin/glossaries') }}/' + editItem.id" method="POST" class="space-y-4 text-xs">
                @csrf
                @method('PUT')

                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Nama Istilah</label>
                    <input type="text" name="term" x-model="editItem.term" required class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-800">
                </div>

                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Kategori</label>
                    <select name="category" x-model="editItem.category" required class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-800">
                        <option value="Struktur & Pondasi">Struktur &amp; Pondasi</option>
                        <option value="Finishing & Proteksi">Finishing &amp; Proteksi</option>
                        <option value="Pipa & Drainase">Pipa &amp; Drainase</option>
                        <option value="Perawatan & Maintenance">Perawatan &amp; Maintenance</option>
                    </select>
                </div>

                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Definisi Teknis</label>
                    <textarea name="definition" rows="3" x-model="editItem.definition" required class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-800"></textarea>
                </div>

                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Contoh Penggunaan</label>
                    <textarea name="example" rows="2" x-model="editItem.example" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-800"></textarea>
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
