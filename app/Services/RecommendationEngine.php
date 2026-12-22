<?php

namespace App\Services;

use App\Models\User;
use App\Models\Video;
use App\Models\VideoLike;
use App\Models\VideoView;
use App\Models\Brand;
use App\Models\Category;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class RecommendationEngine
{
    /**
     * Calculate and return the top recommended category IDs for a user based on their behavior.
     * 
     * @param User $user
     * @return array Array of category IDs ordered by score (highest first).
     */
    public function getUserAffinity(User $user): array
    {
        $categoryScores = [];

        // Helper to add points
        $addScore = function ($categoryId, $points) use (&$categoryScores) {
            if (!$categoryId) return;
            if (!isset($categoryScores[$categoryId])) {
                $categoryScores[$categoryId] = 0;
            }
            $categoryScores[$categoryId] += $points;
        };

        // 1. Explicit Interests (Base Score: +15)
        $interests = is_string($user->user_interests) ? json_decode($user->user_interests, true) : $user->user_interests;
        if (is_string($interests)) $interests = json_decode($interests, true);
        $interests = is_array($interests) ? $interests : [];
        foreach ($interests as $categoryId) {
            $addScore($categoryId, 15);
        }

        // 2. Basket Activity (+10)
        $basket = is_array($user->shnoup_basket) ? $user->shnoup_basket : json_decode($user->shnoup_basket, true) ?? [];
        if (!empty($basket)) {
            // Basket is array of items like ['video_id' => 1, 'added_at' => 123]
            $basketIds = array_map(function($item) {
                return is_array($item) && isset($item['video_id']) ? intval($item['video_id']) : intval($item);
            }, $basket);
            $basketIds = \Illuminate\Support\Arr::flatten($basketIds);
            
            if (!empty($basketIds)) {
                $videos = Video::whereIn('id', $basketIds)->get(['category_id']);
                foreach ($videos as $v) {
                    $addScore($v->category_id, 10);
                }
            }
        }

        // 3. Wishlist Activity (+8)
        $wishlist = is_array($user->shnoup_wishlist) ? $user->shnoup_wishlist : json_decode($user->shnoup_wishlist, true) ?? [];
        if (!empty($wishlist)) {
            $wishlistIds = \Illuminate\Support\Arr::flatten($wishlist);
            if (!empty($wishlistIds)) {
                $videos = Video::whereIn('id', $wishlistIds)->get(['category_id']);
                foreach ($videos as $v) {
                    $addScore($v->category_id, 8);
                }
            }
        }

        // 4. Likes (+5)
        $likedVideoIds = VideoLike::where('user_id', $user->id)
                                  ->orderBy('created_at', 'desc')
                                  ->take(50)
                                  ->pluck('video_id');
        if ($likedVideoIds->isNotEmpty()) {
            $videos = Video::whereIn('id', $likedVideoIds)->get(['category_id']);
            foreach ($videos as $v) {
                $addScore($v->category_id, 5);
            }
        }

        // 5. Followed Brands (+5)
        $follows = is_array($user->followed_brands) ? $user->followed_brands : json_decode($user->followed_brands, true) ?? [];
        if (!empty($follows)) {
            $flatFollows = \Illuminate\Support\Arr::flatten($follows);
            // Find categories frequently used by these brands
            $brandVideoCats = Video::whereIn('brand_id', $flatFollows)
                                   ->select('category_id')
                                   ->groupBy('category_id')
                                   ->take(20)
                                   ->pluck('category_id');
            foreach ($brandVideoCats as $categoryId) {
                $addScore($categoryId, 5);
            }
        }

        // 6. Time Spent Watching (+3)
        // Get recent views where watch time > 5 seconds
        $recentViews = VideoView::where('user_id', $user->id)
                                ->where('watched_seconds', '>', 5)
                                ->orderBy('created_at', 'desc')
                                ->take(50)
                                ->pluck('video_id');
        if ($recentViews->isNotEmpty()) {
            $videos = Video::whereIn('id', $recentViews)->get(['category_id']);
            foreach ($videos as $v) {
                $addScore($v->category_id, 3);
            }
        }

        // 7. Categories Viewed (+2)
        $recentCategories = is_array($user->recent_categories) ? $user->recent_categories : json_decode($user->recent_categories, true) ?? [];
        foreach ($recentCategories as $categoryId) {
            $addScore($categoryId, 2);
        }

        // 8. Searches (+3)
        $recentSearches = is_array($user->recent_searches) ? $user->recent_searches : json_decode($user->recent_searches, true) ?? [];
        if (!empty($recentSearches)) {
            // Find categories that match these search terms
            $matchingCategories = Category::where(function($q) use ($recentSearches) {
                foreach ($recentSearches as $term) {
                    $q->orWhere('name', 'LIKE', '%' . $term . '%');
                }
            })->pluck('id');
            foreach ($matchingCategories as $categoryId) {
                $addScore($categoryId, 3);
            }
        }

        // Sort categories by score descending
        arsort($categoryScores);

        // Return array of category IDs
        return array_keys($categoryScores);
    }
}
