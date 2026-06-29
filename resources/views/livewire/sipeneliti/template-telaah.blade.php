<div>
    <div class="card shadow-sm">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">
                Master Template Telaah
            </h5>

            <button class="btn btn-primary btn-sm" wire:click="create">
                <i class="bi bi-plus-circle"></i>
                Tambah Template
            </button>
        </div>

        <div class="card-body">

            @if (session()->has('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            <div class="mb-3">
                <input type="text" class="form-control" placeholder="Cari Template..."
                    wire:model.live.debounce.300ms="search">
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th width="50">#</th>
                            <th width="80">Urut</th>
                            <th>Judul</th>
                            <th width="120">Status</th>
                            <th width="170" class="text-center">
                                Aksi
                            </th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse ($templates as $template)
                            <tr>
                                <td>
                                    {{ $loop->iteration }}
                                </td>
                                <td>
                                    {{ $template->sort_order }}
                                </td>
                                <td>
                                    <div class="fw-semibold">
                                        {{ $template->title }}
                                    </div>
                                    @if ($template->description)
                                        <small class="text-muted">
                                            {{ $template->description }}
                                        </small>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge bg-{{ $template->is_active ? 'success' : 'secondary' }}"
                                        style="cursor:pointer" wire:click="toggleStatus({{ $template->id }})">
                                        {{ $template->is_active ? 'Aktif' : 'Non Aktif' }}
                                    </span>
                                </td>
                                <td class="text-center">
                                    <button class="btn btn-warning btn-sm" wire:click="edit({{ $template->id }})">
                                        <i class="ti ti-pencil"></i>
                                    </button>
                                    <button class="btn btn-danger btn-sm"
                                        wire:click="confirmDelete({{ $template->id }})"
                                        onclick="return confirm('Hapus template ini?')">
                                        <i class="ti ti-trash"></i>
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted">
                                    Belum ada template telaah.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Modal --}}
    <div class="modal fade @if ($showModal) show d-block @endif" tabindex="-1"
        @if ($showModal) style="background:rgba(0,0,0,.5)" @endif>
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
                        {{ $templateId ? 'Edit Template' : 'Tambah Template' }}
                    </h5>
                    <button type="button" class="btn-close" wire:click="resetForm">
                    </button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">
                            Judul
                        </label>
                        <input type="text" class="form-control @error('title') is-invalid @enderror"
                            wire:model="title">
                        @error('title')
                            <small class="text-danger">
                                {{ $message }}
                            </small>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label">
                            Deskripsi
                        </label>
                        <textarea rows="4" class="form-control @error('description') is-invalid @enderror" wire:model="description"></textarea>
                        @error('description')
                            <small class="text-danger">
                                {{ $message }}
                            </small>
                        @enderror
                    </div>
                    <div class="row">
                        <div class="col-md-4">
                            <label class="form-label">
                                Urutan
                            </label>
                            <input type="number" class="form-control @error('sort_order') is-invalid @enderror"
                                wire:model="sort_order">
                            @error('sort_order')
                                <small class="text-danger">
                                    {{ $message }}
                                </small>
                            @enderror
                        </div>
                        <div class="col-md-8 d-flex align-items-end">
                            <div class="form-check">
                                <input type="checkbox" class="form-check-input" id="is_active" wire:model="is_active">
                                <label class="form-check-label" for="is_active">
                                    Aktif
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" wire:click="resetForm">
                        Batal
                    </button>
                    <button class="btn btn-primary" wire:click="save">
                        <i class="ti ti-check-circle"></i>
                        Simpan
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
