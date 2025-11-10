<?php
namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductApiController extends Controller
{
    public function index(Request $request)
    {
        $q = Product::query();

        // filters
        if($request->has('min_price')) $q->where('price','>=',(float)$request->min_price);
        if($request->has('max_price')) $q->where('price','<=',(float)$request->max_price);
        if($request->has('in_stock') && $request->in_stock == '1') $q->where('stock_quantity','>',0);

        $products = $q->paginate(12);

        return response()->json($products);
    }
}
