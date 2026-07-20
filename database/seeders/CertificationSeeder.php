<?php

namespace Database\Seeders;

use App\Models\Certification;
use App\Models\QualityTest;
use Illuminate\Database\Seeder;

class CertificationSeeder extends Seeder
{
    public function run(): void
    {
        $certifications = [
            [
                'badge_code'  => 'F',
                'title'       => 'FIFA Quality Pro',
                'description' => 'Match ball inspected program with circumference, weight, rebound absorption and shape retention testing.',
                'badge_color' => 'amber',
                'sort_order'  => 1,
            ],
            [
                'badge_code'  => 'I',
                'title'       => 'ISO 9001:2015',
                'description' => 'Quality Management System certified across design, production, packaging and shipping operations.',
                'badge_color' => 'amber',
                'sort_order'  => 2,
            ],
            [
                'badge_code'  => 'M',
                'title'       => 'Material Testing',
                'description' => 'Independent lab testing for PU leather durability, latex bladder retention and seam abrasion strength.',
                'badge_color' => 'amber',
                'sort_order'  => 3,
            ],
            [
                'badge_code'  => 'E',
                'title'       => 'Export Documentation',
                'description' => 'Form E, Certificate of Origin, TUV, GSP packing lists and full compliance documentation provided.',
                'badge_color' => 'amber',
                'sort_order'  => 4,
            ],
            [
                'badge_code'  => 'S',
                'title'       => 'Sustainability',
                'description' => 'REACH/Oeko-Tex compliant materials, water dependent PU option for environmentally focused brands.',
                'badge_color' => 'amber',
                'sort_order'  => 5,
            ],
            [
                'badge_code'  => 'E',
                'title'       => 'Ethical Production',
                'description' => 'BSCI / SEDEX audited factory, fair wage program and zero-child labor policy verified regularly.',
                'badge_color' => 'amber',
                'sort_order'  => 6,
            ],
        ];

        foreach ($certifications as $certification) {
            Certification::updateOrCreate(
                ['title' => $certification['title']],
                $certification
            );
        }

        $qualityTests = [
            ['test_name' => 'Circumference & weight',   'standard' => 'FIFA Quality Pro', 'frequency' => 'Every batch',        'sort_order' => 1],
            ['test_name' => 'Rebound consistency',      'standard' => 'IMS / FIFA',        'frequency' => 'Every batch',        'sort_order' => 2],
            ['test_name' => 'Water absorption',         'standard' => 'FIFA Quality Pro', 'frequency' => 'Sample per 500 units', 'sort_order' => 3],
            ['test_name' => 'Shape retention (2,000 kicks)', 'standard' => 'FIFA Quality Pro', 'frequency' => 'Per production cycle', 'sort_order' => 4],
            ['test_name' => 'Panel adhesion',           'standard' => 'Internal QC + ISO', 'frequency' => 'Every batch',        'sort_order' => 5],
            ['test_name' => 'Color fastness',           'standard' => 'ISO 105',           'frequency' => 'Per shipment',        'sort_order' => 6],
        ];

        foreach ($qualityTests as $test) {
            QualityTest::updateOrCreate(
                ['test_name' => $test['test_name']],
                $test
            );
        }
    }
}
