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
                'icon'        => '🤝',
                'title'       => 'Authorized Partnership',
                'description' => 'Become an official Legacy Leather distributor with verified business registration.',
                'sort_order'  => 1,
            ],

            [
                'icon'        => '🌍',
                'title'       => 'Exclusive Territory',
                'description' => 'Secure exclusive distribution rights for your country or regional market.',
                'sort_order'  => 2,
            ],

            [
                'icon'        => '🧥',
                'title'       => 'Wholesale Collections',
                'description' => 'Access premium leather jacket collections with competitive wholesale pricing.',
                'sort_order'  => 3,
            ],

            [
                'icon'        => '📦',
                'title'       => 'Business Support',
                'description' => 'Track orders, shipments, invoices, marketing materials and dedicated partner support.',
                'sort_order'  => 4,
            ],

        ];

        foreach ($features as $feature) {
            DistributorProgramFeature::updateOrCreate(
                ['title' => $feature['title']],
                $feature
            );
        }

        $this->command->info('✅ Distributor Program Features seeded successfully.');
    }
}