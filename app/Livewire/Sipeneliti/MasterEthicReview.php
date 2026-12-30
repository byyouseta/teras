<?php

namespace App\Livewire\Sipeneliti;

use App\Models\MasterEthicReviewTemplate;
use Livewire\Component;

class MasterEthicReview extends Component
{
    public $templates;

    public $showModal = false;

    public $templateId = null;

    public $parent_id = null;

    public $number = '';

    public $title = '';

    public $description = '';

    public $sort_order = 0;

    public $has_assessment = true;

    public $is_active = true;

    public $isEdit = false;

    protected function rules()
    {
        return [

            'number' => 'required|max:20',

            'title' => 'required|max:255',

            'description' => 'nullable',

            'sort_order' => 'required|integer|min:0',

            'has_assessment' => 'boolean',

            'is_active' => 'boolean',

        ];
    }

    public function render()
    {
        $this->templates = MasterEthicReviewTemplate::with('children')
            ->root()
            ->orderBy('sort_order')
            ->get();

        return view('livewire.sipeneliti.master-ethic-review');
    }

    protected function resetForm()
    {
        $this->reset([
            'templateId',
            'parent_id',
            'number',
            'title',
            'description',
            'sort_order',
            'has_assessment',
            'is_active',
        ]);

        $this->sort_order = 0;
        $this->has_assessment = true;
        $this->is_active = true;
        $this->isEdit = false;
    }

    public function create()
    {
        $this->resetForm();
        $this->showModal = true;
    }

    public function createChild($parentId)
    {
        $this->resetForm();

        $parent = MasterEthicReviewTemplate::findOrFail($parentId);

        $this->parent_id = $parent->id;

        $count = $parent->children()->count();

        $this->number = $parent->number.'.'.chr(97 + $count);

        $this->sort_order = $count + 1;

        $this->showModal = true;
    }

    public function edit($id)
    {
        $this->resetForm();

        $item = MasterEthicReviewTemplate::findOrFail($id);

        $this->templateId = $item->id;

        $this->parent_id = $item->parent_id;

        $this->number = $item->number;

        $this->title = $item->title;

        $this->description = $item->description;

        $this->sort_order = $item->sort_order;

        $this->has_assessment = $item->has_assessment;

        $this->is_active = $item->is_active;

        $this->isEdit = true;

        $this->showModal = true;
    }

    public function save()
    {
        $this->validate();

        MasterEthicReviewTemplate::updateOrCreate(

            [

                'id' => $this->templateId,

            ],

            [

                'parent_id' => $this->parent_id,

                'number' => $this->number,

                'title' => $this->title,

                'description' => $this->description,

                'sort_order' => $this->sort_order,

                'has_assessment' => $this->has_assessment,

                'is_active' => $this->is_active,

            ]

        );

        $this->showModal = false;

        session()->flash(
            'success',
            'Data berhasil disimpan.'
        );
    }

    public function delete($id)
    {
        $item = MasterEthicReviewTemplate::findOrFail($id);

        if ($item->children()->exists()) {

            session()->flash(
                'error',
                'Masih memiliki sub item.'
            );

            return;
        }

        $item->delete();

        session()->flash(
            'success',
            'Data berhasil dihapus.'
        );
    }
}
