<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Brand;
use Illuminate\Support\Str;

class SellerBrandController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        // Currently we only need the create view, but index is good practice.
        // It could show seller's brands.
        $brands = Brand::where('seller_id', $request->user()->id)->get();
        return view('seller.brands.index', compact('brands'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('seller.brands.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'trademark_number' => 'nullable|string|max:255',
            'website_link' => 'nullable|url|max:255',
            'description' => 'nullable|string',
            'image_file' => 'nullable', // Since it can be multiple, we allow it.
            'image_file.*' => 'nullable|file|mimes:jpeg,png,jpg,gif,svg,webp,avif,bmp|max:51200', // 50MB max per image
        ], [], [
            'name' => 'Brand Name',
            'trademark_number' => 'Trademark Number',
            'website_link' => 'Website Link',
            'image_file' => 'Brand Image'
        ]);

        if (Brand::where('name', $request->input('name'))->exists()) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['errors' => ['name' => ['A brand with this name already exists in the system. Please request association with the existing brand instead.']]], 422);
            }
            return back()->withInput()->withErrors(['name' => 'A brand with this name already exists in the system. Please request association with the existing brand instead.']);
        }

        $brand = new Brand();
        $brand->name = $request->input('name');
        $brand->slug = Str::slug($request->input('name'));
        $brand->trademark_number = $request->input('trademark_number');
        $brand->website_link = $request->input('website_link');
        $brand->description = $request->input('description', '');
        $brand->status = 'pending'; // Sellers submit for approval
        $brand->seller_id = $request->user()->id;

        // Handle image upload - for now we just store the first one if multiple
        if ($request->hasFile('image_file')) {
            $files = $request->file('image_file');
            $file = is_array($files) ? $files[0] : $files;
            
            $path = $file->store('brands', 'public');
            $brand->image_url = public_asset('storage/' . $path);
        }

        $brand->save();

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Brand submitted successfully and is pending approval.',
                'redirect' => route('seller.brands.index')
            ]);
        }

        return redirect()->route('seller.brands.index')->with('success', 'Brand submitted successfully and is pending approval.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $brand = Brand::where('seller_id', request()->user()->id)->findOrFail($id);
        return view('seller.brands.edit', compact('brand'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $brand = Brand::where('seller_id', $request->user()->id)->findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'trademark_number' => 'nullable|string|max:255',
            'website_link' => 'nullable|url|max:255',
            'description' => 'nullable|string',
            'image_file' => 'nullable',
            'image_file.*' => 'nullable|file|mimes:jpeg,png,jpg,gif,svg,webp,avif,bmp|max:51200',
        ], [], [
            'name' => 'Brand Name',
            'trademark_number' => 'Trademark Number',
            'website_link' => 'Website Link',
            'image_file' => 'Brand Image'
        ]);

        if (Brand::where('name', $request->input('name'))->where('id', '!=', $brand->id)->exists()) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['errors' => ['name' => ['A brand with this name already exists in the system. Please request association with the existing brand instead.']]], 422);
            }
            return back()->withInput()->withErrors(['name' => 'A brand with this name already exists in the system. Please request association with the existing brand instead.']);
        }

        $brand->name = $request->input('name');
        $brand->slug = Str::slug($request->input('name'));
        $brand->trademark_number = $request->input('trademark_number');
        $brand->website_link = $request->input('website_link');
        $brand->description = $request->input('description', '');
        // Sellers editing their brands sets status back to pending approval
        $brand->status = 'pending';

        if ($request->hasFile('image_file')) {
            $files = $request->file('image_file');
            $file = is_array($files) ? $files[0] : $files;
            
            $path = $file->store('brands', 'public');
            $brand->image_url = public_asset('storage/' . $path);
        }

        $brand->save();

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Brand updated successfully and is pending approval.',
                'redirect' => route('seller.brands.index')
            ]);
        }

        return redirect()->route('seller.brands.index')->with('success', 'Brand updated successfully and is pending approval.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $brand = Brand::where('seller_id', request()->user()->id)->findOrFail($id);
        return view('seller.brands.show', compact('brand'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $brand = Brand::where('seller_id', request()->user()->id)->findOrFail($id);
        
        $brand->delete();

        return redirect()->route('seller.brands.index')->with('success', 'Brand deleted successfully.');
    }

    /**
     * Quick Store Brand via AJAX popup modal
     */
    public function quickStoreBrand(Request $request)
    {
        $validated = $request->validate([
            'name'         => 'required|string|max:255',
            'website_link' => 'nullable|url|max:255',
            'seller_id'    => 'nullable|exists:users,id',
            'image_file'   => 'required|file|mimes:jpeg,png,jpg,gif,svg,webp,avif,bmp|max:51200',
        ], [], [
            'name'         => 'Brand Name',
            'website_link' => 'Website Link',
            'image_file'   => 'Brand Image'
        ]);

        $sellerId = (auth()->user()->role === 'administrator' && $request->filled('seller_id'))
            ? intval($request->input('seller_id'))
            : auth()->user()->id;

        $existing = Brand::where('name', $validated['name'])->first();
        if ($existing) {
            return response()->json([
                'success' => true,
                'message' => 'Brand already exists and was selected.',
                'brand'   => [
                    'id'        => $existing->id,
                    'name'      => $existing->name,
                    'seller_id' => $existing->seller_id,
                ]
            ]);
        }

        $brand = new Brand();
        $brand->name = $validated['name'];
        $brand->slug = Str::slug($validated['name']);
        $brand->website_link = $validated['website_link'] ?? '';
        $brand->description = '';
        $brand->status = 'publish';
        $brand->seller_id = $sellerId;

        if ($request->hasFile('image_file')) {
            $file = $request->file('image_file');
            $path = $file->store('brands', 'public');
            $brand->image_url = public_asset('storage/' . $path);
        }

        $brand->save();

        return response()->json([
            'success' => true,
            'message' => 'Brand created successfully.',
            'brand'   => [
                'id'        => $brand->id,
                'name'      => $brand->name,
                'seller_id' => $brand->seller_id,
            ]
        ]);
    }
}
