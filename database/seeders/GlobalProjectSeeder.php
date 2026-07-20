<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\GlobalProject;

class GlobalProjectSeeder extends Seeder
{
    public function run(): void
    {
        $projects = [
            [
                'country'      => 'United Kingdom',
                'country_code' => 'GB',
                'client_name'  => 'Riverside FC Academy',
                'project_type' => 'Academy training kit',
                'balls_count'  => '5,000 BALLS / YEAR',
                'image'        => 'b04.jpg',
                'flag_emoji'   => '🇬🇧',
                'is_featured'  => true,
                'sort_order'   => 1,
            ],
            [
                'country'      => 'Germany',
                'country_code' => 'DE',
                'client_name'  => 'Vereinhaus Brand',
                'project_type' => 'Private label deal',
                'balls_count'  => '12,000 BALLS',
                'image'        => 'b05.jpg',
                'flag_emoji'   => '🇩🇪',
                'is_featured'  => true,
                'sort_order'   => 2,
            ],
            [
                'country'      => 'United States',
                'country_code' => 'US',
                'client_name'  => 'FC Atlas Youth League',
                'project_type' => '1 league match balls',
                'balls_count'  => '8,500 BALLS',
                'image'        => 'b06.jpg',
                'flag_emoji'   => '🇺🇸',
                'is_featured'  => true,
                'sort_order'   => 3,
            ],
            [
                'country'      => 'United Arab Emirates',
                'country_code' => 'AE',
                'client_name'  => 'Aurora Sports Retail',
                'project_type' => 'Wholesale distribution',
                'balls_count'  => '18,000 BALLS',
                'image'        => 'b07.jpg',
                'flag_emoji'   => '🇦🇪',
                'is_featured'  => true,
                'sort_order'   => 4,
            ],
            [
                'country'      => 'Japan',
                'country_code' => 'JP',
                'client_name'  => 'Vanguard Club',
                'project_type' => 'Custom match balls',
                'balls_count'  => '2,500 BALLS',
                'image'        => 'b08.jpg',
                'flag_emoji'   => '🇯🇵',
                'is_featured'  => false,
                'sort_order'   => 5,
            ],
            [
                'country'      => 'Australia',
                'country_code' => 'AU',
                'client_name'  => 'Orion Distributors',
                'project_type' => 'Multi-SKU container',
                'balls_count'  => '22,000 BALLS',
                'image'        => 'b09.jpg',
                'flag_emoji'   => '🇦🇺',
                'is_featured'  => false,
                'sort_order'   => 6,
            ],
            [
                'country'      => 'Canada',
                'country_code' => 'CA',
                'client_name'  => 'Pavé Sportif',
                'project_type' => 'Promotional run',
                'balls_count'  => '3,500 MINI BALLS',
                'image'        => 'b10.jpg',
                'flag_emoji'   => '🇨🇦',
                'is_featured'  => false,
                'sort_order'   => 7,
            ],
            [
                'country'      => 'France',
                'country_code' => 'FR',
                'client_name'  => 'Northgate Soccer',
                'project_type' => 'Branded training',
                'balls_count'  => '1,400 BALLS',
                'image'        => 'b11.jpg',
                'flag_emoji'   => '🇫🇷',
                'is_featured'  => false,
                'sort_order'   => 8,
            ],
            [
                'country'      => 'Netherlands',
                'country_code' => 'NL',
                'client_name'  => 'OranjeKit Pro',
                'project_type' => 'Club edition supply',
                'balls_count'  => '7,200 BALLS',
                'image'        => 'b12.jpg',
                'flag_emoji'   => '🇳🇱',
                'is_featured'  => false,
                'sort_order'   => 9,
            ],
        ];

        foreach ($projects as $p) {
            GlobalProject::updateOrCreate(
                ['client_name' => $p['client_name']],
                $p
            );
        }

        $this->command->info('✅ Seeded ' . count($projects) . ' global projects.');
    }
}
