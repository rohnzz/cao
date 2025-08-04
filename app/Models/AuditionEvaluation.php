<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AuditionEvaluation extends Model
{
    use HasFactory;

    protected $fillable = [
        'audition_registration_id',
        'evaluator_id',
        'technical_score',
        'performance_score',
        'attitude_score',
        'overall_score',
        'technical_feedback',
        'performance_feedback',
        'attitude_feedback',
        'overall_feedback',
        'recommendation',
    ];

    protected $casts = [
        'technical_score' => 'integer',
        'performance_score' => 'integer',
        'attitude_score' => 'integer',
        'overall_score' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // Relationships
    public function auditionRegistration()
    {
        return $this->belongsTo(AuditionRegistration::class, 'audition_registration_id');
    }

    public function evaluator()
    {
        return $this->belongsTo(User::class, 'evaluator_id');
    }

    // Calculate overall score
    public function calculateOverallScore()
    {
        $scores = array_filter([
            $this->technical_score,
            $this->performance_score,
            $this->attitude_score
        ]);

        if (empty($scores)) {
            return null;
        }

        return round(array_sum($scores) / count($scores));
    }

    // Boot method to auto-calculate overall score
    protected static function boot()
    {
        parent::boot();

        static::saving(function ($evaluation) {
            $evaluation->overall_score = $evaluation->calculateOverallScore();
        });
    }

    // Accessors
    public function getScorePercentageAttribute()
    {
        if ($this->overall_score) {
            return ($this->overall_score / 10) * 100;
        }
        return 0;
    }

    public function getRecommendationTextAttribute()
    {
        return match($this->recommendation) {
            'approve' => 'Approve',
            'reject' => 'Reject',
            'pending_approval' => 'Pending Approval',
            default => 'Pending'
        };
    }
} 