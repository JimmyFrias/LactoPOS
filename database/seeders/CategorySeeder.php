<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run()
    {
        $categories = [
            ['name' => 'Leche', 'description' => 'Leche y productos lacteos liquidos'],
            ['name' => 'Yogurt', 'description' => 'Yogurt natural y de sabores'],
            ['name' => 'Queso', 'description' => 'Quesos frescos y maduros'],
            ['name' => 'Crema', 'description' => 'Cremas y productos derivados'],
            ['name' => 'Mantequilla', 'description' => 'Mantequilla y margarina'],
            ['name' => 'Dulces', 'description' => 'Dulces lacteos y cajeta'],
        ];
        foreach ($categories as $cat) {
            Category::create($cat);
        }
    }
}
