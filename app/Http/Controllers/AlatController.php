<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Alat;
use Illuminate\Support\Facades\DB;

class AlatController extends Controller
{
    protected $title = 'Alat';
    protected $menu = 'alat';
    protected $directory = 'admin.alat';

    public function index()
    {
        $data['title'] = $this->title;
        $data['menu'] = $this->menu;
        $data['alats'] = Alat::latest()->get();
        return view($this->directory . '.index', $data);
    }

    public function create()
    {
        $data['title'] = $this->title;
        $data['menu'] = $this->menu;
        return view($this->directory . '.create', $data);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_alat' => 'required|string|max:255',
            'kategori' => 'required|string|max:255',
            'jumlah_total' => 'required|integer|min:0',
            'jumlah_tersedia' => 'required|integer|min:0|lte:jumlah_total',
            'kondisi' => 'required|in:baik,rusak',
        ]);

        Alat::create($validated);
        return redirect()->route('alats.index')->with('success', 'Data alat berhasil ditambahkan.');
    }

    public function show(string $id)
    {
        $alat = Alat::findOrFail($id);
        return view($this->directory . '.show', compact('alat'));
    }

    public function edit(string $id)
    {
        $alat = Alat::findOrFail($id);
        $data['title'] = $this->title;
        $data['menu'] = $this->menu;
        $data['alat'] = $alat;
        return view($this->directory . '.edit', $data);
    }

    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'nama_alat' => 'required|string|max:255',
            'kategori' => 'required|string|max:255',
            'jumlah_total' => 'required|integer|min:0',
            'jumlah_tersedia' => 'required|integer|min:0|lte:jumlah_total',
            'kondisi' => 'required|in:baik,rusak',
        ]);

        $alat = Alat::findOrFail($id);
        $alat->update($validated);
        return redirect()->route('alats.index')->with('success', 'Data alat berhasil diubah.');
    }

    public function destroy(string $id)
    {
        $alat = Alat::findOrFail($id);
        $alat->delete();
        return redirect()->route('alats.index')->with('success', 'Data alat berhasil dihapus.');
    }
}
