<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Seeder;

class PostSeeder extends Seeder
{
    public function run(): void
    {
        $adeoye = User::query()->where('email', 'adeoyeopeyemi951@gmail.com')->firstOrFail();
        $tolu = User::query()->where('email', 'tolu.balogun@tau.edu.ng')->firstOrFail();
        $chidinma = User::query()->where('email', 'chidinma.okafor@tau.edu.ng')->firstOrFail();

        $categories = Category::query()->pluck('id', 'slug');

        $posts = [
            [
                'user_id' => $adeoye->id,
                'category_id' => $categories['web-systems'],
                'title' => 'Moving from Vanilla PHP scripts to Laravel MVC',
                'slug' => 'moving-from-vanilla-php-to-laravel-mvc',
                'status' => Post::STATUS_PUBLISHED,
                'published_at' => now()->subDays(1)->subHours(3),
                'body' => "After spending a semester writing raw PDO queries and manual session checks in plain PHP, stepping into Laravel feels like trading loose tools for a workbench.\n\nInstead of mixing SQL statements and HTML echoes inside one file, each concern gets a clear home. Migrations describe the database schema in versioned PHP files, Eloquent models handle table relationships, Form Requests keep validation out of controllers, and Blade templates focus on rendering HTML.\n\nThe biggest practical win shows up when something changes. Adding a foreign key constraint or tightening a validation rule takes one edit in one file instead of hunting across ten procedural scripts.",
            ],
            [
                'user_id' => $adeoye->id,
                'category_id' => $categories['web-systems'],
                'title' => 'How JWT authentication works on stateless API routes',
                'slug' => 'how-jwt-authentication-works-on-stateless-api-routes',
                'status' => Post::STATUS_PUBLISHED,
                'published_at' => now()->subDays(2)->subHours(5),
                'body' => "Browser sessions rely on cookies and server-side storage, which works well for Blade forms. Mobile clients and external API consumers usually prefer stateless Bearer tokens instead.\n\nWhen a client sends credentials to POST /api/v1/auth/login, the server verifies the password hash and signs a JSON Web Token with HMAC-SHA256 using JWT_SECRET. Every protected request then attaches Authorization: Bearer <token> in the header.\n\nTwo habits keep JWT endpoints safe: always run ownership policies before editing or deleting a resource so a valid token for User A cannot touch User B's record, and invalidate tokens on logout and refresh.",
            ],
            [
                'user_id' => $tolu->id,
                'category_id' => $categories['software-engineering'],
                'title' => 'Writing feature tests that catch real regressions',
                'slug' => 'writing-feature-tests-that-catch-real-regressions',
                'status' => Post::STATUS_PUBLISHED,
                'published_at' => now()->subDays(3)->subHours(2),
                'body' => "It is tempting to skip automated tests on school projects when manual clicking in the browser already looks fine. That shortcut breaks down the first time you refactor a route or add an ownership check.\n\nFeature tests run against an in-memory SQLite database in milliseconds. One test file can register two users, confirm an unauthenticated request returns 401, prove the second user gets 403 Forbidden on the first user's post, and check that invalid payloads return 422.\n\nOnce those assertions pass, you can tidy up controllers or Blade views without guessing whether you broke an API contract.",
            ],
            [
                'user_id' => $chidinma->id,
                'category_id' => $categories['mobile-dev'],
                'title' => 'Keeping Flutter apps usable with zero internet',
                'slug' => 'keeping-flutter-apps-usable-with-zero-internet',
                'status' => Post::STATUS_PUBLISHED,
                'published_at' => now()->subDays(4)->subHours(6),
                'body' => "Campus Wi-Fi drops at the worst times, usually right before a quiz or practical check. Any student utility app that freezes without a live network connection stops being useful.\n\nTwo small choices prevent most offline failures. First, bundle your font files inside assets/fonts rather than pulling them over HTTP on startup. Second, serialize local models cleanly to JSON and write them to SharedPreferences or SQLite on every edit so closing the app never wipes user notes.\n\nOffline support does not require a complex sync engine when the data belongs to one device.",
            ],
            [
                'user_id' => $adeoye->id,
                'category_id' => $categories['software-engineering'],
                'title' => 'Why small incremental Git commits beat one bulk upload',
                'slug' => 'why-small-incremental-git-commits-beat-one-bulk-upload',
                'status' => Post::STATUS_PUBLISHED,
                'published_at' => now()->subDays(5)->subHours(4),
                'body' => "Pushing an entire semester project in a single commit named final upload hides how the software came together and makes reverting a bad edit painful.\n\nCommitting after each working slice keeps your history readable: scaffold first, migrations and models next, policies after that, then API routes, Blade views, and tests. If a change introduces a bug, git diff points directly to the guilty commit in seconds.\n\nGood commit hygiene also makes three-minute code defenses much easier because your git log doubles as a build outline.",
            ],
            [
                'user_id' => $tolu->id,
                'category_id' => $categories['study-notes'],
                'title' => 'Database indexing rules worth remembering before exams',
                'slug' => 'database-indexing-rules-worth-remembering-before-exams',
                'status' => Post::STATUS_PUBLISHED,
                'published_at' => now()->subDays(6)->subHours(1),
                'body' => "A table scan feels instant with twenty seeded rows and painfully slow with two hundred thousand rows. Indexes trade a small amount of write overhead and disk space for fast B-tree lookups.\n\nIn a blog schema, the columns you filter or sort on repeatedly deserve indexes: posts.slug (unique), posts.status, posts.published_at, and foreign keys like user_id and category_id.\n\nDo not index every column blindly. Index the columns that actually appear in WHERE, JOIN, and ORDER BY clauses.",
            ],
            [
                'user_id' => $chidinma->id,
                'category_id' => $categories['campus-life'],
                'title' => 'Late-night debugging habits that actually save time',
                'slug' => 'late-night-debugging-habits-that-actually-save-time',
                'status' => Post::STATUS_PUBLISHED,
                'published_at' => now()->subDays(7)->subHours(8),
                'body' => "When a route returns 500 at 1:00 a.m., randomly editing three files at once almost always creates two new bugs.\n\nRead the first line of the stack trace carefully, inspect php artisan route:list to confirm the middleware and URI match what you expect, and reproduce the bug in a minimal test case. Nine times out of ten the culprit is a missing fillable column, an unlinked storage directory, or a mismatched guard name.\n\nIf you have stared at the same error for thirty minutes without progress, drink water and step away for ten minutes.",
            ],
            [
                'user_id' => $adeoye->id,
                'category_id' => $categories['study-notes'],
                'title' => 'HTTP status codes every REST API should return accurately',
                'slug' => 'http-status-codes-every-rest-api-should-return',
                'status' => Post::STATUS_PUBLISHED,
                'published_at' => now()->subDays(9),
                'body' => "Returning 200 OK with an error string inside the JSON body forces every client to guess whether a call succeeded. Standard HTTP status codes communicate intent immediately.\n\nUse 200 for successful reads and updates, 201 Created when a new post or comment is stored, 401 Unauthorized when a JWT is missing or expired, 403 Forbidden when an authenticated user tries to edit someone else's post, 404 Not Found for missing records, and 422 Unprocessable Content for validation failures.\n\nLaravel Form Requests and Policies map directly onto 422 and 403 without manual if-else chains in every controller.",
            ],
            [
                'user_id' => $adeoye->id,
                'category_id' => $categories['web-systems'],
                'title' => 'Draft: Deploying Laravel with SQLite and public storage',
                'slug' => 'draft-deploying-laravel-with-sqlite-and-public-storage',
                'status' => Post::STATUS_DRAFT,
                'published_at' => null,
                'body' => 'Notes in progress on running php artisan storage:link, configuring WAL mode for SQLite in production, and keeping .env secrets outside version control.',
            ],
            [
                'user_id' => $tolu->id,
                'category_id' => $categories['software-engineering'],
                'title' => 'Draft: Comparing API Resources with raw Eloquent serialization',
                'slug' => 'draft-comparing-api-resources-with-raw-eloquent-serialization',
                'status' => Post::STATUS_DRAFT,
                'published_at' => null,
                'body' => 'Outline for comparing JsonResource transformations against returning models directly from controllers, especially around hidden fields and nested counts.',
            ],
        ];

        foreach ($posts as $post) {
            Post::query()->updateOrCreate(
                ['slug' => $post['slug']],
                $post,
            );
        }
    }
}
