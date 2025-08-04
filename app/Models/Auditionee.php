<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Auditionee extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'email',
        'institute',
        'phone',
        'club',
        'course',
        'year_level',
        'gender',
        'audition_details',
        'previous_experience',
        'status',
        'notes',
    ];

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function auditionRegistration()
    {
        return $this->hasOne(AuditionRegistration::class, 'user_id', 'id');
    }

    public function evaluations()
    {
        return $this->hasMany(AuditionEvaluation::class, 'auditionee_id');
    }

    public function submissions()
    {
        return $this->hasMany(Submission::class, 'student_email', 'email');
    }

    public function finalListItems()
    {
        return $this->hasMany(FinalListItem::class);
    }

    public function qualifiedListItems()
    {
        return $this->hasMany(QualifiedListItem::class);
    }
}
