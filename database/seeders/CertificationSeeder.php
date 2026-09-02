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
                'badge_code'  => 'I',
                'title'       => 'ISO 9001:2015',
                'description' => 'Certified Quality Management System covering leather sourcing, manufacturing, quality inspection, and global export operations.',
                'badge_color' => 'amber',
                'sort_order'  => 1,
            ],

            [
                'badge_code'  => 'L',
                'title'       => 'Premium Leather Standards',
                'description' => 'Only carefully selected full-grain, top-grain, suede, and genuine leather are used for premium collections.',
                'badge_color' => 'amber',
                'sort_order'  => 2,
            ],

            [
                'badge_code'  => 'Q',
                'title'       => 'Quality Inspection',
                'description' => 'Every leather jacket undergoes detailed inspection for stitching, finishing, fitting, durability, and craftsmanship.',
                'badge_color' => 'amber',
                'sort_order'  => 3,
            ],

            [
                'badge_code'  => 'E',
                'title'       => 'Global Export Compliance',
                'description' => 'Complete export documentation including Certificate of Origin, commercial invoices, packing lists, and international compliance.',
                'badge_color' => 'amber',
                'sort_order'  => 4,
            ],

            [
                'badge_code'  => 'S',
                'title'       => 'Sustainable Manufacturing',
                'description' => 'Eco-friendly leather processing, responsible sourcing, and environmentally conscious manufacturing practices.',
                'badge_color' => 'amber',
                'sort_order'  => 5,
            ],

            [
                'badge_code'  => 'E',
                'title'       => 'Ethical Production',
                'description' => 'Fair labor practices, skilled craftsmanship, safe working conditions, and internationally recognized ethical manufacturing standards.',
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

            [
                'test_name' => 'Leather Quality Inspection',
                'standard'  => 'Premium Leather Standard',
                'frequency' => 'Every Batch',
                'sort_order'=> 1
            ],

            [
                'test_name' => 'Stitching Strength Test',
                'standard'  => 'ISO Manufacturing',
                'frequency' => 'Every Jacket',
                'sort_order'=> 2
            ],

            [
                'test_name' => 'Color Fastness Test',
                'standard'  => 'ISO 105',
                'frequency' => 'Every Production Batch',
                'sort_order'=> 3
            ],

            [
                'test_name' => 'Zipper & Hardware Test',
                'standard'  => 'Internal QC',
                'frequency' => 'Every Jacket',
                'sort_order'=> 4
            ],

            [
                'test_name' => 'Fit & Measurement Inspection',
                'standard'  => 'Quality Control',
                'frequency' => 'Every Piece',
                'sort_order'=> 5
            ],

            [
                'test_name' => 'Final Finishing Inspection',
                'standard'  => 'Legacy Leather Premium QC',
                'frequency' => 'Before Shipment',
                'sort_order'=> 6
            ],

        ];

        foreach ($qualityTests as $test) {
            QualityTest::updateOrCreate(
                ['test_name' => $test['test_name']],
                $test
            );
        }

        $this->command->info('✅ Legacy Leather Certifications & Quality Tests Seeded Successfully.');
    }
}