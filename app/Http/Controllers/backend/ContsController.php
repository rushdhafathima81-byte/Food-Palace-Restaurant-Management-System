<?php

namespace App\Http\Controllers\backend;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ContactPage;
use Illuminate\Support\Facades\File;

class ContsController extends Controller
{
   
   public function contact_list()
    {
        $contactlist = ContactPage::all();

        return view('dashboard.contact.list', compact('contactlist'));
    }

    // Show create form
    public function  contact_create()
    {
        return view('dashboard.contact.create');
    }

    
    public function contact_store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'contact_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
            'location' => 'required|string|max:255',
            'street' => 'required|string|max:255',
            'call' => 'required|string|max:255',
            'mobilenum' => 'required|string|max:255',
            'email' => 'required|string|max:255',
            'eadrress' => 'required|string|max:255',
            'working_hours' => 'nullable|string',
        ]);

        $imageName = null;

        if ($request->hasFile('contact_image')) {
        $imageName = time().'.'.$request->contact_image->extension();

        
            $request->contact_image->move(
                public_path('images'),
                $imageName
            );
        }
        ContactPage::create([
                'title' => $request->title,
                'description' => $request->description,
                'contact_image' => $imageName,
                'location' => $request->location,
                'street' => $request->street,
                'call' => $request->call,
                'mobilenum' => $request->mobilenum,
                'email' => $request->email,
                'eadrress' => $request->eadrress,
                'working_hours' => $request->working_hours,
                'status' => $request->status,
        ]);
        return redirect()
            ->route('contact.list')
            ->with('success','Contact Page created successfully');
    }

    public function edit($id)
        {
            $contactlist = Contactpage::findOrFail($id);

            return view('dashboard.contact.edit', compact('contactlist'));
        }

    public function update(Request $request, $id)
    {
        $contactlist = ContactPage::findOrFail($id);

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'contact_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
            'location' => 'required|string|max:255',
            'street' => 'required|string|max:255',
            'call' => 'required|string|max:255',
            'mobilenum' => 'required|string|max:255',
            'email' => 'required|string|max:255',
            'eadrress' => 'required|string|max:255',
            'working_hours' => 'nullable|string',
            'status' => 'required',
        ]);

       
        if ($request->hasFile('contact_image')) {
            // Delete old image
            if ($contactlist->contact_image && File::exists(public_path('images/' . $contactlist->contact_image))) {
                File::delete(public_path('images/' . $contactlist->contact_image));
            }
            // Upload new image
            $imageName = time() . '.' . $request->contact_image->extension();
            $request->contact_image->move(
                public_path('images/'),
                $imageName
            );
            $contactlist->contact_image = $imageName;
        }
            // Update other fields
            $contactlist->title = $request->title;
            $contactlist->description = $request->description;
            $contactlist->location = $request->location;
            $contactlist->street = $request->street;
            $contactlist->call = $request->call;
            $contactlist->mobilenum = $request->mobilenum;
            $contactlist->email = $request->email;
            $contactlist->eadrress = $request->eadrress;
            $contactlist->working_hours = $request->working_hours;
            $contactlist->save();

            return redirect()
                    ->route('contact.list')
                    ->with('success', 'ContactPage updated successfully.');
    }

        public function destroy($id)
    {
        $contactlist = ContactPage::findOrFail($id);

        // Delete image
        if ($contactlist->contact_image && File::exists(public_path('images/' . $contactlist->contact_image))) {
            File::delete(public_path('images/' . $contactlist->contact_image));
        }

        // Delete record
        $contactlist->delete();

        return redirect()
                ->route('contact.list')
                ->with('success', 'Contact deleted successfully.');
    }
}
