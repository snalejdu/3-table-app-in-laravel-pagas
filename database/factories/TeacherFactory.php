<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Teacher>
 */
class TeacherFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            //
            'lname' => $this->faker->lastName(),
            'fname' => $this->faker->firstName(),
            'subject' => $this->faker->randomElement(['Math', 'Science', 'English', 'History']),
        ];
    }
}
