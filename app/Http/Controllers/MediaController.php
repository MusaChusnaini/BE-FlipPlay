<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreMediaRequest;
use App\Http\Resources\MediaResource;
use App\Models\Media;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MediaController extends Controller
{
    public function index(Request $request)
    {
        $query = Media::with('users');

        if ($request->filled('search')) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        return MediaResource::collection($query->paginate(10));
    }

    public function store(StoreMediaRequest $request)
    {
        $data = $request->validated();

        if ($request->hasFile('thumbnail')) {
            $data['thumbnail_path'] = $request->file('thumbnail')->store('thumbnails', 'public');
        }

        $media = Media::create($data);

        return (new MediaResource($media))
            ->response()
            ->setStatusCode(201);
    }

    public function show($id)
    {
        $media = Media::with('users')->findOrFail($id);
        return new MediaResource($media);
    }

    public function update(StoreMediaRequest $request, $id)
    {
        $media = Media::findOrFail($id);
        $data = $request->validated();

        if ($request->hasFile('thumbnail')) {
            if ($media->thumbnail_path) {
                Storage::disk('public')->delete($media->thumbnail_path);
            }
            $data['thumbnail_path'] = $request->file('thumbnail')->store('thumbnails', 'public');
        }

        $media->update($data);

        return new MediaResource($media);
    }

    public function destroy($id)
    {
        $media = Media::findOrFail($id);

        if ($media->thumbnail_path) {
            Storage::disk('public')->delete($media->thumbnail_path);
        }

        $media->delete();

        return response()->json([
            'message' => 'Media berhasil dihapus dari FlipPlay.'
        ], 200);
    }
    public function syncCatalog(Request $request)
{
    $data = $request->validate([
        'title'          => 'required|string|max:255',
        'type'           => 'required|in:anime,manga,drama',
        'genre'          => 'nullable|string|max:100',
        'total_episodes' => 'nullable|integer|min:1',
        'rating'         => 'nullable|numeric|min:0|max:10',
        'poster_url'     => 'nullable|string',
    ]);

    $media = Media::firstOrCreate(
        ['title' => $data['title']],
        [
            'type'           => $data['type'],
            'genre'          => $data['genre'] ?? 'General',
            'total_episodes' => $data['total_episodes'] ?? 1,
            'rating'         => $data['rating'] ?? 0,
            'poster_url'     => $data['poster_url'] ?? null,
        ]
    );

    return new MediaResource($media);
}
}
