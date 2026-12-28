<?php

namespace App\Http\Controllers;

use App\Models\JenisLayanan;
use Illuminate\Http\Request;

class JenisLayananController extends Controller
{
    public function index()
    {
        return view('master.index', [
            'title' => 'Jenis Layanan',
            'items' => JenisLayanan::orderBy('id')->get(),
            'field' => 'nama_layanan',
            'label' => 'Jenis Layanan',
            'prefix' => 'jenislayanan',
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama_layanan' => 'required|string|max:100|unique:jenis_layanans,nama_layanan',
        ]);

        JenisLayanan::create($data);

        return back()->with('success', 'Jenis layanan berhasil ditambahkan.');
    }

    public function update(Request $request, JenisLayanan $jenisLayanan)
    {
        $data = $request->validate([
            'nama_layanan' => 'required|string|max:100|unique:jenis_layanans,nama_layanan,' . $jenisLayanan->id,
        ]);

        $jenisLayanan->update($data);

        return back()->with('success', 'Jenis layanan berhasil diperbarui.');
    }

    public function destroy(JenisLayanan $jenisLayanan)
    {
        // Layanan yang sudah dipakai pada rekap pendapatan tidak boleh dihapus
        if ($jenisLayanan->details()->exists()) {
            return back()->withErrors([
                'hapus' => 'Jenis layanan "' . $jenisLayanan->nama_layanan . '" sudah dipakai pada rekap pendapatan, jadi tidak bisa dihapus.',
            ]);
        }

        $jenisLayanan->delete();

        return back()->with('success', 'Jenis layanan berhasil dihapus.');
    }
}
