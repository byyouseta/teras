<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ResearchProfile extends Model
{
    protected $fillable = [
        'research_request_id',
        'nim',
        'study_program',
        'faculty',
        'university',
        'institution_unit',
        'supervisor_name',
    ];
    
    public function researchRequest()
    {
        return $this->belongsTo(ResearchRequest::class);
    }
}
