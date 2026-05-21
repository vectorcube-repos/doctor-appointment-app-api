<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Appointment extends Model
{
    /** @use HasFactory<\Database\Factories\AppointmentFactory> */
    use HasFactory;

    protected $fillable = [
        'doctor_id',
        'user_id',
        'date',
        'start_time',
        'end_time',
        'status',
        'notes',
    ];

    public function doctor(): BelongsTo
    {
        return $this->belongsTo(Doctor::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    protected function setStartTimeAttribute(mixed $value): void
    {
        $this->attributes['start_time'] = $value instanceof Carbon
            ? $value->format('H:i:s')
            : $value;
    }

    protected function setEndTimeAttribute(mixed $value): void
    {
        $this->attributes['end_time'] = $value instanceof Carbon
            ? $value->format('H:i:s')
            : $value;
    }
}
