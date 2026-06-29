<?php

namespace App\Livewire\Sipeneliti;

use App\Models\ResearchReviewTemplate;
use Livewire\Component;

class TemplateTelaah extends Component
{
    public $templateId;

    public $title;

    public $description;

    public $sort_order = 0;

    public $is_active = true;

    public $showModal = false;

    public $deleteId;

    public $search = '';

    protected function rules()
    {
        return [
            'title' => 'required|max:255',
            'description' => 'nullable',
            'sort_order' => 'required|integer|min:0',
            'is_active' => 'boolean',
        ];
    }

    public function render()
    {
        $templates = ResearchReviewTemplate::query()
            ->when($this->search, function ($q) {
                $q->where('title', 'like', "%{$this->search}%");
            })
            ->orderBy('sort_order')
            ->paginate(10);

        return view('livewire.sipeneliti.template-telaah', compact('templates'));
    }

    public function create()
    {
        $this->resetForm();

        $this->sort_order = (
            ResearchReviewTemplate::max('sort_order') ?? 0
        ) + 1;

        $this->showModal = true;
    }

    public function edit($id)
    {
        $template = ResearchReviewTemplate::findOrFail($id);

        $this->templateId = $template->id;

        $this->title = $template->title;

        $this->description = $template->description;

        $this->sort_order = $template->sort_order;

        $this->is_active = $template->is_active;

        $this->showModal = true;
    }

    public function save()
    {
        $this->validate();

        ResearchReviewTemplate::updateOrCreate(

            [
                'id' => $this->templateId,
            ],

            [

                'title' => $this->title,

                'description' => $this->description,

                'sort_order' => $this->sort_order,

                'is_active' => $this->is_active,

            ]

        );

        session()->flash(
            'success',
            $this->templateId
                ? 'Template berhasil diperbarui.'
                : 'Template berhasil ditambahkan.'
        );

        $this->resetForm();
    }

    public function confirmDelete($id)
    {
        $this->deleteId = $id;
    }

    public function delete()
    {
        ResearchReviewTemplate::findOrFail(
            $this->deleteId
        )->delete();

        session()->flash(
            'success',
            'Template berhasil dihapus.'
        );

        $this->deleteId = null;
    }

    public function resetForm()
    {
        $this->reset([

            'templateId',

            'title',

            'description',

            'deleteId',

        ]);

        $this->sort_order = 0;

        $this->is_active = true;

        $this->showModal = false;

        $this->resetValidation();
    }

    public function updatedShowModal($value)
    {
        if (! $value) {

            $this->resetForm();

        }
    }

    public function toggleStatus($id)
    {
        $template = ResearchReviewTemplate::findOrFail($id);

        $template->update([
            'is_active' => ! $template->is_active,
        ]);
    }
}
