<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ResearchFollowUp extends Model
{
    protected $fillable = [

        'research_request_id',
        'module',
        'module_id',
        'status',
        'closed_at',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'closed_at' => 'datetime',
        ];
    }

    public function researchRequest()
    {
        return $this->belongsTo(
            ResearchRequest::class
        );
    }

    public function history()
    {
        return $this->belongsTo(
            ResearchStatusHistory::class,
            'research_status_history_id'
        );
    }

    public function creator()
    {
        return $this->belongsTo(
            User::class,
            'created_by'
        );
    }

    public function messages()
    {
        return $this->hasMany(
            ResearchFollowUpMessage::class
        )->oldest();
    }

    public function lastSender()
    {
        return $this->hasMany(
            ResearchFollowUpMessage::class
        )->oldest()->first()->sender;
    }

    public function getStatusLabelAttribute()
    {
        return match ($this->status) {

            'open' => 'Menunggu Tindak Lanjut',
            'closed' => 'Selesai',

            default => $this->status,
        };
    }

    public function getStatusColorAttribute()
    {
        return match ($this->status) {

            'open' => 'warning',
            'closed' => 'success',

            default => 'secondary',
        };
    }

    public function getTypeLabelAttribute()
    {
        return match ($this->type) {

            'revision' => 'Revisi',
            'payment' => 'Pembayaran',
            'clarification' => 'Klarifikasi',
            'document' => 'Dokumen Tambahan',
            'other' => 'Lainnya',

            default => $this->type,
        };
    }
}
