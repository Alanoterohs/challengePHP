<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class LikeController extends Controller
{
    public function store(Request $request, Post $post): JsonResponse
    {
        if ($post->likes()->whereBelongsTo($request->user())->exists()) {
            return $this->duplicateLikeResponse();
        }

        $post->likes()->create([
            'user_id' => $request->user()->id,
        ]);

        return response()->json([
            'message' => 'Post liked successfully.',
        ], 201);
    }

    public function destroy(Request $request, Post $post): Response
    {
        $post->likes()
            ->whereBelongsTo($request->user())
            ->delete();

        return response()->noContent();
    }

    private function duplicateLikeResponse(): JsonResponse
    {
        return response()->json([
            'message' => 'The authenticated user has already liked this post.',
        ], 409);
    }
}
