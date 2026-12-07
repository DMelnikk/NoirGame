<?php

namespace Database\Factories;

use App\Models\Interrogation;
use App\Models\Investigation;
use App\Models\Suspect;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Interrogation>
 */
class InterrogationFactory extends Factory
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
                'case_file_id' => Investigation::find($attributes['investigation_id'])->case_file_id,
            ]),
            'stress' => 0,
        ];
    }
}
