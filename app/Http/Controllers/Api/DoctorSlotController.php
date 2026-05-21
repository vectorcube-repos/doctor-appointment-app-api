<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\DoctorResource;
use App\Http\Resources\SlotResource;
use App\Models\Doctor;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DoctorSlotController extends Controller
{
    /**
     * List slots for a doctor on the given date.
     */
    public function __invoke(Request $request, Doctor $doctor)
    {
        $request->validate([
            'date' => ['required', 'date', 'after_or_equal:today'],
        ]);

        $doctor->load(['user', 'speciality', 'reviews']);

        $date = Carbon::parse($request->query('date'))->startOfDay();
        $dayOfWeek = $date->dayOfWeek;

        $schedule = $doctor->schedules()
            ->where('day_of_week', $dayOfWeek)
            ->first();

        $slots = [];
        if ($schedule) {
            $allSlots = $this->generateSlots($schedule, $date);
            $bookedSlots = $this->getBookedSlots($doctor, $date);
            $slots = $this->markSlotAvailability($allSlots, $bookedSlots);
        }

        return response()->json([
            'status' => true,
            'message' => 'Slots fetched successfully',
            'data' => [
                'doctor' => DoctorResource::make($doctor)->toArray($request),
                'slots' => SlotResource::collection($slots)->toArray($request),
            ],
        ]);
    }

    /**
     * @return array<int, array{start_time: string, end_time: string}>
     */
    private function generateSlots($schedule, Carbon $date): array
    {
        $slots = [];
        $start = Carbon::parse($date->format('Y-m-d').' '.$schedule->start_time);
        $end = Carbon::parse($date->format('Y-m-d').' '.$schedule->end_time);
        $duration = (int) $schedule->slot_duration;

        $current = $start->copy();
        while ($current->addMinutes($duration)->lte($end)) {
            $slotStart = $current->copy()->subMinutes($duration);
            $slotEnd = $current->copy();
            $slots[] = [
                'start_time' => $slotStart->format('H:i'),
                'end_time' => $slotEnd->format('H:i'),
            ];
        }

        return $slots;
    }

    /**
     * @return array<int, array{start_time: string, end_time: string}>
     */
    private function getBookedSlots(Doctor $doctor, Carbon $date): array
    {
        return $doctor->appointments()
            ->where('date', $date->format('Y-m-d'))
            ->whereNotIn('status', ['cancelled'])
            ->get()
            ->map(fn ($apt) => [
                'start_time' => Carbon::parse($apt->start_time)->format('H:i'),
                'end_time' => Carbon::parse($apt->end_time)->format('H:i'),
            ])
            ->all();
    }

    /**
     * @param  array<int, array{start_time: string, end_time: string}>  $slots
     * @param  array<int, array{start_time: string, end_time: string}>  $bookedSlots
     * @return array<int, array{start_time: string, end_time: string, available: bool}>
     */
    private function markSlotAvailability(array $slots, array $bookedSlots): array
    {
        return array_map(function ($slot) use ($bookedSlots) {
            $available = true;
            foreach ($bookedSlots as $booked) {
                if ($this->slotsOverlap($slot, $booked)) {
                    $available = false;
                    break;
                }
            }

            return [
                'start_time' => $slot['start_time'],
                'end_time' => $slot['end_time'],
                'available' => $available,
            ];
        }, $slots);
    }

    private function slotsOverlap(array $slot, array $booked): bool
    {
        return $slot['start_time'] < $booked['end_time'] && $slot['end_time'] > $booked['start_time'];
    }
}
