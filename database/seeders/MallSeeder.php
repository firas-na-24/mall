<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Entity;
use App\Models\Item;
use App\Models\Marketing;

class MallSeeder extends Seeder
{
    public function run(): void
    {
        // ======== المتجر الأول ========
        $store1 = Entity::create([
            'entity_type' => 'store',
            'name' => 'Mega Mall',
            'phone' => '123456789',
            'description' => 'Big mall in the city with multiple floors and various shops.',
            'slug' => 'mega-mall',
            'floor_number' => 1,
            'is_active' => true
        ]);

        // أقسام المتجر الأول
        $electronics = Item::create([
            'item_type' => 'category',
            'name' => 'Electronics',
            'slug' => 'electronics',
            'store_id' => $store1->id,
            'description' => 'All kinds of electronic gadgets and devices.'
        ]);

        $fashion = Item::create([
            'item_type' => 'category',
            'name' => 'Fashion',
            'slug' => 'fashion',
            'store_id' => $store1->id,
            'description' => 'Latest trends in clothing, accessories, and fashion.'
        ]);

        // منتجات قسم Electronics
        $iphone = Item::create([
            'item_type' => 'product',
            'name' => 'iPhone 14',
            'parent_id' => $electronics->id,
            'price' => 1200,
            'color' => 'Black',
            'description' => 'Latest Apple iPhone with advanced camera and performance.'
        ]);

        $samsung = Item::create([
            'item_type' => 'product',
            'name' => 'Samsung Galaxy S23',
            'parent_id' => $electronics->id,
            'price' => 1100,
            'color' => 'Silver',
            'description' => 'High-end Samsung smartphone with stunning display.'
        ]);

        // منتجات قسم Fashion
        $jeans = Item::create([
            'item_type' => 'product',
            'name' => 'Blue Jeans',
            'parent_id' => $fashion->id,
            'price' => 50,
            'color' => 'Blue',
            'description' => 'Comfortable and stylish blue jeans.'
        ]);

        $tshirt = Item::create([
            'item_type' => 'product',
            'name' => 'White T-Shirt',
            'parent_id' => $fashion->id,
            'price' => 25,
            'color' => 'White',
            'description' => 'Classic white T-shirt for everyday wear.'
        ]);

        // إعلانات المتجر الأول
        Marketing::create([
            'title' => 'Big Sale iPhone 14',
            'linked_item_id' => $iphone->id,
            'position' => 'homepage-banner',
            'image_url' => 'images/ads/iphone14.jpg',
            'redirect_url' => '/items/' . $iphone->id,
            'is_active' => true,
            'start_date' => now(),
            'end_date' => now()->addDays(10)
        ]);

        Marketing::create([
            'title' => 'Fashion Week Sale',
            'linked_item_id' => $fashion->id,
            'position' => 'sidebar',
            'image_url' => 'images/ads/fashion-week.jpg',
            'redirect_url' => '/items/' . $fashion->id,
            'is_active' => true,
            'start_date' => now(),
            'end_date' => now()->addDays(7)
        ]);

        // ======== المتجر الثاني ========
        $store2 = Entity::create([
            'entity_type' => 'store',
            'name' => 'City Center',
            'phone' => '987654321',
            'description' => 'Popular mall downtown with a variety of restaurants and shops.',
            'slug' => 'city-center',
            'floor_number' => 2,
            'is_active' => true
        ]);

        // أقسام المتجر الثاني
        $food = Item::create([
            'item_type' => 'category',
            'name' => 'Food & Drinks',
            'slug' => 'food-drinks',
            'store_id' => $store2->id,
            'description' => 'Delicious food and beverages for all tastes.'
        ]);

        $books = Item::create([
            'item_type' => 'category',
            'name' => 'Books',
            'slug' => 'books',
            'store_id' => $store2->id,
            'description' => 'A wide collection of books for readers of all ages.'
        ]);

        // منتجات قسم Food & Drinks
        $coffee = Item::create([
            'item_type' => 'product',
            'name' => 'Latte Coffee',
            'parent_id' => $food->id,
            'price' => 5,
            'color' => 'Brown',
            'description' => 'Hot and creamy latte coffee.'
        ]);

        $burger = Item::create([
            'item_type' => 'product',
            'name' => 'Cheese Burger',
            'parent_id' => $food->id,
            'price' => 8,
            'color' => 'Yellow',
            'description' => 'Tasty cheese burger with fresh ingredients.'
        ]);

        // منتجات قسم Books
        $novel = Item::create([
            'item_type' => 'product',
            'name' => 'Novel Book',
            'parent_id' => $books->id,
            'price' => 15,
            'description' => 'Engaging novel for fiction lovers.'
        ]);

        $comic = Item::create([
            'item_type' => 'product',
            'name' => 'Comic Book',
            'parent_id' => $books->id,
            'price' => 10,
            'description' => 'Fun comic book for kids and adults.'
        ]);

        // إعلانات المتجر الثاني
        Marketing::create([
            'title' => 'Coffee Promo',
            'linked_item_id' => $coffee->id,
            'position' => 'homepage-banner',
            'image_url' => 'images/ads/latte-coffee.jpg',
            'redirect_url' => '/items/' . $coffee->id,
            'is_active' => true,
            'start_date' => now(),
            'end_date' => now()->addDays(5)
        ]);

        Marketing::create([
            'title' => 'Books Discount',
            'linked_item_id' => $books->id,
            'position' => 'sidebar',
            'image_url' => 'images/ads/books-discount.jpg',
            'redirect_url' => '/items/' . $books->id,
            'is_active' => true,
            'start_date' => now(),
            'end_date' => now()->addDays(15)
        ]);
    }
}
