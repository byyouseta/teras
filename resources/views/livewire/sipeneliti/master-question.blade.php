<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Master Pertanyaan Survey</h5>

        @if (!$enableEdit)
            <button class="btn btn-primary btn-sm" wire:click="tambah">
                <i class="fas fa-plus"></i> Tambah
            </button>
        @endif
    </div>

    <div class="card-body">

        @if ($enableEdit)

            <div class="form-group">
                <label>No Urut</label>
                <input type="number" class="form-control" wire:model.defer="orderNo">
                @error('orderNo')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="form-group mt-2">
                <label>Pertanyaan</label>
                <textarea class="form-control" rows="3" wire:model.defer="question"></textarea>
                @error('question')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="form-group mt-2">
                <label>Tipe</label>

                <select class="form-control" wire:model="type">

                    <option value="option">
                        Pilihan
                    </option>

                    <option value="textarea">
                        Isian Bebas
                    </option>

                </select>
            </div>

            <div class="form-group mt-2">

                <label>

                    <input type="checkbox" wire:model="required">

                    Wajib Diisi

                </label>

            </div>

            <div class="form-group">

                <label>

                    <input type="checkbox" wire:model="active">

                    Aktif

                </label>

            </div>

            {{-- OPTION --}}
            @if ($type == 'option')

                <hr>

                <div class="d-flex justify-content-between mb-2">

                    <strong>Pilihan Jawaban</strong>

                    <button class="btn btn-success btn-sm" wire:click="addOption">

                        Tambah Pilihan

                    </button>

                </div>

                @foreach ($options as $index => $option)
                    <div class="card mb-2">

                        <div class="card-body">

                            <div class="row">

                                <div class="col-md-7">

                                    <label>Jawaban</label>

                                    <input type="text" class="form-control"
                                        wire:model.defer="options.{{ $index }}.answer">

                                </div>

                                <div class="col-md-3">

                                    <label>Skor</label>

                                    <input type="number" class="form-control"
                                        wire:model.defer="options.{{ $index }}.score">

                                </div>

                                <div class="col-md-2 d-flex align-items-end">

                                    <button class="btn btn-danger w-100" wire:click="removeOption({{ $index }})">

                                        Hapus

                                    </button>

                                </div>

                            </div>

                        </div>

                    </div>
                @endforeach

            @endif

            <hr>

            <button class="btn btn-success" wire:click="saveQuestion">

                Simpan

            </button>

            <button class="btn btn-secondary" wire:click="batal">

                Batal

            </button>
            <div class="d-flex justify-content-end">
                @session('success')
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endsession
                @error('any')
                    <div class="alert alert-danger">
                        {{ $message }}
                    </div>
                @enderror
            </div>
        @else
            <table class="table table-bordered">

                <thead>

                    <tr>

                        <th width="60">No</th>

                        <th>Pertanyaan</th>

                        <th width="120">Tipe</th>

                        <th width="80">Status</th>

                        <th width="150">Aksi</th>

                    </tr>

                </thead>

                <tbody>

                    @forelse($questions as $row)
                        <tr>

                            <td>{{ $row->order_no }}</td>

                            <td>{{ $row->question }}</td>

                            <td>{{ ucfirst($row->type) }}</td>

                            <td>
                                @if ($row->active)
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

                                <button class="btn btn-warning btn-sm" wire:click="edit({{ $row->id }})">

                                    Edit

                                </button>

                                <button class="btn btn-danger btn-sm" wire:click="hapus({{ $row->id }})">

                                    Hapus

                                </button>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="5" class="text-center">

                                Belum ada data

                            </td>

                        </tr>
                    @endforelse

                </tbody>

            </table>

        @endif

    </div>

</div>
