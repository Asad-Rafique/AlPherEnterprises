<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\GalleryProduct;

class GallerySeeder extends Seeder {
    public function run(): void {
        // Purane football products delete kar ke fresh jacket data dalne ke liye
        // (truncate() ki jagah delete() taake foreign key constraint fail na ho)
        \Illuminate\Support\Facades\Schema::disableForeignKeyConstraints();
        GalleryProduct::query()->delete();
        \Illuminate\Support\Facades\Schema::enableForeignKeyConstraints();

        $products = $this->makeProducts();
        foreach ($products as $p) {
            GalleryProduct::updateOrCreate(['slug'=>$p['slug']], $p);
        }
        $this->command->info('✅ Seeded '.count($products).' leather jacket products.');
    }

    // ── IMAGE POOLS (as given) ───────────────────────────────
    // Continuous counters: the full pool cycles once before any image repeats,
    // no matter how many series/loops call the helper.
    private int $menCounter = 0;
    private int $womenCounter = 0;
    private int $kidsCounter = 0;

    private function imgMen(): string {
        $nums = [1,4,6,8,10,12,14,15,17,20,22,23,24,48,50,41,40,32,31,28,46,47,59,60,61,62,63];
        $n = $nums[$this->menCounter % count($nums)];
        $this->menCounter++;
        return '/images/jacket' . $n . '.jpg';
    }
    private function imgWomen(): string {
        $nums = [2,5,9,11,18,25,26,27,43,44,42,39,29,30,33,35,36,37,38,49,51,21,64,65,66,67,68];
        $n = $nums[$this->womenCounter % count($nums)];
        $this->womenCounter++;
        return '/images/jacket' . $n . '.jpg';
    }
    private function imgKids(): string {
        $nums = [34,45,52,19,13,7,3,71,72,73,74,75,76,77,79,80,81,82,83,84,85,86,87,88,89,90,95,96,98,99,100,6,8];
        $n = $nums[$this->kidsCounter % count($nums)];
        $this->kidsCounter++;
        return '/images/jacket' . $n . '.jpg';
    }

