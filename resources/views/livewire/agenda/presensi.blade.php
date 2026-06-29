<div>
    @if (session()->has('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if (session()->has('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    <div class="card">
        <div class="card-header">
            <div class="float-start">
                <h5>Presensi Agenda</h5>
            </div>
            <div class="float-end">
                <div class="row g-3">
                    <div class="col-auto">
                        <div class="input-group input-group-sm mb-1">
                            <div class="input-group-text">
                                <input class="form-check-input" type="checkbox" value="" id="checkToday"
                                    wire:click="toggleToday">
                                <label class="form-check-label ms-1" for="checkToday">
                                    Today
                                </label>
                            </div>
                            <div class="input-group-text">
                                <input class="form-check-input mt-0" type="checkbox" id="periodeCheck"
                                    wire:model.live.debounce.300ms="enablePeriode"
                                    aria-label="Checkbox for following text input" wire:click="enableStatusPeriode">
                                <label for="periode" class="ms-1">Periode</label>
                            </div>
                            <input type="text" class="form-control form-control-sm" id="periodeInput"
                                placeholder="Periode" name="periode" wire:model.live.debounce.300ms="periode"
                                {{ $enablePeriode ? '' : 'disabled' }} style="max-width: 75px;" />
                        </div>
                    </div>

                </div>
            </div>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover table-sm">
                    <thead>
                        <tr class="text-center">
                            <th style="width: 20%;">Nama Agenda</th>
                            <th style="width: 10%;">Tanggal</th>
                            <th style="width: 10%;">Waktu Mulai</th>
                            <th style="width: 10%;">Waktu Selesai</th>
                            <th style="width: 10%;">Tempat</th>
                            <th style="width: 10%;">Status Presensi</th>
                            <th style="width: 10%;">Waktu Presensi</th>
                            <th style="width: 10%;">Pengundang</th>
                            <th style="width: 10%;"> Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                            $now = \Carbon\Carbon::now()->format('Y-m-d');
                        @endphp
                        @forelse ($agendas as $a)
                            <tr>
                                <td>{{ $a->nama_agenda }}</td>
                                <td class="text-center">{{ \Carbon\Carbon::parse($a->tanggal)->format('d M Y') }}</td>
                                <td class="text-center">{{ \Carbon\Carbon::parse($a->waktu_mulai)->format('H:i') }}</td>
                                <td class="text-center">{{ \Carbon\Carbon::parse($a->waktu_selesai)->format('H:i') }}
                                </td>
                                <td>{{ $a->ruangan->nama ?? '' }}</td>
                                <td class="text-center">
                                    @if ($a->pivot->presensi == 'sudah')
                                        <span class="badge rounded-pill text-bg-success">
                                        @else
                                            <span class="badge rounded-pill text-bg-danger">
                                    @endif
                                    {{ $a->pivot->presensi }}</span>
                                </td>
                                <td class="text-center">
                                    {{ $a->pivot->presensi_at ? \Carbon\Carbon::parse($a->pivot->presensi_at)->format('H:i:s') : '' }}
                                </td>
                                <td>
                                    {{ $a->pengundang }}
                                </td>
                                <td class="text-center">
                                    <div class="btn-group">
                                        <button class="btn btn-info btn-sm" data-toggle="tooltip"
                                            data-placement="bottom" title="Undangan"
                                            wire:click="undangan({{ $a->id }})" wire:loading.attr="disabled"
                                            wire:target="undangan({{ $a->id }})">

                                            {{-- Icon normal --}}
                                            <span wire:loading.remove wire:target="undangan({{ $a->id }})">
                                                <i class="ti ti-file-text"></i>
                                            </span>

                                            {{-- Loading spinner --}}
                                            <span wire:loading wire:target="undangan({{ $a->id }})">
                                                <span class="spinner-border spinner-border-sm"></span>
                                            </span>

                                        </button>

                                        <button type="button" class="btn btn-success btn-sm" data-bs-toggle="modal"
                                            data-bs-target="#modalPresensi"
                                            wire:click="cekPresensi({{ $a->id }})" wire:loading.attr="disabled"
                                            wire:target="cekPresensi({{ $a->id }})" title="Presensi">

                                            <i class="ti ti-signature"></i>
                                        </button>
                                    </div>
                                </td>

                            </tr>
                        @empty
                            <tr>
                                <td colspan="10" class="text-center">Belum ada data agenda yang dibuat</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
                <div class="mt-4">
                    {{ $agendas->links(data: ['scrollTo' => false]) }}
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Preview Undangan -->
    <div wire:ignore.self class="modal fade" id="modalUndangan" tabindex="-1">
        <div class="modal-dialog modal-xl" style="height: 90vh;">
            <div class="modal-content" style="height: 100%;">
                <div class="modal-header">
                    <h5 class="modal-title">Preview Undangan</h5>
                    <div class="d-flex justify-content-end gap-2">
                        {{-- <button class="btn btn-danger btn-sm" wire:loading.attr="disabled">
                            <i class="ti ti-trash"></i>
                        </button> --}}
                        <button class="btn btn-secondary btn-sm" data-bs-dismiss="modal">
                            <i class="ti ti-x align-middle"></i>
                        </button>
                    </div>
                </div>
                <div class="modal-body" style="height: 100%;">
                    <iframe src="{{ $undanganUrl }}" style="width:100%;height:100%;" frameborder="0"></iframe>
                </div>
            </div>
        </div>
    </div>

    {{-- Modal Presensi --}}
    <div wire:ignore.self class="modal fade" id="modalPresensi" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title">Presensi</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body text-center">

                    @if ($statusPresensi === 'valid')
                        <div class="alert alert-success">
                            {{ $pesanPresensi }}
                        </div>
                    @elseif ($statusPresensi === 'done')
                        <div class="alert alert-info">
                            {{ $pesanPresensi }}
                        </div>
                    @elseif ($statusPresensi === 'expired')
                        <div class="alert alert-danger">
                            {{ $pesanPresensi }}
                        </div>
                    @endif

                </div>

                <div class="modal-footer">

                    @if ($statusPresensi === 'valid')
                        <button class="btn btn-success" wire:click="submitPresensi">
                            Presensi Sekarang
                        </button>
                    @endif

                    <button class="btn btn-secondary" data-bs-dismiss="modal">
                        Tutup
                    </button>

                </div>

            </div>
        </div>
    </div>
</div>

@push('header')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/themes/light.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/plugins/monthSelect/style.css">
@endpush

@push('scripts')
    <!-- Flatpickr JS -->
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <!-- Plugin Month Select -->
    <script src="https://cdn.jsdelivr.net/npm/flatpickr/dist/l10n/id.js"></script> <!-- Bahasa Indonesia -->
    <script src="https://cdn.jsdelivr.net/npm/flatpickr/dist/plugins/monthSelect/index.js"></script>

    <script>
        flatpickr("#periodeInput", {
            locale: "id", // Aktifkan Bahasa Indonesia
            plugins: [
                new monthSelectPlugin({
                    shorthand: true, // Jan, Feb, ...
                    dateFormat: "Y-m", // Format yang dikirim ke backend: 2025-07
                    altFormat: "F Y" // Format yang ditampilkan ke user: July 2025
                })
            ]
        });
    </script>

    <script>
        function inisialisasiFlatpickr() {
            flatpickr("#periodeInput", {
                locale: "id", // Aktifkan Bahasa Indonesia
                plugins: [
                    new monthSelectPlugin({
                        shorthand: true, // Jan, Feb, ...
                        dateFormat: "Y-m", // Format yang dikirim ke backend: 2025-07
                        altFormat: "F Y" // Format yang ditampilkan ke user: July 2025
                    })
                ]
            });

            flatpickr("#modalTanggal", {
                dateFormat: "Y-m-d"
            });
        }
    </script>

    <script>
        window.addEventListener('show-undangan-modal', () => {
            let modal = new bootstrap.Modal(document.getElementById('modalUndangan'));
            modal.show();
        });
    </script>
@endpush
