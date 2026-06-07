<?php

namespace Tests\Feature;

use App\Models\CandidatesResult;
use App\Models\Posts;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CandidatesResultControllerTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    public function test_index_displays_candidates_and_posts(): void
    {
        $post = Posts::factory()->create();
        CandidatesResult::factory()->count(2)->create(['postId' => $post->postId]);

        $response = $this->get(route('candidates'));

        $response->assertStatus(200);
        $response->assertViewIs('candidates.index');
        $response->assertViewHas('candidates');
        $response->assertViewHas('posts');
        $this->assertCount(2, $response->viewData('candidates'));
    }

    public function test_index_shows_empty_when_no_candidates(): void
    {
        $response = $this->get(route('candidates'));

        $response->assertStatus(200);
        $response->assertViewHas('candidates');
        $this->assertCount(0, $response->viewData('candidates'));
    }

    public function test_create_stores_new_candidate(): void
    {
        $post = Posts::factory()->create();

        $response = $this->post(route('newcandidateadded'), [
            'CandidateNationalId' => '1234567890',
            'FirstName' => 'John',
            'LastName' => 'Doe',
            'DateOfBirth' => '2000-01-15',
            'PhoneNumber' => '0781234567',
            'ExamDate' => '2025-06-01',
            'Marks' => 85,
            'Gender' => 'Male',
            'postId' => $post->postId,
        ]);

        $response->assertRedirect(route('candidates'));
        $this->assertDatabaseHas('candidates_results', [
            'FirstName' => 'John',
            'LastName' => 'Doe',
            'Marks' => 85,
        ]);
    }

    public function test_create_fails_without_required_fields(): void
    {
        $response = $this->post(route('newcandidateadded'), []);

        $response->assertSessionHasErrors([
            'CandidateNationalId',
            'FirstName',
            'LastName',
            'DateOfBirth',
            'PhoneNumber',
            'ExamDate',
            'Marks',
            'Gender',
            'postId',
        ]);
        $this->assertDatabaseCount('candidates_results', 0);
    }

    public function test_create_fails_with_long_phone_number(): void
    {
        $post = Posts::factory()->create();

        $response = $this->post(route('newcandidateadded'), [
            'CandidateNationalId' => '1234567890',
            'FirstName' => 'John',
            'LastName' => 'Doe',
            'DateOfBirth' => '2000-01-15',
            'PhoneNumber' => '12345678901234',
            'ExamDate' => '2025-06-01',
            'Marks' => 85,
            'Gender' => 'Male',
            'postId' => $post->postId,
        ]);

        $response->assertSessionHasErrors('PhoneNumber');
    }

    public function test_update_modifies_existing_candidate(): void
    {
        $post = Posts::factory()->create();
        $candidate = CandidatesResult::factory()->create([
            'postId' => $post->postId,
            'FirstName' => 'Jane',
        ]);

        $response = $this->put(route('updatecandidate'), [
            'id' => $candidate->id,
            'CandidateNationalId' => $candidate->CandidateNationalId,
            'FirstName' => 'Updated',
            'LastName' => $candidate->LastName,
            'DateOfBirth' => $candidate->DateOfBirth,
            'PhoneNumber' => $candidate->PhoneNumber,
            'ExamDate' => $candidate->ExamDate,
            'Marks' => 95,
            'Gender' => $candidate->Gender,
            'postId' => $post->postId,
        ]);

        $response->assertRedirect(route('candidates'));
        $this->assertDatabaseHas('candidates_results', [
            'id' => $candidate->id,
            'FirstName' => 'Updated',
            'Marks' => 95,
        ]);
    }

    public function test_update_fails_without_required_fields(): void
    {
        $candidate = CandidatesResult::factory()->create();

        $response = $this->put(route('updatecandidate'), [
            'id' => $candidate->id,
        ]);

        $response->assertSessionHasErrors([
            'CandidateNationalId',
            'FirstName',
            'LastName',
        ]);
    }
}
