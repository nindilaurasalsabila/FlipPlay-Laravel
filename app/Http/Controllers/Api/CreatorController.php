<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Media;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CreatorController extends Controller
{
    // READ
    public function index()
    {
        $media = Media::latest()->get();

        return response()->json([
            'success' => true,
            'message' => 'Data Creator Studio berhasil ditampilkan',
            'data' => $media
        ], 200);
    }

    // CREATE
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'type' => 'required|string|max:255',
            'genre' => 'required|string|max:255',
            'description' => 'nullable|string',
            'poster' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('poster')) {
            $path = $request->file('poster')->store('posters', 'public');
            $validated['poster'] = Storage::url($path);
        }

        $media = Media::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Konten berhasil ditambahkan',
            'data' => $media
        ], 201);
    }

    // UPDATE
    public function update(Request $request, $id)
    {
        $media = Media::find($id);

        if (!$media) {
            return response()->json([
                'success' => false,
                'message' => 'Konten tidak ditemukan'
            ], 404);
        }

        $validated = $request->validate([
            'title' => 'sometimes|required|string|max:255',
            'type' => 'sometimes|required|string|max:255',
            'genre' => 'sometimes|required|string|max:255',
            'description' => 'nullable|string',
            'poster' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('poster')) {
            if ($media->poster && str_starts_with($media->poster, '/storage/')) {
                Storage::disk('public')->delete(
                    substr($media->poster, strlen('/storage/'))
                );
            }

            $path = $request->file('poster')->store('posters', 'public');
            $validated['poster'] = Storage::url($path);
        }

        $media->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Konten berhasil diperbarui',
            'data' => $media
        ], 200);
    }

    // DELETE
    public function destroy($id)
    {
        $media = Media::find($id);

        if (!$media) {
            return response()->json([
                'success' => false,
                'message' => 'Konten tidak ditemukan'
            ], 404);
        }

        if ($media->poster && str_starts_with($media->poster, '/storage/')) {
            Storage::disk('public')->delete(
                substr($media->poster, strlen('/storage/'))
            );
        }

        $media->delete();

        return response()->json([
            'success' => true,
            'message' => 'Konten berhasil dihapus'
        ], 200);
    }
}

