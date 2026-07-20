<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\GalleryProduct;

class GallerySeeder extends Seeder {
    public function run(): void {
        $products = $this->makeProducts();
        foreach ($products as $p) {
            GalleryProduct::updateOrCreate(['slug'=>$p['slug']], $p);
        }
        $this->command->info('✅ Seeded '.count($products).' gallery products.');
    }
    private function img(int $i): string {
    // b01.jpg to b16.jpg — repeat cyclically
    $n = (($i - 1) % 16) + 1;
    return '/images/b' . str_pad($n, 2, '0', STR_PAD_LEFT) . '.jpg';
}

    private function makeProducts(): array {
        $list = [];
        $i = 1;

        // ── MATCH SERIES A (20 products) ─────────────────────────
        $matchNames = [
            'Pro Match','Stadium Prosphere','Tournament Pro','Champion League',
            'Velocity X','Pro Match','Stadium Prosphere','Tournament Pro',
            'Champion League','Velocity X','Pro Match','Stadium Prosphere',
            'Tournament Pro','Champion League','Velocity X','Pro Match',
            'Stadium Prosphere','Tournament Pro','Champion League','Velocity X',
        ];
        $matchLetters = ['A','B','C','D','E','F','G','H','I','J',
                         'K','L','M','N','O','P','Q','R','S','T'];
        foreach (range(1,20) as $n) {
            $price = 69 + ($n-1)*4;
            $badge = $n===1?'HOT':($n===4?'NEW':null);
            $list[] = [
                'name'         => $matchNames[$n-1].' '.$matchLetters[$n-1].($n),
                'slug'         => 'match-'.str_pad($n,2,'0',STR_PAD_LEFT),
                'category'     => 'match',
                'series'       => $matchNames[$n-1],
                'badge'        => $badge,
                'badge_color'  => $n===1?'red':'green',
                'price'        => $price,
                'original_price'=> $n===1?round($price*1.2):null,
                'image'        => $this->img($i++),
                'rating'       => round(4.0+($n%5)*0.1,1),
                'review_count' => 20+$n*7,
                'is_customizable'=>true,
                'in_stock'     => true,
                'stock_count'  => 20+$n,
                'description'  => 'Custom match footballs crafted from premium PU with hand-stitched panels. Personalize with your logo, club colors, and player name. Tournament-tested, weather-ready.',
                'material'     => 'Premium PU',
                'size'         => '5',
                'is_featured'  => $n<=4,
                'sort_order'   => $n,
            ];
        }

        // ── TRAINING SERIES (20 products) ────────────────────────
        $trainNames = ['Drill Master','Practica Pro','AcademyBall','Tempo Trainer','Workhorse'];
        foreach (range(1,20) as $n) {
            $seriesName = $trainNames[($n-1)%5];
            $letter = chr(64+$n);
            $price = 35 + ($n-1)*3;
            $list[] = [
                'name'         => $seriesName.' '.$letter.$n,
                'slug'         => 'training-'.str_pad($n,2,'0',STR_PAD_LEFT),
                'category'     => 'training',
                'series'       => $seriesName,
                'badge'        => $n===3?'NEW':null,
                'badge_color'  => 'green',
                'price'        => $price,
                'original_price'=> null,
                'image'        => $this->img($i++),
                'rating'       => round(3.8+($n%4)*0.1,1),
                'review_count' => 10+$n*5,
                'is_customizable'=>true,
                'in_stock'     => true,
                'stock_count'  => 40+$n,
                'description'  => 'High-durability training ball built for daily use. TPU cover with latex bladder. Ideal for academies and professional clubs.',
                'material'     => 'TPU Synthetic',
                'size'         => $n%3===0?'4':'5',
                'is_featured'  => false,
                'sort_order'   => 30+$n,
            ];
        }

        // ── CLUB SERIES (20 products) ─────────────────────────────
        $clubNames = ['Club Elite','Club Pro','Crest Edition','Club Strike','Club Master'];
        foreach (range(1,20) as $n) {
            $seriesName = $clubNames[($n-1)%5];
            $letter = chr(64+$n);
            $price = 55 + ($n-1)*5;
            $list[] = [
                'name'         => $seriesName.' '.$letter.$n,
                'slug'         => 'club-'.str_pad($n,2,'0',STR_PAD_LEFT),
                'category'     => 'club',
                'series'       => $seriesName,
                'badge'        => $n===2?'HOT':null,
                'badge_color'  => 'red',
                'price'        => $price,
                'original_price'=> null,
                'image'        => $this->img($i++),
                'rating'       => round(4.1+($n%3)*0.15,1),
                'review_count' => 30+$n*6,
                'is_customizable'=>true,
                'in_stock'     => true,
                'stock_count'  => 25,
                'description'  => 'Official club edition ball with custom panel printing. Full sublimation. Your badge, your colors, your ball.',
                'material'     => 'PU Leather Custom',
                'size'         => '5',
                'is_featured'  => false,
                'sort_order'   => 55+$n,
            ];
        }

        // ── PREMIUM COLLECTION (20 products) ─────────────────────
        $premNames = ['Signature Edition','Heritage Gold','Onyx Elite','Aurum','Limited Reserve'];
        foreach (range(1,20) as $n) {
            $seriesName = $premNames[($n-1)%5];
            $letter = chr(64+$n);
            $price = 180 + ($n-1)*12;
            $list[] = [
                'name'         => $seriesName.' '.$letter.$n,
                'slug'         => 'premium-'.str_pad($n,2,'0',STR_PAD_LEFT),
                'category'     => 'premium',
                'series'       => $seriesName,
                'badge'        => $n%4===0?'LIMITED':null,
                'badge_color'  => 'gold',
                'price'        => $price,
                'original_price'=> $n%4===0?round($price*1.2):null,
                'image'        => $this->img($i++),
                'rating'       => round(4.5+($n%2)*0.2,1),
                'review_count' => 80+$n*12,
                'is_customizable'=>false,
                'in_stock'     => $n<=15,
                'stock_count'  => max(0,15-$n),
                'description'  => 'The apex of our craftsmanship. Each ball individually numbered and inspected by master artisans. Collector-grade finish.',
                'material'     => 'Hand-Stitched Genuine Leather',
                'size'         => '5',
                'is_featured'  => true,
                'sort_order'   => 80+$n,
            ];
        }

        // ── ACADEMY SERIES (20 products) ─────────────────────────
        $acadNames = ['Junior Pro','Youth Elite','Academy Star','Grassroot','Scout Edition'];
        foreach (range(1,20) as $n) {
            $seriesName = $acadNames[($n-1)%5];
            $letter = chr(64+$n);
            $price = 28 + ($n-1)*2;
            $list[] = [
                'name'         => $seriesName.' '.$letter.$n,
                'slug'         => 'academy-'.str_pad($n,2,'0',STR_PAD_LEFT),
                'category'     => 'academy',
                'series'       => $seriesName,
                'badge'        => null,
                'badge_color'  => 'green',
                'price'        => $price,
                'original_price'=> null,
                'image'        => $this->img($i++),
                'rating'       => round(3.7+($n%5)*0.1,1),
                'review_count' => 8+$n*3,
                'is_customizable'=>true,
                'in_stock'     => true,
                'stock_count'  => 60,
                'description'  => 'Designed for youth development. Abrasion-resistant cover handles daily training on grass, turf, and concrete.',
                'material'     => 'Rubber Carcass PU',
                'size'         => $n%2===0?'3':'4',
                'is_featured'  => false,
                'sort_order'   => 105+$n,
            ];
        }
        // ── TOURNAMENT SERIES (2 products) ─────────────────────
$list[] = [
    'name'         => 'Tournament Cup A1',
    'slug'         => 'tournament-01',
    'category'     => 'tournament',
    'series'       => 'Tournament Cup',
    'badge'        => null,
    'badge_color'  => 'gold',
    'price'        => 75,
    'original_price'=> null,
    'image'        => '/images/b06.jpg',
    'rating'       => 4.5,
    'review_count' => 12,
    'is_customizable'=>true,
    'in_stock'     => true,
    'stock_count'  => 40,
    'description'  => 'Competition-grade cup ball built for tournament play.',
    'material'     => 'Premium PU',
    'size'         => '5',
    'is_featured'  => false,
    'sort_order'   => 200,
];
$list[] = [
    'name'         => 'Tournament Cup B2',
    'slug'         => 'tournament-02',
    'category'     => 'tournament',
    'series'       => 'Tournament Cup',
    'badge'        => null,
    'badge_color'  => 'gold',
    'price'        => 79,
    'original_price'=> null,
    'image'        => '/images/b07.jpg',
    'rating'       => 4.6,
    'review_count' => 14,
    'is_customizable'=>true,
    'in_stock'     => true,
    'stock_count'  => 35,
    'description'  => 'Competition-grade cup ball built for tournament play.',
    'material'     => 'Premium PU',
    'size'         => '5',
    'is_featured'  => false,
    'sort_order'   => 201,
];

// ── PROMOTIONAL SERIES (2 products) ──────────────────────
$list[] = [
    'name'         => 'Promo Logo A1',
    'slug'         => 'promotional-01',
    'category'     => 'promotional',
    'series'       => 'Promo Logo',
    'badge'        => null,
    'badge_color'  => 'green',
    'price'        => 25,
    'original_price'=> null,
    'image'        => '/images/b08.jpg',
    'rating'       => 4.2,
    'review_count' => 8,
    'is_customizable'=>true,
    'in_stock'     => true,
    'stock_count'  => 100,
    'description'  => 'Branded promotional ball for events and giveaways.',
    'material'     => 'Rubber/PVC',
    'size'         => '5',
    'is_featured'  => false,
    'sort_order'   => 202,
];
$list[] = [
    'name'         => 'Promo Logo B2',
    'slug'         => 'promotional-02',
    'category'     => 'promotional',
    'series'       => 'Promo Logo',
    'badge'        => null,
    'badge_color'  => 'green',
    'price'        => 29,
    'original_price'=> null,
    'image'        => '/images/b09.jpg',
    'rating'       => 4.3,
    'review_count' => 9,
    'is_customizable'=>true,
    'in_stock'     => true,
    'stock_count'  => 90,
    'description'  => 'Branded promotional ball for events and giveaways.',
    'material'     => 'Rubber/PVC',
    'size'         => '5',
    'is_featured'  => false,
    'sort_order'   => 203,
];

// ── FUTSAL SERIES (2 products) ───────────────────────────
$list[] = [
    'name'         => 'Futsal Pro A1',
    'slug'         => 'futsal-01',
    'category'     => 'futsal',
    'series'       => 'Futsal Pro',
    'badge'        => null,
    'badge_color'  => 'gold',
    'price'        => 45,
    'original_price'=> null,
    'image'        => '/images/b10.jpg',
    'rating'       => 4.4,
    'review_count' => 11,
    'is_customizable'=>true,
    'in_stock'     => true,
    'stock_count'  => 60,
    'description'  => 'Low-bounce futsal ball with dimension-only certification.',
    'material'     => 'PU Synthetic',
    'size'         => '4',
    'is_featured'  => false,
    'sort_order'   => 204,
];
$list[] = [
    'name'         => 'Futsal Pro B2',
    'slug'         => 'futsal-02',
    'category'     => 'futsal',
    'series'       => 'Futsal Pro',
    'badge'        => null,
    'badge_color'  => 'gold',
    'price'        => 49,
    'original_price'=> null,
    'image'        => '/images/b11.jpg',
    'rating'       => 4.5,
    'review_count' => 13,
    'is_customizable'=>true,
    'in_stock'     => true,
    'stock_count'  => 55,
    'description'  => 'Low-bounce futsal ball with dimension-only certification.',
    'material'     => 'PU Synthetic',
    'size'         => '4',
    'is_featured'  => false,
    'sort_order'   => 205,
];

// ── MINI SERIES (2 products) ─────────────────────────────
$list[] = [
    'name'         => 'Mini Kids A1',
    'slug'         => 'mini-01',
    'category'     => 'mini',
    'series'       => 'Mini Kids',
    'badge'        => 'NEW',
    'badge_color'  => 'green',
    'price'        => 15,
    'original_price'=> null,
    'image'        => '/images/b12.jpg',
    'rating'       => 4.1,
    'review_count' => 6,
    'is_customizable'=>false,
    'in_stock'     => true,
    'stock_count'  => 80,
    'description'  => 'Perfectly sized mini football for young kids.',
    'material'     => 'Soft PVC',
    'size'         => '3',
    'is_featured'  => false,
    'sort_order'   => 206,
];
$list[] = [
    'name'         => 'Mini Kids B2',
    'slug'         => 'mini-02',
    'category'     => 'mini',
    'series'       => 'Mini Kids',
    'badge'        => null,
    'badge_color'  => 'green',
    'price'        => 18,
    'original_price'=> null,
    'image'        => '/images/b13.jpg',
    'rating'       => 4.2,
    'review_count' => 7,
    'is_customizable'=>false,
    'in_stock'     => true,
    'stock_count'  => 75,
    'description'  => 'Perfectly sized mini football for young kids.',
    'material'     => 'Soft PVC',
    'size'         => '3',
    'is_featured'  => false,
    'sort_order'   => 207,
];

// ── SIGNATURE SERIES (2 products) ────────────────────────
$list[] = [
    'name'         => 'Signature Elite A1',
    'slug'         => 'signature-01',
    'category'     => 'signature',
    'series'       => 'Signature Elite',
    'badge'        => 'LIMITED',
    'badge_color'  => 'gold',
    'price'        => 220,
    'original_price'=> 260,
    'image'        => '/images/b14.jpg',
    'rating'       => 4.9,
    'review_count' => 22,
    'is_customizable'=>false,
    'in_stock'     => true,
    'stock_count'  => 10,
    'description'  => 'Finest hand-crafted collector-grade football.',
    'material'     => 'Hand-Stitched Genuine Leather',
    'size'         => '5',
    'is_featured'  => true,
    'sort_order'   => 208,
];
$list[] = [
    'name'         => 'Signature Elite B2',
    'slug'         => 'signature-02',
    'category'     => 'signature',
    'series'       => 'Signature Elite',
    'badge'        => null,
    'badge_color'  => 'gold',
    'price'        => 240,
    'original_price'=> null,
    'image'        => '/images/b15.jpg',
    'rating'       => 4.8,
    'review_count' => 19,
    'is_customizable'=>false,
    'in_stock'     => true,
    'stock_count'  => 8,
    'description'  => 'Finest hand-crafted collector-grade football.',
    'material'     => 'Hand-Stitched Genuine Leather',
    'size'         => '5',
    'is_featured'  => true,
    'sort_order'   => 209,
];

    

        return $list;
    }
}
