<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\SupportFaq;

class SupportFaqSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $topics = [
            [
                'topic_slug'   => 'how_to_use',
                'title'        => 'How to use SHNOUP',
                'keywords'     => 'how to use, how shnoup works, about shnoup, what is shnoup, how it works, guide, tutorial, use shnoup',
                'reply'        => "SHNOUP is a video discovery platform where you can discover exciting products from top brands and sellers!\n\n- Swipe **left** to add a video item to your Wishlist.\n- Swipe **right** to add it to your Basket.\n\n*Note: Purchases are made directly with the respective brand or seller.*",
                'quick_replies'=> 'Finding deals, Browse Brands, Contact Support',
                'is_active'    => true,
                'sort_order'   => 1,
            ],
            [
                'topic_slug'   => 'finding_deals',
                'title'        => 'Finding deals',
                'keywords'     => 'deal, deals, finding deals, discount, coupon, promo, offer, shnoupon, bargain',
                'reply'        => "Sellers post exclusive **Shnoupon** discount codes and special offers on their videos!\n\nLook for the 🎟 discount icon on videos to reveal promo codes you can use when purchasing directly from sellers.",
                'quick_replies'=> 'How to use SHNOUP, Browse Videos, Contact Support',
                'is_active'    => true,
                'sort_order'   => 2,
            ],
            [
                'topic_slug'   => 'reporting_seller',
                'title'        => 'Reporting a seller',
                'keywords'     => 'report seller, reporting a seller, report vendor, fake seller, fraud seller, seller issue, bad seller, vendor issue',
                'reply'        => "We take seller integrity very seriously. If you encounter a seller violating guidelines or acting suspiciously, tap **Contact Support** or email support@shnoup.com with the seller's name so our team can investigate immediately.",
                'quick_replies'=> 'Reporting inappropriate content, Contact Support',
                'is_active'    => true,
                'sort_order'   => 3,
            ],
            [
                'topic_slug'   => 'reporting_content',
                'title'        => 'Reporting inappropriate content',
                'keywords'     => 'report content, reporting inappropriate content, inappropriate, abuse, offensive, fake video, flag video, report video, bad content',
                'reply'        => "If you see a video or content that violates community guidelines (offensive, misleading, or inappropriate), please tap **Contact Support** or flag the video. Our team reviews all content reports within 24 hours.",
                'quick_replies'=> 'Reporting a seller, Contact Support',
                'is_active'    => true,
                'sort_order'   => 4,
            ],
            [
                'topic_slug'   => 'account_help',
                'title'        => 'Account help',
                'keywords'     => 'account, account help, login, sign in, password, forgot password, reset, profile, email change',
                'reply'        => "For account help, profile updates, or password resets, visit your profile settings. If you forgot your password, tap **Forgot Password** on the login screen or contact our support team.",
                'quick_replies'=> 'Contact Support, How to use SHNOUP',
                'is_active'    => true,
                'sort_order'   => 5,
            ],
            [
                'topic_slug'   => 'order_queries',
                'title'        => 'Order & Shipping Info',
                'keywords'     => 'order, orders, track, tracking, where is my order, delivery, shipping, ship, return, refund, cancel order',
                'reply'        => "Purchases and orders are made directly with individual brands and sellers, not processed directly through SHNOUP.\n\nFor order status, tracking, shipping times, or returns, please reach out directly to the brand or seller where you completed your purchase.",
                'quick_replies'=> 'How to use SHNOUP, Reporting a seller, Contact Support',
                'is_active'    => true,
                'sort_order'   => 6,
            ],
        ];

        foreach ($topics as $topic) {
            SupportFaq::updateOrCreate(
                ['topic_slug' => $topic['topic_slug']],
                $topic
            );
        }
    }
}
