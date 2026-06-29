<div>
    <div class="col-sm-8 offset-sm-2">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card shadow-sm border-primary">
                    <div class="card-header">
                        <h5 class="mb-0">
                            Tracking Penelitian
                        </h5>
                    </div>
                    <div class="card-body">
                        <form wire:submit="search">
                            <div class="mb-3">
                                <label class="form-label">
                                    Nomor Permohonan
                                </label>
                                <input type="text" class="form-control" placeholder="PNL-2026-000001"
                                    wire:model="request_no">
                                @error('request_no')
                                    <small class="text-danger">
                                        {{ $message }}
                                    </small>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label class="form-label">
                                    Kode Tracking
                                </label>
                                <input type="text" class="form-control" placeholder="TRK-XXXX-XXXX"
                                    wire:model="tracking_token">
                                @error('tracking_token')
                                    <small class="text-danger">
                                        {{ $message }}
                                    </small>
                                @enderror
                            </div>
                            <button type="submit" class="btn btn-primary">
                                Cek Status
                            </button>
                        </form>
                    </div>
                </div>

                @if ($research)
                    {{-- <div id="result-card" x-init="$nextTick(() => {
                        document.getElementById('result-card')
                            ?.scrollIntoView({
                                behavior: 'smooth',
                                block: 'start'
                            });
                    })"> --}}
                    <div id="result-card">
                        <div class="card mt-4 shadow-sm border-primary">
                            <div class="card-header">
                                Informasi Penelitian
                            </div>
                            <div class="card-body">
                                <table class="table">
                                    <tr>
                                        <th width="250">
                                            Nomor Permohonan
                                        </th>
                                        <td>
                                            {{ $research->request_no }}
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>
                                            Judul
                                        </th>
                                        <td>
                                            {{ $research->title }}
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>
                                            Peneliti
                                        </th>
                                        <td>
                                            {{ $research->researcher_name }}
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>
                                            Institusi
                                        </th>
                                        <td>
                                            {{ $research->institution }}
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>
                                            Status Saat Ini
                                        </th>
                                        <td>
                                            <span
                                                class="badge bg-{{ \App\Models\ResearchRequest::actionColor($research->status) }}">
                                                {{ str($research->status)->replace('_', ' ')->upper() }}
                                            </span>
                                        </td>
                                    </tr>
                                    {{-- @json($research->histories) --}}
                                    @if ($research->histories && count($research->histories) > 0)
                                        @foreach ($research->histories as $history)
                                            @if ($history->new_status == $research->status)
                                                <tr>
                                                    <th>
                                                        Catatan Status
                                                    </th>
                                                    <td>
                                                        {!! nl2br(e($history->notes)) !!}
                                                    </td>
                                                </tr>
                                            @endif
                                        @endforeach
                                    @endif
                                </table>
                            </div>
                        </div>
                    </div>
                    {{-- @json($research->openFollowUp) --}}

                    @if ($research?->openFollowUp?->status == 'open')
                        <div class="card mt-3 border-warning">
                            <div class="card-header bg-warning">
                                Tindak Lanjut
                            </div>
                            <div class="card-body">
                                @foreach ($research->openFollowUp->messages as $message)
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
                                                        @if ($file->mime_type == 'application/pdf')
                                                            <a href="#"
                                                                wire:click="previewAttachment({{ $file->id }})"
                                                            @else <a
                                                                href="{{ route('peneliti.followup.attachment.download', $file) }}"
                                                                @endif
                                                                class="d-inline-flex align-items-center gap-2 text-decoration-none border rounded px-3 py-2 me-2 mb-2 bg-light">

                                                                <svg xmlns="http://www.w3.org/2000/svg" width="18"
                                                                    height="18" viewBox="0 0 24 24" fill="none"
                                                                    stroke="currentColor" stroke-width="2"
                                                                    stroke-linecap="round" stroke-linejoin="round"
                                                                    class="text-primary">
                                                                    <path stroke="none" d="M0 0h24v24H0z"
                                                                        fill="none" />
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
                                                                </div>

                                                            </a>
                                                        @endforeach
                                                </div>
                                            @endif
                                        </div>

                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                    @if ($research?->openFollowUp?->status == 'open')
                        <div class="card mt-3">
                            <div class="card-header">
                                Berikan Tanggapan
                            </div>
                            <div class="card-body">
                                @if (session()->has('success'))
                                    <div class="alert alert-success">
                                        {{ session('success') }}
                                    </div>
                                @endif
                                <div class="mb-3">
                                    <label class="form-label">
                                        Keterangan
                                    </label>
                                    <textarea class="form-control" rows="4" wire:model="message"></textarea>
                                    @error('message')
                                        <small class="text-danger">
                                            {{ $message }}
                                        </small>
                                    @enderror
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">
                                        Lampiran
                                    </label>
                                    <input type="file" class="form-control" wire:model="attachments" multiple
                                        accept=".pdf">
                                    <small>* File yang diupload dalam bentuk pdf dan ukuran maksimal 2MB</small>
                                    @error('attachments.*')
                                        <small class="text-danger">
                                            {{ $message }}
                                        </small>
                                    @enderror
                                </div>
                                @if ($attachments)
                                    <div class="mt-3">
                                        <label class="form-label">
                                            Jenis Dokumen
                                        </label>
                                        @foreach ($attachments as $index => $file)
                                            <div class="border rounded p-3 mb-2">
                                                <div class="fw-semibold">
                                                    {{ $file->getClientOriginalName() }}
                                                </div>
                                                <div class="mt-2">
                                                    <select class="form-select"
                                                        wire:model="attachmentTypes.{{ $index }}">
                                                        <option value=""> Lampiran Pendukung </option>
                                                        <option value="proposal"> Proposal Penelitian </option>
                                                        <option value="cover_letter"> Surat Pengantar </option>
                                                        <option value="cv"> CV Peneliti </option>
                                                        <option value="gcp"> Sertifikat GCP </option>
                                                        <option value="payment_proof"> Bukti Pembayaran </option>
                                                    </select>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                @endif
                                <button class="btn btn-primary" wire:click="sendFollowUp">
                                    Kirim Tanggapan
                                </button>
                            </div>
                        </div>
                        {{-- @else
                        <div class="alert alert-success mt-3 mb-0">
                            ✓ Tindak lanjut telah selesai.
                        </div> --}}
                    @endif
                @endif
            </div>

        </div>
    </div>

    <div class="modal fade" id="previewModal" tabindex="-1">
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
    </div>
</div>
@script
    <script>
        let previewModal = new bootstrap.Modal(
            document.getElementById('previewModal')
        );

        $wire.on('show-preview-modal', () => {
            previewModal.show();
        });
        $wire.on('scroll-to-result', () => {
            setTimeout(() => {
                document
                    .getElementById('result-card')
                    ?.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
            }, 300);
        });
    </script>
@endscript
