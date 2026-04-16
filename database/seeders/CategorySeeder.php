<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Informatique', 'description' => 'Matériel informatique et accessoires'],
            ['name' => 'Téléphonie', 'description' => 'Téléphones et accessoires'],
            ['name' => 'Électroménager', 'description' => 'Appareils électroménagers'],
            ['name' => 'Fournitures de bureau', 'description' => 'Papeterie et fournitures'],
            ['name' => 'Quincaillerie', 'description' => 'Outillage et quincaillerie'],
            ['name' => 'Électronique', 'description' => 'Composants et appareils électroniques'],
            ['name' => 'Mobilier', 'description' => 'Meubles de bureau et maison'],
            ['name' => 'Textile', 'description' => 'Vêtements et tissus'],
            ['name' => 'Alimentaire', 'description' => 'Produits alimentaires'],
            ['name' => 'Cosmétique', 'description' => 'Produits de beauté et soins'],
        ];

        foreach ($categories as $cat) {
            Category::create([
                'name' => $cat['name'],
                'slug' => Str::slug($cat['name']),
                'description' => $cat['description'],
                'is_active' => true
            ]);
        }
    }
}
