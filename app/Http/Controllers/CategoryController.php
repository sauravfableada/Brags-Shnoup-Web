<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;

class CategoryController extends Controller
{
    public function index(Request $request)
    {
        $format = $request->input('format', 'tree');
        $userId = intval($request->input('user_id'));

        $savedInterests = [];
        $user = auth('api')->user();
        if (!$user && $userId > 0) {
            $user = \App\Models\User::find($userId);
        }

        if ($user) {
            $savedInterests = is_string($user->user_interests) 
                ? json_decode($user->user_interests, true) 
                : $user->user_interests;
                
            if (is_string($savedInterests)) { // Handle double encoded JSON
                $savedInterests = json_decode($savedInterests, true);
            }
            
            $savedInterests = is_array($savedInterests) ? $savedInterests : [];
            $userId = $user->id; // Ensure userId is updated for later checks
        }

        $terms = Category::all();

        $categories = [];
        foreach ($terms as $term) {
            $interested = false;
            if ($userId > 0) {
                $interested = in_array(intval($term->id), $savedInterests);
            }

            $categories[] = [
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
                'status'  => 'success',
                'data'    => $categories,
            ], 200);
        }

        // Build hierarchical tree
        $categoryMap = [];
        foreach ($categories as $cat) {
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
            'status'  => 'success',
            'data'    => $tree,
        ], 200);
    }

    public function search(Request $request)
    {
        $query = $request->input('q', '');
        
        if (empty($query)) {
            return response()->json([
                'status' => 'success',
                'data' => [],
            ], 200);
        }

        $categories = Category::where('name', 'like', "%{$query}%")->get();
        
        $data = [];
        foreach ($categories as $cat) {
            $parentName = '';
            if ($cat->parent > 0) {
                $parent = Category::find($cat->parent);
                if ($parent) {
                    $parentName = $parent->name;
                }
            }
            
            $data[] = [
                'id' => $cat->id,
                'name' => $cat->name,
                'parent_id' => $cat->parent,
                'parent_name' => $parentName,
                'display_name' => $parentName ? "{$parentName} > {$cat->name}" : $cat->name,
            ];
        }

        return response()->json([
            'status' => 'success',
            'data' => $data,
        ], 200);
    }

    /**
     * Clear all selected categories (user_interests) for a user.
     * Supports POST/DELETE /wp-json/brags/v1/customer/categories/clear?user_id=155
     */
    public function clearUserCategories(Request $request)
    {
        $userId = intval($request->input('user_id', 0));
        $user = auth('api')->user();
        if (!$user && $userId > 0) {
            $user = \App\Models\User::find($userId);
        }

        if (!$user) {
            return response()->json([
                'status'  => 'error',
                'message' => 'User not found.',
            ], 404);
        }

        $user->user_interests = [];
        $user->save();

        return response()->json([
            'status'  => 'success',
            'message' => 'All selected categories have been cleared.',
            'user_id' => $user->id,
        ], 200);
    }    
}
