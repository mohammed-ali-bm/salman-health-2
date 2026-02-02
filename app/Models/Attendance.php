<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Attendance extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'student_id',
        'date',
        'check_in_time',
        'attended',
        'is_late',
        'notes',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'date' => 'date',
        'check_in_time' => 'datetime:H:i',
        'attended' => 'boolean',
        'is_late' => 'boolean',
    ];

    /**
     * Define the cutoff time after which students are considered late
     * Format: 'H:i' (24-hour format)
     */
    const LATE_CUTOFF_TIME = '16:35'; 

    /**
     * Get the student that owns the attendance record
     */
    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    /**
     * Check if the student is late based on check-in time
     */
    public function checkIsLate()
    {
        if (!$this->check_in_time || !$this->attended) {
            return false;
        }

        return $this->checkIsLateForTime($this->check_in_time);
    }

    /**
     * Check if a specific time is late
     */
    public function checkIsLateForTime($checkInTime)
    {
        if (!$checkInTime) {
            return false;
        }

        // Create cutoff time for today
        $cutoffTime = Carbon::today()->setTimeFromTimeString(self::LATE_CUTOFF_TIME);

        // Parse check-in time - handle both time only and full datetime
        if (strlen($checkInTime) <= 5) {
            // Time only format (H:i)
            $checkInDateTime = Carbon::today()->setTimeFromTimeString($checkInTime);
        } else {
            // Full datetime
            $checkInDateTime = Carbon::parse($checkInTime);
        }

        return $checkInDateTime->greaterThan($cutoffTime);
    }

    /**
     * Automatically set is_late when check_in_time is updated
     */
    public function setCheckInTimeAttribute($value)
    {
        $this->attributes['check_in_time'] = $value;

        // Only set is_late if we have a value and the student is marked as attended
        if ($value && $this->attended) {
            $this->attributes['is_late'] = $this->checkIsLateForTime($value);
        }
    }

    /**
     * Mark student as present and set check-in time
     */
    public function markPresent($checkInTime = null)
    {
        $checkInTime = $checkInTime ?: now()->format('H:i');

        // Set the attributes first
        $this->attended = true;
        $this->check_in_time = $checkInTime;

        // Calculate late status after setting check-in time
        $this->is_late = $this->checkIsLateForTime($checkInTime);

        // Save the record (works for both new and existing records)
        $this->save();
    }

    /**
     * Mark student as absent
     */
    public function markAbsent()
    {
        $this->update([
            'attended' => false,
            'check_in_time' => null,
            'is_late' => false,
        ]);
    }

    /**
     * Get attendance status text
     */
    public function getStatusAttribute()
    {
        if (!$this->attended) {
            return 'غائب';
        }

        return $this->is_late ? 'حاضر - متأخر' : 'حاضر';
    }

    /**
     * Get attendance status class for styling
     */
    public function getStatusClassAttribute()
    {
        if (!$this->attended) {
            return 'text-danger';
        }

        return $this->is_late ? 'text-warning' : 'text-success';
    }

    /**
     * Scope to get attendance for a specific date
     */
    public function scopeForDate($query, $date)
    {
        return $query->whereDate('date', $date);
    }

    /**
     * Scope to get attendance for present students
     */
    public function scopePresent($query)
    {
        return $query->where('attended', true);
    }

    /**
     * Scope to get attendance for absent students
     */
    public function scopeAbsent($query)
    {
        return $query->where('attended', false);
    }

    /**
     * Scope to get attendance for late students
     */
    public function scopeLate($query)
    {
        return $query->where('is_late', true);
    }

    /**
     * Get formatted check-in time
     */
    public function getFormattedCheckInTimeAttribute()
    {
        return $this->check_in_time ? Carbon::parse($this->check_in_time)->format('h:i A') : null;
    }
}
