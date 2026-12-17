<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\EditorRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EditorController extends Controller
{
    public function index(): View
    {
        $editors = User::withCount('articles')->orderBy('name')->get();

        return view('admin.editors.index', compact('editors'));
    }

    public function create(): View
    {
        return view('admin.editors.create');
    }

    public function store(EditorRequest $request): RedirectResponse
    {
        $data = $request->validated();

        User::create([
            'username' => $data['username'],
            'name' => $data['name'],
            'email' => $data['email'] ?? null,
            'password' => $data['password'],
            'role' => $data['role'],
            'bio' => $data['bio'] ?? null,
            'is_featured_editor' => $request->boolean('is_featured_editor'),
        ]);

        return redirect()->route('admin.editors.index')->with('success', 'Akun redaksi berhasil ditambahkan.');
    }

    public function edit(User $editor): View
    {
        return view('admin.editors.edit', compact('editor'));
    }

    public function update(EditorRequest $request, User $editor): RedirectResponse
    {
        $data = $request->validated();

        $payload = [
            'username' => $data['username'],
            'name' => $data['name'],
            'email' => $data['email'] ?? null,
            'role' => $data['role'],
            'bio' => $data['bio'] ?? null,
            'is_featured_editor' => $request->boolean('is_featured_editor'),
        ];

        if (! empty($data['password'])) {
            $payload['password'] = $data['password'];
        }

        $editor->update($payload);

        return redirect()->route('admin.editors.index')->with('success', 'Akun redaksi berhasil diperbarui.');
    }

    public function destroy(Request $request, User $editor): RedirectResponse
    {
        if ($request->user()->id === $editor->id) {
            return back()->with('error', 'Anda tidak dapat menghapus akun yang sedang digunakan.');
        }

        $editor->delete();

        return redirect()->route('admin.editors.index')->with('success', 'Akun redaksi berhasil dihapus.');
    }

    public function toggleFeatured(User $editor): RedirectResponse
    {
        $editor->update([
            'is_featured_editor' => ! $editor->is_featured_editor,
        ]);

        $message = $editor->is_featured_editor
            ? "{$editor->name} ditampilkan sebagai Editor Terpilih."
            : "{$editor->name} dihapus dari daftar Editor Terpilih.";

        return back()->with('success', $message);
    }
}
