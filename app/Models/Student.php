<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Student extends Authenticatable
{
    use HasFactory;

    protected $fillable = [
        'name',
        'name_en',
        'id_number',
        'mobile',
        'token',
        'card_id',
        'card_src',
        'signature',
        'signature_type',
        'fingerprint_position',
    ];

    /**
     * Get the attendance records for the student
     */
    public function attendances()
    {
        return $this->hasMany(Attendance::class);
    }

    /**
     * Get today's attendance record
     */
    public function todaysAttendance()
    {
        return $this->attendances()->whereDate('date', today())->first();
    }

    /**
     * Get attendance for a specific date
     */
    public function attendanceForDate($date)
    {
        return $this->attendances()->whereDate('date', $date)->first();
    }

    /**
     * Get the student details
     */
    public function details()
    {
        return $this->hasOne(StudentDetail::class);
    }

    /**
     * Check if student has completed their profile
     */
    public function hasCompletedProfile()
    {
        return $this->details && $this->details->is_completed;
    }
}
