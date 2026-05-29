<?php

namespace App\Http\Controllers\user;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Product;

class OrderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $products = Product::all();

        return view('user.order', compact('products'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
         $request->validate([

            'customer_name' => 'required',
            'whatsapp' => 'required',
            'game_username' => 'required',
            'product_name' => 'required',
            'price' => 'required',

        ]);

        Order::create([

            'customer_name' => $request->customer_name,

            'whatsapp' => $request->whatsapp,

            'game_username' => $request->game_username,

            'product_name' => $request->product_name,

            'price' => $request->price,

            'notes' => $request->notes,

            'status' => 'Pending'

        ]);

        return redirect('/order')
            ->with('success', 'Order berhasil dikirim!');
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
