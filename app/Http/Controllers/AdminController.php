<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Testimonial;
use App\Models\Order;
use App\Models\User;

use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard()
    {

        $products = Product::count();

        $testimonials = Testimonial::count();

        $orders = Order::count();

        $users = User::count();

        return view('admin.dashboard', compact(
            'products',
            'testimonials',
            'orders',
            'users'
        ));

    }
}