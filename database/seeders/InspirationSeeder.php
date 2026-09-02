<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\InspirationStory;
use App\Models\JourneyTimeline;
use App\Models\CraftProcess;
use App\Models\InspirationCategory;
use App\Models\InspirationGallery;

class InspirationSeeder extends Seeder
{
    public function run(): void
    {
        // ==============================
        // INSPIRATION STORY
        // ==============================

        InspirationStory::updateOrCreate(
            ['title' => 'The Story Behind Legacy Leather'],
            [
                'short_description' => 'A journey of passion, precision, and timeless craftsmanship.',
                'description' => 'Legacy Leather was born from a simple belief — that a jacket should outlive trends and carry a story of its own. Every hide we select, every stitch we place, is guided by decades of hands-on mastery passed down through generations of craftsmen. We do not manufacture jackets. We build heirlooms.',
                'image' => '/images/factoryjacket3.jpg',
            ]
        );


        // ==============================
        // LEGACY TIMELINE
        // ==============================

        $timelines = [
            [
                'year' => '1999',
                'title' => 'The Beginning Of A Dream',
                'description' => 'A small family workshop opens its doors with a single cutting table and an unshakable belief in genuine leather.',
                'sort_order' => 1,
                'image' => '/images/jacket2.jpg',
            ],
            [
                'year' => '2003',
                'title' => 'Mastering The Craft',
                'description' => 'Years of hand-stitching and hide selection refine our technique into a signature standard of quality.',
                'sort_order' => 2,
                'image' => '/images/jacket3.jpg',
            ],
            [
                'year' => '2008',
                'title' => 'First Signature Collection',
                'description' => 'Legacy Leather launches its first numbered collection, each jacket individually inspected by a master craftsman.',
                'sort_order' => 3,
                'image' => '/images/jacket4.jpg',
            ],
            [
                'year' => '2014',
                'title' => 'Growing Beyond Borders',
                'description' => 'Our jackets begin shipping internationally, carrying the same promise of quality to customers worldwide.',
                'sort_order' => 4,
                'image' => '/images/jacket5.jpg',
            ],
            [
                'year' => '2020',
                'title' => 'Innovation Meets Tradition',
                'description' => 'We blend modern tanning techniques with time-honored stitching methods, without ever compromising on heritage.',
                'sort_order' => 5,
                'image' => '/images/jacket6.jpg',
            ],
            [
                'year' => '2026',
                'title' => 'The Future Of Legacy',
                'description' => 'Today, Legacy Leather stands as a symbol of luxury craftsmanship, ready to write its next chapter with you.',
                'sort_order' => 6,
                'image' => '/images/jacket7.jpg',
            ],
        ];

        foreach ($timelines as $t) {
            JourneyTimeline::updateOrCreate(
                ['year' => $t['year']],
                $t
            );
        }


        // ==============================
        // CRAFT PROCESS
        // ==============================

        $processes = [
            [
                'step_number' => 1,
                'title' => 'Leather Selection',
                'description' => 'Only the finest full-grain and lambskin hides are hand-picked for texture, strength, and character.',
                'icon' => 'leaf',
                'sort_order' => 1,
            ],
            [
                'step_number' => 2,
                'title' => 'Expert Cutting',
                'description' => 'Master pattern-cutters shape every panel with precision to ensure a flawless, tailored fit.',
                'icon' => 'scissors',
                'sort_order' => 2,
            ],
            [
                'step_number' => 3,
                'title' => 'Hand Stitching',
                'description' => 'Every seam is hand-stitched by skilled artisans, reinforcing durability and timeless detail.',
                'icon' => 'needle',
                'sort_order' => 3,
            ],
            [
                'step_number' => 4,
                'title' => 'Quality Inspection',
                'description' => 'Each jacket passes a rigorous multi-point inspection before it earns the Legacy Leather mark.',
                'icon' => 'check-shield',
                'sort_order' => 4,
            ],
            [
                'step_number' => 5,
                'title' => 'Final Masterpiece',
                'description' => 'The finished jacket is polished, packaged, and prepared to begin its own legacy with you.',
                'icon' => 'star',
                'sort_order' => 5,
            ],
        ];

        foreach ($processes as $p) {
            CraftProcess::updateOrCreate(
                ['step_number' => $p['step_number']],
                $p
            );
        }


        // ==============================
        // INSPIRATION CATEGORIES
        // ==============================

        $categories = [
            [
                'title' => 'Heritage',
                'description' => 'Timeless silhouettes rooted in classic leather craftsmanship.',
                'image' => '/images/jacket8.jpg',
            ],
            [
                'title' => 'Adventure',
                'description' => 'Rugged jackets built for the bold and the restless.',
                'image' => '/images/jacket9.jpg',
            ],
            [
                'title' => 'Luxury',
                'description' => 'Refined leather pieces for the modern connoisseur.',
                'image' => '/images/jacket10.jpg',
            ],
            [
                'title' => 'Innovation',
                'description' => 'Where traditional tanning meets contemporary design.',
                'image' => '/images/jacket1.jpg',
            ],
        ];

        foreach ($categories as $c) {
            InspirationCategory::updateOrCreate(
                ['title' => $c['title']],
                $c
            );
        }


        // ==============================
        // INSPIRATION GALLERY
        // OLD GALLERY RECORDS DELETE
        // ==============================

        InspirationGallery::query()->delete();


        // ==============================
        // NEW GALLERY IMAGES
        // ==============================

        $galleryImages = [
            '/images/jacket69.jpg',
            '/images/jacket48.jpg',
            '/images/jacket38.jpg',
            '/images/jacket59.jpg',
            '/images/jacket9.jpg',
            '/images/jacket6.jpg',
            '/images/jacket27.jpg',
            '/images/jacket29.jpg',
        ];

        foreach ($galleryImages as $i => $img) {
            InspirationGallery::create([
                'image' => $img,
                'title' => 'Legacy Craft ' . ($i + 1),
                'description' => 'A glimpse into the artistry behind every Legacy Leather piece.',
            ]);
        }


        // ==============================
        // SUCCESS MESSAGE
        // ==============================

        $this->command->info('✅ Inspiration module seeded successfully.');
    }
}