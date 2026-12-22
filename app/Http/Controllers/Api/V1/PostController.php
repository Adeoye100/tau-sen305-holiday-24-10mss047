<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePostRequest;
use App\Http\Requests\UpdatePostRequest;
use App\Http\Resources\PostResource;
use App\Models\Post;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;

class PostController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $perPage = min(max((int) $request->integer('per_page', 10), 1), 50);

        $posts = Post::query()
            ->published()
            ->filter($request->string('category')->toString(), $request->string('search')->toString())
            ->with(['user', 'category'])
            ->withCount('comments')
            ->latest('published_at')
            ->paginate($perPage)
            ->withQueryString();

        return PostResource::collection($posts);
    }

    public function show(Post $post): PostResource|JsonResponse
    {
        /** @var ?User $user */
        $user = auth('api')->user();

        if (! Gate::forUser($user)->allows('view', $post)) {
            return response()->json([
                'message' => 'Post not found.',
            ], 404);
        }

        $post->load([
            'user',
            'category',
            'comments' => fn ($query) => $query->with('user')->latest(),
        ])->loadCount('comments');

        return new PostResource($post);
    }

    public function store(StorePostRequest $request): JsonResponse
    {
        /** @var User $user */
        $user = auth('api')->user();
        $validated = $request->validated();
        $status = $validated['status'] ?? Post::STATUS_PUBLISHED;

        $imagePath = null;

        if ($request->hasFile('featured_image')) {
            $imagePath = $request->file('featured_image')->store('posts', 'public');
        }

        $post = Post::query()->create([
            'user_id' => $user->id,
            'category_id' => $validated['category_id'],
            'title' => $validated['title'],
            'slug' => Post::generateUniqueSlug($validated['title']),
            'body' => $validated['body'],
            'featured_image' => $imagePath,
            'status' => $status,
            'published_at' => $status === Post::STATUS_PUBLISHED ? now() : null,
        ]);

        $post->load(['user', 'category'])->loadCount('comments');

        return (new PostResource($post))
            ->response()
            ->setStatusCode(201);
    }

    public function update(UpdatePostRequest $request, Post $post): PostResource|JsonResponse
    {
        /** @var User $user */
        $user = auth('api')->user();

        if (! Gate::forUser($user)->allows('update', $post)) {
            return response()->json([
                'message' => 'You are not allowed to modify this post.',
            ], 403);
        }

        $validated = $request->validated();

        if (isset($validated['title']) && $validated['title'] !== $post->title) {
            $post->slug = Post::generateUniqueSlug($validated['title'], $post->id);
        }

        if (isset($validated['title'])) {
            $post->title = $validated['title'];
        }

        if (isset($validated['category_id'])) {
            $post->category_id = $validated['category_id'];
        }

        if (isset($validated['body'])) {
            $post->body = $validated['body'];
        }

        if (isset($validated['status'])) {
            $post->status = $validated['status'];

            if ($post->status === Post::STATUS_PUBLISHED && $post->published_at === null) {
                $post->published_at = now();
            } elseif ($post->status === Post::STATUS_DRAFT) {
                $post->published_at = null;
            }
        }

        if ($request->boolean('remove_image') && $post->featured_image !== null) {
            Storage::disk('public')->delete($post->featured_image);
            $post->featured_image = null;
        }

        if ($request->hasFile('featured_image')) {
            if ($post->featured_image !== null) {
                Storage::disk('public')->delete($post->featured_image);
            }

            $post->featured_image = $request->file('featured_image')->store('posts', 'public');
        }

        $post->save();
        $post->load(['user', 'category'])->loadCount('comments');

        return new PostResource($post);
    }

    public function destroy(Post $post): JsonResponse
    {
        /** @var User $user */
        $user = auth('api')->user();

        if (! Gate::forUser($user)->allows('delete', $post)) {
            return response()->json([
                'message' => 'You are not allowed to delete this post.',
            ], 403);
        }

        if ($post->featured_image !== null) {
            Storage::disk('public')->delete($post->featured_image);
        }

        $post->delete();

        return response()->json([
            'message' => 'Post deleted successfully.',
        ]);
    }
}
