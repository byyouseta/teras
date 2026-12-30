<?php

namespace App\Livewire\Sipeneliti;

use App\Models\MasterSurveyQuestionOptions;
use App\Models\MasterSurveyQuestions;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class MasterQuestion extends Component
{
    public $enableEdit = false;

    public $questionId;

    public $question;

    public $type = 'option';

    public $required = true;

    public $active = true;

    public $options = [];

    public $questions;

    public $orderNo = 1;

    public $showModal = false;

    public function tambah()
    {
        $this->resetForm();

        $this->enableEdit = true;
    }

    public function batal()
    {
        $this->resetForm();

        $this->enableEdit = false;
    }

    public function addOption()
    {
        $this->options[] = [
            'answer' => '',
            'score' => 1,
        ];
    }

    public function removeOption($index)
    {
        unset($this->options[$index]);

        $this->options = array_values($this->options);
    }

    public function saveQuestion()
    {
        $this->validate([
            'question' => 'required|string',
            'orderNo' => 'required|integer|min:1',
            'type' => 'required|in:option,textarea',

            'options.*.answer' => 'required_if:type,option',
            'options.*.score' => 'required_if:type,option|integer|min:0',
        ]);

        DB::transaction(function () {

            $question = MasterSurveyQuestions::updateOrCreate(
                [
                    'id' => $this->questionId,
                ],
                [
                    'order_no' => $this->orderNo,
                    'question' => $this->question,
                    'type' => $this->type,
                    'required' => $this->required,
                    'active' => $this->active,
                ]
            );

            // Jika textarea maka hapus seluruh option
            if ($this->type == 'textarea') {

                $question->options()->delete();

                return;
            }

            // Menyimpan id option yang masih dipakai
            $keepIds = [];

            foreach ($this->options as $i => $opt) {

                $option = MasterSurveyQuestionOptions::updateOrCreate(
                    [
                        'id' => $opt['id'] ?? null,
                    ],
                    [
                        'master_survey_question_id' => $question->id,
                        'order_no' => $i + 1,
                        'answer' => $opt['answer'],
                        'score' => $opt['score'],
                    ]
                );

                $keepIds[] = $option->id;
            }

            // Hapus option yang sudah dihapus di form
            MasterSurveyQuestionOptions::where('master_survey_question_id', $question->id)
                ->whereNotIn('id', $keepIds)
                ->delete();

        });

        $this->resetForm();

        $this->enableEdit = false;

        // $this->closeModal();
        // $this->loadData();

        session()->flash('success', 'Pertanyaan berhasil disimpan.');
    }

    public function edit($id)
    {
        $question = MasterSurveyQuestions::with('options')->findOrFail($id);

        $this->questionId = $question->id;
        $this->question = $question->question;
        $this->orderNo = $question->order_no;
        $this->type = $question->type;
        $this->required = $question->required;
        $this->active = $question->active;

        $this->options = [];

        foreach ($question->options as $option) {

            $this->options[] = [
                'id' => $option->id,
                'answer' => $option->answer,
                'score' => $option->score,
            ];

        }

        $this->enableEdit = true;
    }

    public function resetForm()
    {
        $this->reset([
            'questionId',
            'orderNo',
            'question',
        ]);

        $this->type = 'option';
        $this->required = true;
        $this->active = true;

        $this->options = [
            [
                'answer' => '',
                'score' => 0,
            ],
        ];
    }

    public function render()
    {
        $this->questions = MasterSurveyQuestions::with('options')
            ->orderBy('order_no')
            ->get();

        return view('livewire.sipeneliti.master-question', [
            'questions' => $this->questions,
        ]);
    }
}
