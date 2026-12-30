<?php

namespace App\Livewire\Sipeneliti;

use App\Models\MasterEthicReviewTemplate;
use App\Models\MasterResearchDocuments;
use App\Models\ResearchAttachments;
use App\Models\ResearchDocument;
use App\Models\ResearchDocumentVersions;
use App\Models\ResearchEthicLetter;
use App\Models\ResearchEthicReviewItems;
use App\Models\ResearchEthicReviews;
use App\Models\ResearchFollowUp;
use App\Models\ResearchFollowUpMessage;
use App\Models\ResearchRequest;
use App\Models\ResearchStatusHistory;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Livewire\Component;
use Livewire\WithFileUploads;

class EthicReviewShow extends Component
{
    use WithFileUploads;

    public ResearchRequest $researchRequest;

    public $masterDocuments;

    public $previewUrl;

    public ResearchEthicReviews $review;

    public $templates = [];

    public $mapping = [];

    public $reviewStatus;

    public $reviewComment;

    public $answers = [];

    public $adminMessage = '';

    public $followUpStatus = 'open';

    public $attachments = [];

    public bool $showLetterModal = false;

    public ?ResearchEthicLetter $letter = null;

    public $letter_number;

    public $letter_date;

    // public $valid_from;

    // public $valid_until;

    public $signer_name;

    public $signer_position;

    public $signer_nip;

    public ?ResearchEthicLetter $ethicLetter = null;

    public bool $showUploadLetterModal = false;

    public $publishedLetter;

    public function mount(
        ResearchRequest $researchRequest
    ) {
        $this->researchRequest = $researchRequest->load([

            'documents.latestVersion',
            'histories',

        ]);

        $this->masterDocuments = MasterResearchDocuments::where('is_active', true)
            ->where('stage', 'ethical_review')
            ->orWhere('stage', 'submission')
            ->orderBy('sort_order')
            ->get();

        $this->review = ResearchEthicReviews::firstOrCreate(

            [
                'research_request_id' => $researchRequest->id,
            ],

            [
                'reviewer_id' => auth()->id(),
                'status' => 'pending',
            ]

        );

        /*
        |-----------------------------------------
        | Belum ada item?
        | Copy dari master
        |-----------------------------------------
        */

        if ($this->review->items()->count() == 0) {

            $parents = MasterEthicReviewTemplate::whereNull('parent_id')
                ->orderBy('sort_order')
                ->get();

            foreach ($parents as $master) {

                $item = $this->review->items()->create([

                    'parent_id' => null,
                    'number' => $master->number,
                    'title' => $master->title,
                    'description' => $master->description,
                    'sort_order' => $master->sort_order,
                    'has_assessment' => $master->has_assessment,

                ]);

                $mapping[$master->id] = $item->id;
            }

            $children = MasterEthicReviewTemplate::whereNotNull('parent_id')
                ->orderBy('sort_order')
                ->get();

            foreach ($children as $master) {

                $this->review->items()->create([

                    'parent_id' => $mapping[$master->parent_id],
                    'number' => $master->number,
                    'title' => $master->title,
                    'description' => $master->description,
                    'sort_order' => $master->sort_order,
                    'has_assessment' => $master->has_assessment,

                ]);
            }
        }

        $this->review->load('items');

        $this->templates = $this->review
            ->items()
            ->with('children')
            ->whereNull('parent_id')
            ->orderBy('sort_order')
            ->get();

        $this->reviewStatus = $this->review->status;
        $this->reviewComment = $this->review->comment;
        $this->answers = [];

        foreach ($this->review->items as $item) {

            $this->answers[$item->id] = [
                'value' => $item->value,
            ];
        }

        $this->ethicLetter = ResearchEthicLetter::where('research_request_id', $this->researchRequest->id)->first();
    }

