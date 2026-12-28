<?php

namespace App\Http\Controllers;

use App\Models\KategoriPengeluaran;
use Illuminate\Http\Request;

class KategoriPengeluaranController extends Controller
{
    public function index()
    {
        return view('master.index', [
            'title' => 'Kategori Pengeluaran',
            'items' => KategoriPengeluaran::orderBy('id')->get(),
            'field' => 'nama_kategori',
            'label' => 'Kategori Pengeluaran',
            'prefix' => 'kategori',
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama_kategori' => 'required|string|max:100|unique:kategori_pengeluarans,nama_kategori',
        ]);

        KategoriPengeluaran::create($data);

        return back()->with('success', 'Kategori pengeluaran berhasil ditambahkan.');
    }

    public function update(Request $request, KategoriPengeluaran $kategori)
    {
        $data = $request->validate([
            'nama_kategori' => 'required|string|max:100|unique:kategori_pengeluarans,nama_kategori,' . $kategori->id,
        ]);

        $kategori->update($data);

        return back()->with('success', 'Kategori pengeluaran berhasil diperbarui.');
    }

    public function destroy(KategoriPengeluaran $kategori)
    {
        // Kategori yang sudah dipakai pada kas keluar tidak boleh dihapus
        if ($kategori->kasKeluars()->exists()) {
            return back()->withErrors([
                'hapus' => 'Kategori "' . $kategori->nama_kategori . '" sudah dipakai pada kas keluar, jadi tidak bisa dihapus.',
            ]);
        }

        $kategori->delete();

        return back()->with('success', 'Kategori pengeluaran berhasil dihapus.');
    }
}
