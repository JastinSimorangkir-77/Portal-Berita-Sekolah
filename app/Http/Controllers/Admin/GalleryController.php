<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\GalleryRequest;
use App\Models\Gallery;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class GalleryController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        $galleries = Gallery::with('user')
            ->when($user->isEditor(), fn ($q) => $q->where('user_id', $user->id))
            ->latest('published_at')
            ->latest('id')
            ->paginate(12);

        return view('admin.galleries.index', compact('galleries'));
    }

    public function create(): View
    {
        return view('admin.galleries.create');
    }

    public function store(GalleryRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $path = $request->file('image')->store('galleries', 'public');

        Gallery::create([
            'user_id' => $request->user()->id,
            'image_path' => $path,
            'description' => $data['description'],
            'published_at' => $data['published_at'],
        ]);

        return redirect()->route('admin.galeri.index')->with('success', 'Foto galeri berhasil ditambahkan.');
    }

    public function edit(Gallery $galeri): View
    {
        Gate::authorize('update', $galeri);

        return view('admin.galleries.edit', compact('galeri'));
    }

    public function update(GalleryRequest $request, Gallery $galeri): RedirectResponse
    {
        Gate::authorize('update', $galeri);

        $data = $request->validated();
        $imagePath = $galeri->image_path;

        if ($request->hasFile('image')) {
            if ($imagePath && ! str_starts_with($imagePath, 'http')) {
                Storage::disk('public')->delete($imagePath);
            }
            $imagePath = $request->file('image')->store('galleries', 'public');
        }

        $galeri->update([
            'image_path' => $imagePath,
            'description' => $data['description'],
            'published_at' => $data['published_at'],
        ]);

        return redirect()->route('admin.galeri.index')->with('success', 'Foto galeri berhasil diperbarui.');
    }

    public function destroy(Gallery $galeri): RedirectResponse
    {
        Gate::authorize('delete', $galeri);

        if ($galeri->image_path && ! str_starts_with($galeri->image_path, 'http')) {
            Storage::disk('public')->delete($galeri->image_path);
        }

        $galeri->delete();

        return redirect()->route('admin.galeri.index')->with('success', 'Foto galeri berhasil dihapus.');
    }
}
