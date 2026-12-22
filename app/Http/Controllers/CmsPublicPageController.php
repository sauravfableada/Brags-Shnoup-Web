<?php

namespace App\Http\Controllers;

use App\Models\CmsPage;
use Illuminate\Http\JsonResponse;

class CmsPublicPageController extends Controller
{
    public function show(string $slug)
    {
        $page = CmsPage::where('slug', $slug)->first();
        if (!$page) {
            $page = (new CmsPageController())->getOrCreatePage($slug);
        }

        return view('pages.cms', [
            'slug' => $slug,
            'page' => $page,
        ]);
    }

    public function api(string $slug): JsonResponse
    {
        $page = CmsPage::query()
            ->where('slug', $slug)
            ->where('is_active', true)
            ->first();

        if (!$page) {
            $page = (new CmsPageController())->getOrCreatePage($slug);
        }

        return response()->json([
            'success' => true,
            'data' => [
                'id' => $page->id,
                'title' => $page->title,
                'slug' => $page->slug,
                'content' => $page->content,
                'is_active' => $page->is_active,
                'updated_at' => optional($page->updated_at)->toDateString(),
            ],
        ]);
    }
}
