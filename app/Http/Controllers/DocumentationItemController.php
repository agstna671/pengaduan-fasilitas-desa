<?php

namespace App\Http\Controllers;

use App\Models\DocumentationItem;
use App\Models\Hamlet;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DocumentationItemController extends Controller
{
    public function index()
    {
        $items = DocumentationItem::with('hamlet')
            ->latest('completed_at')
            ->latest('id')
            ->paginate(12);

        return view('admin.documentations.index', compact('items'));
    }

    public function create()
    {
        $hamlets = Hamlet::orderBy('name')->get();
        return view('admin.documentations.create', compact('hamlets'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string', 'max:500'],
            'hamlet_id' => ['nullable', 'exists:hamlets,id'],
            'completed_at' => ['nullable', 'date'],
            'is_published' => ['nullable', 'boolean'],
            'photo' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ]);

        $path = $request->file('photo')->store('documentations', 'public');

        DocumentationItem::create([
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'hamlet_id' => $validated['hamlet_id'] ?? null,
            'completed_at' => $validated['completed_at'] ?? null,
            'is_published' => $request->boolean('is_published', true),
            'photo_path' => $path,
        ]);

        return redirect()
            ->route('admin.documentations.index')
            ->with('success', 'Dokumentasi penanganan berhasil ditambahkan.');
    }

    public function edit(DocumentationItem $documentation)
    {
        $hamlets = Hamlet::orderBy('name')->get();
        return view('admin.documentations.edit', compact('documentation', 'hamlets'));
    }

    public function update(Request $request, DocumentationItem $documentation)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string', 'max:500'],
            'hamlet_id' => ['nullable', 'exists:hamlets,id'],
            'completed_at' => ['nullable', 'date'],
            'is_published' => ['nullable', 'boolean'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ]);

        $data = [
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'hamlet_id' => $validated['hamlet_id'] ?? null,
            'completed_at' => $validated['completed_at'] ?? null,
            'is_published' => $request->boolean('is_published'),
        ];

        if ($request->hasFile('photo')) {
            if ($documentation->photo_path && Storage::disk('public')->exists($documentation->photo_path)) {
                Storage::disk('public')->delete($documentation->photo_path);
            }
            $data['photo_path'] = $request->file('photo')->store('documentations', 'public');
        }

        $documentation->update($data);

        return redirect()
            ->route('admin.documentations.index')
            ->with('success', 'Dokumentasi penanganan berhasil diperbarui.');
    }

    public function destroy(DocumentationItem $documentation)
    {
        if ($documentation->photo_path && Storage::disk('public')->exists($documentation->photo_path)) {
            Storage::disk('public')->delete($documentation->photo_path);
        }

        $documentation->delete();

        return redirect()
            ->route('admin.documentations.index')
            ->with('success', 'Dokumentasi penanganan berhasil dihapus.');
    }
}