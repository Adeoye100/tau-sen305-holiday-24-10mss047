<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePostRequest;
use App\Http\Requests\UpdatePostRequest;
use App\Models\Category;
use App\Models\Post;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class DashboardPostController extends Controller
{
    public function index(Request $request): View
    {
        /** @var User $user */
        $user = $request->user();
        $statusFilter = $request->string('status')->toString();

        $posts = $user->posts()
            ->with('category')
            ->withCount('comments')
            ->when(
                in_array($statusFilter, [Post::STATUS_DRAFT, Post::STATUS_PUBLISHED], true),
                fn ($query) => $query->where('status', $statusFilter),
            )
            ->latest('updated_at')
            ->paginate(10)
            ->withQueryString();

        $counts = [
            'all' => $user->posts()->count(),
            'published' => $user->posts()->where('status', Post::STATUS_PUBLISHED)->count(),
            'draft' => $user->posts()->where('status', Post::STATUS_DRAFT)->count(),
        ];

        return view('dashboard.index', [
            'posts' => $posts,
            'statusFilter' => $statusFilter,
            'counts' => $counts,
        ]);
    }

    public function create(): View
    {
        return view('posts.create', [
            'categories' => Category::query()->orderBy('name')->get(),
        ]);
    }

    public function store(StorePostRequest $request): RedirectResponse
    {
        /** @var User $user */
        $user = $request->user();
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

        $message = $post->isPublished()
            ? 'Post published to TAU Dispatch.'
            : 'Draft saved to your dashboard.';

        return redirect()->route('posts.show', $post)->with('status', $message);
    }

    public function edit(Post $post): View
    {
        Gate::authorize('update', $post);

        return view('posts.edit', [
            'post' => $post,
            'categories' => Category::query()->orderBy('name')->get(),
        ]);
    }

    public function update(UpdatePostRequest $request, Post $post): RedirectResponse
    {
        Gate::authorize('update', $post);

        $validated = $request->validated();

        if ($validated['title'] !== $post->title) {
            $post->slug = Post::generateUniqueSlug($validated['title'], $post->id);
        }

        $post->title = $validated['title'];
        $post->category_id = $validated['category_id'];
        $post->body = $validated['body'];
        $post->status = $validated['status'] ?? $post->status;

        if ($post->status === Post::STATUS_PUBLISHED && $post->published_at === null) {
            $post->published_at = now();
        } elseif ($post->status === Post::STATUS_DRAFT) {
            $post->published_at = null;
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

        return redirect()->route('posts.show', $post)
            ->with('status', 'Post updated successfully.');
    }

    public function destroy(Post $post): RedirectResponse
    {
        Gate::authorize('delete', $post);

        if ($post->featured_image !== null) {
            Storage::disk('public')->delete($post->featured_image);
        }

        $post->delete();

        return redirect()->route('dashboard')
            ->with('status', 'Post deleted.');
    }
}
