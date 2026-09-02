<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\BrandStat;

class BrandSeeder extends Seeder
{
    public function run(): void
    {
        $stats = [

            [
                'value'      => '15+',
                'label'      => 'YEARS OF CRAFTSMANSHIP',
                'icon'       => 'briefcase',
                'sort_order' => 1
            ],

            [
                'value'      => '40+',
                'label'      => 'COUNTRIES SERVED',
                'icon'       => 'globe',
                'sort_order' => 2
            ],

            [
                'value'      => '50K+',
                'label'      => 'LEATHER JACKETS DELIVERED',
                'icon'       => 'users',
                'sort_order' => 3
            ],

            [
                'value'      => 'ISO 9001',
                'label'      => 'QUALITY CERTIFIED',
                'icon'       => 'award',
                'sort_order' => 4
            ],

        ];

        foreach ($stats as $s) {
            BrandStat::updateOrCreate(
                ['label' => $s['label']],
                $s
            );
        }

        $this->command->info('✅ Seeded 4 Legacy Leather brand stats.');
    }
}