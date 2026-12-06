<?php

namespace Database\Factories;

use App\Enums\Locale;
use App\Models\CaseFile;
use App\Models\Suspect;
use Database\Factories\Concerns\FakeTranslations;
use Faker\Generator;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Suspect>
 */
class SuspectFactory extends Factory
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
            'name' => $this->translations(Locale::values(), fake()->name()),
            'age' => fake()->numberBetween(20, 70),
            'occupation' => $this->fakeTranslations(fn (Generator $faker): string => $faker->realText(20)),
            'relationship_to_victim' => $this->fakeTranslations(fn (Generator $faker): string => $faker->realText(60)),
            'public_bio' => $this->fakeTranslations(fn (Generator $faker): string => $faker->realText(300)),
            'personality' => fake()->sentence(),
            'composure' => fake()->numberBetween(1, 10),
            'portrait_path' => null,
            'is_murderer' => false,
            'secret' => fake()->paragraph(),
            'alibi_claim' => fake()->sentence(),
            'alibi_truth' => fake()->sentence(),
        ];
    }

    /**
     * Indicate that the suspect is the murderer.
     */
    public function murderer(): static
    {
        return $this->state(fn (array $attributes): array => [
            'is_murderer' => true,
        ]);
    }
}
