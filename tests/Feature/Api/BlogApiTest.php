<?php

namespace Tests\Feature\Api;

use App\Models\Category;
use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use PHPOpenSourceSaver\JWTAuth\Facades\JWTAuth;
use Tests\TestCase;

class BlogApiTest extends TestCase
{
    use RefreshDatabase;

    private function resetApiAuth(): void
    {
        $this->app['auth']->forgetGuards();
        $this->app['tymon.jwt']->unsetToken();
        JWTAuth::unsetToken();
    }

    private function tokenFor(User $user): string
    {
        $this->resetApiAuth();

        return JWTAuth::fromUser($user);
    }

    public function test_public_endpoints_list_categories_and_filter_published_posts(): void
    {
        $web = Category::factory()->create(['name' => 'Web Systems', 'slug' => 'web-systems']);
        $mobile = Category::factory()->create(['name' => 'Mobile Dev', 'slug' => 'mobile-dev']);

        Post::factory()->published()->create([
            'category_id' => $web->id,
            'title' => 'Laravel JWT Guide',
        ]);
        Post::factory()->published()->create([
            'category_id' => $mobile->id,
            'title' => 'Flutter Offline Storage',
        ]);
        Post::factory()->draft()->create([
            'category_id' => $web->id,
            'title' => 'Hidden Private Draft',
        ]);

        $this->getJson('/api/v1/categories')
            ->assertOk()
            ->assertJsonCount(2, 'data');

        $this->getJson('/api/v1/posts')
            ->assertOk()
            ->assertJsonCount(2, 'data')
            ->assertJsonMissing(['title' => 'Hidden Private Draft']);

        $this->getJson('/api/v1/posts?category=web-systems')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.title', 'Laravel JWT Guide');

        $this->getJson('/api/v1/posts?search=Offline')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.title', 'Flutter Offline Storage');
    }

    public function test_show_post_hides_foreign_drafts_but_allows_owner(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $draft = Post::factory()->draft()->create(['user_id' => $owner->id]);

        $this->getJson("/api/v1/posts/{$draft->id}")->assertNotFound();

        $otherToken = $this->tokenFor($other);
        $this->withHeader('Authorization', 'Bearer '.$otherToken)
            ->getJson("/api/v1/posts/{$draft->id}")
            ->assertNotFound();

        $this->resetApiAuth();

        $ownerToken = $this->tokenFor($owner);
        $this->withHeader('Authorization', 'Bearer '.$ownerToken)
            ->getJson("/api/v1/posts/{$draft->id}")
            ->assertOk()
            ->assertJsonPath('data.id', $draft->id)
            ->assertJsonPath('data.status', 'draft');
    }

    public function test_authenticated_user_can_create_post_with_featured_image(): void
    {
        Storage::fake('public');

        $user = User::factory()->create();
        $category = Category::factory()->create();
        $token = $this->tokenFor($user);

        $this->postJson('/api/v1/posts', [
            'title' => 'Unauthenticated attempt',
        ])->assertUnauthorized();

        $this->withHeader('Authorization', 'Bearer '.$token)
            ->postJson('/api/v1/posts', [
                'title' => 'No',
                'body' => 'short',
            ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['title', 'category_id', 'body']);

        $image = UploadedFile::fake()->image('cover.jpg', 800, 600);

        $response = $this->withHeader('Authorization', 'Bearer '.$token)
            ->post('/api/v1/posts', [
                'title' => 'Stateless API Uploads',
                'category_id' => $category->id,
                'body' => 'Testing multipart featured image uploads via Laravel Storage.',
                'status' => 'published',
                'featured_image' => $image,
            ], ['Accept' => 'application/json']);

        $response->assertCreated()
            ->assertJsonPath('data.title', 'Stateless API Uploads')
            ->assertJsonPath('data.status', 'published');

        $post = Post::query()->where('title', 'Stateless API Uploads')->firstOrFail();
        $this->assertNotNull($post->featured_image);
        Storage::disk('public')->assertExists($post->featured_image);
    }

    public function test_only_post_owner_can_update_or_delete_post(): void
    {
        Storage::fake('public');

        $owner = User::factory()->create();
        $intruder = User::factory()->create();
        $storedPath = UploadedFile::fake()->image('old.png')->store('posts', 'public');

        $post = Post::factory()->published()->create([
            'user_id' => $owner->id,
            'featured_image' => $storedPath,
        ]);

        $intruderToken = $this->tokenFor($intruder);

        $this->withHeader('Authorization', 'Bearer '.$intruderToken)
            ->patchJson("/api/v1/posts/{$post->id}", ['title' => 'Hijacked title'])
            ->assertForbidden();

        $this->withHeader('Authorization', 'Bearer '.$intruderToken)
            ->deleteJson("/api/v1/posts/{$post->id}")
            ->assertForbidden();

        $this->resetApiAuth();

        $ownerToken = $this->tokenFor($owner);

        $this->withHeader('Authorization', 'Bearer '.$ownerToken)
            ->patchJson("/api/v1/posts/{$post->id}", [
                'title' => 'Updated by owner',
                'status' => 'draft',
            ])
            ->assertOk()
            ->assertJsonPath('data.title', 'Updated by owner')
            ->assertJsonPath('data.status', 'draft');

        $this->withHeader('Authorization', 'Bearer '.$ownerToken)
            ->deleteJson("/api/v1/posts/{$post->id}")
            ->assertOk();

        $this->assertDatabaseMissing('posts', ['id' => $post->id]);
        Storage::disk('public')->assertMissing($storedPath);
    }

    public function test_authenticated_users_can_comment_and_only_author_can_delete_comment(): void
    {
        $author = User::factory()->create();
        $other = User::factory()->create();
        $post = Post::factory()->published()->create();

        $this->postJson("/api/v1/posts/{$post->id}/comments", [
            'body' => 'Guest comment',
        ])->assertUnauthorized();

        $authorToken = $this->tokenFor($author);

        $created = $this->withHeader('Authorization', 'Bearer '.$authorToken)
            ->postJson("/api/v1/posts/{$post->id}/comments", [
                'body' => 'Great write-up on JWT security.',
            ]);

        $created->assertCreated()
            ->assertJsonPath('data.body', 'Great write-up on JWT security.')
            ->assertJsonPath('data.author.id', $author->id);

        $commentId = $created->json('data.id');

        $this->resetApiAuth();

        $otherToken = $this->tokenFor($other);
        $this->withHeader('Authorization', 'Bearer '.$otherToken)
            ->deleteJson("/api/v1/comments/{$commentId}")
            ->assertForbidden();

        auth('api')->forgetUser();

        $ownerToken = $this->tokenFor($author);
        $this->withHeader('Authorization', 'Bearer '.$ownerToken)
            ->deleteJson("/api/v1/comments/{$commentId}")
            ->assertOk();

        $this->assertDatabaseMissing('comments', ['id' => $commentId]);
    }

    public function test_missing_post_returns_404_json(): void
    {
        $this->getJson('/api/v1/posts/999999')->assertNotFound();
    }
}
