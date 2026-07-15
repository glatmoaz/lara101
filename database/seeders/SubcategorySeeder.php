<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class SubcategorySeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            'Electronics' => [
                'Smartphones',
                'Laptops',
                'Accessories',
            ],

            'Clothing' => [
                "Men's Clothing",
                "Women's Clothing",
                "Children's Clothing",
            ],

            'Books' => [
                'Fiction',
                'Non-Fiction',
                'Education',
            ],

            'Home and Kitchen' => [
                'Furniture',
                'Kitchen Appliances',
                'Home Decoration',
            ],
        ];

        foreach ($data as $categoryName => $subcategoryNames) {
            $category = Category::where(
                'name',
                $categoryName
            )->first();

            if (!$category) {
                continue;
            }

            foreach ($subcategoryNames as $subcategoryName) {
                $category->subcategories()->firstOrCreate([
                    'name' => $subcategoryName,
                ]);
            }
        }
    }
}
