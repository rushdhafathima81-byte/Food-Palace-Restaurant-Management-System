<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserManagementController extends Controller
{
    /**
     * All available user categories (roles).
     * Add new categories here in future — no migration needed
     * since `role` is already a flexible list on the users table.
     */
    public static function roles(): array
    {
        return [
            'super_admin'     => 'Super Admin',
            'admin'           => 'Admin',
            'waiter'          => 'Waiter',
            'kitchen_staff'   => 'Kitchen Staff',
            'delivery_person' => 'Delivery Boy',
            'customer'        => 'Customer',
        ];
    }

    /**
     * List all users, filterable by category (role) and search.
     */
    public function index(Request $request)
    {
        $query = User::query();

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('firstname', 'like', "%{$search}%")
                    ->orWhere('lastname', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone_number', 'like', "%{$search}%");
            });
        }

        if ($request->filled('role')) {
            $query->where('role', $request->role);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $users = $query->latest()->paginate(10)->withQueryString();

        $roles = self::roles();

        return view('dashboard.users.index', compact('users', 'roles'));
    }

    /**
     * Show the "Add New User" form.
     */
    public function create()
    {
        $roles = self::roles();

        return view('dashboard.users.create', compact('roles'));
    }

    /**
     * Store a newly created user with the selected category.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'firstname'    => 'required|string|max:50',
            'middlename'   => 'nullable|string|max:50',
            'lastname'     => 'required|string|max:50',
            'email'        => 'required|email|max:255|unique:users,email',
            'phone_number' => 'required|string|max:20',
            'gender'       => 'nullable|in:male,female,other',
            'address'      => 'nullable|string|max:255',
            'role'         => ['required', Rule::in(array_keys(self::roles()))],
            'status'       => 'required|in:active,inactive,blocked',
            'password'     => 'required|string|min:6|confirmed',
        ]);

        User::create([
            'firstname'    => $validated['firstname'],
            'middlename'   => $validated['middlename'] ?? null,
            'lastname'     => $validated['lastname'],
            'email'        => $validated['email'],
            'phone_number' => $validated['phone_number'],
            'gender'       => $validated['gender'] ?? null,
            'address'      => $validated['address'] ?? null,
            'role'         => $validated['role'],
            'status'       => $validated['status'],
            'password'     => $validated['password'], // auto-hashed by the 'hashed' cast on User model
        ]);

        return redirect()
            ->route('admin.users')
            ->with('success', 'New user added successfully.');
    }

    /**
     * Toggle a user's status between active and inactive.
     * (Blocked users are left untouched — that's a separate/manual state.)
     */
    public function toggleStatus(User $user)
    {
        if ($user->id === Auth::id()) {
            return back()->with('error', 'You cannot disable your own account.');
        }

        $user->status = $user->status === 'active' ? 'inactive' : 'active';
        $user->save();

        return back()->with('success', 'User status updated.');
    }
}
