<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteContent;
use Illuminate\Http\Request;

class KontenController extends Controller
{
    public function index()
    {
        $contents = SiteContent::pluck('value', 'key')->toArray();

        return view('admin.konten.index', compact('contents'));
    }

    public function update(Request $request, string $group)
    {
        $allowedGroups = ['hero', 'profile', 'layanan', 'faq', 'kontak'];

        abort_unless(in_array($group, $allowedGroups, true), 404);

        $data = $request->except(['_token', '_method']);

        foreach ($data as $key => $value) {
            SiteContent::setValue($group, $key, $value);
        }

        return redirect()
            ->route('admin.konten', ['tab' => $group])
            ->with('success', 'Perubahan konten ' . ucfirst($group) . ' berhasil disimpan.');
    }
}