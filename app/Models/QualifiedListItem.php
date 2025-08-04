<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class QualifiedListItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'qualified_list_id', 'audition_registration_id', 'notes'
    ];

    public function qualifiedList()
    {
        return $this->belongsTo(QualifiedList::class);
    }

    public function auditionRegistration()
    {
        return $this->belongsTo(AuditionRegistration::class);
    }
} 