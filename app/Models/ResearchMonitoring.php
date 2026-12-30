<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ResearchMonitoring extends Model
{
    protected $fillable = [
        'research_request_id',
        'activity_date',
        'activity_title',
        'result',
        'supervisor_id',
        'approved_at',
        'approval_note',
    ];

    protected $casts = [
        'activity_date' => 'datetime',
        'approved_at' => 'datetime',
    ];

    public function researchRequest()
    {
        return $this->belongsTo(ResearchRequest::class);
    }

    public function supervisor()
    {
        return $this->belongsTo(User::class, 'supervisor_id');
    }

    public function getStatusAttribute()
    {
        return $this->approved_at
            ? 'approved'
            : 'waiting';
    }
}
