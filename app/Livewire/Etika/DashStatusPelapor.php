<?php

namespace App\Livewire\Etika;

use Illuminate\Support\Facades\DB;
use Livewire\Attributes\On;
use Livewire\Component;

class DashStatusPelapor extends Component
{
    public $selectedYear;
    public $data = [];
    public $labels = ['Korban', 'Saksi'];

    public function mount($selectedYear = null)
    {
        $this->selectedYear = $selectedYear ?? date('Y');
        $this->loadData();
    }

    #[On('yearChanged')]
    public function updateYear($year)
    {
        $this->selectedYear = $year;
        $this->loadData();
    }

    public function loadData()
    {
        $result = DB::table('pelaporan_etiks')
            ->select('status', DB::raw('COUNT(*) as total'))
            ->whereYear('created_at', $this->selectedYear)
            ->whereIn('status', ['Korban', 'Saksi'])
            ->groupBy('status')
            ->pluck('total', 'status')
            ->toArray();

        $korban = $result['Korban'] ?? 0;
        $saksi  = $result['Saksi'] ?? 0;

        $this->data = [$korban, $saksi];

        // kirim ke JS (ApexCharts)
        $this->dispatch('updateDonutChart', [
            'data' => $this->data,
            'labels' => $this->labels,
        ]);
    }

    public function render()
    {
        return view('livewire.etika.dash-status-pelapor');
    }
}
