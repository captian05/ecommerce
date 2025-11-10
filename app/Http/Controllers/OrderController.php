<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Support\Facades\DB;
use App\Mail\OrderConfirmation;
use Illuminate\Support\Facades\Mail;

class OrderController extends Controller
{
    public function __construct(){ $this->middleware('auth'); }

    public function index()
    {
        $orders = auth()->user()->orders()->with('items.product')->orderBy('created_at','desc')->get();
        return view('orders.index', compact('orders'));
    }

    public function place(Request $request)
    {
        $user = auth()->user();

        $cartItems = $user->cartItems()->with('product')->get();
        if($cartItems->isEmpty()) return back()->withErrors('Cart is empty.');

        DB::beginTransaction();
        try {
            $total = 0;
            foreach($cartItems as $ci){
                if($ci->quantity > $ci->product->stock_quantity){
                    throw new \Exception("Not enough stock for {$ci->product->name}");
                }
                $total += $ci->quantity * $ci->product->price;
            }

            $order = Order::create([
                'user_id'=>$user->id,
                'total_price'=>$total,
                'status'=>'placed'
            ]);

            foreach($cartItems as $ci){
                OrderItem::create([
                    'order_id'=>$order->id,
                    'product_id'=>$ci->product->id,
                    'quantity'=>$ci->quantity,
                    'unit_price'=>$ci->product->price,
                    'total_price'=> $ci->quantity * $ci->product->price
                ]);

                // reduce product stock
                $ci->product->decrement('stock_quantity', $ci->quantity);
            }

            // clear cart
            $user->cartItems()->delete();

            DB::commit();

            // Send confirmation email
            Mail::to($user->email)->send(new OrderConfirmation($order->load('items.product')));

            return redirect()->route('orders.index')->with('success','Order placed.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors($e->getMessage());
        }
    }
}
