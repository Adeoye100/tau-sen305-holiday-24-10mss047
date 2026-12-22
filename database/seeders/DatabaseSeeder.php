<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $authors = [
            [
                'name' => 'Adeoye Opeyemi',
                'email' => 'adeoyeopeyemi951@gmail.com',
                'password' => Hash::make('password123'),
            ],
            [
                'name' => 'Toluwanimi Balogun',
                'email' => 'tolu.balogun@tau.edu.ng',
                'password' => Hash::make('password123'),
            ],
            [
                'name' => 'Chidinma Okafor',
                'email' => 'chidinma.okafor@tau.edu.ng',
                'password' => Hash::make('password123'),
            ],
        ];

        foreach ($authors as $author) {
            User::query()->updateOrCreate(
                ['email' => $author['email']],
                $author,
            );
        }

        $this->call([
            CategorySeeder::class,
            PostSeeder::class,
            CommentSeeder::class,
        ]);
    }
}
