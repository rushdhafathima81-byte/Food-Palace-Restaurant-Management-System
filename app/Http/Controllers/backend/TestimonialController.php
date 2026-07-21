<?php

namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
use App\Models\Testimonial;

use Illuminate\Http\Request;

class TestimonialController extends Controller
{
    // Show all Hero Sections
    public function testimonial_list()
    {
        $testimonial = Testimonial::all();

        return view('dashboard.testimonial.list', compact('testimonial'));
    }

    // Show create form
    public function testimonial_create()
    {
        return view('dashboard.testimonial.create');
    }

    
    public function testimonial_store(Request $request)
{
    //    dd($request->all());
    $request->validate([
        'customer_name' => 'required|string|max:255',
        'location' => 'required|string|max:255',
        'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        'review' => 'required|string',
        'rating' => 'required|integer|min:1|max:5',
        'status' => 'required',
    ]);

$imageName = null;

if ($request->hasFile('image')) {

    $imageName = time().'.'.$request->image->extension();

    $request->image->move(
        public_path('images'),
        $imageName
    );
}

Testimonial::create([

    'customer_name' => $request->customer_name,

    'location' => $request->location,

    'review' => $request->review,
    
    'rating' => $request->rating,

    'image' => $imageName,

    'status' => $request->status,

]);

    


    return redirect()
        ->route('testimonial.list')
        ->with('success','testimonial Section created successfully');
}
}
