<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BukuBesar extends Model
{
    use HasFactory;
    protected $guarded = ['id'];
    protected $table = 'buku_besars';

    /**
     * Hitung ulang saldo berjalan seluruh buku besar secara kronologis
     * (tanggal, lalu id). Dipanggil setelah tambah, ubah, atau hapus transaksi
     * supaya saldo tetap benar walaupun transaksi diinput mundur tanggal.
     */
    public static function hitungUlangSaldo()
    {
        $saldo = 0;

        $semua = self::orderBy('tanggal', 'asc')->orderBy('id', 'asc')->get();

        foreach ($semua as $baris) {
            $saldo = $saldo + $baris->debit - $baris->kredit;

            if (abs($baris->saldo - $saldo) > 0.001) {
                $baris->update(['saldo' => $saldo]);
            }
        }
    }
}
