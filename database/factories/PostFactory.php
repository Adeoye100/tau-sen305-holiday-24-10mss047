<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Post>
 */
class PostFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $title = rtrim(fake()->sentence(6), '.');

        return [
            'user_id' => User::factory(),
            'category_id' => Category::factory(),
            'title' => $title,
            'slug' => Str::slug($title).'-'.fake()->unique()->numberBetween(100, 9999),
            'body' => implode("\n\n", fake()->paragraphs(4)),
            'featured_image' => null,
            'status' => Post::STATUS_PUBLISHED,
            'published_at' => now()->subDays(fake()->numberBetween(0, 21)),
        ];
    }

    public function published(): static
    {
        return $this->state(fn (): array => [
            'status' => Post::STATUS_PUBLISHED,
            'published_at' => now()->subHours(fake()->numberBetween(1, 240)),
        ]);
    }

    public function draft(): static
    {
        return $this->state(fn (): array => [
            'status' => Post::STATUS_DRAFT,
            'published_at' => null,
        ]);
    }
}