    public function previewDocumentVersion($versionId)
    {
        $version = ResearchDocumentVersions::findOrFail(Crypt::decryptString($versionId));

        $this->previewUrl = route(
            'research-document-version.preview',
            Crypt::encryptString($version->id)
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

    public function sendAdminReply()
    {
        $this->validate([
            'adminMessage' => 'required',
            'attachments.*' => 'file|max:5120',
            'followUpStatus' => 'required',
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
                    'research/follow-ups/' . $followUp->id,
                    'public'
                );
                $message->attachments()->create([
                    'original_name' => $file->getClientOriginalName(),
                    'mime_type' => $file->getMimeType(),
                    'path' => $path,
                ]);
            }

            if ($this->followUpStatus == 'closed') {
                $followUp = $this->researchRequest->openFollowUp;

                ResearchStatusHistory::create([
                    'research_request_id' => $this->researchRequest->id,
                    'old_status' => $followUp->module,
                    'new_status' => $followUp->module,
                    'notes' => $this->adminMessage,
                    'changed_by' => Auth::id(),
                ]);

                // Update Status ke sebelum revisi
                $this->researchRequest->update([
                    'status' => $followUp->module,
                ]);

                $followUp->update([
                    'status' => 'closed',
                    'closed_at' => now(),
                ]);

                // Refresh model dan buang relasi yang sebelumnya sudah di-load
                $this->researchRequest->refresh();
                $this->researchRequest->unsetRelation('openFollowUp');
            }
        });

        $this->reset([
            'adminMessage',
            'attachments',
        ]);
    }

    public function saveDraft()
    {
        DB::transaction(function () {

            foreach ($this->answers as $itemId => $answer) {

                ResearchEthicReviewItems::where('id', $itemId)
                    ->where('research_ethic_review_id', $this->review->id)
                    ->update([
                        'value' => $answer['value'] ?? null,
                    ]);
            }

            $this->review->update([
                'status' => 'pending',
                'comment' => $this->reviewComment,
            ]);
        });

        session()->flash(
            'success',
            'Draft review berhasil disimpan.'
        );
    }

    public function resetDraft()
    {
        $this->reset([
            'reviewStatus',
            'reviewComment',
        ]);
    }

    public function finalizeReview()
    {
        $this->validate([
            'reviewStatus' => 'required|in:approved,rejected,revision',
            'reviewComment' => 'required_if:reviewStatus,rejected,revision',
        ]);

        DB::transaction(function () {

            /*
            |--------------------------------------------------------------------------
            | Validasi seluruh item
            |--------------------------------------------------------------------------
            */

            $errors = [];

            foreach ($this->review->items as $item) {
                if (
                    $item->has_assessment &&
                    data_get($this->answers, "{$item->id}.value") === null
                ) {

                    $errors["answers.{$item->id}.value"] =
                        "Poin {$item->number} harus diisi.";
                }
            }

            if (! empty($errors)) {
                throw ValidationException::withMessages($errors);
            }

            /*
            |--------------------------------------------------------------------------
            | Simpan seluruh jawaban
            |--------------------------------------------------------------------------
            */

            foreach ($this->answers as $itemId => $answer) {
                ResearchEthicReviewItems::where('id', $itemId)
                    ->where('research_ethic_review_id', $this->review->id)
                    ->update([

                        'value' => $answer['value'],
                    ]);
            }

            /*
            |--------------------------------------------------------------------------
            | Update review
            |--------------------------------------------------------------------------
            */

            $this->review->update([

                'status' => $this->reviewStatus,
                'comment' => $this->reviewComment,
                'reviewed_at' => now(),
                'reviewer_id' => Auth::id(),

            ]);

            /*
            |--------------------------------------------------------------------------
            |--------------------------------------------------------------------------
            | Update status penelitian
            |--------------------------------------------------------------------------
            */

            // Set setelah surat permohonan etik diupload
            if ($this->reviewStatus == 'revision') {

                $this->researchRequest->histories()->create([
                    'old_status' => $this->researchRequest->status,
                    'new_status' => 'revision',
                    'notes' => $this->reviewComment,
                    'changed_by' => Auth::id(),
                ]);

                $this->researchRequest->update([
                    'status' => 'revision',
                ]);

                $followUp = ResearchFollowUp::create([
                    'research_request_id' => $this->researchRequest->id,
                    'module' => 'ethic_review',
                    'module_id' => $this->researchRequest->id,
                    'status' => 'open',
                    'created_by' => Auth::id(),
                ]);

                if ($this->reviewComment) {

                    ResearchFollowUpMessage::create([
                        'research_follow_up_id' => $followUp->id,
                        'sender' => 'admin',
                        'user_id' => Auth::id(),
                        'message' => $this->reviewComment,
                    ]);
                }
            }

            if ($this->reviewStatus == 'rejected') {

                $this->researchRequest->update([
                    'status' => 'rejected',
                ]);

                $this->researchRequest->histories()->create([
                    'old_status' => 'ethic_review',
                    'new_status' => 'rejected',
                    'notes' => $this->reviewComment,
                    'changed_by' => Auth::id(),
                ]);
            }
        });

        session()->flash('success', 'Review etik berhasil difinalisasi.');
    }

