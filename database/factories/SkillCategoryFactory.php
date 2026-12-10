<?php

namespace Database\Factories;

use App\Models\SkillCategory;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<SkillCategory>
 */
class SkillCategoryFactory extends Factory
{
    public function definition(): array
    {
        return [
            'slug' => fake()->unique()->slug(2),
            'title' => fake()->words(2, true),
            'icon' => 'fa-solid fa-code',
            'tone' => fake()->randomElement(['accent', 'violet', 'pink', 'orange', 'teal', 'cyan']),
            'position' => 0,
        ];
    }
}
