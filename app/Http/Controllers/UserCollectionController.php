<?php

namespace App\Http\Controllers;

use App\Http\Resources\UserResource;
use App\Models\Media;
use App\Models\User;
use Illuminate\Http\Request;

class UserCollectionController extends Controller
{
    // Menampilkan profil user beserta seluruh koleksi medianya
    public function showCollection($userId)
    {
        $user = User::with('media')->findOrFail($userId);
        return new UserResource($user);
    }

    // Custom Action: Menambahkan media ke koleksi user (attach)
    public function addToCollection(Request $request, $userId)
    {
        $request->validate([
            'media_id' => 'required|exists:media,id',
        ]);

        $user = User::findOrFail($userId);

        // Error Handling 409 Conflict jika media sudah ada di koleksi user
        if ($user->media()->where('media_id', $request->media_id)->exists()) {
            return response()->json([
                'message' => 'Media sudah ada di koleksi pengguna ini.'
            ], 409);
        }

        $user->media()->attach($request->media_id);

        return response()->json([
            'message' => 'Media berhasil ditambahkan ke koleksi.',
            'data'    => new UserResource($user->load('media'))
        ], 201);
    }

    // Custom Action: Menghapus media dari koleksi user (detach)
    public function removeFromCollection($userId, $mediaId)
    {
        $user = User::findOrFail($userId);
        Media::findOrFail($mediaId);

        if (!$user->media()->where('media_id', $mediaId)->exists()) {
            return response()->json([
                'message' => 'Media tidak ditemukan di dalam koleksi pengguna.'
            ], 404);
        }

        $user->media()->detach($mediaId);

        return response()->json([
            'message' => 'Media berhasil dihapus dari koleksi.'
        ], 200);
    }
}
