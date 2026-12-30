<div>
    <style>
        .show-less {
            display: none;
        }

        button:not(.collapsed) .show-more {
            display: none;
        }

        button:not(.collapsed) .show-less {
            display: inline;
        }

        #historyCardHeader {
            scroll-margin-top: 80px;
        }
    </style>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    @if (session()->has('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif
    @if (session()->has('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif
    <div class="card border-primary shadow-sm mb-3">
        <div class="card-body">
            <div class="d-flex justify-content-between">
                <div>
                    <h4>
                        {{ $researchRequest->title }}
                    </h4>
                    <div class="text-muted">
                        {{ $researchRequest->request_no }}
                    </div>
                </div>
                <div class="d-flex flex-column align-items-md-end align-items-start">
                    <span class="badge bg-{{ $researchRequest->statusColor }}">
                        {{ $researchRequest->statusLabel }}
                    </span>
                    @if (empty($researchRequest->openFollowUp) || $researchRequest->openFollowUp->status === 'closed')
                        @if (count($researchRequest->availableActions()))
                            <div class="mt-2 d-flex flex-wrap justify-content-md-end gap-2">
                                @foreach ($researchRequest->availableActions() as $status => $label)
                                    <button
                                        class="btn btn-sm btn-outline-{{ \App\Models\ResearchRequest::actionColor($status) }}"
                                        wire:click="openStatusModal('{{ $status }}')">
                                        {{ $label }}
                                    </button>
                                @endforeach
                            </div>
                        @endif
                        @if (
                            ($researchRequest->status === 'ethic_review' && $researchRequest->ethicLetter?->published_at) 
                            ||
                                ($researchRequest->status === 'approved' &&
                                    (! $researchRequest->activePayment ||
                                        \Carbon\Carbon::parse($researchRequest->activePayment?->due_date)->isPast()))
                                    )
                            <button class="btn btn-sm btn-outline-primary mt-2" wire:click="openPaymentModal">
                                <i class="ti ti-cash"></i>
                                Buat Tagihan Penelitian
                            </button>
                        @endif
                        @if (
                            $researchRequest->status === 'payment' &&
                                !$researchRequest->researchPermit &&
                                $researchRequest->activePayment?->status === 'verified')
                            <button class="btn btn-success btn-sm mt-2" wire:click="openUploadPermitModal">
                                <i class="ti ti-upload"></i>
                                Upload Surat Ijin Penelitian
                            </button>
                        @endif
                    @endif
                </div>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-md-6">
            <div class="card mb-3">
                <div class="card-header">
                    <i class="ti ti-user"></i>
                    Data Peneliti
                </div>
                <div class="card-body">
                    <table class="table table-sm table-borderless">
                        <tr>
                            <th width="250">Nama</th>
                            <td>{{ $researchRequest->researcher_name }}</td>
                        </tr>
                        <tr>
                            <th>NIK</th>
                            <td>{{ $researchRequest->identity_number }}</td>
                        </tr>
                        <tr>
                            <th>Email</th>
                            <td>{{ $researchRequest->email }}</td>
                        </tr>
                        <tr>
                            <th>Telepon</th>
                            <td>{{ $researchRequest->phone }}</td>
                        </tr>
                        <tr>
                            <th>Institusi</th>
                            <td>{{ $researchRequest->institution }}</td>
                        </tr>
                    </table>
                </div>
            </div>
            <div class="card mb-3">
                <div class="card-header">
                    <i class="ti ti-search"></i>
                    Informasi Penelitian
                </div>
                <div class="card-body">
                    <table class="table table-sm table-borderless">
                        <tr>
                            <th width="250">
                                Judul Penelitian
                            </th>
                            <td>
                                {{ $researchRequest->title }}
                            </td>
                        </tr>
                        <tr>
                            <th width="250">
                                Tipe Penelitian
                            </th>
                            <td>
                                {{ $researchRequest->submission_type == 'clinical' ? 'Klinis' : 'Non Klinis' }}
                            </td>
                        </tr>
                        <tr>
                            <th width="250">
                                Kategori
                            </th>
                            <td>
                                {{ $researchRequest->research_category }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                Jenis Penelitian
                            </th>
                            <td>
                                {{ $researchRequest->research_type }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                Desain Penelitian
                            </th>
                            <td>
                                {{ $researchRequest->research_design }}
                            </td>
                        </tr>
                        @if ($researchRequest->research_design == 'Lainnya')
                            <tr>
                                <th>
                                    Keterangan Desain Penelitian
                                </th>
                                <td>
                                    {{ $researchRequest->research_design_other }}
                                </td>
                            </tr>
                        @endif
                        <tr>
                            <th>
                                Subject Penelitian
                            </th>
                            <td>
                                {{ $researchRequest->research_subject }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                Variabel
                            </th>
                            <td>
                                {{ $researchRequest->research_variable }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                Periode
                            </th>
                            <td>
                                {{ $researchRequest->start_date->translatedFormat('d F Y') }}
                                s/d
                                {{ $researchRequest->end_date->translatedFormat('d F Y') }}
                            </td>
                        </tr>
                    </table>
                </div>
            </div>
            <div class="card mb-3">
                <div class="card-header">
                    <i class="ti ti-arrow-down-left"></i>
                    Latar Belakang
                </div>
                <div class="card-body">
                    {!! nl2br(e($researchRequest->background)) !!}
                </div>
            </div>
        </div>
        <div class="col-md-6">
            @php
                $histories = $researchRequest->histories->sortByDesc('created_at')->values();

                $visibleHistories = $histories->take(5);
                $hiddenHistories = $histories->skip(5);
            @endphp
            <div class="card" id="historyCard">
                <div class="card-header" id="historyCardHeader">
                    <i class="ti ti-history me-1"></i>
                    Riwayat Proses
                </div>
                <div class="card-body">

                    @if ($researchRequest->histories->count())
                        <div class="timeline">
                            {{-- @foreach ($researchRequest->histories as $history) --}}
                            {{-- 5 riwayat terbaru --}}
                            @forelse($visibleHistories as $history)
                                <div class="timeline-item pb-1">
                                    <div class="timeline-marker"></div>
                                    <div class="timeline-content">
                                        <div class="d-flex justify-content-between align-items-start">
                                            <div>
                                                <h6 class="mb-1">
                                                    {{ \App\Models\ResearchRequest::statusList()[$history->new_status] ?? $history->new_status }}
                                                </h6>
                                                <small class="text-muted">
                                                    {{ $history->created_at->format('d M Y H:i') }}
                                                </small>
                                            </div>
                                        </div>
                                        @if ($history->old_status)
                                            <div class="mt-2">
                                                <span
                                                    class="badge bg-{{ \App\Models\ResearchRequest::statusColor($history->old_status) }}">
                                                    {{ \App\Models\ResearchRequest::statusList()[$history->old_status] ?? $history->old_status }}
                                                </span>
                                                <i class="bi bi-arrow-right mx-1"></i>
                                                <span
                                                    class="badge bg-{{ \App\Models\ResearchRequest::statusColor($history->new_status) }}">
                                                    {{ \App\Models\ResearchRequest::statusList()[$history->new_status] ?? $history->new_status }}
                                                </span>
                                            </div>
                                        @endif
                                        @if ($history->notes)
                                            <div class="alert alert-light mt-2 mb-0">
                                                {!! nl2br(e($history->notes)) !!}
                                            </div>
                                        @endif
                                        @if (isset($history->user))
                                            <small class="text-muted d-block mt-2">
                                                Oleh:
                                                {{ $history->user->name }}
                                            </small>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="alert alert-light mb-0">
                            Belum ada histori proses.
                        </div>
                    @endif

                    {{-- Riwayat ke-6 dan seterusnya --}}
                    @if ($hiddenHistories->isNotEmpty())

                        <div class="collapse" id="collapseHistory">

                            <div class="pt-2 border-top">
                                @foreach ($hiddenHistories as $history)
                                    <div class="timeline-item pb-1">
                                        <div class="timeline-marker"></div>
                                        <div class="timeline-content">
                                            <div class="d-flex justify-content-between align-items-start">
                                                <div>
                                                    <h6 class="mb-1">
                                                        {{ \App\Models\ResearchRequest::statusList()[$history->new_status] ?? $history->new_status }}
                                                    </h6>
                                                    <small class="text-muted">
                                                        {{ $history->created_at->format('d M Y H:i') }}
                                                    </small>
                                                </div>
                                            </div>
                                            @if ($history->old_status)
                                                <div class="mt-2">
                                                    <span
                                                        class="badge bg-{{ \App\Models\ResearchRequest::statusColor($history->old_status) }}">
                                                        {{ \App\Models\ResearchRequest::statusList()[$history->old_status] ?? $history->old_status }}
                                                    </span>
                                                    <i class="bi bi-arrow-right mx-1"></i>
                                                    <span
                                                        class="badge bg-{{ \App\Models\ResearchRequest::statusColor($history->new_status) }}">
                                                        {{ \App\Models\ResearchRequest::statusList()[$history->new_status] ?? $history->new_status }}
                                                    </span>
                                                </div>
                                            @endif
                                            @if ($history->notes)
                                                <div class="alert alert-light mt-2 mb-0">
                                                    {!! nl2br(e($history->notes)) !!}
                                                </div>
                                            @endif
                                            @if (isset($history->user))
                                                <small class="text-muted d-block mt-2">
                                                    Oleh:
                                                    {{ $history->user->name }}
                                                </small>
                                            @endif
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                        </div>

                        {{-- Tombol collapse --}}
                        {{-- <button type="button" class="btn btn-sm btn-light collapsed" data-bs-toggle="collapse"
                            data-bs-target="#collapseHistory" aria-expanded="false" aria-controls="collapseHistory">

                            <span class="show-more"><i class="ti ti-chevron-down me-1"></i> Lihat
                                {{ $hiddenHistories->count() }} riwayat lainnya</span>
                            <span class="show-less"><i class="ti ti-chevron-up me-1"></i> Sembunyikan riwayat</span>
                        </button> --}}
                        <button type="button" class="btn btn-sm btn-light collapsed" data-bs-toggle="collapse"
                            data-bs-target="#collapseHistory" aria-expanded="false" aria-controls="collapseHistory">

                            <span class="show-more">
                                <i class="ti ti-chevron-down me-1"></i>
                                Lihat {{ $hiddenHistories->count() }} riwayat lainnya
                            </span>

                            <span class="show-less">
                                <i class="ti ti-chevron-up me-1"></i>
                                Sembunyikan riwayat
                            </span>
                        </button>

                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="card mb-3">
        <div class="card-header p-2">
            <button
                class="btn btn-link text-decoration-none text-dark w-100 text-start px-3 py-2 d-flex justify-content-between align-items-center"
                type="button" data-bs-toggle="collapse" data-bs-target="#documentsCollapse" aria-expanded="false">
                <span>
                    <i class="ti ti-file"></i>
                    Dokumen
                    <span class="badge bg-primary ms-2">
                        {{ $researchRequest->documents->count() }}
                    </span>
                </span>
                <i class="ti ti-chevron-down"></i>
            </button>
        </div>
        <div class="collapse {{ in_array($researchRequest->status, ['submitted', 'verification', 'revision', 'final_report']) ? 'show' : '' }}"
            id="documentsCollapse">
            <div class="card-body">
                @forelse($researchRequest->documents as $document)
                    @php
                        $current = $document->latestVersion;
                    @endphp
                    <div class="border rounded shadow-sm p-3 mb-3">
                        <div class="d-flex justify-content-between align-items-start gap-3">
                            <div>
                                <div class="flex-grow-1 overflow-hidden">
                                    <h6 class="mb-1">
                                        📄 {{ Str::headline($document->document_type) }}
                                    </h6>
                                    <div class="text-muted small text-break">
                                        {{ $current?->original_name }}
                                    </div>
                                    <div class="mt-2">
                                        <span class="badge bg-primary">
                                            v{{ $current?->version }}
                                        </span>
                                        @if ($document->versions->count() > 1)
                                            <span class="badge bg-warning text-dark">
                                                {{ $document->versions->count() }} versi
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            @if ($document->versions->count() > 1)
                                @php
                                    $version = $document->versions->sortByDesc('version')->first();
                                @endphp
                                <div class="btn-group">
                                    <button class="btn btn-sm btn-primary"
                                        wire:click="previewDocumentVersion({{ $version->id }})">
                                        <i class="bi bi-eye"></i>
                                        Lihat
                                    </button>

                                    <a href="{{ route('research-document-version.download', Crypt::encrypt($version->id)) }}"
                                        class="btn btn-sm btn-success">
                                        <i class="bi bi-download"></i>
                                        Download
                                    </a>
                                </div>
                            @else
                                <div class="btn-group">
                                    <button class="btn btn-sm btn-primary"
                                        wire:click="previewDocument({{ $document->id }})">
                                        <i class="bi bi-eye"></i>
                                        Lihat
                                    </button>

                                    <a href="{{ route('research-document.download', $document) }}"
                                        class="btn btn-sm btn-success">
                                        <i class="bi bi-download"></i>
                                        Download
                                    </a>
                                </div>
                            @endif
                        </div>

                        @if ($document->versions->count() > 1)
                            <div class="mt-3">
                                <button class="btn btn-link btn-sm p-0" data-bs-toggle="collapse"
                                    data-bs-target="#version-{{ $document->id }}">
                                    Riwayat Versi
                                </button>
                                <div class="collapse mt-2" id="version-{{ $document->id }}">
                                    @foreach ($document->versions->sortByDesc('version') as $version)
                                        <div
                                            class="d-flex justify-content-between align-items-center border-bottom py-2">
                                            <div>
                                                @if ($version->id == $current->id)
                                                    <span class="badge bg-success">
                                                        Aktif
                                                    </span>
                                                @endif
                                                <span class="badge bg-secondary">
                                                    v{{ $version->version }}
                                                </span>
                                                {{ $version->original_name }}
                                            </div>
                                            <div>
                                                <button class="btn btn-outline-primary btn-sm"
                                                    wire:click="previewDocumentVersion({{ $version->id }})">
                                                    Lihat
                                                </button>

                                                <a href="{{ route('research-document-version.download', Crypt::encrypt($version->id)) }}"
                                                    class="btn btn-outline-success btn-sm">
                                                    Download
                                                </a>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    </div>
                @empty
                    <div class="alert alert-light mb-0">
                        Tidak ada dokumen.
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    {{-- Telaah Proposal --}}
    <div class="card mb-3">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">
                <i class="ti ti-pencil"></i>
                Telaah Proposal
            </h5>
            <button class="btn btn-sm btn-outline-primary" type="button" data-bs-toggle="collapse"
                data-bs-target="#reviewItemTelaah">
                Detail
            </button>
        </div>
        <div class="collapse {{ in_array($researchRequest->status, ['submitted', 'verification', 'revision']) || $review->status == 'accepted' ? 'show' : '' }}"
            id="reviewItemTelaah">
            <div class="card-body">
                <div class="row mb-4">
                    <div class="col-md-6">
                        <label class="form-label">
                            Reviewer
                        </label>
                        <input class="form-control" value="{{ $review->reviewer->name }}" disabled>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">
                            Tanggal Telaah
                        </label>
                        <input class="form-control" value="{{ optional($review->reviewed_at)->format('d-m-Y H:i') }}"
                            disabled>
                    </div>
                </div>

                @foreach ($reviewItems as $index => $item)
                    <div class="border rounded p-3 mb-4">
                        <h6>{{ $item['title'] }}</h6>
                        @if ($item['description'])
                            <div class="alert alert-light small">
                                {{ $item['description'] }}
                            </div>
                        @endif
                        <label>Uraian Telaah</label>
                        <textarea class="form-control mb-3" rows="2" wire:model="reviewItems.{{ $index }}.notes"
                            {{ $review->status != 'pending' ? 'disabled' : '' }}></textarea>
                        <div class="row">
                            <div class="col-md-3">
                                <label>Nilai</label>
                                <input type="number" class="form-control" min="0" max="100"
                                    wire:model="reviewItems.{{ $index }}.value"
                                    {{ $review->status != 'pending' ? 'disabled' : '' }}>
                            </div>
                            <div class="col-md-9">
                                <label>Kesesuaian</label>
                                <div class="mt-2">
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" value="1"
                                            wire:model="reviewItems.{{ $index }}.status"
                                            id="is_match_{{ $index }}_1"
                                            {{ $review->status != 'pending' ? 'disabled' : '' }}>
                                        <label class="form-check-label" for="is_match_{{ $index }}_1">
                                            Sesuai
                                        </label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" value="0"
                                            wire:model="reviewItems.{{ $index }}.status"
                                            id="is_match_{{ $index }}_0"
                                            {{ $review->status != 'pending' ? 'disabled' : '' }}>
                                        <label class="form-check-label" for="is_match_{{ $index }}_0">
                                            Tidak Sesuai
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
                <div class="mb-3">
                    <div class="row">
                        <div class="col-md-3 mt-2">
                            <label class="form-label">
                                Status
                            </label>
                            <select class="form-select @error('reviewStatus') is-invalid @enderror"
                                wire:model="reviewStatus" {{ $review->status != 'pending' ? 'disabled' : '' }}>
                                <option value="pending" disabled>Pending</option>
                                <option value="accepted">
                                    Disetujui
                                </option>
                                <option value="rejected">
                                    Ditolak
                                </option>
                            </select>
                            @error('reviewStatus')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>
                        <div class="col-md-6 mt-2">
                            <label class="form-label">
                                Pejabat Penelaah
                            </label>
                            <input type="text" class="form-control @error('pejabatPenelaah') is-invalid @enderror"
                                wire:model="pejabatPenelaah" {{ $review->status != 'pending' ? 'disabled' : '' }}>
                            @error('pejabatPenelaah')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>
                        @if ($review->status == 'pending' && $researchRequest->status == 'verification')
                            <div class="col-md-3 d-flex align-items-end justify-content-end mt-2">
                                <button class="btn btn-primary" wire:click="saveReview">
                                    <i class="ti ti-circle-check me-1"></i>
                                    Simpan Telaah
                                </button>
                            </div>
                        @elseif($review->status == 'accepted')
                            <div class="col-md-3 d-flex align-items-end justify-content-end mt-2">
                                <div class="d-flex align-items-center gap-2">
                                    <span class="badge bg-success px-3 py-2">
                                        <i class="ti ti-circle-check me-1"></i>
                                        Telaah Selesai
                                    </span>
                                    @if ($researchRequest->status == 'verification')
                                        <button type="button" class="btn btn-sm btn-outline-danger"
                                            wire:click="deleteReview" title="Hapus telaah"
                                            wire:confirm="Apakah Anda yakin ingin menghapus telaah ini?">
                                            <i class="ti ti-trash"></i>
                                        </button>
                                    @endif
                                </div>
                            </div>
                        @endif
                    </div>
                </div>

                @if ($review->status == 'pending')
                    <div class="mb-3">
                        <label class="form-label">
                            Nomor Surat Permohonan Izin Penelitian
                        </label>
                        <input type="text" class="form-control @error('permitLetterNo') is-invalid @enderror"
                            wire:model="permitLetterNo" placeholder="Contoh: 24/UN7.F8.5.5/AK/X/2026">
                        @error('permitLetterNo')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                        <small class="text-muted">
                            Nomor ini akan tercetak pada Laporan Hasil Telaah Proposal Penelitian.
                        </small>
                    </div>
                @elseif ($review->status == 'accepted')
                    @php
                        $telaahDocument = $researchRequest->documents->firstWhere('document_type', 'telaah_proposal');
                        $telaahVersion = $telaahDocument?->latestVersion
                            ?? $telaahDocument?->versions?->sortByDesc('version')->first();
                        $canManageTelaah = auth()->user()?->can('Peneliti-Update');
                    @endphp

                    <div class="border rounded p-3 mb-3">
                        <label class="form-label">
                            Nomor Surat Permohonan Izin Penelitian
                        </label>
                        <div class="input-group">
                            <input type="text" class="form-control @error('permitLetterNo') is-invalid @enderror"
                                wire:model="permitLetterNo" placeholder="Contoh: 24/UN7.F8.5.5/AK/X/2026"
                                @disabled(! $canManageTelaah || $telaahDocument)>
                            @if ($canManageTelaah && ! $telaahDocument)
                                <button class="btn btn-outline-primary" type="button" wire:click="savePermitLetterNo"
                                    wire:loading.attr="disabled" wire:target="savePermitLetterNo">
                                    <i class="ti ti-device-floppy me-1"></i>
                                    Simpan Nomor
                                </button>
                            @endif
                        </div>
                        @error('permitLetterNo')
                            <div class="invalid-feedback d-block">
                                {{ $message }}
                            </div>
                        @enderror
                        @if ($telaahDocument)
                            <small class="text-muted">
                                Nomor surat terkunci karena file telaah final sudah diunggah.
                            </small>
                        @elseif ($canManageTelaah)
                            <small class="text-muted">
                                Isi nomor surat permohonan izin penelitian sebelum mencetak PDF telaah.
                            </small>
                        @endif
                    </div>

                    <div class="border rounded p-3 mb-3">
                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                            <h6 class="mb-0">
                                <i class="ti ti-file-text me-1"></i>
                                Laporan Telaah Proposal
                            </h6>
                            @if ($canManageTelaah)
                                <div class="d-flex flex-wrap gap-2">
                                    @if (filled($review->permit_letter_no))
                                        <a href="{{ route('research.review.pdf', \Illuminate\Support\Facades\Crypt::encryptString($researchRequest->id)) }}"
                                            target="_blank" class="btn btn-sm btn-danger">
                                            <i class="ti ti-file-type-pdf me-1"></i>
                                            Cetak PDF
                                        </a>
                                    @else
                                        <button type="button" class="btn btn-sm btn-danger" disabled
                                            title="Isi nomor surat permohonan izin penelitian terlebih dahulu.">
                                            <i class="ti ti-file-type-pdf me-1"></i>
                                            Cetak PDF
                                        </button>
                                    @endif
                                    <button type="button" class="btn btn-sm btn-primary"
                                        wire:click="openUploadTelaahModal">
                                        <i class="ti ti-upload me-1"></i>
                                        {{ $telaahDocument ? 'Ganti File Telaah' : 'Upload File Telaah' }}
                                    </button>
                                </div>
                            @endif
                        </div>

                        @if ($telaahDocument)
                            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                                <div>
                                    <div class="fw-semibold text-break">
                                        {{ $telaahVersion?->original_name ?? $telaahDocument->file_name }}
                                    </div>
                                    <small class="text-muted">
                                        Diunggah {{ $telaahDocument->updated_at?->format('d-m-Y H:i') }}
                                    </small>
                                </div>
                                <div class="btn-group">
                                    <button type="button" class="btn btn-sm btn-outline-primary"
                                        wire:click="previewDocument({{ $telaahDocument->id }})">
                                        <i class="bi bi-eye"></i>
                                        Lihat
                                    </button>
                                    <a href="{{ route('research-document.download', $telaahDocument) }}"
                                        class="btn btn-sm btn-outline-success">
                                        <i class="bi bi-download"></i>
                                        Download
                                    </a>
                                    @if ($canManageTelaah)
                                        <button type="button" class="btn btn-sm btn-outline-danger"
                                            wire:click="deleteTelaah"
                                            wire:confirm="Apakah Anda yakin ingin menghapus file telaah proposal ini?">
                                            <i class="ti ti-trash"></i>
                                            Hapus
                                        </button>
                                    @endif
                                </div>
                            </div>
                        @else
                            <div class="text-muted small">
                                Belum ada file telaah final yang diunggah.
                            </div>
                        @endif
                    </div>
                @endif
            </div>
        </div>
    </div>

    @if ($researchRequest->activePayment)
        <div class="card shadow-sm border-success mb-3">
            <div class="card-header d-flex justify-content-between align-items-center">
                <div>
                    <i class="ti ti-credit-card me-1"></i>
                    Tagihan Penelitian
                </div>
                <span class="badge bg-{{ $researchRequest->statusColor }}">
                    {{ $researchRequest->statusLabel }}
                </span>
            </div>
            <div class="card-body">
                <table class="table table-sm mb-3">
                    <tr>
                        <th width="220">
                            Kode Tagihan
                        </th>
                        <td>
                            {{ $researchRequest->activePayment?->payment_code }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            Nominal
                        </th>
                        <td>
                            Rp {{ number_format($researchRequest->activePayment?->amount, 0, ',', '.') }}
                        </td>
                    </tr>

                    <tr>
                        <th>
                            Metode Pembayaran
                        </th>
                        <td>
                            {{ strtoupper($researchRequest->activePayment?->payment_method ?? '-') }}
                        </td>
                    </tr>

                    @if ($researchRequest->activePayment?->payment_reference)
                        <tr>
                            <th>
                                Nomor Referensi / VA
                            </th>
                            <td>
                                {{ $researchRequest->activePayment?->payment_reference }}
                            </td>
                        </tr>
                    @endif

                    <tr>
                        <th>
                            Batas Pembayaran
                        </th>
                        <td>
                            {{ \Carbon\Carbon::parse($researchRequest->activePayment?->due_date)->translatedFormat('d F Y H:i') }}
                        </td>
                    </tr>

                    @if ($researchRequest->activePayment?->payment_date)
                        <tr>
                            <th>
                                Bukti Pembayaran Diupload
                            </th>
                            <td>
                                {{ \Carbon\Carbon::parse($researchRequest->activePayment?->payment_date)->translatedFormat('d F Y H:i') }}
                            </td>
                        </tr>
                    @endif

                    @if ($researchRequest->activePayment?->verified_at)
                        <tr>
                            <th>Pembayaran</th>
                            <td>
                                {{ $researchRequest->activePayment?->receipt_uploaded_at?->translatedFormat('d F Y H:i') }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                Diverifikasi
                            </th>
                            <td>
                                {{ \Carbon\Carbon::parse($researchRequest->activePayment?->verified_at)->locale('id')->translatedFormat('d F Y H:i') }}
                                <br>
                                <small class="text-muted">
                                    oleh
                                    {{ $researchRequest->activePayment?->verifiedBy?->name }}
                                </small>
                            </td>
                        </tr>
                    @endif
                </table>

                <div class="border rounded p-3 bg-light">

                    @if (
                        $researchRequest->activePayment?->status === 'unpaid' &&
                            \Carbon\Carbon::parse($researchRequest->activePayment?->due_date)->isPast())
                        <i class="ti ti-alert-circle text-danger"></i>

                        <strong>Tagihan telah melewati batas pembayaran.</strong>

                        <br>

                        Silakan membuat tagihan baru apabila penelitian masih dilanjutkan.
                    @else
                        @switch($researchRequest->activePayment?->status)
                            @case('unpaid')
                                <i class="ti ti-clock text-warning"></i>

                                Menunggu peneliti melakukan pembayaran.
                            @break

                            @case('paid')
                                <i class="ti ti-file-check text-primary"></i>

                                Peneliti telah mengunggah bukti pembayaran.
                                Silakan lakukan verifikasi pembayaran.
                            @break

                            @case('verified')
                                <i class="ti ti-circle-check text-success"></i>

                                Pembayaran telah diverifikasi.
                                Penelitian dapat dilanjutkan ke tahap berikutnya.
                            @break

                            @case('cancelled')
                                <i class="ti ti-ban text-secondary"></i>

                                Tagihan dibatalkan.
                            @break
                        @endswitch
                    @endif

                </div>
            </div>

            <div class="card-footer">
                @if (
                    $researchRequest->status === 'payment' &&
                        $researchRequest->activePayment &&
                        \Carbon\Carbon::parse($researchRequest->activePayment->due_date)->isPast())
                    <button class="btn btn-sm btn-outline-primary" wire:click="openPaymentModal">
                        <i class="ti ti-cash"></i>
                        Buat Tagihan Penelitian
                    </button>
                @endif

                @if ($researchRequest->activePayment?->letter_path)
                    <button class="btn btn-outline-primary btn-sm"
                        wire:click="downloadPaymentLetter({{ $researchRequest->activePayment?->id }})">
                        <i class="ti ti-download"></i>
                        Surat Tagihan
                    </button>
                @endif

                @if (
                    $researchRequest->activePayment &&
                        $researchRequest->activePayment->status === 'unpaid' &&
                        ! $researchRequest->activePayment->receipt_path)
                    <button class="btn btn-outline-danger btn-sm"
                        wire:click="deletePayment({{ $researchRequest->activePayment->id }})"
                        wire:confirm="Apakah Anda yakin ingin menghapus tagihan ini? File surat tagihan yang diunggah admin juga akan dihapus dan Anda dapat membuat tagihan baru.">
                        <i class="ti ti-trash"></i>
                        Hapus Tagihan
                    </button>
                @endif

                @if ($researchRequest->activePayment?->receipt_path)
                    <button class="btn btn-outline-success btn-sm"
                        wire:click="downloadPaymentReceipt({{ $researchRequest->activePayment?->id }})">
                        <i class="ti ti-receipt"></i>
                        Bukti Pembayaran
                    </button>
                @endif

                @if ($researchRequest->activePayment?->status == 'paid')
                    <button class="btn btn-success btn-sm float-end" wire:click="openVerifyPaymentModal">
                        <i class="ti ti-check"></i>
                        Verifikasi Pembayaran
                    </button>
                @endif

                @if (
                    $researchRequest->status === 'payment' &&
                        !$researchRequest->researchPermit &&
                        $researchRequest->activePayment?->status === 'verified')
                    <button class="btn btn-success btn-sm float-end" wire:click="openUploadPermitModal">
                        <i class="ti ti-upload"></i>
                        Upload Surat Ijin Penelitian
                    </button>
                @elseif($researchRequest->researchPermit)
                    {{-- hapus surat --}}
                    <button class="btn btn-danger btn-sm float-end" wire:click="deletePermit"
                        @if ($researchRequest->status !== 'payment' || $researchRequest->status !== 'active') disabled @endif>
                        <i class="ti ti-trash"></i>
                        Hapus Surat Ijin Penelitian
                    </button>
                @endif
            </div>
        </div>

        @if ($researchRequest->payments->count() > 1)
            <div class="card shadow-sm border-secondary mt-3">
                <div class="card-header p-0">
                    <button
                        class="btn btn-link text-decoration-none text-dark w-100 text-start px-3 py-2 d-flex justify-content-between align-items-center"
                        type="button" data-bs-toggle="collapse" data-bs-target="#paymentHistoryCollapse"
                        aria-expanded="false">
                        <span>
                            <i class="ti ti-history me-1"></i>
                            Riwayat Tagihan
                            <span class="badge bg-secondary ms-2">
                                {{ $researchRequest->payments->count() }}
                            </span>
                        </span>
                        <i class="ti ti-chevron-down"></i>
                    </button>
                </div>

                <div class="collapse" id="paymentHistoryCollapse">
                    <div class="card-body">
                        @foreach ($researchRequest->payments->sortByDesc('due_date') as $index => $payment)
                            <div class="border rounded p-3 mb-3">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div>
                                        <h6 class="mb-1">
                                            {{ $payment->payment_code }}
                                        </h6>
                                        <small class="text-muted">
                                            {{ strtoupper($payment->payment_method ?? '-') }}
                                            @if ($payment->payment_reference)
                                                • {{ $payment->payment_reference }}
                                            @endif
                                        </small>
                                    </div>
                                    @if ($payment->status === 'unpaid' && $payment->due_date->isPast())
                                        <span class="badge bg-secondary">
                                            Kadaluarsa
                                        </span>
                                    @else
                                        <span class="badge bg-{{ $payment->statusColor }}">
                                            {{ $payment->statusLabel }}
                                        </span>
                                    @endif
                                </div>
                                <hr>
                                <div class="row">
                                    <div class="col-md-3">
                                        <small class="text-muted">
                                            Nominal
                                        </small>
                                        <div class="fw-semibold">
                                            Rp {{ number_format($payment->amount, 0, ',', '.') }}
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <small class="text-muted">
                                            Batas Pembayaran
                                        </small>
                                        <div>
                                            {{ \Carbon\Carbon::parse($payment->due_date)->translatedFormat('d M Y H:i') }}
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <small class="text-muted">
                                            Dibayar
                                        </small>
                                        <div>
                                            {{ $payment->payment_date ? \Carbon\Carbon::parse($payment->payment_date)->translatedFormat('d M Y H:i') : '-' }}
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <small class="text-muted">
                                            Diverifikasi
                                        </small>
                                        <div>
                                            {{ $payment->verified_at ? \Carbon\Carbon::parse($payment->verified_at)->translatedFormat('d M Y H:i') : '-' }}
                                        </div>
                                    </div>
                                </div>
                                @if ($payment->notes)
                                    <div class="mt-3">
                                        <small class="text-muted">
                                            Catatan
                                        </small>
                                        <div class="border-start border-3 ps-2">
                                            {!! nl2br(e($payment->notes)) !!}
                                        </div>
                                    </div>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        @endif
    @endif

    @if (
        $researchRequest->status == 'final_report' ||
            $researchRequest->status == 'report_submitted' ||
            $researchRequest->status == 'report_verification' ||
            $researchRequest->status == 'research_completed' ||
            $researchRequest->status == 'active' ||
            $researchRequest->status == 'completed')

        @php
            $monitorings = $researchRequest->monitorings->values();

            $totalMonitoring = $monitorings->count();
            $approvedMonitoring = $monitorings->whereNotNull('approved_at')->count();
            $pendingMonitoring = $monitorings->whereNull('approved_at')->count();

            $minimumMonitoring = 3;
            $isEligible = $approvedMonitoring >= $minimumMonitoring;

            $progress = min(100, ($approvedMonitoring / $minimumMonitoring) * 100);
        @endphp

        <div class="card shadow-sm mb-4">
            <div class="card-header">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <h5 class="mb-1"> <i class="ti ti-book me-1"></i> Resume Monitoring Logbook </h5> <small
                            class="text-muted"> Ringkasan proses pengambilan data penelitian </small>
                    </div>
                    {{-- Tombol buka/tutup logbook --}}
                    @if ($totalMonitoring > 0)
                        <button type="button" class="btn btn-sm btn-outline-primary" data-bs-toggle="collapse"
                            data-bs-target="#monitoringLogbook" aria-expanded="false"
                            aria-controls="monitoringLogbook"> <i class="ti ti-list me-1"></i> Lihat Logbook
                        </button>
                    @endif
                </div>
            </div>

            <div class="card-body">

                <div class="row g-3">

                    {{-- Total Logbook --}}
                    <div class="col-md-4">
                        <div class="border rounded p-3 h-100">
                            <div class="d-flex align-items-center">
                                <div class="avatar avatar-md bg-light-primary rounded me-3">
                                    <i class="ti ti-notebook fs-4 text-primary"></i>
                                </div>

                                <div>
                                    <small class="text-muted d-block">
                                        Total Logbook
                                    </small>
                                    <h4 class="mb-0">
                                        {{ $totalMonitoring }}
                                    </h4>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Approved --}}
                    <div class="col-md-4">
                        <div class="border rounded p-3 h-100">
                            <div class="d-flex align-items-center">
                                <div class="avatar avatar-md bg-light-success rounded me-3">
                                    <i class="ti ti-circle-check fs-4 text-success"></i>
                                </div>

                                <div>
                                    <small class="text-muted d-block">
                                        Sudah Disetujui
                                    </small>
                                    <h4 class="mb-0 text-success">
                                        {{ $approvedMonitoring }}
                                    </h4>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Pending --}}
                    <div class="col-md-4">
                        <div class="border rounded p-3 h-100">
                            <div class="d-flex align-items-center">
                                <div class="avatar avatar-md bg-light-warning rounded me-3">
                                    <i class="ti ti-clock fs-4 text-warning"></i>
                                </div>

                                <div>
                                    <small class="text-muted d-block">
                                        Menunggu Persetujuan
                                    </small>
                                    <h4 class="mb-0 text-warning">
                                        {{ $pendingMonitoring }}
                                    </h4>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>

                {{-- Progress --}}
                <div class="mt-4">
                    <div class="d-flex justify-content-between mb-2">
                        <span class="fw-semibold">
                            Progres Persyaratan Penyelesaian
                        </span>

                        <span class="text-muted">
                            {{ $approvedMonitoring }} / {{ $minimumMonitoring }} logbook disetujui
                        </span>
                    </div>

                    <div class="progress" style="height: 8px;">
                        <div class="progress-bar {{ $isEligible ? 'bg-success' : 'bg-primary' }}" role="progressbar"
                            style="width: {{ $progress }}%;" aria-valuenow="{{ $progress }}"
                            aria-valuemin="0" aria-valuemax="100">
                        </div>
                    </div>
                </div>

                {{-- Status --}}
                <div class="mt-3">
                    @if ($isEligible)
                        <div class="alert alert-success d-flex align-items-center mb-0">
                            <i class="ti ti-circle-check fs-4 me-2"></i>

                            <div>
                                <strong>Persyaratan terpenuhi.</strong>
                                <div class="small">
                                    Penelitian memiliki minimal
                                    {{ $minimumMonitoring }}
                                    logbook yang telah disetujui dan dapat diajukan
                                    untuk penyelesaian penelitian.
                                </div>
                            </div>
                        </div>
                    @else
                        <div class="alert alert-warning d-flex align-items-center mb-0">
                            <i class="ti ti-alert-circle fs-4 me-2"></i>

                            <div>
                                <strong>Persyaratan belum terpenuhi.</strong>
                                <div class="small">
                                    Diperlukan minimal
                                    {{ $minimumMonitoring }}
                                    logbook yang telah disetujui.
                                    Saat ini baru
                                    {{ $approvedMonitoring }}
                                    logbook yang disetujui.
                                </div>
                            </div>
                        </div>
                    @endif
                </div>

            </div>

            {{-- ======= --}} {{-- DETAIL LOGBOOK --}} {{-- =========== --}}
            @if ($totalMonitoring > 0)
                <div class="collapse" id="monitoringLogbook">
                    <div class="border-top"></div>
                    <div class="card-body">
                        <div class="d-flex align-items-center mb-3"> <i class="ti ti-list-details fs-4 me-2"></i>
                            <div>
                                <h6 class="mb-0"> Daftar Monitoring Logbook </h6> <small class="text-muted"> Riwayat
                                    proses pengambilan data </small>
                            </div>
                        </div> {{-- LIST LOGBOOK --}} <div class="list-group">
                            @foreach ($monitorings as $index => $monitoring)
                                <div class="list-group-item">
                                    <div class="d-flex">
                                        {{-- Nomor --}}
                                        <div class="me-3">
                                            <div class="rounded-circle bg-light-primary text-primary d-flex align-items-center justify-content-center"
                                                style="width:40px;height:40px;"> <strong> {{ $index + 1 }}
                                                </strong> </div>
                                        </div>
                                        {{-- Isi --}}
                                        <div class="flex-grow-1">
                                            <div class="d-flex justify-content-between">
                                                <div>
                                                    <h6 class="mb-1">
                                                        {{ $monitoring->activity_title ?? 'Monitoring Pengambilan Data' }}
                                                    </h6> <small class="text-muted"> <i
                                                            class="ti ti-calendar me-1"></i>
                                                        {{ optional($monitoring->activity_date)->format('d F Y') }}
                                                    </small>
                                                    {{-- Status --}}
                                                    @if ($monitoring->approved_at)
                                                        <span class="badge bg-success"> <i
                                                                class="ti ti-check me-1"></i>
                                                            Disetujui </span>
                                                    @else
                                                        <span class="badge bg-warning text-dark"> <i
                                                                class="ti ti-clock me-1"></i> Menunggu Persetujuan
                                                        </span>
                                                    @endif
                                                </div>


                                            </div>
                                            {{-- Deskripsi --}}
                                            @if ($monitoring->result)
                                                <div class="mt-2 text-muted small"><i class="ti ti-note"></i>
                                                    {{-- make know enter line --}}
                                                    {!! nl2br(e($monitoring->result)) !!}
                                                </div>
                                            @endif
                                            {{-- Supervisor --}}
                                            @if ($monitoring->supervisor->name)
                                                <div class="mt-2 small"><i class="ti ti-checkbox me-1"></i>
                                                    {{ $monitoring->supervisor->name }} </div>
                                            @endif

                                            {{-- Approval --}}
                                            @if ($monitoring->approved_at)
                                                <div class="mt-2 small text-success"> <i
                                                        class="ti ti-circle-check me-1"></i> Disetujui pada
                                                    {{ $monitoring->approved_at->format('d F Y H:i') }} </div>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            @endif
        </div>

        <div class="card shadow-sm border-primary mb-3">
            <div class="card-header d-flex justify-content-between align-items-center">
                <div>
                    <i class="ti ti-file-check me-1"></i>
                    Verifikasi Penyelesaian Penelitian
                </div>
                <span class="badge {{ $researchRequest->status != 'completed' ? 'bg-info':'bg-success' }}">
                    {{ $researchRequest->status != 'completed' ? 'Menunggu Verifikasi':'Lengkap' }} 
                </span>
            </div>
            <div class="card-body">
                <div class="alert alert-info mb-4">
                    Pastikan seluruh dokumen penyelesaian penelitian telah lengkap
                    sebelum penelitian dinyatakan lengkap.
                </div>
                <table class="table table-bordered align-middle">
                    <thead class="table-light">
                        <tr>
                            <th style="width: 45%">Persyaratan</th>
                            <th style="width: 15%" class="text-center">Status</th>
                            <th style="width: 40%" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        {{-- Laporan Sementara --}}
                        <tr>
                            <td>
                                <i class="ti ti-file-text me-1"></i>
                                Laporan Sementara
                            </td>
                            <td class="text-center">
                                @if ($researchRequest->documents->where('document_type', 'temporary_report')->count())
                                    <span class="badge bg-success">
                                        Sudah
                                    </span>
                                @else
                                    <span class="badge bg-danger">
                                        Belum
                                    </span>
                                @endif
                            </td>
                            <td class='text-center'>
                                @if (
                                    $researchRequest->documents->where('document_type', 'temporary_report')->first() &&
                                        $researchRequest->documents->where('document_type', 'temporary_report')->first()->versions->count() < 1)
                                    @if ($temporary_report = $researchRequest->documents->firstWhere('document_type', 'temporary_report'))
                                        <button type="button"
                                            wire:click="previewDocument({{ $temporary_report->id }})"
                                            target="_blank" class="btn btn-outline-primary btn-sm">

                                            <i class="ti ti-eye"></i>
                                            Lihat
                                        </button>
                                    @endif
                                @elseif(
                                    $researchRequest->documents->where('document_type', 'temporary_report')->first() &&
                                        $researchRequest->documents->where('document_type', 'temporary_report')->first()->versions->count() > 0)
                                    <button type="button"
                                        wire:click="previewDocumentVersion({{ $researchRequest->documents->where('document_type', 'temporary_report')->first()->versions->last()->id }})"
                                        target="_blank" class="btn btn-outline-primary btn-sm">
                                        <i class="ti ti-eye"></i>
                                        Lihat Versi
                                    </button>
                                @endif
                            </td>
                        </tr>
                        {{-- Survey --}}
                        <tr>
                            <td>
                                <i class="ti ti-clipboard-list me-1"></i>
                                Survei Kepuasan
                            </td>
                            <td class="text-center">
                                @if ($researchRequest->survey && $researchRequest->survey->status == 'submitted')
                                    <span class="badge bg-success">
                                        Sudah
                                    </span>
                                @else
                                    <span class="badge bg-danger">
                                        Belum
                                    </span>
                                @endif
                            </td>
                            <td class='text-center'>
                                @if ($researchRequest->survey && $researchRequest->survey->status == 'submitted')
                                    <button class="btn btn-outline-info btn-sm" wire:click="showSurvey">
                                        <i class="ti ti-eye"></i>
                                        Lihat
                                    </button>
                                @endif
                            </td>
                        </tr>
                        {{-- Abstract --}}
                        <tr>
                            <td>
                                <i class="ti ti-file-text me-1"></i>
                                Abstrak
                            </td>
                            <td class="text-center">
                                @if ($researchRequest->documents->where('document_type', 'abstract')->count())
                                    <span class="badge bg-success">
                                        Sudah
                                    </span>
                                @else
                                    <span class="badge bg-danger">
                                        Belum
                                    </span>
                                @endif
                            </td>
                            <td class='text-center'>
                                @if (
                                    $researchRequest->documents->where('document_type', 'abstract')->first() &&
                                        $researchRequest->documents->where('document_type', 'abstract')->first()->versions->count() < 1)
                                    @if ($abstract = $researchRequest->documents->firstWhere('document_type', 'abstract'))
                                        <button type="button" wire:click="previewDocument({{ $abstract->id }})"
                                            target="_blank" class="btn btn-outline-primary btn-sm">

                                            <i class="ti ti-eye"></i>
                                            Lihat
                                        </button>
                                    @endif
                                @elseif(
                                    $researchRequest->documents->where('document_type', 'abstract')->first() &&
                                        $researchRequest->documents->where('document_type', 'abstract')->first()->versions->count() > 0)
                                    <button type="button"
                                        wire:click="previewDocumentVersion({{ $researchRequest->documents->where('document_type', 'abstract')->first()->versions->last()->id }})"
                                        target="_blank" class="btn btn-outline-primary btn-sm">
                                        <i class="ti ti-eye"></i>
                                        Lihat Versi
                                    </button>
                                @endif
                            </td>
                        </tr>
                        {{-- Laporan Akhir --}}
                        <tr>
                            <td>
                                <i class="ti ti-file-text me-1"></i>
                                Laporan Akhir
                            </td>
                            <td class="text-center">
                                @if ($researchRequest->documents->where('document_type', 'final_report')->count())
                                    <span class="badge bg-success">
                                        Sudah
                                    </span>
                                @else
                                    <span class="badge bg-danger">
                                        Belum
                                    </span>
                                @endif
                            </td>
                            <td class="text-center">
                                @if (
                                    $researchRequest->documents->where('document_type', 'final_report')->first() &&
                                        $researchRequest->documents->where('document_type', 'final_report')->first()->versions->count() < 1)
                                    @if ($report = $researchRequest->documents->firstWhere('document_type', 'final_report'))
                                        <button type="button" wire:click="previewDocument({{ $report->id }})"
                                            target="_blank" class="btn btn-outline-primary btn-sm">
                                            <i class="ti ti-eye"></i>
                                            Lihat
                                        </button>
                                    @endif
                                @elseif($researchRequest->documents->where('document_type', 'final_report')->first())
                                    <button type="button"
                                        wire:click="previewDocumentVersion({{ $researchRequest->documents->where('document_type', 'final_report')->first()->id }})"
                                        target="_blank" class="btn btn-outline-primary btn-sm">
                                        <i class="ti ti-eye"></i>
                                        Lihat Versi
                                    </button>
                                @endif
                            </td>
                        </tr>
                    </tbody>
                </table>
                {{-- <div class="mt-3">
                    <label class="form-label">
                        Catatan Verifikasi
                    </label>
                    <textarea class="form-control" rows="4" wire:model.defer="verificationNotes"
                        placeholder="Catatan apabila ada dokumen yang perlu diperbaiki..."></textarea>
                </div> --}}
            </div>
            <div class="card-footer d-flex justify-content-between">
                @if ($researchRequest->status == 'report_submitted')
                    @foreach ($researchRequest->availableActions() as $status => $label)
                        <button
                            class="btn btn-sm btn-outline-{{ \App\Models\ResearchRequest::actionColor($status) }}"
                            wire:click="openStatusModal('{{ $status }}')">
                            {{ $label }}
                        </button>
                    @endforeach
                @elseif($researchRequest->status == 'final_report')
                    <button class="btn btn-outline-danger" wire:click="openFinalVerificationModal('reject')">
                        <i class="ti ti-x"></i>
                        Minta Perbaikan
                    </button>
                    <button class="btn btn-success" wire:click="openFinalVerificationModal('approve')">
                        <i class="ti ti-check"></i>
                        Set Penelitian Lengkap
                    </button>
                @elseif ($researchRequest->status === 'report_verification')
                    <button type="button" class="btn btn-success" data-bs-toggle="modal"
                        data-bs-target="#completeResearchModal">
                        <i class="ti ti-check"></i>
                        Set Penelitian Selesai
                    </button>
                @endif
            </div>
        </div>
    @endif

    @if ($researchRequest && $researchRequest->status != 'ethic_review' && $researchRequest->openFollowUp)
        <div class="card shadow-sm border-warning mb-3">
            <div class="card-header bg-warning">
                Follow Up {{ strtoupper($researchRequest->openFollowUp->type) }}
            </div>
            <div class="card-body">
                <table class="table table-borderless table-sm mb-0">
                    <tr>
                        <th width="200">
                            Status
                        </th>
                        <td>
                            <span class="badge bg-success">
                                {{ strtoupper($researchRequest->openFollowUp->status) }}
                            </span>
                        </td>
                    </tr>
                    <tr>
                        <th>
                            Dibuat
                        </th>
                        <td>
                            {{ $researchRequest->openFollowUp->created_at->format('d-m-Y H:i') }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            Menunggu
                        </th>
                        <td>
                            @if ($researchRequest->openFollowUp->last_sender == 'researcher')
                                Admin
                            @else
                                Peneliti
                            @endif
                        </td>
                    </tr>
                </table>
                <hr>
                <h6>
                    Riwayat Percakapan
                </h6>
                @foreach ($researchRequest->openFollowUp->messages as $message)
                    <div
                        class="d-flex mb-0 {{ $message->sender == 'researcher' ? 'justify-content-end' : 'justify-content-start' }}">
                        <div style="max-width:75%;">
                            <div
                                class="small text-muted mb-1 {{ $message->sender == 'researcher' ? 'text-end' : '' }}">
                                @if ($message->sender == 'admin')
                                    <strong>Admin</strong>
                                @else
                                    <strong>Peneliti</strong>
                                @endif
                                ·
                                {{ $message->created_at->format('d-m-Y H:i') }}
                            </div>
                            <div
                                class="border rounded p-2 {{ $message->sender == 'researcher' ? 'bg-primary text-white' : 'bg-light' }}">
                                {!! nl2br(e($message->message)) !!}
                            </div>
                            @if ($message->attachments->count())
                                <div class="mt-2">
                                    @foreach ($message->attachments as $file)
                                        <div href="#"
                                            class="d-inline-flex align-items-center gap-2 text-decoration-none border rounded px-3 py-2 me-2 mb-2 bg-light">

                                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18"
                                                viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                class="text-primary">
                                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                <path
                                                    d="M15 7l-6.5 6.5a1.5 1.5 0 0 0 3 3l6.5 -6.5a3 3 0 0 0 -6 -6l-6.5 6.5a4.5 4.5 0 0 0 9 9l6.5 -6.5" />
                                            </svg>

                                            <div>
                                                <div class="fw-semibold small">
                                                    {{ $file->original_name }}
                                                </div>

                                                @if ($file->mime_type)
                                                    <div class="text-muted small">
                                                        {{ strtoupper(Str::after($file->mime_type, '/')) }}
                                                    </div>
                                                @endif
                                                @if ($file->document_type)
                                                    <span class="badge bg-info">
                                                        {{ Str::headline($file->document_type) }}
                                                    </span>
                                                @endif

                                                <div>
                                                    <a href="#" class=""
                                                        wire:click.prevent="previewAttachment({{ $file->id }})">
                                                        <span class="badge bg-primary">
                                                            Preview
                                                        </span>
                                                    </a>
                                                </div>
                                                @if ($file->document_type)
                                                    @php
                                                        $document = $researchRequest->documents
                                                            ->where('document_type', $file->document_type)
                                                            ->first();
                                                    @endphp
                                                    <div>
                                                        @if ($document && $document->latestVersion->path == $file->path)
                                                            <span class="badge bg-info">
                                                                ✓ Digunakan sebagai Dokumen Utama
                                                            </span>
                                                        @else
                                                            <button type="button" class="badge bg-success border-0"
                                                                wire:click="applyDocument({{ $file->id }})">
                                                                Gunakan Sebagai Dokumen Utama
                                                            </button>
                                                        @endif
                                                    </div>
                                                @endif
                                            </div>

                                        </div>
                                    @endforeach
                                </div>
                            @endif
                        </div>

                    </div>
                @endforeach

            </div>

        </div>
    @endif

    {{-- Kirim Tanggapan dan Status --}}
    @if ($researchRequest && $researchRequest->status != 'ethic_review' && $researchRequest->openFollowUp)
        <div class="card shadow-sm mb-3">
            <div class="card-header">
                Tanggapan Admin
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <label class="form-label">
                        Keterangan
                    </label>
                    <textarea class="form-control @error('adminMessage') is-invalid @enderror" rows="4" wire:model="adminMessage"></textarea>
                    @error('adminMessage')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>
                <div class="mb-3">
                    <label class="form-label">
                        Lampiran
                    </label>
                    <input type="file" class="form-control w-50 @error('attachments') is-invalid @enderror"
                        wire:model="attachments" multiple accept=".pdf">
                    @error('attachments')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>
                <div class="mb-3">
                    <label class="form-label">
                        Set Status
                    </label>
                    <select
                        class="form-select w-25 @error('followUpStatus')
                        is-invalid
                    @enderror"
                        wire:model="followUpStatus">
                        <option value="open">Open</option>
                        <option value="closed">Closed</option>
                    </select>
                    @error('followUpStatus')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>
                <button class="btn btn-primary" wire:click="sendAdminReply">
                    Kirim Tanggapan
                </button>
            </div>
        </div>
    @endif

    {{-- Modal Preview Dokumen --}}
    <div class="modal fade" id="previewModal" tabindex="-1" wire:ignore.self>
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
                        Preview Dokumen
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"> </button>
                </div>
                <div class="modal-body p-0">
                    @if ($previewUrl)
                        <iframe src="{{ $previewUrl }}" width="100%" height="800" frameborder="0">
                        </iframe>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- Modal Action Status --}}
    <div class="modal fade" id="statusModal" tabindex="-1" wire:ignore.self>
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
                        Ubah Status
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"> </button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">
                            Status Baru
                        </label>
                        <input type="text" class="form-control" value="{{ $this->nextStatusLabel() }}" readonly>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">
                            Catatan
                            @if ($requireNote)
                                <span class="text-danger">*</span>
                            @endif
                        </label>
                        <textarea class="form-control" rows="5" wire:model="statusNote">                    </textarea>
                        @error('statusNote')
                            <small class="text-danger">
                                {{ $message }}
                            </small>
                        @enderror
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        Batal
                    </button>
                    <button type="button" class="btn btn-primary" wire:click="changeStatus">
                        Simpan
                    </button>
                </div>
            </div>
        </div>
    </div>

    {{-- Modal buat tagihan --}}
    @if ($showPaymentModal)
        <div class="modal fade show d-block" tabindex="-1">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">

                    <div class="modal-header">
                        <h5 class="modal-title">
                            Buat Tagihan Penelitian
                        </h5>

                        <button class="btn-close" wire:click="$set('showPaymentModal', false)">
                        </button>
                    </div>

                    <div class="modal-body">

                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <div class="mb-3">
                            <label class="form-label">
                                Nomor Tagihan
                            </label>

                            <input type="text" maxlength="255"
                                class="form-control @error('paymentNumber') is-invalid @enderror"
                                wire:model="paymentNumber">

                            @error('paymentNumber')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">
                                Kategori Tarif
                            </label>

                            <select class="form-select @error('selectedMasterTarif') is-invalid @enderror"
                                wire:model.live.debounce.300ms="selectedMasterTarif">
                                <option value="">Pilih Kategori Tarif</option>
                                @foreach ($masterCategoryTarif as $category)
                                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                                @endforeach
                            </select>

                            @error('selectedMasterTarif')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        @if ($selectedMasterTarif)
                            <div class="row">
                                <div class="col-12">
                                    <div class="mb-3">
                                        <label class="form-label">
                                            Tarif
                                        </label>

                                        <select class="form-select @error('selectedTarif') is-invalid @enderror"
                                            wire:model.live.debounce.300ms="selectedTarif">
                                            <option value="null" disabled>Pilih Tarif</option>
                                            @foreach ($listTarif->where('research_tariff_category_id', $selectedMasterTarif) as $tarif)
                                                <option value="{{ $tarif->id }}"
                                                    data-amount="{{ $tarif->amount }}">
                                                    {{ $tarif->name }}
                                                </option>
                                            @endforeach
                                        </select>

                                        @error('selectedTarif')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                </div>
                                @if ($selectedTarif)
                                    <div class="col-6">
                                        <div class="mb-3">
                                            <label class="form-label">
                                                Nominal Tagihan {{ $satuanTarif }}
                                            </label>

                                            <input type="number" min="0" step="0.01"
                                                class="form-control @error('paymentAmount') is-invalid @enderror"
                                                wire:model="paymentAmount">

                                            @error('paymentAmount')
                                                <div class="invalid-feedback">
                                                    {{ $message }}
                                                </div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="mb-3">
                                            <label class="form-label">
                                                Jumlah Satuan
                                            </label>

                                            <input type="number" min="1" step="1"
                                                class="form-control @error('jumlahSatuanTarif') is-invalid @enderror"
                                                wire:model.live.debounce.300ms="jumlahSatuanTarif">

                                            @error('jumlahSatuanTarif')
                                                <div class="invalid-feedback">
                                                    {{ $message }}
                                                </div>
                                            @enderror
                                        </div>
                                    </div>
                                @endif
                            </div>
                            <div class="mb-3">
                                <label class="form-label">
                                    Total Tagihan
                                </label>

                                <input type="number"
                                    class="form-control @error('totalPayment') is-invalid @enderror"
                                    wire:model="totalPayment" readonly>

                                @error('totalPayment')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                        @endif

                        <div class="mb-3">
                            <label class="form-label">
                                Batas Pembayaran
                            </label>

                            <input type="datetime-local"
                                class="form-control w-50 @error('paymentDueDate') is-invalid @enderror"
                                wire:model="paymentDueDate">

                            @error('paymentDueDate')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label">
                                Metode Pembayaran
                            </label>
                            <select class="form-select @error('paymentMethod') is-invalid @enderror"
                                wire:model="paymentMethod">
                                <option value="manual">
                                    Transfer Manual
                                </option>
                                <option value="va">
                                    Virtual Account
                                </option>
                            </select>

                            @error('paymentMethod')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">
                                Surat Tagihan (PDF)
                            </label>
                            <input type="file" class="form-control @error('paymentLetter') is-invalid @enderror"
                                wire:model="paymentLetter" accept="application/pdf">

                            @error('paymentLetter')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                            <small class="text-muted">
                                Upload surat tagihan yang akan diberikan kepada peneliti.
                            </small>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">
                                Catatan
                            </label>
                            <textarea rows="4" maxlength="500"
                                class="form-control @error('paymentNotes') is-invalid @enderror"
                                wire:model="paymentNotes"></textarea>

                            @error('paymentNotes')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                            <small class="text-muted">
                                Maksimal 500 karakter.
                            </small>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button class="btn btn-secondary" wire:click="$set('showPaymentModal', false)">
                            Batal
                        </button>
                        <button class="btn btn-primary" wire:click="storePayment">
                            <i class="ti ti-device-floppy"></i>
                            Simpan Tagihan
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <div class="modal-backdrop fade show"></div>
    @endif

    {{-- Modal verifikasi payment --}}
    @if ($showVerifyPaymentModal)

        <div class="modal fade show d-block" tabindex="-1">

            <div class="modal-dialog modal-lg">

                <div class="modal-content">

                    <div class="modal-header">

                        <h5 class="modal-title">

                            <i class="ti ti-credit-card me-1"></i>

                            Verifikasi Pembayaran Penelitian

                        </h5>

                        <button class="btn-close" wire:click="$set('showVerifyPaymentModal', false)">
                        </button>

                    </div>

                    <div class="modal-body">

                        {{-- Informasi Tagihan --}}

                        <div class="card border mb-3">

                            <div class="card-header">

                                Informasi Tagihan

                            </div>

                            <div class="card-body">

                                <table class="table table-sm mb-0">

                                    <tr>

                                        <th width="180">

                                            Nomor Tagihan

                                        </th>

                                        <td>

                                            {{ $researchRequest->activePayment->payment_code }}

                                        </td>

                                    </tr>

                                    <tr>

                                        <th>

                                            Nominal

                                        </th>

                                        <td class="fw-bold text-success">

                                            Rp
                                            {{ number_format($researchRequest->activePayment->amount, 0, ',', '.') }}

                                        </td>

                                    </tr>

                                    <tr>

                                        <th>

                                            Metode

                                        </th>

                                        <td>

                                            {{ strtoupper($researchRequest->activePayment->payment_method) }}

                                        </td>

                                    </tr>

                                    <tr>

                                        <th>

                                            Upload Bukti

                                        </th>

                                        <td>

                                            {{ $researchRequest->activePayment->receipt_uploaded_at?->translatedFormat('d F Y H:i') }}

                                        </td>

                                    </tr>

                                </table>

                            </div>

                        </div>

                        {{-- Bukti Pembayaran --}}

                        <div class="card border mb-3">

                            <div class="card-header d-flex justify-content-between align-items-center">

                                <span>

                                    Bukti Pembayaran

                                </span>

                                {{-- <button class="btn btn-outline-primary btn-sm"
                                    wire:click="downloadPaymentReceipt({{ $researchRequest->activePayment->id }})">

                                    <i class="ti ti-download"></i>

                                    Lihat File

                                </button> --}}
                                <a href="{{ route('research-payment-receipt-verif.preview', Crypt::encryptString($researchRequest->activePayment->id)) }}"
                                    class="btn btn-outline-primary btn-sm" target="_blank">
                                    <i class="ti ti-eye"></i>
                                    Preview
                                </a>

                            </div>

                        </div>

                        {{-- Keputusan --}}

                        <div class="mb-3">

                            <label class="form-label">

                                Hasil Verifikasi

                            </label>

                            <div class="form-check">

                                <input type="radio"
                                    class="form-check-input @error('verifyStatus') is-invalid @enderror"
                                    value="verified" wire:model.live="verifyStatus" id="verifyStatusVerified">

                                <label class="form-check-label" for="verifyStatusVerified">

                                    Pembayaran Valid

                                </label>

                            </div>

                            <div class="form-check">

                                <input type="radio"
                                    class="form-check-input @error('verifyStatus') is-invalid @enderror"
                                    value="unpaid" wire:model.live="verifyStatus" id="verifyStatusUnpaid">

                                <label class="form-check-label" for="verifyStatusUnpaid">

                                    Pembayaran Tidak Valid

                                </label>

                            </div>

                            @error('verifyStatus')
                                <div class="text-danger small">

                                    {{ $message }}

                                </div>
                            @enderror

                        </div>

                        <div class="mb-3">

                            <label class="form-label">

                                Catatan

                            </label>

                            <textarea rows="4" class="form-control @error('verifyNotes') is-invalid @enderror" wire:model="verifyNotes"></textarea>

                            @error('verifyNotes')
                                <div class="invalid-feedback">

                                    {{ $message }}

                                </div>
                            @enderror

                        </div>

                        @if ($verifyStatus == 'unpaid')
                            <div class="alert alert-warning">

                                <i class="ti ti-alert-circle me-1"></i>

                                Peneliti akan diminta mengunggah ulang bukti pembayaran.

                            </div>
                        @endif

                    </div>

                    <div class="modal-footer">

                        <button class="btn btn-secondary" wire:click="$set('showVerifyPaymentModal', false)">

                            Tutup

                        </button>

                        <button class="btn btn-success" wire:click="verifyPayment">

                            <i class="ti ti-check"></i>

                            Simpan Verifikasi

                        </button>

                    </div>

                </div>

            </div>

        </div>

        <div class="modal-backdrop fade show"></div>

    @endif

    {{-- Upload surat persetujuan --}}
    @if ($showUploadPermitModal)
        <div class="modal fade show d-block">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5>
                            <i class="ti ti-license me-1"></i>
                            Upload Surat Izin Penelitian
                        </h5>
                        <button class="btn-close" wire:click="$set('showUploadPermitModal',false)">
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="alert alert-info">
                            Upload surat izin penelitian yang telah ditandatangani.
                        </div>
                        <div class="mb-3">
                            <label class="form-label">
                                Tanggal Surat
                            </label>
                            <input type="date" class="form-control @error('permitDate') is-invalid @enderror"
                                wire:model="permitDate">
                            @error('permitDate')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label>
                                File Surat
                            </label>
                            <input type="file" class="form-control @error('permitLetter') is-invalid @enderror"
                                wire:model="permitLetter" accept=".pdf">
                            @error('permitLetter')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label>
                                Catatan
                            </label>
                            <textarea rows="3" class="form-control" wire:model="permitNotes"></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button class="btn btn-secondary" wire:click="$set('showUploadPermitModal',false)">
                            Batal
                        </button>
                        <button class="btn btn-success" wire:click="uploadPermitLetter">
                            <i class="ti ti-upload"></i>
                            Upload Surat
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <div class="modal-backdrop fade show"></div>
    @endif

    {{-- Upload file telaah proposal --}}
    @if ($showUploadTelaahModal)
        <div class="modal fade show d-block" x-data="{
            previewUrl: null,
            fileName: '',
            fileSize: 0,
            isPdf: false,
            handleFile(event) {
                const file = event.target.files[0];
                if (this.previewUrl) {
                    URL.revokeObjectURL(this.previewUrl);
                }
                this.previewUrl = null;
                this.fileName = '';
                this.fileSize = 0;
                this.isPdf = false;
                if (!file) {
                    return;
                }
                this.fileName = file.name;
                this.fileSize = file.size;
                this.isPdf = file.type === 'application/pdf' || file.name.toLowerCase().endsWith('.pdf');
                if (this.isPdf) {
                    this.previewUrl = URL.createObjectURL(file);
                }
            }
        }">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5>
                            <i class="ti ti-file-upload me-1"></i>
                            Upload File Telaah Proposal
                        </h5>
                        <button type="button" class="btn-close"
                            wire:click="$set('showUploadTelaahModal', false)"></button>
                    </div>
                    <div class="modal-body">
                        <div class="alert alert-info">
                            Upload file telaah proposal yang sudah final (telah ditandatangani) dalam format PDF,
                            maksimal 2 MB.
                        </div>
                        <div class="mb-3">
                            <label class="form-label">
                                File Telaah (PDF)
                            </label>
                            <input type="file" class="form-control @error('telaahFile') is-invalid @enderror"
                                wire:model="telaahFile" accept="application/pdf,.pdf" x-on:change="handleFile($event)">
                            @error('telaahFile')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                            <div class="form-text">
                                Jika sudah ada file telaah sebelumnya, file akan diganti dengan file baru.
                            </div>
                        </div>

                        <div wire:loading wire:target="telaahFile" class="alert alert-light">
                            <span class="spinner-border spinner-border-sm me-2"></span>
                            Mengunggah file...
                        </div>

                        <template x-if="fileName">
                            <div class="mb-2 small text-muted">
                                <span x-text="fileName"></span>
                                (<span x-text="(fileSize / 1024).toFixed(1) + ' KB'"></span>)
                            </div>
                        </template>

                        <template x-if="previewUrl">
                            <div>
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <span class="fw-semibold small">
                                        Pratinjau File
                                    </span>
                                    <span class="badge bg-warning text-dark">
                                        Belum disimpan
                                    </span>
                                </div>
                                <iframe x-bind:src="previewUrl" width="100%" height="450"
                                    style="border: 1px solid #dee2e6; border-radius: 6px;"></iframe>
                            </div>
                        </template>

                        <template x-if="fileName && ! isPdf">
                            <div class="alert alert-danger mb-0">
                                File yang dipilih bukan PDF. Silakan pilih file berekstensi .pdf.
                            </div>
                        </template>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary"
                            wire:click="$set('showUploadTelaahModal', false)">
                            Batal
                        </button>
                        <button type="button" class="btn btn-success" wire:click="uploadTelaah"
                            wire:loading.attr="disabled" wire:target="telaahFile,uploadTelaah">
                            <span wire:loading.remove wire:target="telaahFile,uploadTelaah">
                                <i class="ti ti-device-floppy me-1"></i>
                                Simpan File
                            </span>
                            <span wire:loading wire:target="telaahFile,uploadTelaah">
                                <span class="spinner-border spinner-border-sm me-1"></span>
                                Memproses...
                            </span>
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <div class="modal-backdrop fade show"></div>
    @endif

    @if ($showFinalVerificationModal)
        <div class="modal fade show d-block" style="background: rgba(0,0,0,.45)">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">

                            @if ($verificationAction == 'approve')
                                <i class="ti ti-circle-check text-success me-2"></i>

                                Verifikasi Penyelesaian Penelitian
                            @else
                                <i class="ti ti-alert-circle text-danger me-2"></i>

                                Permintaan Perbaikan
                            @endif
                        </h5>
                        <button class="btn-close" wire:click="closeFinalVerificationModal">
                        </button>
                    </div>
                    <div class="modal-body">
                        @if ($verificationAction == 'approve')
                            <div class="alert alert-success">
                                Penelitian akan dinyatakan
                                <strong>SELESAI</strong>.
                                Pastikan seluruh dokumen telah sesuai.
                            </div>
                        @else
                            <div class="alert alert-warning">
                                Peneliti akan diminta melakukan perbaikan dokumen.
                            </div>
                        @endif

                        <div class="mb-3">
                            <label class="form-label">
                                Catatan
                                @if ($verificationAction == 'reject')
                                    <span class="text-danger">*</span>
                                @endif
                            </label>
                            <textarea class="form-control" rows="5" wire:model.defer="verificationNotes"
                                placeholder="Masukkan catatan...">
                    </textarea>
                            @error('verificationNotes')
                                <small class="text-danger">
                                    {{ $message }}
                                </small>
                            @enderror
                        </div>
                    </div>
                    <div class="modal-footer d-flex justify-content-between align-items-center">

                        <div class="text-danger small d-flex align-items-center">
                            @if (session('error'))
                                <div class="border-left border-danger pl-3 text-danger ">
                                    <i class="fas fa-exclamation-circle mr-1"></i>
                                    {{ session('error') }}
                                </div>
                            @endif
                        </div>

                        <div>
                            <button class="btn btn-secondary" wire:click="closeFinalVerificationModal">
                                Batal
                            </button>

                            @if ($verificationAction == 'approve')
                                <button class="btn btn-success" wire:click="verifyFinalSubmission">
                                    <i class="ti ti-check"></i>
                                    Verifikasi & Selesaikan
                                </button>
                            @else
                                <button class="btn btn-danger" wire:click="rejectFinalSubmission">
                                    <i class="ti ti-send"></i>
                                    Kirim Permintaan
                                </button>
                            @endif
                        </div>

                    </div>
                </div>
            </div>
        </div>
    @endif

    @if ($showSurveyModal)
        <div class="modal fade show d-block" style="background:rgba(0,0,0,.5)">
            <div class="modal-dialog modal-lg modal-dialog-scrollable">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5>
                            Survei Kepuasan Penelitian
                        </h5>
                        <button class="btn-close" wire:click="$set('showSurveyModal',false)">
                        </button>
                    </div>
                    <div class="modal-body">
                        @foreach ($survey->questions as $question)
                            <div class="mb-4">
                                <label class="fw-bold">
                                    {{ $loop->iteration }}.
                                    {{ $question->question }}
                                    @if ($question->required)
                                        <span class="text-danger">*</span>
                                    @endif
                                </label>
                                @if ($question->type == 'option')
                                    @foreach ($question->options as $option)
                                        @if ($option->id == ($selectedAnswers[$question->id] ?? null))
                                            <div class="mt-2">
                                                <span
                                                    class="badge {{ $option->score > 2 ? 'bg-info' : 'bg-secondary' }}">
                                                    {{ $option->answer }}
                                                </span>
                                                <!-- point -->
                                                @if ($option->score)
                                                    <span
                                                        class="badge {{ $option->score > 2 ? 'bg-success' : 'bg-warning' }}">
                                                        {{ $option->score }}
                                                    </span>
                                                @endif
                                            </div>
                                        @endif
                                    @endforeach
                                @else
                                    <textarea class="form-control" rows="4" wire:model.defer="textAnswers.{{ $question->id }}" disabled></textarea>
                                @endif

                            </div>
                        @endforeach
                    </div>
                    <div class="modal-footer">
                        <button class="btn btn-secondary" wire:click="$set('showSurveyModal',false)">
                            Tutup
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <div class="modal fade" id="completeResearchModal" tabindex="-1" aria-labelledby="completeResearchModalLabel"
        aria-hidden="true" wire:ignore.self>

        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title" id="completeResearchModalLabel">
                        <i class="ti ti-file-check me-1"></i>
                        Verifikasi Penyelesaian Penelitian
                    </h5>

                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
                    </button>
                </div>

                <div class="modal-body">

                    <div class="alert alert-info">
                        <i class="ti ti-info-circle me-1"></i>

                        Untuk menyelesaikan penelitian di RS, silakan
                        unggah surat keterangan selesai penelitian dan dokumen verifikasi CRU.
                    </div>
                    {{-- Verifikasi CRU --}}
                    <div class="mb-3">
                        <label class="form-label fw-semibold">
                            Dokumen Verifikasi CRU
                            <span class="text-danger">*</span>
                        </label>

                        <input type="file" class="form-control @error('cruVerification') is-invalid @enderror"
                            wire:model="cruVerification" accept=".pdf">

                        <small class="text-muted">
                            Upload dokumen hasil verifikasi dari CRU.
                            Format PDF, maksimal 2 MB.
                        </small>

                        @error('cruVerification')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror

                        @if ($cruVerification)
                            <div class="mt-2 text-success small">
                                <i class="ti ti-file-check me-1"></i>
                                {{ $cruVerification->getClientOriginalName() }}
                            </div>
                        @endif
                    </div>
                    {{-- Surat Keterangan Selesai Penelitian --}}
                    <div class="mb-3">

                        <label class="form-label fw-semibold">
                            Surat Keterangan Selesai Penelitian
                            <span class="text-danger">*</span>
                        </label>

                        <input type="file" class="form-control @error('finalLetter') is-invalid @enderror"
                            wire:model="finalLetter" accept=".pdf">

                        <small class="text-muted">
                            Format PDF, maksimal 2 MB.
                        </small>

                        @error('finalLetter')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror

                        @if ($finalLetter)
                            <div class="mt-2 text-success small">
                                <i class="ti ti-file-check me-1"></i>
                                {{ $finalLetter->getClientOriginalName() }}
                            </div>
                        @endif
                    </div>
                </div>

                <div class="modal-footer">

                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">
                        Batal
                    </button>

                    <button type="button" class="btn btn-success" wire:click="completeResearch"
                        wire:loading.attr="disabled" wire:target="completeResearch"
                        wire:confirm="Pastikan laporan sementara dan dokumen verifikasi CRU sudah benar. Penelitian akan dinyatakan selesai di RS.">
                        <span wire:loading.remove wire:target="completeResearch">
                            <i class="ti ti-check me-1"></i>
                            Selesaikan Penelitian
                        </span>

                        <span wire:loading wire:target="completeResearch">
                            <span class="spinner-border spinner-border-sm me-1"></span>
                            Memproses...
                        </span>
                    </button>

                </div>

            </div>
        </div>
    </div>
</div>

@script
    <script>
        $wire.on('show-preview-modal', () => {
            const modal = new bootstrap.Modal(
                document.getElementById('previewModal')
            );
            modal.show();
        });

        $wire.on('show-status-modal', () => {
            const statusModal = new bootstrap.Modal(
                document.getElementById('statusModal')
            );
            statusModal.show();
        });

        // $wire.on('hide-status-modal', () => {
        //     statusModal.hide();
        // });

        $wire.on('hide-status-modal', () => {

            bootstrap.Modal.getInstance(
                document.getElementById('statusModal')
            )?.hide();

        });
        $wire.on('hide-completeResearchModal', () => {

            bootstrap.Modal.getInstance(
                document.getElementById('completeResearchModal')
            )?.hide();

        });
    </script>
    <script>
        document.addEventListener('hidden.bs.collapse', function(event) {

            if (event.target.id !== 'collapseHistory') {
                return;
            }

            const header = document.getElementById('historyCardHeader');

            if (!header) return;

            setTimeout(() => {
                const y =
                    header.getBoundingClientRect().top +
                    window.scrollY -
                    80;

                window.scrollTo({
                    top: y,
                    behavior: 'smooth'
                });
            }, 100);

        });
    </script>
@endscript

