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
                'client_name'  => 'Blackstone Apparel',
                'project_type' => 'Private Label Leather Jackets',
                'balls_count'  => '8,000 JACKETS / YEAR',
                'image'        => 'jacket21.jpg',
                'flag_emoji'   => '🇬🇧',
                'is_featured'  => true,
                'sort_order'   => 1,
            ],

            [
                'country'      => 'Germany',
                'country_code' => 'DE',
                'client_name'  => 'Berlin Fashion House',
                'project_type' => 'Luxury OEM Production',
                'balls_count'  => '15,000 JACKETS',
                'image'        => 'jacket22.jpg',
                'flag_emoji'   => '🇩🇪',
                'is_featured'  => true,
                'sort_order'   => 2,
            ],

            [
                'country'      => 'United States',
                'country_code' => 'US',
                'client_name'  => 'Legacy Riders',
                'project_type' => 'Premium Biker Collection',
                'balls_count'  => '10,500 JACKETS',
                'image'        => 'jacket23.jpg',
                'flag_emoji'   => '🇺🇸',
                'is_featured'  => true,
                'sort_order'   => 3,
            ],

            [
                'country'      => 'United Arab Emirates',
                'country_code' => 'AE',
                'client_name'  => 'Dubai Luxury Wear',
                'project_type' => 'Wholesale Leather Collection',
                'balls_count'  => '20,000 JACKETS',
                'image'        => 'jacket24.jpg',
                'flag_emoji'   => '🇦🇪',
                'is_featured'  => true,
                'sort_order'   => 4,
            ],

            [
                'country'      => 'Japan',
                'country_code' => 'JP',
                'client_name'  => 'Tokyo Leather Studio',
                'project_type' => 'Designer Leather Jackets',
                'balls_count'  => '5,000 JACKETS',
                'image'        => 'jacket25.jpg',
                'flag_emoji'   => '🇯🇵',
                'is_featured'  => false,
                'sort_order'   => 5,
            ],

            [
                'country'      => 'Australia',
                'country_code' => 'AU',
                'client_name'  => 'Outback Fashion',
                'project_type' => 'Retail Collection',
                'balls_count'  => '12,000 JACKETS',
                'image'        => 'jacket26.jpg',
                'flag_emoji'   => '🇦🇺',
                'is_featured'  => false,
                'sort_order'   => 6,
            ],

            [
                'country'      => 'Canada',
                'country_code' => 'CA',
                'client_name'  => 'Maple Leather Co.',
                'project_type' => 'Winter Leather Jackets',
                'balls_count'  => '6,500 JACKETS',
                'image'        => 'jacket27.jpg',
                'flag_emoji'   => '🇨🇦',
                'is_featured'  => false,
                'sort_order'   => 7,
            ],

            [
                'country'      => 'France',
                'country_code' => 'FR',
                'client_name'  => 'Paris Couture Leather',
                'project_type' => 'Luxury Fashion Jackets',
                'balls_count'  => '4,200 JACKETS',
                'image'        => 'jacket28.jpg',
                'flag_emoji'   => '🇫🇷',
                'is_featured'  => false,
                'sort_order'   => 8,
            ],

            [
                'country'      => 'Italy',
                'country_code' => 'IT',
                'client_name'  => 'Milano Leather House',
                'project_type' => 'Premium Leather Collection',
                'balls_count'  => '9,800 JACKETS',
                'image'        => 'jacket21.jpg',
                'flag_emoji'   => '🇮🇹',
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

        $this->command->info(
            '✅ Seeded ' . count($projects) . ' Legacy Leather Global Projects.'
        );
    }
}