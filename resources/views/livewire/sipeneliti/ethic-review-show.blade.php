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
    </style>

    <div class="row">
        {{-- Kolom kiri --}}
        <div class="col-lg-8">
            {{-- Persyaratan Etik --}}
            <div class="card shadow-sm mb-3">
                <div class="card-header">
                    Persyaratan Etik
                </div>

                <div class="card-body">
                    @foreach ($masterDocuments as $master)
                        @php
                            $document = $researchRequest->documents->where('document_type', $master->code)->first();
                            $version = $document?->latestVersion;
                        @endphp

                        <div class="border rounded p-3 mb-3">
                            <div class="d-flex justify-content-between align-items-start">
                                <div class="flex-grow-1">
                                    <h6 class="mb-1">
                                        📄 {{ $master->name }}
                                        @if ($master->required)
                                            <span class="text-danger">*</span>
                                        @endif
                                    </h6>

                                    @if ($master->description)
                                        <div class="small text-muted mb-2">
                                            {{ $master->description }}
                                        </div>
                                    @endif

                                    @if ($version)
                                        <div class="small text-success">
                                            ✓ Sudah diupload
                                        </div>
                                        <div class="small text-muted">
                                            {{ $version->original_name }}
                                        </div>
                                        <div class="small text-secondary">
                                            <span class="badge bg-secondary">Versi {{ $version->version }}</span>
                                            {{-- Jika tanggal upload lebih baru dari tanggal review buat notif span new --}}
                                            @if ($version->created_at > $review->reviewed_at)
                                                <span class="badge bg-warning">New</span>
                                            @endif
                                        </div>
                                    @else
                                        <div class="small text-warning">
                                            Menunggu upload peneliti
                                        </div>
                                    @endif
                                </div>

                                @if ($version)
                                    <div class="ms-3">
                                        <button class="btn btn-sm btn-outline-primary"
                                            wire:click="previewDocumentVersion('{{ Crypt::encryptString($version->id) }}')">
                                            <i class="bi bi-eye"></i>
                                            Lihat
                                        </button>
                                    </div>
                                @endif

                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- Kolom kanan --}}
        <div class="col-lg-4">
            <div class="card shadow-sm mb-3">
                <div class="card-header">
                    <i class="ti ti-file-description me-1"></i>
                    Informasi Penelitian
                </div>
                <div class="card-body">
                    <h5 class="fw-bold mb-1">
                        {{ $researchRequest->title }}
                    </h5>
                    <div class="text-muted mb-3">
                        {{ $researchRequest->request_no }}
                    </div>
                    <span class="badge bg-{{ $researchRequest->statusColor }} mb-4">
                        {{ $researchRequest->statusLabel }}
                    </span>
                    <table class="table table-sm table-borderless mb-0">
                        <tr>
                            <th width="150">Peneliti</th>
                            <td>{{ $researchRequest->researcher_name }}</td>
                        </tr>
                        <tr>
                            <th width="150">Tipe Penelitian</th>
                            <td>{{ $researchRequest->submission_type == 'non_clinical' ? 'Non Klinis':'Klinis' }}</td>
                        </tr>
                        @if($researchRequest->submission_type == 'non_clinical')
                            <tr>
                                <th>Institusi</th>
                                <td>{{ $researchRequest->profile?->institution_unit }}</td>
                            </tr>
                        @else
                            <tr>
                                <th>NIM (Nomor Induk Mahasiswa)</th>
                                <td>{{ $researchRequest->profile?->nim ?? '-'}}</td>
                            </tr>
                            <tr>
                                <th>Program Studi</th>
                                <td>{{ $researchRequest->profile?->study_program?? '-' }}</td>
                            </tr>
                            <tr>
                                <th>Fakultas</th>
                                <td>{{ $researchRequest->profile?->faculty ?? '-' }}</td>
                            </tr>
                            
                            <tr>
                                <th>Universitas</th>
                                <td>{{ $researchRequest->profile?->university ??'-' }}</td>
                            </tr>
                        @endif
                        <tr>
                            <th>Kategori</th>
                            <td>{{ $researchRequest->research_category ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th>Jenis Penelitian</th>
                            <td>{{ $researchRequest->research_type ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th>Subjek Penelitian</th>
                            <td>{{ $researchRequest->research_subject ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th>Mulai Penelitian</th>
                            <td>{{ $researchRequest->start_date?->locale('id')->translatedFormat('d F Y') ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th>Selesai Penelitian</th>
                            <td>{{ $researchRequest->end_date?->locale('id')->translatedFormat('d F Y') ?? '-' }}</td>
                        </tr>
                    </table>
                </div>
            </div>

            @php
                $histories = $researchRequest->histories->sortByDesc('created_at')->values();

                $visibleHistories = $histories->take(5);
                $hiddenHistories = $histories->skip(5);
            @endphp

            <div class="card shadow-sm">
                <div class="card-header">
                    <i class="ti ti-history me-1"></i>
                    Riwayat Proses
                </div>
                <div class="card-body">
                    {{-- 5 riwayat terbaru --}}
                    @forelse($visibleHistories as $history)
                        <div class="d-flex mb-4">
                            <div class="me-3">
                                <div class="bg-primary rounded-circle" style="width:14px;height:14px;margin-top:6px;">
                                </div>
                            </div>
                            <div class="flex-grow-1">
                                <div class="small text-muted">
                                    {{ $history->created_at->translatedFormat('d F Y H:i') }}
                                </div>
                                <div class="mt-1">
                                    <span class="badge bg-secondary">
                                        {{ str($history->old_status)->replace('_', ' ') }}
                                    </span>
                                    <i class="ti ti-arrow-right mx-2"></i>
                                    <span
                                        class="badge bg-{{ \App\Models\ResearchRequest::actionColor($history->new_status) }}">
                                        {{ str($history->new_status)->replace('_', ' ') }}
                                    </span>
                                </div>

                                @if ($history->notes)
                                    <div class="mt-2">
                                        {!! nl2br(e($history->notes)) !!}
                                    </div>
                                @endif
                                @if ($history->user)
                                    <div class="small text-muted mt-2">
                                        Oleh :
                                        {{ $history->user->name }}
                                    </div>
                                @endif
                            </div>
                        </div>
                    @empty
                        <div class="text-center text-muted py-5">
                            Belum ada riwayat proses.
                        </div>
                    @endforelse

                    {{-- Riwayat ke-6 dan seterusnya --}}
                    @if ($hiddenHistories->isNotEmpty())

                        <div class="collapse" id="collapseHistory">

                            <div class="pt-2 border-top">
                                @foreach ($hiddenHistories as $history)
                                    <div class="d-flex mb-4">
                                        <div class="me-3">
                                            <div class="bg-primary rounded-circle"
                                                style="width:14px;height:14px;margin-top:6px;">
                                            </div>
                                        </div>
                                        <div class="flex-grow-1">
                                            <div class="small text-muted">
                                                {{ $history->created_at->translatedFormat('d F Y H:i') }}
                                            </div>
                                            <div class="mt-1">
                                                <span class="badge bg-secondary">
                                                    {{ str($history->old_status)->replace('_', ' ') }}
                                                </span>
                                                <i class="ti ti-arrow-right mx-2"></i>
                                                <span
                                                    class="badge bg-{{ \App\Models\ResearchRequest::actionColor($history->new_status) }}">
                                                    {{ str($history->new_status)->replace('_', ' ') }}
                                                </span>
                                            </div>

                                            @if ($history->notes)
                                                <div class="mt-2">
                                                    {!! nl2br(e($history->notes)) !!}
                                                </div>
                                            @endif
                                            @if ($history->user)
                                                <div class="small text-muted mt-2">
                                                    Oleh :
                                                    {{ $history->user->name }}
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                        </div>

                        {{-- Tombol collapse --}}
                        <button type="button" class="btn btn-sm btn-light collapsed" data-bs-toggle="collapse"
                            data-bs-target="#collapseHistory" aria-expanded="false" aria-controls="collapseHistory">
                            <i class="ti ti-chevron-down me-1"></i>
                            <span class="show-more">Lihat {{ $hiddenHistories->count() }} riwayat lainnya</span>
                            <span class="show-less">Sembunyikan riwayat</span>
                        </button>

                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- Form Telaah --}}
    @if ($researchRequest->ethicDocumentsCompleted())
        <div class="row">
            <div class="col-lg-8">
                <div class="card shadow-sm">
                    <div class="card-header">
                        <strong>
                            Form Telaah Etik
                        </strong>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th width="80" class="text-center">
                                            No
                                        </th>
                                        <th>
                                            Uraian
                                        </th>
                                        <th width="90" class="text-center">
                                            Ya
                                        </th>
                                        <th width="90" class="text-center">
                                            Tidak
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($templates as $template)
                                        {{-- Parent --}}
                                        @if ($template->children->count())
                                            <tr class="table-secondary">
                                                <td class="text-center">
                                                    <strong>
                                                        {{ $template->number }}
                                                    </strong>
                                                </td>
                                                <td colspan="3">
                                                    <strong>
                                                        {{ $template->title }}
                                                    </strong>
                                                    @if ($template->description)
                                                        <div class="small text-muted mt-1">
                                                            {!! nl2br(e($template->description)) !!}
                                                        </div>
                                                    @endif
                                                    @error('answers.' . $template->id . '.value')
                                                        <div class="text-danger small">
                                                            {{ $message }}
                                                        </div>
                                                    @enderror
                                                </td>
                                            </tr>
                                            @foreach ($template->children as $child)
                                                <tr>
                                                    <td class="ps-5">
                                                        {{ $child->number }}
                                                    </td>
                                                    <td>
                                                        {{ $child->title }}
                                                    </td>
                                                    <td class="text-center">
                                                        <input
                                                            class="form-check-input @error('answers.' . $child->id . '.value') is-invalid @enderror"
                                                            type="radio" value="1"
                                                            wire:model="answers.{{ $child->id }}.value">
                                                    </td>
                                                    <td class="text-center">
                                                        <input
                                                            class="form-check-input @error('answers.' . $child->id . '.value') is-invalid @enderror"
                                                            type="radio" value="0"
                                                            wire:model="answers.{{ $child->id }}.value">
                                                    </td>
                                                </tr>
                                            @endforeach
                                        @else
                                            {{-- Tidak punya child --}}
                                            <tr>
                                                <td class="text-center">
                                                    {{ $template->number }}
                                                </td>
                                                <td>
                                                    <strong>
                                                        {{ $template->title }}
                                                    </strong>
                                                    @if ($template->description)
                                                        <div class="small text-muted mt-1">
                                                            {!! nl2br(e($template->description)) !!}
                                                        </div>
                                                    @endif
                                                    @error('answers.' . $template->id . '.value')
                                                        <div class="text-danger small">
                                                            {{ $message }}
                                                        </div>
                                                    @enderror
                                                </td>
                                                <td class="text-center">
                                                    @if ($template->has_assessment)
                                                        <input
                                                            class="form-check-input @error('answers.' . $template->id . '.value') is-invalid @enderror"
                                                            type="radio" value="1"
                                                            wire:model="answers.{{ $template->id }}.value">
                                                    @endif
                                                </td>
                                                <td class="text-center">
                                                    @if ($template->has_assessment)
                                                        <input
                                                            class="form-check-input @error('answers.' . $template->id . '.value') is-invalid @enderror"
                                                            type="radio" value="0"
                                                            wire:model="answers.{{ $template->id }}.value">
                                                    @endif
                                                </td>
                                            </tr>
                                        @endif
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Panel kanan --}}
            <div class="col-lg-4">

                @if ($review->status === 'approved')
                    <div class="card shadow-sm border-success">
                        <div class="card-header bg-success text-white">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <i class="ti ti-rosette-discount-check me-1"></i>
                                    Hasil Telaah Etik
                                </div>
                                <span class="badge bg-light text-success">
                                    FINAL
                                </span>
                            </div>
                        </div>
                        <div class="card-body">
                            {{-- Informasi Finalisasi --}}
                            <div class="alert alert-success">
                                <div class="d-flex">
                                    <div class="me-3">
                                        <i class="ti ti-circle-check fs-1"></i>
                                    </div>
                                    <div>
                                        <h5 class="mb-1">
                                            Telaah Etik Telah Difinalisasi
                                        </h5>
                                        <div class="text-muted">
                                            Seluruh hasil telaah telah dikunci dan tidak dapat diubah kembali.
                                        </div>
                                    </div>
                                </div>
                                <hr>
                                <table class="table table-borderless table-sm mb-0">
                                    <tr>
                                        <th width="180">
                                            Tanggal Finalisasi
                                        </th>
                                        <td>
                                            {{ $review->reviewed_at ?? \Carbon\Carbon::parse($review->reviewed_at)->translatedFormat('d F Y H:i') }}
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>
                                            Finalisasi Oleh
                                        </th>
                                        <td>
                                            {{ $review->reviewer->name }}
                                        </td>
                                    </tr>
                                </table>
                            </div>

                            {{-- Surat Belum Dibuat --}}
                            @if (!$review->letter)
                                <div class="border rounded p-4 text-center">
                                    <i class="ti ti-file-text fs-1 text-primary"></i>
                                    <h5 class="mt-3">
                                        Surat Persetujuan Etik Belum Dibuat
                                    </h5>
                                    <p class="text-muted mb-4">
                                        Silakan generate draft surat terlebih dahulu. Nomor surat,
                                        tanggal surat, serta penandatangan akan diisi pada proses
                                        berikutnya.
                                    </p>
                                    <button class="btn btn-primary" wire:click="openLetterModal">
                                        <i class="ti ti-file-export me-1"></i>
                                        Generate Draft Surat
                                    </button>
                                </div>
                            @else
                                {{-- Surat Sudah Dibuat --}}
                                <div class="border rounded p-4">
                                    <div class="row">
                                        <div class="col-md-12">
                                            <h5>
                                                <i class="ti ti-file-certificate me-1 text-success"></i>
                                                Surat Persetujuan Etik
                                            </h5>
                                            <table class="table table-borderless table-sm mt-3">
                                                <tr>
                                                    <th width="170">
                                                        Nomor Surat
                                                    </th>
                                                    <td>
                                                        {{ $review->letter->letter_number }}
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <th>
                                                        Tanggal Surat
                                                    </th>
                                                    <td>
                                                        {{ optional($review->letter->letter_date)->translatedFormat('d F Y') }}
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <th>
                                                        Penandatangan
                                                    </th>
                                                    <td>
                                                        {{ $review->letter->signer_name }}
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <th>
                                                        Jabatan
                                                    </th>
                                                    <td>
                                                        {{ $review->letter->signer_position }}
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <th>
                                                        Status
                                                    </th>
                                                    <td>
                                                        @if ($review->letter->published_at)
                                                            <span class="badge bg-success">
                                                                Published
                                                            </span>
                                                        @else
                                                            <span class="badge bg-warning">
                                                                Draft
                                                            </span>
                                                        @endif
                                                    </td>
                                                </tr>
                                            </table>
                                        </div>
                                        <div class="col-md-12">

                                            <div class="d-grid gap-2">

                                                {{-- Edit --}}

                                                <button class="btn btn-outline-primary" wire:click="openLetterModal"
                                                    @disabled($review->letter->published_at)>

                                                    <i class="ti ti-pencil"></i>

                                                    Edit Data Surat

                                                </button>

                                                <a href="{{ route('research.ethic-draft.stream', Crypt::encryptString($review->letter->id)) }}"
                                                    target="_blank" class="btn btn-outline-secondary">
                                                    Preview
                                                </a>

                                                <hr>

                                                {{-- Upload Final --}}

                                                @if (!$review->letter->published_at)
                                                    <button class="btn btn-success"
                                                        wire:click="openUploadLetterModal">

                                                        <i class="ti ti-upload"></i>

                                                        Upload Surat Final

                                                    </button>
                                                @else
                                                    <button class="btn btn-outline-success"
                                                        wire:click="downloadPublishedLetter">

                                                        <i class="ti ti-file-download"></i>

                                                        Download Surat Final

                                                    </button>

                                                    <button class="btn btn-outline-danger"
                                                        wire:click="deletePublishedLetter"
                                                        wire:confirm="Hapus surat final?">

                                                        <i class="ti ti-trash"></i>

                                                        Hapus Surat Final

                                                    </button>
                                                @endif

                                            </div>

                                            @session('success')
                                                <div class="alert alert-success mt-2">
                                                    {{ session('success') }}
                                                </div>
                                            @endsession
                                            @session('error')
                                                <div class="alert alert-danger mt-2">
                                                    {{ session('error') }}
                                                </div>
                                            @endsession

                                            @if ($review->letter->published_at)
                                                <div class="alert alert-success mt-3 mb-0">

                                                    <strong>

                                                        ✓ Surat telah dipublikasikan

                                                    </strong>

                                                    <hr>

                                                    <small>

                                                        Dipublikasikan

                                                        <br>

                                                        {{ $review->letter->published_at->translatedFormat('d F Y H:i') }}

                                                    </small>

                                                </div>
                                            @endif

                                        </div>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                @else
                    <div class="card shadow-sm sticky-top">
                        <div class="card-header">
                            Hasil Review
                        </div>
                        <div class="card-body">
                            <div class="mb-3">
                                <label class="form-label">
                                    Kesimpulan Reviewer
                                </label>
                                <textarea class="form-control @error('reviewComment') is-invalid @enderror" rows="6"
                                    wire:model.defer="reviewComment"></textarea>
                                @error('reviewComment')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label class="form-label">
                                    Status
                                </label>
                                <div class="form-check">
                                    <input class="form-check-input @error('reviewStatus') is-invalid @enderror"
                                        type="radio" value="approved" wire:model="reviewStatus"
                                        id="reviewStatusApproved">
                                    <label class="form-check-label" for="reviewStatusApproved">
                                        Disetujui
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input @error('reviewStatus') is-invalid @enderror"
                                        type="radio" value="revision" wire:model="reviewStatus"
                                        id="reviewStatusRevision">
                                    <label class="form-check-label" for="reviewStatusRevision">
                                        Revisi
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input @error('reviewStatus') is-invalid @enderror"
                                        type="radio" value="rejected" wire:model="reviewStatus"
                                        id="reviewStatusRejected">
                                    <label class="form-check-label" for="reviewStatusRejected">
                                        Ditolak
                                    </label>
                                </div>
                                <small class="text-muted">
                                    Update terakhir pada {{ $review->updated_at->format('d F Y H:i') }}
                                </small>
                                @error('reviewStatus')
                                    <div class="text-danger small mt-2">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                            @session('success')
                                <div class="alert alert-success">
                                    {{ session('success') }}
                                </div>
                            @endsession
                            @session('error')
                                <div class="alert alert-danger">
                                    {{ session('error') }}
                                </div>
                            @endsession

                            <div class="d-grid gap-2">
                                <button class="btn btn-outline-primary" wire:click="resetDraft">
                                    Reset Draft
                                </button>
                                <button class="btn btn-success" wire:click="finalizeReview">
                                    Simpan Review
                                </button>
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    @else
        <div class="alert alert-warning">
            <strong>Dokumen etik belum lengkap.</strong>
            <br>
            Reviewer belum dapat melakukan telaah etik sebelum seluruh dokumen wajib diunggah oleh peneliti.
        </div>
    @endif

    @if ($researchRequest && $researchRequest->status == 'ethic_review' && $researchRequest->openFollowUp)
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
                                                    <div>
                                                        @if ($file->is_applied)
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
            {{-- <div class="card-footer">
                Dimasukkan saja ke action dari admin, bisa diisi oleh admin
                 @json($researchRequest->openFollowUp->messages()->reorder('id', 'desc')->first())
                @if ($researchRequest->openFollowUp->lastSender() == 'researcher')
                    <button class="btn btn-success" wire:click="closeFollowUp">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                            fill="currentColor" class="icon icon-tabler icons-tabler-filled icon-tabler-check">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                            <path
                                d="M20.707 6.293a1 1 0 0 1 0 1.414l-10 10a1 1 0 0 1 -1.414 0l-5 -5a1 1 0 0 1 1.414 -1.414l4.293 4.293l9.293 -9.293a1 1 0 0 1 1.414 0" />
                        </svg>
                        Selesaikan Follow Up
                    </button>
                @endif
            </div> --}}
        </div>
    @endif

    {{-- Kirim Tanggapan dan Status --}}
    @if ($researchRequest && $researchRequest->status == 'ethic_review' && $researchRequest->openFollowUp)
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

    <div class="modal fade @if ($showLetterModal) show d-block @endif" tabindex="-1"
        @if ($showLetterModal) style="background:rgba(0,0,0,.5)" @endif>

        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
                        Data Surat Persetujuan Etik
                    </h5>
                    <button class="btn-close" wire:click="$set('showLetterModal', false)">
                    </button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">
                                Nomor Surat
                            </label>
                            <input type="text" class="form-control @error('letter_number') is-invalid @enderror"
                                wire:model.defer="letter_number">
                            @error('letter_number')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">
                                Tanggal Surat
                            </label>
                            <input type="date" class="form-control @error('letter_date') is-invalid @enderror"
                                wire:model.defer="letter_date">
                            @error('letter_date')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>
                    </div>

                    {{-- <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">
                                Berlaku Mulai
                            </label>
                            <input type="date" class="form-control" wire:model.defer="valid_from">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">
                                Berlaku Sampai
                            </label>
                            <input type="date" class="form-control" wire:model.defer="valid_until">
                        </div>
                    </div> --}}

                    <hr>

                    <div class="mb-3">
                        <label class="form-label">
                            Nama Penandatangan
                        </label>
                        <input type="text" class="form-control @error('signer_name') is-invalid @enderror"
                            wire:model.defer="signer_name">
                        @error('signer_name')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label">
                            Jabatan
                        </label>
                        <input type="text" class="form-control @error('signer_position') is-invalid @enderror"
                            wire:model.defer="signer_position">
                        @error('signer_position')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label">
                            NIP
                        </label>
                        <input type="text" class="form-control" wire:model.defer="signer_nip">
                    </div>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" wire:click="$set('showLetterModal', false)">
                        Batal
                    </button>
                    <button class="btn btn-primary" wire:click="saveLetter">
                        Simpan
                    </button>
                </div>
            </div>
        </div>
    </div>

    {{-- Modal Upload Surat Final --}}
    @if ($showUploadLetterModal)
        <div class="modal fade show d-block" tabindex="-1" style="background: rgba(0,0,0,.5);">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">
                            <i class="ti ti-upload me-2"></i>
                            Upload Surat Persetujuan Etik Final
                        </h5>
                        <button type="button" class="btn-close" wire:click="$set('showUploadLetterModal', false)">
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="alert alert-info">
                            <strong>Petunjuk</strong>
                            <ul class="mb-0 mt-2">
                                <li>
                                    Upload surat yang sudah ditandatangani.
                                </li>
                                <li>
                                    Format file harus PDF.
                                </li>
                                <li>
                                    Setelah berhasil diupload, surat akan dipublikasikan
                                    dan data surat akan terkunci.
                                </li>
                            </ul>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">
                                File Surat Final
                            </label>
                            <input type="file" class="form-control @error('publishedLetter') is-invalid @enderror"
                                wire:model="publishedLetter" accept="application/pdf">
                            @error('publishedLetter')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>
                        <div wire:loading wire:target="publishedLetter" class="text-primary">
                            <i class="ti ti-loader ti-spin"></i>
                            Mengunggah file...
                        </div>
                        @if ($publishedLetter)
                            <div class="alert alert-success mt-3">
                                <strong>File dipilih</strong>
                                <br>
                                {{ $publishedLetter->getClientOriginalName() }}
                                <br>
                                {{ number_format($publishedLetter->getSize() / 1024, 1) }}
                                KB
                            </div>
                        @endif
                    </div>
                    <div class="modal-footer">
                        <button class="btn btn-secondary" wire:click="$set('showUploadLetterModal', false)">
                            Batal
                        </button>
                        <button class="btn btn-success" wire:click="uploadPublishedLetter"
                            wire:loading.attr="disabled" wire:target="uploadPublishedLetter,publishedLetter">
                            <span wire:loading.remove wire:target="uploadPublishedLetter">
                                <i class="ti ti-upload"></i>
                                Upload & Publish
                            </span>
                            <span wire:loading wire:target="uploadPublishedLetter">
                                <i class="ti ti-loader ti-spin"></i>
                                Mengupload...
                            </span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>

{{-- @style
    
@endstyle --}}

@script
    <script>
        $wire.on('show-preview-modal', () => {
            const modal = new bootstrap.Modal(
                document.getElementById('previewModal')
            );
            modal.show();
        });

        $wire.on('hide-status-modal', () => {

            bootstrap.Modal.getInstance(
                document.getElementById('previewModal')
            )?.hide();

        });
    </script>
@endscript
