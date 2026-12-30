<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MasterSurveyQuestions extends Model
{
    protected $fillable = [
        'order_no',
        'question',
        'type',
        'required',
        'active',
    ];

    public function options()
    {
        return $this->hasMany(MasterSurveyQuestionOptions::class, 'master_survey_question_id');
    }
}
