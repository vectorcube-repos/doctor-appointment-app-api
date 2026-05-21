<?php

namespace Database\Seeders;

use App\Models\Doctor;
use App\Models\Speciality;
use App\Models\User;
use Illuminate\Database\Seeder;

class DoctorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $specialities = Speciality::all();

        foreach ($specialities as $speciality) {
            for ($i = 0; $i < 2; $i++) {
                $user = User::factory()->create([
                    'name' => 'Dr. '.fake()->firstName().' '.fake()->lastName(),
                    'phone' => fake()->unique()->numerify('##########'),
                ]);
                Doctor::create([
                    'user_id' => $user->id,
                    'speciality_id' => $speciality->id,
                    'status' => true,
                    'experience' => fake()->randomElement(['5+', '10+', '15+', '20+']),
                ]);
            }
        }
    }
}
