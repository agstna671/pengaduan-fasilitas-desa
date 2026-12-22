<?php

namespace App\Http\Controllers;

use App\Models\ReportCategory;
use Illuminate\Http\Request;

class ReportCategoryController extends Controller
{
    public function index()
    {
        ReportCategory::firstOrCreate(
            ['name' => 'Lainnya'],
            ['description' => 'Fasilitas umum desa di luar kategori utama yang dilaporkan warga.']
        );

        $categories = ReportCategory::withCount('reports')
            ->orderByRaw("CASE WHEN name = 'Lainnya' THEN 1 ELSE 0 END")
            ->orderBy('name')
            ->paginate(12);

        return view('admin.categories.index', compact('categories'));
    }

    public function create()
    {
        return view('admin.categories.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100', 'unique:report_categories,name'],
            'description' => ['nullable', 'string', 'max:255'],
        ]);

        ReportCategory::create($validated);

        return redirect()
            ->route('admin.categories.index')
            ->with('success', 'Kategori pengaduan berhasil ditambahkan.');
    }

    public function edit(ReportCategory $category)
    {
        return view('admin.categories.edit', compact('category'));
    }

    public function update(Request $request, ReportCategory $category)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100', 'unique:report_categories,name,' . $category->id],
            'description' => ['nullable', 'string', 'max:255'],
        ]);

        $category->update($validated);

        return redirect()
            ->route('admin.categories.index')
            ->with('success', 'Kategori pengaduan berhasil diperbarui.');
    }

    public function destroy(ReportCategory $category)
    {
        if ($category->reports()->exists()) {
            return redirect()
                ->route('admin.categories.index')
                ->with('error', 'Kategori tidak dapat dihapus karena masih dipakai pada data pengaduan.');
        }

        $category->delete();

        return redirect()
            ->route('admin.categories.index')
            ->with('success', 'Kategori pengaduan berhasil dihapus.');
    }
}