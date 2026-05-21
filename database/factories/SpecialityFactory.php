<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Speciality>
 */
class SpecialityFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->unique()->randomElement([
                'General Medicine',
                'Cardiology',
                'Pediatrics',
                'Orthopedics',
                'Dermatology',
                'Neurology',
                'Psychiatry',
                'Emergency',
                'Surgery',
            ]),
            'description' => fake()->sentence(),
            'status' => 1,
        ];
    }
}
