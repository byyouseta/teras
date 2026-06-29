<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ResearchReviewItem extends Model
{
    protected $guarded = [];

    protected $casts = [
        'reviewed_at' => 'datetime',
    ];

    public function review()
    {
        return $this->belongsTo(ResearchReview::class);
    }

    public function reviewer()
    {
        return $this->belongsTo(User::class, 'reviewer_id');
    }
}
