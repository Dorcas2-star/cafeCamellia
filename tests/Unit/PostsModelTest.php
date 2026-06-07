<?php

namespace Tests\Unit;

use App\Models\Posts;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PostsModelTest extends TestCase
{
    use RefreshDatabase;

    public function test_uses_posts_table(): void
    {
        $post = new Posts;
        $this->assertEquals('posts', $post->getTable());
    }

    public function test_primary_key_is_post_id(): void
    {
        $post = new Posts;
        $this->assertEquals('postId', $post->getKeyName());
    }

    public function test_fillable_attributes(): void
    {
        $post = new Posts;
        $this->assertEquals(['postName'], $post->getFillable());
    }

    public function test_post_can_be_created(): void
    {
        $post = Posts::factory()->create(['postName' => 'Developer']);

        $this->assertDatabaseHas('posts', ['postName' => 'Developer']);
        $this->assertNotNull($post->postId);
    }

    public function test_post_can_be_updated(): void
    {
        $post = Posts::factory()->create(['postName' => 'Old']);
        $post->update(['postName' => 'New']);

        $this->assertDatabaseHas('posts', ['postName' => 'New']);
    }

    public function test_post_can_be_deleted(): void
    {
        $post = Posts::factory()->create();
        $id = $post->postId;
        $post->delete();

        $this->assertDatabaseMissing('posts', ['postId' => $id]);
    }
}
