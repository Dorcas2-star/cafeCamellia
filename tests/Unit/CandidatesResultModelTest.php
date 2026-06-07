<?php

namespace Tests\Unit;

use App\Models\CandidatesResult;
use App\Models\Posts;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CandidatesResultModelTest extends TestCase
{
    use RefreshDatabase;

    public function test_uses_candidates_results_table(): void
    {
        $candidate = new CandidatesResult;
        $this->assertEquals('candidates_results', $candidate->getTable());
    }

    public function test_fillable_attributes(): void
    {
        $candidate = new CandidatesResult;
        $expected = [
            'CandidateNationalId', 'FirstName', 'LastName',
            'DateOfBirth', 'ExamDate', 'PhoneNumber',
            'Marks', 'Gender', 'postId',
        ];
        $this->assertEquals($expected, $candidate->getFillable());
    }

    public function test_belongs_to_post(): void
    {
        $post = Posts::factory()->create();
        $candidate = CandidatesResult::factory()->create(['postId' => $post->postId]);

        $this->assertInstanceOf(Posts::class, $candidate->post);
        $this->assertEquals($post->postId, $candidate->post->postId);
    }

    public function test_candidate_can_be_created(): void
    {
        $candidate = CandidatesResult::factory()->create([
            'FirstName' => 'Alice',
            'LastName' => 'Smith',
        ]);

        $this->assertDatabaseHas('candidates_results', [
            'FirstName' => 'Alice',
            'LastName' => 'Smith',
        ]);
    }

    public function test_candidate_can_be_updated(): void
    {
        $candidate = CandidatesResult::factory()->create(['Marks' => 60]);
        $candidate->update(['Marks' => 95]);

        $this->assertDatabaseHas('candidates_results', [
            'id' => $candidate->id,
            'Marks' => 95,
        ]);
    }

    public function test_candidate_deleted_when_post_deleted(): void
    {
        $post = Posts::factory()->create();
        CandidatesResult::factory()->create(['postId' => $post->postId]);

        $post->delete();

        $this->assertDatabaseCount('candidates_results', 0);
    }
}
