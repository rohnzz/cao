<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Submission extends Model
{
    use HasFactory;

    protected $fillable = [
        'description',
        'student_name',
        'student_email',
        'club',
        'course',
        'year_level',
        'submission_type',
        'file_path',
        'status',
        'feedback',
        'evaluator_notes',
        'evaluator_id',
        'submission_date',
        'due_date',
        'is_late',
        'notified_student',
        'notified_superadmin',
    ];

    protected $casts = [
        'submission_date' => 'date',
        'due_date' => 'date',
        'is_late' => 'boolean',
        'notified_student' => 'boolean',
        'notified_superadmin' => 'boolean',
    ];

    public function evaluator()
    {
        return $this->belongsTo(User::class, 'evaluator_id');
    }

    // Scopes for filtering
    public function scopeByStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    public function scopeByClub($query, $club)
    {
        return $query->where('club', $club);
    }

    public function scopeByCourse($query, $course)
    {
        return $query->where('course', $course);
    }

    public function scopeBySubmissionType($query, $type)
    {
        return $query->where('submission_type', $type);
    }

    public function scopeByYearLevel($query, $yearLevel)
    {
        return $query->where('year_level', $yearLevel);
    }

    public function scopeLate($query)
    {
        return $query->where('is_late', true);
    }

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeReviewed($query)
    {
        return $query->where('status', 'reviewed');
    }
}
