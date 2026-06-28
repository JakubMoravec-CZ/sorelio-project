<?php

namespace Database\Factories;

use App\Models\Task;
use App\Models\TaskUser;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Task>
 */
class TaskFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => fake()->sentence(),
            'description' => fake()->realText(200),
            'status' => fake()->randomElement(['todo', 'doing', 'done']),
            'deadline_at' => fake()->dateTimeBetween('now', '+1 year'),
            'user_id' => TaskUser::inRandomOrder()->first()->id,
        ];
    }
}
