<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use App\Models\Product;
use App\Jobs\SendOrderNotification;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class OrderController extends Controller
{
    use AuthorizesRequests;
    public function store(Request $req)
    {
        $this->authorize('create', Order::class);
        $req->validate(['items' => 'required|array|min:1', 'items.*.product_id' => 'required|exists:products,id', 'items.*.quantity' => 'required|integer|min:1']);
        DB::beginTransaction();
        try {
            $ref = 'ORD-' . Str::upper(Str::random(10));
            $total = 0;
            $order = Order::create(['reference' => $ref, 'customer_id' => $req->user()->id, 'total' => 0]);
            foreach ($req->input('items') as $item) {
                $product = Product::lockForUpdate()->findOrFail($item['product_id']);
                if ($product->stock < $item['quantity']) throw new \Exception("Out of stock for {$product->id}");
                $line = $item['quantity'] * $product->price;
                $total += $line;
                $product->decrement('stock', $item['quantity']);
                $order->items()->create(['product_id' => $product->id, 'quantity' => $item['quantity'], 'price' => $product->price]);
            }
            $order->update(['total' => $total]);
            DB::commit();
            // dispatch job to send email/notification
            SendOrderNotification::dispatch($order)->onQueue('notifications');
            return response($order->load('items'), 201);
        } catch (\Exception $e) {
            DB::rollBack();
            return response(['error' => $e->getMessage()], 422);
        }
    }
}
