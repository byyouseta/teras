<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ResearchSurveys extends Model
{
    protected $fillable = [
        'research_request_id',
        'status',
        'submitted_at',
    ];

    public function request()
    {
        return $this->belongsTo(ResearchRequest::class, 'research_request_id');
    }

    public function questions()
    {
        return $this->hasMany(ResearchSurveyQuestions::class, 'research_survey_id');
    }

    public function answers()
    {
        return $this->hasMany(ResearchSurveyAnswers::class, 'research_survey_id');
    }
}
