<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JenisLayanan extends Model
{
    use HasFactory;
    protected $guarded = ['id'];
    protected $table = 'jenis_layanans';

    public function details()
    {
        return $this->hasMany(DetailKasMasuk::class, 'jenis_layanan_id');
    }
}
