<?php

namespace App\Http\Controllers;

use App\Models\Like;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log; // <-- Tambahkan ini

class LikeController extends Controller
{
    public function store(Request $request, $beritaId)
    {
        // Mendapatkan IP Address yang lebih akurat dari header proxy (jika ada)
        $ipAddress = $request->header('CF-Connecting-IP') ?? $request->ip();

        Log::info('IP Address Detected: ' . $ipAddress); // <-- TAMBAHKAN BARIS INI

        $existingLike = Like::where('berita_id', $beritaId)
                            ->where('ip_address', $ipAddress)
                            ->first();

        if ($existingLike) {
            $existingLike->delete();
            $message = 'unlike';
        } else {
            Like::create([
                'berita_id' => $beritaId,
                'ip_address' => $ipAddress,
            ]);
            $message = 'like';
        }

        $totalLikes = Like::where('berita_id', $beritaId)->count();

        return response()->json([
            'message' => $message,
            'likes' => $totalLikes,
        ]);
    }
}