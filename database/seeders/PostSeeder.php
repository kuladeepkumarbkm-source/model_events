<?php

namespace Database\Seeders;
use App\Models\Post;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PostSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
         $posts=collect([
          [
                'title' => 'Laravel Basics',
                'slug' => 'laravel-basics',
                'description' => 'Introduction to Laravel framework.',
                'counter' => 0,
                'user_id' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Eloquent ORM',
                'slug' => 'eloquent-orm',
                'description' => 'Deep dive into Eloquent ORM in Laravel.',
                'counter' => 0,
                'user_id' => 2,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Blade Templating',
                'slug' => 'blade-templating',
                'description' => 'Using Blade template engine in Laravel.',
                'counter' => 0,
                'user_id' => 3,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Middleware in Laravel',
                'slug' => 'middleware-in-laravel',
                'description' => 'Understanding and creating middleware.',
                'counter' => 0,
                'user_id' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Laravel Validation',
                'slug' => 'laravel-validation',
                'description' => 'Form validation in Laravel.',
                'counter' => 0,
                'user_id' => 2,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'API Development',
                'slug' => 'api-development',
                'description' => 'Building REST APIs with Laravel.',
                'counter' => 0,
                'user_id' => 3,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Authentication',
                'slug' => 'authentication',
                'description' => 'Laravel authentication system explained.',
                'counter' => 0,
                'user_id' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Authorization',
                'slug' => 'authorization',
                'description' => 'How authorization works in Laravel.',
                'counter' => 0,
                'user_id' => 2,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Queues and Jobs',
                'slug' => 'queues-and-jobs',
                'description' => 'Working with queues in Laravel.',
                'counter' => 0,
                'user_id' => 3,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Laravel Events',
                'slug' => 'laravel-events',
                'description' => 'Events and listeners in Laravel.',
                'counter' => 0,
                'user_id' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        $posts->each(function($post)
        {
            Post::insert($post);
        });
    }
}
