<?php

namespace App\Livewire\Sipeneliti;

use App\Models\MasterResearchDocuments;
use App\Models\MasterSurveyQuestions;
use App\Models\ResearchAttachments;
use App\Models\ResearchDocument;
use App\Models\ResearchDocumentVersions;
use App\Models\ResearchFollowUpMessage;
use App\Models\ResearchMonitoring;
use App\Models\ResearchPayment;
use App\Models\ResearchRequest;
use App\Models\ResearchStatusHistory;
use App\Models\ResearchSurveyAnswers;
use App\Models\ResearchSurveys;
use App\Models\User;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Computed;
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

    public $requiredDocuments = [];

    public $documents = [];

    public $showUploadReceiptModal = false;

    public $receiptFile;

    public $showMonitoringModal = false;

    public $activityDate;

    public $activityTitle;

    public $activityResult;

    public $supervisors = [];

    public $supervisorSearch = '';

    public $showSupervisorList = false;

    public $selectedSupervisorId = null;

    public $selectedSupervisor = null;

    public bool $showFinalReportModal = false;

    public bool $showTemporaryReportModal = false;

    public $temporaryReport;

    public $finalReportFile;

    public $abstractFile;

    public $survey;

    public bool $showSurveyModal = false;

    public array $selectedAnswers = [];

    public array $textAnswers = [];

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

        $status = null;

        if ($this->research) {
            if ($this->research->status == 'ethic_review') {
                $status = 'ethical_review';
            } elseif ($this->research->status == 'final_report') {
                $status = 'final_report';
            } elseif ($this->research->status == 'submitted' || $this->research->status == 'verification' || $this->research->status == 'revision') {
                $status = 'submission';
            }

            $this->requiredDocuments = MasterResearchDocuments::where('is_active', true)
                ->orderBy('sort_order')
                ->get();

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
            'attachments.*' => 'mimes:pdf,jpg,jpeg,png|max:2056',
            'attachmentTypes.*' => 'nullable|string',
        ]);

        $simpan = DB::transaction(function () {
            $followUp = $this->research->openFollowUp;

            if (! $followUp) {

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

            ResearchStatusHistory::create([
                'research_request_id' => $followUp->research_request_id,
                'old_status' => 'revision',
                'new_status' => $followUp->module,
                'notes' => 'Tindak lanjut dikirim',
            ]);

            ResearchRequest::where('id', '=', $followUp->research_request_id)->update([
                'status' => $followUp->module,
            ]);

            $this->message = '';
            $this->attachments = [];

            $this->research->refresh();

            session()->flash(
                'success',
                'Tindak lanjut berhasil dikirim.'
            );
        });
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

    public function previewDocument($id)
    {
        //verifikasi untuk document finalLetter jika belum isi survei maka tidak bisa buka
        $check = ResearchDocument::findOrFail($id);
        if ($check->document_type === 'final_letter' && $check->researchRequest->survey?->status == 'pending') {
            session()->flash('error', 'Anda belum mengisi survey. Silahkan isi survey terlebih dahulu.');
            return;
        }

        if ($check->latestVersion) {
            $this->previewUrl =
                route(
                    'peneliti.document-version.preview',
                    Crypt::encryptString($check->latestVersion->id)
                );
        } else {
            $this->previewUrl =
                route(
                    'research-document.preview',
                    $check->id
                );
        }

        $this->dispatch('show-preview-modal');
    }

    protected function documentRules(string $stage): array
    {
        $rules = [];

        $documents = $this->requiredDocuments;

        foreach ($documents as $document) {
            if ($document->stage !== $stage) {
                continue;
            }
            $rules["documents.{$document->code}"] = implode('|', [
                $document->required ? 'required' : 'nullable',
                'file',
                'mimes:pdf',
                'max:2048',
            ]);
        }

        return $rules;
    }

    public function submitEthicDocuments()
    {
        $this->validate(
            $this->documentRules('ethical_review')
        );

        DB::transaction(function () {

            foreach ($this->requiredDocuments as $master) {

                if (! isset($this->documents[$master->code])) {
                    continue;
                }

                $file = $this->documents[$master->code];

                $path = $file->store(
                    "research/ethical-review/{$this->research->id}",
                    'public'
                );

                $document = ResearchDocument::firstOrCreate(
                    [
                        'research_request_id' => $this->research->id,
                        'document_type' => $master->code,
                    ],

                    [
                        'file_name' => $file->getClientOriginalName(),
                        'file_path' => $path,
                    ]
                );

                $version = ($document->versions()->max('version') ?? 0) + 1;

                $document->update([
                    'file_name' => $file->getClientOriginalName(),
                    'file_path' => $path,
                ]);

                ResearchDocumentVersions::create([
                    'research_document_id' => $document->id,
                    'version' => $version,
                    'original_name' => $file->getClientOriginalName(),
                    'path' => $path,
                    'mime_type' => $file->getMimeType(),
                ]);

                $this->research->update([
                    'ethic_submitted_at' => now(),
                ]);

                $this->research->refresh();
            }
        });

        $this->reset('documents');

        $this->research->refresh();

        session()->flash(
            'success',
            'Dokumen berhasil dikirim.'
        );
    }

    public function openUploadReceiptModal()
    {
        if (! $this->research->activePayment) {
            return;
        }

        if (
            $this->research->activePayment->status != 'unpaid' ||
            $this->research->activePayment->is_expired
        ) {
            return;
        }

        $this->resetValidation();

        $this->receiptFile = null;

        $this->showUploadReceiptModal = true;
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

    public function uploadReceipt()
    {
        $this->validate([
            'receiptFile' => 'required|file|mimes:pdf,jpg,jpeg,png|max:2048',
        ], [
            'receiptFile.required' => 'Silakan pilih file bukti pembayaran.',
            'receiptFile.mimes' => 'Format file harus PDF, JPG,JPEG, atau PNG.',
            'receiptFile.max' => 'Ukuran maksimal file 2 MB.',
        ]);

        $payment = $this->research->activePayment;

        if (! $payment) {
            session()->flash('error', 'Tagihan tidak ditemukan.');

            return;
        }

        if ($payment->is_expired) {
            session()->flash('error', 'Tagihan telah kedaluwarsa.');

            return;
        }

        if ($payment->status != 'unpaid') {
            session()->flash('error', 'Bukti pembayaran sudah pernah diunggah.');

            return;
        }

        DB::transaction(function () use ($payment) {

            $directory = 'research/payments/' . $payment->id . '/receipt';

            // unique filename
            $namaFile = now()->format('Ymd') . '_' . uniqid() . '.' . $this->receiptFile->getClientOriginalExtension();

            // simpan di public path
            $path = $this->receiptFile->storeAs(
                $directory,
                $namaFile,
                'public'
            );

            $payment->update([
                'receipt_path' => $path,
                'receipt_uploaded_at' => now(),
                'status' => 'paid',
            ]);
        });

        $this->showUploadReceiptModal = false;

        $this->receiptFile = null;

        $this->research->refresh();

        session()->flash(
            'success',
            'Bukti pembayaran berhasil diunggah dan sedang menunggu verifikasi.'
        );
    }

    #[Computed]
    public function supervisorResults()
    {
        // Cegah query berjalan jika pencarian masih kosong (opsional tapi disarankan)
        if (strlen($this->supervisorSearch) < 2) {
            return collect();
        }

        return User::where('name', 'like', "%{$this->supervisorSearch}%")
            ->limit(10)
            ->get();
    }

    #[Computed]
    public function monitorings()
    {
        return ResearchMonitoring::with('supervisor')
            ->where('research_request_id', $this->research->id)
            ->latest()
            ->paginate(10);
    }

    public function confirmTemporaryReport()
    {
        // Pastikan ada monitoring
        if ($this->research->monitorings()->count() === 0) {
            session()->flash(
                'error',
                'Belum ada data monitoring penelitian.'
            );

            return;
        }

        // Pastikan seluruh monitoring telah diverifikasi
        $waitingApproval = $this->research->monitorings()
            ->whereNull('approved_at')
            ->count();

        if ($waitingApproval > 0) {
            session()->flash(
                'error',
                "Masih terdapat {$waitingApproval} monitoring yang belum diverifikasi mentor."
            );

            return;
        }

        $this->showTemporaryReportModal = true;
    }

    public function submitTemporaryReport()
    {
        // Pastikan ada monitoring
        if ($this->research->monitorings()->count() === 0) {
            session()->flash(
                'error',
                'Belum ada data monitoring penelitian.'
            );

            return;
        }

        // Pastikan seluruh monitoring telah diverifikasi
        $waitingApproval = $this->research->monitorings()
            ->whereNull('approved_at')
            ->count();

        if ($waitingApproval > 0) {
            session()->flash(
                'error',
                "Masih terdapat {$waitingApproval} monitoring yang belum diverifikasi mentor."
            );

            return;
        }

        $this->validate([
            'temporaryReport' => ['required', 'mimes:pdf', 'max:2048'],
        ]);

        DB::transaction(function () {

            $oldStatus = $this->research->status;

            $path = $this->temporaryReport->store(
                'research/temporary-reports/' . $this->research->id,
                'public'
            );

            // Simpan file laporan sementara
            $this->research->update([
                'status' => 'report_submitted',
            ]);

            // Simpan history
            $this->research->histories()->create([
                'old_status' => $oldStatus,
                'new_status' => 'report_submitted',
                'notes' => 'Peneliti mengunggah laporan sementara untuk diverifikasi.',
            ]);

            $temporaryReportPath = $this->temporaryReport->store(
                'research/temporary-report/' . $this->research->id,
                'public'
            );

            ResearchDocument::updateOrCreate(

                [
                    'research_request_id' => $this->research->id,
                    'document_type' => 'temporary_report',
                ],

                [
                    'file_name' => $this->temporaryReport->getClientOriginalName(),
                    'file_path' => $temporaryReportPath,
                ]

            );

            ResearchDocumentVersions::create([
                'research_document_id' => ResearchDocument::where('research_request_id', $this->research->id)->where('document_type', 'temporary_report')->first()->id,
                'version' => 1,
                'original_name' => $this->temporaryReport->getClientOriginalName(),
                'path' => $temporaryReportPath,
                'mime_type' => $this->temporaryReport->getMimeType(),
            ]);
        });

        $this->temporaryReport = null;

        $this->showTemporaryReportModal = false;

        $this->research->refresh();

        session()->flash(
            'success',
            'Laporan sementara berhasil dikirim dan menunggu verifikasi.'
        );
    }

    public function submitDataCollectionCompletion()
    {
        // Pastikan ada monitoring
        if ($this->research->monitorings()->count() === 0) {
            session()->flash(
                'error',
                'Belum ada data monitoring penelitian.'
            );

            return;
        }

        // Pastikan seluruh monitoring telah diverifikasi
        $waitingApproval = $this->research->monitorings()
            ->whereNull('approved_at')
            ->count();

        if ($waitingApproval > 0) {
            session()->flash(
                'error',
                "Masih terdapat {$waitingApproval} monitoring yang belum diverifikasi mentor."
            );

            return;
        }

        DB::transaction(function () {

            $oldStatus = $this->research->status;

            $this->research->update([
                'status' => 'final_report',
            ]);

            $this->research->histories()->create([
                'old_status' => $oldStatus,
                'new_status' => 'final_report',
                'notes' => 'Peneliti mengajukan penyelesaian pengambilan data. Menunggu unggah laporan akhir.',
            ]);
        });

        session()->flash(
            'success',
            'Pengajuan penyelesaian pengambilan data berhasil dikirim.'
        );

        $this->research->refresh();
    }

    public function selectSupervisor($id)
    {
        // Cari data mentor berdasarkan ID
        $user = User::find($id);

        if ($user) {
            $this->selectedSupervisorId = $user->id;
            $this->selectedSupervisor = $user;

            // Masukkan nama ke input search & tutup dropdown list
            $this->supervisorSearch = $user->name;
            $this->showSupervisorList = false;
        }
    }

    // Method untuk menghapus pilihan jika pengguna ingin mengganti mentor
    public function clearSelection()
    {
        $this->selectedSupervisorId = null;
        $this->selectedSupervisor = null;
        $this->supervisorSearch = '';
    }

    public function closeModalMonitoring()
    {
        // Tutup modal
        $this->showMonitoringModal = false;

        // Reset properti pencarian & pilihan mentor (dan properti form lainnya)
        $this->reset([
            'supervisorSearch',
            'selectedSupervisorId',
            'selectedSupervisor',
            'showSupervisorList',
            // tambahkan properti form lain di sini jika ada, misal: 'catatan', 'tanggal'
        ]);

        // Opsional: bersihkan pesan error validasi jika ada
        $this->resetErrorBag();
    }

    public function saveMonitoring()
    {
        // Validasi data
        $this->validate([
            'selectedSupervisorId' => 'required|exists:users,id',
            'activityTitle' => 'required|string|max:255',
            'activityDate' => 'required|date',
            'activityResult' => 'required|string|max:1000',
        ]);


        // Simpan data monitoring
        $monitoring = ResearchMonitoring::create([
            'research_request_id' => $this->research->id,
            'supervisor_id' => $this->selectedSupervisorId,
            'activity_title' => $this->activityTitle,
            'activity_date' => $this->activityDate,
            'result' => $this->activityResult,
        ]);

        // Reset form
        $this->reset([
            'selectedSupervisorId',
            'supervisorSearch',
            'activityTitle',
            'activityDate',
            'activityResult',
        ]);

        // Tutup modal
        $this->showMonitoringModal = false;

        // Refresh data
        $this->research->refresh();

        session()->flash('success', 'Monitoring berhasil ditambahkan.');
    }

    // Logic Hapus Data Monitoring
    public function deleteMonitoring($id)
    {
        $monitoring = ResearchMonitoring::find($id);

        if ($monitoring) {
            // Keamanan Tambahan: Pastikan statusnya masih 'pending'
            if ($monitoring->approved_at === null) {
                $monitoring->delete();
                session()->flash('message', 'Data monitoring berhasil dihapus.');
            } else {
                session()->flash('error', 'Data tidak dapat dihapus karena sudah dikonfirmasi.');
            }
        }
    }

    public function uploadFinalDocuments()
    {
        $this->validate([
            'finalReportFile' => 'required|mimes:pdf|max:10240',
            'abstractFile' => 'required|mimes:pdf|max:2048',
        ]);

        DB::transaction(function () {
            /*
            |--------------------------------------------------------------------------
            | Upload Abstract
            |--------------------------------------------------------------------------
            */

            $abstractPath = $this->abstractFile->store(
                'research/abstract/' . $this->research->id,
                'public'
            );

            ResearchDocument::updateOrCreate(

                [
                    'research_request_id' => $this->research->id,
                    'document_type' => 'abstract',
                ],

                [
                    'file_name' => $this->abstractFile->getClientOriginalName(),
                    'file_path' => $abstractPath,
                ]

            );

            ResearchDocumentVersions::create([
                'research_document_id' => ResearchDocument::where('research_request_id', $this->research->id)->where('document_type', 'abstract')->first()->id,
                'version' => 1,
                'original_name' => $this->abstractFile->getClientOriginalName(),
                'path' => $abstractPath,
                'mime_type' => $this->abstractFile->getMimeType(),
            ]);

            /*
            |--------------------------------------------------------------------------
            | Upload Laporan Akhir
            |--------------------------------------------------------------------------
            */

            $finalPath = $this->finalReportFile->store(
                'research/final-report/' . $this->research->id,
                'public'
            );

            ResearchDocument::updateOrCreate(

                [
                    'research_request_id' => $this->research->id,
                    'document_type' => 'final_report',
                ],

                [
                    'file_name' => $this->finalReportFile->getClientOriginalName(),
                    'file_path' => $finalPath,
                ]

            );

            ResearchDocumentVersions::create([
                'research_document_id' => ResearchDocument::where('research_request_id', $this->research->id)->where('document_type', 'final_report')->first()->id,
                'version' => 1,
                'original_name' => $this->finalReportFile->getClientOriginalName(),
                'path' => $finalPath,
                'mime_type' => $this->finalReportFile->getMimeType(),
            ]);
        });

        $this->reset([
            'finalReportFile',
            'abstractFile',
            'showFinalReportModal',
        ]);

        $this->research->refresh();

        session()->flash(
            'success',
            'Laporan akhir dan abstrak berhasil diunggah.'
        );
    }

    public function openSurveyModal()
    {
        $survey = ResearchSurveys::firstOrCreate(
            [
                'research_request_id' => $this->research->id,
            ],
            [
                'status' => 'pending',
            ]
        );

        /*
        |--------------------------------------------------------------------------
        | Copy Master Survey hanya sekali
        |--------------------------------------------------------------------------
        */

        if ($survey->questions()->count() == 0) {

            $masters = MasterSurveyQuestions::with('options')
                ->where('active', true)
                ->orderBy('order_no')
                ->get();

            foreach ($masters as $masterQuestion) {

                $question = $survey->questions()->create([
                    'order_no' => $masterQuestion->order_no,
                    'question' => $masterQuestion->question,
                    'type' => $masterQuestion->type,
                    'required' => $masterQuestion->required,
                ]);

                foreach ($masterQuestion->options as $masterOption) {

                    $question->options()->create([
                        'order_no' => $masterOption->order_no,
                        'answer' => $masterOption->answer,
                        'score' => $masterOption->score,
                    ]);
                }
            }
        }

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

    public function submitSurvey()
    {
        // lakukan validasi isian
        $rules = [];
        $messages = [];

        foreach ($this->survey->questions as $question) {

            if ($question->type === 'option') {
                $rules["selectedAnswers.{$question->id}"] = 'required';
                $messages["selectedAnswers.{$question->id}.required"] =
                    "Pertanyaan nomor {$question->order_no} wajib diisi.";
            } else {
                $rules["textAnswers.{$question->id}"] = 'required|string';
                $messages["textAnswers.{$question->id}.required"] =
                    "Pertanyaan nomor {$question->order_no} wajib diisi.";
            }
        }

        $this->validate($rules, $messages);

        DB::transaction(function () {
            foreach ($this->survey->questions as $question) {
                if ($question->type == 'option') {
                    $option = $question->options()
                        ->find($this->selectedAnswers[$question->id] ?? null);

                    if (! $option) {
                        continue;
                    }

                    ResearchSurveyAnswers::updateOrCreate(
                        [
                            'research_survey_question_id' => $question->id,
                        ],
                        [
                            'research_survey_option_id' => $option->id,
                            'answer_text' => null,
                            'score' => $option->score,
                        ]
                    );
                } else {
                    ResearchSurveyAnswers::updateOrCreate(
                        [
                            'research_survey_question_id' => $question->id,
                        ],
                        [
                            'research_survey_option_id' => null,
                            'answer_text' => $this->textAnswers[$question->id] ?? null,
                            'score' => null,
                        ]
                    );
                }
            }

            $this->survey->update([
                'status' => 'submitted',
                'submitted_at' => now(),
            ]);

            $oldStatus = $this->research->status;

            // Simpan history
            $this->research->histories()->create([
                'old_status' => $oldStatus,
                'new_status' => 'final_report',
                'notes' => 'Survey berhasil disimpan',
            ]);

            $this->research->update([
                'status' => 'final_report',
            ]);
        });

        $this->showSurveyModal = false;
        $this->reset(['selectedAnswers', 'textAnswers']);

        session()->flash(
            'success',
            'Terima kasih, survei berhasil dikirim.'
        );

        $this->research->refresh();
    }

    public function render()
    {
        return view(
            'livewire.sipeneliti.tracking-research'
        );
    }
}
