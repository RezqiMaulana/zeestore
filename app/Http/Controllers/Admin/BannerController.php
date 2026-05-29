<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BannerController extends Controller
{

    public function index()
    {

        $banners = Banner::latest()->get();

        return view('admin.banners.index', compact('banners'));

    }

    public function create()
    {

        return view('admin.banners.create');

    }

    public function store(Request $request)
    {

        $request->validate([

            'title' => 'required',
            'subtitle' => 'required',
            'button_text' => 'required',
            'image' => 'required|image'

        ]);

        $image = $request->file('image')->store('banners', 'public');

        Banner::create([

            'title' => $request->title,
            'subtitle' => $request->subtitle,
            'button_text' => $request->button_text,
            'image' => $image

        ]);

        return redirect('/admin/banners');

    }

    public function edit($id)
    {

        $banner = Banner::findOrFail($id);

        return view('admin.banners.edit', compact('banner'));

    }

    public function update(Request $request, $id)
    {

        $banner = Banner::findOrFail($id);

        $request->validate([

            'title' => 'required',
            'subtitle' => 'required',
            'button_text' => 'required'

        ]);

        if($request->hasFile('image')){

            Storage::disk('public')->delete($banner->image);

            $image = $request->file('image')->store('banners', 'public');

            $banner->image = $image;

        }

        $banner->title = $request->title;
        $banner->subtitle = $request->subtitle;
        $banner->button_text = $request->button_text;

        $banner->save();

        return redirect('/admin/banners');

    }

    public function destroy($id)
    {

        $banner = Banner::findOrFail($id);

        Storage::disk('public')->delete($banner->image);

        $banner->delete();

        return redirect('/admin/banners');

    }

}