<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ResearchFollowUpMessage extends Model
{
    protected $fillable = [

        'research_follow_up_id',
        'sender',
        'user_id',
        'message',
        'read_at',
    ];

    protected function casts(): array
    {
        return [
            'read_at' => 'datetime',
        ];
    }

    public function followUp()
    {
        return $this->belongsTo(
            ResearchFollowUp::class,
            'research_follow_up_id'
        );
    }

    public function user()
    {
        return $this->belongsTo(
            User::class
        );
    }

    public function attachments()
    {
        return $this->hasMany(
            ResearchAttachments::class
        );
    }
}
