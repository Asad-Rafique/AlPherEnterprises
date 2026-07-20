<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\GalleryOrder;
use App\Models\GalleryOrderItem;
use App\Models\SavedDesign;
use App\Models\WishlistItem;
use App\Models\GalleryProduct;
use Illuminate\Support\Facades\Hash;

class DashboardDemoSeeder extends Seeder
{
    public function run(): void
    {
        // Test user bana rahe hain (ya existing use karenge)
        $user = User::firstOrCreate(
            ['email' => 'ahmed@example.com'],
            [
                'name' => 'Ahmed Raza',
                'password' => Hash::make('password123'),
            ]
        );

        // ── ORDERS ──────────────────────────────
        GalleryOrder::where('user_id', $user->id)->delete();

        $order1 = GalleryOrder::create([
            'user_id'      => $user->id,
            'order_number' => 'KC-A9F2J',
            'session_id'   => 'demo_session_1',
            'email'        => $user->email,
            'phone'        => '+92 300 0000000',
            'first_name'   => 'Ahmed',
            'last_name'    => 'Raza',
            'address'      => '123 Athlete St',
            'city'         => 'Lahore',
            'state'        => 'Punjab',
            'zip'          => '54000',
            'subtotal'     => 318,
            'total'        => 318,
            'status'       => 'delivered',
            'created_at'   => '2026-05-28',
            'updated_at'   => '2026-05-28',
        ]);

        $order2 = GalleryOrder::create([
            'user_id'      => $user->id,
            'order_number' => 'KC-B7A63',
            'session_id'   => 'demo_session_2',
            'email'        => $user->email,
            'phone'        => '+92 300 0000000',
            'first_name'   => 'Ahmed',
            'last_name'    => 'Raza',
            'address'      => '123 Athlete St',
            'city'         => 'Lahore',
            'state'        => 'Punjab',
            'zip'          => '54000',
            'subtotal'     => 1240,
            'total'        => 1240,
            'status'       => 'in_production',
            'created_at'   => '2026-04-11',
            'updated_at'   => '2026-04-11',
        ]);

        $order3 = GalleryOrder::create([
            'user_id'      => $user->id,
            'order_number' => 'KC-A2X94',
            'session_id'   => 'demo_session_3',
            'email'        => $user->email,
            'phone'        => '+92 300 0000000',
            'first_name'   => 'Ahmed',
            'last_name'    => 'Raza',
            'address'      => '123 Athlete St',
            'city'         => 'Lahore',
            'state'        => 'Punjab',
            'zip'          => '54000',
            'subtotal'     => 79,
            'total'        => 79,
            'status'       => 'delivered',
            'created_at'   => '2026-02-02',
            'updated_at'   => '2026-02-02',
        ]);

        // Pehle 3 products lete hain order items ke liye
        $products = GalleryProduct::take(6)->get();

        if ($products->count() >= 6) {
            GalleryOrderItem::insert([
                ['gallery_order_id'=>$order1->id,'gallery_product_id'=>$products[0]->id,'product_name'=>$products[0]->name,'quantity'=>4,'unit_price'=>$products[0]->price,'created_at'=>now(),'updated_at'=>now()],
                ['gallery_order_id'=>$order2->id,'gallery_product_id'=>$products[1]->id,'product_name'=>$products[1]->name,'quantity'=>12,'unit_price'=>$products[1]->price,'created_at'=>now(),'updated_at'=>now()],
                ['gallery_order_id'=>$order3->id,'gallery_product_id'=>$products[2]->id,'product_name'=>$products[2]->name,'quantity'=>1,'unit_price'=>$products[2]->price,'created_at'=>now(),'updated_at'=>now()],
            ]);
        }

        // ── SAVED DESIGNS ───────────────────────
        SavedDesign::where('user_id', $user->id)->delete();
        SavedDesign::insert([
            ['user_id'=>$user->id,'name'=>'Blue Storm','image'=>'/images/b02.jpg','design_data'=>null,'created_at'=>now(),'updated_at'=>now()],
            ['user_id'=>$user->id,'name'=>'Fire Edition','image'=>'/images/b09.jpg','design_data'=>null,'created_at'=>now(),'updated_at'=>now()],
            ['user_id'=>$user->id,'name'=>'Onyx Black','image'=>'/images/b13.jpg','design_data'=>null,'created_at'=>now(),'updated_at'=>now()],
            ['user_id'=>$user->id,'name'=>'Gold Signature','image'=>'/images/b14.jpg','design_data'=>null,'created_at'=>now(),'updated_at'=>now()],
        ]);

        // ── WISHLIST ─────────────────────────────
        WishlistItem::where('user_id', $user->id)->delete();
        if ($products->count() >= 4) {
            foreach ($products->slice(2, 4) as $p) {
                WishlistItem::create([
                    'user_id' => $user->id,
                    'gallery_product_id' => $p->id,
                ]);
            }
        }

        $this->command->info('✅ Dashboard demo data seeded for ' . $user->email . ' (password: password123)');
    }
}