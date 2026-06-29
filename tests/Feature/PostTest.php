<?php

namespace Tests\Feature;

use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class PostTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_can_create_a_post(): void
    {
        Sanctum::actingAs(User::factory()->create());

        $response = $this->postJson('/api/posts', [
            'title' => 'A clear Laravel API',
            'content' => 'The post content is intentionally simple.',
        ]);

        $response
            ->assertCreated()
            ->assertJsonPath('data.title', 'A clear Laravel API')
            ->assertJsonPath('data.slug', 'a-clear-laravel-api');

        $this->assertDatabaseHas('posts', [
            'title' => 'A clear Laravel API',
            'slug' => 'a-clear-laravel-api',
        ]);
    }

    public function test_user_cannot_edit_another_users_post(): void
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();
        $post = Post::factory()->for($owner)->create();

        Sanctum::actingAs($otherUser);

        $this->putJson("/api/posts/{$post->id}", [
            'title' => 'Forbidden title',
            'content' => 'Forbidden content.',
        ])->assertForbidden();
    }
}
