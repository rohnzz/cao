<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FinalListItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'final_list_id',
        'audition_registration_id',
        'notes'
    ];

    // Relationships
    public function finalList()
    {
        return $this->belongsTo(FinalList::class);
    }

    public function auditionRegistration()
    {
        return $this->belongsTo(AuditionRegistration::class);
    }
} 