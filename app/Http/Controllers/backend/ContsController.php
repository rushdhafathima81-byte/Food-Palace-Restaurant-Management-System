<?php

namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ContactPage;

class ContsController extends Controller
{
   
   public function contact_list()
    {
        $contactlist = ContactPage::all();

        return view('dashboard.contact.list', compact('contactlist'));
    }
// public function contact_list()
//     {
        
//         return view ('dashboard.contact.list');
//     }  

    // Show create form
    public function  contact_create()
    {
        return view('dashboard.contact.create');
    }

    
//     public function about_store(Request $request)
// {
//     //    dd($request->all());
//     $request->validate([
//         'name1' => 'required|string|max:255',
//         'name2' => 'required|string|max:255',
//         'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
//         'description' => 'required|string',
        
//         'status' => 'required',
//     ]);

//     $imageName = null;

//     if ($request->hasFile('image')) {
//     $imageName = time().'.'.$request->image->extension();

    
//         $request->image->move(
//             public_path('images'),
//             $imageName
//         );
//     }

//     AboutPage::create([

//         'name1' => $request->name1,

//         'name2' => $request->name2,

//         'image' => $imageName,

//         'description' => $request->description,

        

    

//         'status' => $request->status,

//     ]);


//     return redirect()
//         ->route('about.list')
//         ->with('success','About Page created successfully');
// }

//  public function edit($id)
//     {
//         $aboutitems = Aboutpage::findOrFail($id);

//         return view('dashboard.about.edit', compact('aboutitems'));
//     }

//     public function update(Request $request, $id)
//     {
//         $aboutitems = AboutPage::findOrFail($id);

//         $request->validate([
//             'name1' => 'required|string|max:255',
//             'name2' => 'required|string|max:255',
//             'description' => 'nullable|string',
//             'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
//             'status' => 'required'
//         ]);

//         // Check if a new image is uploaded
//         if ($request->hasFile('image')) {

//             // Delete old image
//             if ($aboutitems->image && File::exists(public_path('images/' . $aboutitems->image))) {
//                 File::delete(public_path('images/' . $aboutitems->image));
//             }

//             // Upload new image
//             $imageName = time() . '.' . $request->image->extension();

//             $request->image->move(
//                 public_path('images/'),
//                 $imageName
//             );

//             $aboutitems->image = $imageName;
//         }

//         // Update other fields
//         $aboutitems->name1 = $request->name1;
//          $aboutitems->name2 = $request->name2;
//         $aboutitems->description = $request->description;
//         $aboutitems->status = $request->status;

//         $aboutitems->save();

//         return redirect()
//                 ->route('about.list')
//                 ->with('success', 'AboutPage updated successfully.');
//     }

//         public function destroy($id)
//     {
//         $aboutitems = AboutPage::findOrFail($id);

//         // Delete image
//         if ($aboutitems->image && File::exists(public_path('images/' . $aboutitems->image))) {
//             File::delete(public_path('images/' . $aboutitems->image));
//         }

//         // Delete record
//         $aboutitems->delete();

//         return redirect()
//                 ->route('about.list')
//                 ->with('success', 'About deleted successfully.');
//     }
}
