<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class BlogController extends Controller
{
    public function index(Request $request): View
    {
        $categorySlug = trim($request->string('category')->toString());
        $search = trim($request->string('search')->toString());

        $activeCategory = $categorySlug !== ''
            ? Category::query()->where('slug', $categorySlug)->first()
            : null;

        $posts = Post::query()
            ->published()
            ->filter($categorySlug, $search)
            ->with(['user', 'category'])
            ->withCount('comments')
            ->latest('published_at')
            ->paginate(6)
            ->withQueryString();

        $recentPicks = Post::query()
            ->published()
            ->with(['user', 'category'])
            ->latest('published_at')
            ->limit(4)
            ->get();

        return view('posts.index', [
            'posts' => $posts,
            'activeCategory' => $activeCategory,
            'search' => $search,
            'recentPicks' => $recentPicks,
        ]);
    }

    public function show(Post $post): View
    {
        if (! Gate::forUser(auth()->user())->allows('view', $post)) {
            abort(404);
        }

        $post->load([
            'user',
            'category',
            'comments' => fn ($query) => $query->with('user')->latest(),
        ])->loadCount('comments');

        $relatedPosts = Post::query()
            ->published()
            ->where('category_id', $post->category_id)
            ->where('id', '!=', $post->id)
            ->with('user')
            ->latest('published_at')
            ->limit(3)
            ->get();

        return view('posts.show', [
            'post' => $post,
            'relatedPosts' => $relatedPosts,
        ]);
    }
}
