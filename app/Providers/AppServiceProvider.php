<?php

namespace App\Providers;

use App\Models\Category;
use App\Models\Post;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\View\View as BladeView;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        View::composer('layouts.app', function (BladeView $view): void {
            $categories = collect();

            if (Schema::hasTable('categories') && Schema::hasTable('posts')) {
                $categories = Category::query()
                    ->withCount([
                        'posts' => function (Builder $query): void {
                            $query->where('status', Post::STATUS_PUBLISHED)
                                ->whereNotNull('published_at');
                        },
                    ])
                    ->orderBy('name')
                    ->get();
            }

            $view->with('sidebarCategories', $categories);
        });
    }
}
