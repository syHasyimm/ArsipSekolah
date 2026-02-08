<?php

namespace Database\Seeders;

use App\Models\CategoryPost;
use Illuminate\Database\Seeder;

class CategoryPostSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            ['name' => 'Berita Umum', 'slug' => 'berita-umum'],
            ['name' => 'Pengumuman', 'slug' => 'pengumuman'],
            ['name' => 'Prestasi', 'slug' => 'prestasi'],
            ['name' => 'Kegiatan', 'slug' => 'kegiatan'],
            ['name' => 'Akademik', 'slug' => 'akademik'],
        ];

        foreach ($categories as $category) {
            CategoryPost::create($category);
        }
    }
}
