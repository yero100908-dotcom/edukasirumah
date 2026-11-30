<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MaintenanceChecklist;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ChecklistController extends Controller
{
    public function index(): View
    {
        $checklists = MaintenanceChecklist::orderBy('period')->orderBy('order')->paginate(20);

        return view('admin.checklists.index', compact('checklists'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'period' => ['required', 'in:bulanan,enam_bulanan,tahunan'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'guide_steps' => ['nullable', 'string'],
            'order' => ['nullable', 'integer'],
        ]);

        MaintenanceChecklist::create([
            'period' => $validated['period'],
            'title' => $validated['title'],
            'description' => $validated['description'],
            'guide_steps' => $validated['guide_steps'] ?? null,
            'order' => $validated['order'] ?? 0,
            'is_active' => true,
        ]);

        return redirect()->route('admin.checklists.index')
            ->with('success', 'Item checklist perawatan baru berhasil ditambahkan.');
    }

    public function update(Request $request, MaintenanceChecklist $checklist): RedirectResponse
    {
        $validated = $request->validate([
            'period' => ['required', 'in:bulanan,enam_bulanan,tahunan'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'guide_steps' => ['nullable', 'string'],
            'order' => ['nullable', 'integer'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $checklist->update([
            'period' => $validated['period'],
            'title' => $validated['title'],
            'description' => $validated['description'],
            'guide_steps' => $validated['guide_steps'] ?? null,
            'order' => $validated['order'] ?? 0,
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()->route('admin.checklists.index')
            ->with('success', 'Perubahan checklist "' . $checklist->title . '" berhasil disimpan.');
    }

    public function destroy(MaintenanceChecklist $checklist): RedirectResponse
    {
        $checklist->delete();

        return redirect()->route('admin.checklists.index')
            ->with('success', 'Item checklist perawatan berhasil dihapus.');
    }
}
