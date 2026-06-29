<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ResearchAttachments extends Model
{
    protected $fillable = [

        'research_follow_up_message_id',
        'document_type',
        'original_name',
        'mime_type',
        'path'
    ];

    public function message()
    {
        return $this->belongsTo(
            ResearchFollowUpMessage::class,
            'research_follow_up_message_id'
        );
    }

    public function documentVersions()
    {
        return $this->hasMany(
            ResearchDocumentVersions::class,
            'research_message_attachment_id'
        );
    }

    public function getIsAppliedAttribute(): bool
    {
        return $this->documentVersions()->exists();
    }
}
