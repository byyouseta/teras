<?php

namespace App\Livewire\Sipeneliti;

use App\Models\ResearchAttachments;
use App\Models\ResearchDocument;
use App\Models\ResearchDocumentVersions;
use App\Models\ResearchFollowUp;
use App\Models\ResearchFollowUpMessage;
use App\Models\ResearchRequest;
use App\Models\ResearchReview;
use App\Models\ResearchReviewItem;
use App\Models\ResearchReviewTemplate;
use App\Models\ResearchStatusHistory;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\WithFileUploads;

class ResearchRequestShow extends Component
{
    use WithFileUploads;

    public ResearchRequest $researchRequest;

    public ?string $previewUrl = null;

    public string $nextStatus = '';

    public string $statusNote = '';

    public bool $requireNote = false;

    public $adminMessage = '';

    public $attachments = [];

    public $review;

    public $reviewStatus = 'pending';

    public $pejabatPenelaah = '';

    public $reviewItems = [];

    public function previewDocument($id)
    {
        $this->previewUrl =
            route(
                'research-document.preview',
                $id
            );

        $this->dispatch('show-preview-modal');
    }

    public function previewAttachment($id)
    {
        $attachment = ResearchAttachments::findOrFail($id);

        $this->previewUrl = route(
            'peneliti.followup.attachment.preview',
            $attachment
        );

        $this->dispatch('show-preview-modal');
    }

    public function previewDocumentVersion($versionId)
    {
        $version = ResearchDocumentVersions::findOrFail($versionId);

        $this->previewUrl = route(
            'research-document-version.preview',
            Crypt::encryptString($version->id)
        );

        $this->dispatch('show-preview-modal');
    }

    public function mount(ResearchRequest $researchRequest)
    {
        $this->researchRequest = $researchRequest;
        $this->loadReview();
    }

    private function loadReview()
    {
        $this->review = ResearchReview::firstOrCreate(
            [
                'research_request_id' => $this->researchRequest->id,
            ],
            [
                'reviewer_id' => Auth::id(),
            ]
        );

        if ($this->review->items()->count() == 0) {

            foreach (
                ResearchReviewTemplate::active()
                    ->orderBy('sort_order', 'asc')
                    ->get() as $template
            ) {
                $this->review->items()->create([
                    'title' => $template->title,
                    'description' => $template->description,
                    'sort_order' => $template->sort_order,
                    'reviewer_id' => Auth::id(),
                ]);
            }

            $this->review->refresh();

        }

        $this->reviewStatus = $this->review->status;
        $this->reviewComment = $this->review->comment;
        $this->reviewItems = $this->review
            ->items
            ->toArray();
    }

    public function openStatusModal(string $status)
    {
        $this->nextStatus = $status;

        $this->statusNote = '';

        $this->requireNote = in_array($status, [
            'revision',
            'rejected',
        ]);

        $this->dispatch('show-status-modal');
    }

    public function changeStatus()
    {
        if ($this->requireNote) {

            $this->validate([
                'statusNote' => 'required|min:10',
            ]);
        }

        DB::transaction(function () {
            $oldStatus = $this->researchRequest->status;
            $this->researchRequest->update([
                'status' => $this->nextStatus,
            ]);

            $history = ResearchStatusHistory::create([
                'research_request_id' => $this->researchRequest->id,
                'old_status' => $oldStatus,
                'new_status' => $this->nextStatus,
                'notes' => $this->statusNote,
                'changed_by' => Auth::id(),
            ]);

            $followUpType = match ($this->nextStatus) {
                'revision' => 'revision',
                'payment' => 'payment',
                default => null,
            };

            if ($followUpType) {

                $followUp = ResearchFollowUp::create([
                    'research_request_id' => $this->researchRequest->id,
                    'research_status_history_id' => $history->id,
                    'type' => $followUpType,
                    'created_by' => Auth::id(),
                ]);

                if ($this->statusNote) {

                    ResearchFollowUpMessage::create([
                        'research_follow_up_id' => $followUp->id,
                        'sender' => 'admin',
                        'user_id' => Auth::id(),
                        'message' => $this->statusNote,
                    ]);
                }
            }
        });

        $this->researchRequest->refresh();
        $this->dispatch('hide-status-modal');

        session()->flash(
            'success',
            'Status berhasil diperbarui.'
        );
    }

