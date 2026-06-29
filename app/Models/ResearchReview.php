<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ResearchReview extends Model
{
    protected $guarded = [];

    protected $casts = [
        'reviewed_at' => 'datetime',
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
        return $this->hasMany(ResearchReviewItem::class);
    }
}
