<?php

namespace Database\Factories;

use App\Models\Recipe;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Recipe>
 */
class RecipeFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(), // Creates a user if none exists
            'share_token' => str()->random(10),
            'title' => fake()->sentence(),
            'content' => json_encode(['ingredients' => ['flour', 'sugar'], 'steps' => 'bake it']),
            'is_public' => true,
        ];
    }
}
