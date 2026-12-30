<?php

namespace App\Livewire\Sipeneliti;

use App\Models\ResearchAttachments;
use App\Models\ResearchDocument;
use App\Models\ResearchDocumentVersions;
use App\Models\ResearchFollowUp;
use App\Models\ResearchFollowUpMessage;
use App\Models\ResearchPayment;
use App\Models\ResearchRequest;
use App\Models\ResearchReview;
use App\Models\ResearchReviewItem;
use App\Models\ResearchReviewTemplate;
use App\Models\ResearchStatusHistory;
use App\Models\ResearchSurveys;
use App\Models\ResearchTariff;
use App\Models\ResearchTariffCategories;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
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

    public $followUpStatus = 'open';

    public $attachments = [];

    public $review = null;

    public $reviewComment = '';

    public $reviewStatus = 'pending';

    public $pejabatPenelaah = '';

    public $permitLetterNo = '';

    public $telaahFile;

    public bool $showUploadTelaahModal = false;

    public $reviewItems = [];

    public bool $showPaymentModal = false;

    public $paymentAmount;

    public $satuanTarif;

    public $jumlahSatuanTarif = 1;

    public $totalPayment = 0;

    public $selectedMasterTarif;

    public $selectedTarif;

    public $paymentNumber;

    public $paymentDueDate;

    public $paymentMethod = 'manual';

    public $paymentNotes;

    public $paymentLetter;

    public $showVerifyPaymentModal = false;

    public $verifyStatus = '';

    public $verifyNotes = '';

    public $showUploadPermitModal = false;

    public $permitLetter;

    public $permitDate;

    public $permitNotes;

    public bool $showFinalVerificationModal = false;

    public string $verificationAction = ''; // approve / reject

    public string $verificationNotes = '';

    public $survey;

    public $showSurveyModal = false;

    public $selectedAnswers = [];

    public $textAnswers = [];

    public $masterCategoryTarif;

    public $listTarif = [];

    public $finalLetter;
    public $cruVerification;

    public $showFinalLetter = false;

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
        $this->pejabatPenelaah = $this->review->reviewer_position;
        $this->permitLetterNo = $this->review->permit_letter_no;
        $this->reviewItems = $this->review
            ->items
            ->toArray();

        foreach ($this->reviewItems as $index => $item) {
            $this->reviewItems[$index]['status'] = $item['status'] == 'yes' ? 1 : 0;
        }
    }

    public function saveReview()
    {
        // Create validation
        $this->validate([
            'reviewStatus' => 'required|in:accepted,rejected',
            'pejabatPenelaah' => 'required|string',
            'permitLetterNo' => 'required_if:reviewStatus,accepted|nullable|string|max:255',
        ], [
            'permitLetterNo.required_if' => 'Nomor surat permohonan izin penelitian wajib diisi jika telaah disetujui.',
        ]);

        try {
            $simpan = DB::transaction(function () {

                $this->review->update([
                    'status' => $this->reviewStatus,
                    'reviewer_position' => $this->pejabatPenelaah,
                    'permit_letter_no' => filled($this->permitLetterNo) ? $this->permitLetterNo : null,
                    'reviewed_at' => now(),
                ]);

                foreach ($this->reviewItems as $item) {
                    ResearchReviewItem::find($item['id'], 'id')
                        ->update([
                            'value' => $item['value'] ?? null,
                            'notes' => $item['notes'] ?? null,
                            'status' => $item['status'] ?? null,
                            'reviewer_id' => Auth::id(),
                            'reviewed_at' => now(),
                        ]);
                }
            });

            if ($simpan) {
                $this->review->refresh();
                session()->flash('success', 'Telaah proposal berhasil disimpan.');
            }
        } catch (\Exception $e) {
            session()->flash('error', 'Terjadi kesalahan: ' . $e->getMessage());

            return;
        }
    }

    public function deleteReview()
    {
        try {
            DB::transaction(function () {
                $this->deleteTelaahDocumentFiles();
                $this->review->delete();
            });

            $this->researchRequest->refresh();
            $this->loadReview();
            session()->flash('success', 'Telaah proposal berhasil dihapus.');
        } catch (\Exception $e) {
            session()->flash('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function savePermitLetterNo()
    {
        $this->authorize('Peneliti-Update');

        $this->validate([
            'permitLetterNo' => 'required|string|max:255',
        ], [
            'permitLetterNo.required' => 'Nomor surat permohonan izin penelitian wajib diisi.',
        ]);

        if ($this->review->status !== 'accepted') {
            session()->flash('error', 'Nomor surat hanya dapat disimpan setelah telaah disetujui.');

            return;
        }

        $telaahExists = ResearchDocument::where('research_request_id', $this->researchRequest->id)
            ->where('document_type', 'telaah_proposal')
            ->exists();

        if ($telaahExists) {
            session()->flash('error', 'Nomor surat tidak dapat diubah karena file telaah sudah diunggah.');

            return;
        }

        try {
            $this->review->update([
                'permit_letter_no' => $this->permitLetterNo,
            ]);

            $this->review->refresh();
            $this->researchRequest->refresh();

            session()->flash('success', 'Nomor surat permohonan izin penelitian berhasil disimpan.');
        } catch (\Exception $e) {
            session()->flash('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function openUploadTelaahModal()
    {
        $this->resetValidation();

        $this->telaahFile = null;
        $this->showUploadTelaahModal = true;
    }

    public function uploadTelaah()
    {
        $this->authorize('Peneliti-Update');

        $review = ResearchReview::where('research_request_id', $this->researchRequest->id)
            ->latest('id')
            ->first();

        if (! $review || $review->status !== 'accepted') {
            $this->showUploadTelaahModal = false;
            session()->flash('error', 'File telaah hanya dapat diunggah setelah telaah disetujui.');

            return;
        }

        $this->validate([
            'telaahFile' => 'required|file|mimes:pdf|max:2048',
        ], [
            'telaahFile.required' => 'Silakan pilih file PDF telaah terlebih dahulu.',
            'telaahFile.mimes' => 'File telaah harus berformat PDF.',
            'telaahFile.max' => 'Ukuran file telaah maksimal 2 MB.',
        ]);

        try {
            DB::transaction(function () {
                $this->deleteTelaahDocumentFiles();

                $file = $this->telaahFile;
                $originalName = $file->getClientOriginalName();
                $mimeType = $file->getMimeType();
                $path = $file->store("research/telaah/{$this->researchRequest->id}", 'public');

                $document = ResearchDocument::create([
                    'research_request_id' => $this->researchRequest->id,
                    'document_type' => 'telaah_proposal',
                    'file_name' => $originalName,
                    'file_path' => $path,
                    'version' => 1,
                ]);

                ResearchDocumentVersions::create([
                    'research_document_id' => $document->id,
                    'version' => 1,
                    'original_name' => $originalName,
                    'path' => $path,
                    'mime_type' => $mimeType,
                ]);
            });

            $this->showUploadTelaahModal = false;
            $this->reset('telaahFile');
            $this->researchRequest->refresh();

            session()->flash('success', 'File telaah proposal berhasil diunggah.');
        } catch (\Exception $e) {
            session()->flash('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function deleteTelaah()
    {
        $this->authorize('Peneliti-Update');

        try {
            DB::transaction(function () {
                $this->deleteTelaahDocumentFiles();
            });

            $this->researchRequest->refresh();

            session()->flash('success', 'File telaah proposal berhasil dihapus.');
        } catch (\Exception $e) {
            session()->flash('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    private function deleteTelaahDocumentFiles(): void
    {
        $documents = ResearchDocument::with('versions')
            ->where('research_request_id', $this->researchRequest->id)
            ->where('document_type', 'telaah_proposal')
            ->get();

        foreach ($documents as $document) {
            $paths = collect([$document->file_path])
                ->merge($document->versions->pluck('path'))
                ->filter()
                ->unique();

            foreach ($paths as $path) {
                if (Storage::disk('public')->exists($path)) {
                    Storage::disk('public')->delete($path);
                }
            }

            $document->versions()->delete();
            $document->delete();
        }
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

        if ($this->nextStatus == 'ethic_review') {
            if ($this->review->status != 'accepted') {
                // session()->flash('error', 'Telaah proposal belum diselesaikan.');
                $this->dispatch('hide-status-modal');

                throw \Illuminate\Validation\ValidationException::withMessages([
                    'error' => 'Telaah proposal belum diselesaikan atau tidak disetujui.',
                ]);

                return;
            }
        }

        if ($this->nextStatus == 'active') {
            $cekPembayaran = $this->researchRequest->payments()->where('status', 'unpaid')->exists();
            if ($cekPembayaran) {
                // session()->flash('error', 'Telaah proposal belum diselesaikan.');
                $this->dispatch('hide-status-modal');

                throw \Illuminate\Validation\ValidationException::withMessages([
                    'error' => 'Masih terdapat tagihan yang belum selesai.',
                ]);

                return;
            }
        }

        if ($this->nextStatus == 'final_report') {
            $monitorings = $this->researchRequest->monitorings->values();
            $approvedMonitoring = $monitorings->whereNotNull('approved_at')->count();

            $minimumMonitoring = 3;
            $isEligible = $approvedMonitoring >= $minimumMonitoring;

            if (! $isEligible) {
                // session()->flash('error', 'Telaah proposal belum diselesaikan.');
                $this->dispatch('hide-status-modal');

                throw \Illuminate\Validation\ValidationException::withMessages([
                    'error' => 'Masih terdapat logbook yang masih belum diapprove atau memenuhi syarat minimal logbook',
                ]);

                return;
            }
        }

        if ($this->nextStatus == 'completed') {
            //Check dokument final is already uploaded
            $finalDocuments = $this->researchRequest->documents->where('type', 'final_report');
            if ($finalDocuments->isEmpty()) {
                $this->dispatch('hide-status-modal');

                throw \Illuminate\Validation\ValidationException::withMessages([
                    'error' => 'Dokumen final belum diupload.',
                ]);
                return;
            }
        }

        DB::transaction(function () {
            $oldStatus = $this->researchRequest->status;
            if ($this->nextStatus != 'revision') {
                $this->researchRequest->update([
                    'status' => $this->nextStatus,
                ]);
            }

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
                    'module' => $oldStatus,
                    'module_id' => $this->researchRequest->id,
                    'status' => 'open',
                    'created_by' => auth()->id(),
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
                    'old_status' => 'revision',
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

    // Tidak dipakai karena sudah masuk ke AdminReply
    public function closeFollowUp()
    {
        try {
            DB::transaction(function () {
                $followUp = $this->researchRequest->openFollowUp;
                $followUp->update([
                    'status' => 'closed',
                    'closed_at' => now(),
                ]);

                ResearchStatusHistory::create([
                    'research_request_id' => $this->researchRequest->id,
                    'old_status' => $this->researchRequest->status,
                    'new_status' => $this->researchRequest->status,
                    'notes' => 'Perbaikan telah diterima.',
                    'changed_by' => Auth::id(),
                ]);

                $this->researchRequest->update([
                    'status' => $this->researchRequest->status,
                ]);
            });

            // Refresh model dan buang relasi yang sebelumnya sudah di-load
            $this->researchRequest->refresh();
            $this->researchRequest->unsetRelation('openFollowUp');

            session()->flash('success', 'Follow-up berhasil ditutup.');
        } catch (\Exception $e) {

            session()->flash('error', 'Gagal menutup follow-up: ' . $e->getMessage());
        }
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

    public function openPaymentModal()
    {
        if (! $this->researchRequest->ethicLetter?->published_at) {

            session()->flash(
                'error',
                'Surat etik belum dipublikasikan.'
            );

            return;
        }

        // Cek apakah masih ada tagihan aktif
        $activePayment = $this->researchRequest
            ->payments()
            ->whereIn('status', ['unpaid', 'paid'])
            ->where('due_date', '>', now())
            ->exists();

        if ($activePayment) {

            session()->flash(
                'error',
                'Masih terdapat tagihan yang belum selesai.'
            );

            return;
        }

        $this->masterCategoryTarif = ResearchTariffCategories::where('is_active', true)->get();
        $this->listTarif = ResearchTariff::where('is_active', true)->get();

        $this->paymentNumber = 'PAY-' . strtoupper(uniqid());

        $this->resetValidation();

        $this->paymentAmount = null;
        $this->paymentDueDate = now()->addDays(2)->format('Y-m-d\TH:i');
        $this->paymentMethod = 'manual';
        $this->paymentNotes = null;
        $this->paymentLetter = null;

        $this->showPaymentModal = true;
    }

    public function updatedSelectedMasterTarif()
    {
        $this->selectedTarif = null;
        // $this->totalPayment = 0;
    }

    public function updatedSelectedTarif()
    {
        $tarif = $this->listTarif->find($this->selectedTarif);
        // $this->paymentAmount = number_format((float) $tarif->amount, 0, ',', '');
        // $this->satuanTarif = $tarif->unit;
        // $this->totalPayment = number_format((float) $tarif->amount * $this->jumlahSatuanTarif, 0, ',', '');
        if (! $tarif) {
            $this->paymentAmount = 0;
            $this->satuanTarif = null;
            $this->totalPayment = 0;

            return;
        }

        $amount = (float) $tarif->amount;
        $jumlah = (int) $this->jumlahSatuanTarif;

        $this->paymentAmount = $amount;
        $this->satuanTarif = $tarif->unit;
        $this->totalPayment = $amount * $jumlah;
    }

    public function updatedJumlahSatuanTarif()
    {
        $this->updatedSelectedTarif();
    }

    public function storePayment()
    {
        // Validasi input
        $this->validate([
            'paymentNumber' => 'required|string|max:255|unique:research_payments,payment_code',
            'selectedMasterTarif' => 'required',
            'selectedTarif' => 'required',
            'paymentAmount' => 'required|numeric|min:0',
            'jumlahSatuanTarif' => 'required|integer|min:1',
            'totalPayment' => 'required|numeric|min:5000',
            'paymentDueDate' => 'required|date|after:now',
            'paymentMethod' => 'required|in:manual,va',
            'paymentNotes' => 'nullable|string|max:500',
            'paymentLetter' => 'required|file|mimes:pdf|max:5120', // max 5MB
        ], [
            'paymentNumber.required' => 'Nomor tagihan wajib diisi.',
            'paymentNumber.max' => 'Nomor tagihan maksimal 255 karakter.',
            'paymentNumber.unique' => 'Nomor tagihan sudah digunakan.',
            'selectedMasterTarif.required' => 'Kategori tarif wajib dipilih.',
            'selectedTarif.required' => 'Tarif wajib dipilih.',
            'paymentAmount.required' => 'Nominal tagihan wajib diisi.',
            'paymentAmount.numeric' => 'Nominal tagihan harus berupa angka.',
            'paymentAmount.min' => 'Nominal tagihan tidak boleh negatif.',
            'jumlahSatuanTarif.required' => 'Jumlah satuan wajib diisi.',
            'jumlahSatuanTarif.integer' => 'Jumlah satuan harus berupa angka bulat.',
            'jumlahSatuanTarif.min' => 'Jumlah satuan minimal 1.',
            'totalPayment.required' => 'Total tagihan wajib diisi.',
            'totalPayment.numeric' => 'Total tagihan harus berupa angka.',
            'totalPayment.min' => 'Total tagihan minimal Rp 5.000.',
            'paymentDueDate.required' => 'Batas pembayaran wajib diisi.',
            'paymentDueDate.date' => 'Batas pembayaran tidak valid.',
            'paymentDueDate.after' => 'Batas pembayaran harus setelah waktu sekarang.',
            'paymentMethod.required' => 'Metode pembayaran wajib dipilih.',
            'paymentMethod.in' => 'Metode pembayaran tidak valid.',
            'paymentNotes.max' => 'Catatan maksimal 500 karakter.',
            'paymentLetter.required' => 'Surat tagihan wajib diunggah.',
            'paymentLetter.mimes' => 'Surat tagihan harus berformat PDF.',
            'paymentLetter.max' => 'Ukuran surat tagihan maksimal 5 MB.',
        ]);

        // Simpan file surat tagihan
        $letterPath = $this->paymentLetter->store('research/payments/' . $this->researchRequest->id . '/letter', 'public');

        try {
            DB::transaction(function () use ($letterPath) {

                // Buat record tagihan
                $payment = ResearchPayment::create([
                    'research_request_id' => $this->researchRequest->id,
                    'payment_code' => $this->paymentNumber,
                    'payment_method' => $this->paymentMethod,
                    'amount' => $this->totalPayment,
                    'due_date' => $this->paymentDueDate,
                    'letter_path' => $letterPath,
                    'notes' => $this->paymentNotes,
                    'status' => 'unpaid',
                    'created_by' => Auth::id(),
                ]);

                // update status
                $oldStatus = $this->researchRequest->status;

                $this->researchRequest->update([
                    'status' => 'payment',
                ]);

                // update history
                ResearchStatusHistory::create([
                    'research_request_id' => $this->researchRequest->id,
                    'old_status' => $oldStatus,
                    'new_status' => 'payment',
                    'notes' => 'Silahkan lakukan pembayaran sesuai dengan jumlah yang tercantum',
                    'changed_by' => Auth::id(),
                ]);
            });

            // Reset form setelah transaction sukses
            $this->reset([
                'paymentNumber',
                'paymentAmount',
                'paymentDueDate',
                'paymentMethod',
                'paymentNotes',
                'paymentLetter',
                'totalPayment',
                'selectedMasterTarif',
                'selectedTarif',
                'jumlahSatuanTarif',
            ]);

            $this->showPaymentModal = false;

            session()->flash('success', 'Tagihan berhasil dibuat. Surat tagihan telah diunggah.');
        } catch (\Throwable $e) {

            // log error untuk debugging
            Log::error('Gagal membuat tagihan penelitian', [
                'message' => $e->getMessage(),
                'line' => $e->getLine(),
                'file' => $e->getFile(),
            ]);

            $this->addError(
                'storePayment',
                'Terjadi kesalahan saat membuat tagihan. Silakan periksa kembali data dan coba lagi.'
            );
        }
    }

    public function downloadPaymentLetter($paymentId)
    {
        $payment = ResearchPayment::findOrFail($paymentId);

        $this->previewUrl = route(
            'research-payment-letter.preview',
            $payment->id
        );

        $this->dispatch('show-preview-modal');
    }

    public function downloadPaymentReceipt($paymentId)
    {
        $payment = ResearchPayment::findOrFail($paymentId);

        $this->previewUrl = route(
            'research-payment-receipt.preview',
            $payment->id
        );

        $this->dispatch('show-preview-modal');
    }

    public function deletePayment($paymentId)
    {
        $payment = ResearchPayment::findOrFail($paymentId);

        if ($payment->research_request_id !== $this->researchRequest->id) {
            session()->flash('error', 'Data tagihan tidak sesuai dengan penelitian ini.');

            return;
        }

        if ($payment->status !== 'unpaid' || $payment->receipt_path) {
            session()->flash(
                'error',
                'Tagihan hanya dapat dihapus jika belum ada bukti pembayaran yang diunggah.'
            );

            return;
        }

        try {
            DB::transaction(function () use ($payment) {
                if ($payment->letter_path && Storage::disk('public')->exists($payment->letter_path)) {
                    Storage::disk('public')->delete($payment->letter_path);
                }

                $oldStatus = $this->researchRequest->status;
                $paymentCode = $payment->payment_code;

                $payment->delete();

                if (
                    $oldStatus === 'payment' &&
                    ! $this->researchRequest->payments()->exists()
                ) {
                    $this->researchRequest->update([
                        'status' => 'approved',
                    ]);
                }

                ResearchStatusHistory::create([
                    'research_request_id' => $this->researchRequest->id,
                    'old_status' => $oldStatus,
                    'new_status' => $this->researchRequest->status,
                    'notes' => 'Tagihan ' . $paymentCode . ' beserta file surat tagihan dihapus.',
                    'changed_by' => Auth::id(),
                ]);
            });

            $this->researchRequest->refresh();

            session()->flash('success', 'Tagihan dan file surat tagihan berhasil dihapus.');
        } catch (\Exception $e) {
            session()->flash('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function openVerifyPaymentModal()
    {
        $this->showVerifyPaymentModal = true;
    }

    public function verifyPayment()
    {
        $this->validate([
            'verifyStatus' => 'required|in:verified,unpaid',
            'verifyNotes' => 'required_if:verifyStatus,unpaid|nullable|string|max:1000',
        ], [
            'verifyStatus.required' => 'Silakan pilih hasil verifikasi.',
            'verifyNotes.required_if' => 'Catatan wajib diisi jika pembayaran perlu diunggah ulang.',
        ]);

        $payment = $this->researchRequest->activePayment;

        if (! $payment) {
            session()->flash('error', 'Data pembayaran tidak ditemukan.');

            return;
        }

        if ($payment->status !== 'paid') {
            session()->flash('error', 'Pembayaran ini tidak dapat diverifikasi.');

            return;
        }

        DB::transaction(function () use ($payment) {

            if ($this->verifyStatus === 'verified') {

                $payment->update([
                    'status' => 'verified',
                    'verified_at' => now(),
                    'verified_by' => auth()->id(),
                    'notes' => $this->verifyNotes,
                ]);
            } else {
                // hapus file lama
                if (
                    $payment->receipt_path &&
                    Storage::disk('public')->exists($payment->receipt_path)
                ) {
                    Storage::disk('public')->delete($payment->receipt_path);
                }

                $payment->update([
                    'status' => 'unpaid',
                    'receipt_path' => null,
                    'receipt_uploaded_at' => null,
                    'verified_at' => null,
                    'verified_by' => null,
                    'notes' => $this->verifyNotes,
                ]);

                $this->researchRequest->histories()->create([
                    'old_status' => $this->researchRequest->status,
                    'new_status' => 'payment',
                    'notes' => $this->verifyNotes,
                    'changed_by' => auth()->id(),
                ]);
            }
        });

        $this->showVerifyPaymentModal = false;

        $this->reset([
            'verifyStatus',
            'verifyNotes',
        ]);

        $this->researchRequest->refresh();

        session()->flash(
            'success',
            $payment->fresh()->status === 'verified'
                ? 'Pembayaran berhasil diverifikasi.'
                : 'Peneliti diminta mengunggah ulang bukti pembayaran.'
        );
    }

    public function openUploadPermitModal()
    {
        $this->resetValidation();

        $this->permitLetter = null;
        $this->permitDate = now()->format('Y-m-d');
        $this->permitNotes = null;

        $this->showUploadPermitModal = true;
    }

    public function uploadPermitLetter()
    {
        $this->validate([
            'permitDate' => 'required|date',
            'permitLetter' => 'required|file|mimes:pdf|max:2048',
        ]);

        DB::transaction(function () {

            $directory = 'research/permit/' . $this->researchRequest->request_no;

            $path = $this->permitLetter->storeAs(
                $directory,
                'surat-izin.pdf',
                'public'
            );

            ResearchDocument::updateOrCreate(
                [
                    'research_request_id' => $this->researchRequest->id,
                    'document_type' => 'research_permit',
                ],
                [
                    'file_name' => basename($path),
                    'file_path' => $path,

                ]
            );

            // update status
            $oldStatus = $this->researchRequest->status;

            $this->researchRequest->update([
                'status' => 'active',
            ]);

            // update history
            ResearchStatusHistory::create([
                'research_request_id' => $this->researchRequest->id,
                'old_status' => $oldStatus,
                'new_status' => 'active',
                'notes' => 'Surat izin penelitian berhasil diunggah',
                'changed_by' => Auth::id(),
            ]);
        });

        $this->showUploadPermitModal = false;

        $this->reset([
            'permitLetter',
            'permitDate',
            'permitNotes',
        ]);

        $this->researchRequest->refresh();

        session()->flash('success', 'Surat izin penelitian berhasil diunggah.');
    }

    public function deletePermit()
    {
        DB::transaction(function () {
            // Delete file
            Storage::delete($this->researchRequest->researchPermit->file_path);

            $this->researchRequest->researchPermit->delete();

            // update status
            $oldStatus = $this->researchRequest->status;

            $this->researchRequest->update([
                'status' => 'payment',
            ]);

            // $this->researchRequest->activePayment->update([
            //     'status' => 'paid',
            // ]);

            // update history
            ResearchStatusHistory::create([
                'research_request_id' => $this->researchRequest->id,
                'old_status' => $oldStatus,
                'new_status' => 'payment',
                'notes' => 'Surat izin penelitian berhasil dihapus',
                'changed_by' => Auth::id(),
            ]);
        });

        $this->researchRequest->refresh();

        session()->flash('success', 'Surat izin penelitian berhasil dihapus.');
    }

    public function openFinalVerificationModal(string $action)
    {
        $this->verificationAction = $action;
        $this->verificationNotes = '';

        $this->showFinalVerificationModal = true;
    }

    public function closeFinalVerificationModal()
    {
        $this->reset([
            'showFinalVerificationModal',
            'verificationAction',
            'verificationNotes',
        ]);
    }

    public function verifyFinalSubmission()
    {
        $finalReport = $this->researchRequest->documents()
            ->where('document_type', 'final_report')
            ->exists();

        if (! $finalReport) {

            session()->flash(
                'error',
                'Laporan akhir belum diunggah.'
            );

            return;
        }

        $abstract = $this->researchRequest->documents()
            ->where('document_type', 'abstract')
            ->exists();

        if (! $abstract) {

            session()->flash(
                'error',
                'Abstrak belum diunggah.'
            );

            return;
        }

        if (! $this->researchRequest->survey) {

            session()->flash(
                'error',
                'Survei kepuasan belum diisi.'
            );

            return;
        }

        DB::transaction(function () {

            $oldStatus = $this->researchRequest->status;

            $this->researchRequest->update([
                'status' => 'completed',
                'completed_at' => now(),
            ]);

            $this->researchRequest->histories()->create([
                'old_status' => $oldStatus,
                'new_status' => 'completed',
                'notes' => $this->verificationNotes ?: 'Penelitian dinyatakan selesai.',
                'changed_by' => auth()->id(),
            ]);
        });

        $this->closeFinalVerificationModal();

        session()->flash(
            'success',
            'Penelitian berhasil diverifikasi dan dinyatakan selesai.'
        );
    }

    public function rejectFinalSubmission()
    {
        $this->validate([
            'verificationNotes' => 'required|min:10',
        ], [
            'verificationNotes.required' => 'Catatan perbaikan wajib diisi.',
            'verificationNotes.min' => 'Catatan minimal 10 karakter.',
        ]);

        DB::transaction(function () {

            // Simpan history
            $history = $this->researchRequest->histories()->create([
                'old_status' => 'final_report',
                'new_status' => 'final_report',
                'notes' => $this->verificationNotes,
                'changed_by' => auth()->id(),
            ]);

            $followUp = ResearchFollowUp::create([
                'research_request_id' => $this->researchRequest->id,
                'module' => 'final_report',
                'module_id' => $this->researchRequest->id,
                'status' => 'open',
                'created_by' => auth()->id(),
            ]);

            if ($this->verificationNotes) {

                ResearchFollowUpMessage::create([
                    'research_follow_up_id' => $followUp->id,
                    'sender' => 'admin',
                    'user_id' => auth()->id(),
                    'message' => $this->verificationNotes,
                ]);
            }
        });

        $this->closeFinalVerificationModal();

        session()->flash(
            'success',
            'Permintaan perbaikan berhasil dikirim kepada peneliti.'
        );
    }

    public function showSurvey()
    {
        $survey = ResearchSurveys::where('research_request_id', $this->researchRequest->id)->first();

        // dd($survey);

        $this->survey = ResearchSurveys::with([
            'questions.options',
            'questions.answers',
        ])->find($survey->id);

        /*
        |--------------------------------------------------------------------------
        | Load jawaban lama jika ada
        |--------------------------------------------------------------------------
        */

        foreach ($this->survey->questions as $question) {
            // dd($question->answers->first());

            if ($question->answers->count() == 0) {

                continue;
            }

            if ($question->type == 'option') {

                $this->selectedAnswers[$question->id]
                    = $question->answers->first()->research_survey_option_id;
            } else {

                $this->textAnswers[$question->id]
                    = $question->answers->first()->answer_text;
            }
        }

        $this->showSurveyModal = true;
    }

    public function completeResearch()
    {
        if ($this->researchRequest->status !== 'report_verification') {
            session()->flash(
                'error',
                'Penelitian tidak berada pada tahap verifikasi laporan sementara.'
            );

            return;
        }

        $this->validate([
            'finalLetter' => 'required|mimes:pdf|max:2048',
            'cruVerification' => 'required|mimes:pdf|max:2048',
        ]);

        DB::transaction(function () {

            $oldStatus = $this->researchRequest->status;

            /*
         * Simpan laporan sementara
         */
            $finalLetterPath = $this->finalLetter->store(
                'research/final_letter/' . $this->researchRequest->id,
                'public'
            );

            $document = $this->researchRequest->documents()->create([
                'document_type' => 'final_letter',
                'file_name' => $this->finalLetter->getClientOriginalName(),
                'file_path' => $finalLetterPath,
            ]);

            ResearchDocumentVersions::create([
                'research_document_id' => $document->id,
                'version' => 1,
                'original_name' => $this->finalLetter->getClientOriginalName(),
                'path' => $finalLetterPath,
                'mime_type' => $this->finalLetter->getMimeType()
            ]);

            /*
            * Simpan dokumen verifikasi CRU
            */
            $cruVerificationPath = $this->cruVerification->store(
                'research/cru_verification/' . $this->researchRequest->id,
                'public'
            );

            $documentCru = $this->researchRequest->documents()->create([
                'document_type' => 'cru_verification',
                'file_name' => $this->cruVerification->getClientOriginalName(),
                'file_path' => $cruVerificationPath,
            ]);

            ResearchDocumentVersions::create([
                'research_document_id' => $documentCru->id,
                'version' => 1,
                'original_name' => $this->cruVerification->getClientOriginalName(),
                'path' => $cruVerificationPath,
                'mime_type' => $this->cruVerification->getMimeType()
            ]);

            /*
         * Ubah status penelitian
         */
            $this->researchRequest->update([
                'status' => 'research_completed',
            ]);

            /*
         * Simpan history
         */
            $this->researchRequest->histories()->create([
                'old_status' => $oldStatus,
                'new_status' => 'research_completed',
                'notes' => 'Laporan sementara dan dokumen verifikasi CRU telah diverifikasi. Penelitian dinyatakan selesai di RS.',
                'changed_by' => auth()->id(),
            ]);
        });

        $this->researchRequest->refresh();

        $this->finalLetter = null;
        $this->cruVerification = null;

        //hide modal bootstarp completeResearchModal
        $this->dispatch('hide-completeResearchModal');

        session()->flash(
            'success',
            'Penelitian berhasil dinyatakan selesai di RS.'
        );
    }

    public function render()
    {
        return view('livewire.sipeneliti.research-request-show');
    }
}
