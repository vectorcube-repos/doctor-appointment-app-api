<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreAppointmentRequest;
use App\Http\Requests\UpdateAppointmentRequest;
use App\Http\Resources\AppointmentResource;
use App\Models\Appointment;
use App\Models\Doctor;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AppointmentController extends Controller
{
    /**
     * List the authenticated user's appointments.
     */
    public function index(Request $request)
    {
        $query = $request->user()->appointments()->with('doctor.user', 'doctor.speciality');

        if ($request->has('status')) {
            $query->where('status', $request->query('status'));
        }

        if ($request->has('from_date')) {
            $query->where('date', '>=', $request->query('from_date'));
        }

        if ($request->has('to_date')) {
            $query->where('date', '<=', $request->query('to_date'));
        }

        $appointments = $query->orderBy('date')->orderBy('start_time')->get();

        return response()->json([
            'status' => true,
            'message' => 'Appointments fetched successfully',
            'data' => [
                'appointments' => AppointmentResource::collection($appointments)->toArray(request()),
            ],
        ]);
    }

    /**
     * Book a new appointment.
     */
    public function store(StoreAppointmentRequest $request)
    {
        $doctor = Doctor::findOrFail($request->doctor_id);
        $date = Carbon::parse($request->date);
        $dayOfWeek = $date->dayOfWeek;

        $schedule = $doctor->schedules()
            ->where('day_of_week', $dayOfWeek)
            ->first();

        if (! $schedule) {
            return response()->json([
                'message' => 'Doctor is not available on this date.',
            ], 422);
        }

        $startTime = strlen($request->start_time) === 5 ? $request->start_time.':00' : $request->start_time;
        $endTime = strlen($request->end_time) === 5 ? $request->end_time.':00' : $request->end_time;

        $slotStart = Carbon::parse($startTime);
        $slotEnd = Carbon::parse($endTime);
        $scheduleStart = Carbon::parse($schedule->start_time);
        $scheduleEnd = Carbon::parse($schedule->end_time);
        $slotDuration = (int) $schedule->slot_duration;

        if ($slotStart->lt($scheduleStart) || $slotEnd->gt($scheduleEnd)) {
            return response()->json([
                'message' => 'The requested time is outside the doctor\'s working hours.',
            ], 422);
        }

        $requestedDurationMinutes = (int) $slotStart->diffInMinutes($slotEnd);
        if ($requestedDurationMinutes !== $slotDuration) {
            return response()->json([
                'message' => "Appointment must be exactly {$slotDuration} minutes to match the doctor's slot duration.",
            ], 422);
        }

        $minutesFromScheduleStart = (int) $scheduleStart->diffInMinutes($slotStart);
        if ($minutesFromScheduleStart % $slotDuration !== 0) {
            return response()->json([
                'message' => 'The requested start time does not align with available slot boundaries. Use the slots API to get valid times.',
            ], 422);
        }

        $overlaps = $doctor->appointments()
            ->where('date', $date->format('Y-m-d'))
            ->whereNotIn('status', ['cancelled'])
            ->where(function ($q) use ($startTime, $endTime) {
                $q->where(function ($q) use ($startTime, $endTime) {
                    $q->where('start_time', '<', $endTime)
                        ->where('end_time', '>', $startTime);
                });
            })
            ->exists();

        if ($overlaps) {
            return response()->json([
                'message' => 'This slot is already booked.',
            ], 422);
        }

        if ($request->filled('phone')) {
            $request->user()->update(['phone' => $request->phone]);
        }

        $appointment = Appointment::create([
            'doctor_id' => $doctor->id,
            'user_id' => $request->user()->id,
            'date' => $date->format('Y-m-d'),
            'start_time' => $startTime,
            'end_time' => $endTime,
            'status' => 'pending',
            'notes' => $request->notes,
        ]);

        $appointment->load('doctor.user', 'doctor.speciality');

        return (new AppointmentResource($appointment))->response()->setStatusCode(201);
    }

    /**
     * Show a single appointment.
     */
    public function show(Appointment $appointment)
    {
        if ($appointment->user_id !== request()->user()->id) {
            abort(403);
        }

        $appointment->load('doctor.user', 'doctor.speciality');

        return new AppointmentResource($appointment);
    }

    /**
     * Update an appointment (e.g. cancel).
     */
    public function update(UpdateAppointmentRequest $request, Appointment $appointment)
    {
        $appointment->update($request->validated());

        $appointment->load('doctor.user', 'doctor.speciality');

        return new AppointmentResource($appointment);
    }

    /**
     * Cancel (delete) an appointment.
     */
    public function destroy(Request $request, Appointment $appointment): JsonResponse
    {
        if ($appointment->user_id !== $request->user()->id) {
            abort(403);
        }

        $appointment->update(['status' => 'cancelled']);

        return response()->json(['message' => 'Appointment cancelled.'], 200);
    }
}
