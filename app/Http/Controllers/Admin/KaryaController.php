<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Karya;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class KaryaController extends Controller
{
    public function index()
    {
        $karyas = Karya::latest()->get()->map(function ($item) {
            return [
                'id' => $item->id,
                'title' => $item->judul,
                'date' => $item->bulan_tahun,
                'desc' => $item->deskripsi,
                'img' => $item->gambar
                    ? (Str::startsWith($item->gambar, ['http://', 'https://'])
                        ? $item->gambar
                        : asset('storage/' . $item->gambar))
                    : 'https://images.unsplash.com/photo-1498050108023-c5249f4df085?auto=format&fit=crop&w=900&q=80',
            ];
        });

        return view('admin.karya.index', compact('karyas'));
    }

    public function store(Request $request)
    {
        $validated =$request->validate([
            'judul' => ['required', 'string', 'max:255'],
            'bulan_tahun' => ['required', 'string', 'max:100'],
            'deskripsi' => ['required', 'string'],
            'gambar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        if ($request->hasFile('gambar')) {
            $validated['gambar'] =$request->file('gambar')->store('karya', 'public');
        } else {
            $validated['gambar'] = null;
        }

        Karya::create($validated);

        return redirect()
            ->route('admin.karya')
            ->with('success', 'Karya baru berhasil ditambahkan.');
    }

    public function update(Request $request, Karya$karya)
    {
        $validated =$request->validate([
            'judul' => ['required', 'string', 'max:255'],
            'bulan_tahun' => ['required', 'string', 'max:100'],
            'deskripsi' => ['required', 'string'],
            'gambar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        if ($request->hasFile('gambar')) {
            // Hapus gambar lama jika berasal dari storage lokal
            if ($karya->gambar && !Str::startsWith($karya->gambar, ['http://', 'https://'])) {
                Storage::disk('public')->delete($karya->gambar);
            }

            $validated['gambar'] =$request->file('gambar')->store('karya', 'public');
        } else {
            unset($validated['gambar']);
        }

        $karya->update($validated);

        return redirect()
            ->route('admin.karya')
            ->with('success', 'Karya berhasil diperbarui.');
    }

    public function destroy(Karya $karya)
    {
        if ($karya->gambar && !Str::startsWith($karya->gambar, ['http://', 'https://'])) {
            Storage::disk('public')->delete($karya->gambar);
        }

        $karya->delete();

        return redirect()
            ->route('admin.karya')
            ->with('success', 'Karya berhasil dihapus.');
    }
}