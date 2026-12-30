<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ResearchTariffCategories extends Model
{
    protected $fillable = [
        'name',
        'description',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function tariffs()
    {
        return $this->hasMany(
            ResearchTariff::class,
            'research_tariff_category_id',
            'id'
        );
    }
}
