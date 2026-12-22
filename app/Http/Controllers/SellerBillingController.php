<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SellerBillingController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        
        // Compute global stats
        $allOrders = \App\Models\Order::where('user_id', $user->id)
            ->where('type', 'subscription')->get();
            
        $totalInvoices = $allOrders->count();
        $paidInvoices = 0;
        $pendingInvoices = 0;
        $totalAmount = 0.0;
        
        foreach ($allOrders as $order) {
            $isPaid = $order->status === 'completed' || $order->status === 'processing';
            if ($isPaid) {
                $paidInvoices++;
                $totalAmount += $order->total;
            } else {
                $pendingInvoices++;
            }
        }
        
        $stats = (object)[
            'totalInvoices' => $totalInvoices,
            'paidInvoices' => $paidInvoices,
            'pendingInvoices' => $pendingInvoices,
            'totalAmount' => number_format($totalAmount, 2)
        ];

        // Base Query
        $query = \App\Models\Order::where('user_id', $user->id)
            ->where('type', 'subscription');
            
        // Search Filter
        if ($search = $request->get('search')) {
            $query->where(function($q) use ($search) {
                $q->where('id', 'like', "%{$search}%")
                  ->orWhere('status', 'like', "%{$search}%");
            });
        }
        
        // Sort Logic
        $sortCol = $request->get('sort_col', 'created_at');
        $sortDir = $request->get('sort_dir', 'desc');
        
        // Fallback for select dropdown
        $sort = $request->get('sort');
        if ($sort === 'oldest') {
            $sortCol = 'created_at'; $sortDir = 'asc';
        } elseif ($sort === 'paid') {
            $query->whereIn('status', ['completed', 'processing']);
            $sortCol = 'created_at'; $sortDir = 'desc';
        } elseif ($sort === 'pending') {
            $query->whereNotIn('status', ['completed', 'processing']);
            $sortCol = 'created_at'; $sortDir = 'desc';
        }
        
        $allowedSortCols = ['id', 'status', 'created_at', 'total'];
        if (in_array($sortCol, $allowedSortCols)) {
            $query->orderBy($sortCol, $sortDir);
        } else {
            $query->orderBy('created_at', 'desc');
        }
        
        // Get paginated results
        $paginator = $query->paginate(10);
        
        $paginator->getCollection()->transform(function($order) {
            $isPaid = $order->status === 'completed' || $order->status === 'processing';
            return (object)[
                'id' => $order->id,
                'date' => $order->created_at->format('d M Y'),
                'timestamp' => $order->created_at->timestamp,
                'amount_raw' => $order->total,
                'amount' => number_format($order->total, 2),
                'status' => $isPaid ? 'Paid' : ucfirst($order->status),
                'is_due' => !$isPaid,
                'currency_symbol' => match(strtolower($order->currency ?? 'gbp')) {
                    'inr' => '₹',
                    'usd' => '$',
                    'eur' => '€',
                    default => '£',
                },
                'view_url' => url('/invoices/' . $order->id),
                'download_url' => url('/invoices/' . $order->id . '?download=1')
            ];
        });
        
        $invoices = $paginator;

        return view('seller.billing.index', compact('invoices', 'stats'));
    }
}
