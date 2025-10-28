<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Kategori;

class KategoriSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = [
            ['nama_kategori' => 'Laravel'],
            ['nama_kategori' => 'PHP'],
            ['nama_kategori' => 'JavaScript'],
            ['nama_kategori' => 'React'],
            ['nama_kategori' => 'Vue'],
            ['nama_kategori' => 'Python'],
            ['nama_kategori' => 'Web Development'],
            ['nama_kategori' => 'Database'],
            ['nama_kategori' => 'DevOps'],
            ['nama_kategori' => 'Tips & Trick'],
        ];

        foreach ($data as $item) {
            Kategori::create($item);
        }
    }
}