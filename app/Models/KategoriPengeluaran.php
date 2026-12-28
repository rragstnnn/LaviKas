<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KategoriPengeluaran extends Model
{
    use HasFactory;
    protected $guarded = ['id'];
    protected $table = 'kategori_pengeluarans';

    public function kasKeluars()
    {
        return $this->hasMany(KasKeluar::class, 'kategori_pengeluaran_id');
    }
}
