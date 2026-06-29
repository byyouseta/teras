<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ResearchDocument extends Model
{
    protected $guarded = [];

    public function researchRequest()
    {
        return $this->belongsTo(ResearchRequest::class);
    }

    public function versions()
    {
        return $this->hasMany(
            ResearchDocumentVersions::class
        );
    }

    public function latestVersion()
    {
        return $this->hasOne(
            ResearchDocumentVersions::class
        )->latestOfMany('version');
    }

    public function getCurrentVersionAttribute()
    {
        return $this->latestVersion ?: $this;
    }

    public function canApproveEthic(): bool
    {
        foreach ($this->requiredEthicDocuments() as $type => $label) {

            if (
                !$this->documents()
                    ->where('document_type', $type)
                    ->exists()
            ) {
                return false;
            }
        }

        return true;
    }
}
