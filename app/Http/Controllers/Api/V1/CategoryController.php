<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\CategoryResource;
use App\Models\Category;
use App\Models\Post;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class CategoryController extends Controller
{
    public function index(): AnonymousResourceCollection
    {
        $categories = Category::query()
            ->withCount([
                'posts' => function (Builder $query): void {
                    $query->where('status', Post::STATUS_PUBLISHED)
                        ->whereNotNull('published_at');
                },
            ])
            ->orderBy('name')
            ->get();

        return CategoryResource::collection($categories);
    }
}
