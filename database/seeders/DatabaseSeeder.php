<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $categories = ['Roti', 'Pastry', 'Cake', 'Donat', 'Paket Hampers'];
        foreach ($categories as $cat) {
            Category::firstOrCreate(
                ['slug' => Str::slug($cat)],
                ['name' => $cat]
            );
        }

        $roti = Category::where('slug', 'roti')->first();
        $pastry = Category::where('slug', 'pastry')->first();

        $menus = [
            ['category_id' => $roti->id, 'name' => 'Roti Tawar Gandum', 'price' => 15000, 'stock' => 100, 'status' => 'Aktif', 'description' => 'Roti tawar gandum sehat dan lembut untuk sarapan harian.'],
            ['category_id' => $roti->id, 'name' => 'Croissant Butter', 'price' => 22000, 'stock' => 35, 'status' => 'Aktif', 'description' => 'Croissant renyah berlapis mentega Prancis premium.'],
            ['category_id' => $pastry->id, 'name' => 'Cromboloni Pistachio', 'price' => 30000, 'stock' => 25, 'status' => 'Aktif', 'description' => 'Pastry renyah dengan isian krim pistachio lumer.'],
            ['category_id' => $roti->id, 'name' => 'Donat Coklat Klasik', 'price' => 12000, 'stock' => 150, 'status' => 'Aktif', 'description' => 'Donat empuk dengan balutan cokelat klasik manis.'],
        ];

        foreach ($menus as $menu) {
            Product::firstOrCreate(
                ['slug' => Str::slug($menu['name'])],
                array_merge($menu, ['slug' => Str::slug($menu['name'])])
            );
        }
    }
}
