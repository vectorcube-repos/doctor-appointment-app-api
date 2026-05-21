<?php

namespace Database\Seeders;

use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class AppointmentSeeder extends Seeder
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

        $startTime = '09:00:00';
        $endTime = '09:30:00';

        foreach ($doctors->take(5) as $doctor) {
            for ($i = 0; $i < 3; $i++) {
                $date = Carbon::today()->addDays(rand(1, 14));
                if ($date->dayOfWeek >= 1 && $date->dayOfWeek <= 5) {
                    $patient = $patients->random();
                    Appointment::create([
                        'doctor_id' => $doctor->id,
                        'user_id' => $patient->id,
                        'date' => $date->format('Y-m-d'),
                        'start_time' => $startTime,
                        'end_time' => $endTime,
                        'status' => fake()->randomElement(['pending', 'confirmed', 'completed']),
                        'notes' => fake()->optional(0.3)->sentence(),
                    ]);
                }
            }
        }
    }
}
