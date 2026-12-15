<?php

namespace Database\Seeders;

use App\Models\Perabot;
use Illuminate\Database\Seeder;

class PerabotSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            [
                'nama_perabot' => 'Meja Makan Minimalis 4 Kursi',
                'bahan' => 'Kayu Jati',
                'ukuran' => '120 x 80 x 75 cm',
                'harga' => 2450000,
            ],
            [
                'nama_perabot' => 'Sofa Ruang Tamu 3 Dudukan',
                'bahan' => 'Kain Fabric & Kayu',
                'ukuran' => '210 x 85 x 80 cm',
                'harga' => 3800000,
            ],
            [
                'nama_perabot' => 'Lemari Pakaian 2 Pintu Sliding',
                'bahan' => 'Kayu Olahan / MDF',
                'ukuran' => '120 x 55 x 200 cm',
                'harga' => 1950000,
            ],
            [
                'nama_perabot' => 'Rak Dapur Serbaguna 4 Susun',
                'bahan' => 'Besi & Kayu',
                'ukuran' => '80 x 40 x 140 cm',
                'harga' => 650000,
            ],
            [
                'nama_perabot' => 'Kursi Santai Teras',
                'bahan' => 'Rotan Sintetis',
                'ukuran' => '65 x 60 x 78 cm',
                'harga' => 520000,
            ],
        ];

        foreach ($items as $item) {
            Perabot::firstOrCreate(
                ['nama_perabot' => $item['nama_perabot']],
                $item
            );
        }
    }
}