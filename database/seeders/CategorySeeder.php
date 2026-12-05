<?php
namespace Database\Seeders;
use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    // 6 kategori karya + kategori tugas DKV tambahan. Aman dijalankan ulang (firstOrCreate).
    public function run(): void
    {
        foreach (['Ilustrasi', 'Desain Grafis', 'Motion Graphic', 'Fotografi', 'UI/UX', 'Branding',
                  'Desain 3D', 'Tipografi', 'Desain Kemasan', 'Editing Video dan Motion Graphic'] as $c) {
            Category::firstOrCreate(['slug' => Str::slug($c)], ['name' => $c]);
        }
    }
}
