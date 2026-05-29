<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\Product;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $products = Product::latest()->get();

        return view('admin.products.index', compact('products'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
         return view('admin.products.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
{
    $request->validate([
        'image' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048'
    ]);

    $image = $request->file('image')->store('products', 'public');

    Product::create([
        'name' => $request->name,
        'image' => $image,
        'price' => $request->price,
        'description' => $request->description,
        'category' => $request->category,
    ]);

    return redirect('/admin/products');
}

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        return view('admin.products.edit', compact('product'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Product $product)
    {
         return view('admin.products.edit', compact('product'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request,  Product $product)
    {
          if($request->hasFile('image')){

            $image = $request->file('image')->store('products', 'public');

            $product->image = $image;
        }

        $product->update([

            'name' => $request->name,

            'price' => $request->price,

            'description' => $request->description,

            'category' => $request->category,

        ]);

        $product->save();

        return redirect('/admin/products');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy( Product $product)
    {
        $product->delete();

        return back();
    }
}
