<?php

namespace App\Http\Controllers;

use App\Models\Foto3d;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class Foto3dController extends Controller
{
    public function index()
    {
        $fotos = Foto3d::latest()->paginate(10);
        return view('foto3d.index', compact('fotos'));
    }

    public function create()
    {
        return view('foto3d.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'       => 'required|string|min:3|max:100',
            'category'    => 'required|string|max:50',
            'description' => 'nullable|string',
            'image'       => 'required|image|mimes:jpeg,png,jpg,webp|max:4096',
        ]);

        $path = $request->file('image')->store('foto3d', 'public');

        Foto3d::create([
            'title'       => $validated['title'],
            'category'    => $validated['category'],
            'description' => $validated['description'],
            'image_path'  => $path,
        ]);

        return redirect()->route('foto3d.index')->with('success', 'Foto 3D berhasil diunggah.');
    }

    public function edit(Foto3d $foto3d)
    {
        return view('foto3d.edit', compact('foto3d'));
    }

    public function update(Request $request, Foto3d $foto3d)
    {
        $validated = $request->validate([
            'title'       => 'required|string|min:3|max:100',
            'category'    => 'required|string|max:50',
            'description' => 'nullable|string',
            'image'       => 'nullable|image|mimes:jpeg,png,jpg,webp|max:4096',
        ]);

        $data = [
            'title'       => $validated['title'],
            'category'    => $validated['category'],
            'description' => $validated['description'],
        ];

        if ($request->hasFile('image')) {
            if ($foto3d->image_path && Storage::disk('public')->exists($foto3d->image_path)) {
                Storage::disk('public')->delete($foto3d->image_path);
            }
            $data['image_path'] = $request->file('image')->store('foto3d', 'public');
        }

        $foto3d->update($data);
        return redirect()->route('foto3d.index')->with('success', 'Foto 3D berhasil diperbarui.');
    }

    public function destroy(Foto3d $foto3d)
    {
        if ($foto3d->image_path && Storage::disk('public')->exists($foto3d->image_path)) {
            Storage::disk('public')->delete($foto3d->image_path);
        }
        $foto3d->delete();
        return redirect()->route('foto3d.index')->with('success', 'Foto 3D berhasil dihapus.');
    }
}