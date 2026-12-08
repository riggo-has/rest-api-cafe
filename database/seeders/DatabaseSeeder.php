<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Menu;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $coffee = Category::create([
            'name' => 'Coffee',
            'description' => 'Aneka racikan kopi espresso dan manual brew',
        ]);

        $nonCoffee = Category::create([
            'name' => 'Non-Coffee',
            'description' => 'Minuman teh, cokelat, dan matcha pilihan',
        ]);

        $pastry = Category::create([
            'name' => 'Pastry & Bakery',
            'description' => 'Kudapan pendamping kopi yang dipanggang setiap pagi',
        ]);

        $items = [
            ['category_id' => $coffee->id, 'name' => 'Es Kopi Susu Gula Aren', 'description' => 'Espresso house blend dengan susu segar dan gula aren organik', 'price' => 24000, 'is_available' => true],
            ['category_id' => $coffee->id, 'name' => 'Iced Americano', 'description' => 'Double shot espresso dengan air mineral dingin', 'price' => 20000, 'is_available' => true],
            ['category_id' => $coffee->id, 'name' => 'Cafe Latte', 'description' => 'Espresso dengan steamed milk lembut', 'price' => 26000, 'is_available' => true],
            ['category_id' => $coffee->id, 'name' => 'V60 Arabica Gayo', 'description' => 'Manual brew single origin Aceh Gayo', 'price' => 28000, 'is_available' => true],
            ['category_id' => $nonCoffee->id, 'name' => 'Matcha Latte', 'description' => 'Pure Uji matcha Jepang dengan susu segar', 'price' => 29000, 'is_available' => true],
            ['category_id' => $nonCoffee->id, 'name' => 'Dark Belgian Chocolate', 'description' => 'Cokelat hitam pekat disajikan panas atau dingin', 'price' => 27000, 'is_available' => true],
            ['category_id' => $nonCoffee->id, 'name' => 'Lychee Iced Tea', 'description' => 'Teh hitam seduh dengan buah leci segar', 'price' => 22000, 'is_available' => false],
            ['category_id' => $pastry->id, 'name' => 'Butter Croissant', 'description' => 'Croissant renyah berlapis mentega Prancis', 'price' => 23000, 'is_available' => true],
            ['category_id' => $pastry->id, 'name' => 'Pain au Chocolat', 'description' => 'Pastry renyah dengan isian batang cokelat hitam', 'price' => 25000, 'is_available' => true],
            ['category_id' => $pastry->id, 'name' => 'Cinnamon Roll', 'description' => 'Roti gulung kayu manis dengan cream cheese glaze', 'price' => 26000, 'is_available' => true],
            ['category_id' => $pastry->id, 'name' => 'Almond Croissant', 'description' => 'Croissant dengan krim almon panggang', 'price' => 30000, 'is_available' => true],
        ];

        foreach ($items as $item) {
            Menu::create($item);
        }
    }
}
