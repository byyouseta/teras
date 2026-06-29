<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OtpPelaporanEtika extends Model
{
    protected $fillable = [
        'no_tiket',
        'contact',
        'otp_hash',
        'expired_at',
        'attempts',
        'is_verified',
    ];

    protected $casts = [
        'is_verified' => 'boolean',
        'expired_at' => 'datetime',
    ];

    public function laporan()
    {
        return $this->belongsTo(PelaporanEtik::class, 'no_tiket', 'ticket_no');
    }
}
