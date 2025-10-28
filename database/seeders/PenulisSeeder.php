<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Penulis;

class PenulisSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = [
            [
                'nama_penulis' => 'Andi Pratama',
                'foto_penulis' => 'andi.jpg',
            ],
            [
                'nama_penulis' => 'Budi Santoso',
                'foto_penulis' => 'budi.jpg',
            ],
            [
                'nama_penulis' => 'Citra Lestari',
                'foto_penulis' => 'citra.jpg',
            ],
            [
                'nama_penulis' => 'Dewi Anggraini',
                'foto_penulis' => 'dewi.jpg',
            ],
            [
                'nama_penulis' => 'Eko Saputra',
                'foto_penulis' => 'eko.jpg',
            ],
            [
                'nama_penulis' => 'Fajar Nugroho',
                'foto_penulis' => 'fajar.jpg',
            ],
            [
                'nama_penulis' => 'Gita Permata',
                'foto_penulis' => 'gita.jpg',
            ],
            [
                'nama_penulis' => 'Hendra Wijaya',
                'foto_penulis' => 'hendra.jpg',
            ],
            [
                'nama_penulis' => 'Intan Sari',
                'foto_penulis' => 'intan.jpg',
            ],
            [
                'nama_penulis' => 'Joko Susilo',
                'foto_penulis' => 'joko.jpg',
            ],
        ];

        foreach ($data as $item) {
            Penulis::create($item);
        }
    }
}
