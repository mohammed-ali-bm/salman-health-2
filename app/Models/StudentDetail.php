<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StudentDetail extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id',
        'full_name_arabic',
        'full_name_english',
        'birth_date',
        'nationality',
        'mobile_number',
        'email',
        'qualification',
        'classification_number',
        'is_completed'
    ];

    protected $casts = [
        'birth_date' => 'date',
        'is_completed' => 'boolean'
    ];

    /**
     * Get the student that owns the detail.
     */
    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    /**
     * Check if all required fields are filled
     */
    public function isComplete()
    {
        return !empty($this->full_name_arabic) &&
            !empty($this->full_name_english) &&
            !empty($this->birth_date) &&
            !empty($this->nationality) &&
            !empty($this->mobile_number) &&
            !empty($this->email) &&
            !empty($this->qualification);
    }

    /**
     * Mark the profile as completed if all required fields are filled
     */
    public function updateCompletionStatus()
    {
        $this->is_completed = $this->isComplete();
        $this->save();
        return $this->is_completed;
    }
}
