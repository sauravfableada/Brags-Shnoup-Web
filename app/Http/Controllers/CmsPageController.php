<?php

namespace App\Http\Controllers;

use App\Models\CmsPage;
use Illuminate\Http\Request;

class CmsPageController extends Controller
{
    public function index(Request $request)
    {
        $query = CmsPage::query();

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('slug', 'like', "%{$search}%");
            });
        }

        $pages = $query->orderBy('id', 'desc')->paginate(10);

        return view('admin.cms-pages.index', compact('pages'));
    }

    public function create()
    {
        return view('admin.cms-pages.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:cms_pages,slug',
            'content' => 'nullable|string',
            'is_active' => 'nullable|boolean',
        ]);

        $validated['slug'] = $validated['slug'] ?: str($validated['title'])->slug();
        $validated['is_active'] = $request->boolean('is_active');

        CmsPage::create($validated);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'CMS page created successfully.',
                'redirect' => route('admin.cms-pages.index')
            ]);
        }

        return redirect()->route('admin.cms-pages.index')->with('success', 'CMS page created successfully.');
    }

    public function show(string $id)
    {
        $page = CmsPage::where('id', $id)->orWhere('slug', $id)->firstOrFail();

        return view('admin.cms-pages.show', compact('page'));
    }

    public function edit(string $id)
    {
        $cmsPage = CmsPage::where('id', $id)->orWhere('slug', $id)->first();
        if (!$cmsPage) {
            $cmsPage = $this->getOrCreatePage($id);
        }

        return view('admin.cms-pages.edit', compact('cmsPage'));
    }

    public function update(Request $request, string $id)
    {
        $cmsPage = CmsPage::where('id', $id)->orWhere('slug', $id)->first();
        if (!$cmsPage) {
            $cmsPage = $this->getOrCreatePage($id);
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'nullable|string',
            'is_active' => 'nullable|boolean',
        ]);

        $validated['is_active'] = $request->boolean('is_active');
        $cmsPage->update($validated);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'CMS page updated successfully.',
                'redirect' => route('admin.cms-pages.index')
            ]);
        }

        return redirect()->route('admin.cms-pages.index')->with('success', 'CMS page updated successfully.');
    }

    public function destroy(Request $request, string $id)
    {
        $cmsPage = CmsPage::where('id', $id)->orWhere('slug', $id)->firstOrFail();
        $cmsPage->delete();

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'CMS page deleted successfully.'
            ]);
        }

        return redirect()->route('admin.cms-pages.index')->with('success', 'CMS page deleted successfully.');
    }

    public function toggleStatus(Request $request, string $id)
    {
        $cmsPage = CmsPage::where('id', $id)->orWhere('slug', $id)->firstOrFail();
        $cmsPage->is_active = !$cmsPage->is_active;
        $cmsPage->save();

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'is_active' => $cmsPage->is_active,
                'message' => 'Status updated successfully.'
            ]);
        }

        return back()->with('success', 'Status updated successfully.');
    }

    public function getOrCreatePage(string $slug): CmsPage
    {
        $defaults = [
            'privacy-policy' => [
                'title' => 'Privacy Policy',
                'content' => '<h2>Privacy Policy</h2><p>Write your privacy policy here.</p>',
            ],
            'terms-and-conditions' => [
                'title' => 'Terms & Conditions',
                'content' => '<h2>Terms & Conditions</h2><p>Write your terms and conditions here.</p>',
            ],
            'seller-guidelines' => [
                'title' => 'Seller Guidelines & Account Health',
                'content' => '<h2>Seller Guidelines & Policy Requirements</h2><p>To maintain high account health and uninterrupted selling privileges on SHNOUP, please ensure adherence to the following standards:</p><h3>1. Product Transparency & Video Accuracy</h3><p>Videos must accurately represent the product, its condition, and specifications without misleading visual edits or unverified claims.</p><h3>2. Brand Rights & Intellectual Property</h3><p>Only feature products, logos, and trademarks that you own or are legally authorized to distribute.</p><h3>3. Order Fulfillment & Dispute Management</h3><p>Ship orders promptly and maintain active communication with buyers to minimize cancellation and dispute rates.</p><h3>4. Prohibited Items & Community Standards</h3><p>Listings containing illegal products, hazardous materials, or explicit content will be removed immediately with account warnings issued.</p>',
            ],
        ];

        $page = CmsPage::query()->where('slug', $slug)->first();

        if ($page) {
            return $page;
        }

        if (! array_key_exists($slug, $defaults)) {
            return CmsPage::create([
                'title' => str($slug)->headline(),
                'slug' => $slug,
                'content' => '<h2>' . e(str($slug)->headline()) . '</h2><p>Write your content here.</p>',
                'is_active' => true,
            ]);
        }

        return CmsPage::firstOrCreate(
            ['slug' => $slug],
            array_merge($defaults[$slug], ['is_active' => true])
        );
    }
}
