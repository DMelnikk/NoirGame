<?php

namespace Database\Factories;

use App\Enums\Locale;
use App\Models\Accusation;
use App\Models\Investigation;
use App\Models\Suspect;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Accusation>
 */
class AccusationFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'investigation_id' => Investigation::factory(),
            'suspect_id' => fn (array $attributes) => Suspect::factory()->state([
                'case_file_id' => Investigation::find($attributes['investigation_id'])
                    ->case_file_id,
            ]),
            'motive' => fake()->sentence(),
            'reasoning' => fake()->paragraph(),
            'is_correct' => fn (array $attributes): bool => Suspect::find($attributes['suspect_id'])
                ->is_murderer,
            'score' => null,
            'verdict' => null,
            'locale' => Locale::En,
        ];
    }
}
