<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{

    public function index()
    {

        $orders = Order::latest()->get();

        return view('admin.orders.index', compact('orders'));

    }

    public function edit($id)
    {

        $order = Order::findOrFail($id);

        return view('admin.orders.edit', compact('order'));

    }

    public function update(Request $request, $id)
    {

        $order = Order::findOrFail($id);

        $order->status = $request->status;

        $order->save();

        return redirect('/admin/orders');

    }

    public function destroy($id)
    {

        $order = Order::findOrFail($id);

        $order->delete();

        return redirect('/admin/orders');

    }

}