<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $fragrance = Category::create(['name' => 'Fragrance', 'slug' => 'fragrance']);
        $objects = Category::create(['name' => 'Art Objects', 'slug' => 'art-objects']);
        $jewelry = Category::create(['name' => 'Jewelry', 'slug' => 'jewelry']);

        Product::create([
            'category_id' => $fragrance->id,
            'name' => 'Aura Essence No.1',
            'slug' => 'aura-essence-1',
            'description' => 'A sophisticated blend of rare oud and velvet rose.',
            'price' => 250.00,
            'image' => 'https://images.unsplash.com/photo-1544467383-a44ea982298b?q=80&w=1000&auto=format&fit=crop',
            'is_featured' => true
        ]);

        Product::create([
            'category_id' => $objects->id,
            'name' => 'Minimalist Ceramic Vase',
            'slug' => 'minimalist-vase',
            'description' => 'Handcrafted matte black ceramic with a cinematic silhouette.',
            'price' => 180.00,
            'image' => 'https://images.unsplash.com/photo-1581783898377-1c85bf937427?q=80&w=1000&auto=format&fit=crop',
            'is_featured' => true
        ]);

        Product::create([
            'category_id' => $jewelry->id,
            'name' => 'Void Signature Ring',
            'slug' => 'void-ring',
            'description' => 'Architectural sterling silver ring with a polished finish.',
            'price' => 420.00,
            'image' => 'https://images.unsplash.com/photo-1605100804763-247f67b3557e?q=80&w=1000&auto=format&fit=crop',
            'is_featured' => false
        ]);
    }
}