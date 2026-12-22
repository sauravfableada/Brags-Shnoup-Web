<?php

namespace App\Http\Controllers;

use App\Models\BoostPlan;
use Illuminate\Http\Request;

class AdminBoostPlanController extends Controller
{
    public function index(Request $request)
    {
        $query = BoostPlan::query();
        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('description', 'like', '%' . $request->search . '%');
        }
        // Save Sort
    if ($request->ajax() && $request->has('sort')) {
        session(['boost_plan_sort' => $request->sort]);
    }

    $sort = session('boost_plan_sort', 'created_desc');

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
            $query->orderBy('duration_days','asc');
            break;

        case 'duration_desc':
            $query->orderBy('duration_days','desc');
            break;

        case 'category_asc':
            $query->orderBy('allowed_categories','asc');
            break;

        case 'category_desc':
            $query->orderBy('allowed_categories','desc');
            break;

        default:
            $query->orderBy('created_at','desc');
            break;
    }

    $plans = $query->paginate(10);
        return view('admin.boost-plans.index', compact('plans'));
    }

    public function create()
    {
        return view('admin.boost-plans.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'duration_days' => 'required|integer|min:1',
            'allowed_categories' => 'required|integer|min:0',
            'description' => 'nullable|string',
            'status' => 'nullable|boolean'
        ]);

        $validated['status'] = $request->has('status');

        BoostPlan::create($validated);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Boost plan created successfully.',
                'redirect' => route('admin.boost-plans.index')
            ]);
        }

        return redirect()->route('admin.boost-plans.index')
            ->with('success', 'Boost plan created successfully.');
    }

    public function edit($id)
    {
        $plan = BoostPlan::findOrFail($id);
        return view('admin.boost-plans.edit', compact('plan'));
    }

    public function update(Request $request, $id)
    {
        $plan = BoostPlan::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'duration_days' => 'required|integer|min:1',
            'allowed_categories' => 'required|integer|min:0',
            'description' => 'nullable|string',
            'status' => 'nullable|boolean'
        ]);

        $validated['status'] = $request->has('status');

        $plan->update($validated);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Boost plan updated successfully.',
                'redirect' => route('admin.boost-plans.index')
            ]);
        }

        return redirect()->route('admin.boost-plans.index')
            ->with('success', 'Boost plan updated successfully.');
    }

    public function destroy(Request $request, $id)
    {
        $plan = BoostPlan::findOrFail($id);
        $plan->delete();

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Boost plan deleted successfully.'
            ]);
        }

        return redirect()->route('admin.boost-plans.index')
            ->with('success', 'Boost plan deleted successfully.');
    }
}
