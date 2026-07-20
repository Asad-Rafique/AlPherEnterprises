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
                'title'           => 'Football Clubs',
                'description'     => 'Custom match balls with club crests, team colours and sponsor placements — match-quality, hand-finished.',
                'image'           => 'b01.jpg',
                'features'        => json_encode([
                    'Custom crest panels', 'Sponsor printing',
                    'FIFA-grade option',   'Tier pricing',
                ]),
                'image_right' => false,
                'sort_order'  => 1,
            ],
            [
                'solution_number' => '02',
                'title'           => 'Academies',
                'description'     => 'Training packages with size 3/4/5 balls, branded with academy identity for every age group.',
                'image'           => 'b02.jpg',
                'features'        => json_encode([
                    'Size mix packs',    'Academy branding',
                    'Bulk from 500',     'Light youth weight',
                ]),
                'image_right' => true,
                'sort_order'  => 2,
            ],
            [
                'solution_number' => '03',
                'title'           => 'Sports Brands',
                'description'     => 'Private label / OEM production with full brand specifications, packaging design and global shipping.',
                'image'           => 'b03.jpg',
                'features'        => json_encode([
                    'Private label',    'Custom packaging',
                    'NDA on request',   'Global export',
                ]),
                'image_right' => false,
                'sort_order'  => 3,
            ],
            [
                'solution_number' => '04',
                'title'           => 'Retailers & Distributors',
                'description'     => 'Wholesale ranges with multi-tier pricing, mixed SKU convenience and white-label POS support.',
                'image'           => 'b04.jpg',
                'features'        => json_encode([
                    'Wholesale pricing',  'Mixed SKU load',
                    'Fill a catalogue in','Annual contracts',
                ]),
                'image_right' => true,
                'sort_order'  => 4,
            ],
            [
                'solution_number' => '05',
                'title'           => 'Events & Promo',
                'description'     => 'Branded promotional footballs, mini balls and corporate giveaways with fast turnaround.',
                'image'           => 'b05.jpg',
                'features'        => json_encode([
                    'Even from 50 qty',  'Mini balls',
                    'Logo printing',     'Bulk discounts',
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

        $this->command->info('✅ Seeded 5 industry solutions.');
    }
}
