<div>
    <div class="row mb-3">
        <div class="col-md-4">
            <input type="text" class="form-control" placeholder="Cari nomor, judul, peneliti..."
                wire:model.live.debounce.500ms="search">
        </div>
        <div class="col-md-3">
            <select class="form-select" wire:model.live="status">
                <option value=""> Semua Status </option>
                <option value="submitted"> Submitted </option>
                <option value="verification"> Verification </option>
                <option value="ethic_review"> Ethic Review </option>
                <option value="revision"> Revision </option>
                <option value="approved"> Approved </option>
                <option value="active"> Active </option>
                <option value="finished"> Finished </option>
            </select>
        </div>
    </div>
    <div class="card">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover table-sm">
                    <thead>
                        <tr>
                            <th>No Permohonan</th>
                            <th>Judul</th>
                            <th>Peneliti</th>
                            <th>Tipe Peneliti</th>
                            <th>Status</th>
                            <th>Tanggal</th>
                            <th>Follow Up</th>
                            <th width="120">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($this->researches as $research)
                            <tr>
                                <td> {{ $research->request_no }} </td>
                                <td> {{ Str::limit($research->title, 60) }} </td>
                                <td> {{ $research->researcher_name }} </td>
                                <td> {{ $research->submission_type == 'clinical'? 'Klinis':'Non Klinis' }} </td>
                                <td>
                                    <span class="badge bg-{{ $research->status_color }}">
                                        {{ $research->status_label }}
                                    </span>
                                </td>
                                <td> {{ $research->created_at->format('d-m-Y') }} </td>
                                <td>
                                    @if ($research->openFollowUp)
                                        <span class="badge bg-{{ $research->followUpBadgeColor }}">
                                            {{ $research->followUpBadgeLabel }}
                                        </span>
                                    @else
                                        <span class="badge bg-secondary">
                                            None
                                        </span>
                                    @endif
                                    @if ($research->status === 'approved')
                                        <span class="badge bg-warning text-dark blink-soft">
                                            <i class="ti ti-bell"></i>
                                            Surat Etik Terbit
                                        </span>
                                    @endif

                                    @if ($research->activePayment?->status === 'paid' && $research->status === 'payment')
                                        <span class="badge bg-warning text-dark blink-soft">
                                            <i class="ti ti-bell"></i>
                                            Pembayaran Diterima
                                        </span>
                                    @endif
                                    @if ($research->survey?->status === 'submitted' && $research->status === 'final_report')
                                        <span class="badge bg-warning text-dark blink-soft">
                                            <i class="ti ti-bell"></i>
                                            Survey Diterima
                                        </span>
                                    @endif
                                </td>
                                <td>
                                    <div class="d-flex gap-2">
                                        <a href="{{ route('research.show', Crypt::encryptString($research->id)) }}"
                                            class="btn btn-sm btn-primary" title="Lihat Detail">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20"
                                                viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                class="icon icon-tabler icons-tabler-outline icon-tabler-list-details">
                                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                <path d="M13 5h8" />
                                                <path d="M13 9h5" />
                                                <path d="M13 15h8" />
                                                <path d="M13 19h5" />
                                                <path
                                                    d="M3 5a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v4a1 1 0 0 1 -1 1h-4a1 1 0 0 1 -1 -1l0 -4" />
                                                <path
                                                    d="M3 15a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v4a1 1 0 0 1 -1 1h-4a1 1 0 0 1 -1 -1l0 -4" />
                                            </svg>
                                        </a>
                                        <button type="button" class="btn btn-sm btn-info" title="Kirim Tracking URL"
                                            wire:click="openTrackingModal({{ $research->id }})">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20"
                                                viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                class="icon icon-tabler icons-tabler-outline icon-tabler-mail-fast">
                                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                <path d="M3 7h3" />
                                                <path d="M3 11h2" />
                                                <path
                                                    d="M9.02 8.801l-.6 6a2 2 0 0 0 1.99 2.199h7.98a2 2 0 0 0 1.99 -1.801l.6 -6a2 2 0 0 0 -1.99 -2.199h-7.98a2 2 0 0 0 -1.99 1.801" />
                                                <path d="M9.8 7.5l2.982 3.28a3 3 0 0 0 4.238 .202l3.28 -2.982" />
                                            </svg>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center">
                                    Tidak ada data.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-3">
                {{ $this->researches->links() }}
            </div>
        </div>
    </div>

    @if ($showTrackingModal)

        <div class="modal fade show d-block" tabindex="-1" style="background: rgba(0,0,0,.5);" wire:ignore.self>

            <div class="modal-dialog modal-dialog-centered">

                <div class="modal-content">

                    <div class="modal-header">

                        <h5 class="modal-title">
                            <i class="ti ti-link me-1"></i>
                            Kirim Tracking URL
                        </h5>

                        <button type="button" class="btn-close" wire:click="$set('showTrackingModal', false)">
                        </button>

                    </div>

                    <div class="modal-body">

                        @php
                            $trackingResearch = $this->researches->firstWhere('id', $trackingRequestId);
                        @endphp

                        @if ($trackingResearch)

                            <div class="mb-3">

                                <div class="fw-semibold">
                                    {{ $trackingResearch->researcher_name }}
                                </div>

                                <small class="text-muted">
                                    {{ $trackingResearch->request_no }}
                                </small>

                            </div>

                            <div class="alert alert-info">

                                <i class="ti ti-info-circle me-1"></i>

                                Pilih metode pengiriman untuk mengirimkan
                                kembali informasi tracking penelitian kepada peneliti.

                            </div>

                            <label class="form-label fw-semibold">
                                Metode Pengiriman
                            </label>

                            {{-- Email --}}
                            <div class="form-check border rounded p-3 mb-2">

                                <input class="form-check-input ms-0 me-2" type="radio" name="trackingChannel"
                                    id="trackingEmail" value="email" wire:model="trackingChannel"
                                    @disabled(!$trackingResearch->email)>

                                <label class="form-check-label" for="trackingEmail">

                                    <div class="fw-semibold">
                                        <i class="ti ti-mail me-1"></i>
                                        Email
                                    </div>

                                    @if ($trackingResearch->email)
                                        <small class="text-muted">
                                            {{ $trackingResearch->email }}
                                        </small>
                                    @else
                                        <small class="text-danger">
                                            Email tidak tersedia
                                        </small>
                                    @endif

                                </label>

                            </div>

                            {{-- WhatsApp --}}
                            <div class="form-check border rounded p-3 mb-2">

                                <input class="form-check-input ms-0 me-2" type="radio" name="trackingChannel"
                                    id="trackingWhatsapp" value="whatsapp" wire:model="trackingChannel"
                                    @disabled(!$trackingResearch->phone)>

                                <label class="form-check-label" for="trackingWhatsapp">

                                    <div class="fw-semibold">
                                        <i class="ti ti-brand-whatsapp me-1"></i>
                                        WhatsApp
                                    </div>

                                    @if ($trackingResearch->phone)
                                        <small class="text-muted">
                                            {{ $trackingResearch->phone }}
                                        </small>
                                    @else
                                        <small class="text-danger">
                                            Nomor WhatsApp tidak tersedia
                                        </small>
                                    @endif

                                </label>

                            </div>

                            @error('trackingChannel')
                                <div class="text-danger small mt-2">
                                    {{ $message }}
                                </div>
                            @enderror

                        @endif

                    </div>

                    <div class="modal-footer">

                        <button type="button" class="btn btn-secondary"
                            wire:click="$set('showTrackingModal', false)">

                            Batal

                        </button>

                        <button type="button" class="btn btn-info" wire:click="sendTrackingUrl"
                            wire:loading.attr="disabled">

                            <span wire:loading.remove wire:target="sendTrackingUrl">
                                <i class="ti ti-send me-1"></i>
                                Kirim Tracking URL
                            </span>

                            <span wire:loading wire:target="sendTrackingUrl">
                                <span class="spinner-border spinner-border-sm me-1"></span>
                                Mengirim...
                            </span>

                        </button>

                    </div>

                </div>

            </div>

        </div>

    @endif

    <style>
        @keyframes blink-soft {

            0%,
            100% {
                opacity: 1;
            }

            50% {
                opacity: .35;
            }
        }

        .blink-soft {
            animation: blink-soft 1.5s ease-in-out infinite;
        }
    </style>
</div>
