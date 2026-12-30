<?php

namespace App\Livewire\Sipeneliti;

use App\Models\MasterResearchDocuments;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;
use Livewire\WithFileUploads;

class MasterResearchDocument extends Component
{
    use WithFileUploads;

    public $documentId;

    public $code;

    public $name;

    public $stage = 'submission';

    public $required = true;

    public $sort_order = 1;

    public $is_active = true;

    public $template;

    public $oldTemplate;

    public $showModal = false;

    public $search = '';

    protected function rules()
    {
        return [

            'code' => [

                'required',
                'alpha_dash',
                \Illuminate\Validation\Rule::unique('master_research_documents', 'code')
                    ->ignore($this->documentId),

            ],
            'name' => 'required',
            'stage' => 'required',
            'required' => 'boolean',
            'sort_order' => 'required|integer|min:1',
            'is_active' => 'boolean',
            'template' => 'nullable|file|mimes:doc,docx,pdf|max:10240',

        ];
    }

    public function create()
    {
        $this->resetForm();
        $this->showModal = true;
    }

    public function edit($id)
    {
        $document = MasterResearchDocuments::findOrFail($id);

        $this->documentId = $document->id;
        $this->code = $document->code;
        $this->name = $document->name;
        $this->stage = $document->stage;
        $this->required = $document->required;
        $this->sort_order = $document->sort_order;
        $this->is_active = $document->is_active;
        $this->oldTemplate = $document->template_path;
        $this->showModal = true;
    }

    public function save()
    {
        $this->validate();

        $path = $this->oldTemplate;

        $mime = null;

        if ($this->template) {

            if ($this->oldTemplate) {
                Storage::disk('public')->delete(
                    $this->oldTemplate
                );
            }

            $path = $this->template->store(
                'research/master-documents',
                'public'
            );
            $mime = $this->template->getMimeType();
        }

        MasterResearchDocuments::updateOrCreate(

            [
                'id' => $this->documentId,
            ],
            [
                'code' => $this->code,
                'name' => $this->name,
                'stage' => $this->stage,
                'required' => $this->required,
                'sort_order' => $this->sort_order,
                'template_path' => $path,
                'mime_type' => $mime,
                'is_active' => $this->is_active,
            ]
        );

        session()->flash(
            'success',
            'Master dokumen berhasil disimpan.'
        );

        $this->closeModal();
    }

    public function delete($id)
    {
        $document = MasterResearchDocument::findOrFail($id);

        if ($document->template_path) {
            Storage::disk('public')->delete(
                $document->template_path
            );
        }

        $document->delete();

        session()->flash(
            'success',
            'Master dokumen berhasil dihapus.'
        );
    }

    public function toggleStatus($id)
    {
        $document = MasterResearchDocument::findOrFail($id);

        $document->update([
            'is_active' => ! $document->is_active,
        ]);
    }

    public function closeModal()
    {
        $this->resetForm();
        $this->showModal = false;
    }

    public function previewDocument($id)
    {
        $this->previewUrl =
            route(
                'research-document.preview',
                $id
            );

        $this->dispatch('show-preview-modal');
    }

    public function resetForm()
    {
        $this->reset([
            'documentId',
            'code',
            'name',
            'template',
            'oldTemplate',
        ]);

        $this->stage = 'submission';
        $this->required = true;
        $this->sort_order = 1;
        $this->is_active = true;
        $this->resetValidation();
    }

    public function render()
    {
        return view('livewire.sipeneliti.master-research-document', [

            'documents' => MasterResearchDocuments::where('name', 'like', "%{$this->search}%")
                ->orWhere('code', 'like', "%{$this->search}%")
                ->orderBy('stage', 'asc')
                ->orderBy('sort_order', 'asc')
                ->get(),
        ]);
    }
}
