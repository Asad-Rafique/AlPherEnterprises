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
        // Demo Customer
        $user = User::firstOrCreate(
            ['email' => 'customer@legacyleather.com'],
            [
                'name'     => 'Sana Khan',
                'password' => Hash::make('password123'),
            ]
        );

        // If the user already existed (e.g. from an earlier seed run with the
        // old hardcoded name), make sure the name stays in sync on re-seed.
        if ($user->name !== 'Sana Khan') {
            $user->update(['name' => 'Sana Khan']);
        }

        /*
        |--------------------------------------------------------------------------
        | Orders
        |--------------------------------------------------------------------------
        */

        GalleryOrder::where('user_id', $user->id)->delete();

        $order1 = GalleryOrder::create([
            'user_id'      => $user->id,
            'order_number' => 'LL-A9F2J',
            'session_id'   => 'legacy_session_1',
            'email'        => $user->email,
            'phone'        => '+92 300 0000000',
            'first_name'   => 'Sana',
            'last_name'    => 'Khan',
            'address'      => '45 Liberty Market',
            'city'         => 'Lahore',
            'state'        => 'Punjab',
            'zip'          => '54000',
            'subtotal'     => 899,
            'total'        => 899,
            'status'       => 'delivered',
            'created_at'   => '2026-05-28',
            'updated_at'   => '2026-05-28',
        ]);

        $order2 = GalleryOrder::create([
            'user_id'      => $user->id,
            'order_number' => 'LL-B7A63',
            'session_id'   => 'legacy_session_2',
            'email'        => $user->email,
            'phone'        => '+92 300 0000000',
            'first_name'   => 'Sana',
            'last_name'    => 'Khan',
            'address'      => '45 Liberty Market',
            'city'         => 'Lahore',
            'state'        => 'Punjab',
            'zip'          => '54000',
            'subtotal'     => 1799,
            'total'        => 1799,
            'status'       => 'in_production',
            'created_at'   => '2026-04-11',
            'updated_at'   => '2026-04-11',
        ]);

        $order3 = GalleryOrder::create([
            'user_id'      => $user->id,
            'order_number' => 'LL-C2X94',
            'session_id'   => 'legacy_session_3',
            'email'        => $user->email,
            'phone'        => '+92 300 0000000',
            'first_name'   => 'Sana',
            'last_name'    => 'Khan',
            'address'      => '45 Liberty Market',
            'city'         => 'Lahore',
            'state'        => 'Punjab',
            'zip'          => '54000',
            'subtotal'     => 649,
            'total'        => 649,
            'status'       => 'delivered',
            'created_at'   => '2026-02-02',
            'updated_at'   => '2026-02-02',
        ]);

        /*
        |--------------------------------------------------------------------------
        | Order Items
        |--------------------------------------------------------------------------
        */

        GalleryOrderItem::whereIn('gallery_order_id', [
            $order1->id,
            $order2->id,
            $order3->id
        ])->delete();

        $products = GalleryProduct::take(6)->get();

        if ($products->count() >= 6) {

            GalleryOrderItem::insert([

                [
                    'gallery_order_id'   => $order1->id,
                    'gallery_product_id' => $products[0]->id,
                    'product_name'       => $products[0]->name,
                    'quantity'           => 1,
                    'unit_price'         => $products[0]->price,
                    'created_at'         => now(),
                    'updated_at'         => now(),
                ],

                [
                    'gallery_order_id'   => $order2->id,
                    'gallery_product_id' => $products[1]->id,
                    'product_name'       => $products[1]->name,
                    'quantity'           => 2,
                    'unit_price'         => $products[1]->price,
                    'created_at'         => now(),
                    'updated_at'         => now(),
                ],

                [
                    'gallery_order_id'   => $order3->id,
                    'gallery_product_id' => $products[2]->id,
                    'product_name'       => $products[2]->name,
                    'quantity'           => 1,
                    'unit_price'         => $products[2]->price,
                    'created_at'         => now(),
                    'updated_at'         => now(),
                ],

            ]);
        }

        // ---------- PART 2 CONTINUES ----------
                /*
        |--------------------------------------------------------------------------
        | Saved Jacket Designs
        |--------------------------------------------------------------------------
        */

        SavedDesign::where('user_id', $user->id)->delete();

        SavedDesign::insert([

            [
                'user_id'     => $user->id,
                'name'        => 'Classic Black Biker',
                'image'       => '/images/jacket1.jpg',
                'design_data' => null,
                'created_at'  => now(),
                'updated_at'  => now(),
            ],

            [
                'user_id'     => $user->id,
                'name'        => 'Vintage Brown Rider',
                'image'       => '/images/jacket7.jpg',
                'design_data' => null,
                'created_at'  => now(),
                'updated_at'  => now(),
            ],

            [
                'user_id'     => $user->id,
                'name'        => 'Luxury Bomber',
                'image'       => '/images/jacket15.jpg',
                'design_data' => null,
                'created_at'  => now(),
                'updated_at'  => now(),
            ],

            [
                'user_id'     => $user->id,
                'name'        => 'Premium Suede Jacket',
                'image'       => '/images/jacket24.jpg',
                'design_data' => null,
                'created_at'  => now(),
                'updated_at'  => now(),
            ],

        ]);

        /*
        |--------------------------------------------------------------------------
        | Wishlist
        |--------------------------------------------------------------------------
        */

        WishlistItem::where('user_id', $user->id)->delete();

        if ($products->count() >= 4) {

            foreach ($products->slice(2, 4) as $product) {

                WishlistItem::create([
                    'user_id'            => $user->id,
                    'gallery_product_id' => $product->id,
                ]);

            }

        }

        $this->command->info(
            '✅ Legacy Leather Dashboard Demo Seeded Successfully for: '
            . $user->email .
            ' (Password: password123)'
        );
    }
}