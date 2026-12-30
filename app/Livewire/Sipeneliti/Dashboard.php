<?php

namespace App\Livewire\Sipeneliti;

use App\Models\ResearchPayment;
use App\Models\ResearchRequest;
use Livewire\Component;

class Dashboard extends Component
{
    // public $totalResearchers = 0;

    // public $approvedResearchers = 0;

    // public $processingResearchers = 0;

    // public $totalRevenue = 0;

    // public $clinicalResearch = 0;

    // public $nonClinicalResearch = 0;

    // public $monthlyResearch = [];

    // public $statusResearch = [];

    // public function mount()
    // {
    //     $this->loadDashboard();
    // }

    // public function loadDashboard()
    // {
    //     /*
    //     |--------------------------------------------------------------------------
    //     | Total peneliti yang diusulkan
    //     |--------------------------------------------------------------------------
    //     |
    //     | Asumsi 1 ResearchRequest = 1 peneliti/penelitian.
    //     |
    //     */

    //     $this->totalResearchers = ResearchRequest::count();

    //     /*
    //     |--------------------------------------------------------------------------
    //     | Peneliti yang disetujui
    //     |--------------------------------------------------------------------------
    //     */

    //     $statusApprove = ['approved', 'verification', 'ethic_review', 'payment', 'active', 'final_report', 'complete'];

    //     $this->approvedResearchers = ResearchRequest::whereIn('status', $statusApprove)->count();

    //     /*
    //     |--------------------------------------------------------------------------
    //     | Peneliti yang sedang berproses
    //     |--------------------------------------------------------------------------
    //     |
    //     | Sesuaikan dengan status yang Anda gunakan.
    //     |
    //     */

    //     $statusProcessing = ['submitted', 'verification', 'ethic_review', 'payment', 'active', 'final_report'];
    //     $this->processingResearchers = ResearchRequest::whereIn('status', $statusProcessing)->count();

    //     /*
    //     |--------------------------------------------------------------------------
    //     | Pendapatan penelitian
    //     |--------------------------------------------------------------------------
    //     |
    //     | Sesuaikan field pembayaran Anda.
    //     |
    //     */

    //     $this->totalRevenue = ResearchPayment::where('status', 'verified')->sum('amount');

    //     /*
    //     |--------------------------------------------------------------------------
    //     | Klinis dan Non Klinis
    //     |--------------------------------------------------------------------------
    //     | Klinis dan Non Klinis
    //     |--------------------------------------------------------------------------
    //     |
    //     | Misalnya field:
    //     | research_type = clinical / non_clinical
    //     |
    //     */

    //     $this->clinicalResearch = ResearchRequest::where('submission_type', '=', 'clinical')->count();

    //     $this->nonClinicalResearch = ResearchRequest::where('submission_type', '=', 'non_clinical')->count();

    //     /*
    //     |--------------------------------------------------------------------------
    //     | Trend penelitian per bulan
    //     |--------------------------------------------------------------------------
    //     */

    //     $this->monthlyResearch = ResearchRequest::query()
    //         ->selectRaw('MONTH(created_at) as month')
    //         ->selectRaw('COUNT(*) as total')
    //         ->whereYear('created_at', now()->year)
    //         ->groupByRaw('MONTH(created_at)')
    //         ->orderByRaw('MONTH(created_at)')
    //         ->get()
    //         ->keyBy('month')
    //         ->toArray();

    //     /*
    //     |--------------------------------------------------------------------------
    //     | Distribusi status
    //     |--------------------------------------------------------------------------
    //     */

    //     $this->statusResearch = ResearchRequest::query()
    //         ->select('status')
    //         ->selectRaw('COUNT(*) as total')
    //         ->groupBy('status')
    //         ->pluck('total', 'status')
    //         ->toArray();
    // }

    public $selectedYear;

    public $availableYears = [];

    public $totalResearchers = 0;
    public $approvedResearchers = 0;
    public $processingResearchers = 0;
    public $totalRevenue = 0;

    public $clinicalResearch = 0;
    public $nonClinicalResearch = 0;

    public $monthlyData = [];
    public $monthlyLabels = [];

    public $statusData = [];
    public $statusLabels = [];

