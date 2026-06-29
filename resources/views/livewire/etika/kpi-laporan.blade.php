<div>
    <div class="row">

        <!-- Avg Response -->
        <div class="col-md-4 mb-3">
            <div class="card border-start border-4 border-primary shadow-sm">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <small class="text-muted">Avg Response</small>
                        <h4 class="mb-0">
                            {{ number_format($avgResponse, 1) }}
                            <span class="fs-6">jam</span>
                        </h4>
                    </div>
                    <i class="ti ti-clock fs-2 text-primary"></i>
                </div>
            </div>
        </div>

        <!-- Avg Selesai -->
        <div class="col-md-4 mb-3">
            <div class="card border-start border-4 border-success shadow-sm">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <small class="text-muted">Avg Penyelesaian</small>
                        <h4 class="mb-0">
                            {{ number_format($avgSelesai, 1) }}
                            <span class="fs-6">hari</span>
                        </h4>
                    </div>
                    <i class="ti ti-checks fs-2 text-success"></i>
                </div>
            </div>
        </div>

        <!-- Backlog -->
        <div class="col-md-4 mb-3">
            <div class="card border-start border-4 border-danger shadow-sm">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <small class="text-muted">Backlog</small>
                        <h4 class="mb-0">
                            {{ $backlog }}
                        </h4>
                    </div>
                    <i class="ti ti-alert-circle fs-2 text-danger"></i>
                </div>
            </div>
        </div>

    </div>
</div>
