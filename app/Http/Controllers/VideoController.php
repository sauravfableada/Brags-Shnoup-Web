<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Video;
use App\Models\Brand;
use App\Models\User;
use App\Models\Category;
use App\Models\Campaign;
use App\Models\ContentReport;
use App\Models\VideoLike;
use App\Services\NotificationService;
use Illuminate\Support\Str;


class VideoController extends Controller
{
    /**
     * Public accessor for buildVideoData, allowing other controllers to reuse this logic.
     */
    public function buildVideoDataPublic(Video $video, $userId = 0)
    {
        return $this->buildVideoData($video, $userId);
    }

    /**
     * Build WhatsApp click-to-chat URL if a number is available.
     */
    public static function buildWhatsAppUrl(?string $number, ?Video $video = null): ?string
    {
        if (empty($number)) {
            return null;
        }
        $clean = preg_replace('/[^0-9]/', '', $number);
        if (empty($clean)) {
            return null;
        }
        // Normalize UK number if entered with local leading 0 after 44
        if (str_starts_with($clean, '440') && strlen($clean) === 13) {
            $clean = '44' . substr($clean, 3);
        }
        $title = $video ? ($video->caption ?: ('SHNOUP #' . $video->id)) : '';
        $text = !empty($title) ? "Hi, I'm interested in '{$title}' on SHNOUP." : "Hi, I'm interested in your product on SHNOUP.";
        return 'https://wa.me/' . $clean . '?text=' . rawurlencode($text);
    }
    
    public static function normalizeWhatsAppNumber(\Illuminate\Http\Request $request): void
    {
        $code = trim($request->input('whatsapp_country_code') ?? '');
        $local = trim($request->input('whatsapp_local_number') ?? '');
        $waNum = trim($request->input('whatsapp_number') ?? '');

        if ($local !== '') {
            $code = $code ?: '+44';
            $codeDigits = preg_replace('/[^0-9]/', '', $code);
            $numDigits = preg_replace('/[^0-9]/', '', $local);
            if (!empty($codeDigits) && str_starts_with($numDigits, $codeDigits)) {
                $numDigits = substr($numDigits, strlen($codeDigits));
            }
            $numDigits = ltrim($numDigits, '0');
            if (!empty($numDigits)) {
                $request->merge(['whatsapp_number' => $code . ' ' . $numDigits]);
            } else {
                $request->merge(['whatsapp_number' => '']);
            }
        } elseif ($waNum !== '' && $code !== '') {
            $codeDigits = preg_replace('/[^0-9]/', '', $code);
            $numDigits = preg_replace('/[^0-9]/', '', $waNum);
            if (!empty($codeDigits) && !str_starts_with($numDigits, $codeDigits) && !str_starts_with($waNum, '+')) {
                $numDigits = ltrim($numDigits, '0');
                $request->merge(['whatsapp_number' => $code . ' ' . $numDigits]);
            }
        } elseif ($waNum !== '' && preg_match('/^0[0-9]{8,12}$/', $waNum)) {
            $request->merge(['whatsapp_number' => '+44 ' . ltrim($waNum, '0')]);
        }
    }

    /**
     * Process, validate and resolve image attachments for Image Cards.
     * Accepts multipart file uploads (images[]) and pre-uploaded attachment IDs (image_attachment_ids[]).
     *
     * @param Request $request
     * @param Video|null $existingVideo
     * @return array{0: array<int>, 1: array<string>}|string Returns [attachmentIds, imageUrls] or error message string.
     */
    protected function handleImageCardUploads(Request $request, ?Video $existingVideo = null): array|string
    {
        $user = $request->user();
        $attachmentIds = [];
        $imageUrls = [];

        // 1. Process pre-uploaded attachment IDs (if provided)
        $incomingIds = $request->input('image_attachment_ids');
        if (is_string($incomingIds)) {
            $decoded = json_decode($incomingIds, true);
            if (is_array($decoded)) {
                $incomingIds = $decoded;
            } else {
                $incomingIds = array_filter(array_map('trim', explode(',', $incomingIds)));
            }
        }
        if (is_array($incomingIds)) {
            if (count($incomingIds) > 5) {
                return 'Image Cards must contain between 1 and 5 images.';
            }
            foreach ($incomingIds as $id) {
                $idInt = intval($id);
                if ($idInt > 0) {
                    $media = \App\Models\MediaUpload::find($idInt);
                    if ($media) {
                        $attachmentIds[] = $media->id;
                        $imageUrls[] = $media->url;
                    }
                }
            }
            if (!empty($incomingIds) && count($attachmentIds) !== count($incomingIds)) {
                return 'One or more specified image attachment IDs were not found.';
            }
        }

        // 2. Process directly uploaded image files (multipart images[] or image)
        $uploadedFiles = [];
        if ($request->hasFile('images')) {
            $files = $request->file('images');
            $uploadedFiles = is_array($files) ? $files : [$files];
        } elseif ($request->hasFile('image') && empty($attachmentIds)) {
            $uploadedFiles = [$request->file('image')];
        }

        $allowedMimes = ['image/jpeg', 'image/png', 'image/webp'];
        $maxBytes = 5 * 1024 * 1024; // 5MB

        foreach ($uploadedFiles as $file) {
            if (!$file->isValid()) {
                return 'One of the uploaded images is invalid.';
            }

            $mime = $file->getMimeType();
            if (!in_array($mime, $allowedMimes)) {
                return 'Invalid image format. Allowed formats: JPG, JPEG, PNG, WEBP.';
            }

            if ($file->getSize() > $maxBytes) {
                return 'Each image must not exceed 5MB.';
            }

            $relPath = $file->store('image_cards', 'public');
            $url = public_asset('storage/' . $relPath);

            $media = \App\Models\MediaUpload::create([
                'user_id'  => $user ? $user->id : 0,
                'type'     => \App\Models\MediaUpload::TYPE_IMAGE,
                'url'      => $url,
                'rel_path' => $relPath,
            ]);

            $attachmentIds[] = $media->id;
            $imageUrls[] = $url;
        }

        // 3. Fallback to existing video image attachments if updating and no new images provided
        if (empty($attachmentIds) && $existingVideo && $existingVideo->isImageCard()) {
            $existingIds = $existingVideo->image_attachment_ids;
            if (is_string($existingIds)) {
                $existingIds = json_decode($existingIds, true) ?: [];
            }
            if (is_array($existingIds) && !empty($existingIds)) {
                $existingIds = array_map('intval', $existingIds);
                $mediaRecords = \App\Models\MediaUpload::whereIn('id', $existingIds)->get()->keyBy('id');
                foreach ($existingIds as $id) {
                    if (isset($mediaRecords[$id])) {
                        $attachmentIds[] = $id;
                        $imageUrls[] = $mediaRecords[$id]->url;
                    }
                }
            }
            if (empty($imageUrls) && !empty($existingVideo->thumbnail_url)) {
                $imageUrls[] = $existingVideo->thumbnail_url;
            }
        }

        // 4. Validate image count: 1 <= count <= 5
        $count = count($attachmentIds);
        if ($count < 1 || $count > 5) {
            return 'Image Cards must contain between 1 and 5 images.';
        }

        return [$attachmentIds, $imageUrls];
    }

    private function buildVideoData(Video $video, $userId = 0)
    {
        $brand = Brand::find($video->brand_id);
        $seller = $video->seller_id ? User::find($video->seller_id) : null;
        $brandName = $brand ? $brand->name : '';

        // For Web Cards, use the website/brand name rather than 'Generic'
        if ($video->isWebCard()) {
            $brandName = $video->website_name ?: ($video->caption ?: 'Official Website');
        } elseif (empty($brandName)) {
            if ($seller && ($seller->is_unbranded || $seller->dokan_custom_brands_to_sell === 'Generic')) {
                $brandName = 'Generic';
            } else {
                $brandName = $video->brags_tag ?: 'Generic';
            }
        }

        $sellerAvatar = '';
        if ($video->isWebCard()) {
            $sellerAvatar = $video->thumbnail_url ?: asset('images/web_card_icon.png');
        } elseif ($brand && $brand->image_url) {
            $sellerAvatar = $brand->image_url;
        } elseif ($seller && $seller->avatar_url) {
            $sellerAvatar = $seller->avatar_url;
        }
        if (empty($sellerAvatar)) {
            $emailOrName = $seller ? $seller->email : ($brand ? $brand->name : 'seller');
            $sellerAvatar = 'https://secure.gravatar.com/avatar/' . md5(strtolower(trim($emailOrName)));
        }

        $isFollowed = false;
        $isLiked    = false;
        $isSaved    = false;   // Wishlist/bookmark — separate from Like
        if ($userId > 0) {
            $user = User::find($userId);
            if ($user) {
                // Brand follow state
                if (is_array($user->followed_brands)) {
                    $isFollowed = in_array($video->brand_id, $user->followed_brands);
                }
                // Wishlist (saved) state — from the shnoup_wishlist JSON store
                $wishlist = $user->shnoup_wishlist ?: [];
                $isSaved  = in_array($video->id, $wishlist);
            }
            // Like state — from the video_likes table
            $isLiked = VideoLike::where('video_id', $video->id)
                ->where('user_id', $userId)
                ->exists();
        }

        // Resolve video_url: direct column → MediaUpload lookup
        $videoUrl = $video->video_url ?: '';
        if (empty($videoUrl) && $video->video_media_id) {
            $videoMedia = \App\Models\MediaUpload::find($video->video_media_id);
            if ($videoMedia && $videoMedia->url) {
                $videoUrl = $videoMedia->url;
            }
        }

        // Resolve thumbnail_url: direct column → MediaUpload lookup
        $thumbnailUrl = $video->thumbnail_url ?: '';
        if (empty($thumbnailUrl) && $video->thumbnail_media_id) {
            $thumbMedia = \App\Models\MediaUpload::find($video->thumbnail_media_id);
            if ($thumbMedia && $thumbMedia->url) {
                $thumbnailUrl = $thumbMedia->url;
            }
        }

        // Web cards fallback to standardized SHNOUP Web Card globe icon
        if ($video->isWebCard() && (empty($thumbnailUrl) || str_ends_with($thumbnailUrl, 'logo.png'))) {
            $thumbnailUrl = asset('images/web_card_icon.png');
        }

        // Resolve media_type, images array, and attachment IDs
        $mediaType = $video->media_type ?: 'video';
        $images = [];
        $imageAttachmentIds = [];

        if ($video->isImageCard()) {
            $images = $video->getImageUrls();
            $imageAttachmentIds = $video->image_attachment_ids;
            if (is_string($imageAttachmentIds)) {
                $imageAttachmentIds = json_decode($imageAttachmentIds, true) ?: [];
            }
            if (!is_array($imageAttachmentIds)) {
                $imageAttachmentIds = [];
            }
            if (empty($thumbnailUrl) && !empty($images)) {
                $thumbnailUrl = $images[0];
            }
            $videoUrl = '';
            $videoAttachmentId = null;
            $thumbnailAttachmentId = $video->thumbnail_media_id ?: (!empty($imageAttachmentIds) ? $imageAttachmentIds[0] : $video->id);
        } else {
            $images = !empty($thumbnailUrl) ? [$thumbnailUrl] : [];
            $videoAttachmentId = $video->video_media_id ?: $video->id;
            $thumbnailAttachmentId = $video->thumbnail_media_id ?: $video->id;
        }

        // Check if there is an active boost campaign containing this video ID
        $isBoostActive = Campaign::where('status', 'active')
            ->where('start_date', '<=', now())
            ->where('end_date', '>', now())
            ->whereJsonContains('video_ids', $video->id)
            ->exists();

        $campaign = Campaign::whereJsonContains('video_ids', $video->id)->orderBy('created_at', 'desc')->first();

        // Resolve Category Names
        $category = Category::find($video->category_id);
        $categoryName = $category ? $category->name : '';

        $childCategory = Category::find($video->child_category_id);
        $childCategoryName = $childCategory ? $childCategory->name : '';

        return [
            'id'                      => $video->id,
            'media_type'              => $mediaType,
            'type'                    => $mediaType,
            'images'                  => $images,
            'image_attachment_ids'    => $imageAttachmentIds,
            'title'                   => $video->caption ?: 'SHNOUP #' . $video->id,
            'status'                  => $video->status,
            'brand'                   => $brandName,
            'brand_id'                => $video->brand_id,
            'brand_term_id'           => $video->brand_id,
            'seller_id'               => $video->seller_id,
            'brand_name'              => $brandName,
            'avatar_url'              => $sellerAvatar,
            'seller_avatar'           => $sellerAvatar,
            'is_followed'             => $isFollowed,
            'category_id'             => $video->category_id,
            'category_name'           => $categoryName,
            'child_category_id'       => $video->child_category_id,
            'child_category_name'     => $childCategoryName,
            'age_restriction'         => $video->age_restriction ?: 'all',
            'destination_link'        => $video->brags_tag ? static::resolveBragProductUrl($video->brags_tag) : ($video->destination_link ?: ''),
            'whatsapp_number'         => $video->whatsapp_number ?: '',
            'whatsapp_url'            => static::buildWhatsAppUrl($video->whatsapp_number, $video),
            'has_whatsapp'            => !empty($video->whatsapp_number),
            // Use real MediaUpload IDs so Flutter can pass them back for URL lookup
            'video_attachment_id'     => $videoAttachmentId,
            'video_url'               => $videoUrl,
            'thumbnail_attachment_id' => $thumbnailAttachmentId,
            'thumbnail_url'           => $thumbnailUrl,
            'overlays'                => [],
            'caption'                 => $video->caption ?: '',
            'description'             => $video->description ?: '',
            'price'                   => $this->formatPriceValue($video),
            'keywords'                => $video->keywords ?: '',
            'location'                => $video->location ?: '',
            'location_type'           => $video->location_type ?: null,
            'location_lat'            => $video->location_lat,
            'location_lng'            => $video->location_lng,
            'location_radius'         => $video->location_radius,
            'brags_tag'               => $video->brags_tag ?: '',
            'shnoupon_code'           => $video->shnoupon_code ?: '',
            'amazon_asin'             => static::sanitizeAmazonAsin($video->amazon_asin),
            'amazon_uk_url'           => static::buildAmazonProductUrl($video->amazon_asin),
            'buy_on_amazon_url'       => static::buildAmazonProductUrl($video->amazon_asin),
            'product_ids'             => $video->product_ids ?: [],
            'date'                    => $video->created_at ? $video->created_at->toIso8601String() : '',
            'item_reference'          => $video->item_reference ?: '',
            'product_reviews_link'    => $video->product_reviews_link ?: '',
            'audio_type'              => $video->audio_type ?: 'none',
            'audio_title'             => $video->audio_title ?: '',
            'audio_url'               => $video->audio_url ?: '',
            'audio_track_id'          => $video->audio_track_id ? (int) $video->audio_track_id : null,
            'audio_rights_confirmed'  => (bool) $video->audio_rights_confirmed,
            'is_boosted'              => $isBoostActive ? 'yes' : 'no',
            'boost_plan'              => $campaign ? $campaign->boost_plan : '',
            'boost_start_date'        => $campaign && $campaign->start_date ? $campaign->start_date->toIso8601String() : '',
            'boost_end_date'          => $campaign && $campaign->end_date ? $campaign->end_date->toIso8601String() : '',
            'boost_active'            => $isBoostActive,
            // Like (heart button) — completely separate from Wishlist
            'is_liked'                => $isLiked,
            'likes_count'             => (int) $video->likes,
            // Wishlist/Save (bookmark) — separate from Like
            'is_saved'                => $isSaved,
            'saves_count'             => (int) $video->saves,
            'comments_count'          => (int) $video->comments_count,
            'comments_enabled'        => (bool) $video->comments_enabled,
            'is_onboarding_demo'      => (bool) $video->is_onboarding_demo,
            'is_web_card'             => $video->isWebCard(),
            'website_name'            => $video->website_name ?: ($video->isWebCard() ? $video->caption : ''),
            'website_domain'          => $video->website_domain ?: '',
            'search_query'            => $video->search_query ?: '',
            'source_attribution'      => $video->source_attribution ?: '',
            'onboarding_step'        => $video->onboarding_order ? (int) $video->onboarding_order : null,
            'onboarding_action'      => match ((int) $video->onboarding_order) {
                1 => 'scroll',
                2 => 'wishlist',
                3 => 'basket',
                default => null,
            },
            'share_url'               => 'https://shnoup.com/share/' . $video->id,
        ];
    }

