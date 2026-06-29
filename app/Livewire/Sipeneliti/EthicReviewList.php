<?php

namespace App\Livewire\Sipeneliti;

use App\Models\ResearchRequest;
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
        $researchRequests = ResearchRequest::query()
            ->where('status', 'ethic_review')
            ->when(
                $this->search,
                fn($q) => $q->where(function ($q) {

                    $q->where('request_no', 'like', '%' . $this->search . '%')
                        ->orWhere('title', 'like', '%' . $this->search . '%')
                        ->orWhere('researcher_name', 'like', '%' . $this->search . '%')
                        ->orWhere('institution', 'like', '%' . $this->search . '%');
                })
            )
            ->latest()
            ->paginate(10);

        return view(
            'livewire.sipeneliti.ethic-review-list',
            compact('researchRequests')
        );
    }
}
