<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\IndustrySolution;

class IndustrySeeder extends Seeder
{
    public function run(): void
    {
        $solutions = [
            [
                'solution_number' => '01',
                'title'           => 'Fashion Brands',
                'description'     => 'Premium private-label leather jackets crafted to match your brand identity with custom designs, labels, and luxury finishes.',
                'image'           => 'jacket4.jpg',
                'features'        => json_encode([
                    'Private Label Production',
                    'Custom Logo & Labels',
                    'Luxury Finishing',
                    'Premium Packaging',
                ]),
                'image_right' => false,
                'sort_order'  => 1,
            ],
            [
                'solution_number' => '02',
                'title'           => 'Retail Stores',
                'description'     => 'High-quality leather jacket collections for retail chains, boutiques, and fashion outlets with flexible wholesale pricing.',
                'image'           => 'jacket12.jpg',
                'features'        => json_encode([
                    'Wholesale Pricing',
                    'Seasonal Collections',
                    'Flexible MOQ',
                    'Fast Worldwide Delivery',
                ]),
                'image_right' => true,
                'sort_order'  => 2,
            ],
            [
                'solution_number' => '03',
                'title'           => 'Corporate & Uniforms',
                'description'     => 'Custom leather jackets for corporate teams, luxury uniforms, staff apparel, and promotional campaigns.',
                'image'           => 'jacket14.jpg',
                'features'        => json_encode([
                    'Corporate Branding',
                    'Embroidery & Printing',
                    'Custom Sizes',
                    'Bulk Manufacturing',
                ]),
                'image_right' => false,
                'sort_order'  => 3,
            ],
            [
                'solution_number' => '04',
                'title'           => 'Distributors',
                'description'     => 'Reliable OEM manufacturing for distributors seeking premium leather jackets with consistent quality and global export support.',
                'image'           => 'jacket25.jpg',
                'features'        => json_encode([
                    'OEM Manufacturing',
                    'Global Export',
                    'Quality Assurance',
                    'Long-Term Partnership',
                ]),
                'image_right' => true,
                'sort_order'  => 4,
            ],
            [
                'solution_number' => '05',
                'title'           => 'Luxury Collections',
                'description'     => 'Exclusive handcrafted leather jackets for luxury fashion houses, limited editions, and designer collections.',
                'image'           => 'jacket28.jpg',
                'features'        => json_encode([
                    'Premium Italian Leather',
                    'Handcrafted Excellence',
                    'Limited Edition',
                    'Luxury Custom Packaging',
                ]),
                'image_right' => false,
                'sort_order'  => 5,
            ],
        ];

        foreach ($solutions as $s) {
            IndustrySolution::updateOrCreate(
                ['solution_number' => $s['solution_number']],
                $s
            );
        }

        $this->command->info('✅ Seeded 5 Leather Jacket Industry Solutions.');
    }
}