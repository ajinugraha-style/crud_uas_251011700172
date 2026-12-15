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
                'id_perabot' => 'PRB-001',
                'gambar' => 'https://images.unsplash.com/photo-1530018607912-eff2df162f11?w=600',
                'nama_perabot' => 'Meja Makan Minimalis 4 Kursi',
                'bahan' => 'Kayu Jati',
                'ukuran' => '120 x 80 x 75 cm',
                'harga' => 2450000,
            ],
            [
                'id_perabot' => 'PRB-002',
                'gambar' => 'https://images.unsplash.com/photo-1555041469-a586c61ea9bc?w=600',
                'nama_perabot' => 'Sofa Ruang Tamu 3 Dudukan',
                'bahan' => 'Kain Fabric & Kayu',
                'ukuran' => '210 x 85 x 80 cm',
                'harga' => 3800000,
            ],
            [
                'id_perabot' => 'PRB-003',
                'gambar' => 'https://images.unsplash.com/photo-1595428774223-ef52624120d2?w=600',
                'nama_perabot' => 'Lemari Pakaian 2 Pintu Sliding',
                'bahan' => 'Kayu Olahan / MDF',
                'ukuran' => '120 x 55 x 200 cm',
                'harga' => 1950000,
            ],
            [
                'id_perabot' => 'PRB-004',
                'gambar' => 'https://images.unsplash.com/photo-1586023492125-27b2c045efd7?w=600',
                'nama_perabot' => 'Rak Dapur Serbaguna 4 Susun',
                'bahan' => 'Besi & Kayu',
                'ukuran' => '80 x 40 x 140 cm',
                'harga' => 650000,
            ],
            [
                'id_perabot' => 'PRB-005',
                'gambar' => 'https://images.unsplash.com/photo-1503602642458-232111445657?w=600',
                'nama_perabot' => 'Kursi Santai Teras',
                'bahan' => 'Rotan Sintetis',
                'ukuran' => '65 x 60 x 78 cm',
                'harga' => 520000,
            ],
        ];

        foreach ($items as $item) {
            Perabot::updateOrCreate(
                ['id_perabot' => $item['id_perabot']],
                $item
            );
        }
    }
}