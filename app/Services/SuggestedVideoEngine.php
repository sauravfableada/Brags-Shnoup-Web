<?php

namespace App\Services;

use App\Models\User;
use App\Models\Video;
use App\Models\Campaign;
use App\Models\CategorySynonym;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use App\Services\RecommendationEngine;

class SuggestedVideoEngine
{
    /**
     * Get multi-signal suggested videos feed for a customer.
     *
     * @param User $user
     * @param Request $request
     * @return array
     */
    public function getSuggestedVideos(User $user, Request $request): array
    {
        // 1. Extract request parameters
        $search   = trim((string) $request->input('search', $request->input('q', '')));
        $userLat  = $request->filled('latitude') ? (float) $request->input('latitude') : ($user->latitude ? (float) $user->latitude : null);
        $userLng  = $request->filled('longitude') ? (float) $request->input('longitude') : ($user->longitude ? (float) $user->longitude : null);
        $location = trim((string) $request->input('location', ''));
        $radiusRaw = $request->input('radius', '');
        $isUkWide = in_array(strtolower($location), ['uk-wide', 'uk_wide', 'uk wide']) || in_array(strtolower(trim((string) $radiusRaw)), ['uk-wide', 'uk_wide', 'uk wide']);
        $isWorldwide = (strtolower($location) === 'worldwide' || strtolower(trim((string) $radiusRaw)) === 'worldwide');
        $radius   = $request->filled('radius') && !$isUkWide && !$isWorldwide ? max(0.1, (float) $radiusRaw) : 50.0; // in km

        $page     = max(1, (int) $request->input('page', 1));
        $perPage  = max(1, min(100, (int) $request->input('per_page', $request->input('limit', 20))));
        
        // Parse requested category IDs (supports single int or comma-separated list: "42,43")
        $rawCategoryInput = $request->input('category_id', $request->input('category_ids'));
        $requestedCategoryIds = [];
        if (!empty($rawCategoryInput)) {
            if (is_array($rawCategoryInput)) {
                $requestedCategoryIds = array_filter(array_map('intval', Arr::flatten($rawCategoryInput)));
            } else {
                $parts = explode(',', (string) $rawCategoryInput);
                $requestedCategoryIds = array_filter(array_map('intval', $parts));
            }
        }
        $requestedChildCategoryId = $request->filled('child_category_id') ? intval($request->input('child_category_id')) : null;

        // Save incoming search query to customer's search history if authenticated
        if (!empty($search)) {
            $recent = is_array($user->recent_searches) ? $user->recent_searches : (json_decode($user->recent_searches, true) ?? []);
            if (!in_array($search, $recent)) {
                array_unshift($recent, $search);
                $user->recent_searches = array_slice($recent, 0, 20);
                $user->save();
            }
        }

        // 2. Resolve User Preferences & Signals
        $explicitInterests = is_array($user->user_interests) ? $user->user_interests : (json_decode($user->user_interests, true) ?? []);
        $explicitInterests = \Illuminate\Support\Arr::flatten(is_array($explicitInterests) ? $explicitInterests : []);

        $recommendationEngine = new RecommendationEngine();
        $aiSortedCategories = $recommendationEngine->getUserAffinity($user);

        $combinedCategoryIds = array_unique(array_merge($explicitInterests, $aiSortedCategories));

        $followedBrands = is_array($user->followed_brands) ? $user->followed_brands : (json_decode($user->followed_brands, true) ?? []);
        $followedBrands = \Illuminate\Support\Arr::flatten(is_array($followedBrands) ? $followedBrands : []);

        $swipedVideos = is_array($user->shnoup_swiped_videos) ? $user->shnoup_swiped_videos : (json_decode($user->shnoup_swiped_videos, true) ?? []);
        $wishlist     = is_array($user->shnoup_wishlist) ? $user->shnoup_wishlist : (json_decode($user->shnoup_wishlist, true) ?? []);
        $basket       = is_array($user->shnoup_basket) ? $user->shnoup_basket : (json_decode($user->shnoup_basket, true) ?? []);

        $basketIds = array_map(function ($item) {
            return is_array($item) && isset($item['video_id']) ? intval($item['video_id']) : intval($item);
        }, $basket);

        $excludedVideoIds = array_unique(\Illuminate\Support\Arr::flatten(array_merge($swipedVideos, $wishlist, $basketIds)));

        // 3. Active Boosted Campaign Video IDs
        $activeBoostedVideoIds = [];
        $activeCampaigns = Campaign::where('status', 'active')
            ->where('start_date', '<=', now())
            ->where('end_date', '>=', now())
            ->get();

        foreach ($activeCampaigns as $camp) {
            if (is_array($camp->video_ids)) {
                foreach ($camp->video_ids as $vidId) {
                    $activeBoostedVideoIds[] = intval($vidId);
                }
            }
        }
        $activeBoostedVideoIds = array_unique($activeBoostedVideoIds);

        // 4. Exclude suspended or banned sellers
        $bannedSellerIds = User::where(function($q) {
            $q->where('seller_status', 'suspended')
              ->orWhere('seller_status', 'banned')
              ->orWhere('pw_user_status', 'suspended')
              ->orWhere('pw_user_status', 'banned');
        })->pluck('id')->toArray();

        // 5. Build Primary Query
        $query = Video::with(['seller', 'brand', 'category', 'childCategory'])
            ->where('status', 'publish')
            ->whereNotNull('seller_id')
            ->where('seller_id', '>', 0)
            ->where(function ($q) {
                $q->where('media_type', '!=', Video::MEDIA_TYPE_WEB)
                  ->orWhereNull('media_type');
            });

        if ($isUkWide) {
            $query->where(function ($ukQ) {
                $ukQ->where(function ($vq) {
                    $vq->whereBetween('location_lat', [49.8, 60.9])
                       ->whereBetween('location_lng', [-8.7, 1.8]);
                })
                ->orWhere('location', 'like', '%UK%')
                ->orWhere('location', 'like', '%United Kingdom%')
                ->orWhereHas('seller', function ($sq) {
                    $sq->whereBetween('latitude', [49.8, 60.9])
                       ->whereBetween('longitude', [-8.7, 1.8]);
                });
            });
        } elseif (!$isWorldwide && $request->filled('latitude') && $request->filled('longitude') && $request->filled('radius')) {
            $latF = (float) $userLat;
            $lngF = (float) $userLng;
            $radF = (float) $radius;
            $query->whereNotNull('location_lat')
                  ->whereNotNull('location_lng')
                  ->whereRaw("(6371 * acos(least(1.0, cos(radians(?)) * cos(radians(location_lat)) * cos(radians(location_lng) - radians(?)) + sin(radians(?)) * sin(radians(location_lat))))) <= ?", [$latF, $lngF, $latF, $radF]);
        }

        if (!empty($bannedSellerIds)) {
            $query->whereNotIn('seller_id', $bannedSellerIds);
        }

        // Exclude onboarding demo videos
        $query->where(function ($q) {
            $q->where('is_onboarding_demo', false)
              ->orWhereNull('is_onboarding_demo');
        });

        // Exclude swiped/wishlisted/basket videos ONLY when not performing an explicit search
        if (!empty($excludedVideoIds) && empty($search)) {
            $query->whereNotIn('id', $excludedVideoIds);
        }

        // Parse search query word tokens with natural language price & intent extraction
        $searchWords = [];
        $maxPrice = null;
        $minPrice = null;

        if (!empty($search)) {
            $parsedSearch = $search;
            if (preg_match('/(?:under|below|less than|max|cheaper than|<)\s*[\x{00A3}\$€]?\s*(\d+(?:\.\d+)?)/iu', $parsedSearch, $mPrice)) {
                $maxPrice = (float) $mPrice[1];
                $parsedSearch = trim(preg_replace('/(?:under|below|less than|max|cheaper than|<)\s*[\x{00A3}\$€]?\s*\d+(?:\.\d+)?/iu', ' ', $parsedSearch));
            }

            if (preg_match('/(?:over|above|more than|min|>)\s*[\x{00A3}\$€]?\s*(\d+(?:\.\d+)?)/iu', $parsedSearch, $mMinPrice)) {
                $minPrice = (float) $mMinPrice[1];
                $parsedSearch = trim(preg_replace('/(?:over|above|more than|min|>)\s*[\x{00A3}\$€]?\s*\d+(?:\.\d+)?/iu', ' ', $parsedSearch));
            }

            $words = array_filter(explode(' ', preg_replace('/[^\w\s]/', ' ', strtolower($parsedSearch))));
            $stopWords = ['in', 'at', 'for', 'with', 'and', 'or', 'the', 'a', 'an', 'me', 'near', 'by', 'sale', 'deal', 'deals', 'find'];
            $searchWords = array_values(array_filter($words, function($w) use ($stopWords) {
                return strlen(trim($w)) >= 2 && !in_array(strtolower(trim($w)), $stopWords);
            }));

            if (empty($searchWords)) {
                $rawWords = array_filter(explode(' ', preg_replace('/[^\w\s]/', ' ', strtolower($search))));
                $searchWords = array_values(array_filter($rawWords, fn($w) => strlen(trim($w)) >= 2));
            }

            // Category Synonyms lookup for search query (safely checked)
            $matchingSynonymCatIds = [];
            try {
                if (class_exists(\App\Models\CategorySynonym::class) && Schema::hasTable('category_synonyms')) {
                    $matchingSynonymCatIds = CategorySynonym::where(function($sq) use ($search, $searchWords) {
                        $sq->where('synonym', 'like', "%{$search}%");
                        foreach ($searchWords as $w) {
                            $sq->orWhere('synonym', 'like', "%{$w}%");
                        }
                    })->pluck('category_id')->toArray();
                }
            } catch (\Throwable $e) {
                $matchingSynonymCatIds = [];
            }

            // MANDATORY SEARCH FILTER: Returned videos MUST match search query or its word tokens across metadata!
            $query->where(function ($sq) use ($search, $searchWords, $matchingSynonymCatIds) {
                $sq->where('caption', 'like', "%{$search}%")
                   ->orWhere('keywords', 'like', "%{$search}%")
                   ->orWhere('description', 'like', "%{$search}%")
                   ->orWhere('item_reference', 'like', "%{$search}%")
                   ->orWhere('location', 'like', "%{$search}%")
                   ->orWhereHas('brand', function ($bq) use ($search) {
                       $bq->where('name', 'like', "%{$search}%");
                   })
                   ->orWhereHas('category', function ($cq) use ($search) {
                       $cq->where('name', 'like', "%{$search}%");
                   })
                   ->orWhereHas('childCategory', function ($ccq) use ($search) {
                       $ccq->where('name', 'like', "%{$search}%");
                   })
                   ->orWhereHas('seller', function ($sellerQ) use ($search) {
                       $sellerQ->where('dokan_store_name', 'like', "%{$search}%")
                               ->orWhere('name', 'like', "%{$search}%");
                   });

                if (!empty($matchingSynonymCatIds)) {
                    $sq->orWhereIn('category_id', $matchingSynonymCatIds)
                       ->orWhereIn('child_category_id', $matchingSynonymCatIds);
                }

                foreach ($searchWords as $word) {
                    $sq->orWhere('caption', 'like', "%{$word}%")
                       ->orWhere('keywords', 'like', "%{$word}%")
                       ->orWhere('description', 'like', "%{$word}%")
                       ->orWhere('location', 'like', "%{$word}%")
                       ->orWhereHas('brand', function ($bq) use ($word) {
                           $bq->where('name', 'like', "%{$word}%");
                       })
                       ->orWhereHas('category', function ($cq) use ($word) {
                           $cq->where('name', 'like', "%{$word}%");
                       })
                       ->orWhereHas('childCategory', function ($ccq) use ($word) {
                           $ccq->where('name', 'like', "%{$word}%");
                       });
                }
            });

            // Natural language price filters on suggested videos
            if ($maxPrice !== null) {
                $query->where(function ($pq) use ($maxPrice) {
                    $pq->where('price', '<=', $maxPrice)
                       ->orWhereNull('price')
                       ->orWhere('price', '0.00');
                });
            }
            if ($minPrice !== null) {
                $query->where(function ($pq) use ($minPrice) {
                    $pq->where('price', '>=', $minPrice);
                });
            }
        }

        // Apply Hard Category Filter ONLY if explicitly requested
        if (!empty($requestedCategoryIds)) {
            // Expand requested categories to also include their child subcategories
            $allCategoryTargetIds = $requestedCategoryIds;
            try {
                $childIds = \App\Models\Category::whereIn('parent', $requestedCategoryIds)->pluck('id')->toArray();
                if (!empty($childIds)) {
                    $allCategoryTargetIds = array_unique(array_merge($allCategoryTargetIds, $childIds));
                }
            } catch (\Throwable $e) {
                // Ignore if category table unavailable
            }

            $query->where(function ($q) use ($allCategoryTargetIds, $requestedChildCategoryId) {
                $q->whereIn('category_id', $allCategoryTargetIds)
                  ->orWhereIn('child_category_id', $allCategoryTargetIds);
                if ($requestedChildCategoryId > 0) {
                    $q->orWhere('child_category_id', $requestedChildCategoryId);
                }
            });
        } elseif ($requestedChildCategoryId > 0) {
            $query->where('child_category_id', $requestedChildCategoryId);
        } elseif (empty($search)) {
            $query->where(function ($q) use ($combinedCategoryIds, $activeBoostedVideoIds, $followedBrands) {
                if (!empty($combinedCategoryIds)) {
                    $q->whereIn('category_id', $combinedCategoryIds)
                      ->orWhereIn('child_category_id', $combinedCategoryIds);
                }
                if (!empty($activeBoostedVideoIds)) {
                    $q->orWhereIn('id', $activeBoostedVideoIds);
                }
                if (!empty($followedBrands)) {
                    $q->orWhereIn('brand_id', $followedBrands);
                }
            });
        }

        // 6. Build Multi-Signal Priority SQL Scoring
        $scoreComponents = [];
        $bindings = [];

        // Signal A: Boosted Videos (+500 pts on home feed, scaled down to +30 pts during active search)
        if (!empty($activeBoostedVideoIds)) {
            $placeholders = implode(',', array_fill(0, count($activeBoostedVideoIds), '?'));
            $boostWeight = !empty($search) ? 30 : 500;
            $scoreComponents[] = "CASE WHEN id IN ($placeholders) THEN {$boostWeight} ELSE 0 END";
            $bindings = array_merge($bindings, $activeBoostedVideoIds);
        }

        // Signal B: Explicit Search Query Relevance Matches
        if (!empty($search)) {
            $searchTerm = '%' . $search . '%';

            // Full phrase match across title, description, keywords, item reference (+800 pts)
            $scoreComponents[] = "CASE WHEN (caption LIKE ? OR keywords LIKE ? OR description LIKE ? OR item_reference LIKE ?) THEN 800 ELSE 0 END";
            $bindings[] = $searchTerm;
            $bindings[] = $searchTerm;
            $bindings[] = $searchTerm;
            $bindings[] = $searchTerm;

            // Brand / Category match (+1000 pts)
            $matchingBrandIds = \App\Models\Brand::where('name', 'like', $searchTerm)->pluck('id')->toArray();
            if (!empty($matchingBrandIds)) {
                $bPlaceholders = implode(',', array_fill(0, count($matchingBrandIds), '?'));
                $scoreComponents[] = "CASE WHEN brand_id IN ($bPlaceholders) THEN 1000 ELSE 0 END";
                $bindings = array_merge($bindings, $matchingBrandIds);
            }

            $matchingCatIds = \App\Models\Category::where('name', 'like', $searchTerm)->pluck('id')->toArray();
            $matchingCatIds = array_unique(array_merge($matchingCatIds, $matchingSynonymCatIds));
            if (!empty($matchingCatIds)) {
                $cPlaceholders = implode(',', array_fill(0, count($matchingCatIds), '?'));
                $scoreComponents[] = "CASE WHEN (category_id IN ($cPlaceholders) OR child_category_id IN ($cPlaceholders)) THEN 1000 ELSE 0 END";
                $bindings = array_merge($bindings, $matchingCatIds, $matchingCatIds);
            }

            // Word token match for multi-word queries (+400 pts per matching word)
            foreach ($searchWords as $wordClean) {
                $scoreComponents[] = "CASE WHEN (caption LIKE ? OR keywords LIKE ? OR description LIKE ? OR location LIKE ?) THEN 400 ELSE 0 END";
                $wTerm = '%' . $wordClean . '%';
                $bindings[] = $wTerm;
                $bindings[] = $wTerm;
                $bindings[] = $wTerm;
                $bindings[] = $wTerm;
            }
        }

        // Signal C: Customer Search History Match (+100 pts)
        $recentSearches = is_array($user->recent_searches) ? $user->recent_searches : (json_decode($user->recent_searches, true) ?? []);
        if (!empty($recentSearches) && is_array($recentSearches)) {
            $historyCases = [];
            foreach (array_slice($recentSearches, 0, 5) as $histTerm) {
                $histTermClean = trim((string) $histTerm);
                if (strlen($histTermClean) >= 2) {
                    $historyCases[] = "caption LIKE ? OR keywords LIKE ?";
                    $bindings[] = '%' . $histTermClean . '%';
                    $bindings[] = '%' . $histTermClean . '%';
                }
            }
            if (!empty($historyCases)) {
                $scoreComponents[] = "CASE WHEN (" . implode(' OR ', $historyCases) . ") THEN 100 ELSE 0 END";
            }
        }

        // Signal D: Category Interest Match (+80 pts)
        if (!empty($combinedCategoryIds)) {
            $catPlaceholders = implode(',', array_fill(0, count($combinedCategoryIds), '?'));
            $scoreComponents[] = "CASE WHEN (category_id IN ($catPlaceholders) OR child_category_id IN ($catPlaceholders)) THEN 80 ELSE 0 END";
            $bindings = array_merge($bindings, $combinedCategoryIds, $combinedCategoryIds);
        }

        // Signal E: Distance / Radius Proximity Boost (up to +150 pts on home feed, capped at +20 pts during search)
        if ($userLat !== null && $userLng !== null) {
            $lat = (float) $userLat;
            $lng = (float) $userLng;
            $rad = (float) $radius;
            $maxProx = !empty($search) ? 20 : 150;

            $haversineSql = "(6371 * acos(least(1.0, cos(radians($lat)) * cos(radians(location_lat)) * cos(radians(location_lng) - radians($lng)) + sin(radians($lat)) * sin(radians(location_lat)))))";
            $scoreComponents[] = "CASE WHEN (location_lat IS NOT NULL AND location_lng IS NOT NULL AND $haversineSql <= $rad) THEN LEAST({$maxProx}, (150 - $haversineSql)) ELSE 0 END";
        }

        // Signal F: Social Engagement Tie-Breaker (+1 to +20 pts on home feed, capped at +10 pts during search)
        $maxSocial = !empty($search) ? 10 : 20;
        $scoreComponents[] = "LEAST({$maxSocial}, (COALESCE(likes, 0) * 0.2) + (COALESCE(views, 0) * 0.01))";

        // Build final ORDER BY raw expression
        $orderSql = "(" . implode(" + ", $scoreComponents) . ") DESC, RAND()";

        $query->orderByRaw($orderSql, $bindings);

        // 7. Paginate Memory-Safely directly on Database Query
        $paginatedVideos = $query->paginate($perPage, ['*'], 'page', $page);

        // 8. Fallback Strategy if feed is empty (ONLY when not performing an explicit search)
        if ($paginatedVideos->isEmpty() && empty($search)) {
            $fallbackQuery = Video::with(['seller', 'brand', 'category'])
                ->where('status', 'publish')
                ->whereNotNull('seller_id')
                ->where('seller_id', '>', 0);

            if ($isUkWide) {
                $fallbackQuery->where(function ($ukQ) {
                    $ukQ->where(function ($vq) {
                        $vq->whereBetween('location_lat', [49.8, 60.9])
                           ->whereBetween('location_lng', [-8.7, 1.8]);
                    })
                    ->orWhere('location', 'like', '%UK%')
                    ->orWhere('location', 'like', '%United Kingdom%');
                });
            } elseif (!$isWorldwide && $request->filled('latitude') && $request->filled('longitude') && $request->filled('radius')) {
                $latF = (float) $userLat;
                $lngF = (float) $userLng;
                $radF = (float) $radius;
                $fallbackQuery->whereNotNull('location_lat')
                    ->whereNotNull('location_lng')
                    ->whereRaw("(6371 * acos(least(1.0, cos(radians(?)) * cos(radians(location_lat)) * cos(radians(location_lng) - radians(?)) + sin(radians(?)) * sin(radians(location_lat))))) <= ?", [$latF, $lngF, $latF, $radF]);
            }
            $fallbackQuery->where(function ($q) {
                    $q->where('is_onboarding_demo', false)
                      ->orWhereNull('is_onboarding_demo');
                });

            if (!empty($bannedSellerIds)) {
                $fallbackQuery->whereNotIn('seller_id', $bannedSellerIds);
            }

            // Re-apply score ordering on fallback query without swiped exclusion
            $fallbackQuery->orderByRaw($orderSql, $bindings);

            $paginatedVideos = $fallbackQuery->paginate($perPage, ['*'], 'page', 1);
        }

        return [
            'paginated' => $paginatedVideos,
            'wishlist'  => $wishlist,
            'basket_ids'=> $basketIds,
        ];
    }
}