    /**
     * Interweave Web Cards into the video/image card feed.
     * Web Cards are inserted at spaced positions (e.g. after every 3 items).
     *
     * @param array $feed
     * @param iterable $webCards
     * @param int $userId
     * @param array $wishlist
     * @param array $basketIds
     * @return array
     */
    protected function interweaveWebCards(array $feed, $webCards, int $userId = 0, array $wishlist = [], array $basketIds = []): array
    {
        $cardsArray = [];
        foreach ($webCards as $card) {
            $cData = $this->buildVideoData($card, $userId);
            $cData['already_added_in_wishlist'] = in_array($card->id, $wishlist);
            $cData['already_added_in_basket']   = in_array($card->id, $basketIds);
            // Strictly disable comments, likes and shares for Web Cards per specification
            $cData['comments_enabled'] = false;
            $cData['likes_count']      = 0;
            $cData['comments_count']   = 0;
            $cardsArray[] = $cData;
        }

        if (empty($feed)) {
            return $cardsArray;
        }

        $result = [];
        $webIndex = 0;
        $totalWeb = count($cardsArray);

        // Insert first web card at position 2 (after 2 internal items), then every 4 items
        $insertionInterval = 3;
        foreach ($feed as $idx => $item) {
            $result[] = $item;
            if ($webIndex < $totalWeb && ($idx % $insertionInterval === 1 || $idx === count($feed) - 1)) {
                $result[] = $cardsArray[$webIndex++];
            }
        }

        // Append any remaining web cards
        while ($webIndex < $totalWeb) {
            $result[] = $cardsArray[$webIndex++];
        }

        return $result;
    }

    /**
     * Resolve Brags product URL given a Brag Tag or item reference.
     */
    public static function resolveBragProductUrl(?string $bragTag): string
    {
        if (empty($bragTag)) {
            return '';
        }

        $tag = trim($bragTag);

        try {
            if (config('database.connections.brags.database')) {
                $post = \Illuminate\Support\Facades\DB::connection('brags')
                    ->table('posts')
                    ->where('post_type', 'product')
                    ->where(function ($q) use ($tag) {
                        $q->where('post_name', strtolower($tag))
                          ->orWhere('post_title', 'like', "%{$tag}%");
                    })
                    ->where('post_status', 'publish')
                    ->first();

                if ($post && !empty($post->post_name)) {
                    return 'https://brags.co.uk/product/' . strtolower($post->post_name) . '/';
                }
            }
        } catch (\Throwable $e) {
            // Log or ignore DB connection issues gracefully
        }

        return 'https://brags.co.uk/product/' . strtolower($tag) . '/';
    }

    /**
     * Sanitize Amazon ASIN input (extract 10-char ASIN if full URL is entered).
     */
    public static function sanitizeAmazonAsin(?string $input): string
    {
        if (empty($input)) {
            return '';
        }
        $val = trim($input);
        if (preg_match('~/(?:dp|product)/([A-Z0-9]{10})~i', $val, $matches)) {
            return strtoupper($matches[1]);
        }
        if (preg_match('~\b([A-Z0-9]{10})\b~i', $val, $matches)) {
            return strtoupper($matches[1]);
        }
        return strtoupper($val);
    }

    /**
     * Build Amazon UK product URL from ASIN.
     */
    public static function buildAmazonProductUrl(?string $asin): string
    {
        $cleanAsin = static::sanitizeAmazonAsin($asin);
        if (empty($cleanAsin)) {
            return '';
        }
        return 'https://www.amazon.co.uk/dp/' . $cleanAsin . '/';
    }

    private function normalizePriceValue($value): ?string
    {
        if ($value === null || is_array($value) || is_object($value)) {
            return null;
        }

        $value = trim((string) $value);
        if ($value === '' || !is_numeric($value)) {
            return null;
        }

        return number_format((float) $value, 2, '.', '');
    }

    private function formatPriceValue(Video $video): string
    {
        $rawPrice = $video->getRawOriginal('price');

        if ($rawPrice === null || $rawPrice === '' || !is_numeric($rawPrice)) {
            return '';
        }

        $currency = $video->currency ?: 'GBP';
        $symbol = match (strtoupper($currency)) {
            'USD', '$' => '$',
            'EUR', '€' => '€',
            default     => '£',
        };

        return $symbol . number_format((float) $rawPrice, 2);
    }

    // GET /customer/videos/suggested (JWT Auth)
    public function suggested(Request $request)
    {
        $user = $request->user();

        // // The AI Recommendation Engine calculates dynamic interests based on behavior
        // // We will use this STRICTLY for sorting (prioritizing high-affinity content)
        // $recommendationEngine = new \App\Services\RecommendationEngine();
        // $aiSortedInterests = $recommendationEngine->getUserAffinity($user);

        // // However, the user explicitly requested that ONLY videos from their manually 
        // // selected categories (interested: true) should be returned in the feed.
        // $explicitInterests = is_string($user->user_interests) ? json_decode($user->user_interests, true) : $user->user_interests;
        // if (is_string($explicitInterests)) $explicitInterests = json_decode($explicitInterests, true);
        // $explicitInterests = is_array($explicitInterests) ? $explicitInterests : [];

        // // If AI returned nothing, fallback to explicit for sorting too
        // if (empty($aiSortedInterests)) {
        //     $aiSortedInterests = $explicitInterests;
        // }

        // $followedBrands = is_array($user->followed_brands) ? $user->followed_brands : json_decode($user->followed_brands, true) ?? [];
        // $swipedVideos = is_array($user->shnoup_swiped_videos) ? $user->shnoup_swiped_videos : json_decode($user->shnoup_swiped_videos, true) ?? [];
        // $wishlist = is_array($user->shnoup_wishlist) ? $user->shnoup_wishlist : json_decode($user->shnoup_wishlist, true) ?? [];
        // $basket = is_array($user->shnoup_basket) ? $user->shnoup_basket : json_decode($user->shnoup_basket, true) ?? [];

        // $basketIds = array_map(fn($item) => intval($item['video_id']), $basket);

        // // Exclude swiped videos, wishlist videos, and basket videos from suggestions
        // $excludedVideos = \Illuminate\Support\Arr::flatten(array_merge($swipedVideos, $wishlist, $basketIds));
        // $excludedVideos = array_unique($excludedVideos);

        // // Fetch active boosted video IDs to ensure they bypass interest filters and show at the top
        // $activeBoostedVideoIds = [];
        // $activeCampaigns = Campaign::where('status', 'active')
        //     ->where('start_date', '<=', now())
        //     ->where('end_date', '>=', now())
        //     ->get();
        // foreach ($activeCampaigns as $camp) {
        //     if (is_array($camp->video_ids)) {
        //         foreach ($camp->video_ids as $vidId) {
        //             $activeBoostedVideoIds[] = intval($vidId);
        //         }
        //     }
        // }
        // $activeBoostedVideoIds = array_unique($activeBoostedVideoIds);

        // // Get approved sellers
        // $approvedSellerIds = User::where('role', 'seller')
        //     ->where('pw_user_status', 'approved')
        //     ->where('seller_status', 'approved')
        //     ->pluck('id')->toArray();

        // $query = Video::where('status', 'publish')
        //     ->whereIn('seller_id', $approvedSellerIds);

        // // Exclude onboarding demo videos from regular query if user has completed onboarding, 
        // // or to avoid duplication if we manually prepend them below.
        // $query->where(function ($q) {
        //     $q->where('is_onboarding_demo', false)
        //         ->orWhereNull('is_onboarding_demo');
        // });

        // if (!empty($excludedVideos)) {
        //     $query->whereNotIn('id', $excludedVideos);
        // }

        // // Filter by user interests (explicit), boosted videos, or followed brand videos.
        // // We strictly filter categories as requested, BUT we always allow boosted videos 
        // // and followed brands to bypass this filter. The AI engine continues to influence 
        // // the user experience by dynamically sorting the results.
        // $flatUserInterests = \Illuminate\Support\Arr::flatten($explicitInterests);
        // $flatBoosted = \Illuminate\Support\Arr::flatten($activeBoostedVideoIds);
        // $flatFollowed = \Illuminate\Support\Arr::flatten($followedBrands);

        // $query->where(function ($q) use ($flatUserInterests, $flatBoosted, $flatFollowed) {
        //     // 1. Matches explicit categories
        //     if (!empty($flatUserInterests)) {
        //         $q->whereIn('category_id', $flatUserInterests)
        //             ->orWhereIn('child_category_id', $flatUserInterests);
        //     }
        //     // 2. OR is a boosted video
        //     if (!empty($flatBoosted)) {
        //         $q->orWhereIn('id', $flatBoosted);
        //     }
        //     // 3. OR is from a followed brand
        //     if (!empty($flatFollowed)) {
        //         $q->orWhereIn('brand_id', $flatFollowed);
        //     }

        //     // If the user has literally nothing (no interests, no follows, and no active boosts), 
        //     // the query will return nothing unless we handle it. But they want strict, so empty is fine.
        // });

        // // Sorting logic: Boosted > AI Interest Match Level > Random
        // $orderByRaw = [];
        // $bindings = [];

        // // 1. Boosted Videos (Highest Priority)
        // if (!empty($activeBoostedVideoIds)) {
        //     $placeholders = implode(',', array_fill(0, count($activeBoostedVideoIds), '?'));
        //     $orderByRaw[] = "(id IN ($placeholders)) DESC";
        //     $bindings = array_merge($bindings, $activeBoostedVideoIds);
        // }

        // // 2. High-Affinity AI Recommendations
        // // We order by the categories exactly in the order the Recommendation Engine ranked them.
        // if (!empty($aiSortedInterests)) {
        //     $orderByCases = [];
        //     foreach ($aiSortedInterests as $index => $categoryId) {
        //         // Higher score = lower index number. We assign weights (max index - current index)
        //         $weight = count($aiSortedInterests) - $index;
        //         $orderByCases[] = "WHEN category_id = ? THEN $weight";
        //         $orderByCases[] = "WHEN child_category_id = ? THEN $weight";
        //         $bindings[] = $categoryId;
        //         $bindings[] = $categoryId;
        //     }
        //     if (!empty($orderByCases)) {
        //         $caseSql = "CASE " . implode(' ', $orderByCases) . " ELSE 0 END DESC";
        //         $orderByRaw[] = $caseSql;
        //     }
        // }

        // // 3. Randomize within the groups (Random sellers/videos)
        // $orderByRaw[] = "RAND()";

        // if (!empty($orderByRaw)) {
        //     $query->orderByRaw(implode(', ', $orderByRaw), $bindings);
        // } else {
        //     $query->inRandomOrder();
        // }

        // // Apply pagination directly on the database query
        $suggestedEngine = new \App\Services\SuggestedVideoEngine();
        $result = $suggestedEngine->getSuggestedVideos($user, $request);

        $paginatedVideos = $result['paginated'];
        $wishlist        = $result['wishlist'];
        $basketIds       = $result['basket_ids'];

        $page = max(1, intval($request->input('page', 1)));
        // $perPage = max(1, min(100, intval($request->input('per_page', $request->input('limit', 20)))));

        // $paginatedVideos = $query->paginate($perPage, ['*'], 'page', $page);

        // // Fallback Strategy if feed is completely empty because they've swiped everything.
        // // We re-run the exact same query (preserving AI sorting) but WITHOUT the excluded videos filter.
        // if ($paginatedVideos->isEmpty()) {
        //     $fallbackQuery = clone $query;
        //     $fallbackQuery = Video::where('status', 'publish')
        //         ->whereIn('seller_id', $approvedSellerIds);

        //     $fallbackQuery->where(function ($q) {
        //         $q->where('is_onboarding_demo', false)
        //             ->orWhereNull('is_onboarding_demo');
        //     });

        //     $fallbackQuery->where(function ($q) use ($flatUserInterests, $flatBoosted, $flatFollowed) {
        //         // 1. Matches explicit categories
        //         if (!empty($flatUserInterests)) {
        //             $q->whereIn('category_id', $flatUserInterests)
        //                 ->orWhereIn('child_category_id', $flatUserInterests);
        //         }
        //         // 2. OR is a boosted video
        //         if (!empty($flatBoosted)) {
        //             $q->orWhereIn('id', $flatBoosted);
        //         }
        //         // 3. OR is from a followed brand
        //         if (!empty($flatFollowed)) {
        //             $q->orWhereIn('brand_id', $flatFollowed);
        //         }
        //     });

        //     // Re-apply sorting
        //     if (!empty($orderByRaw)) {
        //         $fallbackQuery->orderByRaw(implode(', ', $orderByRaw), $bindings);
        //     } else {
        //         $fallbackQuery->inRandomOrder();
        //     }

        //     $paginatedVideos = $fallbackQuery->paginate($perPage, ['*'], 'page', 1);
        // }

        $finalFeed = [];

        // If user has NOT completed onboarding and is requesting page 1, prepend demonstration videos
        if (!$user->is_onboarding_completed && $page == 1) {
            $demoVideos = Video::where('status', 'publish')
                ->where('is_onboarding_demo', true)
                ->orderBy('onboarding_order', 'asc')
                ->get();

            foreach ($demoVideos as $demoVid) {
                $vData = $this->buildVideoData($demoVid, $user->id);
                $vData['already_added_in_wishlist'] = in_array($demoVid->id, $wishlist);
                $vData['already_added_in_basket']   = in_array($demoVid->id, $basketIds);
                $finalFeed[] = $vData;
            }
        }

        foreach ($paginatedVideos as $video) {
            $videoData = $this->buildVideoData($video, $user->id);
            $videoData['already_added_in_wishlist'] = in_array($video->id, $wishlist);
            $videoData['already_added_in_basket'] = in_array($video->id, $basketIds);
            $finalFeed[] = $videoData;
        }

        // Interweave AI Search Web Cards if performing a search or query (page 1)
        $searchQuery = trim((string) $request->input('search', $request->input('q', '')));
        $requestedCat = $request->input('category_id', $request->input('category_ids'));
        if (!empty($searchQuery) && $page == 1) {
            $webCardService = new \App\Services\WebCardSearchService();
            $webCards = $webCardService->getWebCardsForQuery($searchQuery);
            // If category filtering is also requested, filter web cards by that category
            if ($webCards->isNotEmpty() && !empty($requestedCat)) {
                $targetCatIds = is_array($requestedCat) ? array_map('intval', \Illuminate\Support\Arr::flatten($requestedCat)) : array_map('intval', explode(',', (string) $requestedCat));
                $webCards = $webCards->filter(function ($card) use ($targetCatIds) {
                    return in_array((int)$card->category_id, $targetCatIds) || in_array((int)$card->child_category_id, $targetCatIds);
                });
            }
            if ($webCards->isNotEmpty()) {
                $finalFeed = $this->interweaveWebCards($finalFeed, $webCards, $user->id, $wishlist, $basketIds);
            }
        }

        return response()->json([
            'status'  => 'success',
            'message' => 'Suggested videos retrieved successfully.',
            'data'    => $finalFeed,
            'is_onboarding_completed' => (bool) $user->is_onboarding_completed,
        ], 200);
    }

