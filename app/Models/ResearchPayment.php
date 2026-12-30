<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ResearchPayment extends Model
{
    protected $fillable = [
        'research_request_id',
        'payment_code',
        'payment_method',
        'payment_reference',
        'provider',
        'provider_response',
        'amount',
        'due_date',
        'letter_path',
        'receipt_path',
        'notes',
        'status',
        'created_by',
        'receipt_uploaded_at',
        'verified_at',
        'verified_by',
    ];

    protected $casts = [
        'due_date' => 'datetime',
        'receipt_uploaded_at' => 'datetime',
        'verified_at' => 'datetime',
    ];

    public function researchRequest()
    {
        return $this->belongsTo(ResearchRequest::class);
    }

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function verifiedBy()
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    public function getStatusLabelAttribute()
    {
        return match ($this->status) {
            'unpaid' => 'Belum Dibayar',
            'paid' => 'Dibayar',
            'verified' => 'Diverifikasi',
            'canceled' => 'Dibatalkan',
            default => 'Unknown',
        };
    }

    public function getStatusColorAttribute()
    {
        return match ($this->status) {
            'unpaid' => 'warning',
            'paid' => 'success',
            'verified' => 'info',
            'canceled' => 'danger',
            default => 'secondary',
        };
    }

    public function getIsExpiredAttribute(): bool
    {
        return $this->status === 'unpaid'
            && $this->due_date->isPast();
    }
}
