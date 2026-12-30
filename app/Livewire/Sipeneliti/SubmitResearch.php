<?php

namespace App\Livewire\Sipeneliti;

use App\Models\MasterResearchDocuments;
use App\Models\ResearchDocument;
use App\Models\ResearchDocumentVersions;
use App\Models\ResearchRegistrationVerifications;
use App\Models\ResearchRequest;
use App\Models\ResearchStatusHistory;
use App\Services\WhatsAppService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Session;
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

    public string $second_supervisor_name = '';

    // Penelitian
    public string $title = '';

    public string $background = '';

    public string $research_category = '';

    public string $research_type = '';

    public string $research_design = '';

    public string $research_design_other = '';

    public string $research_subject = '';

    public ?string $research_variable = null;

    public ?string $start_date = null;

    public ?string $end_date = null;

    public ?string $funding_source = null;

    public string $researcher_status = '';

    // Upload
    // public $proposal;

    // public $surat_ijin_penelitian;

    // public $cv;

    // public $gcp;
    public $documents = [];

    public $masterDocuments = [];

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

    public string $otp = '';

    public string $otp_method = '';

    public string $registrationToken = '';

    public int $otpAttempt = 0;

    public $otpCooldown = 0;

    public function mount()
    {
        $this->formStartedAt = now()->timestamp;
        $this->generateCaptcha();
        $this->registrationToken = (string) Str::uuid();

        $this->masterDocuments = MasterResearchDocuments::where('stage', 'submission')
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get();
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

            // 'proposal' => 'required|mimes:pdf|max:2048',
            // 'surat_ijin_penelitian' => 'required|mimes:pdf|max:2048',
            // 'cv' => 'required|mimes:pdf|max:2048',
            // 'gcp' => 'nullable|mimes:pdf|max:2048',

            'statement_1' => 'accepted',
            'statement_2' => 'accepted',
            'statement_3' => 'accepted',

            'otp' => 'required|string|size:6',
            'otp_method' => 'required|in:email,whatsapp',
            'captchaAnswer' => 'required|numeric',
        ];

        foreach ($this->masterDocuments as $document) {

            $rule = 'nullable|file|max:10240';

            if ($document->required) {
                $rule = 'required|'.$rule;
            }

            $rules['documents.'.$document->code] = $rule;
        }

        return $rules;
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
                'supervisor_name' => 'required_if:submission_type,Akademisi',
            ]),

            2 => $this->validate([
                'title' => 'required',
                'background' => 'required|max:5000',
                'research_category' => 'required',
            ]),

            3 => $this->validate([
                'research_category' => 'required',
                'research_design' => 'required',
                'research_design_other' => 'required_if:research_design,Lainnya',
                'research_type' => 'required',
                'research_subject' => 'required',
                'research_variable' => 'required|max:1000',
                'funding_source' => 'nullable|max:1000',
                'start_date' => 'required|date',
                'end_date' => 'required|date|after_or_equal:start_date',
            ]),

            4 => $this->validate(
                $this->documentRules()
            ),

            default => null,
        };
    }

    protected function documentRules()
    {
        $rules = [];

        foreach ($this->masterDocuments as $document) {

            $rule = [];

            $rule[] = $document->required ? 'required' : 'nullable';

            $rule[] = 'file';

            $rule[] = 'mimes:pdf';

            $rule[] = 'max:2048';

            $rules["documents.{$document->code}"] = implode('|', $rule);
        }

        return $rules;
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

    public function sendOtp()
    {
        $this->validate([
            'otp_method' => 'required|in:email,whatsapp',
            'email' => 'required|email',
            'phone' => 'required|string|max:30',
        ], [
            'otp_method.required' => 'Silakan pilih metode verifikasi.',
            'otp_method.in' => 'Metode verifikasi tidak valid.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'phone.required' => 'Nomor WhatsApp wajib diisi.',
        ]);

        /*
         * Generate OTP 6 digit
         */
        $otp = (string) random_int(100000, 999999);

        /*
         * Registration token harus sudah tersedia.
         *
         * Jika belum ada, buat sekali.
         */
        if (! $this->registrationToken) {
            $this->registrationToken = (string) Str::uuid();
        }

        /*
         * Simpan / update data verifikasi
         */
        $verification = ResearchRegistrationVerifications::updateOrCreate(
            [
                'registration_token' => $this->registrationToken,
            ],
            [
                'name' => $this->researcher_name,
                'email' => $this->email,
                'phone' => $this->phone,

                'channel' => $this->otp_method,

                // Jangan simpan OTP asli
                // 'otp_hash' => Hash::make($otp),

                // 'otp_expires_at' => now()->addMinutes(5),

                // 'otp_attempts' => 0,

                // Jika sebelumnya sudah pernah terverifikasi
                // lalu meminta OTP baru, reset kembali.
                'verified_at' => null,
            ]
        );

        /*
         * Kirim OTP
         */
        if ($this->otp_method === 'email') {
            try {
                Mail::raw(
                    "Kode OTP verifikasi pendaftaran penelitian Anda adalah: {$otp}\n\n"
                    ."Kode ini berlaku selama 5 menit.\n"
                    .'Jangan berikan kode ini kepada siapa pun.',
                    function ($message) {
                        $message
                            ->to($this->email)
                            ->subject('Kode OTP Verifikasi Pendaftaran Penelitian');
                    }
                );
            } catch (\Throwable $e) {

                report($e);

                Session::flash('error', 'OTP gagal dikirim. Silakan coba kembali.');

                return;
            }

            $verification->update([
                'otp_hash' => Hash::make($otp),
                'otp_sent_at' => now(),
                'otp_expires_at' => now()->addMinutes(5),
                'otp_attempts' => 0,
                'verified_at' => null,
            ]);

        } elseif ($this->otp_method === 'whatsapp') {

            $formatMessage = "Kode OTP Pendaftaran Penelitian Anda: $otp. Berlaku selama 5 menit. JANGAN PERNAH membagikan kode ini kepada orang lain dalam keadaan apa pun.";

            $kirimOtp = $this->sendWhatsapp(
                $this->phone,
                $formatMessage
            );

            if (! $kirimOtp) {
                Session::flash('error', 'OTP gagal dikirim. Silakan coba kembali.');

                return;
            } else {
                // success
                $verification->update([
                    'otp_hash' => Hash::make($otp),
                    'otp_sent_at' => now(),
                    'otp_expires_at' => now()->addMinutes(5),
                    'otp_attempts' => 0,
                    'verified_at' => null,
                ]);
            }
        }

        $this->otpCooldown = 60;

        /*
         * Jangan simpan OTP asli di property
         * setelah dikirim jika tidak diperlukan.
         */
        $otp = null;

        session()->flash(
            'success',
            'Kode OTP telah dikirim melalui '
            .($this->otp_method === 'email' ? 'email.' : 'WhatsApp.')
        );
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

        // verification otp code
        $verification = ResearchRegistrationVerifications::where('email', $this->email)
            ->orWhere('phone', $this->phone)
            ->latest()
            ->first();

        if ($verification) {
            if (! Hash::check($this->otp, $verification->otp_hash)) {
                $this->addError('otp', 'Kode OTP tidak valid.');

                return;
            }
            if ($verification->otp_expires_at < now()) {
                $this->addError('otp', 'Kode OTP sudah kadaluarsa.');

                return;
            }
            if ($verification->otp_attempts >= 3) {
                $this->addError('otp', 'Anda telah mencoba terlalu banyak kali. Silakan coba kembali nanti.');

                return;
            }
            $verification->update([
                'otp_attempts' => $verification->otp_attempts + 1,
                'verified_at' => now(),
            ]);
        }

        try {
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

                    'title' => $this->title,
                    'background' => $this->background,
                    'submission_type' => $this->submission_type,

                    'research_category' => $this->research_category,
                    'research_type' => $this->research_type,
                    'research_design' => $this->research_design,
                    'research_design_other' => $this->research_design_other,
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
                        'second_supervisor_name' => $this->second_supervisor_name == '' ? null : $this->second_supervisor_name,
                    ]);
                } elseif ($this->submission_type === 'non_clinical') {
                    $request->profile()->create([
                        'institution_unit' => $this->institution,
                    ]);
                }

                foreach ($this->documents as $code => $file) {
                    if (! isset($this->documents[$code])) {
                        continue;
                    }

                    $file = $file;

                    $path = $file->store("research/submitted/{$request->id}", 'public');

                    $document = ResearchDocument::create([

                        'research_request_id' => $request->id,

                        'document_type' => $code,

                        'file_name' => $file->getClientOriginalName(),

                        'file_path' => $path,

                    ]);

                    ResearchDocumentVersions::create([

                        'research_document_id' => $document->id,

                        'version' => 1,

                        'original_name' => $file->getClientOriginalName(),

                        'path' => $path,

                        'mime_type' => $file->getMimeType(),

                    ]);

                }

                ResearchStatusHistory::create([
                    'research_request_id' => $request->id,
                    'old_status' => 'draft',
                    'new_status' => 'submitted',
                    'notes' => 'Pengajuan penelitian dibuat.',
                ]);

                $this->requestNo = $request->request_no;
                $this->trackingUrl = $request->tracking_token;

                // Kirim pesan notification ke user untuk disimpan dengan nomor pengajuan dan tracking url
                // disini
                if ($this->otp_method === 'email') {
                    try {
                        Mail::raw(
                            "Pengajuan penelitian Anda telah berhasil disubmit. Nomor Pengajuan Anda: {$this->requestNo}. Tracking URL: {$this->trackingUrl}. \n\nSilakan simpan nomor pengajuan dan tracking URL ini untuk referensi Anda.",
                            function ($message) {
                                $message
                                    ->to($this->email)
                                    ->subject('Pengajuan Penelitian Berhasil');
                            }
                        );
                    } catch (\Throwable $e) {

                        report($e);

                        Session::flash('error', 'Pengajuan penelitian berhasil disubmit, namun terjadi kesalahan saat mengirimkan notifikasi email. Silakan hubungi administrator.');

                        return;
                    }

                } elseif ($this->otp_method === 'whatsapp') {

                    $formatMessage = "Pengajuan penelitian Anda telah berhasil disubmit. Nomor Pengajuan Anda: {$this->requestNo}. Tracking URL: {$this->trackingUrl}. \n\nSilakan simpan nomor pengajuan dan tracking URL ini untuk referensi Anda.";

                    $kirimOtp = $this->sendWhatsapp(
                        $this->phone,
                        $formatMessage
                    );

                    if (! $kirimOtp) {
                        Session::flash('error', 'Pengajuan penelitian berhasil disubmit, namun terjadi kesalahan saat mengirimkan notifikasi whatsapp. Silakan hubungi administrator.');

                        return;
                    }
                }
            });

            // Send Email Notification to operator
            try {
                Mail::raw(
                    "Pengajuan penelitian baru telah masuk. Nomor Pengajuan: {$this->requestNo}. Silakan cek aplikasi untuk detail lebih lanjut.",
                    function ($message) {
                        $message
                            ->to(config('services.sipeneliti.email_operator'))
                            ->subject('Pengajuan Penelitian Baru');
                    }
                );
            } catch (\Throwable $e) {
                report($e);
            }

            $this->success = true;
            Session()->flash('success', 'Pengajuan penelitian berhasil disubmit. Nomor Pengajuan Anda: '.$this->requestNo);
            $this->resetForm();
        } catch (\Exception $e) {
            Session::flash('error', 'Terjadi kesalahan saat memproses pengajuan penelitian. Silakan coba lagi nanti.');

            return;
        }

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
            'research_design_other',
            'research_subject',
            'research_variable',
            'start_date',
            'end_date',
            'funding_source',
            'researcher_status',
            'documents',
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
            'otp',
            'registrationToken',
        );
    }

    public function sendWhatsapp($phone, $message)
    {
        // Implementasi kirim OTP via WhatsApp
        // $formatMessage = "Kode OTP Pendaftaran Penelitian Anda: $otp. Berlaku selama 5 menit. JANGAN PERNAH membagikan kode ini kepada orang lain dalam keadaan apa pun.";

        $whatsapp = app(WhatsAppService::class);

        $result = $whatsapp->send($phone, $message);

        $responseBody = json_decode($result->getContent());

        if (! $responseBody->success) {
            return false;
        } else {
            return true;
        }
    }

    public function render()
    {
        return view('livewire.sipeneliti.submit-research');
    }
}
