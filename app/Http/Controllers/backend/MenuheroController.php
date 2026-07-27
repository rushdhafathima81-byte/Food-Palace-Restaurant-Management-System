<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Menuhero;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class MenuheroController extends Controller
{

    

    // Show all Hero Sections
    public function list()
    {
        $menuheros = Menuhero::all();

        return view('dashboard.menuhero.list', compact('menuheros'));
    }

    // Show create form
    public function create()
    {
        return view('dashboard.menuhero.create');
    }

    
    public function store(Request $request)
{
    //    dd($request->all());
    $request->validate([
        'sub_title' => 'required|string|max:255',
        'title_line_1' => 'required|string|max:255',
        'description' => 'required|string',        
        'menuhero_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        'status' => 'required',
    ]);

    $imageName = null;


        if($request->hasFile('menuhero_image'))
        {
            $imageName = time().'.'.$request->menuhero_image->extension();

            $request->menuhero_image->move(
                public_path('dumy/'),
                $imageName
            );
        }

        Menuhero::create([
        'sub_title' => $request->sub_title,
        'title_line_1' => $request->title_line_1,
        'description' => $request->description,
        'menuhero_image' => $imageName,
        'status' => $request->status,
        ]);

    

    return redirect()
        ->route('menuhero.list')
        ->with('success','Hero Section created successfully');
}



    public function edit($id)
    {
        $menuheros = Menuhero::findOrFail($id);

        return view('dashboard.menuhero.edit', compact('menuheros'));
    }

    public function update(Request $request, $id)
    {
        $menuheros = Menuhero::findOrFail($id);

        $request->validate([
            'sub_title' => 'required|string|max:255',
            'title_line_1' => 'required|string|max:255',
            'description' => 'required|string',
            
            'menuhero_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'status' => 'required'
        ]);

        if ($request->hasFile('menuhero_image')) {

            // Delete old image
            if ($menuheros->menuhero_image && File::exists(public_path('dumy/' . $menuheros->menuhero_image))) {
                File::delete(public_path('dumy/' . $menuheros->menuhero_image));
            }

            // Upload new image
            $imageName = time() . '.' . $request->menuhero_image->extension();

            $request->menuhero_image->move(
                public_path('dumy/'),
                $imageName
            );

            $menuheros->menuhero_image = $imageName;
        }
        // Update other fields
        $menuheros->sub_title = $request->sub_title;
        $menuheros->title_line_1 = $request->title_line_1;
        $menuheros->description = $request->description;
        
        $menuheros->status = $request->status;

        $menuheros->save();

        return redirect()
                ->route('menuhero.list')
                ->with('success', 'Menuhero updated successfully.');
    }

        public function destroy($id)
    {
        $menuheros = Menuhero::findOrFail($id);

        // Delete image
        
        if ($menuheros->menuhero_image && File::exists(public_path('dumy/' . $menuheros->menuhero_image))) {
            File::delete(public_path('dumy/' . $menuheros->menuhero_image));
        }

        // Delete record
        $menuheros->delete();

        return redirect()
                ->route('menuhero.list')
                ->with('success', 'Menuhero deleted successfully.');
    }
    

}
