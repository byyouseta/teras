<div>
    <!-- Pesan Flash Notification -->
    @if (session()->has('message'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('message') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    {{-- <div class="d-flex justify-content-between align-items-center mb-4">
        <!-- Filter Name -->
        <input type="text" class="form-control" wire:model.live="filterName" placeholder="Cari nama mahasiswa..."
            style="width: 410px;">
        <div>
            <h4 class="mb-1">Persetujuan Monitoring</h4>
            <p class="text-muted mb-0">Kelola dan tinjau pengajuan monitoring dari mahasiswa bimbingan Anda.</p>
        </div>

        <!-- Filter Status -->
        <div class="d-flex align-items-center gap-2">
            <select class="form-select" wire:model.live="filterStatus" style="width: 160px;">
                <option value="all">Semua Status</option>
                <option value="pending">Belum Dikonfirmasi</option>
                <option value="confirmed">Disetujui</option>
            </select>
        </div>
    </div> --}}

    <div class="row mb-3">
        <div class="col-md-4">
            <input type="text" class="form-control" wire:model.live.debounce.300ms="filterName"
                placeholder="Cari nama mahasiswa..." ">
        </div>
        <div class="col-md-3">
            <select class="form-select" wire:model.live="filterStatus">
                <option value="all">Semua Status</option>
                <option value="pending">Belum Dikonfirmasi</option>
                <option value="confirmed">Disetujui</option>
            </select>
        </div>
    </div>

    <!-- Tabel Monitoring Sisi Supervisor -->
    <div class="card shadow-sm border-0">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Mahasiswa</th>
                            <th>Tanggal Input</th>
                            <th>Judul Kegiatan</th>
                            <th>Status</th>
                            <th>Catatan Supervisor</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                              @forelse ($this->monitorings as $item)
            <tr>
                <td>
                    <strong>{{ $item->researchRequest->researcher_name ?? 'Mahasiswa' }}</strong>
                    <small class="text-muted d-block">{{ $item->researchRequest->request_no ?? '' }}</small>
                </td>
                <td>{{ $item->created_at->format('d M Y, H:i') }}</td>
                <td>
                    <span class="fw-semibold">{{ $item->activity_title }}</span>
                    <small class="text-muted d-block text-truncate" style="max-width: 250px;">
                        {{ $item->result }}
                    </small>
                </td>
                <td>
                    @if ($item->status === 'waiting')
                        <span class="badge bg-warning text-dark">Menunggu</span>
                    @elseif ($item->status === 'approved')
                        <span class="badge bg-success">Disetujui</span>
                    @endif
                </td>
                <td>
                    <small class="text-muted">
                        {{ $item->feedback ?: '-' }}
                    </small>
                </td>
                <td class="text-center">
                    <div class="btn-group btn-group-sm" role="group">
                        <!-- Tombol Setujui -->
                        <button class="btn btn-outline-success me-1"
                            wire:click="openActionModal({{ $item->id }}, 'confirmed')" title="Setujui Monitoring">
                            <i class="ti ti-check"></i> Setujui
                        </button>

                        <!-- Tombol Tunggu -->
                        <button class="btn btn-outline-danger"
                            wire:click="openActionModal({{ $item->id }}, 'waiting')" title="Tunggu Monitoring">
                            <i class="ti ti-x"></i> Tunggu
                        </button>
                    </div>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="6" class="text-center py-4 text-muted">
                    Belum ada pengajuan monitoring.
                </td>
            </tr>
            @endforelse
            </tbody>
            </table>
        </div>
    </div>

    @if ($this->monitorings->hasPages())
        <!-- Paginasi -->
        <div class="card-footer bg-white border-0 pt-3">
            {{ $this->monitorings->links() }}
        </div>
    @endif
</div>

<!-- Modal Konfirmasi & Feedback -->
@if ($showActionModal)
    <div class="modal fade show d-block" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div
                    class="modal-header {{ $actionType === 'confirmed' ? 'bg-success text-white' : 'bg-danger text-white' }}">
                    <h5 class="modal-title">
                        {{ $actionType === 'confirmed' ? 'Setujui Monitoring' : 'Tolak Monitoring' }}
                    </h5>
                    <button type="button" class="btn-close btn-close-white" wire:click="closeActionModal"></button>
                </div>
                <div class="modal-body">
                    @if ($selectedMonitoring)
                        <!-- Ringkasan Info Kegiatan -->
                        <div class="p-3 mb-3 bg-light rounded">
                            <small class="text-muted d-block">Mahasiswa:</small>
                            <strong>{{ $selectedMonitoring->researchRequest->researcher_name ?? '-' }}</strong>

                            <small class="text-muted d-block mt-2">Judul Kegiatan:</small>
                            <p class="mb-1 fw-semibold">{{ $selectedMonitoring->activity_title }}</p>

                            <small class="text-muted d-block">Hasil:</small>
                            <p class="mb-0 text-secondary" style="white-space: pre-line;">
                                {{ $selectedMonitoring->result }}</p>
                        </div>
                    @endif

                    <!-- Form Catatan/Feedback -->
                    <div class="mb-3">
                        <label class="form-label fw-bold">Catatan / Umpan Balik (Opsional)</label>
                        <textarea class="form-control @error('feedback') is-invalid @enderror" rows="3" wire:model="feedback"
                            placeholder="Berikan saran, masukan, atau alasan penolakan..."></textarea>
                        @error('feedback')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" wire:click="closeActionModal">
                        Batal
                    </button>
                    <button type="button" class="btn {{ $actionType === 'confirmed' ? 'btn-success' : 'btn-danger' }}"
                        wire:click="saveAction">
                        Simpan Keputusan
                    </button>
                </div>
            </div>
        </div>
    </div>
@endif
</div>
