<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Services;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;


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

public function edit($id)
    {
        $servicesections = Services::findOrFail($id);

        return view('dashboard.services.edit', compact('servicesections'));
    }

    public function update(Request $request, $id)
    {
        $servicesections = Services::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string|max:255',
            'service_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'status' => 'required'
        ]);

        // Check if a new image is uploaded
        if ($request->hasFile('service_image')) {

            // Delete old image
            if ($servicesections->service_image && File::exists(public_path('images/' . $servicesections->service_image))) {
                File::delete(public_path('images/' . $servicesections->service_image));
            }

            // Upload new image
            $imageName = time() . '.' . $request->service_image->extension();

            $request->image->move(
                public_path('images/'),
                $imageName
            );

            $servicesections->service_image = $imageName;
        }

        // Update other fields
        $servicesections->name = $request->name;
        $servicesections->description = $request->description;
        $servicesections->status = $request->status;

        $servicesections->save();

        return redirect()
                ->route('services.list')
                ->with('success', 'Services updated successfully.');
    }

        public function destroy($id)
    {
        $servicesections = Services::findOrFail($id);

        // Delete image
        if ($servicesections->service_image && File::exists(public_path('images/' . $servicesections->service_image))) {
            File::delete(public_path('images/' . $servicesections->service_image));
        }

        // Delete record
        $servicesections->delete();

        return redirect()
                ->route('services.list')
                ->with('success', 'Services deleted successfully.');
    }
    



}
