<?php

namespace App\Http\Controllers;

use App\Models\Hamlet;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HamletController extends Controller
{
    public function index(): View
    {
        $hamlets = Hamlet::withCount('reports')
            ->orderBy('id')
            ->get();

        return view('admin.hamlets.index', compact('hamlets'));
    }

    public function create(): View
    {
        return view('admin.hamlets.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'rt_rw' => ['nullable', 'string', 'max:50'],
            'head_name' => ['nullable', 'string', 'max:120'],
        ]);

        Hamlet::create($validated);

        return redirect()
            ->route('admin.hamlets.index')
            ->with('success', 'Wilayah dusun berhasil ditambahkan.');
    }

    public function edit(Hamlet $hamlet): View
    {
        return view('admin.hamlets.edit', compact('hamlet'));
    }

    public function update(Request $request, Hamlet $hamlet): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'rt_rw' => ['nullable', 'string', 'max:50'],
            'head_name' => ['nullable', 'string', 'max:120'],
        ]);

        $hamlet->update($validated);

        return redirect()
            ->route('admin.hamlets.index')
            ->with('success', 'Wilayah dusun berhasil diperbarui.');
    }

    public function destroy(Hamlet $hamlet): RedirectResponse
    {
        if ($hamlet->reports()->exists()) {
            return back()->with('error', 'Wilayah dusun tidak dapat dihapus karena masih memiliki data pengaduan.');
        }

        $hamlet->delete();

        return redirect()
            ->route('admin.hamlets.index')
            ->with('success', 'Wilayah dusun berhasil dihapus.');
    }
}