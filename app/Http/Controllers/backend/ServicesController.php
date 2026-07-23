<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Services;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class ServicesController extends Controller
{
    // List all services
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

    // Store new service
    public function Services_store(Request $request)
    {
        $request->validate([
            'name'          => 'required|string|max:255',
            'description'   => 'required|string|max:255',
            'service_image' => 'required|image|mimes:jpg,jpeg,png,webp|max:5120',
            'status'        => 'required',
        ]);

        $imageName = null;

        if ($request->hasFile('service_image')) {
            // file object எடுக்க
            $file = $request->file('service_image');

            // unique file name
            $imageName = time() . '.' . $file->extension();

            // public/images folder-க்கு move பண்ணு
            $file->move(public_path('images'), $imageName);  // [web:10][web:18]
        }

        Services::create([
            'name'          => $request->name,
            'description'   => $request->description,
            'service_image' => $imageName,
            'status'        => $request->status,
        ]);

        return redirect()
            ->route('services.list')
            ->with('success', 'Services Section created successfully');
    }

    // Edit form
    public function edit($id)
    {
        $servicesections = Services::findOrFail($id);

        return view('dashboard.Services.edit', compact('servicesections'));
    }

    // Update existing service
    public function update(Request $request, $id)
    {
        $servicesections = Services::findOrFail($id);

        $request->validate([
            'name'          => 'required|string|max:255',
            'description'   => 'required|string|max:255',
            // image optional for update
            'service_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
            'status'        => 'required',
        ]);

        // புதிய image upload பண்ணினா மட்டும்
        if ($request->hasFile('service_image')) {

            // பழைய image இருந்தா delete பண்ணு
            if (
                $servicesections->service_image &&
                File::exists(public_path('images/' . $servicesections->service_image))
            ) {
                File::delete(public_path('images/' . $servicesections->service_image));
            }

            $file = $request->file('service_image');
            $imageName = time() . '.' . $file->extension();

            $file->move(public_path('images'), $imageName);  // [web:10][web:18]

            // model-ல same column name use பண்ணணும்
            $servicesections->service_image = $imageName;
        }

        // மற்ற fields update
        $servicesections->name        = $request->name;
        $servicesections->description = $request->description;
        $servicesections->status      = $request->status;

        $servicesections->save();

        return redirect()
            ->route('services.list')
            ->with('success', 'Services updated successfully.');
    }

    // Delete service
    public function destroy($id)
    {
        $servicesections = Services::findOrFail($id);

        // image delete
        if (
            $servicesections->service_image &&
            File::exists(public_path('images/' . $servicesections->service_image))
        ) {
            File::delete(public_path('images/' . $servicesections->service_image));
        }

        // record delete
        $servicesections->delete();

        return redirect()
            ->route('services.list')
            ->with('success', 'Services deleted successfully.');
    }
}