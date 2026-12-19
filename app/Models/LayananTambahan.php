<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LayananTambahan extends Model
{
    use HasFactory;

    protected $table = 'layanan_tambahans';

    protected $guarded = ['id'];

    public function reservasiLayanans()
    {
        return $this->hasMany(ReservasiLayanan::class);
    }
}
