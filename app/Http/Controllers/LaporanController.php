<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LaporanController extends Controller
{
    /**
     * Ambil rentang tanggal dari request. Jika kosong, pakai bulan berjalan.
     */
    private function rentangTanggal(Request $request)
    {
        $mulai = $request->filled('start_date')
            ? $request->start_date
            : Carbon::now()->startOfMonth()->toDateString();

        $akhir = $request->filled('end_date')
            ? $request->end_date
            : Carbon::now()->endOfMonth()->toDateString();

        return [$mulai, $akhir];
    }

    /**
     * Susun data laporan: pendapatan per jenis layanan, pengeluaran per kategori,
     * dan laba rugi sederhana untuk rentang tanggal tertentu.
     */
    private function dataLaporan($mulai, $akhir)
    {
        // Pendapatan per jenis layanan (dari rincian rekap harian)
        $perLayanan = DB::table('detail_kas_masuks as d')
            ->join('kas_masuks as k', 'k.id', '=', 'd.kas_masuk_id')
            ->join('jenis_layanans as j', 'j.id', '=', 'd.jenis_layanan_id')
            ->whereBetween('k.tanggal', [$mulai, $akhir])
            ->groupBy('j.id', 'j.nama_layanan')
            ->select(
                'j.nama_layanan',
                DB::raw('SUM(d.nominal) as total'),
                DB::raw('COUNT(DISTINCT k.id) as jumlah_rekap')
            )
            ->orderByDesc('total')
            ->get();

        // Total pendapatan = jumlah seluruh kas masuk pada periode
        $totalPendapatan = (float) DB::table('kas_masuks')
            ->whereBetween('tanggal', [$mulai, $akhir])
            ->sum('jumlah');

        // Kas masuk lama yang belum punya rincian per layanan
        $tanpaRincian = max(0, $totalPendapatan - (float) $perLayanan->sum('total'));

        // Pengeluaran per kategori
        $perKategori = DB::table('kas_keluars as k')
            ->leftJoin('kategori_pengeluarans as c', 'c.id', '=', 'k.kategori_pengeluaran_id')
            ->whereBetween('k.tanggal', [$mulai, $akhir])
            ->groupBy('c.id', 'c.nama_kategori')
            ->select(
                DB::raw("COALESCE(c.nama_kategori, 'Tanpa Kategori') as nama_kategori"),
                DB::raw('SUM(k.jumlah) as total')
            )
            ->orderByDesc('total')
            ->get();

        $totalPengeluaran = (float) $perKategori->sum('total');

        return [
            'perLayanan' => $perLayanan,
            'perKategori' => $perKategori,
            'totalPendapatan' => $totalPendapatan,
            'totalPengeluaran' => $totalPengeluaran,
            'labaRugi' => $totalPendapatan - $totalPengeluaran,
            'tanpaRincian' => $tanpaRincian,
        ];
    }

    public function index(Request $request)
    {
        $title = 'Laporan';
        list($mulai, $akhir) = $this->rentangTanggal($request);
        $data = $this->dataLaporan($mulai, $akhir);

        return view('laporan.index', array_merge($data, compact('title', 'mulai', 'akhir')));
    }

    public function export(Request $request)
    {
        list($mulai, $akhir) = $this->rentangTanggal($request);
        $data = $this->dataLaporan($mulai, $akhir);

        $fileName = 'laporan-laviora-' . $mulai . '-sd-' . $akhir . '.csv';

        $headers = [
            'Content-type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=$fileName",
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0',
        ];

        $callback = function () use ($data, $mulai, $akhir) {
            $file = fopen('php://output', 'w');
            fwrite($file, "\xEF\xBB\xBF"); // BOM supaya Excel membaca UTF-8 dengan benar

            fputcsv($file, ['LAPORAN LAVIORA PICTURE']);
            fputcsv($file, ['Periode', $mulai . ' s/d ' . $akhir]);
            fputcsv($file, []);

            fputcsv($file, ['PENDAPATAN PER JENIS LAYANAN']);
            fputcsv($file, ['Jenis Layanan', 'Jumlah Rekap', 'Total Pendapatan']);
            foreach ($data['perLayanan'] as $row) {
                fputcsv($file, [$row->nama_layanan, $row->jumlah_rekap, $row->total]);
            }
            if ($data['tanpaRincian'] > 0) {
                fputcsv($file, ['Tanpa rincian layanan', '', $data['tanpaRincian']]);
            }
            fputcsv($file, ['TOTAL PENDAPATAN', '', $data['totalPendapatan']]);
            fputcsv($file, []);

            fputcsv($file, ['PENGELUARAN PER KATEGORI']);
            fputcsv($file, ['Kategori', '', 'Total Pengeluaran']);
            foreach ($data['perKategori'] as $row) {
                fputcsv($file, [$row->nama_kategori, '', $row->total]);
            }
            fputcsv($file, ['TOTAL PENGELUARAN', '', $data['totalPengeluaran']]);
            fputcsv($file, []);

            fputcsv($file, ['LABA / (RUGI)', '', $data['labaRugi']]);

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
