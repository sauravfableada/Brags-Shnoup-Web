<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;

class SellerVideoController extends Controller
{
    public function create(Request $request)
    {
        $user = $request->user();

        $adminUser = \App\Models\User::where('role', 'administrator')->first();
        $adminUserId = $adminUser ? $adminUser->id : ($user ? $user->id : 1);
        $genericBrand = \App\Models\Brand::firstOrCreate(
            ['slug' => 'generic'],
            ['name' => 'Generic', 'status' => 'publish', 'seller_id' => $adminUserId]
        );

        if ($user->role === 'seller') {
            if (!$user->isSubscriptionActive()) {
                return redirect()->route('pricing')->with('error', 'You need an active subscription to upload videos. Please choose a plan below.');
            }
            $userBrands = \App\Models\Brand::whereIn('status', ['publish', 'active'])
                ->where('seller_id', $user->id)
                ->where('id', '!=', $genericBrand->id)
                ->orderBy('name', 'asc')
                ->get();
            $brands = collect([$genericBrand])->concat($userBrands);
            $sellers = []; // Not needed for seller role
        } else {
            $otherBrands = \App\Models\Brand::whereIn('status', ['publish', 'active'])
                ->where('id', '!=', $genericBrand->id)
                ->orderBy('name', 'asc')
                ->get();
            $brands = collect([$genericBrand])->concat($otherBrands);
            $sellers = \App\Models\User::where('role', 'seller')->orderBy('name', 'asc')->get();
        }

        $parentCategories = Category::where('parent', 0)->orderBy('name', 'asc')->get();
        $childCategories = Category::where('parent', '>', 0)->orderBy('name', 'asc')->get();
        $coupons = \App\Models\Coupon::where('status', 'active')->orderBy('code', 'asc')->get();

        return view('seller.videos.create', compact('brands', 'parentCategories', 'childCategories', 'sellers', 'user', 'coupons'));
    }
}
