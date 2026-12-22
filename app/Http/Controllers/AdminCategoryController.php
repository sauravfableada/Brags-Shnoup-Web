<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AdminCategoryController extends Controller
{
    public function index(Request $request)
    {
        $query = Category::query();
        $query->addSelect(['total_videos' => \App\Models\Video::selectRaw('COUNT(*)')
            ->where(function($q) {
                $q->whereColumn('videos.category_id', 'categories.id')
                  ->orWhereColumn('videos.child_category_id', 'categories.id');
            })
        ]);

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%')
                ->orWhere('slug', 'like', '%' . $request->search . '%');
        }
        // Sorting
        if ($request->ajax() && $request->has('sort')) {
            session(['category_sort' => $request->sort]);
        }

        $sort = session('category_sort', 'name_asc');

        switch ($sort) {

            case 'name_asc':
                $query->orderBy('name', 'asc');
                break;

            case 'name_desc':
                $query->orderBy('name', 'desc');
                break;

            case 'parent_asc':
                $query->orderBy('parent', 'asc');
                break;

            case 'parent_desc':
                $query->orderBy('parent', 'desc');
                break;

            case 'count_asc':
                $query->orderBy('total_videos', 'asc');
                break;

            case 'count_desc':
                $query->orderBy('total_videos', 'desc');
                break;

            default:
                $query->orderBy('name', 'asc');
                break;
        }

        $categories = $query->paginate(10);
        return view('admin.categories.index', compact('categories'));
    }

    public function create()
    {
        $parentCategories = $this->getHierarchicalCategories();
        return view('admin.categories.create', compact('parentCategories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255',
            'parent' => 'nullable|integer',
            'description' => 'nullable|string',
            'image_file' => 'nullable|file|mimes:jpeg,png,jpg,gif,svg,webp,avif,bmp|max:51200',
            'icon_file' => 'nullable|file|mimes:jpeg,png,jpg,gif,svg,webp,avif,bmp|max:51200',
        ]);

        if (empty($validated['slug'])) {
            $validated['slug'] = Str::slug($validated['name']);
        }
        $validated['parent'] = $validated['parent'] ?? 0;
        $validated['count'] = 0;

        if ($request->hasFile('image_file')) {
            $path = $request->file('image_file')->store('categories', 'public');
            $validated['image'] = public_asset('storage/' . $path);
        }
        if ($request->hasFile('icon_file')) {
            $path = $request->file('icon_file')->store('categories', 'public');
            $validated['icon'] = public_asset('storage/' . $path);
        }

        Category::create($validated);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Category created successfully.',
                'redirect' => route('admin.categories.index')
            ]);
        }

        return redirect()->route('admin.categories.index')->with('success', 'Category created successfully.');
    }

    public function show($id)
    {
        $category = Category::with('parentCategory')->findOrFail($id);
        return view('admin.categories.show', compact('category'));
    }

    public function edit($id)
    {
        if (auth()->user()->role === 'seller') abort(403, 'Unauthorized');
        $category = Category::findOrFail($id);
        $parentCategories = $this->getHierarchicalCategories($id);
        return view('admin.categories.edit', compact('category', 'parentCategories'));
    }

    public function update(Request $request, $id)
    {
        if (auth()->user()->role === 'seller') abort(403, 'Unauthorized');
        $category = Category::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255',
            'parent' => 'nullable|integer',
            'description' => 'nullable|string',
            'image_file' => 'nullable|file|mimes:jpeg,png,jpg,gif,svg,webp,avif,bmp|max:51200',
            'icon_file' => 'nullable|file|mimes:jpeg,png,jpg,gif,svg,webp,avif,bmp|max:51200',
        ]);

        if (empty($validated['slug'])) {
            $validated['slug'] = Str::slug($validated['name']);
        }
        $validated['parent'] = $validated['parent'] ?? 0;

        if ($request->hasFile('image_file')) {
            $path = $request->file('image_file')->store('categories', 'public');
            $validated['image'] = public_asset('storage/' . $path);
        }
        if ($request->hasFile('icon_file')) {
            $path = $request->file('icon_file')->store('categories', 'public');
            $validated['icon'] = public_asset('storage/' . $path);
        }

        $category->update($validated);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Category updated successfully.',
                'redirect' => route('admin.categories.index')
            ]);
        }

        return redirect()->route('admin.categories.index')->with('success', 'Category updated successfully.');
    }

    public function destroy(Request $request, $id)
    {
        if (auth()->user()->role === 'seller') abort(403, 'Unauthorized');
        $category = Category::findOrFail($id);

        // Children categories become parent categories (or could be deleted)
        Category::where('parent', $category->id)->update(['parent' => 0]);

        $category->delete();

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json(['success' => true, 'message' => 'Category deleted successfully.']);
        }

        return redirect()->route('admin.categories.index')->with('success', 'Category deleted successfully.');
    }

    private function getHierarchicalCategories($excludeId = null)
    {
        $categories = Category::all();

        $buildTree = function ($parentId) use (&$buildTree, $categories, $excludeId) {
            $result = [];
            foreach ($categories as $cat) {
                if ($cat->id == $excludeId) {
                    continue;
                }
                if ($cat->parent == $parentId) {
                    $result[] = $cat;
                    $result = array_merge($result, $buildTree($cat->id));
                }
            }
            return $result;
        };

        return $buildTree(0);
    }
}
