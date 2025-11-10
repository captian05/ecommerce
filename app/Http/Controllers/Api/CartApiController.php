<?php
namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\CartItem;
use App\Models\Product;

class CartApiController extends Controller
{
    public function add(Request $request)
    {
        $request->validate(['product_id'=>'required|exists:products,id','quantity'=>'required|integer|min:1']);
        $product = Product::findOrFail($request->product_id);
        if($product->stock_quantity < $request->quantity){
            return response()->json(['error'=>'Not enough stock'],422);
        }
        $cart = CartItem::updateOrCreate(
            ['user_id'=>$request->user()->id,'product_id'=>$product->id],
            ['quantity' => \DB::raw("LEAST({$product->stock_quantity}, COALESCE(quantity,0) + {$request->quantity})")]
        );
        return response()->json($cart);
    }

    public function remove(Request $request)
    {
        $request->validate(['product_id'=>'required|exists:products,id']);
        $item = CartItem::where('user_id',$request->user()->id)->where('product_id',$request->product_id)->first();
        if($item) $item->delete();
        return response()->json(['status'=>'removed']);
    }
}
