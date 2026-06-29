<div>
    <div class="row mb-3">
        <div class="col-md-4">
            <input type="text" class="form-control" placeholder="Cari nomor, judul, peneliti..."
                wire:model.live.debounce.500ms="search">
        </div>
    </div>
    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>No Permohonan</th>
                            <th>Judul</th>
                            <th>Peneliti</th>
                            <th>Institusi</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($researchRequests as $research)
                            <tr>
                                <td> {{ $research->request_no }} </td>
                                <td> {{ $research->title }} </td>
                                <td> {{ $research->researcher_name }} </td>
                                <td> {{ $research->institution }} </td>
                                <td>
                                    <a href="{{ route('research.show-ethics', $research) }}"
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
