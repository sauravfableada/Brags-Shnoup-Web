<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\User;

class InterestController extends Controller
{
    // GET /customer/interests (Public/Optional Auth)
    public function index(Request $request)
    {
        $format = $request->input('format', 'tree');
        $terms = Category::where('slug', '!=', 'uncategorized')->get();
        
        $user = auth('api')->user();
        if (!$user && $request->filled('user_id')) {
            $user = User::find($request->input('user_id'));
        }

        $savedInterests = [];
        if ($user) {
            $interests = is_string($user->user_interests) 
                ? json_decode($user->user_interests, true) 
                : $user->user_interests;
                
            if (is_string($interests)) {
                $interests = json_decode($interests, true);
            }
            
            $savedInterests = is_array($interests) ? $interests : [];
        }

        $interests = [];
        foreach ($terms as $term) {
            $interested = in_array(intval($term->id), $savedInterests);

            $interests[] = [
                'id'          => $term->id,
                'name'        => $term->name,
                'slug'        => $term->slug,
                'parent'      => $term->parent,
                'description' => $term->description,
                'count'       => $term->count,
                'image'       => $term->image ?: url('/wp-content/uploads/woocommerce-placeholder-430x430.png'),
                'icon'        => $term->icon ?: url('/wp-content/uploads/woocommerce-placeholder-430x430.png'),
                'interested'  => $interested,
            ];
        }

        if ($format === 'flat') {
            return response()->json([
                // 'status'  => 'success',
                // 'data'    => $interests,
                'status'        => 'success',
                'data'          => $interests,
                'search_values' => $user ? ($user->recent_searches ?: []) : [],
                'recent_searches' => $user ? ($user->recent_searches ?: []) : [],
            ], 200);
        }

        // Build hierarchical tree
        $categoryMap = [];
        foreach ($interests as $cat) {
            $cat['children'] = [];
            $categoryMap[$cat['id']] = $cat;
        }

        $tree = [];
        foreach ($categoryMap as $id => &$cat) {
            $parentId = $cat['parent'];
            if ($parentId == 0) {
                $tree[] = &$cat;
            } else {
                if (isset($categoryMap[$parentId])) {
                    $categoryMap[$parentId]['children'][] = &$cat;
                } else {
                    $tree[] = &$cat;
                }
            }
        }

        return response()->json([
            // 'status'  => 'success',
            // 'data'    => $tree,
            'status'        => 'success',
            'data'          => $tree,
            'search_values' => $user ? ($user->recent_searches ?: []) : [],
            'recent_searches' => $user ? ($user->recent_searches ?: []) : [],
        ], 200);
    }

    // POST /customer/interests (JWT Auth)
    public function save(Request $request)
    {
        $user = $request->user();
        $interestIds = $request->input('interests', $request->input('interest_ids', []));

        if (is_string($interestIds)) {
            $decoded = json_decode($interestIds, true);
            if (is_array($decoded)) {
                $interestIds = $decoded;
            } elseif (trim($interestIds) === '') {
                $interestIds = [];
            } else {
                $interestIds = explode(',', $interestIds);
            }
        }

        if (!is_array($interestIds)) {
            $interestIds = empty($interestIds) ? [] : [$interestIds];
        }

        $interestIds = array_values(array_filter(array_map(function($item) {
            if (is_array($item)) {
                return isset($item['id']) ? intval($item['id']) : (isset($item[0]) ? intval($item[0]) : 0);
            }
            return intval($item);
        }, $interestIds)));
        $user->user_interests = $interestIds;

        
        // Store customer search value(s) if provided in request
        $searchValue = $request->input('search_value', 
            $request->input('search', 
                $request->input('query', 
                    $request->input('search_query', 
                        $request->input('recent_searches', 
                            $request->input('search_terms', null)
                        )
                    )
                )
            )
        );

        if (!empty($searchValue)) {
            $newSearches = [];
            if (is_string($searchValue)) {
                $decoded = json_decode($searchValue, true);
                if (is_array($decoded)) {
                    $newSearches = $decoded;
                } else {
                    $newSearches = array_map('trim', explode(',', $searchValue));
                }
            } elseif (is_array($searchValue)) {
                $newSearches = $searchValue;
            }

            $currentSearches = is_string($user->recent_searches) 
                ? json_decode($user->recent_searches, true) 
                : ($user->recent_searches ?: []);

            if (!is_array($currentSearches)) {
                $currentSearches = [];
            }

            foreach ($newSearches as $term) {
                if (is_string($term) && trim($term) !== '') {
                    $cleanTerm = trim($term);
                    $currentSearches = array_values(array_diff($currentSearches, [$cleanTerm]));
                    array_unshift($currentSearches, $cleanTerm);
                }
            }

            $user->recent_searches = array_slice($currentSearches, 0, 50);
        }

        $user->save();

        return response()->json([
            // 'status'  => 'success',
            // 'message' => 'Interests saved successfully.',
            'status'        => 'success',
            'message'       => 'Interests saved successfully.',
            'interests'     => $user->user_interests,
            'search_values' => $user->recent_searches ?: [],
            'recent_searches' => $user->recent_searches ?: [],
        ], 200);
    }

