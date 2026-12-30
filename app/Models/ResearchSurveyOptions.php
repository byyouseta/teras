<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ResearchSurveyOptions extends Model
{
    protected $fillable = [
        'research_survey_question_id',
        'order_no',
        'answer',
        'score',
    ];

    public function question()
    {
        return $this->belongsTo(ResearchSurveyQuestions::class, 'research_survey_question_id');
    }
}
