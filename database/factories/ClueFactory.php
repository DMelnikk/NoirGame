<?php

namespace Database\Factories;

use App\Enums\ClueType;
use App\Models\CaseFile;
use App\Models\Clue;
use App\Models\Suspect;
use Database\Factories\Concerns\FakeTranslations;
use Faker\Generator;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Clue>
 */
class ClueFactory extends Factory
{
    use FakeTranslations;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'case_file_id' => CaseFile::factory(),
            'type' => fake()->randomElement(ClueType::cases()),
            'title' => $this->fakeTranslations(fn (Generator $faker): string => $faker->realText(25)),
            'description' => $this->fakeTranslations(fn (Generator $faker): string => $faker->realText(200)),
            'location' => $this->fakeTranslations(fn (Generator $faker): string => $faker->realText(30)),
            'points_to_suspect_id' => null,
            'is_red_herring' => false,
        ];
    }

    /**
     * Indicate that the clue points to the given suspect.
     */
    public function pointingTo(Suspect $suspect): static
    {
        return $this->state(fn (array $attributes): array => [
            'case_file_id' => $suspect->case_file_id,
            'points_to_suspect_id' => $suspect->id,
        ]);
    }

    /**
     * Indicate that the clue is a false lead.
     */
    public function redHerring(): static
    {
        return $this->state(fn (array $attributes): array => [
            'is_red_herring' => true,
        ]);
    }
}
