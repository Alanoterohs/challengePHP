<?php

namespace Database\Seeders;

use App\Models\Comment;
use App\Models\Like;
use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::factory()
            ->count(5)
            ->has(Post::factory()->count(3))
            ->create();

        $users = User::query()->get();

        Post::query()->each(function (Post $post) use ($users): void {
            Comment::factory()
                ->count(3)
                ->for($post)
                ->state(fn () => ['user_id' => $users->random()->id])
                ->create();

            $users->random(min(3, $users->count()))
                ->each(fn (User $user) => Like::factory()->for($post)->for($user)->create());
        });
    }
}
