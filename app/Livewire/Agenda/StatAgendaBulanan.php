<?php

namespace App\Livewire\Agenda;

use App\Models\Agenda;
use Livewire\Component;

class StatAgendaBulanan extends Component
{
    // Properti publik untuk menampung data yang akan digunakan oleh chart.
    public $dataPoints = [];
    public $labels = [];
    public int $selectedYear;
    public $availableYears = [];

    public function mount()
    {
        $this->selectedYear = date('Y'); // Set tahun default ke tahun saat ini
        $this->availableYears = Agenda::selectRaw('YEAR(created_at) as year')
            ->distinct()
            ->orderBy('year', 'desc')
            ->pluck('year')
            ->toArray();

        // tambahkan tahun sekarang kalau belum ada
        $currentYear = date('Y');

        if (!in_array($currentYear, $this->availableYears)) {
            $this->availableYears[] = $currentYear;
        }

        // urutkan desc
        rsort($this->availableYears);

        $this->loadData();
    }

    public function loadData()
    {
        $monthlyCounts = Agenda::selectRaw('MONTH(created_at) as month, COUNT(*) as count')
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
    }

    public function render()
    {
        return view('livewire.agenda.stat-agenda-bulanan');
    }
}
