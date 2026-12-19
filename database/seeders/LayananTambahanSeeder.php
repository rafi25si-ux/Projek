<?php

namespace Database\Seeders;

use App\Models\LayananTambahan;
use Illuminate\Database\Seeder;

class LayananTambahanSeeder extends Seeder
{
    public function run(): void
    {
        $addons = [
            [
                'nama' => 'Sewa Efek Gitar Multi-FX',
                'deskripsi' => 'Pedalboard multi-efek digital lengkap dengan patch rock, pop, & metal.',
                'harga' => 25000,
                'satuan' => 'Per Sesi',
                'status' => 'aktif',
            ],
            [
                'nama' => 'Tambahan Mic Condenser + Stand',
                'deskripsi' => 'Mic vokal/akustik tambahan beserta pop filter dan stand boom.',
                'harga' => 20000,
                'satuan' => 'Per Sesi',
                'status' => 'aktif',
            ],
            [
                'nama' => 'Sewa Keyboard Stage Tambahan',
                'deskripsi' => 'Keyboard workstation 88-keys lengkap dengan sustain pedal dan stand.',
                'harga' => 35000,
                'satuan' => 'Per Jam',
                'status' => 'aktif',
            ],
            [
                'nama' => 'Rekam Live Demo Audio (Mixdown)',
                'deskripsi' => 'Perekaman audio latihan 1 sesi format WAV/MP3 siap dengarkan.',
                'harga' => 75000,
                'satuan' => 'Per Sesi',
                'status' => 'aktif',
            ],
        ];

        foreach ($addons as $addon) {
            LayananTambahan::firstOrCreate(['nama' => $addon['nama']], $addon);
        }
    }
}
