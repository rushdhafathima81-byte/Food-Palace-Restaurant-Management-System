<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Services;
use Illuminate\Http\Request;

class ServicesController extends Controller
{
    //  public function Services_list()
    // {
    //     $servicesections = Services::all();

    //     return view('dashboard.Services.list', compact('servicesections'));
    // }
     public function Services_list()
    {
        $servicesections = Services::all();

        return view('dashboard.Services.list', compact('servicesections'));
    }

    // Show create form
    public function Services_create()
    {
        return view('dashboard.Services.create');
    }

    
    public function Services_store(Request $request)
{
    //    dd($request->all());
    $request->validate([
        'name' => 'required|string|max:255',
        'description' => 'required|string|max:255',
        
        'service_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        'status' => 'required',
    ]);

$imageName = null;

if ($request->hasFile('Service_image')) {

    $imageName = time().'.'.$request->service_image->extension();

    $request->image->move(
        public_path('images'),
        $imageName
    );
}

Services::create([

    'name' => $request->name,

    

    'description' => $request->description,

    
    'service_image' => $imageName,


    'status' => $request->status,

]);

    


    return redirect()
        ->route('services.list')
        ->with('success','Servises Section created successfully');
}

}
