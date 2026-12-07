<?php

namespace Database\Factories;

use App\Enums\InvestigationStatus;
use App\Models\CaseFile;
use App\Models\Investigation;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Investigation>
 */
class InvestigationFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'case_file_id' => CaseFile::factory(),
            'status' => InvestigationStatus::InProgress,
            'finished_at' => null,
        ];
    }

    /**
     * Indicate that the player name the right murderer
     */
    public function solved(): static
    {
        return $this->state(fn (array $attributes): array => [
            'status' => InvestigationStatus::Solved,
            'finished_at' => now(),
        ]);
    }

    public function failed(): static
    {
        return $this->state(fn (array $attributes): array => [
            'status' => InvestigationStatus::Failed,
            'finished_at' => now(),
        ]);
    }
}
