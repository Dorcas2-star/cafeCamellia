<?php

namespace Tests\Feature;

use App\Models\CandidatesResult;
use App\Models\Posts;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReportControllerTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    public function test_index_displays_report_page(): void
    {
        $response = $this->get(route('report'));

        $response->assertStatus(200);
        $response->assertViewIs('report.index');
        $response->assertViewHas('posts');
        $response->assertViewHas('result');
    }

    public function test_index_returns_all_candidates_ordered_by_marks_desc(): void
    {
        $post = Posts::factory()->create();
        CandidatesResult::factory()->create(['postId' => $post->postId, 'Marks' => 50]);
        CandidatesResult::factory()->create(['postId' => $post->postId, 'Marks' => 90]);
        CandidatesResult::factory()->create(['postId' => $post->postId, 'Marks' => 70]);

        $response = $this->get(route('report'));

        $result = $response->viewData('result');
        $this->assertCount(3, $result);
        $this->assertEquals(90, $result->first()->Marks);
        $this->assertEquals(50, $result->last()->Marks);
    }

    public function test_index_filters_by_post_id(): void
    {
        $post1 = Posts::factory()->create();
        $post2 = Posts::factory()->create();
        CandidatesResult::factory()->count(2)->create(['postId' => $post1->postId]);
        CandidatesResult::factory()->count(3)->create(['postId' => $post2->postId]);

        $response = $this->get(route('report', ['postId' => $post1->postId]));

        $result = $response->viewData('result');
        $this->assertCount(2, $result);
        $result->each(function ($candidate) use ($post1) {
            $this->assertEquals($post1->postId, $candidate->postId);
        });
    }

    public function test_index_returns_all_when_no_filter(): void
    {
        $post1 = Posts::factory()->create();
        $post2 = Posts::factory()->create();
        CandidatesResult::factory()->count(2)->create(['postId' => $post1->postId]);
        CandidatesResult::factory()->count(3)->create(['postId' => $post2->postId]);

        $response = $this->get(route('report'));

        $result = $response->viewData('result');
        $this->assertCount(5, $result);
    }
}
