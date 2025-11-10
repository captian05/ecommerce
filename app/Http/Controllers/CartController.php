<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\CartItem;
use App\Models\Product;

class CartController extends Controller
{
    public function __construct(){ $this->middleware('auth'); }

    public function index()
    {
        $items = auth()->user()->cartItems()->with('product')->get();
        return view('cart.index', compact('items'));
    }

    public function add(Request $request)
    {
        $request->validate([
            'product_id'=>'required|exists:products,id',
            'quantity'=>'required|integer|min:1'
        ]);

        $product = Product::findOrFail($request->product_id);
        if($product->stock_quantity < $request->quantity){
            return back()->withErrors('Not enough stock.');
        }

        $cart = CartItem::updateOrCreate(
            ['user_id'=>auth()->id(),'product_id'=>$product->id],
            ['quantity' => \DB::raw("LEAST({$product->stock_quantity}, COALESCE(quantity,0) + {$request->quantity})")]
        );

        return back()->with('success','Added to cart.');
    }

    public function update(Request $request, CartItem $cartItem)
    {
        if($cartItem->user_id !== auth()->id()) abort(403);
        $request->validate(['quantity'=>'required|integer|min:1']);
        $product = $cartItem->product;
        if($request->quantity > $product->stock_quantity){
            return back()->withErrors('Quantity exceeds stock.');
        }
        $cartItem->update(['quantity'=>$request->quantity]);
        return back()->with('success','Cart updated.');
    }

    public function remove(CartItem $cartItem)
    {
        $this->authorize('delete',$cartItem);
        $cartItem->delete();
        return back()->with('success','Removed.');
    }
}
