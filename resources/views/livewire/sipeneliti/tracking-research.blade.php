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
                    <div id="result-card">

                        {{-- ================= INFORMASI ================= --}}
                        <div class="card shadow-sm border-primary mb-4">
                            <div class="card-header">
                                <i class="ti ti-file-description me-1"></i>
                                Informasi Penelitian
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-8">
                                        <table class="table table-borderless mb-0">
                                            <tr>
                                                <th width="120" style="vertical-align: top;">Nomor Permohonan</th>
                                                <td style="vertical-align: top;">{{ $research->request_no }}</td>
                                            </tr>
                                            <tr>
                                                <th style="vertical-align: top;">Judul Penelitian</th>
                                                <td style="vertical-align: top;">{{ $research->title }}</td>
                                            </tr>
                                            <tr>
                                                <th style="vertical-align: top;">Peneliti</th>
                                                <td style="vertical-align: top;">{{ $research->researcher_name }}</td>
                                            </tr>
                                            @if ($research->institution)
                                                <tr>
                                                    <th style="vertical-align: top;">Institusi</th>
                                                    <td style="vertical-align: top;">{{ $research->institution }}</td>
                                                </tr>
                                            @endif
                                            @if ($research->status == 'ethic_review')
                                                <tr>
                                                    <th style="vertical-align: top;">Waktu Pengajuan Etik</th>
                                                    <td style="vertical-align: top;">
                                                        {{ $research->ethic_submitted_at ? \Carbon\Carbon::parse($research->ethic_submitted_at)->format('d F Y H:i') : '-' }}
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <th style="vertical-align: top;">Catatan Etik</th>
                                                    <td style="vertical-align: top;">
                                                        @if ($research->ethicReview?->comment)

                                                            <div
                                                                class="alert @if ($research->ethicReview->status === 'rejected') alert-danger @elseif ($research->ethicReview->status === 'pending') alert-warning @else alert-success @endif mb-0 py-2">

                                                                <div class="d-flex align-items-start">

                                                                    <div class="me-2">
                                                                        @if ($research->ethicReview->status === 'rejected')
                                                                            <i class="ti ti-alert-circle fs-4"></i>
                                                                        @elseif ($research->ethicReview->status === 'pending')
                                                                            <i class="ti ti-alert-triangle fs-4"></i>
                                                                        @else
                                                                            <i class="ti ti-circle-check fs-4"></i>
                                                                        @endif
                                                                    </div>

                                                                    <div>
                                                                        {{ $research->ethicReview->comment }}
                                                                    </div>

                                                                </div>

                                                            </div>
                                                        @else
                                                            <span class="text-muted">-</span>
                                                        @endif
                                                    </td>
                                                </tr>
                                            @elseif($research->status == 'payment')
                                                <tr>
                                                    <th style="vertical-align: top;">Catatan Pembayaran</th>
                                                    <td style="vertical-align: top;">
                                                        {{ $research->activePayment->notes ?? '-' }}
                                                    </td>
                                                </tr>
                                            @endif
                                        </table>
                                    </div>
                                    <div class="col-md-4 text-center">
                                        <div class="mb-2 text-muted">
                                            Status Saat Ini
                                        </div>
                                        <span
                                            class="badge fs-6 px-4 py-3 bg-{{ \App\Models\ResearchRequest::actionColor($research->status) }}">
                                            {{ str($research->status)->replace('_', ' ')->upper() }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>


                        {{-- ================= PROGRESS ================= --}}
                        @php
                            $steps = [
                                'submitted' => 'Permohonan',
                                'verification' => 'Verifikasi',
                                'ethic_review' => 'Review Etik',
                                'approved' => 'Disetujui',
                                'payment' => 'Pembayaran',
                                'active' => 'Aktif',
                                'report_submitted' => 'Laporan Sementara Diajukan',
                                'report_verification' => 'Verifikasi Laporan Sementara',
                                'research_completed' => 'Penelitian Selesai di RS',
                                'final_report' => 'Laporan Akhir',
                                'completed' => 'Selesai',
                            ];

                            $currentIndex = array_search($research->status, array_keys($steps));
                        @endphp

                        <div class="card shadow-sm mb-4">
                            <div class="card-header">
                                <i class="ti ti-progress me-1"></i>
                                Progress Penelitian
                            </div>
                            <div class="card-body">
                                <div class="row text-center">
                                    @foreach ($steps as $code => $label)
                                        @php
                                            $index = array_search($code, array_keys($steps));
                                        @endphp
                                        <div class="col">
                                            @if ($index < $currentIndex)
                                                <div class="rounded-circle bg-success text-white mx-auto mb-2"
                                                    style="width:45px;height:45px;line-height:45px;">
                                                    <i class="ti ti-check"></i>
                                                </div>
                                            @elseif($index == $currentIndex)
                                                <div class="rounded-circle bg-primary text-white mx-auto mb-2"
                                                    style="width:45px;height:45px;line-height:45px;">
                                                    <i class="ti ti-loader"></i>
                                                </div>
                                            @else
                                                <div class="rounded-circle bg-light border mx-auto mb-2"
                                                    style="width:45px;height:45px;line-height:45px;">
                                                    {{ $index + 1 }}
                                                </div>
                                            @endif
                                            <small>
                                                {{ $label }}
                                            </small>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>

                        {{-- ================= RIWAYAT ================= --}}
                        <div class="card shadow-sm">

                            <div class="card-header">
                                <button
                                    class="btn btn-link text-decoration-none text-dark w-100 text-start px-0 py-0 d-flex justify-content-between align-items-center"
                                    type="button" data-bs-toggle="collapse" data-bs-target="#HistoryCollapse"
                                    aria-expanded="false">
                                    <span><i class="ti ti-history"></i> Riwayat Proses</span>
                                    <i class="ti ti-chevron-down"></i>
                                </button>
                            </div>

                            <div class="collapse" id="HistoryCollapse">
                                <div class="card-body">

                                    @forelse($research->histories->sortByDesc('created_at') as $history)
                                        <div class="d-flex mb-4">

                                            <div class="me-3">

                                                <div class="bg-primary rounded-circle"
                                                    style="width:14px;height:14px;margin-top:6px;"></div>

                                            </div>

                                            <div class="flex-grow-1">

                                                <div class="small text-muted">

                                                    {{ $history->created_at->translatedFormat('d F Y H:i') }}

                                                </div>

                                                <div class="mt-1">

                                                    <span class="badge bg-secondary">

                                                        {{ str($history->old_status)->replace('_', ' ') }}

                                                    </span>

                                                    <i class="ti ti-arrow-right mx-2"></i>

                                                    <span
                                                        class="badge bg-{{ \App\Models\ResearchRequest::actionColor($history->new_status) }}">

                                                        {{ str($history->new_status)->replace('_', ' ') }}

                                                    </span>

                                                </div>

                                                @if ($history->notes)
                                                    <div class="mt-2">

                                                        {!! nl2br(e($history->notes)) !!}

                                                    </div>
                                                @endif

                                                @if ($history->user)
                                                    <div class="small text-muted mt-2">

                                                        Oleh :

                                                        {{ $history->user->name }}

                                                    </div>
                                                @endif

                                            </div>

                                        </div>

                                    @empty

                                        <div class="text-center text-muted py-5">

                                            Belum ada riwayat proses.

                                        </div>
                                    @endforelse

                                </div>
                            </div>
                        </div>
                    </div>

                    @if ($research->status == 'active' || $research->status == 'research_completed' || $research->status == 'final_report')
                        {{-- Buat card untuk tombol aksi buat log/ data monitoring --}}
                        @if ($research->status == 'active')
                            <div class="card">
                                <div class="card-header">
                                    <i class="ti ti-clipboard-text me-1"></i>
                                    Aktivitas Penelitian
                                </div>

                                <div class="card-body">
                                    <div class="d-grid gap-2">
                                        @if ($research->status == 'active')
                                            <button class="btn btn-primary"
                                                wire:click="$set('showMonitoringModal', true)">
                                                <span><i class="ti ti-circle-plus"></i> Buat LogBook & Data
                                                    Monitoring</span>
                                            </button>
                                            <button class="btn btn-success" @disabled($research->monitorings->whereNotNull('approved_at')->count() < 3)
                                                wire:click="confirmTemporaryReport"
                                                wire:confirm="Apakah seluruh proses pengambilan data telah selesai? Setelah diajukan Anda tidak dapat lagi menambah monitoring penelitian.">
                                                <span><i class="ti ti-send"></i> Ajukan Penyelesaian
                                                    Penelitian</span>
                                            </button>
                                        @endif
                                        @if ($research->status == 'final_report')
                                            <button class="btn btn-primary" @disabled($research->documents->where('document_type', 'final_report')->count() > 0) @enddisabled
                                                wire:click="$set('showFinalReportModal', true)">
                                                <i class="ti ti-upload"></i>
                                                Upload Laporan Akhir
                                            </button>
                                        @endif

                                    </div>
                                </div>
                            </div>

                            <!-- Tabel Data Monitoring -->
                            <div class="card shadow-sm">
                                <div class="card-body p-0">
                                    <div class="table-responsive">
                                        <table class="table table-hover align-middle mb-0">
                                            <thead class="table-light">
                                                <tr>
                                                    <th>Tanggal</th>
                                                    <th>Supervisor</th>
                                                    <th>Aktivitas</th>
                                                    <th>Status</th>
                                                    <th class="text-center">Aksi</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @forelse ($this->monitorings as $item)
                                                    <tr>
                                                        <td>{{ $item->activity_date->locale('id')->translatedFormat('l, d M Y') }}
                                                        </td>
                                                        <td>
                                                            <strong>{{ $item->supervisor->name ?? '-' }}</strong>
                                                        </td>
                                                        <td>{{ $item->activity_title }}</td>
                                                        <td>
                                                            @if ($item->status === 'waiting')
                                                                <span class="badge bg-warning text-dark">Belum
                                                                    Dikonfirmasi</span>
                                                            @elseif ($item->status === 'approved')
                                                                <span class="badge bg-success">Dikonfirmasi</span>
                                                            @endif
                                                        </td>
                                                        <td class="text-center">
                                                            <!-- Aksi Hapus Hanya Aktif Jika Status 'pending' -->
                                                            @if ($item->status === 'waiting')
                                                                <button class="btn btn-sm btn-outline-danger"
                                                                    wire:click="deleteMonitoring({{ $item->id }})"
                                                                    wire:confirm="Apakah Anda yakin ingin menghapus data monitoring ini?">
                                                                    <i class="ti ti-trash"></i>
                                                                </button>
                                                            @else
                                                                <button class="btn btn-sm btn-outline-secondary"
                                                                    disabled title="Telah dikonfirmasi">
                                                                    <i class="ti ti-lock"></i>
                                                                </button>
                                                            @endif
                                                        </td>
                                                    </tr>
                                                @empty
                                                    <tr>
                                                        <td colspan="5" class="text-center py-4 text-muted">
                                                            Belum ada data monitoring.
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
                        @endif

                         @if ($research->status == 'final_report')
                            <div class="card">
                                <div class="card-header">
                                    <i class="ti ti-clipboard-text me-1"></i>
                                    Aktivitas Penelitian
                                </div>

                                <div class="card-body">
                                    <div class="d-grid gap-2">
                                        @if ($research->status == 'final_report')
                                            <button class="btn btn-primary" @disabled($research->documents->where('document_type', 'final_report')->count() > 0) @enddisabled
                                                wire:click="$set('showFinalReportModal', true)">
                                                <i class="ti ti-upload"></i>
                                                Upload Laporan Akhir
                                            </button>
                                        @endif

                                    </div>
                                </div>
                            </div>
                            @endif
                        @if (session()->has('message'))
                                <div class="alert alert-success alert-dismissible fade show" role="alert">
                                    {{ session('message') }}
                                    <button type="button" class="btn-close" data-bs-dismiss="alert"
                                        aria-label="Close"></button>
                                </div>
                            @endif

                            @if (session()->has('error'))
                                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                    {{ session('error') }}
                                    <button type="button" class="btn-close" data-bs-dismiss="alert"
                                        aria-label="Close"></button>
                                </div>
                            @endif

                            @if (session()->has('success'))
                                <div class="alert alert-success alert-dismissible fade show" role="alert">
                                    {{ session('success') }}
                                    <button type="button" class="btn-close" data-bs-dismiss="alert"
                                        aria-label="Close"></button>
                                </div>
                            @endif

                        <div class="card mb-3">
                            <div class="card-header p-2">
                                <button
                                    class="btn btn-link text-decoration-none text-dark w-100 text-start px-3 py-2 d-flex justify-content-between align-items-center"
                                    type="button" data-bs-toggle="collapse" data-bs-target="#documentsCollapse"
                                    aria-expanded="false">
                                    <span>
                                        <i class="ti ti-file"></i>
                                        Dokumen
                                    </span>
                                    <i class="ti ti-chevron-down"></i>
                                </button>
                            </div>
                            <div class="collapse {{ in_array($research->status, ['active']) ? 'show' : '' }}"
                                id="documentsCollapse">
                                <div class="card-body">
                                    @forelse($research->documents as $document)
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
                                                    <button class="btn btn-sm btn-primary"
                                                        wire:click="previewDocument({{ $document->id }})">
                                                        <i class="bi bi-eye"></i>
                                                        Lihat
                                                    </button>
                                                </div>
                                            </div>

                                        </div>
                                    @empty
                                        <div class="alert alert-light mb-0">
                                            Tidak ada dokumen.
                                        </div>
                                    @endforelse
                                </div>
                            </div>
                        </div>
                    @endif

                    @if ($research->status == 'research_completed' && $research->survey?->status != 'submitted')

                        <div class="card shadow-sm border-info mb-3">
                            <div class="card-header">
                                <i class="ti ti-clipboard-text"></i>
                                Survei Kepuasan Penelitian
                            </div>
                            <div class="card-body">
                                @if ($research->survey && $research->survey->status == 'submitted')
                                    <div class="alert alert-success">
                                        Survei telah diisi.
                                    </div>
                                @else
                                    <p>
                                        Mohon mengisi survei kepuasan sebelum mendownload Surat Keterangan Selesai
                                        Penelitian.
                                    </p>
                                    <button class="btn btn-primary" wire:click="openSurveyModal">
                                        <i class="ti ti-pencil"></i>
                                        Isi Survei
                                    </button>
                                @endif
                            </div>
                        </div>
                    @endif

                    @if ($research->activePayment?->verified_at && $research->status == 'payment')
                        <div class="alert alert-success shadow-sm mt-3">
                            <div class="d-flex">
                                <div class="me-3">
                                    <i class="ti ti-circle-check fs-2"></i>
                                </div>
                                <div>
                                    <h6>
                                        Pembayaran Berhasil Diverifikasi
                                    </h6>
                                    <p class="mb-0">
                                        Pembayaran Anda telah diverifikasi oleh petugas.
                                        Penelitian akan dilanjutkan ke tahap berikutnya.
                                    </p>
                                </div>
                            </div>
                        </div>
                    @endif
                    @if ($research->activePayment && !$research->activePayment->verified_at)
                        <div class="card mt-4 shadow-sm border-success">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <div>
                                    <i class="ti ti-credit-card me-1"></i>
                                    Informasi Pembayaran
                                </div>
                                <span class="badge bg-{{ $research->activePayment->statusColor }}">
                                    {{ $research->activePayment->statusLabel }}
                                </span>
                            </div>
                            <div class="card-body">
                                <table class="table table-sm">
                                    <tr>
                                        <th width="220">
                                            Nomor Tagihan
                                        </th>
                                        <td>
                                            {{ $research->activePayment->payment_code }}
                                        </td>
                                    </tr>

                                    <tr>
                                        <th>
                                            Nominal
                                        </th>
                                        <td class="fw-bold text-success">
                                            Rp {{ number_format($research->activePayment->amount, 0, ',', '.') }}
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>
                                            Metode Pembayaran
                                        </th>
                                        <td>
                                            {{ strtoupper($research->activePayment->payment_method) }}
                                        </td>
                                    </tr>

                                    @if ($research->activePayment->payment_reference)
                                        <tr>
                                            <th>
                                                Nomor VA / Referensi
                                            </th>
                                            <td>
                                                <strong>
                                                    {{ $research->activePayment->payment_reference }}
                                                </strong>
                                            </td>
                                        </tr>
                                    @endif

                                    <tr>
                                        <th>
                                            Batas Pembayaran
                                        </th>
                                        <td>
                                            {{ $research->activePayment->due_date->translatedFormat('d F Y H:i') }}
                                        </td>
                                    </tr>
                                </table>

                                <div class="border rounded p-3 bg-light">
                                    @if ($research->activePayment->is_expired)
                                        <i class="ti ti-alert-circle text-danger"></i>
                                        <strong>
                                            Tagihan telah melewati batas pembayaran.
                                        </strong>
                                        <br>

                                        Silakan menghubungi Pengendali Penelitian
                                        untuk memperoleh tagihan baru.
                                    @else
                                        @switch($research->activePayment->status)
                                            @case('unpaid')
                                                <i class="ti ti-info-circle text-primary"></i>
                                                Silakan melakukan pembayaran sesuai nominal
                                                kemudian unggah bukti pembayaran.
                                            @break

                                            @case('paid')
                                                <i class="ti ti-hourglass-high text-warning"></i></i>
                                                Bukti pembayaran telah diterima.
                                                Menunggu proses verifikasi oleh petugas.
                                            @break

                                            @case('verified')
                                                <i class="ti ti-circle-check text-success"></i>
                                                Pembayaran telah diverifikasi.
                                                Penelitian akan diproses ke tahap berikutnya.
                                            @break
                                        @endswitch
                                    @endif

                                </div>

                            </div>

                            <div class="card-footer">

                                @if ($research->activePayment->letter_path)
                                    <button class="btn btn-outline-primary"
                                        wire:click="downloadPaymentLetter({{ $research->activePayment->id }})">
                                        <i class="ti ti-download"></i>
                                        Download Surat Tagihan
                                    </button>
                                @endif

                                @if ($research->activePayment->status == 'unpaid' && !$research->activePayment->is_expired)
                                    <button class="btn btn-success float-end" wire:click="openUploadReceiptModal">
                                        <i class="ti ti-upload"></i>
                                        Upload Bukti Pembayaran
                                    </button>
                                @endif

                                @if ($research->activePayment->receipt_path)
                                    <button class="btn btn-outline-success float-end me-2"
                                        wire:click="downloadPaymentReceipt({{ $research->activePayment->id }})">
                                        <i class="ti ti-file-check"></i>
                                        Bukti Yang Diupload
                                    </button>
                                @endif

                            </div>

                        </div>

                    @endif

                    @if (!$research->is_ethic_submitted && $research->status === 'ethic_review')
                        <div class="card mt-3 shadow-sm border-warning">
                            <div class="card-header">
                                Dokumen Ethical Review
                            </div>

                            <div class="card-body">
                                @foreach ($requiredDocuments as $master)
                                    @if($master->stage == 'ethical_review')
                                        @php
                                            $document = $research->documents
                                                ->where('document_type', $master->code)
                                                ->first();
                                            $version = $document?->latestVersion;
                                        @endphp

                                        <div class="border rounded p-3 mb-3">
                                            <div class="d-flex justify-content-between align-items-start">
                                                <div>
                                                    <h6 class="mb-1">
                                                        {{ $master->name }}
                                                        @if ($master->required)
                                                            <span class="text-danger">*</span>
                                                        @endif
                                                    </h6>
                                                    @if ($master->template_path)
                                                        <a href="{{ route('master-research-document.download', Crypt::encrypt($master->id)) }}"
                                                            target="_blank">
                                                            📄 Download Template
                                                        </a>
                                                    @endif
                                                </div>
                                                <div class="text-end">
                                                    @if ($version)
                                                        <span class="badge bg-success">
                                                            Sudah Upload
                                                        </span>
                                                    @else
                                                        <span class="badge bg-warning">
                                                            Belum Upload
                                                        </span>
                                                    @endif

                                                </div>
                                            </div>
                                            @if ($version)
                                                <div class="mt-1 text-muted text-align-end">
                                                    Uploaded file:
                                                    <a href="{{ route('research-document-version.download', Crypt::encrypt($version->id)) }}"
                                                        target="_blank">
                                                        {{ $version->original_name }}
                                                    </a>
                                                </div>
                                            @endif
                                            <div class="mt-3">
                                                <input type="file" class="form-control"
                                                    wire:model="documents.{{ $master->code }}" accept=".pdf">
                                            </div>
                                            @error('documents.' . $master->code)
                                                <div class="text-danger small">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    @endif
                                @endforeach
                                <small class="text-muted">* Dokumen yang wajib diupload</small><br>
                                <small class="text-muted">Sesuaikan dengan template yang tersedia, Ukuran file maksimal
                                    2MB,
                                    unggah dalam bentuk pdf</small>

                            </div>
                            @if (!empty($requiredDocuments))
                                <div>
                                    @error('documents.*')
                                        <div class="ms-4 text-danger small mt-1">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                    <div class="me-4 mb-4 text-end">
                                        <button class="btn btn-primary" wire:click="submitEthicDocuments">
                                            Kirim Dokumen
                                        </button>
                                    </div>
                                </div>
                            @endif
                        </div>
                    @elseif($research->is_ethic_submitted && $research->status === 'ethic_review')
                        <div class="alert alert-success mb-3">
                            Dokumen telah dikirim ke Tim Etik.
                            Menunggu proses review.
                        </div>
                    @endif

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
                                    <input type="file" class="form-control"
                                        wire:model.live.debounce.300ms="attachments" multiple accept=".pdf">
                                    <small>* File yang diupload dalam bentuk pdf dan ukuran maksimal 2MB</small><br>
                                    <small>* Untuk mengupload lebih dari satu file, tekan tombol ctrl + klik</small>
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
                                                        @foreach ($requiredDocuments as $document)
                                                            <option value="{{ $document->code }}">
                                                                {{ $document->name }}</option>
                                                        @endforeach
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
                    @endif
                @endif
            </div>

        </div>
    </div>

    @if ($showSurveyModal)

        <div class="modal fade show d-block" style="background:rgba(0,0,0,.5)">

            <div class="modal-dialog modal-lg modal-dialog-scrollable">

                <div class="modal-content">

                    <div class="modal-header">

                        <h5>

                            Survei Kepuasan Penelitian

                        </h5>

                        <button class="btn-close" wire:click="$set('showSurveyModal',false)">
                        </button>

                    </div>

                    <div class="modal-body">

                        @foreach ($survey->questions as $question)
                            <div class="mb-4">

                                <label class="fw-bold">

                                    {{ $loop->iteration }}.

                                    {{ $question->question }}

                                    @if ($question->required)
                                        <span class="text-danger">*</span>
                                    @endif

                                </label>

                                @if ($question->type == 'option')
                                    @foreach ($question->options as $option)
                                        <div class="form-check">

                                            <input class="form-check-input" type="radio"
                                                id="option-{{ $option->id }}" value="{{ $option->id }}"
                                                wire:model="selectedAnswers.{{ $question->id }}"
                                                {{ $option->required ? 'required' : '' }}>

                                            <label class="form-check-label" for="option-{{ $option->id }}">

                                                {{ $option->answer }}

                                            </label>

                                        </div>
                                    @endforeach
                                    @error('selectedAnswers.' . $question->id)
                                        <div class="invalid-feedback d-block">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                @else
                                    <textarea class="form-control" rows="4" wire:model.defer="textAnswers.{{ $question->id }}"
                                        {{ $question->required ? 'required' : '' }}></textarea>
                                    @error('textAnswers.' . $question->id)
                                        <div class="invalid-feedback d-block">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                @endif

                            </div>
                        @endforeach

                    </div>

                    <div class="modal-footer">

                        <button class="btn btn-secondary" wire:click="$set('showSurveyModal',false)">

                            Tutup

                        </button>

                        <button class="btn btn-success" wire:click="submitSurvey">

                            <i class="ti ti-device-floppy"></i>

                            Kirim Survei

                        </button>

                    </div>

                </div>

            </div>

        </div>

    @endif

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
                    {{-- <a href="{{ $downloadUrl }}" class="btn btn-primary" target="_blank">
                        Download
                    </a> --}}
                    <button class="btn btn-secondary" data-bs-dismiss="modal">
                        Tutup
                    </button>
                </div>
            </div>
        </div>
    </div>

    @if ($showUploadReceiptModal)
        <div class="modal fade show d-block">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5>
                            Upload Bukti Pembayaran
                        </h5>
                        <button class="btn-close" wire:click="$set('showUploadReceiptModal',false)">
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="alert alert-info">
                            Pastikan bukti pembayaran jelas terbaca.
                            Format PDF/JPG/PNG.
                        </div>
                        <div class="mb-3">
                            <label class="form-label">
                                Bukti Pembayaran
                            </label>
                            <input type="file" class="form-control @error('receiptFile') is-invalid @enderror"
                                wire:model="receiptFile" accept=".pdf,.jpg,.jpeg,.png">
                            @error('receiptFile')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button class="btn btn-secondary" wire:click="$set('showUploadReceiptModal',false)">
                            Batal
                        </button>
                        <button class="btn btn-success" wire:click="uploadReceipt">
                            <i class="ti ti-upload"></i>
                            Upload
                        </button>
                    </div>
                </div>
            </div>
        </div>
        <div class="modal-backdrop fade show"></div>
    @endif

    @if ($showMonitoringModal)
        <div class="modal fade show d-block" tabindex="-1">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">

                    <div class="modal-header">
                        <h5 class="modal-title">
                            <i class="ti ti-clipboard-text me-1"></i>
                            Tambah Monitoring Penelitian
                        </h5>

                        <button type="button" class="btn-close" wire:click="closeModalMonitoring">
                        </button>
                    </div>

                    <div class="modal-body">

                        <div class="alert alert-info mb-4">
                            <i class="ti ti-info-circle me-1"></i>
                            Silakan mengisi kegiatan penelitian yang telah dilaksanakan.
                            Setelah disimpan, mentor yang dipilih akan melakukan verifikasi kegiatan.
                        </div>

                        <div class="row">

                            <div class="col-md-6 mb-3">
                                <label class="form-label">
                                    Tanggal Kegiatan
                                    <span class="text-danger">*</span>
                                </label>

                                <input type="date" class="form-control @error('activityDate') is-invalid @enderror"
                                    wire:model="activityDate">

                                @error('activityDate')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Cari Mentor</label>
                                <input type="text"
                                    class="form-control @error('selectedSupervisorId') is-invalid @enderror"
                                    placeholder="Cari mentor..." wire:model.live.debounce.300ms="supervisorSearch"
                                    wire:focus="$set('showSupervisorList', true)">

                                @error('selectedSupervisorId')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror

                                @if ($showSupervisorList && count($this->supervisorResults) > 0)
                                    <div class="list-group position-absolute w-50 z-3">
                                        @foreach ($this->supervisorResults as $mentor)
                                            <button type="button" class="list-group-item list-group-item-action"
                                                wire:click="selectSupervisor({{ $mentor->id }})">
                                                {{ $mentor->name }}
                                            </button>
                                        @endforeach
                                    </div>
                                @endif

                                <!-- Input hidden untuk menyimpan ID mentor ke form utama -->
                                <input type="hidden" name="supervisor_id" value="{{ $selectedSupervisorId }}">

                                <!-- Tampilan Informasi Mentor Terpilih -->
                                @if ($selectedSupervisor)
                                    <div class="card mt-3 border-success bg-light">
                                        <div class="card-body py-2 px-3">
                                            <small class="text-success fw-bold">✓ Mentor Terpilih</small>
                                            <div class="row mt-1">
                                                <div class="col-6">
                                                    <small class="text-muted d-block">Nama:</small>
                                                    <span class="fw-semibold">{{ $selectedSupervisor->name }}</span>
                                                </div>
                                                <div class="col-6">
                                                    <small class="text-muted d-block">Email:</small>
                                                    <span>{{ $selectedSupervisor->email }}</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                            </div>

                        </div>

                        <div class="mb-3">

                            <label class="form-label">
                                Nama Kegiatan
                                <span class="text-danger">*</span>
                            </label>

                            <input type="text" class="form-control @error('activityTitle') is-invalid @enderror"
                                wire:model="activityTitle" maxlength="255"
                                placeholder="Contoh : Pengambilan Data Rekam Medis">

                            @error('activityTitle')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>

                        <div class="mb-3">

                            <label class="form-label">
                                Hasil Kegiatan
                                <span class="text-danger">*</span>
                            </label>

                            <textarea rows="5" class="form-control @error('activityResult') is-invalid @enderror"
                                wire:model="activityResult" maxlength="1000" placeholder="Tuliskan hasil kegiatan penelitian..."></textarea>

                            <small class="text-muted">
                                Maksimal 1000 karakter.
                            </small>

                            @error('activityResult')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>

                    </div>

                    <div class="modal-footer">

                        <button type="button" class="btn btn-secondary" wire:click="closeModalMonitoring">
                            Batal
                        </button>

                        <button type="button" class="btn btn-primary" wire:click="saveMonitoring">

                            <i class="ti ti-device-floppy"></i>

                            Simpan Monitoring

                        </button>

                    </div>

                </div>
            </div>
        </div>

        <div class="modal-backdrop fade show"></div>
    @endif

    @if ($showTemporaryReportModal)
        <div class="modal fade show" tabindex="-1" style="display: block; background-color: rgba(0,0,0,.5);"
            wire:ignore.self>
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">

                    <div class="modal-header">
                        <h5 class="modal-title">
                            <i class="ti ti-file-upload me-1"></i>
                            Upload Laporan Sementara
                        </h5>

                        <button type="button" class="btn-close"
                            wire:click="$set('showTemporaryReportModal', false)"></button>
                    </div>

                    <div class="modal-body">

                        <div class="alert alert-info">
                            <i class="ti ti-info-circle me-1"></i>

                            Silakan unggah laporan sementara yang memuat
                            hasil pelaksanaan penelitian di rumah sakit.
                            Laporan akan diverifikasi oleh admin/mentor
                            sebelum penelitian dinyatakan selesai.
                        </div>

                        <div class="mb-3">
                            <label class="form-label">
                                Laporan Sementara
                                <span class="text-danger">*</span>
                            </label>

                            <input type="file" class="form-control @error('temporaryReport') is-invalid @enderror"
                                wire:model="temporaryReport" accept=".pdf">

                            @error('temporaryReport')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                            <small class="text-muted">
                                Format PDF, maksimal 2 MB.
                            </small>
                        </div>

                        @if ($temporaryReport)
                            <div class="alert alert-success py-2">
                                <i class="ti ti-file-check me-1"></i>

                                {{ $temporaryReport->getClientOriginalName() }}
                            </div>
                        @endif

                    </div>

                    <div class="modal-footer">

                        <button type="button" class="btn btn-light"
                            wire:click="$set('showTemporaryReportModal', false)">
                            Batal
                        </button>

                        <button type="button" class="btn btn-primary" wire:click="submitTemporaryReport"
                            wire:loading.attr="disabled" wire:target="submitTemporaryReport">
                            <span wire:loading wire:target="submitTemporaryReport"
                                class="spinner-border spinner-border-sm me-1"></span>

                            <i wire:loading.remove wire:target="submitTemporaryReport" class="ti ti-send me-1"></i>

                            Kirim Laporan
                        </button>

                    </div>

                </div>
            </div>
        </div>
    @endif

    <div class="modal fade @if ($showFinalReportModal) show d-block @endif" tabindex="-1"
        @if ($showFinalReportModal) style="background: rgba(0,0,0,.4)" @endif>
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
                        Upload Dokumen Penyelesaian Penelitian
                    </h5>
                    <button class="btn-close" wire:click="$set('showFinalReportModal', false)">
                    </button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">
                            Abstrak (PDF)
                        </label>
                        <input type="file" class="form-control" wire:model="abstractFile" accept=".pdf">
                        @error('abstractFile')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label">
                            Laporan Akhir (PDF)
                        </label>
                        <input type="file" class="form-control" wire:model="finalReportFile" accept=".pdf">
                        @error('finalReportFile')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div wire:loading>
                        <div class="alert alert-info">
                            Mengunggah dokumen...
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" wire:click="$set('showFinalReportModal', false)">
                        Batal
                    </button>
                    <button class="btn btn-success" wire:click="uploadFinalDocuments">
                        <i class="ti ti-device-floppy"></i>
                        Simpan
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
