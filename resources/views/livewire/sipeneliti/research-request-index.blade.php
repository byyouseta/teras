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
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover table-sm">
                    <thead>
                        <tr>
                            <th>No Permohonan</th>
                            <th>Judul</th>
                            <th>Peneliti</th>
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
                                </td>
                                <td>
                                    <a href="{{ route('research.show', $research) }}" class="btn btn-sm btn-primary">
                                        Detail
                                    </a>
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

</div>
