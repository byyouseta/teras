<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ResearchEthicLetter extends Model
{
    protected $fillable = [
        'research_request_id',
        'research_ethic_review_id',
        'letter_number',
        'letter_date',
        'valid_from',
        'valid_until',
        'signer_name',
        'signer_position',
        'signer_nip',
        'published_at',
    ];

    protected $casts = [
        'letter_date' => 'date',
        'valid_from' => 'date',
        'valid_until' => 'date',
        'published_at' => 'datetime',
    ];

    public function researchRequest()
    {
        return $this->belongsTo(ResearchRequest::class);
    }

    public function review()
    {
        return $this->belongsTo(
            ResearchEthicReviews::class,
            'research_ethic_review_id'
        );
    }
}