    public function openLetterModal()
    {
        $letter = ResearchEthicLetter::firstOrNew([
            'research_request_id' => $this->researchRequest->id,
        ]);

        $this->letter = $letter;

        $this->letter_number = $letter->letter_number;
        $this->letter_date = optional($letter->letter_date)->format('Y-m-d');

        // $this->valid_from = optional($letter->valid_from)->format('Y-m-d');
        // $this->valid_until = optional($letter->valid_until)->format('Y-m-d');

        $verifikator = $this->review->reviewer;

        $this->signer_name = $letter->signer_name ?? $verifikator->name;
        $this->signer_position = $letter->signer_position ?? $verifikator->pegawai->jabatan;
        $this->signer_nip = $letter->signer_nip ?? $verifikator->username;

        $this->showLetterModal = true;
    }

    public function saveLetter()
    {
        $this->validate([
            'letter_number' => 'required|string|max:100',
            'letter_date' => 'required|date',

            // 'valid_from' => 'nullable|date',
            // 'valid_until' => 'nullable|date|after_or_equal:valid_from',

            'signer_name' => 'required|string|max:150',
            'signer_position' => 'required|string|max:150',
            'signer_nip' => 'nullable|string|max:50',
        ]);

        DB::transaction(function () {

            ResearchEthicLetter::updateOrCreate(
                [
                    'research_request_id' => $this->researchRequest->id,
                ],
                [
                    'research_ethic_review_id' => $this->review->id,

                    'letter_number' => $this->letter_number,
                    'letter_date' => $this->letter_date,

                    // 'valid_from' => $this->valid_from,
                    // 'valid_until' => $this->valid_until,

                    'signer_name' => $this->signer_name,
                    'signer_position' => $this->signer_position,
                    'signer_nip' => $this->signer_nip,

                    'created_by' => Auth::id(),
                ]
            );

            // update status
            $oldStatus = $this->researchRequest->status;

            $this->researchRequest->update([
                'status' => 'approved',
            ]);

            // update history
            ResearchStatusHistory::create([
                'research_request_id' => $this->researchRequest->id,
                'old_status' => $oldStatus,
                'new_status' => 'approved',
                'notes' => 'Telaah etik telah disetujui',
                'changed_by' => Auth::id(),
            ]);
        });
        $this->showLetterModal = false;

        session()->flash(
            'success',
            'Data surat persetujuan etik berhasil disimpan.'
        );
    }

    public function downloadEthicLetter()
    {
        if (! $this->ethicLetter) {
            return;
        }

        $this->redirectRoute(
            'research.ethic-draft.stream',
            Crypt::encryptString($this->ethicLetter->id)
        );
    }

    public function openUploadLetterModal()
    {
        $this->ethicLetter = ResearchEthicLetter::where('research_request_id', $this->researchRequest->id)->first();

        if (! $this->ethicLetter) {
            session()->flash('error', 'Data surat tidak ditemukan.');
            $this->showUploadLetterModal = false;

            return;
        }

        if ($this->ethicLetter->published_at) {
            session()->flash('warning', 'Surat sudah dipublikasikan.');

            return;
        }

        $this->resetValidation();
        $this->showUploadLetterModal = true;
    }

