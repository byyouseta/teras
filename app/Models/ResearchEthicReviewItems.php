<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ResearchEthicReviewItems extends Model
{
    protected $fillable = [

        'research_ethic_review_id',
        'parent_id',
        'number',
        'title',
        'description',
        'sort_order',
        'has_assessment',
        'value',
        'comment',

    ];

    protected $casts = [

        'value' => 'boolean',

    ];

    public function review()
    {
        return $this->belongsTo(
            ResearchEthicReviews::class,
            'research_ethic_review_id'
        );
    }

    public function parent()
    {
        return $this->belongsTo(self::class);
    }

    public function children()
    {
        return $this->hasMany(self::class, 'parent_id')->orderBy('sort_order');
    }
}
