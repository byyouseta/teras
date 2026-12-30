<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ResearchSurveyQuestions extends Model
{
    protected $fillable = [
        'research_survey_id',
        'order_no',
        'question',
        'type',
    ];

    public function survey()
    {
        return $this->belongsTo(ResearchSurveys::class, 'research_survey_id');
    }

    public function options()
    {
        return $this->hasMany(ResearchSurveyOptions::class, 'research_survey_question_id');
    }

    public function answers()
    {
        return $this->hasMany(ResearchSurveyAnswers::class, 'research_survey_question_id');
    }
}
