<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Video;
use Illuminate\Support\Str;

class VideoShareController extends Controller
{
    // public function show($id)
    // {
    //     $video = Video::find($id);

    //     if (!$video || $video->status !== 'publish') {
    //         return redirect('/');
    //     }

    //     $title = "Watch this video on SHNOUP";
    //     if ($video->caption) {
    //         $title = Str::limit($video->caption, 60);
    //     }

    //     $description = "Check out this video from SHNOUP!";
    //     if ($video->description) {
    //         $description = Str::limit($video->description, 160);
    //     } elseif ($video->caption) {
    //         $description = Str::limit($video->caption, 160);
    //     }

    //     $image = url('images/default_thumbnail.png'); // Fallback
    //     if ($video->thumbnail) {
    //         $image = url('storage/' . $video->thumbnail);
    //         if (filter_var($video->thumbnail, FILTER_VALIDATE_URL)) {
    //             $image = $video->thumbnail;
    //         }
    //     }

    //     $url = url('/video/' . $id);
    //     $deepLink = "shnoup://video/" . $id;

    //     return view('video.share', compact('title', 'description', 'image', 'url', 'deepLink'));
    // }

    public function show($id)
    {
        $video = Video::with('brand')->find($id);

        if (!$video || $video->status !== 'publish') {
            return redirect('/');
        }

        $isImageCard = $video->isImageCard();
        $imageUrls = $video->getImageUrls();

        $title = $isImageCard ? "Check out this on SHNOUP" : "Watch this video on SHNOUP";
        $brandName = $video->brand ? $video->brand->name : "SHNOUP";
        if ($video->caption) {
            $title = Str::limit($video->caption, 60);
        }

        $description = $isImageCard ? "Check out this image card on SHNOUP!" : "Check out this video from SHNOUP!";
        if ($video->description) {
            $description = Str::limit($video->description, 160);
        } elseif ($video->caption) {
            $description = Str::limit($video->caption, 160);
        }

        $image = !empty($imageUrls) ? $imageUrls[0] : url('images/default_thumbnail.png');
        if ($video->thumbnail_url) {
            $image = url('storage/' . $video->thumbnail_url);
            if (filter_var($video->thumbnail_url, FILTER_VALIDATE_URL)) {
                $image = $video->thumbnail_url;
            }
        }

        $videoUrl = null;
        if (!$isImageCard && $video->video_url) {
            $videoUrl = url('storage/' . $video->video_url);
            if (filter_var($video->video_url, FILTER_VALIDATE_URL)) {
                $videoUrl = $video->video_url;
            }
        }

        $url = url('/video/' . $id);
        $deepLink = "shnoup://video/" . $id;
        $canonicalUrl = $url;
        $appCustomSchemeUrl = $deepLink;
        $playStoreUrl = "https://play.google.com/store/apps/details?id=com.snhoups.snhoup";
        $appStoreUrl = "https://apps.apple.com/in/app/shnoup/id6792732671";
        
        $price = $video->price;
        $shnoupon = $video->shnoupon_code;

        return view('video.share', compact('video', 'isImageCard', 'imageUrls', 'title', 'description', 'image', 'url', 'deepLink', 'videoUrl', 'brandName', 'canonicalUrl', 'appCustomSchemeUrl', 'playStoreUrl', 'appStoreUrl', 'price', 'shnoupon'));
    }
}
