<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ResearchSurveyAnswers extends Model
{
    protected $fillable = [
        'research_survey_question_id',
        'research_survey_option_id',
        'answer_text',
        'score',
    ];

    public function question()
    {
        return $this->belongsTo(ResearchSurveyQuestions::class, 'research_survey_question_id');
    }

    public function option()
    {
        return $this->belongsTo(ResearchSurveyOptions::class, 'research_survey_option_id');
    }
}
