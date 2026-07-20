<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\Testimonial;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ==============================
        // PRODUCTS (merged clean set)
        // ==============================
        $products = [
            [
                'name' => 'Pro Match A1',
                'slug' => 'match-01',
                'category' => 'match',
                'series' => 'Pro Match',
                'badge' => 'NEW',
                'badge_color' => 'new',
                'price' => 69,
                'original_price' => null,
                'image' => null,
                'image_url' => 'https://images.unsplash.com/photo-1614632537197-38a17061c2bd?w=400&h=400&fit=crop&q=80',
                'size' => '5',
                'material' => 'Premium PU',
                'description' => 'Professional match ball with FIFA Quality Pro certification.',
                'rating' => 4.2,
                'review_count' => 80,
                'is_featured' => true,
                'is_customizable' => true,
                'in_stock' => true,
                'stock_count' => 25,
                'sort_order' => 1,
            ],
            [
                'name' => 'Stadium Prosphere B2',
                'slug' => 'match-02',
                'category' => 'match',
                'series' => 'Stadium Elite',
                'badge' => 'HOT',
                'badge_color' => 'hot',
                'price' => 73,
                'original_price' => null,
                'image_url' => 'https://images.unsplash.com/photo-1575361204480-aadea25e6e68?w=400&h=400&fit=crop&q=80',
                'size' => '5',
                'material' => 'Premium PU',
                'description' => 'Stadium-grade match ball used in international competitions.',
                'rating' => 4.3,
                'review_count' => 95,
                'is_featured' => true,
                'is_customizable' => true,
                'in_stock' => true,
                'stock_count' => 30,
                'sort_order' => 2,
            ],
            [
                'name' => 'Tournament Pro C3',
                'slug' => 'match-03',
                'category' => 'tournament',
                'series' => 'Tournament Pro',
                'badge' => 'LIMITED',
                'badge_color' => 'sale',
                'price' => 77,
                'original_price' => 89,
                'image_url' => 'https://images.unsplash.com/photo-1553778263-73a83bab9b0c?w=400&h=400&fit=crop&q=80',
                'size' => '5',
                'material' => 'PU Hybrid',
                'description' => 'High-performance tournament ball with superior water resistance.',
                'rating' => 4.4,
                'review_count' => 120,
                'is_featured' => true,
                'is_customizable' => true,
                'in_stock' => true,
                'stock_count' => 20,
                'sort_order' => 3,
            ],
            [
                'name' => 'Velocity X Training',
                'slug' => 'train-01',
                'category' => 'training',
                'series' => 'Velocity X',
                'badge' => 'NEW',
                'badge_color' => 'new',
                'price' => 45,
                'original_price' => null,
                'image_url' => 'https://images.unsplash.com/photo-1543326727-cf6c39e8f84c?w=400&h=400&fit=crop&q=80',
                'size' => '4',
                'material' => 'TPU Synthetic',
                'description' => 'Built for high-intensity training sessions.',
                'rating' => 4.0,
                'review_count' => 60,
                'is_featured' => false,
                'is_customizable' => true,
                'in_stock' => true,
                'stock_count' => 50,
                'sort_order' => 4,
            ],
        ];
            // ==============================
// AUTO 100 PRODUCTS (ball1–ball16 repeat)
// ==============================

for ($i = 1; $i <= 100; $i++) {

    $imgNumber = (($i - 1) % 16) + 1;

    $products[] = [
        'name' => 'Ball Product ' . $i,
        'slug' => 'ball-product-' . $i,
        'category' => 'training',
        'series' => 'Auto Series',
        'badge' => null,
        'badge_color' => null,
        'price' => rand(20, 80),
        'original_price' => null,
        'image' => null,
        'image_url' => 'images/balls/ball' . $imgNumber . '.jpg',
        'size' => '5',
        'material' => 'Synthetic',
        'description' => 'Auto generated product ' . $i,
        'rating' => rand(35, 50) / 10,
        'review_count' => rand(10, 200),
        'is_featured' => false,
        'is_customizable' => true,
        'in_stock' => true,
        'stock_count' => rand(5, 50),
        'sort_order' => $i,
    ];
    
}
        

        foreach ($products as $p) {
            Product::updateOrCreate(['slug' => $p['slug']], $p);
        }

        // ==============================
        // TESTIMONIALS
        // ==============================
        $testimonials = [
            [
                'author_name' => 'Marcus Brent',
                'author_role' => 'Director',
                'author_company' => 'Atlas United (Germany)',
                'rating' => 4,
                'content' => 'Prosphere replaced our supplier with premium quality at lower cost.',
                'sort_order' => 1,
            ],
            [
                'author_name' => 'Aisha Khan',
                'author_role' => 'Head Coach',
                'author_company' => 'Blue Rock Academy (UAE)',
                'rating' => 5,
                'content' => 'Fast delivery and excellent quality balls.',
                'sort_order' => 2,
            ],
        ];

        foreach ($testimonials as $t) {
            Testimonial::updateOrCreate(
                [
                    'author_name' => $t['author_name'],
                    'author_company' => $t['author_company'],
                ],
                $t
            );
        }

        $this->command->info('✅ Clean merged seeder executed successfully');
    }
    
}