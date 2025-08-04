<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AuditionRegistration extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'program',
        'club',
        'year_level',
        'institute',
        'gender',
        'document_status',
        'audition_details',
        'contact_number',
        'emergency_contact',
        'previous_experience',
        'audition_date',
        'audition_time',
        'venue',
        'requirements',
        'status',
        'final_notes',
        'approved_by',
        'approved_at',
        'locked_by',
        'locked_at',
        'overall_score'
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'audition_date' => 'date',
        'audition_time' => 'datetime:H:i',
        'approved_at' => 'datetime',
        'locked_at' => 'datetime',
    ];

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function evaluations()
{
    return $this->hasMany(AuditionEvaluation::class, 'audition_registration_id');
}


    public function approvedBy()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function lockedBy()
    {
        return $this->belongsTo(User::class, 'locked_by');
    }

    // Scopes for filtering
    public function scopeByProgram($query, $program)
    {
        return $query->where('program', $program);
    }

    public function scopeByYearLevel($query, $yearLevel)
    {
        return $query->where('year_level', $yearLevel);
    }

    public function scopeByInstitute($query, $institute)
    {
        return $query->where('institute', $institute);
    }

    public function scopeByClub($query, $club)
    {
        return $query->where('club', $club);
    }

    public function scopeByGender($query, $gender)
    {
        return $query->where('gender', $gender);
    }

    public function scopeByDocumentStatus($query, $status)
    {
        return $query->where('document_status', $status);
    }

    public function scopeByStatus($query, $status)
    {
        return $query->where('status', $status);
    }



    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }

    public function scopeLocked($query)
    {
        return $query->where('status', 'locked');
    }

    // Accessors
    public function getFullNameAttribute()
    {
        return $this->user->name ?? 'Unknown';
    }

    public function getEmailAttribute()
    {
        return $this->user->email ?? '';
    }

    public function getAverageScoreAttribute()
    {
        // Evaluations are now linked to Auditionee model
        return null;
    }

    public function getStatusBadgeAttribute()
    {
        return match($this->status) {
            'pending' => '<span class="badge badge-sm bg-gradient-warning">Pending</span>',

            'approved' => '<span class="badge badge-sm bg-gradient-success">Approved</span>',
            'rejected' => '<span class="badge badge-sm bg-gradient-danger">Rejected</span>',
            'locked' => '<span class="badge badge-sm bg-gradient-warning">Locked</span>',
            default => '<span class="badge badge-sm bg-gradient-secondary">Unknown</span>'
        };
    }

    public function getIsLockedAttribute()
    {
        return $this->status === 'locked';
    }

    public function getCanBeApprovedAttribute()
    {
        // Evaluations are now linked to Auditionee model
        return false;
    }

    /**
     * Get the row number for display in lists
     */
    public function getDisplayRowNumberAttribute()
    {
        return $this->row_number ?? 0;
    }

    /**
     * Sync the registration data and ensure consistency
     */
    public function syncData()
    {
        // Ensure required fields are set
        if (empty($this->document_status)) {
            $this->document_status = 'pending';
        }
        
        if (empty($this->status)) {
            $this->status = 'pending';
        }

        // Evaluations are now linked to Auditionee model
        // Calculate overall score if evaluations exist
        // if ($this->evaluations->isNotEmpty()) {
        //     $this->overall_score = $this->evaluations->avg('overall_score');
        // }

        $this->save();
        return $this;
    }

    /**
     * Get a summary of the registration for display
     */
    public function getSummaryAttribute()
    {
        return [
            'id' => $this->id,
            'name' => $this->full_name,
            'email' => $this->email,
            'program' => $this->program,
            'club' => $this->club,
            'year_level' => $this->year_level,
            'institute' => $this->institute,
            'gender' => $this->gender,
            'status' => $this->status,
            'document_status' => $this->document_status,
            'evaluation_count' => 0, // Evaluations are now linked to Auditionee model
            'average_score' => $this->average_score,
            'created_at' => $this->created_at->format('M d, Y'),
            'updated_at' => $this->updated_at->format('M d, Y'),
        ];
    }
} 