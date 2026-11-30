@extends('layouts.admin')

@section('title', 'Checklist Perawatan Hunian — RumahCraft')
@section('page_title', 'Manajemen Jadwal & Checklist Perawatan')

@section('content')
<div class="space-y-8" x-data="{ 
    editModalOpen: false, 
    editItem: { id: null, period: 'bulanan', title: '', description: '', guide_steps: '', order: 0, is_active: true },
    openEdit(item) {
        this.editItem = JSON.parse(JSON.stringify(item));
        this.editModalOpen = true;
    }
}">

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        <!-- KOLOM KIRI: DAFTAR CHECKLIST (7/12) -->
        <div class="lg:col-span-7 bg-white border border-slate-200 rounded-2xl shadow-xs overflow-hidden">
            <div class="p-5 border-b border-slate-100 flex items-center justify-between">
                <div>
                    <h2 class="font-display font-bold text-sm uppercase tracking-wider text-slate-900">
                        Item Checklist Aktif
                    </h2>
                    <span class="text-xs text-slate-500">Tampil langsung di halaman publik /checklist-perawatan</span>
                </div>
                <span class="text-xs font-bold text-[#C2410C] bg-orange-50 px-2.5 py-1 rounded-lg border border-orange-200">
                    {{ $checklists->total() }} Item
                </span>
            </div>

            <div class="divide-y divide-slate-100">
                @forelse($checklists as $item)
                    <div class="p-4 hover:bg-slate-50/70 transition-colors flex items-start justify-between gap-4">
                        <div class="space-y-1.5 flex-1">
                            <div class="flex items-center gap-2">
                                <span class="text-[10px] font-bold px-2 py-0.5 rounded uppercase tracking-wider {{ $item->period === 'bulanan' ? 'bg-blue-100 text-blue-800' : ($item->period === 'enam_bulanan' ? 'bg-amber-100 text-amber-800' : 'bg-emerald-100 text-emerald-800') }}">
                                    {{ $item->period === 'bulanan' ? 'Bulanan' : ($item->period === 'enam_bulanan' ? '6-Bulanan' : 'Tahunan') }}
                                </span>
                                <h3 class="font-bold text-sm text-slate-900">
                                    {{ $item->title }}
                                </h3>
                                <span class="text-[10px] text-slate-400 font-mono">
                                    Urutan: #{{ $item->order }}
                                </span>
                            </div>
                            <p class="text-xs text-slate-600 leading-relaxed">
                                {{ $item->description }}
                            </p>
                            @if($item->guide_steps)
                                <div class="text-[11px] text-slate-500 bg-slate-50 p-2.5 rounded-lg border border-slate-100 whitespace-pre-line leading-relaxed">
                                    <strong>Panduan Singkat:</strong>
                                    {{ $item->guide_steps }}
                                </div>
                            @endif
                        </div>

                        <div class="flex items-center space-x-1 shrink-0">
                            <button 
                                type="button" 
                                @click="openEdit({{ json_encode($item) }})"
                                class="p-1.5 text-slate-500 hover:text-[#C2410C] hover:bg-orange-50 rounded-lg transition-colors" 
                                title="Edit Checklist">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                            </button>
                            <form action="{{ route('admin.checklists.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Hapus item checklist ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="p-1.5 text-slate-400 hover:text-rose-600 hover:bg-rose-50 rounded-lg transition-colors" title="Hapus Checklist">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                </button>
                            </form>
                        </div>
                    </div>
                @empty
                    <div class="p-8 text-center text-slate-400 text-sm">
                        Belum ada data checklist perawatan.
                    </div>
                @endforelse
            </div>

            @if($checklists->hasPages())
                <div class="p-4 border-t border-slate-100">
                    {{ $checklists->links() }}
                </div>
            @endif
        </div>

        <!-- KOLOM KANAN: FORM TAMBAH CHECKLIST (5/12) -->
        <div class="lg:col-span-5 bg-white border border-slate-200 rounded-2xl p-6 shadow-xs space-y-4">
            <h3 class="font-display font-bold text-sm uppercase tracking-wider text-slate-900 pb-2 border-b border-slate-100">
                + Tambah Checklist Perawatan Baru
            </h3>

            <form action="{{ route('admin.checklists.store') }}" method="POST" class="space-y-4 text-xs">
                @csrf

                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Periode Inspeksi <span class="text-rose-500">*</span></label>
                    <select name="period" required class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-800">
                        <option value="bulanan">Inspeksi Rutin Bulanan</option>
                        <option value="enam_bulanan">Inspeksi Berkala 6-Bulanan</option>
                        <option value="tahunan">Inspeksi Menyeluruh Tahunan</option>
                    </select>
                </div>

                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Judul Kegiatan Perawatan <span class="text-rose-500">*</span></label>
                    <input type="text" name="title" required placeholder="Cth: Kuras Toren & Pembersihan Saringan" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-800 focus:outline-none focus:bg-white focus:ring-1 focus:ring-[#C2410C]">
                </div>

                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Uraian Ringkas Masalah yang Dicegah <span class="text-rose-500">*</span></label>
                    <textarea name="description" rows="2" required placeholder="Jelaskan alasan teknis inspeksi ini perlu dilakukan..." class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-800 focus:outline-none focus:bg-white"></textarea>
                </div>

                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Langkah Pengerjaan Praktis</label>
                    <textarea name="guide_steps" rows="3" placeholder="Pisahkan tiap tahap dengan baris baru..." class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-800 focus:outline-none focus:bg-white"></textarea>
                </div>

                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Nomor Urut Tampil</label>
                    <input type="number" name="order" value="0" min="0" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-800">
                </div>

                <button type="submit" class="w-full py-2.5 px-4 bg-[#C2410C] hover:bg-[#9A3412] text-white font-bold rounded-xl text-xs transition-colors shadow-2xs">
                    + Simpan ke Checklist Publik
                </button>
            </form>
        </div>
    </div>

    <!-- MODAL EDIT CHECKLIST -->
    <div x-show="editModalOpen" x-cloak class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
        <div class="bg-white border border-slate-200 rounded-2xl max-w-lg w-full p-6 shadow-2xl space-y-4" @click.away="editModalOpen = false">
            <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                <h3 class="font-display font-bold text-sm text-slate-900">
                    Edit Item Checklist Perawatan
                </h3>
                <button type="button" @click="editModalOpen = false" class="text-slate-400 hover:text-slate-700 text-lg font-bold">&times;</button>
            </div>

            <form :action="'{{ url('admin/checklists') }}/' + editItem.id" method="POST" class="space-y-4 text-xs">
                @csrf
                @method('PUT')

                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Periode</label>
                    <select name="period" x-model="editItem.period" required class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-800">
                        <option value="bulanan">Inspeksi Rutin Bulanan</option>
                        <option value="enam_bulanan">Inspeksi Berkala 6-Bulanan</option>
                        <option value="tahunan">Inspeksi Menyeluruh Tahunan</option>
                    </select>
                </div>

                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Judul Kegiatan</label>
                    <input type="text" name="title" x-model="editItem.title" required class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-800">
                </div>

                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Uraian Ringkas</label>
                    <textarea name="description" rows="2" x-model="editItem.description" required class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-800"></textarea>
                </div>

                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Langkah Pengerjaan</label>
                    <textarea name="guide_steps" rows="3" x-model="editItem.guide_steps" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-800"></textarea>
                </div>

                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Urutan Tampil</label>
                    <input type="number" name="order" x-model="editItem.order" min="0" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-800">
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
