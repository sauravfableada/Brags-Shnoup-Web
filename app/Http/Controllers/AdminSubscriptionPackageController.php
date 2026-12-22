<?php

namespace App\Http\Controllers;

use App\Models\SubscriptionPackage;
use Illuminate\Http\Request;

class AdminSubscriptionPackageController extends Controller
{
    // public function index(Request $request)
    // {
    //     $query = SubscriptionPackage::query();
    //     if ($request->filled('search')) {
    //         $query->where('name', 'like', '%' . $request->search . '%')
    //               ->orWhere('short_description', 'like', '%' . $request->search . '%');
    //     }
    //     $packages = $query->orderBy('created_at', 'desc')->paginate(10)->withQueryString();
    //     return view('admin.subscription-packages.index', compact('packages'));
    // }
public function index(Request $request)
{
    $query = SubscriptionPackage::query();

    // Search
    if ($request->filled('search')) {
        $search = $request->search;

        $query->where(function ($q) use ($search) {
            $q->where('name', 'like', "%{$search}%")
              ->orWhere('short_description', 'like', "%{$search}%");
        });
    }

    // Save sort
    if ($request->ajax() && $request->has('sort')) {
        session(['subscription_sort' => $request->sort]);
    }

    $sort = session('subscription_sort', 'created_desc');

    switch ($sort) {

        case 'name_asc':
            $query->orderBy('name','asc');
            break;

        case 'name_desc':
            $query->orderBy('name','desc');
            break;

        case 'price_asc':
            $query->orderBy('price','asc');
            break;

        case 'price_desc':
            $query->orderBy('price','desc');
            break;

        case 'duration_asc':
            $query->orderBy('period','asc');
            break;

        case 'duration_desc':
            $query->orderBy('period','desc');
            break;


        default:
            $query->orderBy('created_at','desc');
            break;
    }

    $packages = $query->paginate(10);

    return view('admin.subscription-packages.index', compact('packages'));
}
    public function create()
    {
        return view('admin.subscription-packages.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'short_description' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'price_incl_tax' => 'nullable|numeric|min:0',
            'price_excl_tax' => 'nullable|numeric|min:0',
            'tax_amount' => 'nullable|numeric|min:0',
            'currency' => 'required|string|max:10',
            'period' => 'required|integer|min:1',
            'period_type' => 'required|string|max:50',
            'duration_label' => 'nullable|string|max:255',
            'status' => 'nullable|boolean'
        ]);

        SubscriptionPackage::create($validated);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Subscription package created successfully.',
                'redirect' => route('admin.subscription-packages.index')
            ]);
        }

        return redirect()->route('admin.subscription-packages.index')
            ->with('success', 'Subscription package created successfully.');
    }

    public function show(SubscriptionPackage $subscriptionPackage)
    {
        return view('admin.subscription-packages.show', compact('subscriptionPackage'));
    }

    public function edit(SubscriptionPackage $subscriptionPackage)
    {
        return view('admin.subscription-packages.edit', compact('subscriptionPackage'));
    }

    public function update(Request $request, SubscriptionPackage $subscriptionPackage)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'short_description' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'price_incl_tax' => 'nullable|numeric|min:0',
            'price_excl_tax' => 'nullable|numeric|min:0',
            'tax_amount' => 'nullable|numeric|min:0',
            'currency' => 'required|string|max:10',
            'period' => 'required|integer|min:1',
            'period_type' => 'required|string|max:50',
            'duration_label' => 'nullable|string|max:255',
            'status' => 'nullable|boolean'
        ]);

        $subscriptionPackage->update($validated);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Subscription package updated successfully.',
                'redirect' => route('admin.subscription-packages.index')
            ]);
        }

        return redirect()->route('admin.subscription-packages.index')
            ->with('success', 'Subscription package updated successfully.');
    }

    public function destroy(Request $request, SubscriptionPackage $subscriptionPackage)
    {
        $subscriptionPackage->delete();

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json(['success' => true, 'message' => 'Subscription package deleted successfully.']);
        }

        return redirect()->route('admin.subscription-packages.index')
            ->with('success', 'Subscription package deleted successfully.');
    }
}
