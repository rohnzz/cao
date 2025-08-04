<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FinalList extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'list_date',
        'description',
        'status',
        'submitted_by',
        'approved_by',
        'submitted_at',
        'approved_at',
        'rejection_reason'
    ];

    protected $casts = [
        'list_date' => 'date',
        'submitted_at' => 'datetime',
        'approved_at' => 'datetime',
    ];

    // Relationships
    public function submittedBy()
    {
        return $this->belongsTo(User::class, 'submitted_by');
    }

    public function approvedBy()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function items()
    {
        return $this->hasMany(FinalListItem::class);
    }

    // Scopes
    public function scopeByStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }

    public function scopeRejected($query)
    {
        return $query->where('status', 'rejected');
    }

    // Accessors
    public function getStatusBadgeAttribute()
    {
        $statusClass = match($this->status) {
            'draft' => 'bg-gradient-secondary',
            'pending' => 'bg-gradient-warning',
            'approved' => 'bg-gradient-success',
            'rejected' => 'bg-gradient-danger',
            default => 'bg-gradient-secondary'
        };
        
        $statusText = match($this->status) {
            'draft' => 'Draft',
            'pending' => 'Pending',
            'approved' => 'Approved',
            'rejected' => 'Rejected',
            default => ucfirst($this->status)
        };
        
        return '<span class="badge badge-sm ' . $statusClass . '">' . $statusText . '</span>';
    }

    public function getStudentCountAttribute()
    {
        return $this->items()->count();
    }
} 