<?php

namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
use App\Models\Testimonial;
use Illuminate\Support\Facades\File;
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

public function edit($id)
    {
        $testimonial = Testimonial::findOrFail($id);

        return view('dashboard.testimonial.edit', compact('testimonial'));
    }

    public function update(Request $request, $id)
    {
        $testimonial = Testimonial::findOrFail($id);

        $request->validate([
            'customer_name' => 'required|string|max:255',
            'location' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'review' => 'required|string',
            'rating' => 'required|integer|min:1|max:5',
            'status' => 'required'
        ]);

        // Check if a new image is uploaded
        if ($request->hasFile('image')) {

            // Delete old image
            if ($testimonial->image && File::exists(public_path('images/' . $testimonial->image))) {
                File::delete(public_path('images/' . $testimonial->image));
            }

            // Upload new image
            $imageName = time() . '.' . $request->image->extension();

            $request->image->move(
                public_path('images/'),
                $imageName
            );

            $testimonial->image = $imageName;
        }

        // Update other fields
        $testimonial->customer_name = $request->customer_name;
        $testimonial->location = $request->location;
        $testimonial->description = $request->description;
        $testimonial->review = $request->review;
        $testimonial->rating = $request->rating;
        $testimonial->status = $request->status;

        $testimonial->save();

        return redirect()
                ->route('testimonial.list')
                ->with('success', 'testimonial updated successfully.');
    }

        public function destroy($id)
    {
        $testimonial = Testimonial::findOrFail($id);

        // Delete image
        if ($testimonial->image && File::exists(public_path('images/' . $testimonial->image))) {
            File::delete(public_path('images/' . $testimonial->image));
        }

        // Delete record
        $testimonial->delete();

        return redirect()
                ->route('testimonial.list')
                ->with('success', 'Testimonial deleted successfully.');
    }
    
}
