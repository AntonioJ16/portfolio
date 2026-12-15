<?php

namespace Database\Factories;

use App\Enums\ContactReason;
use App\Models\ContactMessage;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ContactMessage>
 */
class ContactMessageFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'email' => fake()->safeEmail(),
            'reason' => fake()->randomElement(ContactReason::cases()),
            'company' => fake()->optional()->company(),
            'subject' => null,
            'message' => fake()->paragraph(),
            'consented_at' => now(),
        ];
    }

    public function read(): static
    {
        return $this->state(fn (array $attributes) => ['read_at' => now()]);
    }
}
