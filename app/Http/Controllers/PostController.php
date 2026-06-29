<?php

namespace App\Http\Controllers;

use App\Http\Requests\PostRequest;
use App\Http\Resources\PostResource;
use App\Models\Post;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;

class PostController extends Controller
{
    public function index(): AnonymousResourceCollection
    {
        $posts = Post::query()
            ->with('user')
            ->withCount(['comments', 'likes'])
            ->latest()
            ->paginate(15);

        return PostResource::collection($posts);
    }

    public function store(PostRequest $request): JsonResponse
    {
        $post = $request->user()->posts()->create($request->validated());
        $post->load('user')->loadCount(['comments', 'likes']);

        return (new PostResource($post))
            ->response()
            ->setStatusCode(201);
    }

    public function show(Post $post): PostResource
    {
        $post->load('user')->loadCount(['comments', 'likes']);

        return new PostResource($post);
    }

    public function update(PostRequest $request, Post $post): PostResource
    {
        $this->authorize('update', $post);

        $post->update($request->validated());
        $post->load('user')->loadCount(['comments', 'likes']);

        return new PostResource($post);
    }

    public function destroy(Post $post): Response
    {
        $this->authorize('delete', $post);

        $post->delete();

        return response()->noContent();
    }
}
