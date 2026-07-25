<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\MenuHero;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class MenuheroController extends Controller
{

    

    // Show all Hero Sections
    public function menuhero_list()
    {
        $menuheros = MenuHero::all();

        return view('dashboard.menuhero.list', compact('menuheros'));
    }

    // Show create form
    public function menuhero_create()
    {
        return view('dashboard.menuhero.create');
    }

    
    public function menuhero_store(Request $request)
{
    //    dd($request->all());
    $request->validate([
        'sub_title' => 'required|string|max:255',
        'title_line_1' => 'required|string|max:255',
        'description' => 'required|string',
        'button_text' => 'nullable|string|max:255',
        'button_link' => 'nullable|string|max:255',
        'hero_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        'status' => 'required',
    ]);

$imageName = null;

if ($request->hasFile('hero_image')) {

    $imageName = time().'.'.$request->hero_image->extension();

    $request->hero_image->move(
        public_path('images'),
        $imageName
    );
}

    MenuHero::create([

        'sub_title' => $request->sub_title,

        'title_line_1' => $request->title_line_1,

        'description' => $request->description,

        'button_text' => $request->button_text,

        'button_link' => $request->button_link,
        

        'hero_image' => $imageName,

        'status' => $request->status,

    ]);

    // MenuHero::create([

    //     'sub_title' => $request->sub_title,

    //     'title_line_1' => $request->title_line_1,

    //     'description' => $request->description,

    //     'button_text' => $request->button_text,

    //     'button_link' => $request->button_link,

    //     'hero_image' => $imageName,

    //     'status' => $request->status,

    // ]);


    return redirect()
        ->route('menuhero.list')
        ->with('success','Hero Section created successfully');
}



 public function edit($id)
    {
        $MenuHero = MenuHero::findOrFail($id);

        return view('dashboard.menuhero.edit', compact('MenuHero'));
    }

    public function update(Request $request, $id)
    {
        $MenuHero = MenuHero::findOrFail($id);

        $request->validate([
            'sub_title' => 'required|string|max:255',
            'title_line_1' => 'required|string|max:255',
            'description' => 'required|string',
            'button_text' => 'nullable|string|max:255',
            'button_link' => 'nullable|string|max:255',
            'hero_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'status' => 'required'
        ]);

        // Check if a new image is uploaded
        if ($request->hasFile('image')) {

            // Delete old image
            if ($MenuHero->image && File::exists(public_path('images/' . $MenuHero->image))) {
                File::delete(public_path('images/' . $MenuHero->image));
            }

            // Upload new image
            $imageName = time() . '.' . $request->image->extension();

            $request->image->move(
                public_path('images/'),
                $imageName
            );

            $MenuHero->image = $imageName;
        }

        // Update other fields
        $MenuHero->sub_title = $request->sub_title;
        $MenuHero->title_line_1 = $request->title_line_1;
        $MenuHero->description = $request->description;
        $MenuHero->button_text = $request->button_text;
        $MenuHero->button_link = $request->button_link;
        $MenuHero->status = $request->status;

        $MenuHero->save();

        return redirect()
                ->route('menuhero.list')
                ->with('success', 'Menuhero updated successfully.');
    }

        public function destroy($id)
    {
        $MenuHero = MenuHero::findOrFail($id);

        // Delete image
        if ($MenuHero->image && File::exists(public_path('images/' . $MenuHero->image))) {
            File::delete(public_path('images/' . $MenuHero->image));
        }

        // Delete record
        $MenuHero->delete();

        return redirect()
                ->route('menuhero.list')
                ->with('success', 'Menuhero deleted successfully.');
    }
    

}
