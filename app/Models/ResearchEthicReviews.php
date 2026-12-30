<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ResearchEthicReviews extends Model
{
    protected $fillable = [
        'research_request_id',
        'reviewer_id',
        'status',
        'comment',
        'reviewed_at',
    ];

    public function researchRequest()
    {
        return $this->belongsTo(ResearchRequest::class);
    }

    public function reviewer()
    {
        return $this->belongsTo(User::class, 'reviewer_id');
    }

    public function items()
    {
        return $this->hasMany(
            ResearchEthicReviewItems::class, 'research_ethic_review_id'
        );
    }

    public function letter()
    {
        return $this->hasOne(ResearchEthicLetter::class, 'research_request_id', 'research_request_id');
    }
}
