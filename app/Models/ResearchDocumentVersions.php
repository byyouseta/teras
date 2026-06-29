<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ResearchDocumentVersions extends Model
{
    protected $guarded = [];

    protected $casts = [
        'approved_at' => 'datetime',
    ];

    public function document()
    {
        return $this->belongsTo(
            ResearchDocument::class,
            'research_document_id'
        );
    }

    public function attachment()
    {
        return $this->belongsTo(
            ResearchAttachments::class,
            'research_message_attachment_id'
        );
    }

    public function approvedBy()
    {
        return $this->belongsTo(
            User::class,
            'approved_by'
        );
    }
}
