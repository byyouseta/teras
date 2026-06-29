<?php

namespace App\Livewire\Sipeneliti;

use App\Models\ResearchAttachments;
use App\Models\ResearchFollowUpMessage;
use App\Models\ResearchRequest;
use Illuminate\Support\Facades\Crypt;
use Livewire\Component;
use Livewire\WithFileUploads;

class TrackingResearch extends Component
{
    use WithFileUploads;

    public string $request_no = '';
    public string $tracking_token = '';

    public ?ResearchRequest $research = null;

    public bool $searched = false;

    public $message;
    public $attachments = [];
    public $attachmentTypes = [];

    public $previewUrl;
    public $downloadUrl;


    protected $rules = [
        'request_no' => 'required',
        'tracking_token' => 'required',
    ];

    public function search()
    {
        $this->validate();

        $this->research = ResearchRequest::query()
            ->where('request_no', $this->request_no)
            ->where('tracking_token', $this->tracking_token)
            ->first();

        if ($this->research) {
            $this->dispatch('scroll-to-result');
        } else {

            $this->addError(
                'request_no',
                'Nomor permohonan atau kode tracking tidak valid.'
            );
        }
    }


    public function sendFollowUp()
    {
        $this->validate([
            'message' => 'required',
            'attachments.*' => 'file|max:2056',
            'attachmentTypes.*' => 'nullable|string'
        ]);

        $followUp = $this->research->openFollowUp;

        if (!$followUp) {
            return;
        }

        $message = ResearchFollowUpMessage::create([
            'research_follow_up_id' => $followUp->id,
            'sender' => 'researcher',
            'message' => $this->message,
        ]);

        foreach ($this->attachments as $index => $file) {

            $path = $file->store(
                'research/follow-ups/' . $followUp->id,
                'public'
            );

            $message->attachments()->create([
                'document_type' => $this->attachmentTypes[$index] ?? null,
                'original_name' => $file->getClientOriginalName(),
                'mime_type' => $file->getMimeType(),
                'path' => $path,
            ]);
        }

        $this->message = '';
        $this->attachments = [];

        $this->research->refresh();

        session()->flash(
            'success',
            'Tindak lanjut berhasil dikirim.'
        );
    }

    public function previewAttachment($id)
    {
        $attachment = ResearchAttachments::findOrFail($id);

        $this->previewUrl = route(
            'peneliti.followup.attachment.preview',
            $attachment
        );

        $this->downloadUrl = route(
            'peneliti.followup.attachment.download',
            Crypt::encryptString($attachment->id)
        );

        $this->dispatch('show-preview-modal');
    }

    public function render()
    {
        return view(
            'livewire.sipeneliti.tracking-research'
        );
    }
}
