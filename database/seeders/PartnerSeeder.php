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
                'key'         => 'sports_retailer',
                'icon'        => 'store',
                'title'       => 'Sports Retailers',
                'description' => 'Stock our signature collections in your store with co-branded POS.',
                'sort_order'  => 1,
            ],
            [
                'key'         => 'importer',
                'icon'        => 'globe',
                'title'       => 'Importers',
                'description' => 'Country-exclusive import rights with consolidated container shipments.',
                'sort_order'  => 2,
            ],
            [
                'key'         => 'distributor',
                'icon'        => 'trending-up',
                'title'       => 'Distributors',
                'description' => 'Multi-region distribution with marketing development funds.',
                'sort_order'  => 3,
            ],
            [
                'key'         => 'online_reseller',
                'icon'        => 'shopping-bag',
                'title'       => 'Online Resellers',
                'description' => 'Drop-ship and white-label e-commerce partnerships.',
                'sort_order'  => 4,
            ],
        ];

        foreach ($types as $t) {
            PartnerType::updateOrCreate(['key' => $t['key']], $t);
        }

        // ── 6 Partner Benefits ───────────────────────────────────
        $benefits = [
            ['title' => 'Up to 45% wholesale margin',     'sort_order' => 1],
            ['title' => 'Exclusive territory protection', 'sort_order' => 2],
            ['title' => 'Co-branded marketing collateral','sort_order' => 3],
            ['title' => 'Priority production slots',      'sort_order' => 4],
            ['title' => 'Net-60 payment terms (qualified)','sort_order' => 5],
            ['title' => 'Annual partner summit & training','sort_order' => 6],
        ];

        foreach ($benefits as $b) {
            PartnerBenefit::updateOrCreate(['title' => $b['title']], $b);
        }

        $this->command->info('✅ Seeded ' . count($types) . ' partner types, ' . count($benefits) . ' benefits.');
    }
}
