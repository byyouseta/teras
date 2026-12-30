<div>
    <div class="card shadow-sm">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">
                Master Dokumen Penelitian
            </h5>
            <button class="btn btn-primary btn-sm" wire:click="create">
                Tambah
            </button>
        </div>
        <div class="card-body">
            <div class="mb-3">
                <input type="text" class="form-control" placeholder="Cari..." wire:model.live.debounce.300ms="search">
            </div>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Urut</th>
                            <th>Kode</th>
                            <th>Nama</th>
                            <th>Tahap</th>
                            <th>Template</th>
                            <th>Wajib</th>
                            <th>Status</th>
                            <th width="120"></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($documents as $document)
                            <tr>
                                <td>
                                    {{ $document->sort_order }}
                                </td>
                                <td>
                                    <code>
                                        {{ $document->code }}
                                    </code>
                                </td>
                                <td>
                                    <strong>
                                        {{ $document->name }}
                                    </strong>
                                    <br>
                                    @if ($document->required)
                                        <span class="badge bg-danger">
                                            Wajib
                                        </span>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge bg-info">
                                        {{ Str::headline($document->stage) }}
                                    </span>
                                </td>
                                <td>
                                    @if ($document->template_path)
                                        <a href="{{ route('master-research-document.download', $document->id) }}"
                                            target="_blank">
                                            Download
                                        </a>
                                    @else
                                        -
                                    @endif
                                </td>
                                <td>
                                    @if ($document->is_active)
                                        <span class="badge bg-success">
                                            Aktif
                                        </span>
                                    @else
                                        <span class="badge bg-secondary">
                                            Nonaktif
                                        </span>
                                    @endif
                                </td>

                                <td>
                                    <button class="btn btn-warning btn-sm" wire:click="edit({{ $document->id }})">
                                        Edit
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7">
                                    Belum ada data.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="modal fade @if ($showModal) show d-block @endif"
        @if ($showModal) style="background:rgba(0,0,0,.5)" @endif>

        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5>
                        Dokumen
                    </h5>
                    <button type="button" class="btn-close" wire:click="closeModal">
                    </button>
                </div>

                <div class="modal-body">

                    <div class="mb-3">

                        <label>Kode</label>

                        <input class="form-control @error('code') is-invalid @enderror" wire:model="code">
                        @error('code')
                            <div class="text-danger">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>

                    <div class="mb-3">

                        <label>Nama</label>

                        <input class="form-control @error('name') is-invalid @enderror" wire:model="name">
                        @error('name')
                            <div class="text-danger">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div class="mb-3">

                        <label>Tahap</label>

                        <select class="form-select @error('stage') is-invalid @enderror" wire:model="stage">

                            <option value="submission">

                                Submission

                            </option>

                            <option value="verification">

                                Verification

                            </option>

                            <option value="ethical_review">

                                Ethical Review

                            </option>

                            <option value="research">

                                Research

                            </option>

                            <option value="final_report">

                                Final Report

                            </option>

                        </select>
                        @error('stage')
                            <div class="text-danger">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div class="row">

                        <div class="col-md-6">

                            <label>Urutan</label>

                            <input type="number" class="form-control @error('sort_order') is-invalid @enderror"
                                wire:model="sort_order">
                            @error('sort_order')
                                <div class="text-danger">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>

                        <div class="col-md-6 d-flex align-items-end">

                            <div class="form-check">

                                <input type="checkbox" class="form-check-input" wire:model="required">

                                <label class="form-check-label">

                                    Wajib

                                </label>

                            </div>

                        </div>

                    </div>

                    <div class="mt-3">

                        <label>Template</label>

                        <input type="file" class="form-control @error('template') is-invalid @enderror"
                            wire:model="template" accept=".doc,.docx,.pdf">
                        @error('template')
                            <div class="text-danger">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>

                </div>

                <div class="modal-footer">

                    <button class="btn btn-secondary" wire:click="closeModal">

                        Batal

                    </button>

                    <button class="btn btn-primary" wire:click="save">

                        Simpan

                    </button>

                </div>

            </div>

        </div>

    </div>
</div>
