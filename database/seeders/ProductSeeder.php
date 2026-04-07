<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $categories = collect(['Classic', 'Premium', 'Filled', 'Seasonal'])->mapWithKeys(
            fn ($name) => [$name => Category::firstOrCreate(['name' => $name])]
        );

        Product::query()->delete();

        $products = [
            ['Classic Glazed', 'Soft donut with sweet glaze.', 25.00, 'Classic', true],
            ['Chocolate Sprinkles', 'Chocolate-coated donut with fun sprinkles.', 30.00, 'Premium', true],
            ['Strawberry Filled', 'Filled with sweet strawberry jam.', 35.00, 'Filled', false],
            ['Matcha Ring', 'Matcha glaze with a smooth earthy flavor.', 40.00, 'Premium', false],
            ['Vanilla Cream', 'Light donut with rich vanilla cream filling.', 32.00, 'Filled', false],
            ['Caramel Glaze', 'Golden caramel glaze on a fluffy donut.', 33.00, 'Premium', false],
            ['Blueberry Donut', 'Blueberry-inspired donut for fruity cravings.', 34.00, 'Seasonal', false],
            ['Cookies & Cream', 'Crushed cookie topping with cream drizzle.', 38.00, 'Premium', true],
            ['Sugar Donut', 'Classic sugar-coated donut.', 20.00, 'Classic', false],
            ['Chocolate Filled', 'Donut filled with smooth chocolate cream.', 35.00, 'Filled', false],
            ['Ube Donut', 'Filipino ube-flavored donut.', 40.00, 'Seasonal', true],
            ['Mango Cream', 'Fresh mango cream in a soft donut shell.', 36.00, 'Filled', false],
        ];

        foreach ($products as [$name, $description, $price, $category, $featured]) {
            Product::create([
                'name' => $name,
                'description' => $description,
                'price' => $price,
                'image' => null,
                'category_id' => $categories[$category]->id,
                'is_featured' => $featured,
            ]);
        }
    }
}
