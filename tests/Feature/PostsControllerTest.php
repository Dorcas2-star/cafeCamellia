<?php

namespace Tests\Feature;

use App\Models\Posts;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PostsControllerTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    public function test_index_displays_all_posts(): void
    {
        Posts::factory()->count(3)->create();

        $response = $this->get(route('posts'));

        $response->assertStatus(200);
        $response->assertViewIs('posts.index');
        $response->assertViewHas('data');
        $this->assertCount(3, $response->viewData('data'));
    }

    public function test_index_displays_empty_list_when_no_posts(): void
    {
        $response = $this->get(route('posts'));

        $response->assertStatus(200);
        $response->assertViewHas('data');
        $this->assertCount(0, $response->viewData('data'));
    }

    public function test_create_stores_new_post(): void
    {
        $response = $this->post(route('newpost'), [
            'postName' => 'Software Engineer',
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('success');
        $this->assertDatabaseHas('posts', ['postName' => 'Software Engineer']);
    }

    public function test_create_fails_without_post_name(): void
    {
        $response = $this->post(route('newpost'), []);

        $response->assertSessionHasErrors('postName');
        $this->assertDatabaseCount('posts', 0);
    }

    public function test_create_fails_with_duplicate_post_name(): void
    {
        Posts::factory()->create(['postName' => 'Manager']);

        $response = $this->post(route('newpost'), [
            'postName' => 'Manager',
        ]);

        $response->assertSessionHasErrors('postName');
        $this->assertDatabaseCount('posts', 1);
    }

    public function test_update_modifies_existing_post(): void
    {
        $post = Posts::factory()->create(['postName' => 'Old Name']);

        $response = $this->put(route('updatepost'), [
            'postId' => $post->postId,
            'postName' => 'New Name',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('posts', ['postName' => 'New Name']);
        $this->assertDatabaseMissing('posts', ['postName' => 'Old Name']);
    }

    public function test_update_fails_without_post_name(): void
    {
        $post = Posts::factory()->create(['postName' => 'Original']);

        $response = $this->put(route('updatepost'), [
            'postId' => $post->postId,
        ]);

        $response->assertSessionHasErrors('postName');
        $this->assertDatabaseHas('posts', ['postName' => 'Original']);
    }

    public function test_delete_removes_post(): void
    {
        $post = Posts::factory()->create();

        $response = $this->delete(route('deletepost'), [
            'postId' => $post->postId,
        ]);

        $response->assertRedirect();
        $this->assertDatabaseCount('posts', 0);
    }
}
