<div>
    <div class="card shadow-sm">

        <div class="card-header d-flex justify-content-between align-items-center">

            <h5 class="mb-0">
                Master Template Review Etik
            </h5>

            <button class="btn btn-primary btn-sm" wire:click="create">

                <i class="bi bi-plus-circle"></i>

                Tambah Root

            </button>

        </div>

        <div class="card-body">

            @forelse($templates as $template)

                <div class="border rounded shadow-sm mb-3">

                    <div class="p-3">

                        <div class="d-flex justify-content-between">

                            <div class="flex-grow-1">

                                <h5 class="mb-1">

                                    {{ $template->number }}

                                    {{ $template->title }}

                                </h5>

                                @if ($template->description)
                                    <div class="text-muted small">

                                        {!! nl2br(e($template->description)) !!}

                                    </div>
                                @endif

                                <div class="mt-2">

                                    @if ($template->has_assessment)
                                        <span class="badge bg-primary">

                                            Dinilai

                                        </span>
                                    @endif

                                    @if ($template->is_active)
                                        <span class="badge bg-success">

                                            Aktif

                                        </span>
                                    @else
                                        <span class="badge bg-secondary">

                                            Non Aktif

                                        </span>
                                    @endif

                                </div>

                            </div>

                            <div class="text-end">

                                <button class="btn btn-warning btn-sm" wire:click="edit({{ $template->id }})">

                                    <i class="ti ti-pencil"></i>

                                </button>

                                <button class="btn btn-info btn-sm" wire:click="createChild({{ $template->id }})">

                                    <i class="ti ti-plus"></i>

                                </button>

                                <button class="btn btn-danger btn-sm" wire:click="delete({{ $template->id }})"
                                    wire:confirm="Hapus template ini?">

                                    <i class="ti ti-trash"></i>

                                </button>

                            </div>

                        </div>

                    </div>

                    @if ($template->children->count())
                        <div class="border-top bg-light">

                            @foreach ($template->children as $child)
                                <div class="p-3 border-bottom">

                                    <div class="d-flex justify-content-between">

                                        <div class="flex-grow-1">

                                            <strong>

                                                {{ $child->number }}

                                                {{ $child->title }}

                                            </strong>

                                            @if ($child->description)
                                                <div class="small text-muted mt-1">

                                                    {!! nl2br(e($child->description)) !!}

                                                </div>
                                            @endif

                                            <div class="mt-2">

                                                @if ($child->has_assessment)
                                                    <span class="badge bg-primary">

                                                        Dinilai

                                                    </span>
                                                @endif

                                                @if ($child->is_active)
                                                    <span class="badge bg-success">

                                                        Aktif

                                                    </span>
                                                @else
                                                    <span class="badge bg-secondary">

                                                        Non Aktif

                                                    </span>
                                                @endif

                                            </div>

                                        </div>

                                        <div>

                                            <button class="btn btn-warning btn-sm"
                                                wire:click="edit({{ $child->id }})">

                                                <i class="ti ti-edit"></i>

                                            </button>

                                            <button class="btn btn-danger btn-sm"
                                                wire:click="delete({{ $child->id }})" wire:confirm="Hapus item ini?">

                                                <i class="ti ti-trash"></i>

                                            </button>

                                        </div>

                                    </div>

                                </div>
                            @endforeach

                        </div>
                    @endif

                </div>

            @empty

                <div class="alert alert-light mb-0">

                    Belum ada template review etik.

                </div>

            @endforelse

        </div>

    </div>
    <div class="modal fade @if ($showModal) show d-block @endif" tabindex="-1"
        @if ($showModal) style="background:rgba(0,0,0,.5)" @endif>

        <div class="modal-dialog modal-lg">

            <div class="modal-content">

                <div class="modal-header">

                    <h5 class="modal-title">

                        {{ $isEdit ? 'Edit Template' : 'Tambah Template' }}

                    </h5>

                    <button type="button" class="btn-close" wire:click="$set('showModal',false)">
                    </button>

                </div>

                <div class="modal-body">

                    <div class="row">

                        <div class="col-md-3">

                            <label>Nomor</label>

                            <input type="text" class="form-control" wire:model.defer="number">

                        </div>

                        <div class="col-md-9">

                            <label>Judul</label>

                            <input type="text" class="form-control" wire:model.defer="title">

                        </div>

                    </div>

                    <div class="mt-3">

                        <label>Deskripsi</label>

                        <textarea rows="5" class="form-control" wire:model.defer="description"></textarea>

                    </div>

                    <div class="row mt-3">

                        <div class="col-md-3">

                            <label>Urutan</label>

                            <input type="number" class="form-control" wire:model.defer="sort_order">

                        </div>

                        <div class="col-md-9">

                            <div class="form-check mt-4">

                                <input class="form-check-input" type="checkbox" wire:model="has_assessment">

                                <label class="form-check-label">

                                    Ada Penilaian

                                </label>

                            </div>

                            <div class="form-check">

                                <input class="form-check-input" type="checkbox" wire:model="is_active">

                                <label class="form-check-label">

                                    Aktif

                                </label>

                            </div>

                        </div>

                    </div>

                </div>

                <div class="modal-footer">

                    <button class="btn btn-secondary" wire:click="$set('showModal',false)">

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
