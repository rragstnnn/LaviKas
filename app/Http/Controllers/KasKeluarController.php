<?php

namespace App\Http\Controllers;

use App\Models\BukuBesar;
use App\Models\KasKeluar;
use App\Models\KategoriPengeluaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class KasKeluarController extends Controller
{
    private function generateKodeReferensi()
    {
        $prefix = 'KK-';

        $kodeTerakhir = DB::table('kas_keluars')
            ->where('nomor_referensi', 'like', $prefix . '%')
            ->orderByDesc('nomor_referensi')
            ->limit(1)
            ->value('nomor_referensi');

        $nomor = $kodeTerakhir
            ? (int) substr($kodeTerakhir, 3) + 1
            : 1;

        return $prefix . str_pad($nomor, 4, '0', STR_PAD_LEFT);
    }

    public function index()
    {
        $title = 'Kas Keluar';
        $dataKasKeluar = KasKeluar::with('kategori')
            ->orderBy('tanggal', 'desc')
            ->orderBy('id', 'desc')
            ->get();
        return view('kasKeluar.index', compact('title', 'dataKasKeluar'));
    }

    public function create()
    {
        $title = 'Tambah Kas Keluar';
        $kodeReferensi = $this->generateKodeReferensi();
        $kategoris = KategoriPengeluaran::orderBy('nama_kategori')->get();
        return view('kasKeluar.create', compact('title', 'kodeReferensi', 'kategoris'));
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'nomor_referensi' => 'required|string|max:255|unique:kas_keluars,nomor_referensi',
            'kategori_pengeluaran_id' => 'required|exists:kategori_pengeluarans,id',
            'tanggal' => 'required|date',
            'keterangan' => 'nullable|string|max:255',
            'jumlah' => 'required|numeric|min:0',
        ]);

        $validatedData['user_id'] = Auth::id();

        DB::transaction(function () use ($validatedData) {
            // 1. Simpan data ke tabel kas_keluars
            $kasKeluar = KasKeluar::create($validatedData);

            // 2. Posting otomatis ke buku besar (kas keluar = kredit)
            BukuBesar::create([
                'tanggal' => $kasKeluar->tanggal,
                'nomor_referensi' => $kasKeluar->nomor_referensi,
                'keterangan' => 'Kas Keluar: ' . ($kasKeluar->keterangan ?? '-'),
                'debit' => 0,
                'kredit' => $kasKeluar->jumlah,
                'saldo' => 0,
            ]);

            // 3. Hitung ulang saldo berjalan
            BukuBesar::hitungUlangSaldo();
        });

        return redirect()->route('kaskeluar.index')->with('success', 'Kas Keluar berhasil ditambahkan.');
    }

    public function edit(KasKeluar $kasKeluar)
    {
        $title = 'Edit Kas Keluar';
        $kategoris = KategoriPengeluaran::orderBy('nama_kategori')->get();
        return view('kasKeluar.edit', compact('title', 'kasKeluar', 'kategoris'));
    }

    public function update(Request $request, KasKeluar $kasKeluar)
    {
        $validatedData = $request->validate([
            'nomor_referensi' => 'required|string|max:255|unique:kas_keluars,nomor_referensi,' . $kasKeluar->id,
            'kategori_pengeluaran_id' => 'required|exists:kategori_pengeluarans,id',
            'tanggal' => 'required|date',
            'keterangan' => 'nullable|string|max:255',
            'jumlah' => 'required|numeric|min:0',
        ]);

        DB::transaction(function () use ($request, $kasKeluar, $validatedData) {
            // Simpan nomor referensi lama untuk mencari baris di buku besar
            $oldReferensi = $kasKeluar->nomor_referensi;

            // 1. Update data kas keluar
            $kasKeluar->update($validatedData);

            // 2. Update baris buku besar yang bersangkutan
            $bukuBesar = BukuBesar::where('nomor_referensi', $oldReferensi)->first();

            $dataBukuBesar = [
                'tanggal' => $request->tanggal,
                'nomor_referensi' => $request->nomor_referensi,
                'keterangan' => 'Kas Keluar: ' . ($request->keterangan ?? '-'),
                'debit' => 0,
                'kredit' => $request->jumlah,
            ];

            if ($bukuBesar) {
                $bukuBesar->update($dataBukuBesar);
            } else {
                BukuBesar::create($dataBukuBesar + ['saldo' => 0]);
            }

            // 3. Hitung ulang saldo berjalan
            BukuBesar::hitungUlangSaldo();
        });

        return redirect()->route('kaskeluar.index')->with('success', 'Kas Keluar berhasil diperbarui.');
    }

    public function destroy(KasKeluar $kasKeluar)
    {
        DB::transaction(function () use ($kasKeluar) {
            // 1. Hapus baris buku besar dengan nomor referensi yang sama
            BukuBesar::where('nomor_referensi', $kasKeluar->nomor_referensi)->delete();

            // 2. Hapus data kas keluar
            $kasKeluar->delete();

            // 3. Hitung ulang saldo berjalan
            BukuBesar::hitungUlangSaldo();
        });

        return back()->with('success', 'Kas Keluar berhasil dihapus.');
    }
}
