<?php

namespace App\Livewire\Sipeneliti;

use App\Models\ResearchRequest;
use App\Services\WhatsAppService;
use Illuminate\Support\Facades\Mail;
use Livewire\Attributes\Computed;
use Livewire\Component;
use Livewire\WithPagination;

class ResearchRequestIndex extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public string $search = '';

    public string $status = '';

    public int $perPage = 10;

    public $showTrackingModal = false;

    public $trackingRequestId;

    public $trackingChannel = 'email';

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function updatedStatus()
    {
        $this->resetPage();
    }

    public function updatedPerPage()
    {
        $this->resetPage();
    }

    #[Computed]
    public function researches()
    {
        return ResearchRequest::query()
            ->when($this->search, function ($query) {
                $query->where(function ($q) {
                    $q->where('request_no', 'like', "%{$this->search}%")
                        ->orWhere('title', 'like', "%{$this->search}%")
                        ->orWhere('researcher_name', 'like', "%{$this->search}%");
                });
            })
            ->when($this->status, function ($query) {
                $query->where('status', $this->status);
            })
            ->latest()
            ->paginate($this->perPage);
    }

    public function openTrackingModal($id)
    {
        $this->trackingRequestId = $id;

        $research = ResearchRequest::findOrFail($id);

        /*
         * Default pilih email.
         * Kalau email tidak tersedia tetapi phone tersedia,
         * otomatis pilih WhatsApp.
         */
        if (! $research->email && $research->phone) {
            $this->trackingChannel = 'whatsapp';
        } else {
            $this->trackingChannel = 'email';
        }

        $this->showTrackingModal = true;
    }

    public function sendTrackingUrl()
    {
        $this->validate([
            'trackingChannel' => 'required|in:email,whatsapp',
        ]);

        $research = ResearchRequest::findOrFail(
            $this->trackingRequestId
        );

        if (
            $this->trackingChannel === 'email'
            && ! $research->email
        ) {
            $this->addError(
                'trackingChannel',
                'Email peneliti tidak tersedia.'
            );

            return;
        }

        if (
            $this->trackingChannel === 'whatsapp'
            && ! $research->phone
        ) {
            $this->addError(
                'trackingChannel',
                'Nomor WhatsApp peneliti tidak tersedia.'
            );

            return;
        }

        $trackingUrl = route('peneliti.tracking');

        $message = "Halo {$research->researcher_name},\n\n"
            .'Anda dapat memantau perkembangan penelitian '
            ."melalui halaman tracking penelitian.\n\n"
            ."Nomor Penelitian:\n"
            ."{$research->request_no}\n\n"
            ."Kode Tracking:\n"
            ."{$research->tracking_token}\n\n"
            ."Link Tracking:\n"
            ."{$trackingUrl}\n\n"
            .'Silakan simpan Nomor Penelitian tersebut '
            .'untuk digunakan saat melakukan tracking.';

        try {

            if ($this->trackingChannel === 'email') {

                Mail::raw(
                    $message,
                    function ($mail) use ($research) {
                        $mail
                            ->to($research->email)
                            ->subject(
                                'Informasi Tracking Penelitian - '
                                .$research->request_no
                            );
                    }
                );

            } else {

                $result = app(WhatsAppService::class)->send(
                    $research->phone,
                    $message
                );

                $responseBody = json_decode($result->getContent());

                if (! $responseBody->success) {
                    throw new \Exception('WhatsApp gateway gagal mengirim pesan.');
                }
            }

        } catch (\Throwable $e) {

            report($e);

            $this->addError(
                'trackingChannel',
                'Tracking URL gagal dikirim. Silakan coba kembali.'
            );

            return;
        }

        $this->showTrackingModal = false;

        session()->flash(
            'success',
            'Informasi tracking berhasil dikirim melalui '
            .($this->trackingChannel === 'email'
                ? 'email.'
                : 'WhatsApp.')
        );
    }

    public function render()
    {
        return view('livewire.sipeneliti.research-request-index');
    }
}
