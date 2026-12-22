<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AdminBrandController extends Controller
{
    public function index(Request $request)
    {
        $query = Brand::with('seller');

        if (auth()->user()->role === 'seller') {
            $query->where('seller_id', auth()->user()->id);
        }

        // Search functionality
        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('trademark_number', 'like', "%{$search}%")
                    ->orWhere('website_link', 'like', "%{$search}%");
            });
        }


        // Sorting
        if ($request->ajax() && $request->has('sort')) {
            session(['brand_sort' => $request->sort]);
        }

        $sort = session('brand_sort', 'created_at_desc');

        switch ($sort) {

            case 'name_asc':
                $query->orderBy('name', 'asc');
                break;

            case 'name_desc':
                $query->orderBy('name', 'desc');
                break;

            case 'seller_asc':
                $query->orderBy('seller_id', 'asc');
                break;

            case 'seller_desc':
                $query->orderBy('seller_id', 'desc');
                break;

            case 'trademark_asc':
                $query->orderBy('trademark_number', 'asc');
                break;

            case 'trademark_desc':
                $query->orderBy('trademark_number', 'desc');
                break;

            case 'website_asc':
                $query->orderBy('website_link', 'asc');
                break;

            case 'website_desc':
                $query->orderBy('website_link', 'desc');
                break;

            default:
                $query->orderBy('created_at', 'desc');
                break;
        }

        $brands = $query->paginate(10)->withQueryString();
        return view('admin.brands.index', compact('brands'));
    }

    public function create()
    {
        $sellers = \App\Models\User::where('role', 'seller')
            ->orderBy('name')
            ->get(['id', 'name', 'email']);
            
        return view('admin.brands.create', compact('sellers'));
    }

    public function store(Request $request)
    {
        $rules = [
            'name' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:brands,slug',
            'description' => 'nullable|string',
            'image_file' => 'nullable',
            'image_file.*' => 'nullable|file|mimes:jpeg,png,jpg,gif,svg,webp,avif,bmp|max:51200',
            'trademark_number' => 'nullable|string|max:100',
            'website_link' => 'nullable|url',
            'status' => 'required|string|in:pending,publish,draft',
        ];

        if ($request->user()->role === 'administrator') {
            $rules['seller_id'] = 'required|exists:users,id';
        }

        $validated = $request->validate($rules, [], [
            'name' => 'Brand Name',
            'trademark_number' => 'Trademark Number',
            'website_link' => 'Website Link',
            'image_file' => 'Brand Image',
            'seller_id' => 'Seller'
        ]);

        if (empty($validated['slug'])) {
            $validated['slug'] = Str::slug($validated['name']);
        }

        if ($request->hasFile('image_file')) {
            $files = $request->file('image_file');
            $file = is_array($files) ? $files[0] : $files;
            
            $path = $file->store('brands', 'public');
            $validated['image_url'] = public_asset('storage/' . $path);
        }

        if ($request->user()->role === 'administrator') {
            $validated['seller_id'] = $request->input('seller_id');
        } else {
            $validated['seller_id'] = $request->user()->id;
        }

        if ($request->user()->role === 'seller' && in_array($validated['status'], ['publish', 'active'])) {
            $validated['status'] = 'pending';
        }

        Brand::create($validated);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Brand created successfully.',
                'redirect' => route('admin.brands.index')
            ]);
        }

        return redirect()->route('admin.brands.index')->with('success', 'Brand created successfully.');
    }

    public function show($id)
    {
        $brand = Brand::with('seller')->findOrFail($id);
        if (auth()->user()->role === 'seller' && $brand->seller_id !== auth()->user()->id) {
            abort(403, 'Unauthorized access to this brand.');
        }
        return view('admin.brands.show', compact('brand'));
    }

    public function edit($id)
    {
        $brand = Brand::findOrFail($id);
        if (auth()->user()->role === 'seller' && $brand->seller_id !== auth()->user()->id) {
            abort(403, 'Unauthorized access to this brand.');
        }

        $sellers = \App\Models\User::where('role', 'seller')
            ->orderBy('name')
            ->get(['id', 'name', 'email']);

        return view('admin.brands.edit', compact('brand', 'sellers'));
    }

    public function update(Request $request, $id)
    {
        $brand = Brand::findOrFail($id);
        if (auth()->user()->role === 'seller' && $brand->seller_id !== auth()->user()->id) {
            abort(403, 'Unauthorized access to this brand.');
        }

        $rules = [
            'name' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:brands,slug,' . $brand->id,
            'description' => 'nullable|string',
            'image_file' => 'nullable',
            'image_file.*' => 'nullable|file|mimes:jpeg,png,jpg,gif,svg,webp,avif,bmp|max:51200',
            'trademark_number' => 'nullable|string|max:100',
            'website_link' => 'nullable|url',
            'status' => 'required|string|in:pending,publish,draft',
        ];

        if ($request->user()->role === 'administrator') {
            $rules['seller_id'] = 'required|exists:users,id';
        }

        $validated = $request->validate($rules, [], [
            'name' => 'Brand Name',
            'trademark_number' => 'Trademark Number',
            'website_link' => 'Website Link',
            'image_file' => 'Brand Image',
            'seller_id' => 'Seller'
        ]);

        if ($request->user()->role === 'administrator') {
            $validated['seller_id'] = $request->input('seller_id');
        }

        if (empty($validated['slug'])) {
            $validated['slug'] = Str::slug($validated['name']);
        }

        if ($request->hasFile('image_file')) {
            $files = $request->file('image_file');
            $file = is_array($files) ? $files[0] : $files;
            
            $path = $file->store('brands', 'public');
            $validated['image_url'] = public_asset('storage/' . $path);
        }

        if ($request->user()->role === 'seller' && in_array($validated['status'], ['publish', 'active'])) {
            $validated['status'] = 'pending';
        }

        $brand->update($validated);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Brand updated successfully.',
                'redirect' => route('admin.brands.index')
            ]);
        }

        return redirect()->route('admin.brands.index')->with('success', 'Brand updated successfully.');
    }

    public function approve($id)
    {
        $brand = Brand::findOrFail($id);
        $brand->update(['status' => 'publish']);

        return redirect()->route('admin.brands.index')->with('success', 'Brand "' . $brand->name . '" approved successfully.');
    }

    public function reject($id)
    {
        $brand = Brand::findOrFail($id);
        $brand->update(['status' => 'draft']);

        return redirect()->route('admin.brands.index')->with('success', 'Brand "' . $brand->name . '" has been rejected/drafted.');
    }

    public function updateStatus(Request $request, $id)
    {
        $brand = Brand::findOrFail($id);

        $validated = $request->validate([
            'status' => 'required|string|in:pending,publish,draft,active',
        ]);

        $brand->update($validated);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Brand status updated successfully.'
            ]);
        }

        return redirect()->route('admin.brands.index')->with('success', 'Brand status updated successfully.');
    }

    public function destroy(Request $request, $id)
    {
        $brand = Brand::findOrFail($id);
        if (auth()->user()->role === 'seller' && $brand->seller_id !== auth()->user()->id) {
            abort(403, 'Unauthorized access to this brand.');
        }
        $brand->delete();

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json(['success' => true, 'message' => 'Brand deleted successfully.']);
        }

        return redirect()->route('admin.brands.index')->with('success', 'Brand deleted successfully.');
    }
}
