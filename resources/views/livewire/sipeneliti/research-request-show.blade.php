<div>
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

                    {{-- @if ($researchRequest->status != 'ethic_review') --}}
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
                    {{-- @endif --}}


                </div>
            </div>
        </div>
    </div>
    <div class="card mb-3">
        <div class="card-header">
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
            Informasi Penelitian
        </div>
        <div class="card-body">
            <table class="table table-sm table-borderless">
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
                        {{ $researchRequest->start_date }}
                        s/d
                        {{ $researchRequest->end_date }}
                    </td>
                </tr>
            </table>
        </div>
    </div>
    <div class="card mb-3">
        <div class="card-header">
            Latar Belakang
        </div>
        <div class="card-body">
            {!! nl2br(e($researchRequest->background)) !!}
        </div>
    </div>

    <div class="card mb-3">
        <div class="card-header">
            Dokumen
        </div>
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
                        <div class="btn-group">
                            <button class="btn btn-sm btn-primary" wire:click="previewDocument({{ $document->id }})">
                                <i class="bi bi-eye"></i>
                                Lihat
                            </button>

                            <a href="{{ route('research-document.download', $document) }}"
                                class="btn btn-sm btn-success">
                                <i class="bi bi-download"></i>
                                Download
                            </a>
                        </div>
                    </div>

                    @if ($document->versions->count() > 1)
                        <div class="mt-3">
                            <button class="btn btn-link btn-sm p-0" data-bs-toggle="collapse"
                                data-bs-target="#version-{{ $document->id }}">
                                Riwayat Versi
                            </button>
                            <div class="collapse mt-2" id="version-{{ $document->id }}">
                                @foreach ($document->versions->sortByDesc('version') as $version)
                                    <div class="d-flex justify-content-between align-items-center border-bottom py-2">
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

    <div class="card mb-3">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">
                Telaah Proposal
            </h5>
            <button class="btn btn-sm btn-outline-primary" type="button" data-bs-toggle="collapse"
                data-bs-target="#reviewItemTelaah">
                Detail
            </button>
        </div>
        <div class="collapse" id="reviewItemTelaah">
            <div class="card-body">
                @if (session()->has('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif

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
                        <textarea class="form-control mb-3" rows="2" wire:model="reviewItems.{{ $index }}.comment">    </textarea>
                        <div class="row">
                            <div class="col-md-3">
                                <label>Nilai</label>
                                <input type="number" class="form-control" min="0" max="100"
                                    wire:model="reviewItems.{{ $index }}.score">
                            </div>
                            <div class="col-md-9">
                                <label>Kesesuaian</label>
                                <div class="mt-2">
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" value="1"
                                            wire:model="reviewItems.{{ $index }}.is_match"
                                            id="is_match_{{ $index }}_1">
                                        <label class="form-check-label" for="is_match_{{ $index }}_1">
                                            Sesuai
                                        </label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" value="0"
                                            wire:model="reviewItems.{{ $index }}.is_match"
                                            id="is_match_{{ $index }}_0">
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
                            <select class="form-select" wire:model="reviewStatus">
                                <option value="accepted">
                                    Disetujui
                                </option>
                                <option value="rejected">
                                    Ditolak
                                </option>
                            </select>
                        </div>
                        <div class="col-md-6 mt-2">
                            <label class="form-label">
                                Pejabat Penelaah
                            </label>
                            <input type="text" class="form-control" wire:model="pejabatPenelaah">
                        </div>
                        <div class="col-md-3 d-flex align-items-end justify-content-end mt-2">
                            <button class="btn btn-primary" wire:click="saveReview">
                                <i class="ti ti-circle-check"></i>
                                Simpan Telaah
                            </button>
                        </div>
                    </div>
                </div>


            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            Timeline Proses
        </div>
        <div class="card-body">
            @if ($researchRequest->histories->count())
                <div class="timeline">
                    @foreach ($researchRequest->histories as $history)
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
        </div>
    </div>

    @if ($researchRequest->openFollowUp)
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
            <div class="card-footer">
                <button class="btn btn-success" wire:click="closeFollowUp">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                        fill="currentColor" class="icon icon-tabler icons-tabler-filled icon-tabler-check">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                        <path
                            d="M20.707 6.293a1 1 0 0 1 0 1.414l-10 10a1 1 0 0 1 -1.414 0l-5 -5a1 1 0 0 1 1.414 -1.414l4.293 4.293l9.293 -9.293a1 1 0 0 1 1.414 0" />
                    </svg>
                    Selesaikan Follow Up
                </button>
            </div>

        </div>
    @endif

    @if ($researchRequest->openFollowUp)
        <div class="card shadow-sm mb-3">
            <div class="card-header">
                Tanggapan Admin
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <label class="form-label">
                        Keterangan
                    </label>
                    <textarea class="form-control" rows="4" wire:model="adminMessage"></textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label">
                        Lampiran
                    </label>
                    <input type="file" class="form-control" wire:model="attachments" multiple accept=".pdf">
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

    {{-- <div class="modal fade" id="previewModal" tabindex="-1">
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
                        <iframe src="{{ $previewUrl }}" width="100%" height="700" style="border:none;">
                        </iframe>
                    @endif
                </div>
                <div class="modal-footer">
                    <a href="{{ $downloadUrl }}" class="btn btn-primary" target="_blank">
                        Download
                    </a>
                    <button class="btn btn-secondary" data-bs-dismiss="modal">
                        Tutup
                    </button>
                </div>
            </div>
        </div>
    </div> --}}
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
    </script>
@endscript
