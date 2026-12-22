<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\RoyaltyFreeMusic;
use Illuminate\Support\Str;

class AudioController extends Controller
{
    /**
     * Standard Royalty-Free Music Categories.
     */
    public const CATEGORIES = [
        'Calm',
        'Corporate',
        'Motivational',
        'Upbeat',
        'Exciting',
        'Happy',
        'Lifestyle',
        'Seasonal',
    ];

    /**
     * Standard Rights Confirmation Statement text.
     */
    public const RIGHTS_CONFIRMATION_STATEMENT = "I confirm that I and/or my company own the full rights to the audio being uploaded and accept full responsibility for ensuring I have permission to use it within SHNOUP.";

    /**
     * Get available Royalty-Free Music Categories.
     */
    public function getCategories()
    {
        return response()->json([
            'status' => 'success',
            'data' => [
                'categories' => self::CATEGORIES,
            ],
        ]);
    }

    /**
     * List and search Royalty-Free Music tracks.
     */
    public function listRoyaltyFree(Request $request)
    {
        $query = RoyaltyFreeMusic::where('is_active', true);

        if ($request->filled('category')) {
            $query->where('category', $request->input('category'));
        }

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('artist', 'like', "%{$search}%")
                  ->orWhere('category', 'like', "%{$search}%");
            });
        }

        $perPage = (int) $request->input('per_page', 20);
        $tracks = $query->orderBy('title', 'asc')->paginate($perPage);

        return response()->json([
            'status' => 'success',
            'data' => [
                'tracks' => $tracks->items(),
                'pagination' => [
                    'total'        => $tracks->total(),
                    'per_page'     => $tracks->perPage(),
                    'current_page' => $tracks->currentPage(),
                    'last_page'    => $tracks->lastPage(),
                ],
                'categories' => self::CATEGORIES,
            ],
        ]);
    }

    /**
     * Show a single Royalty-Free Music track detail.
     */
    public function showRoyaltyFree($id)
    {
        $track = RoyaltyFreeMusic::find($id);

        if (!$track || !$track->is_active) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Music track not found.',
            ], 404);
        }

        return response()->json([
            'status' => 'success',
            'data'   => $track,
        ]);
    }

    /**
     * Upload Custom Audio with mandatory Rights Confirmation.
     */
    public function uploadCustomAudio(Request $request)
    {
        $rightsConfirmed = filter_var($request->input('rights_confirmation'), FILTER_VALIDATE_BOOLEAN);

        if (!$rightsConfirmed) {
            return response()->json([
                'status'  => 'error',
                'message' => 'You must accept the rights confirmation statement before uploading custom audio.',
                'errors'  => [
                    'rights_confirmation' => [
                        'You must confirm: "' . self::RIGHTS_CONFIRMATION_STATEMENT . '"'
                    ]
                ]
            ], 422);
        }

        $request->validate([
            'audio_file' => 'required|file|mimes:mp3,wav,m4a,aac,ogg,webm|max:20480',
            'title'      => 'nullable|string|max:255',
        ]);

        $file = $request->file('audio_file');
        $filename = time() . '_' . Str::random(10) . '.' . $file->getClientOriginalExtension();
        $file->move(public_path('uploads/audios/custom'), $filename);

        $url = asset('uploads/audios/custom/' . $filename);
        $title = $request->input('title') ?: pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);

        return response()->json([
            'status'  => 'success',
            'message' => 'Custom audio uploaded successfully.',
            'data'    => [
                'audio_type'               => 'custom_upload',
                'audio_title'              => $title,
                'audio_url'                => $url,
                'file_name'                => $filename,
                'rights_confirmed'         => true,
                'rights_statement_text'    => self::RIGHTS_CONFIRMATION_STATEMENT,
            ],
        ], 201);
    }

    /**
     * Upload Voiceover Recording created within SHNOUP editor.
     */
    public function uploadVoiceover(Request $request)
    {
        $request->validate([
            'voiceover_file' => 'required|file|mimes:mp3,wav,m4a,aac,ogg,webm|max:20480',
            'title'          => 'nullable|string|max:255',
        ]);

        $file = $request->file('voiceover_file');
        $filename = time() . '_voiceover_' . Str::random(10) . '.' . $file->getClientOriginalExtension();
        $file->move(public_path('uploads/audios/voiceovers'), $filename);

        $url = asset('uploads/audios/voiceovers/' . $filename);
        $title = $request->input('title') ?: 'Voiceover Record';

        return response()->json([
            'status'  => 'success',
            'message' => 'Voiceover uploaded successfully.',
            'data'    => [
                'audio_type'  => 'voiceover',
                'audio_title' => $title,
                'audio_url'   => $url,
                'file_name'   => $filename,
            ],
        ], 201);
    }
}
