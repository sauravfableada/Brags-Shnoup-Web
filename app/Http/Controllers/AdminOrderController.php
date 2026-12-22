<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Video;

class AdminOrderController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();
        $isAdmin = $user->role === 'administrator';

        if ($isAdmin) {

            $query = Order::where('type', 'checkout')->with('user');
        } else {

            // Seller sees only orders containing their products
            $query = Order::select('orders.*')
                ->join('order_items', 'orders.id', '=', 'order_items.order_id')
                ->join('videos', 'order_items.product_id', '=', 'videos.id')
                ->where('videos.seller_id', $user->id)
                ->where('orders.type', 'checkout')
                ->with('user')
                ->distinct();
        }

        // Save sort in session
        if ($request->ajax() && $request->has('sort')) {
            session(['order_sort' => $request->sort]);
        }

        $sort = session('order_sort', 'date_desc');

        switch ($sort) {

            case 'customer_asc':
                $query->leftJoin('users', 'orders.user_id', '=', 'users.id')
                    ->select('orders.*')
                    ->orderBy('users.name', 'asc');
                break;

            case 'customer_desc':
                $query->leftJoin('users', 'orders.user_id', '=', 'users.id')
                    ->select('orders.*')
                    ->orderBy('users.name', 'desc');
                break;

            case 'amount_asc':
                $query->orderBy('orders.total', 'asc');
                break;

            case 'amount_desc':
                $query->orderBy('orders.total', 'desc');
                break;

            case 'date_asc':
                $query->orderBy('orders.created_at', 'asc');
                break;

            default:
                $query->orderBy('orders.created_at', 'desc');
                break;
        }

        $orders = $query->paginate(10);

        return view('admin.orders.index', compact('orders', 'isAdmin'));
    }

    public function show($id)
    {
        $user = auth()->user();
        $isAdmin = $user->role === 'administrator';

        $order = Order::with(['user', 'items'])
            ->where('type', 'checkout')
            ->findOrFail($id);

        if (!$isAdmin) {
            // Ensure the order has items belonging to this seller
            $hasItems = false;
            foreach ($order->items as $item) {
                $video = Video::find($item->product_id);
                if (!$video) {
                    $video = Video::whereJsonContains('product_ids', $item->product_id)->first();
                }
                if ($video && intval($video->seller_id) === intval($user->id)) {
                    $hasItems = true;
                    break;
                }
            }

            if (!$hasItems) {
                abort(403, 'Unauthorized access to this order.');
            }
        }

        return view('admin.orders.show', compact('order', 'isAdmin'));
    }

    public function updateStatus(Request $request, $id)
    {
        $user = auth()->user();
        $isAdmin = $user->role === 'administrator';

        $order = Order::where('type', 'checkout')->findOrFail($id);

        if (!$isAdmin) {
            // Ensure the order has items belonging to this seller
            $hasItems = false;
            foreach ($order->items as $item) {
                $video = Video::find($item->product_id);
                if (!$video) {
                    $video = Video::whereJsonContains('product_ids', $item->product_id)->first();
                }
                if ($video && intval($video->seller_id) === intval($user->id)) {
                    $hasItems = true;
                    break;
                }
            }

            if (!$hasItems) {
                abort(403, 'Unauthorized access to this order.');
            }
        }

        $validated = $request->validate([
            'status' => 'required|string|in:pending,processing,completed,cancelled,failed',
        ]);

        $order->update([
            'status' => $validated['status'],
        ]);

        return redirect()->route('admin.orders.index')->with('success', 'Order status updated successfully.');
    }

    public function paymentHistory(Request $request)
    {
        $query = Order::with('user')
            ->whereIn('status', ['completed', 'processing'])
            ->orderBy('created_at', 'desc');

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('stripe_payment_intent_id', 'like', "%{$search}%")
                    ->orWhere('total', 'like', "%{$search}%")
                    ->orWhere('id', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($qu) use ($search) {
                        $qu->where('name', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%");
                    });
            });
        }

        if ($request->filled('type')) {
            $query->where('type', $request->input('type'));
        }

       // Payment Type
    if ($request->filled('type')) {
        $query->where('type', $request->type);
    }

    // Save Sort
    if ($request->ajax() && $request->has('sort')) {
        session(['payment_sort' => $request->sort]);
    }

    $sort = session('payment_sort', 'date_desc');

    switch ($sort) {

        case 'customer_asc':
            $query->leftJoin('users','orders.user_id','=','users.id')
                  ->select('orders.*')
                  ->orderBy('users.name','asc');
            break;

        case 'customer_desc':
            $query->leftJoin('users','orders.user_id','=','users.id')
                  ->select('orders.*')
                  ->orderBy('users.name','desc');
            break;

        case 'amount_asc':
            $query->orderBy('orders.total','asc');
            break;

        case 'amount_desc':
            $query->orderBy('orders.total','desc');
            break;

        case 'date_asc':
            $query->orderBy('orders.created_at','asc');
            break;

        default:
            $query->orderBy('orders.created_at','desc');
            break;
    }

    $payments = $query->paginate(10);

        return view('admin.payments.index', compact('payments'));
    }

    public function createPayment()
    {
        $users = \App\Models\User::where('role', 'seller')
            ->where(function($q) {
                $q->whereNull('vendor_subscription_active')
                  ->orWhere('vendor_subscription_active', 0)
                  ->orWhere('vendor_subscription_active', '0');
            })
            ->get();
        $plans = \App\Models\SubscriptionPackage::where('status', 1)->get();
        return view('admin.payments.create', compact('users', 'plans'));
    }

    public function storePayment(Request $request)
    {
        \Log::info('Store Payment Request Data: ', $request->all());
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'type' => 'required|string|in:subscription,product,checkout',
            'plan_id' => 'required|exists:subscription_packages,id',
            'total' => 'required|numeric|min:0',
            'status' => 'required|string|in:completed,processing,pending,failed,cancelled',
            'stripe_payment_intent_id' => 'nullable|string|max:255',
        ]);

        $validated['currency'] = 'GBP'; // Default to GBP

        Order::create($validated);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Payment created successfully.',
                'redirect' => route('admin.payments.index')
            ]);
        }

        return redirect()->route('admin.payments.index')->with('success', 'Payment created successfully.');
    }

    public function editPayment($id)
    {
        $payment = Order::findOrFail($id);
        $users = \App\Models\User::where('role', 'seller')->get();
        $plans = \App\Models\SubscriptionPackage::where('status', 1)->get();
        return view('admin.payments.edit', compact('payment', 'users', 'plans'));
    }

    public function updatePayment(Request $request, $id)
    {
        $payment = Order::findOrFail($id);

        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'type' => 'required|string|in:subscription,product,checkout',
            'plan_id' => 'required|exists:subscription_packages,id',
            'total' => 'required|numeric|min:0',
            'status' => 'required|string|in:completed,processing,pending,failed,cancelled',
            'stripe_payment_intent_id' => 'nullable|string|max:255',
        ]);

        $payment->update($validated);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Payment updated successfully.',
                'redirect' => route('admin.payments.index')
            ]);
        }

        return redirect()->route('admin.payments.index')->with('success', 'Payment updated successfully.');
    }
    public function destroyPayment($id)
    {
        $payment = Order::findOrFail($id);
        $payment->delete();

        if (request()->ajax() || request()->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Payment deleted successfully.'
            ]);
        }

        return redirect()->route('admin.payments.index')->with('success', 'Payment deleted successfully.');
    }
}
