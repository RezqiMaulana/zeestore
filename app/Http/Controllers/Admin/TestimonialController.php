<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Testimonial;
use Illuminate\Support\Facades\Storage;

class TestimonialController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
         $testimonials = Testimonial::latest()->get();

        return view('admin.testimonials.index', compact('testimonials'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
         return view('admin.testimonials.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
         $request->validate([

            'name' => 'required',
            'message' => 'required',
            'image' => 'required|image'

        ]);

        $image = $request->file('image')->store('testimonials', 'public');

        Testimonial::create([

            'name' => $request->name,
            'message' => $request->message,
            'image' => $image

        ]);

        return redirect('/admin/testimonials');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
          $testimonial = Testimonial::findOrFail($id);

        return view('admin.testimonials.edit', compact('testimonial'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $testimonial = Testimonial::findOrFail($id);

        $request->validate([

            'name' => 'required',
            'message' => 'required'

        ]);

        if($request->hasFile('image')){

            Storage::disk('public')->delete($testimonial->image);

            $image = $request->file('image')->store('testimonials', 'public');

            $testimonial->image = $image;

        }

        $testimonial->name = $request->name;
        $testimonial->message = $request->message;

        $testimonial->save();

        return redirect('/admin/testimonials');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
         $testimonial = Testimonial::findOrFail($id);

        Storage::disk('public')->delete($testimonial->image);

        $testimonial->delete();

        return redirect('/admin/testimonials');

    }
}
