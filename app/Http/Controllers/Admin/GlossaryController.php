<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Glossary;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class GlossaryController extends Controller
{
    public function index(): View
    {
        $glossaries = Glossary::orderBy('term')->paginate(20);

        return view('admin.glossaries.index', compact('glossaries'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'term' => ['required', 'string', 'max:150', 'unique:glossaries,term'],
            'category' => ['required', 'string', 'max:100'],
            'definition' => ['required', 'string'],
            'example' => ['nullable', 'string'],
        ]);

        Glossary::create([
            'term' => $validated['term'],
            'letter' => strtoupper(substr(trim($validated['term']), 0, 1)),
            'category' => $validated['category'],
            'definition' => $validated['definition'],
            'example' => $validated['example'] ?? null,
            'is_active' => true,
        ]);

        return redirect()->route('admin.glossaries.index')
            ->with('success', 'Istilah baru "' . $validated['term'] . '" berhasil ditambahkan ke glosarium publik.');
    }

    public function update(Request $request, Glossary $glossary): RedirectResponse
    {
        $validated = $request->validate([
            'term' => ['required', 'string', 'max:150', 'unique:glossaries,term,' . $glossary->id],
            'category' => ['required', 'string', 'max:100'],
            'definition' => ['required', 'string'],
            'example' => ['nullable', 'string'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $glossary->update([
            'term' => $validated['term'],
            'letter' => strtoupper(substr(trim($validated['term']), 0, 1)),
            'category' => $validated['category'],
            'definition' => $validated['definition'],
            'example' => $validated['example'] ?? null,
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()->route('admin.glossaries.index')
            ->with('success', 'Perubahan istilah "' . $glossary->term . '" berhasil disimpan.');
    }

    public function destroy(Glossary $glossary): RedirectResponse
    {
        $glossary->delete();

        return redirect()->route('admin.glossaries.index')
            ->with('success', 'Istilah glosarium berhasil dihapus.');
    }
}
