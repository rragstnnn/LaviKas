<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddKategoriPengeluaranIdToKasKeluarsTable extends Migration
{
    public function up()
    {
        Schema::table('kas_keluars', function (Blueprint $table) {
            // nullable supaya data kas keluar lama (sebelum ada kategori) tetap aman
            $table->foreignId('kategori_pengeluaran_id')
                ->nullable()
                ->after('user_id')
                ->constrained('kategori_pengeluarans');
        });
    }

    public function down()
    {
        Schema::table('kas_keluars', function (Blueprint $table) {
            $table->dropForeign(['kategori_pengeluaran_id']);
            $table->dropColumn('kategori_pengeluaran_id');
        });
    }
}
