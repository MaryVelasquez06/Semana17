<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run()
    {
        $items = [
            ['name'=>'Ficción','description'=>'Novelas y relatos de ficción.'],
            ['name'=>'No Ficción','description'=>'Ensayos, biografías y textos informativos.'],
            ['name'=>'Ciencia','description'=>'Libros de ciencias y divulgación científica.'],
            ['name'=>'Tecnología','description'=>'Programación, sistemas y tecnología.'],
        ];

        foreach ($items as $i) {
            Category::firstOrCreate(['name'=>$i['name']], $i);
        }
    }
}
