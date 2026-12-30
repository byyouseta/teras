<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MasterResearchDocuments extends Model
{
    protected $fillable = [
        'code',
        'name',
        'stage',
        'required',
        'template_path',
        'mime_type',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'required' => 'boolean',
        'is_active' => 'boolean',
    ];

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeStage($query, $stage)
    {
        return $query->where('stage', $stage);
    }
}
