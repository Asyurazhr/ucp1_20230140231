<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $products = Product::with('category')->get();

        return view('product.index', compact('products'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Category::all();

        return view('product.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([

            'name' => 'required|min:3',

            'price' => 'required|numeric',

            'qty' => 'required|integer',

            'category_id' => 'required'

        ]);

        Product::create([

            'name' => $request->name,

            'qty' => $request->qty,

            'price' => $request->price,

            'category_id' => $request->category_id,

            'user_id' => Auth::id()

        ]);

        return redirect('/product');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Product $product)
    {
        $categories = Category::all();

        return view('product.edit', compact('product', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Product $product)
    {
        $request->validate([

            'name' => 'required|min:3',

            'price' => 'required|numeric',

            'qty' => 'required|integer',

            'category_id' => 'required'

        ]);

        $product->update([

            'name' => $request->name,

            'qty' => $request->qty,

            'price' => $request->price,

            'category_id' => $request->category_id,

        ]);

        return redirect('/product');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $product)
    {
        $product->delete();

        return redirect('/product');
    }
}