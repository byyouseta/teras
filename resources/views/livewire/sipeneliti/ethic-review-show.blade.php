<div>
    <div class="row">
        {{-- Kolom kiri --}}
        <div class="col-lg-8">

            {{-- Informasi Penelitian --}}
            <div class="card shadow-sm mb-3">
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
                        <div>
                            <span class="badge bg-{{ $researchRequest->statusColor }}">
                                {{ $researchRequest->statusLabel }}
                            </span>
                        </div>
                    </div>

                    <hr>

                    <table class="table table-sm mb-0">
                        <tr>
                            <th width="200">Peneliti</th>
                            <td>{{ $researchRequest->researcher_name }}</td>
                        </tr>
                        <tr>
                            <th>Institusi</th>
                            <td>{{ $researchRequest->institution }}</td>
                        </tr>
                    </table>
                </div>
            </div>


            {{-- Persyaratan Etik --}}
            <div class="card shadow-sm mb-3">
                <div class="card-header">
                    Persyaratan Etik
                </div>
                <div class="card-body">
                    @foreach ($researchRequest->requiredEthicDocuments() as $type => $label)
                        @php
                            $document = $researchRequest->documents->where('document_type', $type)->first();
                        @endphp
                        <div class="border rounded p-3 mb-2">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <strong>
                                        {{ $label }}
                                    </strong>
                                    <br>
                                    @if ($document)
                                        <small class="text-success">
                                            ✓ Sudah diupload
                                        </small>
                                    @else
                                        <small class="text-warning">
                                            Menunggu upload
                                        </small>
                                    @endif
                                </div>
                                @if ($document)
                                    <div>
                                        <button class="btn btn-sm btn-outline-primary"
                                            wire:click="previewDocument({{ $document->id }})">
                                            Lihat
                                        </button>
                                    </div>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- Komunikasi --}}
            @if ($researchRequest->openFollowUp)
                <div class="card shadow-sm">
                    <div class="card-header">
                        Komunikasi dengan Peneliti
                    </div>
                    <div class="card-body">
                        @foreach ($researchRequest->openFollowUp->messages as $message)
                            <div
                                class="mb-3 d-flex {{ $message->sender == 'admin' ? 'justify-content-start' : 'justify-content-end' }}">
                                <div class="p-3 rounded shadow-sm
                                {{ $message->sender == 'admin' ? 'bg-light' : 'bg-primary text-white' }}"
                                    style="max-width:75%;">
                                    <div class="small mb-2">
                                        {{ $message->created_at->format('d-m-Y H:i') }}
                                    </div>
                                    {!! nl2br(e($message->message)) !!}
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>

        {{-- Kolom kanan --}}
        <div class="col-lg-4">
            {{-- Dokumen hasil review --}}
            <div class="card shadow-sm mb-3">
                <div class="card-header">
                    Dokumen Hasil Review Etik
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label">
                            Berita Acara Etik
                        </label>
                        <input type="file" class="form-control" wire:model="beritaAcaraFile">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">
                            Surat Keterangan Etik
                        </label>
                        <input type="file" class="form-control" wire:model="suratEtikFile">
                    </div>
                </div>
            </div>
            {{-- Tindakan --}}
            <div class="card shadow-sm">
                <div class="card-header">
                    Tindakan
                </div>
                <div class="card-body d-grid gap-2">
                    <button class="btn btn-warning" wire:click="openRevisionModal">
                        Perlu Revisi
                    </button>
                    <button class="btn btn-success" wire:click="approveEthic">
                        Setujui Review Etik
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
