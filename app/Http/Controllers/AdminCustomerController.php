<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class AdminCustomerController extends Controller
{
    public function index(Request $request)
    {
        $query = User::where('role', 'customer');

        // Search
        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        // Filters
        if ($request->filled('status')) {
            $query->where('pw_user_status', $request->input('status'));
        }

        // Sorting
        // Sorting
        if ($request->ajax() && $request->has('sort')) {
            session(['customer_sort' => $request->sort]);
        }

        $sort = session('customer_sort', 'created_at_desc');

        switch ($sort) {
            case 'name_asc':
                $query->orderBy('name', 'asc');
                break;

            case 'name_desc':
                $query->orderBy('name', 'desc');
                break;

            case 'email_asc':
                $query->orderBy('email', 'asc');
                break;

            case 'email_desc':
                $query->orderBy('email', 'desc');
                break;

            default:
                $query->orderBy('created_at', 'desc');
                break;
        }

        $users = $query->paginate(10)->withQueryString();

        return view('admin.customers.index', compact('users'));
    }

    public function create()
    {
        return view('admin.customers.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'password_confirmation' => 'required',
            'role' => 'required|string|in:customer',
            'phone' => 'nullable|string|max:20',
            'billing_phone' => 'nullable|string|max:20',
            'country' => 'nullable|string|max:100',
            'country_code' => 'nullable|string|max:10',
            'registration_stage' => 'integer',
        ]);

        $validated['pw_user_status'] = 'approved';

        $validated['password'] = Hash::make($validated['password']);

        User::create($validated);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Customer created successfully.',
                'redirect' => route('admin.customers.index')
            ]);
        }

        return redirect()->route('admin.customers.index')->with('success', 'Customer created successfully.');
    }

    public function show($id)
    {
        $user = User::where('role', 'customer')->findOrFail($id);
        return view('admin.customers.show', compact('user'));
    }

    public function edit($id)
    {
        $user = User::where('role', 'customer')->findOrFail($id);
        return view('admin.customers.edit', compact('user'));
    }

    public function update(Request $request, $id)
    {
        $user = User::where('role', 'customer')->findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                Rule::unique('users')->ignore($user->id),
            ],
            'password' => 'nullable|string|min:8|confirmed',
            'password_confirmation' => 'required_with:password',
            'role' => 'required|string|in:customer',
            'phone' => 'nullable|string|max:20',
            'billing_phone' => 'nullable|string|max:20',
            'country' => 'nullable|string|max:100',
            'country_code' => 'nullable|string|max:10',
            'registration_stage' => 'integer',
        ]);

        $validated['pw_user_status'] = 'approved';

        if (!empty($validated['password'])) {
            $validated['password'] = Hash::make($validated['password']);
        } else {
            unset($validated['password']);
        }

        $user->update($validated);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Customer updated successfully.',
                'redirect' => route('admin.customers.index')
            ]);
        }

        return redirect()->route('customers.index')->with('success', 'Customer updated successfully.');
    }

    public function destroy(Request $request, $id)
    {
        $user = User::where('role', 'customer')->findOrFail($id);
        $user->delete();

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json(['success' => true, 'message' => 'Customer deleted successfully.']);
        }

        return redirect()->route('admin.customers.index')->with('success', 'Customer deleted successfully.');
    }
}