    // POST /customer/onboarding/complete (JWT Auth)
    public function completeOnboarding(Request $request)
    {
        $user = $request->user();

        $user->is_onboarding_completed = true;

        // Purge any demonstration items automatically from Wishlist & Basket
        $demoVideoIds = Video::where('is_onboarding_demo', true)->pluck('id')->toArray();

        if (!empty($demoVideoIds)) {
            // Clean wishlist
            $wishlist = is_array($user->shnoup_wishlist) ? $user->shnoup_wishlist : (json_decode($user->shnoup_wishlist, true) ?? []);
            $updatedWishlist = array_values(array_filter($wishlist, fn($id) => !in_array(intval($id), $demoVideoIds)));
            $user->shnoup_wishlist = $updatedWishlist;

            // Clean basket
            $basket = is_array($user->shnoup_basket) ? $user->shnoup_basket : (json_decode($user->shnoup_basket, true) ?? []);
            $updatedBasket = array_values(array_filter($basket, fn($item) => !in_array(intval($item['video_id'] ?? 0), $demoVideoIds)));
            $user->shnoup_basket = $updatedBasket;
        }

        $user->save();

        return response()->json([
            'status'  => 'success',
            'message' => 'Onboarding completed successfully. Demonstration items removed.',
            'data'    => [
                'is_onboarding_completed' => true,
            ]
        ], 200);
    }

    // GET /customer/onboarding/videos (JWT Auth)
    public function getOnboardingVideos(Request $request)
    {
        $user = $request->user();
        $demoVideos = Video::where('status', 'publish')
            ->where('is_onboarding_demo', true)
            ->orderBy('onboarding_order', 'asc')
            ->get();

        $wishlist = is_array($user->shnoup_wishlist) ? $user->shnoup_wishlist : (json_decode($user->shnoup_wishlist, true) ?? []);
        $basket = is_array($user->shnoup_basket) ? $user->shnoup_basket : (json_decode($user->shnoup_basket, true) ?? []);
        $basketIds = array_map(fn($item) => intval($item['video_id'] ?? 0), $basket);

        $formatted = [];
        foreach ($demoVideos as $video) {
            $data = $this->buildVideoData($video, $user->id);
            $data['already_added_in_wishlist'] = in_array($video->id, $wishlist);
            $data['already_added_in_basket']   = in_array($video->id, $basketIds);
            $formatted[] = $data;
        }

        return response()->json([
            'status'  => 'success',
            'message' => 'Onboarding demonstration videos retrieved successfully.',
            'data'    => $formatted,
            'is_onboarding_completed' => (bool) $user->is_onboarding_completed,
        ], 200);
    }

    // POST /customer/videos/swipe (JWT Auth)
    public function swipe(Request $request)
    {
        $user = $request->user();
        $videoId = intval($request->input('video_id'));
        $direction = $request->input('direction', '');

        if (empty($videoId) || empty($direction)) {
            return response()->json([
                'status'  => 'error',
                'code'    => 'missing_fields',
                'message' => 'video_id and direction (left, right, up) are required.',
            ], 400);
        }

        $video = Video::find($videoId);
        if (!$video) {
            return response()->json([
                'status'  => 'error',
                'code'    => 'invalid_video',
                'message' => 'The specified video ID does not exist or is not a SHNOUP.',
            ], 404);
        }

        // Add to swiped list
        $swiped = $user->shnoup_swiped_videos ?: [];
        if (!in_array($videoId, $swiped)) {
            $swiped[] = $videoId;
            $user->shnoup_swiped_videos = array_values($swiped);
        }

        $actionMessage = 'Video skipped.';

        if ($direction === 'left') {
            $wishlist = $user->shnoup_wishlist ?: [];
            if (!in_array($videoId, $wishlist)) {
                $wishlist[] = $videoId;
                $user->shnoup_wishlist = array_values($wishlist);
            }
            $actionMessage = 'Video added to Wishlist.';

            // Push notifications
            $videoTitle = $video->caption ?: 'SHNOUP #' . $video->id;
            NotificationService::send($user->id, 'Added to Wishlist', 'You swiped left to add item to your wishlist.');
            if ($video->seller_id > 0) {
                NotificationService::send(
                    $video->seller_id,
                    'Item Added to Wishlist',
                    "A customer added your item '{$videoTitle}' to their wishlist.",
                    [
                        'type'          => 'wishlist_add',
                        'video_id'      => (string) $video->id,
                        'video_caption' => (string) $video->caption,
                        'customer_id'   => (string) $user->id,
                        'customer_name' => (string) $user->name,
                    ]
                );
            }
        } elseif ($direction === 'right') {
            $basket = $user->shnoup_basket ?: [];
            $inBasket = false;
            foreach ($basket as $item) {
                if (isset($item['video_id']) && intval($item['video_id']) === $videoId) {
                    $inBasket = true;
                    break;
                }
            }

            if (!$inBasket) {
                $basket[] = [
                    'video_id' => $videoId,
                    'added_at' => time()
                ];
                $user->shnoup_basket = $basket;
            }
            $actionMessage = 'Video added to Basket.';

            NotificationService::send($user->id, 'Added to Basket', 'You swiped right to add item to your basket.');
            if ($video->seller_id > 0) {
                $videoTitle = $video->caption ?: 'SHNOUP #' . $video->id;
                NotificationService::send(
                    $video->seller_id,
                    'Item Added to Basket',
                    "A customer added your item '{$videoTitle}' to their basket.",
                    [
                        'type'          => 'basket_add',
                        'video_id'      => (string) $video->id,
                        'video_caption' => (string) $video->caption,
                        'customer_id'   => (string) $user->id,
                        'customer_name' => (string) $user->name,
                    ]
                );
            }
        }

        $user->save();

        return response()->json([
            'status'  => 'success',
            'message' => $actionMessage,
            'data'    => [
                'video_id'  => $videoId,
                'direction' => $direction,
            ]
        ], 200);
    }

    // GET /customer/videos/filtered
    public function filtered(Request $request)
    {
        $user = $request->user();

        // 1. Resolve requested category IDs (from category_id / category_ids or fallback to user_interests)
        $rawCategoryInput = $request->input('category_id', $request->input('category_ids'));
        $targetCategoryIds = [];

        if (!empty($rawCategoryInput)) {
            if (is_array($rawCategoryInput)) {
                $targetCategoryIds = array_filter(array_map('intval', \Illuminate\Support\Arr::flatten($rawCategoryInput)));
            } else {
                $parts = explode(',', (string) $rawCategoryInput);
                $targetCategoryIds = array_filter(array_map('intval', $parts));
            }
        } elseif ($user && !empty($user->user_interests)) {
            // When no explicit category_id is passed, filter according to customer's user_interests
            $interests = is_string($user->user_interests) ? json_decode($user->user_interests, true) : $user->user_interests;
            if (is_array($interests)) {
                $targetCategoryIds = array_filter(array_map('intval', \Illuminate\Support\Arr::flatten($interests)));
            }
        }

        $brandName = $request->input('brand', '');
        $maxPrice = $request->has('max_price') ? floatval($request->input('max_price')) : 0.0;
        $location = $request->input('location', '');

        // Update recent categories for user if category specified
        if (!empty($targetCategoryIds) && $user) {
            $firstCat = reset($targetCategoryIds);
            $recent = is_array($user->recent_categories) ? $user->recent_categories : json_decode($user->recent_categories, true) ?? [];
            if (!in_array($firstCat, $recent)) {
                array_unshift($recent, $firstCat);
                $user->recent_categories = array_slice($recent, 0, 20);
                $user->save();
            }
        }

        $query = Video::where('status', 'publish');

        if (!empty($targetCategoryIds)) {
            // Include child subcategories under the targeted parent categories
            $allCategoryTargetIds = $targetCategoryIds;
            try {
                $childIds = Category::whereIn('parent', $targetCategoryIds)->pluck('id')->toArray();
                if (!empty($childIds)) {
                    $allCategoryTargetIds = array_unique(array_merge($allCategoryTargetIds, $childIds));
                }
            } catch (\Throwable $e) {
                // Ignore if table unavailable
            }

            $query->where(function ($q) use ($allCategoryTargetIds) {
                $q->whereIn('category_id', $allCategoryTargetIds)
                  ->orWhereIn('child_category_id', $allCategoryTargetIds);
            });
        }

        if (!empty($brandName)) {
            $brandIds = Brand::where('name', 'like', "%{$brandName}%")->pluck('id');
            $query->whereIn('brand_id', $brandIds);
        }

        if (!empty($location)) {
            $query->where('location', 'like', "%{$location}%");
        }

        $videos = $query->get();

        $data = [];
        foreach ($videos as $video) {
            $videoData = $this->buildVideoData($video, $request->user()?->id ?: 0);
            $rawPrice = $video->getRawOriginal('price');
            $numericPrice = is_numeric($rawPrice) ? (float) $rawPrice : 0.0;

            if ($maxPrice > 0.0 && $numericPrice > $maxPrice) {
                continue;
            }

            // Set type
            $videoData['type'] = $videoData['media_type'] ?? 'video';

            // Add seller details
            if ($video->isWebCard()) {
                $videoData['seller'] = null;
            } else {
                $sellerUser = User::where('id', $video->seller_id)
                    ->where('pw_user_status', 'approved')
                    ->where('seller_status', 'approved')
                    ->first();
                if (!$sellerUser) {
                    // Skip videos whose seller is not approved
                    continue;
                }
                $videoData['seller'] = [
                    'id'            => $sellerUser->id,
                    'name'          => $sellerUser->dokan_custom_business_name ?: ($sellerUser->dokan_store_name ?: ''),
                    'email'         => $sellerUser->email,
                    'business_name' => $sellerUser->dokan_custom_business_name ?: ($sellerUser->dokan_store_name ?: ''),
                    'address'       => $sellerUser->dokan_custom_address ?: '',
                    'phone'         => $sellerUser->phone ?: '',
                    'avatar_url'    => $sellerUser->avatar,
                ];
            }

            $data[] = $videoData;
        }

        // Return only media items (video, image, web). Seller accounts are excluded per requirements.
        $includeSellers = $request->boolean('include_sellers', false);
        if ($includeSellers) {
            // Fetch matching sellers — only approved
            $sellerQuery = User::where('role', 'seller')
                ->where('pw_user_status', 'approved')
                ->where('seller_status', 'approved');
            if (!empty($location)) {
                $sellerQuery->where('dokan_custom_address', 'like', "%{$location}%");
            }
            if (!empty($brandName)) {
                $sellerQuery->where(function ($q) use ($brandName) {
                    $q->where('dokan_custom_business_name', 'like', "%{$brandName}%")
                        ->orWhereHas('associatedBrands', function ($bQ) use ($brandName) {
                            $bQ->where('name', 'like', "%{$brandName}%");
                        });
                });
            }
            if ($categoryId > 0) {
                $category = Category::find($categoryId);
                if ($category) {
                    $sellerQuery->where(function ($q) use ($category, $categoryId) {
                        $q->where('dokan_custom_product_categories', 'like', "%{$category->name}%")
                            ->orWhereHas('proposedBrands.videos', function ($vQ) use ($categoryId) {
                                $vQ->where('category_id', $categoryId)->orWhere('child_category_id', $categoryId);
                            });
                    });
                }
            }

            $sellers = $sellerQuery->get();
            $sellersData = [];
            foreach ($sellers as $sellerUser) {
                $sellersData[] = [
                    'type'          => 'seller',
                    'id'            => $sellerUser->id,
                    'name'          => $sellerUser->name,
                    'email'         => $sellerUser->email,
                    'business_name' => $sellerUser->dokan_custom_business_name ?: $sellerUser->name,
                    'address'       => $sellerUser->dokan_custom_address ?: '',
                    'phone'         => $sellerUser->phone ?: '',
                    'avatar_url'    => $sellerUser->avatar_url,
                    'brands'        => $sellerUser->associatedBrands()->get(['brands.id', 'brands.name', 'brands.slug'])->toArray()
                ];
            }
            $data = array_merge($data, $sellersData);
        }

        // Shuffle randomly
        shuffle($data);

        return response()->json([
            'status'  => 'success',
            'message' => 'Filtered items retrieved successfully.',
            'data'    => $data,
        ], 200);
    }

