<?php

namespace App\Http\Controllers;

use App\Models\Coupon;
use Illuminate\Http\Request;

class AdminCouponController extends Controller
{
    public function index(Request $request)
    {
        $query = Coupon::with('creator');

        if (auth()->user()->role === 'seller') {
            $query->where('created_by', auth()->user()->id);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('code', 'like', "%{$search}%")
                  ->orWhere('discount_type', 'like', "%{$search}%")
                  ->orWhereHas('creator', function ($sq) use ($search) {
                      $sq->where('name', 'like', "%{$search}%");
                  });
            });
        }

        // Save Sort
        if ($request->ajax() && $request->has('sort')) {
            session(['coupon_sort' => $request->sort]);
        }

        $sort = session('coupon_sort', 'created_desc');

        switch ($sort) {

            case 'code_asc':
                $query->orderBy('code', 'asc');
                break;

            case 'code_desc':
                $query->orderBy('code', 'desc');
                break;

            case 'discount_asc':
                $query->orderBy('discount_value', 'asc');
                break;

            case 'discount_desc':
                $query->orderBy('discount_value', 'desc');
                break;

            default:
                $query->orderBy('created_at', 'desc');
                break;
        }

        $coupons = $query->paginate(10);
        return view('admin.coupons.index', compact('coupons'));
    }

    public function create()
    {
        return view('admin.coupons.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'code' => 'required|string|max:50|unique:coupons,code',
            'description' => 'nullable|string|max:500',
            'discount_type' => 'required|in:percentage,fixed',
            'discount_value' => 'required|numeric|min:0.01',
            'start_date' => 'required|date_format:Y-m-d\TH:i',
            'end_date' => 'required|date_format:Y-m-d\TH:i|after:start_date',
            'status' => 'required|in:active,inactive,expired',
            'applicable_to' => 'required|string|max:100',
        ]);

        if ($validated['discount_type'] === 'percentage' && $validated['discount_value'] > 100) {
            return redirect()->back()->withInput()->with('error', 'Percentage discount cannot exceed 100%.');
        }

        $validated['created_by'] = auth()->user()->id;
        $validated['max_uses'] = null;
        $validated['minimum_amount'] = null;
        $validated['maximum_amount'] = null;

        Coupon::create($validated);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Coupon created successfully.',
                'redirect' => route('admin.coupons.index')
            ]);
        }

        return redirect()->route('admin.coupons.index')->with('success', 'Coupon created successfully.');
    }

    public function show($id)
    {
        $coupon = Coupon::with('creator')->findOrFail($id);
        if (auth()->user()->role === 'seller' && $coupon->created_by !== auth()->user()->id) {
            abort(403, 'Unauthorized action.');
        }
        return view('admin.coupons.show', compact('coupon'));
    }

    public function edit($id)
    {
        $coupon = Coupon::findOrFail($id);
        if (auth()->user()->role === 'seller' && $coupon->created_by !== auth()->user()->id) {
            abort(403, 'Unauthorized action.');
        }
        return view('admin.coupons.edit', compact('coupon'));
    }

    public function update(Request $request, $id)
    {
        $coupon = Coupon::findOrFail($id);
        if (auth()->user()->role === 'seller' && $coupon->created_by !== auth()->user()->id) {
            abort(403, 'Unauthorized action.');
        }

        $validated = $request->validate([
            'code' => 'required|string|max:50|unique:coupons,code,' . $coupon->id,
            'description' => 'nullable|string|max:500',
            'discount_type' => 'required|in:percentage,fixed',
            'discount_value' => 'required|numeric|min:0.01',
            'start_date' => 'required|date_format:Y-m-d\TH:i',
            'end_date' => 'required|date_format:Y-m-d\TH:i|after:start_date',
            'status' => 'required|in:active,inactive,expired',
            'applicable_to' => 'required|string|max:100',
        ]);

        if ($validated['discount_type'] === 'percentage' && $validated['discount_value'] > 100) {
            return redirect()->back()->withInput()->with('error', 'Percentage discount cannot exceed 100%.');
        }

        $validated['max_uses'] = null;
        $validated['minimum_amount'] = null;
        $validated['maximum_amount'] = null;

        $oldCode = $coupon->code;
        $coupon->update($validated);

        if ($oldCode !== $coupon->code) {
            \App\Models\Video::where('shnoupon_code', $oldCode)->update(['shnoupon_code' => $coupon->code]);
        }

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Coupon updated successfully.',
                'redirect' => route('admin.coupons.index')
            ]);
        }

        return redirect()->route('admin.coupons.index')->with('success', 'Coupon updated successfully.');
    }

    public function destroy(Request $request, $id)
    {
        $coupon = Coupon::findOrFail($id);
        if (auth()->user()->role === 'seller' && $coupon->created_by !== auth()->user()->id) {
            abort(403, 'Unauthorized action.');
        }
        // Nullify matching shnoupon_code in videos
        \App\Models\Video::where('shnoupon_code', $coupon->code)->update(['shnoupon_code' => null]);

        $coupon->delete();

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json(['success' => true, 'message' => 'Coupon deleted successfully.']);
        }

        return redirect()->route('admin.coupons.index')->with('success', 'Coupon deleted successfully.');
    }

    public function updateStatus(Request $request, $id)
    {
        $coupon = Coupon::findOrFail($id);
        if (auth()->user()->role === 'seller' && $coupon->created_by !== auth()->user()->id) {
            return response()->json(['success' => false, 'message' => 'Unauthorized action.'], 403);
        }

        $validated = $request->validate([
            'status' => 'required|in:active,inactive,expired',
        ]);

        $coupon->update($validated);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Coupon status updated successfully.'
            ]);
        }

        return redirect()->route('admin.coupons.index')->with('success', 'Coupon status updated successfully.');
    }

    /**
     * Quick Store Coupon via AJAX popup modal
     */
    public function quickStoreCoupon(Request $request)
    {
        $validated = $request->validate([
            'code'           => 'required|string|max:50|unique:coupons,code',
            'discount_type'  => 'nullable|in:percentage,fixed',
            'discount_value' => 'nullable|numeric|min:0',
            'description'    => 'nullable|string|max:500',
        ]);

        $code = strtoupper(trim($validated['code']));
        $discountType = $validated['discount_type'] ?? 'percentage';
        $discountValue = floatval($validated['discount_value'] ?? 10);
        $description = $validated['description'] ?? ($discountType === 'percentage' ? "{$discountValue}% OFF" : "£{$discountValue} OFF");

        $coupon = Coupon::create([
            'code'           => $code,
            'description'    => $description,
            'discount_type'  => $discountType,
            'discount_value' => $discountValue,
            'start_date'     => now()->format('Y-m-d\TH:i'),
            'end_date'       => now()->addYears(2)->format('Y-m-d\TH:i'),
            'status'         => 'active',
            'applicable_to'  => 'all',
            'created_by'     => auth()->user()->id,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Coupon created successfully.',
            'coupon'  => [
                'id'          => $coupon->id,
                'code'        => $coupon->code,
                'description' => $coupon->description,
            ]
        ]);
    }
}
