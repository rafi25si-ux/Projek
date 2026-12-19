<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ReservasiLayanan extends Model
{
    use HasFactory;

    protected $table = 'reservasi_layanan';

    protected $guarded = ['id'];

    public function reservasi()
    {
        return $this->belongsTo(Reservasi::class);
    }

    public function layananTambahan()
    {
        return $this->belongsTo(LayananTambahan::class);
    }
}