    // GET /customer/videos/match
    public function matchProduct(Request $request)
    {
        $videoId = intval($request->input('video_id'));

        if (empty($videoId)) {
            return response()->json([
                'status'  => 'error',
                'code'    => 'missing_video_id',
                'message' => 'video_id is required.',
            ], 400);
        }

        $video = Video::find($videoId);
        if (!$video) {
            return response()->json([
                'status'  => 'error',
                'code'    => 'invalid_video',
                'message' => 'The specified video is invalid.',
            ], 404);
        }

        $matchedProducts = [];
        // WooCommerce mock product details matching
        if (is_array($video->product_ids)) {
            $rawPrice = $video->getRawOriginal('price');
            $priceValue = is_numeric($rawPrice) ? number_format((float) $rawPrice, 2, '.', '') : '10.00';

            foreach ($video->product_ids as $pid) {
                $matchedProducts[] = [
                    'product_id'    => $pid,
                    'name'          => 'Product #' . $pid,
                    'price'         => $priceValue,
                    'regular_price' => $priceValue,
                    'sale_price'    => '',
                    'in_stock'      => true,
                    'permalink'     => url('/product/' . $pid),
                    'image'         => $video->thumbnail_url ?: '',
                ];
            }
        }

        return response()->json([
            'status' => 'success',
            'data'   => [
                'video_id'          => $videoId,
                'brags_tag'         => $video->brags_tag ?: '',
                'is_connected'      => !empty($matchedProducts),
                'matched_products'  => $matchedProducts,
                'destination_link'  => $video->destination_link ?: '',
                'action_url'        => !empty($matchedProducts) ? url('/cart/') : ($video->destination_link ?: '')
            ]
        ], 200);
    }

    private function geocodeLocation($locationString)
    {
        try {
            $response = \Illuminate\Support\Facades\Http::withHeaders([
                'User-Agent' => 'ShnoupApp/1.0',
            ])->get('https://nominatim.openstreetmap.org/search', [
                'q' => $locationString,
                'format' => 'json',
                'limit' => 1,
            ]);

            if ($response->successful()) {
                $data = $response->json();
                if (!empty($data) && isset($data[0]['lat']) && isset($data[0]['lon'])) {
                    return [
                        'lat' => (float) $data[0]['lat'],
                        'lng' => (float) $data[0]['lon']
                    ];
                }
            }
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Geocoding failed for: ' . $locationString . ' Error: ' . $e->getMessage());
        }
        return null;
    }

