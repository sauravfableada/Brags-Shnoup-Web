<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\SubscriptionPackage;
use Illuminate\Http\Request;

class SubscriptionPackageController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $packages = SubscriptionPackage::all();
        return response()->json([
            'status' => 'success',
            'data' => $packages
        ]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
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
            'product_limit' => 'nullable|integer|min:0',
            'featured_limit' => 'nullable|integer|min:0',
            'commission_rate' => 'nullable|numeric|min:0',
            'commission_type' => 'nullable|string|max:50',
            'status' => 'nullable|boolean'
        ]);

        $package = SubscriptionPackage::create($validated);

        return response()->json([
            'status' => 'success',
            'message' => 'Subscription package created successfully.',
            'data' => $package
        ], 201);
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $package = SubscriptionPackage::find($id);

        if (!$package) {
            return response()->json([
                'status' => 'error',
                'message' => 'Subscription package not found.'
            ], 404);
        }

        return response()->json([
            'status' => 'success',
            'data' => $package
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $package = SubscriptionPackage::find($id);

        if (!$package) {
            return response()->json([
                'status' => 'error',
                'message' => 'Subscription package not found.'
            ], 404);
        }

        $validated = $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'short_description' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'price' => 'sometimes|required|numeric|min:0',
            'price_incl_tax' => 'nullable|numeric|min:0',
            'price_excl_tax' => 'nullable|numeric|min:0',
            'tax_amount' => 'nullable|numeric|min:0',
            'currency' => 'sometimes|required|string|max:10',
            'period' => 'sometimes|required|integer|min:1',
            'period_type' => 'sometimes|required|string|max:50',
            'duration_label' => 'nullable|string|max:255',
            'product_limit' => 'nullable|integer|min:0',
            'featured_limit' => 'nullable|integer|min:0',
            'commission_rate' => 'nullable|numeric|min:0',
            'commission_type' => 'nullable|string|max:50',
            'status' => 'nullable|boolean'
        ]);

        $package->update($validated);

        return response()->json([
            'status' => 'success',
            'message' => 'Subscription package updated successfully.',
            'data' => $package
        ]);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $package = SubscriptionPackage::find($id);

        if (!$package) {
            return response()->json([
                'status' => 'error',
                'message' => 'Subscription package not found.'
            ], 404);
        }

        $package->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Subscription package deleted successfully.'
        ]);
    }
}
