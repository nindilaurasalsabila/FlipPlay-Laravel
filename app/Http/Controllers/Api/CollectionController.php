<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Media;
use App\Http\Resources\MediaResource;
use Illuminate\Http\Request;

class CollectionController extends Controller
{
    /**
     * Menampilkan koleksi media milik user.
     */
    public function index(User $user)
    {
        $media = $user->media()->get();

        return MediaResource::collection($media);
    }

    /**
     * Menambahkan media ke koleksi user.
     */
    public function store(User $user, Media $medium)
    {
        // Cek apakah media sudah ada di koleksi user.
        if ($user->media()->where('media.id', $medium->id)->exists()) {
            return response()->json([
                'success' => false,
                'message' => 'Media sudah ada di koleksi.'
            ], 409);
        }

        // Menambahkan relasi media ke user.
        $user->media()->attach($medium->id);

        return response()->json([
            'success' => true,
            'message' => 'Media berhasil ditambahkan ke koleksi.'
        ], 201);
    }

    /**
     * Menghapus media dari koleksi user.
     */
    public function destroy(User $user, Media $medium)
    {
        // Menghapus relasi media dari koleksi user.
        $deleted = $user->media()->detach($medium->id);

        if (!$deleted) {
            return response()->json([
                'success' => false,
                'message' => 'Media tidak ditemukan dalam koleksi.'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Media berhasil dihapus dari koleksi.'
        ], 200);
    }
}
