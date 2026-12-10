<?php

namespace Database\Factories;

use App\Models\Project;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Project>
 */
class ProjectFactory extends Factory
{
    public function definition(): array
    {
        return [
            'slug' => fake()->unique()->slug(3),
            'title' => fake()->sentence(3),
            'description' => fake()->paragraph(),
            'icon' => 'fa-solid fa-code',
            'tone' => 'accent',
            'featured' => false,
            'technologies' => fake()->randomElements(['Laravel', 'PHP', 'MariaDB', 'Docker', 'JavaScript'], 3),
            'steps' => null,
            'repo_url' => null,
            'demo_url' => null,
            'position' => 0,
        ];
    }

    public function featured(): static
    {
        return $this->state(fn (array $attributes) => ['featured' => true]);
    }
}
