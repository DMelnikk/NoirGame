<?php

namespace Database\Factories;

use App\Enums\Locale;
use App\Enums\MessageRole;
use App\Models\Interrogation;
use App\Models\InterrogationMessage;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<InterrogationMessage>
 */
class InterrogationMessageFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'interrogation_id' => Interrogation::factory(),
            'role' => MessageRole::Detective,
            'content' => fake()->sentence(),
            'locale' => Locale::En,
            'presented_clue_id' => null,
        ];
    }

    /**
     * Indicate that the suspect wrote the message.
     */
    public function fromSuspect(): static
    {
        return $this->state(fn (array $attributes): array => [
            'role' => MessageRole::Suspect,
        ]);
    }
}
