<?php

namespace App\Livewire\Etika;

use App\Models\PelaporanEtik;
use Livewire\Component;

class Dashboard extends Component
{
    public $dataPoints = [];
    public $labels = [];
    public int $selectedYear;
    public $availableYears = [];

    public function mount()
    {
        $this->selectedYear = date('Y'); // Set tahun default ke tahun saat ini
        $this->availableYears = PelaporanEtik::selectRaw('YEAR(created_at) as year')
            ->distinct()
            ->orderBy('year', 'desc')
            ->pluck('year')
            ->toArray();

        $startYear = 2025;
        $currentYear = date('Y');

        $this->availableYears = range($startYear, $currentYear);

        // urutkan desc
        rsort($this->availableYears);

        $this->loadData();
    }

    public function loadData()
    {
        $monthlyCounts = PelaporanEtik::selectRaw('MONTH(created_at) as month, COUNT(*) as count')
            ->whereYear('created_at', $this->selectedYear)
            ->groupBy('month')
            ->pluck('count', 'month')
            ->toArray();

        $this->dataPoints = [];
        for ($i = 1; $i <= 12; $i++) {
            $this->dataPoints[] = $monthlyCounts[$i] ?? 0;
        }

        // Data Kategori (nilai-nilai X atau Label)
        $this->labels = [
            'Januari',
            'Februari',
            'Maret',
            'April',
            'Mei',
            'Juni',
            'Juli',
            'Agustus',
            'September',
            'Oktober',
            'November',
            'Desember'
        ];

        $this->dispatch('updateChart', data: $this->dataPoints, labels: $this->labels);
    }

    public function updatedSelectedYear()
    {
        $this->loadData();
        $this->dispatch('yearChanged', year: $this->selectedYear);
    }

    public function render()
    {
        return view('livewire.etika.dashboard');
    }
}
