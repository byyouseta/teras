<?php

namespace App\Livewire\Sipeneliti;

use App\Models\ResearchDocument;
use App\Models\ResearchDocumentVersions;
use App\Models\ResearchRequest;
use App\Models\ResearchStatusHistory;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Livewire\Component;
use Livewire\WithFileUploads;

class SubmitResearch extends Component
{
    use WithFileUploads;

    public int $step = 1;

    public int $maxStepReached = 1;

    // Security
    public string $honeypot = '';

    // Peneliti
    public string $researcher_name = '';

    public string $identity_number = '';

    public string $institution = '';

    public string $email = '';

    public string $phone = '';

    public string $address = '';

    public string $submission_type = '';

    public string $university = '';

    public string $faculty = '';

    public string $study_program = '';

    public string $nim = '';

    public string $supervisor_name = '';

    // Penelitian
    public string $title = '';

    public string $background = '';

    public string $research_category = '';

    public string $research_type = '';

    public string $research_design = '';

    public string $research_subject = '';

    public ?string $research_variable = null;

    public ?string $start_date = null;

    public ?string $end_date = null;

    public ?string $funding_source = null;

    public string $researcher_status = '';

    // Upload
    public $proposal;

    public $surat_ijin_penelitian;

    public $cv;

    public $gcp;

    // Konfirmasi
    public bool $statement_1 = false;

    public bool $statement_2 = false;

    public bool $statement_3 = false;

    public bool $success = false;

    public ?string $requestNo = null;

    public ?string $trackingUrl = null;

    public int $formStartedAt;

    public int $captchaA;

    public int $captchaB;

    public string $captchaAnswer = '';

    public function mount()
    {
        $this->formStartedAt = now()->timestamp;
        $this->generateCaptcha();
    }

    protected function rules()
    {
        return [
            'researcher_name' => 'required|min:3',
            'identity_number' => 'required|min:8',
            'email' => 'required|email',
            'phone' => 'required',
            'address' => 'required',
            'submission_type' => 'required',
            'university' => 'required_if:submission_type,clinical',
            'faculty' => 'required_if:submission_type,clinical',
            'study_program' => 'required_if:submission_type,clinical',
            'nim' => 'required_if:submission_type,clinical',
            'institution' => 'required_if:submission_type,non_clinical',

            'title' => 'required',
            'background' => 'required|max:5000',
            'research_category' => 'required',

            'research_type' => 'required',
            'research_subject' => 'required',
            'start_date' => 'required',
            'end_date' => 'required',
            'research_variable' => 'required|max:1000',
            'funding_source' => 'nullable|max:1000',

            'proposal' => 'required|mimes:pdf|max:2048',
            'surat_ijin_penelitian' => 'required|mimes:pdf|max:2048',
            'cv' => 'required|mimes:pdf|max:2048',
            'gcp' => 'nullable|mimes:pdf|max:2048',

            'statement_1' => 'accepted',
            'statement_2' => 'accepted',
            'statement_3' => 'accepted',
        ];
    }

    protected function validateCurrentStep()
    {
        match ($this->step) {
            1 => $this->validate([
                'researcher_name' => 'required',
                'identity_number' => 'required',
                'email' => 'required|email',
                'phone' => 'required',
                'institution' => 'required_if:submission_type,Non Akademisi',
                'address' => 'required',
                'submission_type' => 'required',
                'university' => 'required_if:submission_type,Akademisi',
                'faculty' => 'required_if:submission_type,Akademisi',
                'study_program' => 'required_if:submission_type,Akademisi',
                'nim' => 'required_if:submission_type,Akademisi',
            ]),

            2 => $this->validate([
                'title' => 'required',
                'background' => 'required|max:5000',
                'research_category' => 'required',
            ]),

            3 => $this->validate([
                'research_category' => 'required',
                'research_design' => 'required',
                'research_type' => 'required',
                'research_subject' => 'required',
                'research_variable' => 'required|max:1000',
                'funding_source' => 'nullable|max:1000',
                'start_date' => 'required|date',
                'end_date' => 'required|date|after_or_equal:start_date',
            ]),

            4 => $this->validate([
                'proposal' => 'required|mimes:pdf|max:2048',
                'surat_ijin_penelitian' => 'required|mimes:pdf|max:2048',
                'cv' => 'required|mimes:pdf|max:2048',
                'gcp' => 'nullable|mimes:pdf|max:2048',
            ]),

            default => null,
        };
    }

    public function generateCaptcha()
    {
        $this->captchaA = rand(1, 9);
        $this->captchaB = rand(1, 9);
    }

