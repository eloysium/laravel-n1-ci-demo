<?php

namespace Tests\Feature;

use App\Models\Post;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PostTest extends TestCase
{
    use RefreshDatabase;

    public function test_lists_posts_with_their_authors(): void
    {
        Post::factory()->count(5)->create();

        $this->getJson('/posts')
            ->assertOk()
            ->assertJsonCount(5)
            ->assertJsonStructure([['title', 'author']]);
    }
}
