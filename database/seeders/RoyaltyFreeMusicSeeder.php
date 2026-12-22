<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\RoyaltyFreeMusic;

class RoyaltyFreeMusicSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $tracks = [
            // Calm
            [
                'title' => 'Peaceful Horizon',
                'artist' => 'SHNOUP Audio Library',
                'category' => 'Calm',
                'duration_seconds' => 120,
                'audio_url' => 'https://cdn.pixabay.com/download/audio/2022/05/27/audio_1808fbf07a.mp3',
                'cover_image_url' => null,
                'is_active' => true,
            ],
            [
                'title' => 'Gentle Breeze',
                'artist' => 'SHNOUP Audio Library',
                'category' => 'Calm',
                'duration_seconds' => 95,
                'audio_url' => 'https://cdn.pixabay.com/download/audio/2022/03/15/audio_c8c8a7051d.mp3',
                'cover_image_url' => null,
                'is_active' => true,
            ],

            // Corporate
            [
                'title' => 'Innovative Mindset',
                'artist' => 'SHNOUP Audio Library',
                'category' => 'Corporate',
                'duration_seconds' => 110,
                'audio_url' => 'https://cdn.pixabay.com/download/audio/2022/10/14/audio_9939f60a97.mp3',
                'cover_image_url' => null,
                'is_active' => true,
            ],
            [
                'title' => 'Business Success Overview',
                'artist' => 'SHNOUP Audio Library',
                'category' => 'Corporate',
                'duration_seconds' => 135,
                'audio_url' => 'https://cdn.pixabay.com/download/audio/2022/01/18/audio_d0a13f69d2.mp3',
                'cover_image_url' => null,
                'is_active' => true,
            ],

            // Motivational
            [
                'title' => 'Inspiring Journey',
                'artist' => 'SHNOUP Audio Library',
                'category' => 'Motivational',
                'duration_seconds' => 140,
                'audio_url' => 'https://cdn.pixabay.com/download/audio/2022/08/02/audio_884fe92db1.mp3',
                'cover_image_url' => null,
                'is_active' => true,
            ],
            [
                'title' => 'Achieving Dreams',
                'artist' => 'SHNOUP Audio Library',
                'category' => 'Motivational',
                'duration_seconds' => 105,
                'audio_url' => 'https://cdn.pixabay.com/download/audio/2022/11/06/audio_c2d8df26d6.mp3',
                'cover_image_url' => null,
                'is_active' => true,
            ],

            // Upbeat
            [
                'title' => 'Energetic Grooves',
                'artist' => 'SHNOUP Audio Library',
                'category' => 'Upbeat',
                'duration_seconds' => 88,
                'audio_url' => 'https://cdn.pixabay.com/download/audio/2022/03/10/audio_c8c3666b6c.mp3',
                'cover_image_url' => null,
                'is_active' => true,
            ],
            [
                'title' => 'Funky Retail Vibe',
                'artist' => 'SHNOUP Audio Library',
                'category' => 'Upbeat',
                'duration_seconds' => 115,
                'audio_url' => 'https://cdn.pixabay.com/download/audio/2022/05/16/audio_c8160f64c6.mp3',
                'cover_image_url' => null,
                'is_active' => true,
            ],

            // Exciting
            [
                'title' => 'High Energy Pulse',
                'artist' => 'SHNOUP Audio Library',
                'category' => 'Exciting',
                'duration_seconds' => 90,
                'audio_url' => 'https://cdn.pixabay.com/download/audio/2022/04/27/audio_403c942475.mp3',
                'cover_image_url' => null,
                'is_active' => true,
            ],

            // Happy
            [
                'title' => 'Sunny Afternoon',
                'artist' => 'SHNOUP Audio Library',
                'category' => 'Happy',
                'duration_seconds' => 100,
                'audio_url' => 'https://cdn.pixabay.com/download/audio/2022/01/21/audio_317424ad41.mp3',
                'cover_image_url' => null,
                'is_active' => true,
            ],

            // Lifestyle
            [
                'title' => 'Chill Coffee Shop',
                'artist' => 'SHNOUP Audio Library',
                'category' => 'Lifestyle',
                'duration_seconds' => 130,
                'audio_url' => 'https://cdn.pixabay.com/download/audio/2022/02/07/audio_b28e678b87.mp3',
                'cover_image_url' => null,
                'is_active' => true,
            ],

            // Seasonal
            [
                'title' => 'Festive Celebration',
                'artist' => 'SHNOUP Audio Library',
                'category' => 'Seasonal',
                'duration_seconds' => 125,
                'audio_url' => 'https://cdn.pixabay.com/download/audio/2022/11/25/audio_24e0ec997b.mp3',
                'cover_image_url' => null,
                'is_active' => true,
            ],
        ];

        foreach ($tracks as $track) {
            RoyaltyFreeMusic::updateOrCreate(
                ['title' => $track['title'], 'category' => $track['category']],
                $track
            );
        }
    }
}
