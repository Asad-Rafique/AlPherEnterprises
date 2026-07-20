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
        // ── 7 Manufacturing Process Cards ───────────────────────
        $processes = [
            [
                'icon'        => 'layers',
                'title'       => 'Raw Materials',
                'description' => 'Premium imported PU, natural latex bladders, certified threads and inks sourced from approved global suppliers.',
                'sort_order'  => 1,
            ],
            [
                'icon'        => 'droplet',
                'title'       => 'PU Leather Technology',
                'description' => 'Multi-layer composite leather engineered for grip, durability and water resistance in all conditions.',
                'sort_order'  => 2,
            ],
            [
                'icon'        => 'tool',
                'title'       => 'Stitching Process',
                'description' => 'Hand-stitched 32-panel construction by master craftsmen — the gold standard for shape retention.',
                'sort_order'  => 3,
            ],
            [
                'icon'        => 'folder',
                'title'       => 'Thermal Bonding',
                'description' => 'Heat-pressed seamless panels for match-grade balls — zero water absorption, perfect sphericity.',
                'sort_order'  => 4,
            ],
            [
                'icon'        => 'award',
                'title'       => 'Printing Technology',
                'description' => 'Sublimation and high-definition pad printing for vivid logos that won\'t crack, peel or fade.',
                'sort_order'  => 5,
            ],
            [
                'icon'        => 'check-circle',
                'title'       => 'Quality Control',
                'description' => 'Every batch tested for circumference, weight, rebound, pressure retention and water absorption.',
                'sort_order'  => 6,
            ],
            [
                'icon'        => 'package',
                'title'       => 'Packaging',
                'description' => 'Custom branded retail boxes, mesh bags or bulk export cartons — your packaging, your brand.',
                'sort_order'  => 7,
            ],
        ];

        foreach ($processes as $p) {
            ManufacturingProcess::updateOrCreate(['title' => $p['title']], $p);
        }

        // ── 4 Stats ───────────────────────────────────────────
        $stats = [
            ['value' => '60,000', 'label' => 'Sq Ft Facility',       'sort_order' => 1],
            ['value' => '400+',   'label' => 'Skilled Craftsmen',    'sort_order' => 2],
            ['value' => '12,000', 'label' => 'Balls / Day Capacity', 'sort_order' => 3],
            ['value' => '18 days','label' => 'Avg Lead Time',        'sort_order' => 4],
        ];

        foreach ($stats as $s) {
            ManufacturingStat::updateOrCreate(['label' => $s['label']], $s);
        }

        // ── 6 Certifications ────────────────────────────────────
        $certs = [
            ['name' => 'FIFA Quality Pro', 'sort_order' => 1],
            ['name' => 'FIFA Quality',     'sort_order' => 2],
            ['name' => 'IMS Approved',     'sort_order' => 3],
            ['name' => 'ISO 9001:2015',    'sort_order' => 4],
            ['name' => 'BSCI Audited',     'sort_order' => 5],
            ['name' => 'SEDEX Member',     'sort_order' => 6],
        ];

        foreach ($certs as $c) {
            Certification::updateOrCreate(['name' => $c['name']], $c);
        }

        $this->command->info('✅ Seeded ' . count($processes) . ' processes, ' . count($stats) . ' stats, ' . count($certs) . ' certifications.');
    }
}
