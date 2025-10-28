<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Artikel;
use App\Models\Penulis;
use App\Models\Kategori;
use Illuminate\Support\Str;
use Carbon\Carbon;

class ArtikelSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $penulisIds = Penulis::pluck('id')->toArray();
        $kategoriIds = Kategori::pluck('id')->toArray();

        for ($i = 1; $i <= 10; $i++) {
            Artikel::create([
                'judul' => 'Judul Artikel ' . $i,
                'slug' => Str::slug('Judul Artikel ' . $i),
                'ringkasan' => 'Ringkasan artikel ke-' . $i,
                'content' => 'Isi artikel ke-' . $i,
                'sampul' => 'default.jpg',
                'penulis_id' => $penulisIds[array_rand($penulisIds)],
                'kategori_id' => $kategoriIds[array_rand($kategoriIds)],
                'status' => 'published',
                'tags' => 'tag1,tag2',
                'tanggal_diposting' => Carbon::now()->subDays(11 - $i),
            ]);
        }
    }
}
