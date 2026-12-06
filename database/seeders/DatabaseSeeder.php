<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Seed Users
        User::create([
            'name' => 'Nora Admin',
            'email' => 'admin@norahijab.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        User::create([
            'name' => 'Sarah Customer',
            'email' => 'customer@gmail.com',
            'password' => Hash::make('password'),
            'role' => 'customer',
        ]);

        // 2. Seed Categories
        $silk = Category::create([
            'name' => 'Silk Hijab',
            'slug' => 'silk-hijab',
        ]);

        $pashmina = Category::create([
            'name' => 'Pashmina',
            'slug' => 'pashmina',
        ]);

        $voal = Category::create([
            'name' => 'Voal Premium',
            'slug' => 'voal-premium',
        ]);

        $cotton = Category::create([
            'name' => 'Cotton Premium',
            'slug' => 'cotton-premium',
        ]);

        // 3. Seed Products (Featured ones match the mockup's "New Arrivals")
        Product::create([
            'category_id' => $silk->id,
            'name' => 'NORA Silk Hijab - Terracotta',
            'slug' => 'nora-silk-hijab-terracotta',
            'description' => 'Experience the supreme softness and elegant drape of our premium Silk Hijab in warm Terracotta. Designed to complement natural skin tones with a subtle premium sheen.',
            'price' => 850000.00,
            'stock' => 15,
            'image' => 'images/product_terracotta.png',
            'is_featured' => true,
        ]);

        Product::create([
            'category_id' => $silk->id,
            'name' => 'NORA Silk Hijab - Soft Beige',
            'slug' => 'nora-silk-hijab-soft-beige',
            'description' => 'Our signature Silk Hijab in a subtle, versatile Soft Beige. Offers an ultra-luxurious feel with a fluid drape, perfect for both everyday luxury and formal events.',
            'price' => 850000.00,
            'stock' => 10,
            'image' => 'images/product_beige.png',
            'is_featured' => true,
        ]);

        Product::create([
            'category_id' => $silk->id,
            'name' => 'NORA Silk Hijab - Rose Dust',
            'slug' => 'nora-silk-hijab-rose-dust',
            'description' => 'Drape yourself in the gentle romance of our Rose Dust Silk Hijab. Crafted from high-grade silk that breaths comfortably and catches the light beautifully.',
            'price' => 850000.00,
            'stock' => 20,
            'image' => 'images/product_rose.png',
            'is_featured' => true,
        ]);

        // Non-featured products for other categories
        Product::create([
            'category_id' => $pashmina->id,
            'name' => 'NORA Pashmina - Earth Brown',
            'slug' => 'nora-pashmina-earth-brown',
            'description' => 'A timeless Pashmina wrap in Earth Brown. Warm, soft, and textured, providing excellent coverage and effortless styling.',
            'price' => 650000.00,
            'stock' => 25,
            'image' => 'images/product_terracotta.png',
            'is_featured' => false,
        ]);

        Product::create([
            'category_id' => $voal->id,
            'name' => 'NORA Voal - Cream Latte',
            'slug' => 'nora-voal-cream-latte',
            'description' => 'Premium Voal fabric that is lightweight, upright on the forehead, and highly breathable. A daily essential for modern women.',
            'price' => 550000.00,
            'stock' => 30,
            'image' => 'images/product_beige.png',
            'is_featured' => false,
        ]);

        Product::create([
            'category_id' => $cotton->id,
            'name' => 'NORA Cotton - Rose Petal',
            'slug' => 'nora-cotton-rose-petal',
            'description' => 'Soft, premium Egyptian cotton weave designed for active days. Stays secure without pins and absorbs moisture beautifully.',
            'price' => 450000.00,
            'stock' => 35,
            'image' => 'images/product_rose.png',
            'is_featured' => false,
        ]);
    }
}
