<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\InnovationResearchArea;

class InnovationSeeder extends Seeder
{
    public function run(): void
    {
        $areas = [
            [
                'icon'        => 'layers',
                'title'       => 'Premium Leather Engineering',
                'description' => 'Research and development of full-grain, top-grain, suede, and genuine leather to deliver unmatched durability, comfort, and luxury.',
                'sort_order'  => 1,
            ],
            [
                'icon'        => 'cpu',
                'title'       => 'Precision Pattern Technology',
                'description' => 'Advanced digital pattern making ensures a perfect fit, enhanced comfort, and flawless craftsmanship for every jacket.',
                'sort_order'  => 2,
            ],
            [
                'icon'        => 'wind',
                'title'       => 'Performance & Comfort Testing',
                'description' => 'Every leather jacket is tested for flexibility, breathability, durability, and all-season comfort before production.',
                'sort_order'  => 3,
            ],
            [
                'icon'        => 'droplet',
                'title'       => 'Weather Protection Finish',
                'description' => 'Innovative water-resistant coatings and protective finishes keep leather soft while improving resistance against rain, stains, and daily wear.',
                'sort_order'  => 4,
            ],
            [
                'icon'        => 'flask',
                'title'       => 'Sustainable Leather Innovation',
                'description' => 'Eco-friendly tanning methods, sustainable sourcing, and environmentally responsible manufacturing reduce our environmental impact.',
                'sort_order'  => 5,
            ],
            [
                'icon'        => 'cpu2',
                'title'       => 'AI-Powered Custom Design',
                'description' => 'AI-assisted customization helps transform customer ideas into premium leather jackets with personalized colors, branding, embroidery, and finishes.',
                'sort_order'  => 6,
            ],
        ];

        foreach ($areas as $a) {
            InnovationResearchArea::updateOrCreate(
                ['title' => $a['title']],
                $a
            );
        }

        $this->command->info('✅ Seeded 6 Legacy Leather innovation research areas.');
    }
}