<?php

namespace Database\Seeders;

use App\Models\Football;
use Illuminate\Database\Seeder;

class FootballSeeder extends Seeder
{
    public function run(): void
    {
        $footballs = [
            [
                'name'                => 'Match Pro — Aurum',
                'category'            => 'MATCH',
                'image_path'          => 'images/footballs/match-pro-aurum.jpg',
                'material'            => 'Premium PU 1.6mm',
                'weight_range'        => '420–445g',
                'panel_count'         => '32 thermal-bonded',
                'stitching'           => 'Thermo-fused',
                'surface'             => 'Micro-textured',
                'bladder'             => 'Butyl',
                'durability_rating'   => 5,
                'fifa_quality_pro'    => true,
                'is_default_compare'  => true,
                'sort_order'          => 1,
            ],
            [
                'name'                => 'Training Velocity',
                'category'            => 'TRAINING',
                'image_path'          => 'images/footballs/training-velocity.jpg',
                'material'            => 'PU 1.2mm',
                'weight_range'        => '410–450g',
                'panel_count'         => '32 hand-stitched',
                'stitching'           => 'Hand-stitched',
                'surface'             => 'Smooth grip',
                'bladder'             => 'Latex',
                'durability_rating'   => 4,
                'fifa_quality_pro'    => false,
                'is_default_compare'  => true,
                'sort_order'          => 2,
            ],
            [
                'name'                => 'Club Crest Edition',
                'category'            => 'CLUB',
                'image_path'          => 'images/footballs/club-crest-edition.jpg',
                'material'            => 'PU 1.4mm',
                'weight_range'        => '420–445g',
                'panel_count'         => '32 machine-stitched',
                'stitching'           => 'Machine',
                'surface'             => 'Embossed',
                'bladder'             => 'Butyl',
                'durability_rating'   => 4,
                'fifa_quality_pro'    => false,
                'is_default_compare'  => true,
                'sort_order'          => 3,
            ],
            [
                'name'                => 'Academy Junior',
                'category'            => 'YOUTH',
                'image_path'          => 'images/footballs/academy-junior.jpg',
                'material'            => 'PU 1.0mm',
                'weight_range'        => '350–390g',
                'panel_count'         => '26 panels',
                'stitching'           => 'Machine',
                'surface'             => 'Soft-touch',
                'bladder'             => 'Latex',
                'durability_rating'   => 3,
                'fifa_quality_pro'    => false,
                'is_default_compare'  => true,
                'sort_order'          => 4,
            ],
        ];

        foreach ($footballs as $football) {
            Football::updateOrCreate(
                ['name' => $football['name']],
                $football
            );
        }
    }
}
