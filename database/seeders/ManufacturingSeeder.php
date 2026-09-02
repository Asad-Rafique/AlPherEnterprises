<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ManufacturingProcess;
use App\Models\ManufacturingStat;
use App\Models\Certification;

class ManufacturingSeeder extends Seeder
{
    public function run(): void
    {
        ManufacturingProcess::truncate();
ManufacturingStat::truncate();
Certification::truncate();
        // ── 7 Leather Jacket Manufacturing Process Cards ─────────
        $processes = [
            [
                'icon'        => 'layers',
                'title'       => 'Premium Leather Sourcing',
                'description' => 'We source premium cow, sheep, buffalo and goat leather from trusted tanneries to ensure superior quality and durability.',
                'sort_order'  => 1,
            ],
            [
                'icon'        => 'search',
                'title'       => 'Leather Inspection & Selection',
                'description' => 'Every leather hide is carefully inspected for grain, texture, thickness, softness and natural imperfections before production.',
                'sort_order'  => 2,
            ],
            [
                'icon'        => 'scissors',
                'title'       => 'Precision Pattern Cutting',
                'description' => 'Advanced pattern cutting techniques ensure accurate jacket panels, consistent sizing, perfect fitting and minimal leather waste.',
                'sort_order'  => 3,
            ],
            [
                'icon'        => 'tool',
                'title'       => 'Expert Stitching & Assembly',
                'description' => 'Our skilled craftsmen carefully stitch and assemble every jacket using premium threads and reinforced seams for long-lasting strength.',
                'sort_order'  => 4,
            ],
            [
                'icon'        => 'settings',
                'title'       => 'Hardware & Detail Installation',
                'description' => 'Premium zippers, buttons, snaps, pockets, linings and custom hardware are installed with precision for a refined finish.',
                'sort_order'  => 5,
            ],
            [
                'icon'        => 'award',
                'title'       => 'Quality Control',
                'description' => 'Each leather jacket passes strict quality checks covering stitching, fitting, leather finish, hardware and overall durability.',
                'sort_order'  => 6,
            ],
            [
                'icon'        => 'package',
                'title'       => 'Finishing & Export Packaging',
                'description' => 'Every jacket receives final finishing, pressing, labeling and premium export-ready packaging tailored to your brand requirements.',
                'sort_order'  => 7,
            ],
        ];

        foreach ($processes as $p) {
            ManufacturingProcess::updateOrCreate(
                ['title' => $p['title']],
                $p
            );
        }

        // ── 4 Leather Jacket Manufacturing Stats ────────────────
        $stats = [
            [
                'value'      => '60,000',
                'label'      => 'Sq Ft Manufacturing Facility',
                'sort_order' => 1,
            ],
            [
                'value'      => '400+',
                'label'      => 'Skilled Leather Craftsmen',
                'sort_order' => 2,
            ],
            [
                'value'      => '1,200',
                'label'      => 'Jackets / Day Capacity',
                'sort_order' => 3,
            ],
            [
                'value'      => '18 Days',
                'label'      => 'Average Production Lead Time',
                'sort_order' => 4,
            ],
        ];

        foreach ($stats as $s) {
            ManufacturingStat::updateOrCreate(
                ['label' => $s['label']],
                $s
            );
        }

        // ── 6 Leather Jacket Certifications & Standards ──────────
        $certs = [
            [
                'name'       => 'Genuine Leather',
                'sort_order' => 1,
            ],
            [
                'name'       => 'Premium Quality',
                'sort_order' => 2,
            ],
            [
                'name'       => 'ISO 9001:2015',
                'sort_order' => 3,
            ],
            [
                'name'       => 'BSCI Audited',
                'sort_order' => 4,
            ],
            [
                'name'       => 'SEDEX Member',
                'sort_order' => 5,
            ],
            [
                'name'       => 'Ethical Manufacturing',
                'sort_order' => 6,
            ],
        ];

        foreach ($certs as $c) {
            Certification::updateOrCreate(
                ['name' => $c['name']],
                $c
            );
        }

        $this->command->info(
            '✅ Seeded ' .
            count($processes) . ' leather jacket processes, ' .
            count($stats) . ' manufacturing stats, and ' .
            count($certs) . ' certifications.'
        );
    }
}