<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MasterSurveyQuestionOptions extends Model
{
    protected $fillable = [
        'master_survey_question_id',
        'order_no',
        'answer',
        'score',
    ];

    public function question()
    {
        return $this->belongsTo(MasterSurveyQuestions::class, 'master_survey_question_id')->orderBy('order_no');
    }
}