    protected function validateCaptcha()
    {
        if ((int) $this->captchaAnswer !== ($this->captchaA + $this->captchaB)) {

            $this->addError(
                'captchaAnswer',
                'Jawaban keamanan salah.'
            );

            $this->generateCaptcha();

            return false;
        }

        return true;
    }

    public function nextStep()
    {
        $this->validateCurrentStep();

        $this->step++;

        if ($this->step > $this->maxStepReached) {
            $this->maxStepReached = $this->step;
        }
    }

    public function goToStep($step)
    {
        // hanya boleh ke step yang sudah dilewati

        if ($step > $this->maxStepReached) {
            return;
        }

        $this->step = $step;
    }

    public function canAccessStep($step)
    {
        return $step <= $this->maxStepReached;
    }

    public function previousStep()
    {
        $this->step--;
    }

    public function submit()
    {
        if ($this->honeypot !== '') {
            abort(403);
        }

        if (
            now()->timestamp - $this->formStartedAt < 10
        ) {
            abort(403);
        }

        $this->validate();

        if (! $this->validateCaptcha()) {
            return;
        }

        DB::transaction(function () {

            $request = ResearchRequest::create([
                'request_no' => ResearchRequest::generateNumber(),

                'tracking_token' => Str::random(64),

                'researcher_name' => $this->researcher_name,
                'identity_number' => $this->identity_number,
                'institution' => $this->institution,
                'email' => $this->email,
                'phone' => $this->phone,
                'address' => $this->address,
                'submission_type' => $this->submission_type,

                'title' => $this->title,
                'background' => $this->background,

                'research_category' => $this->research_category,
                'research_type' => $this->research_type,
                'research_design' => $this->research_design,
                'research_subject' => $this->research_subject,

                'research_variable' => $this->research_variable,

                'start_date' => $this->start_date,
                'end_date' => $this->end_date,

                'funding_source' => $this->funding_source,

                'researcher_status' => $this->researcher_status,
            ]);

            if ($this->submission_type === 'clinical') {
                $request->profile()->create([
                    'nim' => $this->nim,
                    'study_program' => $this->study_program,
                    'faculty' => $this->faculty,
                    'university' => $this->university,
                    'supervisor_name' => $this->supervisor_name,
                ]);
            } elseif ($this->submission_type === 'non_clinical') {
                $request->profile()->create([
                    'institution_unit' => $this->institution,
                ]);
            }

            $documents = [
                'proposal' => $this->proposal,
                'surat_ijin_penelitian' => $this->surat_ijin_penelitian,
                'cv' => $this->cv,
                'gcp' => $this->gcp,
            ];

            foreach ($documents as $type => $file) {

                if (! $file) {
                    continue;
                }

                $path = $file->store(
                    "research/{$request->id}",
                    'public'
                );

                $document = ResearchDocument::create([
                    'research_request_id' => $request->id,
                    'document_type' => $type,
                    'file_name' => $file->getClientOriginalName(),
                    'file_path' => $path,
                ]);

                ResearchDocumentVersions::create([
                    'research_document_id' => $document->id,
                    'version' => 1,
                    'original_name' => $document->file_name,
                    'path' => $path,
                    'mime_type' => $file->getMimeType(),
                ]);
            }

            ResearchStatusHistory::create([
                'research_request_id' => $request->id,
                'old_status' => null,
                'new_status' => 'submitted',
                'notes' => 'Pengajuan penelitian dibuat.',
            ]);

            $this->requestNo = $request->request_no;
            $this->trackingUrl = $request->tracking_token;

            // Kirim pesan notification ke user untuk disimpan dengan nomor pengajuan dan tracking url
            // disini
        });

        $this->success = true;
        Session()->flash('success', 'Pengajuan penelitian berhasil disubmit. Nomor Pengajuan Anda: '.$this->requestNo);
        $this->resetForm();
    }

    public function resetForm()
    {
        $this->reset(
            'researcher_name',
            'identity_number',
            'institution',
            'email',
            'phone',
            'address',
            'title',
            'background',
            'research_category',
            'research_type',
            'research_design',
            'research_subject',
            'research_variable',
            'start_date',
            'end_date',
            'funding_source',
            'researcher_status',
            'proposal',
            'surat_ijin_penelitian',
            'cv',
            'gcp',
            'statement_1',
            'statement_2',
            'statement_3',
            'captchaAnswer',
            'success',
            'requestNo',
            'trackingUrl',
            'captchaA',
            'captchaB',
            'step',
            'submission_type',
            'nim',
            'study_program',
            'supervisor_name',
            'faculty',
            'university',
            'institution',
        );
    }

    public function render()
    {
        return view('livewire.sipeneliti.submit-research');
    }
}
