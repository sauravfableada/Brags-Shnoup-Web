<?php

namespace App\Http\Controllers;

use App\Models\SupportFaq;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AdminSupportFaqController extends Controller
{
    public function index(Request $request)
    {
        $query = SupportFaq::orderBy('sort_order', 'asc')->orderBy('created_at', 'desc');

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('topic_slug', 'like', "%{$search}%")
                  ->orWhere('keywords', 'like', "%{$search}%")
                  ->orWhere('reply', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $status = $request->input('status');
            if ($status === 'active') {
                $query->where('is_active', true);
            } elseif ($status === 'inactive') {
                $query->where('is_active', false);
            }
        }

        $faqs = $query->paginate(15)->withQueryString();
        return view('admin.support.faqs.index', compact('faqs'));
    }

    public function create()
    {
        return view('admin.support.faqs.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'         => 'required|string|max:255',
            'topic_slug'    => 'nullable|string|max:255|unique:support_faqs,topic_slug',
            'keywords'      => 'nullable|string',
            'reply'         => 'required|string',
            'quick_replies' => 'nullable|string',
            'sort_order'    => 'nullable|integer',
            'is_active'     => 'nullable|boolean',
        ]);

        $topicSlug = !empty($validated['topic_slug'])
            ? Str::slug($validated['topic_slug'], '_')
            : Str::slug($validated['title'], '_');

        SupportFaq::create([
            'topic_slug'    => $topicSlug,
            'title'         => $validated['title'],
            'keywords'      => $validated['keywords'] ?? '',
            'reply'         => $validated['reply'],
            'quick_replies' => $validated['quick_replies'] ?? '',
            'sort_order'    => $validated['sort_order'] ?? 0,
            'is_active'     => $request->has('is_active') ? true : false,
        ]);

        return redirect()->route('admin.support.faqs.index')->with('success', 'Support Help Topic / FAQ created successfully.');
    }

    public function edit($id)
    {
        $faq = SupportFaq::findOrFail($id);
        return view('admin.support.faqs.edit', compact('faq'));
    }

    public function update(Request $request, $id)
    {
        $faq = SupportFaq::findOrFail($id);

        $validated = $request->validate([
            'title'         => 'required|string|max:255',
            'topic_slug'    => 'nullable|string|max:255|unique:support_faqs,topic_slug,' . $faq->id,
            'keywords'      => 'nullable|string',
            'reply'         => 'required|string',
            'quick_replies' => 'nullable|string',
            'sort_order'    => 'nullable|integer',
            'is_active'     => 'nullable|boolean',
        ]);

        $topicSlug = !empty($validated['topic_slug'])
            ? Str::slug($validated['topic_slug'], '_')
            : Str::slug($validated['title'], '_');

        $faq->update([
            'topic_slug'    => $topicSlug,
            'title'         => $validated['title'],
            'keywords'      => $validated['keywords'] ?? '',
            'reply'         => $validated['reply'],
            'quick_replies' => $validated['quick_replies'] ?? '',
            'sort_order'    => $validated['sort_order'] ?? 0,
            'is_active'     => $request->has('is_active') ? true : false,
        ]);

        return redirect()->route('admin.support.faqs.index')->with('success', 'Support Help Topic / FAQ updated successfully.');
    }

    public function destroy($id)
    {
        $faq = SupportFaq::findOrFail($id);
        $faq->delete();

        return redirect()->route('admin.support.faqs.index')->with('success', 'Support Help Topic / FAQ deleted successfully.');
    }

    public function toggleActive($id)
    {
        $faq = SupportFaq::findOrFail($id);
        $faq->is_active = !$faq->is_active;
        $faq->save();

        return redirect()->back()->with('success', "Status updated for '{$faq->title}'.");
    }
}
