<?php
namespace App\Http\Controllers\Manager;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;

class ProductController extends Controller

//getting products from product model then send it to the manager dashboard file.
{
    public function index()
    {
        $products = Product::latest()->paginate(10);
        return view('manager.products.index', compact('products'));
    }

    //it will show products on manager dashboard


    public function show($id)
    {
        $product = Product::with('testings')->findOrFail($id);
        return view('manager.products.show', compact('product'));
    }

  

}
