<?php

namespace App\Livewire\Sipeneliti;

use App\Models\ResearchMonitoring;
use Livewire\Attributes\Computed;
use Livewire\Component;
use Livewire\WithPagination;

class SupervisorMonitoringManager extends Component
{
    use WithPagination;

    // Filter status
    public $filterStatus = 'all';

    public $filterName = '';

    // Properti Modal Konfirmasi/Feedback
    public $showActionModal = false;

    public $selectedMonitoringId = null;

    public $selectedMonitoring = null;

    public $actionType = ''; // 'confirmed' atau 'rejected'

    public $feedback = '';

    #[Computed()]
    public function monitorings()
    {
        // filter status jika pending berarti approved_at kosong
        return ResearchMonitoring::where('supervisor_id', auth()->id()) // Hanya ambil bimbingan milik supervisor ini
            ->when($this->filterStatus !== 'all', function ($query) {
                if ($this->filterStatus === 'pending') {
                    $query->whereNull('approved_at');
                } else {
                    $query->whereNotNull('approved_at');
                }
            })
            ->when($this->filterName !== '', function ($query) {
                $query->whereHas('researchRequest', function ($q) {
                    $q->where('researcher_name', 'like', '%'.$this->filterName.'%');
                });
            })
            ->latest()
            ->paginate(10);
    }

    // Membuka modal aksi
    public function openActionModal($id, $type)
    {
        $this->selectedMonitoring = ResearchMonitoring::find($id);

        if ($this->selectedMonitoring) {
            $this->selectedMonitoringId = $id;
            $this->actionType = $type;
            $this->feedback = $this->selectedMonitoring->approval_note ?? '';
            $this->showActionModal = true;
        }
    }

    // Menyimpan perubahan status & feedback
    public function saveAction()
    {
        $this->validate([
            'feedback' => 'nullable|string|max:1000',
        ]);

        $monitoring = ResearchMonitoring::where('supervisor_id', auth()->id())
            ->find($this->selectedMonitoringId);

        if ($monitoring) {
            $monitoring->update([
                'approved_at' => $this->actionType === 'confirmed' ? now() : null,
                'approval_note' => $this->feedback,
            ]);

            $statusText = $this->actionType === 'confirmed' ? 'dikonfirmasi' : 'ditunda';
            session()->flash('message', "Status monitoring berhasil {$statusText}.");
        }

        $this->closeActionModal();
    }

    public function closeActionModal()
    {
        $this->showActionModal = false;
        $this->reset([
            'selectedMonitoringId',
            'selectedMonitoring',
            'actionType',
            'feedback',
        ]);
        $this->resetErrorBag();
    }

    public function render()
    {
        return view('livewire.sipeneliti.supervisor-monitoring-manager');
    }
}
