<?php

namespace Database\Factories;

use App\Models\CaseFile;
use App\Models\TimelineEvent;
use Database\Factories\Concerns\FakeTranslations;
use Faker\Generator;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<TimelineEvent>
 */
class TimelineEventFactory extends Factory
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
            'happened_at' => fake()->dateTimeBetween('1946-01-01', '1949-12-31'),
            'location' => $this->fakeTranslations(fn (Generator $faker): string => $faker->realText(30)),
            'description' => $this->fakeTranslations(fn (Generator $faker): string => $faker->realText(200)),
        ];
    }
}
