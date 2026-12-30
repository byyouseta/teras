<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MasterEthicReviewTemplate extends Model
{
    protected $fillable = [

        'parent_id',
        'number',
        'title',
        'description',
        'sort_order',
        'has_assessment',
        'is_active',

    ];

    protected $casts = [

        'is_active' => 'boolean',
        'has_assessment' => 'boolean',

    ];

    /*
    |--------------------------------------------------------------------------
    | Parent
    |--------------------------------------------------------------------------
    */

    public function parent()
    {
        return $this->belongsTo(
            self::class,
            'parent_id'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Children
    |--------------------------------------------------------------------------
    */

    public function children()
    {
        return $this->hasMany(
            self::class,
            'parent_id'
        )->orderBy('sort_order');
    }

    /*
    |--------------------------------------------------------------------------
    | Root Scope
    |--------------------------------------------------------------------------
    */

    public function scopeRoot($query)
    {
        return $query->whereNull('parent_id');
    }

    /*
    |--------------------------------------------------------------------------
    | Active Scope
    |--------------------------------------------------------------------------
    */

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /*
    |--------------------------------------------------------------------------
    | Has Children
    |--------------------------------------------------------------------------
    */

    public function getHasChildrenAttribute()
    {
        return $this->children()->exists();
    }

    public function reviewItems()
    {
        return $this->hasMany(
            ResearchEthicReviewItems::class,
            'master_ethic_review_template_id'
        );
    }
}
