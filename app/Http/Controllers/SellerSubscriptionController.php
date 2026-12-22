<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;

class SellerSubscriptionController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        // Ensure only sellers can access this page
        if ($user->role !== 'seller') {
            return redirect('/dashboard')->with('error', 'Unauthorized access.');
        }

        $orders = Order::where('user_id', $user->id)
            ->where('type', 'subscription')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('seller.subscription.index', compact('user', 'orders'));
    }

    public function billingHistory(Request $request)
    {
        $user = $request->user();

        // Ensure only sellers can access this page
        if ($user->role !== 'seller') {
            return redirect('/dashboard')->with('error', 'Unauthorized access.');
        }

        $orders = Order::where('user_id', $user->id)
            ->where('type', 'subscription')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('seller.subscription.billing_history', compact('user', 'orders'));
    }

    public function cancel(Request $request)
    {
        $user = $request->user();

        if ($user->role !== 'seller') {
            return response()->json(['status' => 'error', 'message' => 'Unauthorized.'], 403);
        }

        if ($user->vendor_subscription_active !== 'active') {
            return response()->json(['status' => 'error', 'message' => 'No active subscription found.'], 400);
        }

        // Cancel the subscription by updating the status
        $user->update([
            'vendor_subscription_active' => 'cancelled',
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Your subscription has been successfully cancelled. You will retain access until your current plan expires.'
        ]);
    }
}