    private function makeProducts(): array {
        $list = [];

        // ── MEN'S SERIES A (20 products) ─────────────────────
        $menNamesA = [
            'Classic Biker','Bomber Elite','Aviator Pro','Racer Fit',
            'Café Racer','Classic Biker','Bomber Elite','Aviator Pro',
            'Racer Fit','Café Racer','Classic Biker','Bomber Elite',
            'Aviator Pro','Racer Fit','Café Racer','Classic Biker',
            'Bomber Elite','Aviator Pro','Racer Fit','Café Racer',
        ];
        $letters = ['A','B','C','D','E','F','G','H','I','J',
                    'K','L','M','N','O','P','Q','R','S','T'];
        foreach (range(1,20) as $n) {
            $price = 129 + ($n-1)*6;
            $badge = $n===1?'HOT':($n===4?'NEW':null);
            $list[] = [
                'name'         => $menNamesA[$n-1].' '.$letters[$n-1].($n),
                'slug'         => 'men-'.str_pad($n,2,'0',STR_PAD_LEFT),
                'category'     => 'men',
                'series'       => $menNamesA[$n-1],
                'badge'        => $badge,
                'badge_color'  => $n===1?'red':'green',
                'price'        => $price,
                'original_price'=> $n===1?round($price*1.2):null,
                'image'        => $this->imgMen(),
                'rating'       => round(4.0+($n%5)*0.1,1),
                'review_count' => 20+$n*7,
                'is_customizable'=>true,
                'in_stock'     => true,
                'stock_count'  => 20+$n,
                'description'  => 'Genuine leather jacket crafted from premium hides with hand-finished stitching. Personalize with your size, lining, and hardware. Built to last a lifetime.',
                'material'     => 'Genuine Lambskin Leather',
                'size'         => 'L',
                'is_featured'  => $n<=4,
                'sort_order'   => $n,
            ];
        }

        // ── MEN'S SERIES B (20 products) ─────────────────────
        $menNamesB = ['Trench Master','Field Jacket','Moto Rider','Vintage Rebel','Urban Rogue'];
        foreach (range(1,20) as $n) {
            $seriesName = $menNamesB[($n-1)%5];
            $letter = chr(64+$n);
            $price = 99 + ($n-1)*5;
            $list[] = [
                'name'         => $seriesName.' '.$letter.$n,
                'slug'         => 'men-casual-'.str_pad($n,2,'0',STR_PAD_LEFT),
                'category'     => 'men',
                'series'       => $seriesName,
                'badge'        => $n===3?'NEW':null,
                'badge_color'  => 'green',
                'price'        => $price,
                'original_price'=> null,
                'image'        => $this->imgMen(),
                'rating'       => round(3.8+($n%4)*0.1,1),
                'review_count' => 10+$n*5,
                'is_customizable'=>true,
                'in_stock'     => true,
                'stock_count'  => 40+$n,
                'description'  => 'Everyday leather jacket built for durability and comfort. Full-grain cowhide exterior with a soft quilted lining. Ideal for daily wear in any season.',
                'material'     => 'Full-Grain Cowhide Leather',
                'size'         => $n%3===0?'M':'L',
                'is_featured'  => false,
                'sort_order'   => 30+$n,
            ];
        }

        // ── WOMEN'S SERIES A (20 products) ────────────────────
        $womenNamesA = ['Chic Biker','Aviator Belle','Moto Elite','Quilted Runway','Classic Trench'];
        foreach (range(1,20) as $n) {
            $seriesName = $womenNamesA[($n-1)%5];
            $letter = chr(64+$n);
            $price = 109 + ($n-1)*5;
            $list[] = [
                'name'         => $seriesName.' '.$letter.$n,
                'slug'         => 'women-'.str_pad($n,2,'0',STR_PAD_LEFT),
                'category'     => 'women',
                'series'       => $seriesName,
                'badge'        => $n===2?'HOT':null,
                'badge_color'  => 'red',
                'price'        => $price,
                'original_price'=> null,
                'image'        => $this->imgWomen(),
                'rating'       => round(4.1+($n%3)*0.15,1),
                'review_count' => 30+$n*6,
                'is_customizable'=>true,
                'in_stock'     => true,
                'stock_count'  => 25,
                'description'  => 'Elegant women\'s leather jacket with a tailored silhouette and custom panel stitching. Choose your color, lining, and hardware finish.',
                'material'     => 'Soft Nappa Leather',
                'size'         => 'M',
                'is_featured'  => false,
                'sort_order'   => 55+$n,
            ];
        }

        // ── WOMEN'S SERIES B / PREMIUM (20 products) ──────────
        $womenNamesB = ['Signature Edition','Heritage Gold','Onyx Elite','Aurum','Limited Reserve'];
        foreach (range(1,20) as $n) {
            $seriesName = $womenNamesB[($n-1)%5];
            $letter = chr(64+$n);
            $price = 220 + ($n-1)*14;
            $list[] = [
                'name'         => $seriesName.' '.$letter.$n,
                'slug'         => 'women-premium-'.str_pad($n,2,'0',STR_PAD_LEFT),
                'category'     => 'women',
                'series'       => $seriesName,
                'badge'        => $n%4===0?'LIMITED':null,
                'badge_color'  => 'gold',
                'price'        => $price,
                'original_price'=> $n%4===0?round($price*1.2):null,
                'image'        => $this->imgWomen(),
                'rating'       => round(4.5+($n%2)*0.2,1),
                'review_count' => 80+$n*12,
                'is_customizable'=>false,
                'in_stock'     => $n<=15,
                'stock_count'  => max(0,15-$n),
                'description'  => 'The apex of our craftsmanship. Each jacket individually numbered and inspected by master leatherworkers. Collector-grade finish.',
                'material'     => 'Hand-Stitched Genuine Leather',
                'size'         => 'M',
                'is_featured'  => true,
                'sort_order'   => 80+$n,
            ];
        }

        // ── KIDS SERIES (20 products) ─────────────────────────
        $kidsNames = ['Junior Biker','Mini Bomber','Little Aviator','Tiny Trench','Kids Racer'];
        foreach (range(1,23) as $n) {
            $seriesName = $kidsNames[($n-1)%5];
            $letter = chr(64+$n);
            $price = 45 + ($n-1)*3;
            $list[] = [
                'name'         => $seriesName.' '.$letter.$n,
                'slug'         => 'kids-'.str_pad($n,2,'0',STR_PAD_LEFT),
                'category'     => 'kids',
                'series'       => $seriesName,
                'badge'        => null,
                'badge_color'  => 'green',
                'price'        => $price,
                'original_price'=> null,
                'image'        => $this->imgKids(),
                'rating'       => round(3.7+($n%5)*0.1,1),
                'review_count' => 8+$n*3,
                'is_customizable'=>true,
                'in_stock'     => true,
                'stock_count'  => 60,
                'description'  => 'Durable, lightweight leather jacket sized for kids. Soft interior lining, reinforced seams, and easy-care exterior for everyday adventures.',
                'material'     => 'Vegan Leather (PU)',
                'size'         => $n%2===0?'8-9':'6-7',
                'is_featured'  => false,
                'sort_order'   => 105+$n,
            ];
        }

        // ── MEN'S SPECIAL EDITION (2 products) ────────────────
        $list[] = [
            'name'         => 'Signature Biker A1',
            'slug'         => 'men-special-01',
            'category'     => 'men',
            'series'       => 'Signature Biker',
            'badge'        => null,
            'badge_color'  => 'gold',
            'price'        => 275,
            'original_price'=> null,
            'image'        => $this->imgMen(),
            'rating'       => 4.5,
            'review_count' => 12,
            'is_customizable'=>true,
            'in_stock'     => true,
            'stock_count'  => 40,
            'description'  => 'Limited-run leather jacket built for standout style and everyday comfort.',
            'material'     => 'Genuine Lambskin Leather',
            'size'         => 'L',
            'is_featured'  => false,
            'sort_order'   => 200,
        ];
        $list[] = [
            'name'         => 'Signature Biker B2',
            'slug'         => 'men-special-02',
            'category'     => 'men',
            'series'       => 'Signature Biker',
            'badge'        => null,
            'badge_color'  => 'gold',
            'price'        => 289,
            'original_price'=> null,
            'image'        => $this->imgMen(),
            'rating'       => 4.6,
            'review_count' => 14,
            'is_customizable'=>true,
            'in_stock'     => true,
            'stock_count'  => 35,
            'description'  => 'Limited-run leather jacket built for standout style and everyday comfort.',
            'material'     => 'Genuine Lambskin Leather',
            'size'         => 'XL',
            'is_featured'  => false,
            'sort_order'   => 201,
        ];

        // ── WOMEN'S SPECIAL EDITION (2 products) ──────────────
        $list[] = [
            'name'         => 'Runway Special A1',
            'slug'         => 'women-special-01',
            'category'     => 'women',
            'series'       => 'Runway Special',
            'badge'        => null,
            'badge_color'  => 'green',
            'price'        => 165,
            'original_price'=> null,
            'image'        => $this->imgWomen(),
            'rating'       => 4.2,
            'review_count' => 8,
            'is_customizable'=>true,
            'in_stock'     => true,
            'stock_count'  => 45,
            'description'  => 'Statement leather jacket with a flattering fit, made for every occasion.',
            'material'     => 'Soft Nappa Leather',
            'size'         => 'S',
            'is_featured'  => false,
            'sort_order'   => 202,
        ];
        $list[] = [
            'name'         => 'Runway Special B2',
            'slug'         => 'women-special-02',
            'category'     => 'women',
            'series'       => 'Runway Special',
            'badge'        => null,
            'badge_color'  => 'green',
            'price'        => 179,
            'original_price'=> null,
            'image'        => $this->imgWomen(),
            'rating'       => 4.3,
            'review_count' => 9,
            'is_customizable'=>true,
            'in_stock'     => true,
            'stock_count'  => 40,
            'description'  => 'Statement leather jacket with a flattering fit, made for every occasion.',
            'material'     => 'Soft Nappa Leather',
            'size'         => 'M',
            'is_featured'  => false,
            'sort_order'   => 203,
        ];

        // ── KIDS SPECIAL EDITION (2 products) ─────────────────
        $list[] = [
            'name'         => 'Mini Aviator A1',
            'slug'         => 'kids-special-01',
            'category'     => 'kids',
            'series'       => 'Mini Aviator',
            'badge'        => 'NEW',
            'badge_color'  => 'green',
            'price'        => 55,
            'original_price'=> null,
            'image'        => $this->imgKids(),
            'rating'       => 4.1,
            'review_count' => 6,
            'is_customizable'=>false,
            'in_stock'     => true,
            'stock_count'  => 80,
            'description'  => 'Fun, lightweight leather-style jacket sized perfectly for young kids.',
            'material'     => 'Vegan Leather (PU)',
            'size'         => '4-5',
            'is_featured'  => false,
            'sort_order'   => 204,
        ];
        $list[] = [
            'name'         => 'Mini Aviator B2',
            'slug'         => 'kids-special-02',
            'category'     => 'kids',
            'series'       => 'Mini Aviator',
            'badge'        => null,
            'badge_color'  => 'green',
            'price'        => 59,
            'original_price'=> null,
            'image'        => $this->imgKids(),
            'rating'       => 4.2,
            'review_count' => 7,
            'is_customizable'=>false,
            'in_stock'     => true,
            'stock_count'  => 75,
            'description'  => 'Fun, lightweight leather-style jacket sized perfectly for young kids.',
            'material'     => 'Vegan Leather (PU)',
            'size'         => '6-7',
            'is_featured'  => false,
            'sort_order'   => 205,
        ];

        return $list;
    }
}