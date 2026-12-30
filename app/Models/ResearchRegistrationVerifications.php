<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ResearchRegistrationVerifications extends Model
{
    protected $fillable = [
        'registration_token',
        'name',
        'email',
        'phone',
        'channel',
        'otp_hash',
        'otp_expires_at',
        'otp_sent_at',
        'otp_attempts',
        'verified_at',
    ];
}