    public function uploadPublishedLetter()
    {
        $this->validate([
            'publishedLetter' => [
                'required',
                'file',
                'mimes:pdf',
                'max:2048',
            ],
        ]);

        if (! $this->ethicLetter) {
            session()->flash('error', 'Data surat tidak ditemukan.');
            $this->showUploadLetterModal = false;

            return;
        }

        if ($this->ethicLetter->published_at) {
            session()->flash('warning', 'Surat sudah dipublikasikan.');
            $this->showUploadLetterModal = false;

            return;
        }

        DB::transaction(function () {

            /*
            |--------------------------------------------------------------------------
            | Upload File
            |--------------------------------------------------------------------------
            */

            $filename = 'ethic-letter-' .
                $this->researchRequest->request_no .
                '-' .
                Str::uuid() .
                '.pdf';

            $path = $this->publishedLetter->storeAs(
                'research/ethic-letter',
                $filename,
                'public'
            );

            /*
            |--------------------------------------------------------------------------
            | Simpan Research Document
            |--------------------------------------------------------------------------
            */

            ResearchDocument::create([

                'research_request_id' => $this->researchRequest->id,

                /*
                 * kalau nanti pakai enum document type
                 */
                'document_type' => 'ethic_letter',
                'file_name' => $filename,
                'file_path' => $path,

            ]);

            /*
            |--------------------------------------------------------------------------
            | Publish Surat
            |--------------------------------------------------------------------------
            */

            $this->ethicLetter->update([

                'published_at' => now(),

            ]);
        });

        $this->ethicLetter->refresh();

        $this->publishedLetter = null;

        $this->showUploadLetterModal = false;

        session()->flash(
            'success',
            'Surat final berhasil dipublikasikan.'
        );
    }

    public function downloadPublishedLetter()
    {
        $document = ResearchDocument::query()
            ->where('research_request_id', $this->researchRequest->id)
            ->where('document_type', 'ethic_letter')
            ->latest()
            ->first();

        if (! $document) {
            session()->flash(
                'error',
                'Surat final belum tersedia.'
            );

            return;
        }

        // check file sebelum download
        if (! Storage::disk('public')->exists($document->file_path)) {

            session()->flash(
                'error',
                'File surat tidak ditemukan di server.'
            );

            return;
        }

        return response()->download(
            storage_path('app/public/' . $document->file_path),
            $document->original_name
        );
    }

    public function deletePublishedLetter()
    {
        $document = ResearchDocument::query()
            ->where('research_request_id', $this->researchRequest->id)
            ->where('document_type', 'ethic_letter')
            ->latest()
            ->first();

        if (! $document) {
            Session::flash('error', 'Document tidak tercatat di database.');

            return;
        }

        DB::transaction(function () use ($document) {
            if (
                $document->file_path && Storage::disk('public')->exists($document->file_path)
            ) {
                Storage::disk('public')->delete($document->file_path);
            }

            $document->delete();

            $this->ethicLetter->update([
                'published_at' => null,
                'published_by' => null,
            ]);
        });

        $this->ethicLetter->refresh();

        session()->flash(
            'success',
            'Surat final berhasil dihapus.'
        );
    }

    public function confirmPaymentStep()
    {
        DB::transaction(function () {

            // update research request
            $this->researchRequest->update([
                'status' => 'payment',
            ]);

            // simpan history
            ResearchStatusHistory::create([
                'research_request_id' => $this->researchRequest->id,
                'status_from' => $this->researchRequest->status,
                'status_to' => 'payment',
                'changed_by' => auth()->id(),
            ]);

            // buat follow up pembayaran
            ResearchFollowUp::create([
                'research_request_id' => $this->researchRequest->id,
                'follow_up_type' => 'payment',
                'follow_up_date' => now()->addDays(7),
                'notes' => 'Menunggu pembayaran biaya etika.',
                'created_by' => auth()->id(),
            ]);
        });
    }

    public function render()
    {
        return view('livewire.sipeneliti.ethic-review-show');
    }
}
