<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            'Surat Masuk',
            'Surat Keluar',
            'SK Pembagian Tugas',
            'SPT',
            'SK',
            'SPPD',
            'Raport',
            'Absen',
            'SPJ',
        ];

        foreach ($categories as $category) {
            Category::firstOrCreate(['name' => $category]);
        }
    }
}
