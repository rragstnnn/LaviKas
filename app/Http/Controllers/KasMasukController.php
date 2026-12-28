<?php

namespace App\Http\Controllers;

use App\Models\BukuBesar;
use App\Models\DetailKasMasuk;
use App\Models\JenisLayanan;
use App\Models\KasMasuk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class KasMasukController extends Controller
{
    private function generateKodeReferensi()
    {
        $prefix = 'KM-';

        $kodeTerakhir = DB::table('kas_masuks')
            ->where('nomor_referensi', 'like', $prefix . '%')
            ->orderByDesc('nomor_referensi')
            ->limit(1)
            ->value('nomor_referensi');

        $nomor = $kodeTerakhir
            ? (int) substr($kodeTerakhir, 3) + 1
            : 1;

        return $prefix . str_pad($nomor, 4, '0', STR_PAD_LEFT);
    }

    /**
     * Ambil rincian nominal per jenis layanan dari form.
     * Hasil: array [id_jenis_layanan => nominal]. Hanya nominal > 0 yang dipakai.
     */
    private function ambilRincian(Request $request)
    {
        $request->validate([
            'nominal' => 'required|array',
            'nominal.*' => 'nullable|numeric|min:0',
        ]);

        $idValid = JenisLayanan::pluck('id')->all();
        $rincian = [];

        foreach ((array) $request->input('nominal', []) as $idLayanan => $nilai) {
            if (!in_array((int) $idLayanan, $idValid, true)) {
                continue;
            }
            if ($nilai === null || $nilai === '' || (float) $nilai <= 0) {
                continue;
            }
            $rincian[(int) $idLayanan] = round((float) $nilai, 2);
        }

        if (empty($rincian)) {
            throw ValidationException::withMessages([
                'nominal' => 'Isi nominal minimal pada satu jenis layanan.',
            ]);
        }

        return $rincian;
    }

    private function simpanRincian(KasMasuk $kasMasuk, array $rincian)
    {
        foreach ($rincian as $idLayanan => $nominal) {
            DetailKasMasuk::create([
                'kas_masuk_id' => $kasMasuk->id,
                'jenis_layanan_id' => $idLayanan,
                'nominal' => $nominal,
            ]);
        }
    }

    public function index()
    {
        $dataKasMasuk = KasMasuk::with('details.jenisLayanan')
            ->orderBy('tanggal', 'desc')
            ->orderBy('id', 'desc')
            ->get();
        $title = 'Kas Masuk';
        return view('kasMasuk.index', compact('title', 'dataKasMasuk'));
    }

    public function create()
    {
        $kodeReferensi = $this->generateKodeReferensi();
        $jenisLayanans = JenisLayanan::orderBy('id')->get();
        $title = 'Rekap Pendapatan Harian';
        return view('kasMasuk.create', compact('kodeReferensi', 'title', 'jenisLayanans'));
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'nomor_referensi' => 'required|string|max:255|unique:kas_masuks,nomor_referensi',
            'tanggal' => 'required|date',
            'keterangan' => 'nullable|string|max:255',
        ]);

        $rincian = $this->ambilRincian($request);
        $total = array_sum($rincian);

        // Transaksi database: jika satu langkah gagal, semuanya dibatalkan
        DB::transaction(function () use ($validatedData, $rincian, $total) {
            // 1. Simpan header rekap harian ke kas_masuks (jumlah = total semua layanan)
            $kasMasuk = KasMasuk::create([
                'user_id' => Auth::id(),
                'tanggal' => $validatedData['tanggal'],
                'nomor_referensi' => $validatedData['nomor_referensi'],
                'jumlah' => $total,
                'keterangan' => $validatedData['keterangan'] ?? null,
            ]);

            // 2. Simpan rincian per jenis layanan
            $this->simpanRincian($kasMasuk, $rincian);

            // 3. Posting otomatis ke buku besar (kas masuk = debit)
            BukuBesar::create([
                'tanggal' => $kasMasuk->tanggal,
                'nomor_referensi' => $kasMasuk->nomor_referensi,
                'keterangan' => 'Kas Masuk: ' . ($kasMasuk->keterangan ?? '-'),
                'debit' => $kasMasuk->jumlah,
                'kredit' => 0,
                'saldo' => 0,
            ]);

            // 4. Hitung ulang saldo berjalan
            BukuBesar::hitungUlangSaldo();
        });

        return redirect()->route('kasmasuk.index')->with('success', 'Rekap pendapatan harian berhasil disimpan.');
    }

    public function edit(KasMasuk $kasMasuk)
    {
        $title = 'Edit Rekap Pendapatan Harian';
        $jenisLayanans = JenisLayanan::orderBy('id')->get();
        // [id_jenis_layanan => nominal] untuk mengisi form
        $nominalLama = $kasMasuk->details()->pluck('nominal', 'jenis_layanan_id');

        return view('kasMasuk.edit', compact('title', 'kasMasuk', 'jenisLayanans', 'nominalLama'));
    }

    public function update(Request $request, KasMasuk $kasMasuk)
    {
        $validatedData = $request->validate([
            'tanggal' => 'required|date',
            'keterangan' => 'nullable|string|max:255',
        ]);

        $rincian = $this->ambilRincian($request);
        $total = array_sum($rincian);

        DB::transaction(function () use ($kasMasuk, $validatedData, $rincian, $total) {
            // 1. Update header
            $kasMasuk->update([
                'tanggal' => $validatedData['tanggal'],
                'keterangan' => $validatedData['keterangan'] ?? null,
                'jumlah' => $total,
            ]);

            // 2. Ganti rincian lama dengan rincian baru
            DetailKasMasuk::where('kas_masuk_id', $kasMasuk->id)->delete();
            $this->simpanRincian($kasMasuk, $rincian);

            // 3. Sinkronkan baris buku besar (dicari lewat nomor referensi)
            $dataBukuBesar = [
                'tanggal' => $kasMasuk->tanggal,
                'keterangan' => 'Kas Masuk: ' . ($kasMasuk->keterangan ?? '-'),
                'debit' => $kasMasuk->jumlah,
                'kredit' => 0,
            ];

            $bukuBesar = BukuBesar::where('nomor_referensi', $kasMasuk->nomor_referensi)->first();

            if ($bukuBesar) {
                $bukuBesar->update($dataBukuBesar);
            } else {
                BukuBesar::create($dataBukuBesar + [
                    'nomor_referensi' => $kasMasuk->nomor_referensi,
                    'saldo' => 0,
                ]);
            }

            // 4. Hitung ulang saldo berjalan
            BukuBesar::hitungUlangSaldo();
        });

        return redirect()->route('kasmasuk.index')->with('success', 'Rekap pendapatan harian berhasil diperbarui.');
    }

    public function destroy(KasMasuk $kasMasuk)
    {
        DB::transaction(function () use ($kasMasuk) {
            // 1. Hapus baris buku besar dengan nomor referensi yang sama
            BukuBesar::where('nomor_referensi', $kasMasuk->nomor_referensi)->delete();

            // 2. Hapus rincian, lalu hapus kas masuk
            DetailKasMasuk::where('kas_masuk_id', $kasMasuk->id)->delete();
            $kasMasuk->delete();

            // 3. Hitung ulang saldo berjalan
            BukuBesar::hitungUlangSaldo();
        });

        return back()->with('success', 'Kas Masuk berhasil dihapus.');
    }
}
