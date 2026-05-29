<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Testimonial;
use App\Models\Banner;

class HomeController extends Controller
{
     public function index()
    {
        $products = Product::latest()->get();

        $testimonials = Testimonial::latest()->get();

        $banner = Banner::latest()->first();

        return view('user.home', compact(

            'products',
            'testimonials',
            'banner'

        ));
    }
}
