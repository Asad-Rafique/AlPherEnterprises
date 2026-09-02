<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\PartnerType;
use App\Models\PartnerBenefit;

class PartnerSeeder extends Seeder
{
    public function run(): void
    {
        // ── 4 Partner Type Cards ────────────────────────────────
        $types = [
            [
                'key'         => 'fashion_brands',
                'icon'        => 'award',
                'title'       => 'Fashion Brands',
                'description' => 'Launch your own premium leather jacket collection with our private label and OEM manufacturing services.',
                'sort_order'  => 1,
            ],
            [
                'key'         => 'retail_stores',
                'icon'        => 'store',
                'title'       => 'Retail Stores',
                'description' => 'Supply your boutique or retail chain with luxury leather jackets designed for modern fashion markets.',
                'sort_order'  => 2,
            ],
            [
                'key'         => 'distributors',
                'icon'        => 'globe',
                'title'       => 'Global Distributors',
                'description' => 'Become an authorized Legacy Leather distributor with exclusive regional opportunities and premium collections.',
                'sort_order'  => 3,
            ],
            [
                'key'         => 'online_resellers',
                'icon'        => 'shopping-bag',
                'title'       => 'Online Resellers',
                'description' => 'Expand your eCommerce business with luxury leather jackets, white-label branding, and worldwide shipping.',
                'sort_order'  => 4,
            ],
        ];

        foreach ($types as $t) {
            PartnerType::updateOrCreate(
                ['key' => $t['key']],
                $t
            );
        }

        // ── 6 Partner Benefits ───────────────────────────────────

        $benefits = [
            [
                'title' => 'Private Label & OEM Manufacturing',
                'sort_order' => 1
            ],
            [
                'title' => 'Exclusive Regional Distribution Rights',
                'sort_order' => 2
            ],
            [
                'title' => 'Premium Marketing & Brand Support',
                'sort_order' => 3
            ],
            [
                'title' => 'Priority Production & Fast Delivery',
                'sort_order' => 4
            ],
            [
                'title' => 'Competitive Wholesale Pricing',
                'sort_order' => 5
            ],
            [
                'title' => 'Dedicated Global Partnership Manager',
                'sort_order' => 6
            ],
        ];

        foreach ($benefits as $b) {
            PartnerBenefit::updateOrCreate(
                ['title' => $b['title']],
                $b
            );
        }

        $this->command->info(
            '✅ Seeded ' . count($types) . ' partner types and ' . count($benefits) . ' partner benefits.'
        );
    }
}