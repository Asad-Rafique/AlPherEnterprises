<?php

namespace Database\Seeders;

use App\Models\DistributorProgramFeature;
use Illuminate\Database\Seeder;

class DistributorProgramFeatureSeeder extends Seeder
{
    public function run(): void
    {
        $features = [
            [
                'icon'        => '🔒',
                'title'       => 'Registration',
                'description' => 'Verified business profile and contract.',
                'sort_order'  => 1,
            ],
            [
                'icon'        => '🎁',
                'title'       => 'Territory Rights',
                'description' => 'Exclusive country or region allocation.',
                'sort_order'  => 2,
            ],
            [
                'icon'        => '📋',
                'title'       => 'Wholesale Catalog',
                'description' => 'Tier pricing, MOQs and bulk discounts.',
                'sort_order'  => 3,
            ],
            [
                'icon'        => '📄',
                'title'       => 'Dealer Dashboard',
                'description' => 'Orders, invoices, shipments and POS kit.',
                'sort_order'  => 4,
            ],
        ];

        foreach ($features as $feature) {
            DistributorProgramFeature::updateOrCreate(
                ['title' => $feature['title']],
                $feature
            );
        }
    }
}
