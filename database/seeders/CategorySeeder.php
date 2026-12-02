<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Akuntansi & Keuangan',     'description' => 'Buku tentang akuntansi, keuangan, dan perpajakan'],
            ['name' => 'Manajemen & Bisnis',        'description' => 'Buku tentang manajemen, strategi bisnis, dan kewirausahaan'],
            ['name' => 'Teknologi Informasi',       'description' => 'Buku tentang pemrograman, jaringan, dan sistem informasi'],
            ['name' => 'Pariwisata & Hospitality',  'description' => 'Buku tentang pariwisata, perhotelan, dan budaya'],
            ['name' => 'Sains & Biologi',           'description' => 'Buku tentang ilmu sains, biologi, dan lingkungan'],
            ['name' => 'Ekonomi',                   'description' => 'Buku tentang ekonomi mikro dan makro'],
            ['name' => 'Hukum & Regulasi',          'description' => 'Buku tentang hukum bisnis dan perundang-undangan'],
            ['name' => 'Umum',                      'description' => 'Buku referensi umum'],
        ];

        foreach ($categories as $category) {
            Category::firstOrCreate(['name' => $category['name']], $category);
        }
    }
}
