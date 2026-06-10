<?php

namespace Database\Seeders;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\User;
use App\Models\Product;
use Illuminate\Database\Seeder;

class OrderSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get demo user
        $user = User::where('email', 'user@ecommerce.com')->first();
        if (!$user) {
            return;
        }

        // Get some products
        $products = Product::limit(5)->get();
        if ($products->isEmpty()) {
            return;
        }

        // Create sample orders
        $statuses = ['pending', 'confirmed', 'shipped', 'delivered', 'cancelled'];
        
        foreach ($statuses as $status) {
            $totalAmount = 0;
            $items = [];

            // Create 2-3 items per order
            $itemCount = rand(2, 3);
            for ($i = 0; $i < $itemCount; $i++) {
                $product = $products->random();
                $quantity = rand(1, 3);
                $subtotal = $product->price * $quantity;
                $totalAmount += $subtotal;

                $items[] = [
                    'product_id' => $product->id,
                    'quantity' => $quantity,
                    'unit_price' => $product->price,
                    'subtotal' => $subtotal,
                ];
            }

            $discountAmount = $status === 'delivered' ? 500000 : 0;
            $shippingCost = 25000;
            $finalAmount = $totalAmount - $discountAmount + $shippingCost;

            // Create order
            $order = Order::create([
                'user_id' => $user->id,
                'order_number' => 'ORD-' . date('YmdHis') . '-' . rand(1000, 9999),
                'status' => $status,
                'total_amount' => $totalAmount,
                'discount_amount' => $discountAmount,
                'shipping_cost' => $shippingCost,
                'final_amount' => $finalAmount,
                'shipping_address' => 'Jl. Sudirman No. 123, Jakarta Pusat, DKI Jakarta 12345',
                'phone_number' => '08123456789',
                'notes' => "Sample order dengan status $status",
                'ordered_at' => now()->subDays(rand(0, 10)),
                'shipped_at' => in_array($status, ['shipped', 'delivered']) ? now()->subDays(rand(0, 5)) : null,
                'delivered_at' => $status === 'delivered' ? now() : null,
            ]);

            // Create order items
            foreach ($items as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    ...$item,
                ]);
            }
        }

        // Create additional order for currently logged-in user
        for ($i = 0; $i < 2; $i++) {
            $totalAmount = 0;
            $items = [];

            $itemCount = rand(1, 2);
            for ($j = 0; $j < $itemCount; $j++) {
                $product = $products->random();
                $quantity = rand(1, 2);
                $subtotal = $product->price * $quantity;
                $totalAmount += $subtotal;

                $items[] = [
                    'product_id' => $product->id,
                    'quantity' => $quantity,
                    'unit_price' => $product->price,
                    'subtotal' => $subtotal,
                ];
            }

            $finalAmount = $totalAmount + 25000;

            $order = Order::create([
                'user_id' => $user->id,
                'order_number' => 'ORD-' . date('YmdHis') . '-' . rand(1000, 9999),
                'status' => 'pending',
                'total_amount' => $totalAmount,
                'discount_amount' => 0,
                'shipping_cost' => 25000,
                'final_amount' => $finalAmount,
                'shipping_address' => 'Jl. Gatot Subroto No. 456, Jakarta Selatan',
                'phone_number' => '08198765432',
                'notes' => 'Pesanan tambahan untuk testing',
                'ordered_at' => now(),
            ]);

            foreach ($items as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    ...$item,
                ]);
            }
        }
    }
}
