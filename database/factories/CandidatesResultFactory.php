<?php

namespace Database\Factories;

use App\Models\CandidatesResult;
use App\Models\Posts;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\CandidatesResult>
 */
class CandidatesResultFactory extends Factory
{
    protected $model = CandidatesResult::class;

    public function definition(): array
    {
        return [
            'CandidateNationalId' => fake()->unique()->numerify('##########'),
            'FirstName' => fake()->firstName(),
            'LastName' => fake()->lastName(),
            'Gender' => fake()->randomElement(['Male', 'Female']),
            'DateOfBirth' => fake()->date('Y-m-d', '-18 years'),
            'postId' => Posts::factory(),
            'ExamDate' => fake()->date('Y-m-d'),
            'PhoneNumber' => fake()->numerify('#########'),
            'Marks' => fake()->numberBetween(0, 100),
        ];
    }
}