    // GET /customer/interests/saved (JWT Auth)
    public function getSaved(Request $request)
    {
        $user = $request->user();
        $savedIds = $user->user_interests ?: [];

        $terms = Category::whereIn('id', $savedIds)->get();

        $interests = [];
        foreach ($terms as $term) {
            $interests[] = [
                'id'          => $term->id,
                'name'        => $term->name,
                'slug'        => $term->slug,
                'parent'      => $term->parent,
                'description' => $term->description,
                'count'       => $term->count,
                'image'       => $term->image ?: url('/wp-content/uploads/woocommerce-placeholder-430x430.png'),
                'icon'        => $term->icon ?: url('/wp-content/uploads/woocommerce-placeholder-430x430.png'),
                'interested'  => true,
            ];
        }

        return response()->json([
            // 'status'  => 'success',
            // 'data'    => $interests,
            'status'        => 'success',
            'data'          => $interests,
            'search_values' => is_array($savedSearches) ? $savedSearches : [],
            'recent_searches' => is_array($savedSearches) ? $savedSearches : [],
        ], 200);
    }

    // DELETE /customer/interests (JWT Auth)
    public function delete(Request $request)
    {
        $user = $request->user();
        // $params = $request->json()->all();
        $params = $request->json()->all() ?: $request->all();
        $interestIds = $params['interests'] ?? $params['interest_ids'] ?? [];

        if (is_string($interestIds)) {
            $decoded = json_decode($interestIds, true);
            if (is_array($decoded)) {
                $interestIds = $decoded;
            } else {
                $interestIds = explode(',', $interestIds);
            }
        }

        if (!is_array($interestIds)) {
            $interestIds = empty($interestIds) ? [] : [$interestIds];
        }

        $interestIds = array_map('intval', $interestIds);
        $current = $user->user_interests ?: [];
        $updated = array_diff($current, $interestIds);
        $user->user_interests = array_values($updated);

        // Delete search values if passed
        $searchValue = $params['search_value'] ?? $params['search'] ?? $params['recent_searches'] ?? $params['search_terms'] ?? null;
        if (!empty($searchValue)) {
            $removeSearches = is_array($searchValue) ? $searchValue : [$searchValue];
            if (is_string($searchValue) && str_contains($searchValue, ',')) {
                $removeSearches = array_map('trim', explode(',', $searchValue));
            }
            $currentSearches = is_string($user->recent_searches)
                ? json_decode($user->recent_searches, true)
                : ($user->recent_searches ?: []);
            if (is_array($currentSearches)) {
                $user->recent_searches = array_values(array_diff($currentSearches, $removeSearches));
            }
        }

        $user->save();

        return response()->json([
            // 'status'  => 'success',
            // 'message' => 'Interests removed successfully.',
            'status'        => 'success',
            'message'       => 'Interests removed successfully.',
            'interests'     => $user->user_interests,
            'search_values' => is_array($savedSearches) ? $savedSearches : [],
            'recent_searches' => is_array($savedSearches) ? $savedSearches : [],
        ], 200);
    }
}
