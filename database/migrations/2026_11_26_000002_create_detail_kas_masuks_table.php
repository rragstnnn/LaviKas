<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDetailKasMasuksTable extends Migration
{
    public function up()
    {
        Schema::create('detail_kas_masuks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kas_masuk_id')->constrained('kas_masuks')->onDelete('cascade');
            $table->foreignId('jenis_layanan_id')->constrained('jenis_layanans');
            $table->decimal('nominal', 15, 2);
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('detail_kas_masuks');
    }
}
