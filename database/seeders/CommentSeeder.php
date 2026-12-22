<?php

namespace Database\Seeders;

use App\Models\Comment;
use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Seeder;

class CommentSeeder extends Seeder
{
    public function run(): void
    {
        $adeoye = User::query()->where('email', 'adeoyeopeyemi951@gmail.com')->firstOrFail();
        $tolu = User::query()->where('email', 'tolu.balogun@tau.edu.ng')->firstOrFail();
        $chidinma = User::query()->where('email', 'chidinma.okafor@tau.edu.ng')->firstOrFail();

        $posts = Post::query()->pluck('id', 'slug');

        $comments = [
            [
                'post_id' => $posts['moving-from-vanilla-php-to-laravel-mvc'],
                'user_id' => $tolu->id,
                'body' => 'Form Requests alone cut half the repetitive code out of my controllers.',
            ],
            [
                'post_id' => $posts['moving-from-vanilla-php-to-laravel-mvc'],
                'user_id' => $chidinma->id,
                'body' => 'Having migrations in Git also stopped our group from breaking each other\'s local MySQL schemas.',
            ],
            [
                'post_id' => $posts['how-jwt-authentication-works-on-stateless-api-routes'],
                'user_id' => $chidinma->id,
                'body' => 'The reminder about ownership policies is huge. Passing auth:api only proves who the user is, not what they own.',
            ],
            [
                'post_id' => $posts['how-jwt-authentication-works-on-stateless-api-routes'],
                'user_id' => $tolu->id,
                'body' => 'Setting up an automatic token test script in Postman saves so much copy-pasting during testing.',
            ],
            [
                'post_id' => $posts['writing-feature-tests-that-catch-real-regressions'],
                'user_id' => $adeoye->id,
                'body' => 'Using SQLite in memory for PHPUnit made running the full test suite take under two seconds.',
            ],
            [
                'post_id' => $posts['keeping-flutter-apps-usable-with-zero-internet'],
                'user_id' => $adeoye->id,
                'body' => 'Bundling IBM Plex directly in assets/fonts worked cleanly on Android emulator builds too.',
            ],
            [
                'post_id' => $posts['why-small-incremental-git-commits-beat-one-bulk-upload'],
                'user_id' => $tolu->id,
                'body' => 'Splitting commits per feature also makes code review and grading way clearer.',
            ],
            [
                'post_id' => $posts['http-status-codes-every-rest-api-should-return'],
                'user_id' => $chidinma->id,
                'body' => 'Clean summary. Distinguishing 401 from 403 trips up a lot of people at first.',
            ],
        ];

        foreach ($comments as $comment) {
            Comment::query()->firstOrCreate(
                [
                    'post_id' => $comment['post_id'],
                    'user_id' => $comment['user_id'],
                    'body' => $comment['body'],
                ],
                $comment,
            );
        }
    }
}
