<div>
    <div class="row mb-3">
        <div class="col-md-4">
            <input type="text" class="form-control" placeholder="Cari nomor, judul, peneliti..."
                wire:model.live.debounce.500ms="search">
        </div>
    </div>
    <div class="card ">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>No Permohonan</th>
                            <th>Judul</th>
                            <th>Peneliti</th>
                            <th>Tipe Penelitian</th>
                            <th>Status Penelitian</th>
                            <th>Status Etik</th>
                            <th>Surat Etika</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($researchRequests as $research)
                            <tr>
                                <td> {{ $research->request_no }} </td>
                                <td> {{ $research->title }} </td>
                                <td> {{ $research->researcher_name }} </td>
                                <td> {{ $research->submission_type == 'non_clinical' ? 'Non Klinis' : 'Klinis' }} </td>
                                <td> <span class="badge bg-{{ $research->statusColor }} ">
                                        {{ $research->statusLabel }}
                                    </span>
                                </td>
                                <td> <span
                                        class="badge {{ $research->ethic_status == 'approved' ? 'bg-success' : 'bg-warning' }}">{{ $research->ethic_status ?? 'Belum ada' }}
                                    </span>
                                </td>
                               <td class="text-center">
                                    @if ($research->published_at)
                                        <i class="ti ti-circle-check text-success fs-4"
                                            title="Sudah diterbitkan"></i>
                                    @else
                                        <i class="ti ti-circle-x text-secondary fs-4"
                                            title="Belum diterbitkan"></i>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('research.show-ethics', Crypt::encryptString($research->id)) }}"
                                        class="btn btn-primary btn-sm">
                                        Detail
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5">
                                    <div class="alert alert-light mb-0">
                                        Tidak ada data.
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-3">
                {{ $researchRequests->links() }}
            </div>
        </div>
    </div>
</div>
