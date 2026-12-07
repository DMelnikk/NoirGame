<?php

namespace Database\Factories;

use App\Enums\CaseStatus;
use App\Enums\Locale;
use App\Models\CaseFile;
use App\Models\Suspect;
use Database\Factories\Concerns\FakeTranslations;
use Faker\Generator;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<CaseFile>
 */
class CaseFileFactory extends Factory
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
            'status' => CaseStatus::Ready,
            'title' => $this->fakeTranslations(fn (Generator $faker): string => $faker->realText(30)),
            'setting' => $this->fakeTranslations(fn (Generator $faker): string => $faker->realText(200)),
            'victim_name' => $this->translations(Locale::values(), fake()->name()),
            'cause_of_death' => $this->fakeTranslations(fn (Generator $faker): string => $faker->realText(40)),
            'time_of_death' => fake()->dateTimeBetween('1946-01-01', '1949-12-31'),
            'crime_scene' => $this->fakeTranslations(fn (Generator $faker): string => $faker->realText(100)),
            'solution_summary' => $this->fakeTranslations(fn (Generator $faker): string => $faker->realText(400)),
        ];
    }

    /**
     * Indicate that the case is still being generated.
     */
    public function generating(): static
    {
        return $this->state(fn (array $attributes): array => [
            'status' => CaseStatus::Generating,
        ]);
    }

    /**
     * Indicate that the case generation has failed.
     */
    public function failed(): static
    {
        return $this->state(fn (array $attributes): array => [
            'status' => CaseStatus::Failed,
        ]);
    }

    /**
     * Add one murderer and the given number of innocent suspects.
     */
    public function withSuspects(int $innocentCount = 3): static
    {
        return $this
            ->has(Suspect::factory()->murderer())
            ->has(Suspect::factory()->count($innocentCount));
    }
}
