<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ResearchTariff extends Model
{
    protected $fillable = [
        'research_tariff_category_id',
        'name',
        'amount',
        'unit',
        'description',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'sort_order' => 'integer',
        'is_active' => 'boolean',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(
            ResearchTariffCategories::class,
            'research_tariff_category_id'
        );
    }
}
