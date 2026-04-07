<?php

namespace App\Http\Controllers\Api;

use App\Http\Requests\StorePostRequest;
use App\Http\Requests\UpdatePostRequest;
use App\Http\Resources\PostResource;
use App\Models\Post;
use App\Events\PostCreated;
use Illuminate\Http\Request;

class PostController extends BaseApiController
{
    public function index()
    {
        $posts = Post::with('user')->latest()->paginate(10);

        return response()->json([
            'success' => true,
            'message' => 'List post',
            'data' => PostResource::collection($posts->items()),
            'meta' => [
                'current_page' => $posts->currentPage(),
                'last_page' => $posts->lastPage(),
                'per_page' => $posts->perPage(),
                'total' => $posts->total(),
            ],
        ]);
    }

    public function store(StorePostRequest $request)
    {
        $post = Post::create([
            'user_id' => $request->user()->id,
            'title' => $request['title'],
            'content' => $request['content'],
        ]);

        event(new PostCreated($post));

        return $this->sendResponse(
            new PostResource($post->load('user')),
            'Post berhasil dibuat',
            201
        );
    }

    public function show(string $id)
    {
        $post = Post::with('user')->find($id);

        if (! $post) {
            return $this->sendError('Post tidak ditemukan', null, 404);
        }

        return $this->sendResponse($post, 'Detail post');
    }

    public function update(UpdatePostRequest $request, string $id)
    {
        $post = Post::find($id);

        if (! $post) {
            return $this->sendError('Post tidak ditemukan', null, 404);
        }

        if ($request->user()->id !== $post->user_id && ! $request->user()->hasRole('admin')) {
            return $this->sendError('Tidak punya akses', null, 403);
        }

        $post->update($validated);

        return $this->sendResponse(
            new PostResource($post->load('user')),
            'Post berhasil diupdate'
        );
    }

    public function destroy(Request $request, string $id)
    {
        $post = Post::find($id);

        if (! $post) {
            return $this->sendError('Post tidak ditemukan', null, 404);
        }

        if ($request->user()->id !== $post->user_id && ! $request->user()->hasRole('admin')) {
            return $this->sendError('Tidak punya akses', null, 403);
        }

        $post->delete();

        return $this->sendResponse(null, 'Post berhasil dihapus');
    }
}