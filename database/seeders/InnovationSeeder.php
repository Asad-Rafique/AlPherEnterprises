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
                'title'       => 'Next-Gen Panel Geometry',
                'description' => '16 / 20 / 32-panel aerodynamic studies for optimised trajectory and reduced knuckle-effect.',
                'sort_order'  => 1,
            ],
            [
                'icon'        => 'cpu',
                'title'       => 'Smart Match Ball Prototype',
                'description' => 'Embedded IMU sensor inside the bladder for spin, velocity and impact telemetry — academy-ready.',
                'sort_order'  => 2,
            ],
            [
                'icon'        => 'wind',
                'title'       => 'Wind-Tunnel Testing',
                'description' => 'CFD simulation and physical wind-tunnel verification of every new outer-shell pattern.',
                'sort_order'  => 3,
            ],
            [
                'icon'        => 'droplet',
                'title'       => 'All-Weather Coatings',
                'description' => 'Hydrophobic micro-textured PU surfaces that maintain grip and shape in rain or snow.',
                'sort_order'  => 4,
            ],
            [
                'icon'        => 'flask',
                'title'       => 'Sustainable Materials',
                'description' => 'Recycled-PET shell, water-based inks and bio-latex bladders for low-impact production.',
                'sort_order'  => 5,
            ],
            [
                'icon'        => 'cpu2',
                'title'       => 'AI-Assisted Design',
                'description' => 'Generative design tools that turn brand colours and crests into custom panel artwork in minutes.',
                'sort_order'  => 6,
            ],
        ];

        foreach ($areas as $a) {
            InnovationResearchArea::updateOrCreate(['title' => $a['title']], $a);
        }

        $this->command->info('✅ Seeded 6 innovation research areas.');
    }
}
