<?php

namespace App\Livewire\Sipeneliti;

use App\Models\ResearchRequest;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\WithPagination;

class EthicReviewList extends Component
{
    use WithPagination;

    public string $search = '';

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function render()
    {
        $status = ['ethic_review', 'approved', 'payment', 'active', 'report_submitted', 'report_verification', 'research_completed', 'final_report', 'completed', 'rejected', 'revision'];
        // $researchRequests = DB::table('research_requests')
        //     ->leftJoin('research_ethic_letters', 'research_ethic_letters.research_request_id', '=', 'research_requests.id')
        //     ->leftJoin('research_ethic_reviews', 'research_ethic_reviews.research_request_id', '=', 'research_requests.id')
        //     ->select(
        //         'research_requests.*',
        //         'research_ethic_reviews.status as ethic_status',
        //         'research_ethic_letters.published_at as published_at'
        //     )
        //     ->whereIn('research_requests.status', $status)
        //     ->whereNotNull('research_requests.ethic_submitted_at')
        //     ->when(
        //         $this->search,
        //     fn($q) => $q->where(function ($q) {

        //         $q->where('research_requests.request_no', 'like', '%' . $this->search . '%')
        //             ->orWhere('research_requests.title', 'like', '%' . $this->search . '%')
        //             ->orWhere('research_requests.researcher_name', 'like', '%' . $this->search . '%')
        //             ->orWhere('research_requests.institution', 'like', '%' . $this->search . '%')
        //             ->orWhere('research_ethic_reviews.status', 'like', '%' . $this->search . '%');
        //         })
        //     )
        //     ->orderByRaw('research_ethic_letters.published_at IS NULL DESC')
        //     ->orderBy('research_requests.ethic_submitted_at', 'desc')
        //     ->paginate(10);

        $status = [
            'ethic_review',
            'approved',
            'payment',
            'active',
            'report_submitted',
            'report_verification',
            'research_completed',
            'final_report',
            'completed',
            'rejected',
            'revision'
        ];

        $researchRequests = ResearchRequest::query()
            ->leftJoin(
                'research_ethic_letters',
                'research_ethic_letters.research_request_id',
                '=',
                'research_requests.id'
            )
            ->leftJoin(
                'research_ethic_reviews',
                'research_ethic_reviews.research_request_id',
                '=',
                'research_requests.id'
            )
            ->select(
                'research_requests.*',
                'research_ethic_reviews.status as ethic_status',
                'research_ethic_letters.published_at as published_at'
            )
            ->whereIn('research_requests.status', $status)
            ->whereNotNull('research_requests.ethic_submitted_at')
            ->when($this->search, function ($q) {
                $q->where(function ($q) {
                    $q->where('research_requests.request_no', 'like', '%' . $this->search . '%')
                        ->orWhere('research_requests.title', 'like', '%' . $this->search . '%')
                        ->orWhere('research_requests.researcher_name', 'like', '%' . $this->search . '%')
                        ->orWhere('research_requests.institution', 'like', '%' . $this->search . '%')
                        ->orWhere('research_ethic_reviews.status', 'like', '%' . $this->search . '%');
                });
            })
            ->orderByRaw('research_ethic_letters.published_at IS NULL DESC')
            ->orderBy('research_requests.ethic_submitted_at', 'desc')
            ->paginate(10);

        return view(
            'livewire.sipeneliti.ethic-review-list',
            compact('researchRequests')
        );
    }
}
