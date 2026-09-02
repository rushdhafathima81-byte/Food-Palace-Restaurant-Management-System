<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\UserCategory;
use Illuminate\Http\Request;

class UserCategoryController extends Controller
{
    public function index()
    {
        $categories = UserCategory::latest()->get();

        return view('dashboard.usercategories.index', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100|unique:user_categories,name',
        ]);

        $slug = UserCategory::makeSlug($validated['name']);

        $originalSlug = $slug;
        $i = 1;
        while (UserCategory::where('slug', $slug)->exists()) {
            $slug = $originalSlug . '_' . $i++;
        }

        UserCategory::create([
            'name'   => $validated['name'],
            'slug'   => $slug,
            'status' => 'active',
        ]);

        return back()->with('success', 'New category added successfully.');
    }

    public function toggleStatus(UserCategory $category)
    {
        $category->status = $category->status === 'active' ? 'inactive' : 'active';
        $category->save();

        return back()->with('success', 'Category status updated.');
    }

    public function destroy(UserCategory $category)
    {
        $inUse = User::where('role', $category->slug)->exists();

        if ($inUse) {
            return back()->with(
                'error',
                'Cannot delete — some users are still assigned to this category.'
            );
        }

        $category->delete();

        return back()->with('success', 'Category deleted.');
    }
}