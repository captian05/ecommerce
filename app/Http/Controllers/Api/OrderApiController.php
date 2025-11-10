<?php
namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\CartItem;
use App\Models\Order;
use App\Models\OrderItem;
use App\Mail\OrderConfirmation;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\DB;

class OrderApiController extends Controller
{
    public function index(Request $request)
    {
        $orders = $request->user()->orders()->with('items.product')->get();
        return response()->json($orders);
    }

    public function place(Request $request)
    {
        $user = $request->user();
        $cartItems = $user->cartItems()->with('product')->get();
        if($cartItems->isEmpty()) return response()->json(['error'=>'Cart is empty'],422);

        DB::beginTransaction();
        try {
            $total = 0;
            foreach($cartItems as $ci){
                if($ci->quantity > $ci->product->stock_quantity){
                    throw new \Exception("Not enough stock for {$ci->product->name}");
                }
                $total += $ci->quantity * $ci->product->price;
            }

            $order = Order::create(['user_id'=>$user->id,'total_price'=>$total,'status'=>'placed']);

            foreach($cartItems as $ci){
                OrderItem::create([
                    'order_id'=>$order->id,'product_id'=>$ci->product->id,
                    'quantity'=>$ci->quantity,'unit_price'=>$ci->product->price,
                    'total_price'=>$ci->quantity * $ci->product->price
                ]);
                $ci->product->decrement('stock_quantity', $ci->quantity);
            }

            $user->cartItems()->delete();

            DB::commit();

            Mail::to($user->email)->send(new OrderConfirmation($order->load('items.product')));

            return response()->json(['order'=>$order->load('items.product')]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error'=>$e->getMessage()],422);
        }
    }
}