    public function mount()
    {
        $this->selectedYear = now()->year;

        $this->availableYears = ResearchRequest::query()
            ->selectRaw('YEAR(created_at) as year')
            ->distinct()
            ->orderByDesc('year')
            ->pluck('year')
            ->toArray();

        if (empty($this->availableYears)) {
            $this->availableYears = [now()->year];
        }

        $this->loadDashboard();
    }

    public function updatedSelectedYear()
    {
        $this->loadDashboard();
    }

    public function loadDashboard()
    {
        $query = ResearchRequest::whereYear('created_at', '=', $this->selectedYear);

        /*
        |--------------------------------------------------------------------------
        | CARD
        |--------------------------------------------------------------------------
        */

        $this->totalResearchers = (clone $query)->count();

        /*
    //     |--------------------------------------------------------------------------
    //     | Peneliti yang disetujui
    //     |--------------------------------------------------------------------------
    //     */

        $statusApprove = ['completed'];

        //     $this->approvedResearchers = ResearchRequest::whereIn('status', $statusApprove)->count();

        //     /*
        //     |--------------------------------------------------------------------------
        //     | Peneliti yang sedang berproses
        //     |--------------------------------------------------------------------------
        //     |
        //     | Sesuaikan dengan status yang Anda gunakan.
        //     |
        //     */

        $statusProcessing = ['submitted', 'verification', 'revision', 'ethic_review', 'approve', 'payment', 'active', 'final_report'];
        //     $this->processingResearchers = ResearchRequest::whereIn('status', $statusProcessing)->count();

        $this->approvedResearchers = (clone $query)
            ->whereIn('status', $statusApprove)
            ->count();

        $this->processingResearchers = (clone $query)
            ->whereIn('status', $statusProcessing)
            ->count();

        $this->totalRevenue = ResearchPayment::where('status', 'verified')->whereYear('created_at', '=', $this->selectedYear)->sum('amount');


        /*
        |--------------------------------------------------------------------------
        | KLINIS / NON KLINIS
        |--------------------------------------------------------------------------
        */

        $this->clinicalResearch = (clone $query)
            ->where('submission_type', 'clinical')
            ->count();

        $this->nonClinicalResearch = (clone $query)
            ->where('submission_type', 'non_clinical')
            ->count();


        /*
        |--------------------------------------------------------------------------
        | CHART BULAN
        |--------------------------------------------------------------------------
        */

        $monthly = (clone $query)
            ->selectRaw('MONTH(created_at) as month')
            ->selectRaw('COUNT(*) as total')
            ->groupByRaw('MONTH(created_at)')
            ->orderByRaw('MONTH(created_at)')
            ->pluck('total', 'month');

        $this->monthlyLabels = [
            'Jan',
            'Feb',
            'Mar',
            'Apr',
            'Mei',
            'Jun',
            'Jul',
            'Agu',
            'Sep',
            'Okt',
            'Nov',
            'Des',
        ];

        $this->monthlyData = [];

        for ($month = 1; $month <= 12; $month++) {
            $this->monthlyData[] = (int) ($monthly[$month] ?? 0);
        }


        /*
        |--------------------------------------------------------------------------
        | STATUS
        |--------------------------------------------------------------------------
        */

        $statuses = (clone $query)
            ->select('status')
            ->selectRaw('COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $this->statusLabels = [];
        $this->statusData = [];

        foreach ($statuses as $status => $total) {
            $this->statusLabels[] =
                ResearchRequest::statusList()[$status] ?? $status;

            $this->statusData[] = (int) $total;
        }


        /*
        |--------------------------------------------------------------------------
        | UPDATE APEX CHART
        |--------------------------------------------------------------------------
        */

        $this->dispatch(
            'updateResearchChart',
            monthlyData: $this->monthlyData,
            monthlyLabels: $this->monthlyLabels,
            clinicalResearch: $this->clinicalResearch,
            nonClinicalResearch: $this->nonClinicalResearch,
            statusData: $this->statusData,
            statusLabels: $this->statusLabels,
        );
    }

    public function render()
    {
        return view('livewire.sipeneliti.dashboard');
    }
}
