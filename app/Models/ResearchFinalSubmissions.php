<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ResearchFinalSubmissions extends Model
{
    protected $fillable = [
        'research_request_id',
        'submitted_at',
        'verified_at',
        'verified_by',
        'verification_notes',
    ];

    public function researchRequest()
    {
        return $this->belongsTo(ResearchRequest::class);
    }

    public function verifiedBy()
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    public function getHasFinalReportAttribute()
    {
        return $this->documents()
            ->where('document_type', 'final_report')
            ->exists();
    }

    public function getHasAbstractAttribute()
    {
        return $this->documents()
            ->where('document_type', 'abstract')
            ->exists();
    }

    public function getHasSurveyAttribute()
    {
        return $this->survey()->exists();
    }
}