    // GET /customer/videos/search
    public function search(Request $request)
    {
        $q = $request->input('q', $request->input('search', ''));
        $page = max(1, intval($request->input('page', 1)));
        $perPage = max(1, min(50, intval($request->input('per_page', 20))));

        $lat = $request->input('lat', $request->input('latitude'));
        $lng = $request->input('lng', $request->input('longitude'));
        $location = $request->input('location');
        $radiusRaw = $request->input('radius', 5);
        $radius = intval($radiusRaw);

        $locLower = strtolower(trim((string) $location));
        $radLower = strtolower(trim((string) $radiusRaw));
        $isUkWide = in_array($locLower, ['uk-wide', 'uk_wide', 'uk wide']) || in_array($radLower, ['uk-wide', 'uk_wide', 'uk wide']);
        $isWorldwide = ($locLower === 'worldwide' || $radLower === 'worldwide');

        // If location string is provided (and not UK-wide / Worldwide) without coordinates, geocode it
        if (!empty($location) && !$isUkWide && !$isWorldwide && (empty($lat) || empty($lng))) {
            $coords = $this->geocodeLocation($location);
            if ($coords) {
                $lat = $coords['lat'];
                $lng = $coords['lng'];
            }
        }

        if (empty($q) && empty($location)) {
            return response()->json([
                'status'  => 'error',
                'code'    => 'missing_query',
                'message' => 'Please provide a search term via ?q= (or search=) or a location via ?location=',
            ], 400);
        }

        if ($request->user()) {
            $user = $request->user();
            $recent = is_array($user->recent_searches) ? $user->recent_searches : json_decode($user->recent_searches, true) ?? [];
            if (!in_array($q, $recent)) {
                array_unshift($recent, $q);
                $user->recent_searches = array_slice($recent, 0, 20);
                $user->save();
            }
        }

        // Multi-field & tokenized Video Search with Natural Language Intent Parsing
        // 1. Natural Language Price Extraction (e.g. "under £5000", "below 500", "over 100", "between 100 and 500")
        $maxPrice = null;
        $minPrice = null;
        $parsedQ = $q;

        if (preg_match('/(?:under|below|less than|max|cheaper than|<)\s*[\x{00A3}\$€]?\s*(\d+(?:\.\d+)?)/iu', $parsedQ, $mPrice)) {
            $maxPrice = (float) $mPrice[1];
            $parsedQ = trim(preg_replace('/(?:under|below|less than|max|cheaper than|<)\s*[\x{00A3}\$€]?\s*\d+(?:\.\d+)?/iu', ' ', $parsedQ));
        }

        if (preg_match('/(?:over|above|more than|min|>)\s*[\x{00A3}\$€]?\s*(\d+(?:\.\d+)?)/iu', $parsedQ, $mMinPrice)) {
            $minPrice = (float) $mMinPrice[1];
            $parsedQ = trim(preg_replace('/(?:over|above|more than|min|>)\s*[\x{00A3}\$€]?\s*\d+(?:\.\d+)?/iu', ' ', $parsedQ));
        }

        // Clean tokens from the search term
        $words = array_filter(explode(' ', preg_replace('/[^\w\s]/', ' ', strtolower($parsedQ))));
        $stopWords = ['in', 'at', 'for', 'with', 'and', 'or', 'the', 'a', 'an', 'me', 'near', 'by', 'sale', 'deal', 'deals', 'find'];
        $cleanWords = array_values(array_filter($words, function($w) use ($stopWords) {
            return strlen(trim($w)) >= 2 && !in_array(strtolower(trim($w)), $stopWords);
        }));

        // If all words were filtered out (e.g. only stop words or numbers), fall back to original token words
        if (empty($cleanWords)) {
            $rawWords = array_filter(explode(' ', preg_replace('/[^\w\s]/', ' ', strtolower($q))));
            $cleanWords = array_values(array_filter($rawWords, fn($w) => strlen(trim($w)) >= 2));
        }

        $matchingSynonymCatIds = [];
        try {
            if (class_exists(\App\Models\CategorySynonym::class)) {
                $matchingSynonymCatIds = \App\Models\CategorySynonym::where(function($sq) use ($q, $cleanWords) {
                    $sq->where('synonym', 'like', "%{$q}%");
                    foreach ($cleanWords as $w) {
                        $sq->orWhere('synonym', 'like', "%{$w}%");
                    }
                })->pluck('category_id')->toArray();
            }
        } catch (\Throwable $e) {
            // Ignore if table/class does not exist or isn't migrated
        }

        $videoQuery = Video::with(['seller', 'brand', 'category', 'childCategory'])
            ->where('status', 'publish')
            ->where(function ($query) use ($q, $cleanWords, $matchingSynonymCatIds) {
                $query->where('caption', 'like', "%{$q}%")
                    ->orWhere('keywords', 'like', "%{$q}%")
                    ->orWhere('description', 'like', "%{$q}%")
                    ->orWhere('item_reference', 'like', "%{$q}%")
                    ->orWhere('location', 'like', "%{$q}%")
                    ->orWhereHas('brand', function ($bq) use ($q) {
                        $bq->where('name', 'like', "%{$q}%");
                    })
                    ->orWhereHas('category', function ($cq) use ($q) {
                        $cq->where('name', 'like', "%{$q}%");
                    })
                    ->orWhereHas('childCategory', function ($ccq) use ($q) {
                        $ccq->where('name', 'like', "%{$q}%");
                    })
                    ->orWhereHas('seller', function ($sq) use ($q) {
                        $sq->where('dokan_store_name', 'like', "%{$q}%")
                           ->orWhere('name', 'like', "%{$q}%")
                           ->orWhere('dokan_custom_business_name', 'like', "%{$q}%")
                           ->orWhere('business_name', 'like', "%{$q}%");
                    });

                if (!empty($matchingSynonymCatIds)) {
                    $query->orWhereIn('category_id', $matchingSynonymCatIds)
                        ->orWhereIn('child_category_id', $matchingSynonymCatIds);
                }

                foreach ($cleanWords as $word) {
                    $query->orWhere('caption', 'like', "%{$word}%")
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
                        })
                        ->orWhereHas('seller', function ($sq) use ($word) {
                            $sq->where('dokan_store_name', 'like', "%{$word}%")
                               ->orWhere('name', 'like', "%{$word}%")
                               ->orWhere('dokan_custom_business_name', 'like', "%{$word}%")
                               ->orWhere('business_name', 'like', "%{$word}%");
                        });
                }
            });

        // Apply natural language price filter if detected (e.g. "classic cars under £5000")
        if ($maxPrice !== null) {
            $videoQuery->where(function ($pq) use ($maxPrice) {
                $pq->where('price', '<=', $maxPrice)
                   ->orWhereNull('price')
                   ->orWhere('price', '0.00');
            });
        }
        if ($minPrice !== null) {
            $videoQuery->where(function ($pq) use ($minPrice) {
                $pq->where('price', '>=', $minPrice);
            });
        }

        if ($isUkWide) {
            // Filter results to within the United Kingdom (bounding box: lat 49.8..60.9, lng -8.7..1.8)
            $videoQuery->where(function ($query) {
                $query->where(function ($vq) {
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
        } elseif (!$isWorldwide && !empty($lat) && !empty($lng)) {
            $latF = (float) $lat;
            $lngF = (float) $lng;
            $radI = (int) $radius;

            $videoQuery->where(function ($query) use ($latF, $lngF, $radI) {
                // Check distance against video's location
                $query->whereRaw("( 3959 * acos( cos( radians(?) ) * cos( radians( location_lat ) ) * cos( radians( location_lng ) - radians(?) ) + sin( radians(?) ) * sin( radians( location_lat ) ) ) ) <= ?", [$latF, $lngF, $latF, $radI])
                      // Or check against seller's location using a subquery
                      ->orWhereHas('seller', function ($sq) use ($latF, $lngF, $radI) {
                          $sq->whereRaw("( 3959 * acos( cos( radians(?) ) * cos( radians( latitude ) ) * cos( radians( longitude ) - radians(?) ) + sin( radians(?) ) * sin( radians( latitude ) ) ) ) <= ?", [$latF, $lngF, $latF, $radI]);
                      });
            });
        }

        // Relevance ordering
        $scoreComponents = [];
        $bindings = [];
        $searchTerm = '%' . $q . '%';

        $scoreComponents[] = "CASE WHEN (caption LIKE ? OR keywords LIKE ? OR description LIKE ? OR item_reference LIKE ?) THEN 800 ELSE 0 END";
        $bindings[] = $searchTerm;
        $bindings[] = $searchTerm;
        $bindings[] = $searchTerm;
        $bindings[] = $searchTerm;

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

        foreach ($cleanWords as $wordClean) {
            $scoreComponents[] = "CASE WHEN (caption LIKE ? OR keywords LIKE ? OR description LIKE ? OR location LIKE ?) THEN 400 ELSE 0 END";
            $wTerm = '%' . $wordClean . '%';
            $bindings[] = $wTerm;
            $bindings[] = $wTerm;
            $bindings[] = $wTerm;
            $bindings[] = $wTerm;
        }

        $orderSql = "(" . implode(" + ", $scoreComponents) . ") DESC, id DESC";
        $videoQuery->orderByRaw($orderSql, $bindings);

        $videos = $videoQuery
            ->skip(($page - 1) * $perPage)
            ->take($perPage)
            ->get();

        $videoData = [];
        $userId = $request->user()?->id ?: 0;
        $userWishlist = [];
        $userBasketIds = [];
        if ($request->user()) {
            $u = $request->user();
            $userWishlist = is_array($u->shnoup_wishlist) ? $u->shnoup_wishlist : (json_decode($u->shnoup_wishlist, true) ?? []);
            $bItems = is_array($u->shnoup_basket) ? $u->shnoup_basket : (json_decode($u->shnoup_basket, true) ?? []);
            $userBasketIds = array_map(fn($item) => is_array($item) && isset($item['video_id']) ? intval($item['video_id']) : intval($item), $bItems);
        }

        foreach ($videos as $video) {
            $vItem = $this->buildVideoData($video, $userId);
            $vItem['already_added_in_wishlist'] = in_array($video->id, $userWishlist);
            $vItem['already_added_in_basket'] = in_array($video->id, $userBasketIds);
            $videoData[] = $vItem;
        }

        // Interweave AI Search Web Cards if page 1
        if (!empty($q) && $page == 1) {
            $webCardService = new \App\Services\WebCardSearchService();
            $webCards = $webCardService->getWebCardsForQuery($q);
            if ($webCards->isNotEmpty()) {
                $videoData = $this->interweaveWebCards($videoData, $webCards, $userId, $userWishlist, $userBasketIds);
            }
        }

        // Search Brands & Sellers
        $brands = Brand::where('status', 'publish')
            ->where(function ($bq) use ($q, $cleanWords) {
                $bq->where('name', 'like', "%{$q}%");
                foreach ($cleanWords as $word) {
                    $bq->orWhere('name', 'like', "%{$word}%");
                }
            })
            ->take(10)
            ->get();

        $brandData = [];
        $seenBrandIds = [];
        $seenSellerIds = [];

        foreach ($brands as $brand) {
            $followerCount = User::whereJsonContains('followed_brands', $brand->id)->count();
            $seenBrandIds[] = $brand->id;
            if (!empty($brand->seller_id)) {
                $seenSellerIds[] = $brand->seller_id;
            }
            $brandData[] = [
                'brand_id'       => $brand->id,
                'seller_id'      => $brand->seller_id ?? 0,
                'store_name'     => $brand->name,
                'avatar_url'     => $brand->image_url ?: 'https://secure.gravatar.com/avatar/' . md5(strtolower(trim($brand->name))),
                'follower_count' => $followerCount,
            ];
        }

        // Also search approved Seller/Vendor users directly
        $sellers = User::where(function ($uq) {
                $uq->where('role', 'seller')
                   ->orWhere('role', 'vendor');
            })
            ->where('pw_user_status', 'approved')
            ->where(function ($uq) use ($q, $cleanWords) {
                $uq->where('name', 'like', "%{$q}%")
                   ->orWhere('dokan_store_name', 'like', "%{$q}%")
                   ->orWhere('dokan_custom_business_name', 'like', "%{$q}%")
                   ->orWhere('business_name', 'like', "%{$q}%");
                foreach ($cleanWords as $word) {
                    $uq->orWhere('name', 'like', "%{$word}%")
                       ->orWhere('dokan_store_name', 'like', "%{$word}%")
                       ->orWhere('dokan_custom_business_name', 'like', "%{$word}%")
                       ->orWhere('business_name', 'like', "%{$word}%");
                }
            })
            ->take(10)
            ->get();

        foreach ($sellers as $seller) {
            if (in_array($seller->id, $seenSellerIds)) {
                continue;
            }
            $brand = Brand::where('seller_id', $seller->id)->first();
            $brandId = $brand ? $brand->id : 0;
            if ($brandId > 0 && in_array($brandId, $seenBrandIds)) {
                continue;
            }

            $storeName = $seller->business_name ?: ($seller->dokan_store_name ?: ($seller->dokan_custom_business_name ?: $seller->name));
            $avatarUrl = $seller->avatar_url ?: ($brand ? ($brand->image_url ?: '') : '');
            if (empty($avatarUrl)) {
                $avatarUrl = 'https://secure.gravatar.com/avatar/' . md5(strtolower(trim($seller->email ?? $storeName)));
            }
            $followerCount = $brandId > 0 ? User::whereJsonContains('followed_brands', $brandId)->count() : 0;

            $brandData[] = [
                'brand_id'       => $brandId,
                'seller_id'      => $seller->id,
                'store_name'     => $storeName,
                'avatar_url'     => $avatarUrl,
                'follower_count' => $followerCount,
            ];
        }

        return response()->json([
            'status'  => 'success',
            'query'   => $q,
            'data'    => [
                'videos' => $videoData,
                'brands' => $brandData,
            ],
        ], 200);
    }

    // GET /customer/videos/trending
    public function trending(Request $request)
    {
        $page = max(1, intval($request->input('page', 1)));
        $perPage = max(1, min(50, intval($request->input('per_page', 20))));
        $categoryId = intval($request->input('category_id'));

        $query = Video::where('status', 'publish');
        if ($categoryId > 0) {
            $query->where('category_id', $categoryId);
        }

        // Sort by views count trending
        $videos = $query->orderBy('views', 'desc')
            ->skip(($page - 1) * $perPage)
            ->take($perPage)
            ->get();

        $data = [];
        foreach ($videos as $video) {
            $data[] = $this->buildVideoData($video, $request->user()?->id ?: 0);
        }

        return response()->json([
            'status'  => 'success',
            'message' => 'Trending videos retrieved successfully.',
            'data'    => $data,
        ], 200);
    }

    // GET /customer/videos/{id}
    public function show(Request $request, $id)
    {
        $video = Video::find(intval($id));

        if (!$video || $video->status !== 'publish') {
            return response()->json([
                'status'  => 'error',
                'message' => 'Video not found.',
            ], 404);
        }

        return response()->json([
            'status'  => 'success',
            'data'    => $this->buildVideoData($video, $request->user()?->id ?: 0),
        ], 200);
    }

    // POST /customer/videos/{id}/watch
    public function watch(Request $request, $id)
    {
        $video = Video::find(intval($id));

        if (!$video) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Video not found.',
            ], 404);
        }

        $video->increment('views');

        if ($request->has('watch_time')) {
            $watchTime = floatval($request->input('watch_time'));
            $video->increment('watch_time_seconds', $watchTime);
        }

        return response()->json([
            'status'  => 'success',
            'message' => 'Watch event recorded successfully.',
        ], 200);
    }


    // Vendor APIs:

    // POST /vendor/videos/upload
    public function upload(Request $request)
    {
        $user = $request->user();

        if ($user->role === 'seller') {
            if (!$user->isSubscriptionActive()) {
                return response()->json([
                    'status'  => 'error',
                    'message' => 'Active subscription required to upload videos.',
                ], 403);
            }
        }

        if (!$request->hasFile('video')) {
            if ($request->hasFile('images') || $request->hasFile('image')) {
                $files = $request->hasFile('images') ? $request->file('images') : [$request->file('image')];
                if (!is_array($files)) {
                    $files = [$files];
                }

                if (count($files) > 5) {
                    return response()->json([
                        'status'  => 'error',
                        'message' => 'Image Cards must contain between 1 and 5 images.',
                    ], 422);
                }

                $allowedMimes = ['image/jpeg', 'image/png', 'image/webp'];
                $urls = [];
                $ids = [];

                foreach ($files as $file) {
                    if (!$file->isValid()) {
                        return response()->json([
                            'status'  => 'error',
                            'message' => 'One of the uploaded images is invalid.',
                        ], 422);
                    }
                    if (!in_array($file->getMimeType(), $allowedMimes)) {
                        return response()->json([
                            'status'  => 'error',
                            'message' => 'Invalid image format. Allowed formats: JPG, JPEG, PNG, WEBP.',
                        ], 422);
                    }
                    if ($file->getSize() > 5 * 1024 * 1024) {
                        return response()->json([
                            'status'  => 'error',
                            'message' => 'Each image must not exceed 5MB.',
                        ], 422);
                    }
                    $relPath = $file->store('image_cards', 'public');
                    $url = public_asset('storage/' . $relPath);
                    $media = \App\Models\MediaUpload::create([
                        'user_id'  => $user->id,
                        'type'     => \App\Models\MediaUpload::TYPE_IMAGE,
                        'url'      => $url,
                        'rel_path' => $relPath,
                    ]);
                    $ids[] = $media->id;
                    $urls[] = $url;
                }

                return response()->json([
                    'status'  => 'success',
                    'message' => 'Images uploaded successfully.',
                    'data'    => [
                        'media_type'              => 'image',
                        'attachment_ids'          => $ids,
                        'image_attachment_ids'    => $ids,
                        'images'                  => $urls,
                        'thumbnail_url'           => $urls[0] ?? null,
                        'thumbnail_attachment_id' => $ids[0] ?? null,
                        'attachment_id'           => $ids[0] ?? null,
                    ],
                ], 200);
            }

            return response()->json([
                'status'  => 'error',
                'message' => 'Video file is required.',
            ], 400);
        }

        // Store video file and record it in media_uploads
        $videoRelPath = $request->file('video')->store('videos', 'public');
        $videoUrl     = public_asset('storage/' . $videoRelPath);

        $videoMedia = \App\Models\MediaUpload::create([
            'user_id'  => $user->id,
            'type'     => 'video',
            'url'      => $videoUrl,
            'rel_path' => $videoRelPath,
        ]);

        $thumbMedia = null;
        $thumbUrl   = null;

        // Accept 'thumbnail' or 'image' as field names
        $thumbFile = null;
        if ($request->hasFile('thumbnail')) {
            $thumbFile = $request->file('thumbnail');
        } elseif ($request->hasFile('image')) {
            $thumbFile = $request->file('image');
        }

        if ($thumbFile) {
            $thumbRelPath = $thumbFile->store('thumbnails', 'public');
            $thumbUrl     = public_asset('storage/' . $thumbRelPath);

            $thumbMedia = \App\Models\MediaUpload::create([
                'user_id'  => $user->id,
                'type'     => 'thumbnail',
                'url'      => $thumbUrl,
                'rel_path' => $thumbRelPath,
            ]);
        }

        return response()->json([
            'status'  => 'success',
            'message' => $thumbUrl
                ? 'Video and thumbnail uploaded successfully.'
                : 'Video uploaded successfully. No thumbnail was provided or it could not be processed.',
            'data'    => [
                'attachment_id'           => $videoMedia->id,
                'url'                     => $videoUrl,
                'video_url'               => $videoUrl,
                'duration_seconds'        => null,
                'thumbnail_attachment_id' => $thumbMedia ? $thumbMedia->id : null,
                'thumbnail_url'           => $thumbUrl,
            ],
        ], 200);
    }

    // POST /vendor/videos/draft
    public function saveDraft(Request $request)
    {
        $user = $request->user();

        if ($user->role === 'seller') {
            if (!$user->isSubscriptionActive()) {
                return response()->json([
                    'status'  => 'error',
                    'message' => 'Active subscription required to save drafts.',
                ], 403);
            }
        }

        $sellerId = $user->id;
        if ($user->role === 'administrator' && $request->filled('seller_id')) {
            $sellerId = intval($request->input('seller_id'));
        }

        static::normalizeWhatsAppNumber($request);

        if (!$request->filled('destination_link') && !$request->filled('whatsapp_number')) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Please provide a website link, a WhatsApp number, or both.'
            ], 422);
        }

        if ($request->filled('destination_link')) {
            $destUrl = $this->formatAndValidateUrl($request, 'destination_link');
            if ($destUrl === false) {
                return response()->json(['status' => 'error', 'message' => 'The User Destination Link must be a valid web URL.'], 422);
            }
            $request->merge(['destination_link' => $destUrl]);
        }
        if ($request->filled('product_reviews_link')) {
            $revUrl = $this->formatAndValidateUrl($request, 'product_reviews_link');
            if ($revUrl === false) {
                return response()->json(['status' => 'error', 'message' => 'The Product Reviews Link must be a valid web URL.'], 422);
            }
            $request->merge(['product_reviews_link' => $revUrl]);
        }

        $brandId = $request->input('brand_id');
        if (!empty($brandId)) {
            $checkBrand = Brand::find($brandId);
            if ($checkBrand && !in_array($checkBrand->status, ['publish', 'active'])) {
                return response()->json([
                    'status'  => 'error',
                    'message' => 'You cannot upload a video under a brand that is pending approval.',
                ], 403);
            }
        }
        if (empty($brandId) || !Brand::where('id', $brandId)->exists()) {
            $fallbackBrand = Brand::first();
            if ($fallbackBrand) {
                $brandId = $fallbackBrand->id;
            } else {
                $newBrand = Brand::create([
                    'name' => 'General Brand',
                    'slug' => 'general-brand',
                    'status' => 'publish',
                    'seller_id' => $user->id,
                ]);
                $brandId = $newBrand->id;
            }
        }

        $categoryId = $request->input('category_id');
        if (empty($categoryId) || !Category::where('id', $categoryId)->exists()) {
            $fallbackCategory = Category::where('parent', 0)->first() ?: Category::first();
            if ($fallbackCategory) {
                $categoryId = $fallbackCategory->id;
            } else {
                $newCategory = Category::create([
                    'name' => 'General Category',
                    'slug' => 'general-category',
                    'parent' => 0,
                    'count' => 0,
                ]);
                $categoryId = $newCategory->id;
            }
        }

        $childCategoryId = $request->input('child_category_id');
        if (empty($childCategoryId) || !Category::where('id', $childCategoryId)->exists()) {
            $childCategoryId = null;
        }

        // Check if updating an existing draft video by video_id or id
        $existingVideoId = intval($request->input('video_id') ?: $request->input('id', 0));
        $existingVideo = null;
        if ($existingVideoId > 0) {
            $query = Video::where('id', $existingVideoId);
            if ($user->role !== 'administrator') {
                $query->where('seller_id', $user->id);
            }
            $existingVideo = $query->first();
        }

        $mediaType = strtolower(trim($request->input('media_type', '')));
        if (empty($mediaType)) {
            $mediaType = ($existingVideo && $existingVideo->media_type) ? $existingVideo->media_type : 'video';
        }

        $imageAttachmentIds = null;
        if ($mediaType === 'image') {
            $imgResult = $this->handleImageCardUploads($request, $existingVideo);
            if (is_string($imgResult)) {
                return response()->json([
                    'status'  => 'error',
                    'message' => $imgResult,
                ], 422);
            }
            [$imageAttachmentIds, $imageUrls] = $imgResult;
            $videoMediaId = null;
            $videoUrl = null;
            $thumbUrl = $imageUrls[0];
            $thumbMediaId = $imageAttachmentIds[0];
        } else {
            // Resolve video_url: URL string → attachment_id lookup → direct file upload → 'url' field
            $videoMediaId = $existingVideo ? $existingVideo->video_media_id : null;
            $videoUrl = $request->input('video_url', '') ?: $request->input('url', '');
            if (empty($videoUrl)) {
                $videoAttachId = intval($request->input('video_attachment_id', 0));
                if ($videoAttachId > 0) {
                    $mediaRecord = \App\Models\MediaUpload::where('id', $videoAttachId)->where('type', 'video')->first();
                    if ($mediaRecord) {
                        $videoUrl = $mediaRecord->url;
                        $videoMediaId = $mediaRecord->id;
                    }
                }
            }
            if (empty($videoUrl) && $request->hasFile('video')) {
                $videoRelPath = $request->file('video')->store('videos', 'public');
                $videoUrl = public_asset('storage/' . $videoRelPath);
                $vm = \App\Models\MediaUpload::create(['user_id' => $user->id, 'type' => 'video', 'url' => $videoUrl, 'rel_path' => $videoRelPath]);
                $videoMediaId = $vm->id;
            }
            if (empty($videoUrl) && $existingVideo) {
                $videoUrl = $existingVideo->video_url;
            }

            if (empty($videoUrl) && empty($videoMediaId)) {
                return response()->json([
                    'status'  => 'error',
                    'message' => 'Please upload a video before continuing.',
                ], 422);
            }

            // Resolve thumbnail_url: URL string → attachment_id lookup → direct file upload
            $thumbMediaId = $existingVideo ? $existingVideo->thumbnail_media_id : null;
            $thumbUrl = $request->input('thumbnail_url', '');
            if (empty($thumbUrl)) {
                $thumbAttachId = intval($request->input('thumbnail_attachment_id', 0));
                if ($thumbAttachId > 0) {
                    $thumbRecord = \App\Models\MediaUpload::where('id', $thumbAttachId)->where('type', 'thumbnail')->first();
                    if ($thumbRecord) {
                        $thumbUrl = $thumbRecord->url;
                        $thumbMediaId = $thumbRecord->id;
                    }
                }
            }
            if (empty($thumbUrl)) {
                $thumbFile = null;
                if ($request->hasFile('thumbnail')) {
                    $thumbFile = $request->file('thumbnail');
                } elseif ($request->hasFile('image')) {
                    $thumbFile = $request->file('image');
                }
                if ($thumbFile) {
                    $thumbRelPath = $thumbFile->store('thumbnails', 'public');
                    $thumbUrl = public_asset('storage/' . $thumbRelPath);
                    $tm = \App\Models\MediaUpload::create(['user_id' => $user->id, 'type' => 'thumbnail', 'url' => $thumbUrl, 'rel_path' => $thumbRelPath]);
                    $thumbMediaId = $tm->id;
                }
            }
            if (empty($thumbUrl) && $existingVideo) {
                $thumbUrl = $existingVideo->thumbnail_url;
            }
        }

        $price = $this->normalizePriceValue($request->input('price'));

        $productIds = $request->input('product_ids') ?? [];
        if (is_string($productIds)) {
            $productIds = json_decode($productIds, true) ?: [];
        }

        $videoData = [
            'seller_id'           => $sellerId,
            'brand_id'            => $brandId,
            'media_type'          => $mediaType,
            'image_attachment_ids'=> $mediaType === 'image' ? $imageAttachmentIds : null,
            'category_id'         => $categoryId,
            'child_category_id'   => $childCategoryId,
            'age_restriction'     => $request->input('age_restriction') ?? 'all',
            'destination_link'    => $request->input('destination_link') ?? '',
            'whatsapp_number'     => $request->input('whatsapp_number') ?? '',
            'price'               => $price,
            'keywords'            => $request->input('keywords') ?? '',
            'location'            => $request->input('location') ?? '',
            'location_type'       => $request->input('location_type') ?? null,
            'location_lat'        => $request->filled('location_lat') ? floatval($request->input('location_lat')) : null,
            'location_lng'        => $request->filled('location_lng') ? floatval($request->input('location_lng')) : null,
            'location_radius'     => $request->filled('location_radius') ? intval($request->input('location_radius')) : null,
            'brags_tag'           => $request->input('brags_tag') ?: ($request->input('brag_tag') ?? ''),
            'shnoupon_code'       => $request->input('shnoupon_code') ?? '',
            'amazon_asin'         => static::sanitizeAmazonAsin($request->input('amazon_asin')),
            'text_overlay'        => $request->input('text_overlay') ?? '',
            'caption'             => $request->input('caption') ?? '',
            'description'         => $request->input('description') ?? '',
            'video_url'           => $videoUrl,
            'thumbnail_url'       => $thumbUrl,
            'video_media_id'      => $videoMediaId,
            'thumbnail_media_id'  => $thumbMediaId,
            'item_reference'       => $request->input('item_reference') ?? '',
            'product_reviews_link' => $request->input('product_reviews_link') ?? '',
            'audio_type'           => $request->input('audio_type') ?? null,
            'audio_title'          => $request->input('audio_title') ?? null,
            'audio_url'            => $request->input('audio_url') ?? null,
            'audio_track_id'       => $request->filled('audio_track_id') ? intval($request->input('audio_track_id')) : null,
            'audio_rights_confirmed' => $request->has('audio_rights_confirmed') ? $request->boolean('audio_rights_confirmed') : false,
            'product_ids'          => $productIds,
            'comments_enabled'     => $request->has('comments_enabled') ? $request->boolean('comments_enabled') : true,
            'status'               => 'draft',
        ];

        if ($existingVideo) {
            $existingVideo->update($videoData);
            $video = $existingVideo;
        } else {
            $video = Video::create($videoData);
        }

        $msg = $video->isImageCard() ? 'Draft Image Card saved successfully.' : 'Draft video saved successfully.';

        return response()->json([
            'status'  => 'success',
            'message' => $msg,
            'data'    => $this->buildVideoData($video),
        ], 200);
    }

    // PUT /vendor/videos/draft/{id}
    public function updateDraft(Request $request, $id)
    {
        $user = $request->user();

        if ($user->role === 'seller') {
            if (!$user->isSubscriptionActive()) {
                return response()->json([
                    'status'  => 'error',
                    'message' => 'Active subscription required to update videos.',
                ], 403);
            }
        }

        $sellerId = $user->id;
        if ($user->role === 'administrator' && $request->filled('seller_id')) {
            $sellerId = intval($request->input('seller_id'));
        }

        $video = Video::where('id', intval($id));
        if ($user->role !== 'administrator') {
            $video = $video->where('seller_id', $user->id);
        }
        $video = $video->first();

        if (!$video) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Draft video not found.',
            ], 404);
        }

        static::normalizeWhatsAppNumber($request);

        if (!$request->filled('destination_link') && !$request->filled('whatsapp_number')) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Please provide a website link, a WhatsApp number, or both.'
            ], 422);
        }

        if ($request->filled('destination_link')) {
            $destUrl = $this->formatAndValidateUrl($request, 'destination_link');
            if ($destUrl === false) {
                return response()->json(['status' => 'error', 'message' => 'The User Destination Link must be a valid web URL.'], 422);
            }
            $request->merge(['destination_link' => $destUrl]);
        }
        if ($request->filled('product_reviews_link')) {
            $revUrl = $this->formatAndValidateUrl($request, 'product_reviews_link');
            if ($revUrl === false) {
                return response()->json(['status' => 'error', 'message' => 'The Product Reviews Link must be a valid web URL.'], 422);
            }
            $request->merge(['product_reviews_link' => $revUrl]);
        }

        $data = $request->only([
            'brand_id',
            'category_id',
            'child_category_id',
            'age_restriction',
            'destination_link',
            'whatsapp_number',
            'price',
            'keywords',
            'location',
            'location_type',
            'location_lat',
            'location_lng',
            'location_radius',
            'brags_tag',
            'shnoupon_code',
            'amazon_asin',
            'text_overlay',
            'caption',
            'description',
            'video_url',
            'thumbnail_url',
            'item_reference',
            'product_reviews_link',
            'audio_type',
            'audio_title',
            'audio_url',
            'audio_track_id',
            'audio_rights_confirmed',
            'product_ids',
            'comments_enabled'
        ]);

        if (array_key_exists('comments_enabled', $data)) {
            $data['comments_enabled'] = $request->boolean('comments_enabled');
        }
        if (array_key_exists('audio_rights_confirmed', $data)) {
            $data['audio_rights_confirmed'] = $request->boolean('audio_rights_confirmed');
        }
        if (empty($data['brags_tag']) && $request->filled('brag_tag')) {
            $data['brags_tag'] = $request->input('brag_tag');
        }

        // Media attachment & upload handling
        $mediaType = strtolower(trim($request->input('media_type', $video->media_type ?: 'video')));
        $data['media_type'] = $mediaType;

        if ($mediaType === 'image') {
            $imgResult = $this->handleImageCardUploads($request, $video);
            if (is_string($imgResult)) {
                return response()->json([
                    'status'  => 'error',
                    'message' => $imgResult,
                ], 422);
            }
            [$imageAttachmentIds, $imageUrls] = $imgResult;
            $data['image_attachment_ids'] = $imageAttachmentIds;
            $data['thumbnail_url'] = $imageUrls[0];
            $data['thumbnail_media_id'] = $imageAttachmentIds[0];
            $data['video_url'] = null;
            $data['video_media_id'] = null;
        } else {
            $videoMediaId = $video->video_media_id;
            $videoUrl = $video->video_url ?: '';
            $videoAttachmentId = intval($request->input('video_attachment_id', 0));

            if ($request->hasFile('video')) {
                $videoRelPath = $request->file('video')->store('videos', 'public');
                $videoUrl = public_asset('storage/' . $videoRelPath);
                $videoMedia = \App\Models\MediaUpload::create([
                    'user_id'  => $user->id,
                    'type'     => 'video',
                    'url'      => $videoUrl,
                    'rel_path' => $videoRelPath,
                ]);
                $videoMediaId = $videoMedia->id;
            } elseif ($videoAttachmentId > 0) {
                $videoRecord = \App\Models\MediaUpload::where('id', $videoAttachmentId)->where('type', 'video')->first();
                if ($videoRecord) {
                    $videoUrl = $videoRecord->url;
                    $videoMediaId = $videoRecord->id;
                }
            } elseif ($request->filled('video_url') || $request->filled('url')) {
                $videoUrl = $request->input('video_url', '') ?: $request->input('url', '');
            }

            $thumbMediaId = $video->thumbnail_media_id;
            $thumbUrl = $video->thumbnail_url ?: '';
            $thumbAttachmentId = intval($request->input('thumbnail_attachment_id', 0));

            $thumbFile = null;
            if ($request->hasFile('thumbnail')) {
                $thumbFile = $request->file('thumbnail');
            } elseif ($request->hasFile('image')) {
                $thumbFile = $request->file('image');
            }

            if ($thumbFile) {
                $thumbRelPath = $thumbFile->store('thumbnails', 'public');
                $thumbUrl = public_asset('storage/' . $thumbRelPath);
                $thumbMedia = \App\Models\MediaUpload::create([
                    'user_id'  => $user->id,
                    'type'     => 'thumbnail',
                    'url'      => $thumbUrl,
                    'rel_path' => $thumbRelPath,
                ]);
                $thumbMediaId = $thumbMedia->id;
            } elseif ($thumbAttachmentId > 0) {
                $thumbRecord = \App\Models\MediaUpload::where('id', $thumbAttachmentId)->where('type', 'thumbnail')->first();
                if ($thumbRecord) {
                    $thumbUrl = $thumbRecord->url;
                    $thumbMediaId = $thumbRecord->id;
                }
            } elseif ($request->filled('thumbnail_url')) {
                $thumbUrl = $request->input('thumbnail_url', '');
            }

            $data['video_url'] = $videoUrl;
            $data['video_media_id'] = $videoMediaId;
            $data['thumbnail_url'] = $thumbUrl;
            $data['thumbnail_media_id'] = $thumbMediaId;
            $data['image_attachment_ids'] = null;
        }

        if (array_key_exists('brand_id', $data)) {
            if (empty($data['brand_id']) || !Brand::where('id', $data['brand_id'])->exists()) {
                $fallbackBrand = Brand::first();
                if ($fallbackBrand) {
                    $data['brand_id'] = $fallbackBrand->id;
                } else {
                    $newBrand = Brand::create([
                        'name' => 'General Brand',
                        'slug' => 'general-brand',
                        'status' => 'publish',
                        'seller_id' => $user->id,
                    ]);
                    $data['brand_id'] = $newBrand->id;
                }
            }
        }

        if (array_key_exists('category_id', $data)) {
            if (empty($data['category_id']) || !Category::where('id', $data['category_id'])->exists()) {
                $fallbackCategory = Category::where('parent', 0)->first() ?: Category::first();
                if ($fallbackCategory) {
                    $data['category_id'] = $fallbackCategory->id;
                } else {
                    $newCategory = Category::create([
                        'name' => 'General Category',
                        'slug' => 'general-category',
                        'parent' => 0,
                        'count' => 0,
                    ]);
                    $data['category_id'] = $newCategory->id;
                }
            }
        }

        if (array_key_exists('child_category_id', $data)) {
            if (empty($data['child_category_id']) || !Category::where('id', $data['child_category_id'])->exists()) {
                $data['child_category_id'] = null;
            }
        }

        if (array_key_exists('price', $data)) {
            $data['price'] = $this->normalizePriceValue($data['price']);
        }

        if (array_key_exists('product_ids', $data) && !is_array($data['product_ids'])) {
            $data['product_ids'] = json_decode($data['product_ids'], true) ?: [];
        }

        $nullableStrings = ['destination_link', 'whatsapp_number', 'keywords', 'location', 'brags_tag', 'shnoupon_code', 'text_overlay', 'product_reviews_link', 'caption', 'item_reference'];
        foreach ($nullableStrings as $field) {
            if (array_key_exists($field, $data) && is_null($data[$field])) {
                $data[$field] = '';
            }
        }

        $data['status'] = 'draft';

        $video->update($data);

        $msg = $video->isImageCard() ? 'Draft Image Card updated successfully.' : 'Draft video updated successfully.';

        return response()->json([
            'status'  => 'success',
            'message' => $msg,
            'data'    => $this->buildVideoData($video),
        ], 200);
    }

    // POST /vendor/videos/publish
    public function publish(Request $request)
    {
        $user = $request->user();

        if ($user->role === 'seller') {
            if (!$user->isSubscriptionActive()) {
                return response()->json([
                    'status'  => 'error',
                    'message' => 'Active subscription required to publish videos.',
                ], 403);
            }
        }

        $videoId = intval($request->input('video_id') ?: $request->input('id'));

        static::normalizeWhatsAppNumber($request);
        
        if (!$request->filled('destination_link') && !$request->filled('whatsapp_number')) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Please provide a website link, a WhatsApp number, or both.'
            ], 422);
        }

        if ($request->filled('destination_link')) {
            $destUrl = $this->formatAndValidateUrl($request, 'destination_link');
            if ($destUrl === false) {
                return response()->json(['status' => 'error', 'message' => 'The User Destination Link must be a valid web URL.'], 422);
            }
            $request->merge(['destination_link' => $destUrl]);
        }
        if ($request->filled('product_reviews_link')) {
            $revUrl = $this->formatAndValidateUrl($request, 'product_reviews_link');
            if ($revUrl === false) {
                return response()->json(['status' => 'error', 'message' => 'The Product Reviews Link must be a valid web URL.'], 422);
            }
            $request->merge(['product_reviews_link' => $revUrl]);
        }

        $sellerId = $user->id;
        if ($user->role === 'administrator' && $request->filled('seller_id')) {
            $sellerId = intval($request->input('seller_id'));
        }

        $video = Video::where('id', $videoId);
        if ($user->role !== 'administrator') {
            $video = $video->where('seller_id', $user->id);
        }
        $video = $video->first();
        
        // Validation for brand status
        $brandIdToCheck = $request->input('brand_id') ?: ($video ? $video->brand_id : null);
        if (!empty($brandIdToCheck)) {
            $checkBrand = Brand::find($brandIdToCheck);
            if ($checkBrand && !in_array($checkBrand->status, ['publish', 'active'])) {
                return response()->json([
                    'status'  => 'error',
                    'message' => 'You cannot publish a video under a brand that is pending approval.',
                ], 403);
            }
        }

        if (!$video) {
            $brandId = $request->input('brand_id');
            if (empty($brandId) || !Brand::where('id', $brandId)->exists()) {
                $fallbackBrand = Brand::first();
                if ($fallbackBrand) {
                    $brandId = $fallbackBrand->id;
                } else {
                    $newBrand = Brand::create([
                        'name' => 'General Brand',
                        'slug' => 'general-brand',
                        'status' => 'publish',
                        'seller_id' => $user->id,
                    ]);
                    $brandId = $newBrand->id;
                }
            }

            $categoryId = $request->input('category_id');
            if (empty($categoryId) || !Category::where('id', $categoryId)->exists()) {
                $fallbackCategory = Category::where('parent', 0)->first() ?: Category::first();
                if ($fallbackCategory) {
                    $categoryId = $fallbackCategory->id;
                } else {
                    $newCategory = Category::create([
                        'name' => 'General Category',
                        'slug' => 'general-category',
                        'parent' => 0,
                        'count' => 0,
                    ]);
                    $categoryId = $newCategory->id;
                }
            }

            $childCategoryId = $request->input('child_category_id');
            if (empty($childCategoryId) || !Category::where('id', $childCategoryId)->exists()) {
                $childCategoryId = null;
            }

            $mediaType = strtolower(trim($request->input('media_type', 'video')));
            $imageAttachmentIds = null;

            if ($mediaType === 'image') {
                $imgResult = $this->handleImageCardUploads($request);
                if (is_string($imgResult)) {
                    return response()->json([
                        'status'  => 'error',
                        'message' => $imgResult,
                    ], 422);
                }
                [$imageAttachmentIds, $imageUrls] = $imgResult;
                $videoUrl = null;
                $videoMediaId = null;
                $thumbUrl = $imageUrls[0];
                $thumbMediaId = $imageAttachmentIds[0];
            } else {
                // Resolve video_url: URL string → attachment_id lookup → direct file upload → 'url' field
                $videoMediaId = null;
                $videoUrl = $request->input('video_url', '') ?: $request->input('url', '');
                if (empty($videoUrl)) {
                    $videoAttachId = intval($request->input('video_attachment_id', 0));
                    if ($videoAttachId > 0) {
                        $mediaRecord = \App\Models\MediaUpload::where('id', $videoAttachId)->where('type', 'video')->first();
                        if ($mediaRecord) {
                            $videoUrl = $mediaRecord->url;
                            $videoMediaId = $mediaRecord->id;
                        }
                    }
                }
                if (empty($videoUrl) && $request->hasFile('video')) {
                    $videoRelPath = $request->file('video')->store('videos', 'public');
                    $videoUrl = public_asset('storage/' . $videoRelPath);
                    $vm = \App\Models\MediaUpload::create(['user_id' => $user->id, 'type' => 'video', 'url' => $videoUrl, 'rel_path' => $videoRelPath]);
                    $videoMediaId = $vm->id;
                }

                if (empty($videoUrl) && empty($videoMediaId)) {
                    return response()->json([
                        'status'  => 'error',
                        'message' => 'Please upload a video before continuing.',
                    ], 422);
                }

                // Resolve thumbnail_url: URL string → attachment_id lookup → direct file upload
                $thumbMediaId = null;
                $thumbUrl = $request->input('thumbnail_url', '');
                if (empty($thumbUrl)) {
                    $thumbAttachId = intval($request->input('thumbnail_attachment_id', 0));
                    if ($thumbAttachId > 0) {
                        $thumbRecord = \App\Models\MediaUpload::where('id', $thumbAttachId)->where('type', 'thumbnail')->first();
                        if ($thumbRecord) {
                            $thumbUrl = $thumbRecord->url;
                            $thumbMediaId = $thumbRecord->id;
                        }
                    }
                }
                if (empty($thumbUrl)) {
                    $thumbFile = null;
                    if ($request->hasFile('thumbnail')) {
                        $thumbFile = $request->file('thumbnail');
                    } elseif ($request->hasFile('image')) {
                        $thumbFile = $request->file('image');
                    }
                    if ($thumbFile) {
                        $thumbRelPath = $thumbFile->store('thumbnails', 'public');
                        $thumbUrl = public_asset('storage/' . $thumbRelPath);
                        $tm = \App\Models\MediaUpload::create(['user_id' => $user->id, 'type' => 'thumbnail', 'url' => $thumbUrl, 'rel_path' => $thumbRelPath]);
                        $thumbMediaId = $tm->id;
                    }
                }
            }

            // Create new video record
            $video = Video::create([
                'seller_id'           => $sellerId,
                'brand_id'            => $brandId,
                'media_type'          => $mediaType,
                'image_attachment_ids'=> $mediaType === 'image' ? $imageAttachmentIds : null,
                'category_id'         => $categoryId,
                'child_category_id'   => $childCategoryId,
                'age_restriction'     => $request->input('age_restriction') ?? 'all',
                'destination_link'    => $request->input('destination_link') ?? '',
                'whatsapp_number'     => $request->input('whatsapp_number') ?? '',
                'price'               => $this->normalizePriceValue($request->input('price')),
                'keywords'            => $request->input('keywords') ?? '',
                'location'            => $request->input('location') ?? '',
                'location_type'       => $request->input('location_type') ?? null,
                'location_lat'        => $request->filled('location_lat') ? floatval($request->input('location_lat')) : null,
                'location_lng'        => $request->filled('location_lng') ? floatval($request->input('location_lng')) : null,
                'location_radius'     => $request->filled('location_radius') ? intval($request->input('location_radius')) : null,
                'brags_tag'           => $request->input('brags_tag') ?: ($request->input('brag_tag') ?? ''),
                'shnoupon_code'       => $request->input('shnoupon_code') ?? '',
                'amazon_asin'         => static::sanitizeAmazonAsin($request->input('amazon_asin')),
                'text_overlay'        => $request->input('text_overlay') ?? '',
                'caption'             => $request->input('caption') ?? '',
                'description'         => $request->input('description') ?? '',
                'video_url'           => $videoUrl,
                'thumbnail_url'       => $thumbUrl,
                'video_media_id'      => $videoMediaId,
                'thumbnail_media_id'  => $thumbMediaId,
                'item_reference'      => $request->input('item_reference') ?? '',
                'product_reviews_link' => $request->input('product_reviews_link') ?? '',
                'audio_type'           => $request->input('audio_type') ?? null,
                'audio_title'          => $request->input('audio_title') ?? null,
                'audio_url'            => $request->input('audio_url') ?? null,
                'audio_track_id'       => $request->filled('audio_track_id') ? intval($request->input('audio_track_id')) : null,
                'audio_rights_confirmed' => $request->has('audio_rights_confirmed') ? $request->boolean('audio_rights_confirmed') : false,
                'product_ids'         => $request->input('product_ids') ?? [],
                'comments_enabled'    => $request->has('comments_enabled') ? $request->boolean('comments_enabled') : true,
            ]);
        } else {
            $data = $request->only([
                'brand_id',
                'category_id',
                'child_category_id',
                'age_restriction',
                'destination_link',
                'whatsapp_number',
                'price',
                'keywords',
                'location',
                'location_type',
                'location_lat',
                'location_lng',
                'location_radius',
                'brags_tag',
                'shnoupon_code',
                'amazon_asin',
                'text_overlay',
                'caption',
                'description',
                'video_url',
                'thumbnail_url',
                'item_reference',
                'product_reviews_link',
                'audio_type',
                'audio_title',
                'audio_url',
                'audio_track_id',
                'audio_rights_confirmed',
                'product_ids',
                'comments_enabled'
            ]);

            if (array_key_exists('comments_enabled', $data)) {
                $data['comments_enabled'] = $request->boolean('comments_enabled');
            }
            if (array_key_exists('audio_rights_confirmed', $data)) {
                $data['audio_rights_confirmed'] = $request->boolean('audio_rights_confirmed');
            }

            if (array_key_exists('brand_id', $data) && !empty($data['brand_id'])) {
                if (!Brand::where('id', $data['brand_id'])->exists()) {
                    unset($data['brand_id']);
                }
            }
            if (array_key_exists('category_id', $data) && !empty($data['category_id'])) {
                if (!Category::where('id', $data['category_id'])->exists()) {
                    unset($data['category_id']);
                }
            }
            if (array_key_exists('child_category_id', $data) && !empty($data['child_category_id'])) {
                if (!Category::where('id', $data['child_category_id'])->exists()) {
                    $data['child_category_id'] = null;
                }
            }
            if (array_key_exists('price', $data)) {
                $data['price'] = $this->normalizePriceValue($data['price']);
            }

            // Resolve media attachments if sent as ID
            $mediaType = strtolower(trim($request->input('media_type', $video->media_type ?: 'video')));
            $data['media_type'] = $mediaType;

            if ($mediaType === 'image') {
                $imgResult = $this->handleImageCardUploads($request, $video);
                if (is_string($imgResult)) {
                    return response()->json([
                        'status'  => 'error',
                        'message' => $imgResult,
                    ], 422);
                }
                [$imageAttachmentIds, $imageUrls] = $imgResult;
                $data['image_attachment_ids'] = $imageAttachmentIds;
                $data['thumbnail_url'] = $imageUrls[0];
                $data['thumbnail_media_id'] = $imageAttachmentIds[0];
                $data['video_url'] = null;
                $data['video_media_id'] = null;
            } else {
                if (empty($data['video_url']) && $request->filled('video_attachment_id')) {
                    $mediaRecord = \App\Models\MediaUpload::where('id', $request->input('video_attachment_id'))->where('type', 'video')->first();
                    if ($mediaRecord) {
                        $data['video_url'] = $mediaRecord->url;
                        $data['video_media_id'] = $mediaRecord->id;
                    }
                }
                if (empty($data['thumbnail_url']) && $request->filled('thumbnail_attachment_id')) {
                    $thumbRecord = \App\Models\MediaUpload::where('id', $request->input('thumbnail_attachment_id'))->where('type', 'thumbnail')->first();
                    if ($thumbRecord) {
                        $data['thumbnail_url'] = $thumbRecord->url;
                        $data['thumbnail_media_id'] = $thumbRecord->id;
                    }
                }
                $data['image_attachment_ids'] = null;
            }

            if (array_key_exists('amazon_asin', $data)) {
                $data['amazon_asin'] = static::sanitizeAmazonAsin($data['amazon_asin']);
            }

            $nullableStrings = ['destination_link', 'whatsapp_number', 'keywords', 'location', 'brags_tag', 'shnoupon_code', 'text_overlay', 'product_reviews_link', 'caption', 'item_reference'];
            foreach ($nullableStrings as $field) {
                if (array_key_exists($field, $data) && is_null($data[$field])) {
                    $data[$field] = '';
                }
            }

            $video->update($data);
        }

        $statusToSet = 'pending';
        if ($user->role === 'administrator') {
            $statusToSet = 'publish';
        }
        $video->update(['status' => $statusToSet]);

        if ($request->filled('boost_plan_id')) {
            $plan = \App\Models\BoostPlan::find($request->boost_plan_id);
            if ($plan) {
                $subtotal = floatval($plan->price);
                $vatRateSetting = \App\Models\Setting::get('invoice_vat_rate', '20');
                $vatTypeSetting = \App\Models\Setting::get('invoice_vat_type', 'percentage');
                $vatRate = floatval($vatRateSetting);
                $vatType = strtolower($vatTypeSetting);
                $vatAmount = 0.00;
                if ($vatRate > 0) {
                    if ($vatType === 'fixed') {
                        $vatAmount = $vatRate;
                    } else {
                        $vatAmount = $subtotal * ($vatRate / 100);
                    }
                }
                $budget = $subtotal + $vatAmount;

                $startDate = \Carbon\Carbon::now();
                $endDate = $startDate->copy()->addDays($plan->duration_days);

                $checkout = \App\Models\CampaignCheckout::create([
                    'seller_id'       => $sellerId,
                    'boost_plan_id'   => $plan->id,
                    'campaign_name'   => 'Boost for ' . ($video->caption ?: 'Video #' . $video->id),
                    'boost_plan_name' => $plan->name,
                    'video_ids'       => [$video->id],
                    'category_ids'    => [$video->category_id],
                    'start_date'      => $startDate,
                    'end_date'        => $endDate,
                    'subtotal'        => $subtotal,
                    'vat_amount'      => $vatAmount,
                    'total'           => $budget,
                    'source'          => 'web',
                    'status'          => 'pending',
                ]);

                $currency    = 'gbp';
                $amountCents = intval(round($budget * 100));
                $successUrl  = route('seller.campaigns.success') . '?session_id={CHECKOUT_SESSION_ID}';
                $cancelUrl   = route('seller.campaigns.cancel') . '?checkout_id=' . $checkout->id;

                $sessionRes = \App\Services\StripeService::request('/v1/checkout/sessions', [
                    'payment_method_types' => ['card'],
                    'line_items' => [[
                        'price_data' => [
                            'currency'     => $currency,
                            'product_data' => ['name' => 'Video Boost: ' . $plan->name],
                            'unit_amount'  => $amountCents,
                        ],
                        'quantity' => 1,
                    ]],
                    'mode' => 'payment',
                    'success_url' => $successUrl,
                    'cancel_url'  => $cancelUrl,
                    'metadata' => [
                        'checkout_id' => $checkout->id,
                        'type' => 'campaign',
                        'seller_id' => $sellerId
                    ]
                ], 'POST');

                if (isset($sessionRes['id']) && isset($sessionRes['url'])) {
                    $checkout->update(['stripe_session_id' => $sessionRes['id']]);
                    return response()->json([
                        'status'  => 'success',
                        'message' => 'Video published successfully. Redirecting to payment...',
                        'data'    => $this->buildVideoData($video),
                        'stripe_url' => $sessionRes['url']
                    ], 200);
                }
            }
        }

        $msg = $video->isImageCard() ? 'Image Card published successfully.' : 'Video published successfully.';

        return response()->json([
            'status'  => 'success',
            'message' => $msg,
            'data'    => $this->buildVideoData($video),
        ], 200);
    }

    // GET /vendor/videos
    public function getVendorVideos(Request $request)
    {
        $user = $request->user();
        $status = $request->input('status', 'any');

        $query = Video::where('seller_id', $user->id)->orderBy('created_at', 'desc');

        if ($status === 'any') {
            $query->whereIn('status', ['publish', 'draft', 'pending']);
        } else {
            $query->where('status', $status);
        }

        $videos = $query->get();

        $data = [];
        foreach ($videos as $video) {
            $data[] = $this->buildVideoData($video);
        }

        return response()->json([
            'status'  => 'success',
            'message' => 'Videos retrieved successfully.',
            'data'    => $data,
        ], 200);
    }

    // GET /vendor/videos/drafts
    public function getVendorDrafts(Request $request)
    {
        $user = $request->user();

        $videos = Video::where('seller_id', $user->id)
            ->where('status', 'draft')
            ->orderBy('created_at', 'desc')
            ->get();

        $data = [];
        foreach ($videos as $video) {
            $data[] = $this->buildVideoData($video);
        }

        return response()->json([
            'status'  => 'success',
            'message' => 'Draft videos retrieved successfully.',
            'data'    => $data,
        ], 200);
    }

    // GET /vendor/videos/{id}
    public function getVendorVideo(Request $request, $id)
    {
        $user = $request->user();
        $video = Video::where('id', intval($id))->where('seller_id', $user->id)->first();

        if (!$video) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Video not found.',
            ], 404);
        }

        return response()->json([
            'status'  => 'success',
            'data'    => $this->buildVideoData($video),
        ], 200);
    }

    // PUT /vendor/videos/{id}
    public function updateVideo(Request $request, $id)
    {
        $user = $request->user();

        if ($user->role === 'seller') {
            if (!$user->isSubscriptionActive()) {
                return response()->json([
                    'status'  => 'error',
                    'message' => 'Active subscription required to update videos.',
                ], 403);
            }
        }

        $video = Video::where('id', intval($id));
        if ($user->role !== 'administrator') {
            $video = $video->where('seller_id', $user->id);
        }
        $video = $video->first();

        if (!$video) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Video not found or access denied.',
            ], 404);
        }

        if (!$request->filled('destination_link')) {
            return response()->json([
                'status'  => 'error',
                'message' => 'The User Destination Link is required.'
            ], 422);
        }

        if ($request->filled('destination_link')) {
            $destUrl = $this->formatAndValidateUrl($request, 'destination_link');
            if ($destUrl === false) {
                return response()->json(['status' => 'error', 'message' => 'The User Destination Link must be a valid web URL.'], 422);
            }
            $request->merge(['destination_link' => $destUrl]);
        }
        if ($request->filled('product_reviews_link')) {
            $revUrl = $this->formatAndValidateUrl($request, 'product_reviews_link');
            if ($revUrl === false) {
                return response()->json(['status' => 'error', 'message' => 'The Product Reviews Link must be a valid web URL.'], 422);
            }
            $request->merge(['product_reviews_link' => $revUrl]);
        }

        $oldShnouponCode = $video->shnoupon_code;

        $data = $request->only([
            'brand_id',
            'category_id',
            'child_category_id',
            'age_restriction',
            'destination_link',
            'price',
            'keywords',
            'location',
            'brags_tag',
            'shnoupon_code',
            'amazon_asin',
            'text_overlay',
            'caption',
            'video_url',
            'thumbnail_url',
            'item_reference',
            'product_reviews_link',
            'audio_type',
            'audio_title',
            'audio_url',
            'audio_track_id',
            'audio_rights_confirmed',
            'product_ids',
            'status',
            'comments_enabled'
        ]);

        if (array_key_exists('comments_enabled', $data)) {
            $data['comments_enabled'] = $request->boolean('comments_enabled');
        }
        if (array_key_exists('audio_rights_confirmed', $data)) {
            $data['audio_rights_confirmed'] = $request->boolean('audio_rights_confirmed');
        }
        if (empty($data['brags_tag']) && $request->filled('brag_tag')) {
            $data['brags_tag'] = $request->input('brag_tag');
        }

        if (array_key_exists('price', $data)) {
            $data['price'] = $this->normalizePriceValue($data['price']);
        }

        $mediaType = strtolower(trim($request->input('media_type', $video->media_type ?: 'video')));
        $data['media_type'] = $mediaType;

        if ($mediaType === 'image') {
            $imgResult = $this->handleImageCardUploads($request, $video);
            if (is_string($imgResult)) {
                return response()->json([
                    'status'  => 'error',
                    'message' => $imgResult,
                ], 422);
            }
            [$imageAttachmentIds, $imageUrls] = $imgResult;
            $data['image_attachment_ids'] = $imageAttachmentIds;
            $data['thumbnail_url'] = $imageUrls[0];
            $data['thumbnail_media_id'] = $imageAttachmentIds[0];
            $data['video_url'] = null;
            $data['video_media_id'] = null;
        } else {
            $videoMediaId = $video->video_media_id;
            $videoUrl = $video->video_url ?: '';
            $videoAttachmentId = intval($request->input('video_attachment_id', 0));

            if ($request->hasFile('video')) {
                $videoRelPath = $request->file('video')->store('videos', 'public');
                $videoUrl = public_asset('storage/' . $videoRelPath);
                $videoMedia = \App\Models\MediaUpload::create([
                    'user_id'  => $user->id,
                    'type'     => 'video',
                    'url'      => $videoUrl,
                    'rel_path' => $videoRelPath,
                ]);
                $videoMediaId = $videoMedia->id;
            } elseif ($videoAttachmentId > 0) {
                $videoRecord = \App\Models\MediaUpload::where('id', $videoAttachmentId)->where('type', 'video')->first();
                if ($videoRecord) {
                    $videoUrl = $videoRecord->url;
                    $videoMediaId = $videoRecord->id;
                }
            } elseif ($request->filled('video_url') || $request->filled('url')) {
                $videoUrl = $request->input('video_url', '') ?: $request->input('url', '');
            }

            $thumbMediaId = $video->thumbnail_media_id;
            $thumbUrl = $video->thumbnail_url ?: '';
            $thumbAttachmentId = intval($request->input('thumbnail_attachment_id', 0));

            $thumbFile = null;
            if ($request->hasFile('thumbnail')) {
                $thumbFile = $request->file('thumbnail');
            } elseif ($request->hasFile('image')) {
                $thumbFile = $request->file('image');
            }

            if ($thumbFile) {
                $thumbRelPath = $thumbFile->store('thumbnails', 'public');
                $thumbUrl = public_asset('storage/' . $thumbRelPath);
                $thumbMedia = \App\Models\MediaUpload::create([
                    'user_id'  => $user->id,
                    'type'     => 'thumbnail',
                    'url'      => $thumbUrl,
                    'rel_path' => $thumbRelPath,
                ]);
                $thumbMediaId = $thumbMedia->id;
            } elseif ($thumbAttachmentId > 0) {
                $thumbRecord = \App\Models\MediaUpload::where('id', $thumbAttachmentId)->where('type', 'thumbnail')->first();
                if ($thumbRecord) {
                    $thumbUrl = $thumbRecord->url;
                    $thumbMediaId = $thumbRecord->id;
                }
            } elseif ($request->filled('thumbnail_url')) {
                $thumbUrl = $request->input('thumbnail_url', '');
            }

            $data['video_url'] = $videoUrl;
            $data['video_media_id'] = $videoMediaId;
            $data['thumbnail_url'] = $thumbUrl;
            $data['thumbnail_media_id'] = $thumbMediaId;
            $data['image_attachment_ids'] = null;
        }

        if (array_key_exists('brand_id', $data)) {
            if (empty($data['brand_id']) || !Brand::where('id', $data['brand_id'])->exists()) {
                $fallbackBrand = Brand::first();
                if ($fallbackBrand) {
                    $data['brand_id'] = $fallbackBrand->id;
                } else {
                    $newBrand = Brand::create([
                        'name' => 'General Brand',
                        'slug' => 'general-brand',
                        'status' => 'publish',
                        'seller_id' => $user->id,
                    ]);
                    $data['brand_id'] = $newBrand->id;
                }
            }
        }

        if (array_key_exists('category_id', $data)) {
            if (empty($data['category_id']) || !Category::where('id', $data['category_id'])->exists()) {
                $fallbackCategory = Category::where('parent', 0)->first() ?: Category::first();
                if ($fallbackCategory) {
                    $data['category_id'] = $fallbackCategory->id;
                } else {
                    $newCategory = Category::create([
                        'name' => 'General Category',
                        'slug' => 'general-category',
                        'parent' => 0,
                        'count' => 0,
                    ]);
                    $data['category_id'] = $newCategory->id;
                }
            }
        }

        if (array_key_exists('child_category_id', $data)) {
            if (empty($data['child_category_id']) || !Category::where('id', $data['child_category_id'])->exists()) {
                $data['child_category_id'] = null;
            }
        }

        if (array_key_exists('product_ids', $data) && !is_array($data['product_ids'])) {
            $data['product_ids'] = json_decode($data['product_ids'], true) ?: [];
        }

        if (array_key_exists('status', $data) && $user->role === 'seller' && $data['status'] === 'publish') {
            if ($video->status !== 'publish') {
                $data['status'] = 'pending';
            }
        }

        if (array_key_exists('amazon_asin', $data)) {
            $data['amazon_asin'] = static::sanitizeAmazonAsin($data['amazon_asin']);
        }

        $video->update($data);

        // If a shnoupon code is added or changed on a published video
        if (
            $video->status === 'publish' &&
            array_key_exists('shnoupon_code', $data) &&
            $data['shnoupon_code'] !== $oldShnouponCode &&
            !empty($data['shnoupon_code'])
        ) {
            $this->notifyUsersAboutShnoupon($video);
        }

        $msg = $video->isImageCard() ? 'Image Card updated successfully.' : 'Video updated successfully.';

        return response()->json([
            'status'  => 'success',
            'message' => $msg,
            'data'    => $this->buildVideoData($video),
        ], 200);
    }

    // PATCH /vendor/videos/{id}/edit
    // Alias for post-upload metadata edits from the seller app.
    public function updateUploadedVideo(Request $request, $id)
    {
        return $this->updateVideo($request, $id);
    }

    // POST / PATCH /vendor/videos/{id}/shnoupon
    public function updateShnouponCode(Request $request, $id)
    {
        $user = $request->user();

        if ($user->role === 'seller') {
            if (!$user->isSubscriptionActive()) {
                return response()->json([
                    'status'  => 'error',
                    'message' => 'Active subscription required to update videos.',
                ], 403);
            }
        }

        $video = Video::where('id', intval($id));
        if ($user->role !== 'administrator') {
            $video = $video->where('seller_id', $user->id);
        }
        $video = $video->first();

        if (!$video) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Video not found or access denied.',
            ], 404);
        }

        $oldCode = $video->shnoupon_code;
        $newCode = trim(strval($request->input('shnoupon_code', $request->input('code', ''))));

        $video->shnoupon_code = $newCode;
        $video->save();

        if ($video->status === 'publish' && !empty($newCode) && $newCode !== $oldCode) {
            $this->notifyUsersAboutShnoupon($video);
        }

        return response()->json([
            'status'  => 'success',
            'message' => 'SHNOUPON code updated successfully.',
            'data'    => $this->buildVideoData($video),
        ], 200);
    }

    // DELETE /vendor/videos/{id}
    public function deleteVideo(Request $request, $id)
    {
        $user = $request->user();

        if ($user->role === 'seller') {
            if (!$user->isSubscriptionActive()) {
                return response()->json([
                    'status'  => 'error',
                    'message' => 'Active subscription required to delete videos.',
                ], 403);
            }
        }

        $video = Video::where('id', intval($id));
        if ($user->role !== 'administrator') {
            $video = $video->where('seller_id', $user->id);
        }
        $video = $video->first();

        if (!$video) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Video not found or access denied.',
            ], 404);
        }

        $video->delete();

        return response()->json([
            'status'  => 'success',
            'message' => 'Video deleted successfully.',
        ], 200);
    }

    // GET /vendor/videos/{id}/analytics
    public function getVideoAnalytics(Request $request, $id)
    {
        $user = $request->user();
        $video = Video::where('id', intval($id))->where('seller_id', $user->id)->first();

        if (!$video) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Video not found.',
            ], 404);
        }

        $views = $video->views;
        $likes = $video->likes;
        $shares = $video->shares;
        $clicks = $video->clicks;
        $watchSeconds = $video->watch_time_seconds;

        $completions = intval($views * 0.4);
        $avgWatchTime = $views > 0 ? round($watchSeconds / $views, 1) : 0;
        $completionRate = $views > 0 ? round(($completions / $views) * 100, 1) . '%' : '0%';

        return response()->json([
            'status'  => 'success',
            'message' => 'Video analytics retrieved.',
            'data'    => [
                'video_id'          => $video->id,
                'views'             => $views,
                'likes'             => $likes,
                'shares'            => $shares,
                'link_clicks'       => $clicks,
                'watch_time_seconds' => intval($watchSeconds),
                'avg_watch_time'    => $avgWatchTime,
                'completions'       => $completions,
                'completion_rate'   => $completionRate,
            ],
        ], 200);
    }

    // POST /customer/videos/{id}/report
    public function reportVideo(Request $request, $id)
    {
        $user = $request->user();
        $reason = $request->input('reason', '');
        $details = $request->input('details', '');

        if (empty($reason)) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Please provide a reason for reporting.',
            ], 400);
        }

        $video = Video::find($id);
        if (!$video) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Video not found.',
            ], 404);
        }

        ContentReport::create([
            'user_id' => $user->id,
            'reportable_id' => $video->id,
            'reportable_type' => Video::class,
            'reason' => $reason,
            'details' => $details,
        ]);

        return response()->json([
            'status'  => 'success',
            'message' => 'Video reported successfully. Our moderation team will review it.',
        ], 200);
    }

    private function formatAndValidateUrl(Request $request, string $field): ?string
    {
        if (!$request->has($field) || is_null($request->input($field))) {
            return null;
        }

        $val = trim(strval($request->input($field)));
        if ($val === '') {
            return '';
        }

        if (!preg_match('~^https?://~i', $val)) {
            $val = 'https://' . $val;
        }

        if (filter_var($val, FILTER_VALIDATE_URL) === false) {
            return false;
        }

        return $val;
    }

    private function notifyUsersAboutShnoupon(Video $video)
    {
        $userIds = \App\Models\User::whereRaw("JSON_CONTAINS(COALESCE(shnoup_wishlist, '[]'), ?)", [(string) $video->id])
            ->orWhereRaw("JSON_CONTAINS(COALESCE(shnoup_basket, '[]'), ?)", ['{"video_id": ' . $video->id . '}'])
            ->pluck('id')
            ->toArray();

        $userIds = array_unique($userIds);

        foreach ($userIds as $userId) {
            \App\Services\NotificationService::send(
                $userId,
                'SHNOUPON Added!',
                "A SHNOUPON has just been added to a product in your Wishlist or Basket!",
                [
                    'type'     => 'shnoupon_added',
                    'video_id' => (string) $video->id,
                ]
            );
        }
    }
}
