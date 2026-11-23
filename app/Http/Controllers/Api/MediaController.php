<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreMediaRequest;
use App\Http\Requests\UpdateMediaRequest;
use App\Http\Resources\MediaResource;
use App\Models\Media;

class MediaController extends Controller
{
    /**
     * Menampilkan semua data media.
     */
    public function index()
    {
        $media = Media::with('users')->get();

        return MediaResource::collection($media);
    }

    /**
     * Menambahkan data media baru.
     */
    public function store(StoreMediaRequest $request)
{
    $media = Media::create($request->validated());

    return (new MediaResource($media))
        ->response()
        ->setStatusCode(201);
}
    /**
     * Menampilkan detail satu media.
     */
    public function show(string $id)
    {
        $media = Media::with('users')->find($id);

        if (!$media) {
            return response()->json([
                'success' => false,
                'message' => 'Media tidak ditemukan'
            ], 404);
        }

        return new MediaResource($media);
    }

    /**
     * Memperbarui data media.
     */
    public function update(UpdateMediaRequest $request, string $id)
    {
        $media = Media::find($id);

        if (!$media) {
            return response()->json([
                'success' => false,
                'message' => 'Media tidak ditemukan'
            ], 404);
        }

        $media->update($request->validated());

        return new MediaResource($media);
    }

    /**
     * Menghapus data media.
     */
    public function destroy(string $id)
    {
        $media = Media::find($id);

        if (!$media) {
            return response()->json([
                'success' => false,
                'message' => 'Media tidak ditemukan'
            ], 404);
        }

        $media->delete();

        return response()->json([
            'success' => true,
            'message' => 'Media berhasil dihapus'
        ], 200);
    }
}
