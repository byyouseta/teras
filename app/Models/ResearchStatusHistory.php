<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ResearchStatusHistory extends Model
{
    protected $guarded = [];

    protected $casts = [
        'changed_at' => 'datetime',
    ];

    public function researchRequest()
    {
        return $this->belongsTo(ResearchRequest::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'changed_by');
    }

    public function followUp()
    {
        return $this->hasOne(ResearchFollowUp::class);
    }
}
