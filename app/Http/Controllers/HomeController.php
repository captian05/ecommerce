<?php
namespace App\Http\Controllers;
use App\Models\Product;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function products(Request $request)
    {
        $q = Product::query();
        if($request->has('min_price')) $q->where('price','>=', (float)$request->min_price);
        if($request->has('max_price')) $q->where('price','<=', (float)$request->max_price);
        if($request->has('in_stock')) $q->where('stock_quantity','>',0);
        $products = $q->paginate(12);
        return view('products.index', compact('products'));
    }
}