    public function nextStatusLabel(): string
    {
        return match ($this->nextStatus) {
            'verification' => 'Verifikasi',
            'ethic_review' => 'Review Etik',
            'revision' => 'Revisi',
            'approved' => 'Persetujuan',
            'payment' => 'Pembayaran',
            'active' => 'Aktif',
            'finished' => 'Selesai',
            'rejected' => 'Penolakan',
            default => $this->nextStatus,
        };
    }

    public function sendAdminReply()
    {
        $this->validate([
            'adminMessage' => 'required',
            'attachments.*' => 'file|max:5120',
        ]);

        DB::transaction(function () {

            $followUp = $this->researchRequest->openFollowUp;

            $message = ResearchFollowUpMessage::create([
                'research_follow_up_id' => $followUp->id,
                'sender' => 'admin',
                'user_id' => Auth::id(),
                'message' => $this->adminMessage,
            ]);

            foreach ($this->attachments as $file) {
                $path = $file->store(
                    'research/follow-ups/'.$followUp->id,
                    'public'
                );
                $message->attachments()->create([
                    'original_name' => $file->getClientOriginalName(),
                    'mime_type' => $file->getMimeType(),
                    'path' => $path,
                ]);
            }

            $followUp->update([
                'last_sender' => 'admin',
            ]);
        });

        $this->reset([
            'adminMessage',
            'attachments',
        ]);
    }

    public function closeFollowUp()
    {
        DB::transaction(function () {
            $followUp = $this->researchRequest->openFollowUp;
            $followUp->update([
                'status' => 'closed',
                'closed_at' => now(),
            ]);

            ResearchStatusHistory::create([
                'research_request_id' => $this->researchRequest->id,
                'old_status' => 'revision',
                'new_status' => 'verification',
                'notes' => 'Perbaikan telah diterima.',
                'changed_by' => Auth::id(),
            ]);

            $this->researchRequest->update([
                'status' => 'verification',
            ]);
        });
    }

    public function applyDocument($attachmentId)
    {
        DB::transaction(function () use ($attachmentId) {

            $attachment = ResearchAttachments::findOrFail($attachmentId);

            $document = ResearchDocument::firstOrCreate(
                [
                    'research_request_id' => $this->researchRequest->id,
                    'document_type' => $attachment->document_type,
                ]
            );

            $nextVersion = (
                $document->versions()->max('version') ?? 0
            ) + 1;

            ResearchDocumentVersions::create([
                'research_document_id' => $document->id,
                'version' => $nextVersion,
                'original_name' => $attachment->original_name,
                'path' => $attachment->path,
                'mime_type' => $attachment->mime_type,
                'research_message_attachment_id' => $attachment->id,
                'approved_by' => Auth::id(),
                'approved_at' => now(),
            ]);

            $attachment->update([
                'is_applied' => true,
                'applied_by' => Auth::id(),
                'applied_at' => now(),
            ]);
        });

        $this->researchRequest = $this->researchRequest->fresh([
            'documents.latestVersion',
            'openFollowUp.messages.attachments',
        ]);

        session()->flash(
            'success',
            'Dokumen berhasil dijadikan dokumen utama.'
        );
    }

    public function saveReview()
    {
        // dd($this->reviewItems);
        DB::transaction(function () {

            $this->review->update([
                'status' => $this->reviewStatus,
                'reviewer_position' => $this->pejabatPenelaah,
                'reviewed_at' => now(),
            ]);

            foreach ($this->reviewItems as $item) {
                ResearchReviewItem::find($item['id'], 'id')
                    ->update([
                        'value' => $item['score'] ?? null,
                        'notes' => $item['comment'] ?? null,
                        'status' => $item['is_match'] ?? null,
                        'reviewer_id' => Auth::id(),
                        'reviewed_at' => now(),
                    ]);
            }
        });

        session()->flash(
            'success',
            'Telaah proposal berhasil disimpan.'
        );
    }

    public function render()
    {
        return view('livewire.sipeneliti.research-request-show');
    }
}
