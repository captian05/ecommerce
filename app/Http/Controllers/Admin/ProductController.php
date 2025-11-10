<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth']);
    }

    protected function adminOnly()
    {
        if(!auth()->user() || !auth()->user()->isAdmin()){
            abort(403);
        }
    }

    public function index()
    {
        $this->adminOnly();
        $products = Product::orderBy('created_at','desc')->paginate(20);
        return view('admin.products.index', compact('products'));
    }

    public function create()
    {
        $this->adminOnly();
        return view('admin.products.create');
    }

    public function store(StoreProductRequest $request)
    {
        $this->adminOnly();
        Product::create($request->validated());
        return redirect()->route('admin.products.index')->with('success','Product created.');
    }

    public function edit(Product $product)
    {
        $this->adminOnly();
        return view('admin.products.edit', compact('product'));
    }

    public function update(UpdateProductRequest $request, Product $product)
    {
        $this->adminOnly();
        $product->update($request->validated());
        return redirect()->route('admin.products.index')->with('success','Product updated.');
    }

    public function destroy(Product $product)
    {
        $this->adminOnly();
        $product->delete();
        return back()->with('success','Product deleted.');
    }
}
