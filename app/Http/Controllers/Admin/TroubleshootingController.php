<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Troubleshooting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TroubleshootingController extends Controller
{
    public function index(): View
    {
        $troubleshootings = Troubleshooting::orderBy('order')->latest()->paginate(15);
        $articles = Article::published()->orderBy('title')->get(['id', 'title', 'slug']);

        return view('admin.troubleshootings.index', compact('troubleshootings', 'articles'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'zone' => ['required', 'string', 'max:100'],
            'zone_slug' => ['required', 'string', 'in:struktur,lantai,pipa,atap'],
            'urgency_level' => ['required', 'string', 'in:Kritis,Sedang,Ringan'],
            'symptoms' => ['required', 'string'],
            'causes' => ['required', 'string'],
            'emergency_fix' => ['required', 'string'],
            'permanent_fix' => ['required', 'string'],
            'article_slug' => ['nullable', 'string'],
            'order' => ['nullable', 'integer'],
        ]);

        Troubleshooting::create([
            'title' => $validated['title'],
            'zone' => $validated['zone'],
            'zone_slug' => $validated['zone_slug'],
            'urgency_level' => $validated['urgency_level'],
            'symptoms' => $validated['symptoms'],
            'causes' => $validated['causes'],
            'emergency_fix' => $validated['emergency_fix'],
            'permanent_fix' => $validated['permanent_fix'],
            'article_slug' => $validated['article_slug'] ?? null,
            'order' => $validated['order'] ?? 0,
            'is_active' => true,
        ]);

        return redirect()->route('admin.troubleshootings.index')
            ->with('success', 'Diagnosa masalah baru berhasil ditambahkan dan langsung aktif di halaman web publik.');
    }

    public function update(Request $request, Troubleshooting $troubleshooting): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'zone' => ['required', 'string', 'max:100'],
            'zone_slug' => ['required', 'string', 'in:struktur,lantai,pipa,atap'],
            'urgency_level' => ['required', 'string', 'in:Kritis,Sedang,Ringan'],
            'symptoms' => ['required', 'string'],
            'causes' => ['required', 'string'],
            'emergency_fix' => ['required', 'string'],
            'permanent_fix' => ['required', 'string'],
            'article_slug' => ['nullable', 'string'],
            'order' => ['nullable', 'integer'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $troubleshooting->update([
            'title' => $validated['title'],
            'zone' => $validated['zone'],
            'zone_slug' => $validated['zone_slug'],
            'urgency_level' => $validated['urgency_level'],
            'symptoms' => $validated['symptoms'],
            'causes' => $validated['causes'],
            'emergency_fix' => $validated['emergency_fix'],
            'permanent_fix' => $validated['permanent_fix'],
            'article_slug' => $validated['article_slug'] ?? null,
            'order' => $validated['order'] ?? 0,
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()->route('admin.troubleshootings.index')
            ->with('success', 'Perubahan diagnosa masalah "' . $troubleshooting->title . '" berhasil disimpan.');
    }

    public function destroy(Troubleshooting $troubleshooting): RedirectResponse
    {
        $troubleshooting->delete();

        return redirect()->route('admin.troubleshootings.index')
            ->with('success', 'Kasus diagnosa masalah berhasil dihapus.');
    }
}
