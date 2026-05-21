<?php

namespace Database\Seeders;

use App\Models\Doctor;
use App\Models\Review;
use App\Models\User;
use Illuminate\Database\Seeder;

class ReviewSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $doctors = Doctor::all();
        $patients = User::query()
            ->whereNotIn('id', $doctors->pluck('user_id'))
            ->get();

        if ($patients->isEmpty()) {
            return;
        }

        $comments = [
            'Very professional and caring. Highly recommend!',
            'Great doctor, took time to explain everything.',
            'Excellent bedside manner. Will definitely return.',
            'Knowledgeable and patient. Five stars.',
            'Quick and efficient. Good experience overall.',
            'Friendly staff and clean facility.',
            'Could improve wait times but doctor was great.',
            'Thorough examination. Very satisfied.',
        ];

        foreach ($doctors as $doctor) {
            $reviewers = $patients->shuffle()->take(rand(2, min(4, $patients->count())));
            foreach ($reviewers as $patient) {
                Review::create([
                    'doctor_id' => $doctor->id,
                    'user_id' => $patient->id,
                    'rating' => fake()->numberBetween(1, 5),
                    'comment' => fake()->randomElement($comments),
                ]);
            }
        }
    }
}
