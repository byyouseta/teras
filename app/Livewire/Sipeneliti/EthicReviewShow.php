<?php

namespace App\Livewire\Sipeneliti;

use App\Models\ResearchRequest;
use Livewire\Component;

class EthicReviewShow extends Component
{
    public ResearchRequest $researchRequest;

    public function mount(
        ResearchRequest $researchRequest
    ) {
        $this->researchRequest = $researchRequest->load([

            'documents.latestVersion',
            'histories',

        ]);
    }

    // public function render()
    // {
    //     return view(
    //         'livewire.sipeneliti.ethic-review.ethic-review-show'
    //     );
    // }

    public function render()
    {
        return view('livewire.sipeneliti.ethic-review-show');
    }
}
