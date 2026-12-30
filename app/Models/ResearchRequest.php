<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ResearchRequest extends Model
{
    protected $guarded = [];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'submitted_at' => 'datetime',
        'approved_at' => 'datetime',
    ];

    public function documents()
    {
        return $this->hasMany(ResearchDocument::class);
    }

    public function reviews()
    {
        return $this->hasMany(ResearchReview::class);
    }

    public function histories()
    {
        return $this->hasMany(
            ResearchStatusHistory::class
        );
    }

    public function ethicReview()
    {
        return $this->hasOne(ResearchEthicReviews::class);
    }

    public function ethicLetter()
    {
        return $this->hasOne(ResearchEthicLetter::class);
    }

    public function profile()
    {
        return $this->hasOne(ResearchProfile::class);
    }

    public function openFollowUp()
    {
        return $this->hasOne(ResearchFollowUp::class)
            ->where('status', 'open')
            ->latestOfMany();
    }

    public function payments()
    {
        return $this->hasMany(ResearchPayment::class);
    }

    public function activePayment()
    {
        return $this->hasOne(ResearchPayment::class)
            ->latestOfMany();
    }

    public function researchPermit()
    {
        return $this->hasOne(ResearchDocument::class)
            ->where('document_type', 'research_permit');
    }

    public function monitorings()
    {
        return $this->hasMany(ResearchMonitoring::class);
    }

    public function survey()
    {
        return $this->hasOne(ResearchSurveys::class);
    }

    public function getFollowUpBadgeColorAttribute()
    {
        if (! $this->openFollowUp) {
            return 'secondary';
        }

        return match ($this->openFollowUp->last_sender) {
            'researcher' => 'success', // menunggu admin
            'admin' => 'warning',      // menunggu peneliti
            default => 'primary',
        };
    }

    public function getFollowUpBadgeLabelAttribute()
    {
        if (! $this->openFollowUp) {
            return '-';
        }

        return match ($this->openFollowUp->last_sender) {
            'researcher' => 'Menunggu Admin',
            'admin' => 'Menunggu Peneliti',
            default => 'Follow Up Aktif',
        };
    }

    public static function generateNumber(): string
    {
        $year = now()->year;

        $lastRecord = self::whereYear('created_at', $year)
            ->orderByDesc('id')
            ->first();

        $nextNumber = 1;

        if ($lastRecord) {
            $lastNumber = (int) substr(
                $lastRecord->request_no,
                -6
            );

            $nextNumber = $lastNumber + 1;
        }

        return sprintf(
            'PNL-%s-%06d',
            $year,
            $nextNumber
        );
    }

    public function getStatusColorAttribute()
    {
        return match ($this->status) {
            'submitted' => 'secondary',
            'verification' => 'info',
            'ethic_review' => 'warning',
            'revision' => 'danger',
            'approved' => 'success',
            'payment' => 'primary',
            'active' => 'success',
            'report_submitted' => 'info',
            'report_verification' => 'warning',
            'research_completed' => 'success',
            'final_report' => 'success',
            'completed' => 'dark',
            'rejected' => 'danger',
            'cancelled' => 'secondary',
            default => 'secondary',
        };
    }

    // Status color untuk history
    public static function statusColor(string $status): string
    {
        return match ($status) {
            'submitted' => 'secondary',
            'verification' => 'info',
            'ethic_review' => 'warning',
            'revision' => 'danger',
            'approved' => 'success',
            'payment' => 'primary',
            'active' => 'success',
            'report_submitted' => 'info',
            'report_verification' => 'warning',
            'research_completed' => 'success',
            'final_report' => 'success',
            'completed' => 'dark',
            'rejected' => 'danger',
            'cancelled' => 'secondary',

            default => 'secondary',
        };
    }

    public static function statusList(): array
    {
        return [
            'submitted' => 'Pengajuan Baru',
            'verification' => 'Verifikasi',
            'ethic_review' => 'Review Etik',
            'revision' => 'Perlu Revisi',
            'approved' => 'Disetujui',
            'payment' => 'Pembayaran',
            'active' => 'Aktif',
            'report_submitted' => 'Laporan Sementara Diajukan',
            'report_verification' => 'Verifikasi Laporan Sementara',
            'research_completed' => 'Penelitian Selesai di RS',
            'final_report' => 'Verifikasi Laporan Akhir',
            'completed' => 'Selesai',
            'rejected' => 'Ditolak',
            'cancelled' => 'Dibatalkan',
        ];
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'submitted' => 'Pengajuan Baru',
            'verification' => 'Verifikasi',
            'ethic_review' => 'Review Etik',
            'revision' => 'Perlu Revisi',
            'approved' => 'Disetujui',
            'payment' => 'Menunggu Pembayaran',
            'active' => 'Penelitian Berlangsung',

            'report_submitted' => 'Laporan Sementara Diajukan',
            'report_verification' => 'Verifikasi Laporan Sementara',
            'research_completed' => 'Penelitian Selesai di RS',
            'final_report' => 'Verifikasi Laporan Akhir',

            'completed' => 'Selesai',
            'rejected' => 'Ditolak',
            'cancelled' => 'Dibatalkan',
            default => $this->status,
        };
    }

    public function availableActions(): array
    {
        return match ($this->status) {
            'submitted' => [
                'verification' => 'Verifikasi',
                'rejected' => 'Tolak',
            ],
            'verification' => [
                'ethic_review' => 'Kirim Review Etik',
                'revision' => 'Revisi',
                'rejected' => 'Tolak',
            ],
            'payment' => [
                'active' => 'Aktifkan Penelitian',
            ],

            // 'active' => [
            //     'report_submitted' => 'Ajukan Laporan Sementara',
            // ],
            'report_submitted' => [
                'report_verification' => 'Verifikasi Laporan Sementara',
                'revision' => 'Revisi',
            ],

            default => [],
        };
    }

    public static function actionColor(string $action): string
    {
        return match ($action) {

            // Proses
            'verification' => 'info',
            'ethic_review' => 'warning',

            // Persetujuan
            'approved' => 'success',
            'active' => 'success',
            'report_submitted' => 'warning',
            'report_verification' => 'primary',
            'research_completed' => 'success',
            'final_report' => 'success',
            'finished' => 'dark',

            // Keuangan
            'payment' => 'primary',

            // Perbaikan / Penolakan
            'revision' => 'warning',
            'rejected' => 'danger',

            default => 'secondary',
        };
    }

    public function requiredEthicDocuments()
    {
        return [
            'proposal' => 'Proposal Penelitian',
            'informed_consent' => 'Informed Consent',
            'questionnaire' => 'Kuesioner',
            'crf' => 'Case Report Form',
            'surat_izin_lokasi' => 'Surat Izin Lokasi',
        ];
    }

    public function getSubmissionTypeLabelAttribute()
    {
        return match ($this->submission_type) {
            'clinical' => 'Klinis',
            'non_clinical' => 'Non Klinis',
            default => '-',
        };
    }

    public function getIsEthicSubmittedAttribute()
    {
        return ! is_null($this->ethic_submitted_at);
    }

    public function ethicDocumentsCompleted(): bool
    {
        $required = MasterResearchDocuments::query()
            ->where('stage', 'ethical_review')
            ->where('required', true)
            ->pluck('code');

        return $this->documents()
            ->whereIn('document_type', $required)
            ->count() === $required->count();
    }
}
