<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCommentRequest;
use App\Http\Resources\CommentResource;
use App\Models\Comment;
use App\Models\Post;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Gate;

class CommentController extends Controller
{
    public function store(StoreCommentRequest $request, Post $post): JsonResponse
    {
        /** @var User $user */
        $user = auth('api')->user();

        if (! Gate::forUser($user)->allows('view', $post)) {
            return response()->json([
                'message' => 'Post not found.',
            ], 404);
        }

        $comment = $post->comments()->create([
            'user_id' => $user->id,
            'body' => $request->validated('body'),
        ]);

        $comment->load('user');

        return (new CommentResource($comment))
            ->response()
            ->setStatusCode(201);
    }

    public function destroy(Comment $comment): JsonResponse
    {
        /** @var User $user */
        $user = auth('api')->user();

        if (! Gate::forUser($user)->allows('delete', $comment)) {
            return response()->json([
                'message' => 'You are not allowed to delete this comment.',
            ], 403);
        }

        $comment->delete();

        return response()->json([
            'message' => 'Comment deleted successfully.',
        ]);
    }
}
