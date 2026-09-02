<?php

namespace Database\Seeders;

use App\Models\Legacy;
use Illuminate\Database\Seeder;

class LegacySeeder extends Seeder
{
    public function run(): void
    {
        $jackets = [
            [
                'name'               => 'Aurum Leather Biker',
                'category'           => 'BIKER',
                'image_path'         => 'images/jacket1.jpg',
                'material'           => 'Premium Genuine Leather',
                'weight_range'       => '1.2–1.5kg',
                'panel_count'        => 'Premium panel construction',
                'stitching'          => 'Reinforced stitching',
                'surface'            => 'Smooth leather finish',
                'bladder'            => 'Premium leather structure',
                'durability_rating'  => 5,
                'premium_quality'    => true,
                'is_default_compare' => true,
                'sort_order'         => 1,
            ],

            [
                'name'               => 'Legacy Classic Jacket',
                'category'           => 'CLASSIC',
                'image_path'         => 'images/jacket7.jpg',
                'material'           => 'Premium Leather',
                'weight_range'       => '1.1–1.4kg',
                'panel_count'        => 'Classic panel construction',
                'stitching'          => 'Hand-finished stitching',
                'surface'            => 'Natural leather grain',
                'bladder'            => 'Premium leather structure',
                'durability_rating'  => 4,
                'premium_quality'    => false,
                'is_default_compare' => true,
                'sort_order'         => 2,
            ],

            [
                'name'               => 'Signature Leather Jacket',
                'category'           => 'SIGNATURE',
                'image_path'         => 'images/jacket15.jpg',
                'material'           => 'Luxury Genuine Leather',
                'weight_range'       => '1.2–1.6kg',
                'panel_count'        => 'Signature panel construction',
                'stitching'          => 'Precision machine stitching',
                'surface'            => 'Embossed leather finish',
                'bladder'            => 'Premium leather structure',
                'durability_rating'  => 4,
                'premium_quality'    => false,
                'is_default_compare' => true,
                'sort_order'         => 3,
            ],

            [
                'name'               => 'Heritage Junior Jacket',
                'category'           => 'JUNIOR',
                'image_path'         => 'images/jacket24.jpg',
                'material'           => 'Soft Premium Leather',
                'weight_range'       => '0.8–1.1kg',
                'panel_count'        => 'Lightweight panel construction',
                'stitching'          => 'Reinforced machine stitching',
                'surface'             => 'Soft-touch leather',
                'bladder'             => 'Premium leather structure',
                'durability_rating'  => 3,
                'premium_quality'    => false,
                'is_default_compare' => true,
                'sort_order'         => 4,
            ],
        ];

        foreach ($jackets as $jacket) {
            Legacy::updateOrCreate(
                ['sort_order' => $jacket['sort_order']],
                $jacket
            );
        }

        $this->command->info(
            '✅ Legacy Leather comparison products seeded successfully.'
        );
    }
}