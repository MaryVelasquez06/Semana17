<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run()
    {
        $items = [
            ['name' => 'Ficción', 'description' => 'Novelas y relatos de ficción.'],
            ['name' => 'No Ficción', 'description' => 'Ensayos y biografías.'],
            ['name' => 'Ciencia', 'description' => 'Libros de ciencia y divulgación.'],
            ['name' => 'Tecnología', 'description' => 'Programación y sistemas.'],
        ];

        foreach ($items as $item) {
            Category::firstOrCreate(['name' => $item['name']], $item);
        }
    }
}
