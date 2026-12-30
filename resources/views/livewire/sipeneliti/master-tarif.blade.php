<div>

    {{-- ============================================================
        HEADER
    ============================================================= --}}

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>

            <h4 class="mb-1">
                <i class="ti ti-receipt me-1"></i>
                Master Tarif Penelitian
            </h4>

            <p class="text-muted mb-0">
                Pengelolaan kategori dan detail tarif layanan penelitian
            </p>

        </div>

        <button type="button" class="btn btn-primary" wire:click="createCategory">
            <i class="ti ti-plus me-1"></i>
            Tambah Kategori
        </button>

    </div>


    {{-- ============================================================
        FLASH MESSAGE
    ============================================================= --}}

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">

            <i class="ti ti-check me-1"></i>

            {{ session('success') }}

            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>

        </div>
    @endif


    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">

            <i class="ti ti-alert-circle me-1"></i>

            {{ session('error') }}

            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>

        </div>
    @endif


    {{-- ============================================================
        SEARCH
    ============================================================= --}}

    <div class="card shadow-sm mb-3">

        <div class="card-body">

            <div class="row align-items-center">

                <div class="col-md-6">

                    <div class="input-group">

                        <span class="input-group-text">
                            <i class="ti ti-search"></i>
                        </span>

                        <input type="text" class="form-control" placeholder="Cari kategori atau tarif..."
                            wire:model.live.debounce.400ms="search">

                        @if ($search)
                            <button type="button" class="btn btn-outline-secondary" wire:click="$set('search', '')">
                                <i class="ti ti-x"></i>
                            </button>
                        @endif

                    </div>

                </div>

                <div class="col-md-6 text-md-end mt-2 mt-md-0">

                    <span class="text-muted small">
                        Menampilkan
                        {{ $categories->total() }}
                        kategori
                    </span>

                </div>

            </div>

        </div>

    </div>


    {{-- ============================================================
        CATEGORY LIST
    ============================================================= --}}

    <div class="card shadow-sm">

        <div class="card-header">

            <div class="d-flex justify-content-between align-items-center">

                <div>

                    <i class="ti ti-category me-1"></i>

                    <strong>
                        Kategori Tarif
                    </strong>

                </div>

                <span class="badge bg-light-primary text-primary">

                    {{ $categories->total() }}

                    Kategori

                </span>

            </div>

        </div>


        <div class="card-body p-0">

            @forelse($categories as $category)

                <div class="border-bottom" wire:key="category-{{ $category->id }}">

                    {{-- ====================================================
                        CATEGORY HEADER
                    ===================================================== --}}

                    <div class="p-3">

                        <div class="row align-items-center">

                            <div class="col-md-7">

                                <div class="d-flex align-items-start">

                                    <button type="button" class="btn btn-sm btn-light me-3"
                                        wire:click="selectCategory({{ $category->id }})">

                                        @if ($selectedCategoryId == $category->id)
                                            <i class="ti ti-chevron-down"></i>
                                        @else
                                            <i class="ti ti-chevron-right"></i>
                                        @endif

                                    </button>


                                    <div>

                                        <h6 class="mb-1">

                                            {{ $category->name }}

                                            @if ($category->is_active)
                                                <span class="badge bg-success-subtle text-success ms-2">
                                                    Aktif
                                                </span>
                                            @else
                                                <span class="badge bg-secondary-subtle text-secondary ms-2">
                                                    Tidak Aktif
                                                </span>
                                            @endif

                                        </h6>


                                        @if ($category->description)
                                            <div class="text-muted small">
                                                {{ $category->description }}
                                            </div>
                                        @endif

                                    </div>

                                </div>

                            </div>


                            <div class="col-md-2 text-md-center mt-2 mt-md-0">

                                <div class="text-muted small">
                                    Detail Tarif
                                </div>

                                <strong>
                                    {{ $category->tariffs_count }}
                                </strong>

                                <span class="text-muted">
                                    / {{ $category->active_tariffs_count }} aktif
                                </span>

                            </div>


                            <div class="col-md-3 text-md-end mt-2 mt-md-0">

                                <button type="button" class="btn btn-sm btn-primary"
                                    wire:click="createTariff({{ $category->id }})" title="Tambah tarif">

                                    <i class="ti ti-plus me-1"></i>

                                    Tarif

                                </button>


                                <button type="button" class="btn btn-sm btn-light"
                                    wire:click="editCategory({{ $category->id }})" title="Edit kategori">

                                    <i class="ti ti-edit"></i>

                                </button>


                                <button type="button" class="btn btn-sm btn-light text-danger"
                                    wire:click="confirmDeleteCategory({{ $category->id }})" title="Hapus kategori">

                                    <i class="ti ti-trash"></i>

                                </button>

                            </div>

                        </div>

                    </div>


                    {{-- ====================================================
                        TARIF DETAIL
                    ===================================================== --}}

                    @if ($selectedCategoryId == $category->id)
                        <div class="bg-light p-3">

                            <div class="d-flex justify-content-between align-items-center mb-3">

                                <div>

                                    <strong>
                                        Detail Tarif
                                    </strong>

                                    <div class="text-muted small">
                                        {{ $category->name }}
                                    </div>

                                </div>


                                <button type="button" class="btn btn-sm btn-primary"
                                    wire:click="createTariff({{ $category->id }})">

                                    <i class="ti ti-plus me-1"></i>

                                    Tambah Tarif

                                </button>

                            </div>


                            @if ($category->tariffs->count())
                                <div class="table-responsive">

                                    <table class="table table-hover bg-white align-middle mb-0">

                                        <thead>

                                            <tr>

                                                <th width="60" class="text-center">
                                                    #
                                                </th>

                                                <th>
                                                    Nama Tarif
                                                </th>

                                                <th width="180" class="text-end">
                                                    Tarif
                                                </th>

                                                <th width="180">
                                                    Satuan
                                                </th>

                                                <th width="110" class="text-center">
                                                    Status
                                                </th>

                                                <th width="110" class="text-center">
                                                    Aksi
                                                </th>

                                            </tr>

                                        </thead>


                                        <tbody>

                                            @foreach ($category->tariffs as $tariff)
                                                <tr wire:key="tariff-{{ $tariff->id }}">

                                                    <td class="text-center">

                                                        {{ $tariff->sort_order }}

                                                    </td>


                                                    <td>

                                                        <div class="fw-semibold">

                                                            {{ $tariff->name }}

                                                        </div>


                                                        @if ($tariff->description)
                                                            <div class="text-muted small">

                                                                {{ $tariff->description }}

                                                            </div>
                                                        @endif

                                                    </td>


                                                    <td class="text-end">

                                                        @if ((float) $tariff->amount == 0)
                                                            <span class="badge bg-success-subtle text-success">

                                                                Free

                                                            </span>
                                                        @else
                                                            <strong>

                                                                Rp
                                                                {{ number_format($tariff->amount, 0, ',', '.') }}

                                                            </strong>
                                                        @endif

                                                    </td>


                                                    <td>

                                                        {{ $tariff->unit ?: '-' }}

                                                    </td>


                                                    <td class="text-center">

                                                        @if ($tariff->is_active)
                                                            <span class="badge bg-success">

                                                                Aktif

                                                            </span>
                                                        @else
                                                            <span class="badge bg-secondary">

                                                                Tidak Aktif

                                                            </span>
                                                        @endif

                                                    </td>


                                                    <td class="text-center">

                                                        <div class="btn-group">

                                                            <button type="button" class="btn btn-sm btn-light"
                                                                wire:click="editTariff({{ $tariff->id }})"
                                                                title="Edit">

                                                                <i class="ti ti-edit"></i>

                                                            </button>


                                                            <button type="button"
                                                                class="btn btn-sm btn-light text-danger"
                                                                wire:click="confirmDeleteTariff({{ $tariff->id }})"
                                                                title="Hapus">

                                                                <i class="ti ti-trash"></i>

                                                            </button>

                                                        </div>

                                                    </td>

                                                </tr>
                                            @endforeach

                                        </tbody>

                                    </table>

                                </div>
                            @else
                                <div class="text-center py-4">

                                    <i class="ti ti-receipt-off fs-2 text-muted"></i>

                                    <div class="text-muted mt-2">

                                        Belum ada detail tarif.

                                    </div>

                                    <button type="button" class="btn btn-sm btn-primary mt-2"
                                        wire:click="createTariff({{ $category->id }})">

                                        <i class="ti ti-plus me-1"></i>

                                        Tambah Tarif

                                    </button>

                                </div>
                            @endif

                        </div>
                    @endif

                </div>

            @empty

                <div class="text-center py-5">

                    <i class="ti ti-database-off fs-1 text-muted"></i>

                    <h6 class="mt-3">
                        Belum ada kategori tarif
                    </h6>

                    <p class="text-muted">
                        Silakan tambahkan kategori tarif terlebih dahulu.
                    </p>

                    <button type="button" class="btn btn-primary" wire:click="createCategory">

                        <i class="ti ti-plus me-1"></i>

                        Tambah Kategori

                    </button>

                </div>

            @endforelse

        </div>


        {{-- ============================================================
            PAGINATION
        ============================================================= --}}

        @if ($categories->hasPages())
            <div class="card-footer">

                {{ $categories->links() }}

            </div>
        @endif

    </div>


    {{-- ================================================================
        MODAL CATEGORY
    ================================================================= --}}

    <div wire:ignore.self class="modal fade" id="categoryModal" tabindex="-1" aria-hidden="true">

        <div class="modal-dialog">

            <div class="modal-content">

                <div class="modal-header">

                    <h5 class="modal-title">

                        <i class="ti ti-category me-1"></i>

                        {{ $categoryId ? 'Edit Kategori Tarif' : 'Tambah Kategori Tarif' }}

                    </h5>


                    <button type="button" class="btn-close" wire:click="closeCategoryModal"></button>

                </div>


                <form wire:submit="saveCategory">

                    <div class="modal-body">

                        {{-- Nama --}}

                        <div class="mb-3">

                            <label class="form-label">

                                Nama Kategori

                                <span class="text-danger">*</span>

                            </label>


                            <input type="text" class="form-control @error('categoryName') is-invalid @enderror"
                                wire:model="categoryName" placeholder="Contoh: Survei Pendahuluan" autofocus>


                            @error('categoryName')
                                <div class="invalid-feedback">

                                    {{ $message }}

                                </div>
                            @enderror

                        </div>


                        {{-- Description --}}

                        <div class="mb-3">

                            <label class="form-label">

                                Deskripsi

                            </label>


                            <textarea rows="4" class="form-control @error('categoryDescription') is-invalid @enderror"
                                wire:model="categoryDescription" placeholder="Deskripsi kategori..."></textarea>


                            @error('categoryDescription')
                                <div class="invalid-feedback">

                                    {{ $message }}

                                </div>
                            @enderror

                        </div>


                        {{-- Active --}}

                        <div class="form-check form-switch">

                            <input type="checkbox" class="form-check-input" id="categoryIsActive"
                                wire:model="categoryIsActive">

                            <label class="form-check-label" for="categoryIsActive">

                                Kategori Aktif

                            </label>

                        </div>

                    </div>


                    <div class="modal-footer">

                        <button type="button" class="btn btn-light" wire:click="closeCategoryModal">

                            Batal

                        </button>


                        <button type="submit" class="btn btn-primary" wire:loading.attr="disabled"
                            wire:target="saveCategory">

                            <span wire:loading.remove wire:target="saveCategory">

                                <i class="ti ti-device-floppy me-1"></i>

                                Simpan

                            </span>


                            <span wire:loading wire:target="saveCategory">

                                <span class="spinner-border spinner-border-sm me-1"></span>

                                Menyimpan...

                            </span>

                        </button>

                    </div>

                </form>

            </div>

        </div>

    </div>


    {{-- ================================================================
        MODAL TARIF
    ================================================================= --}}

    <div wire:ignore.self class="modal fade" id="tariffModal" tabindex="-1" aria-hidden="true">

        <div class="modal-dialog modal-lg">

            <div class="modal-content">

                <div class="modal-header">

                    <h5 class="modal-title">

                        <i class="ti ti-receipt me-1"></i>

                        {{ $tariffId ? 'Edit Detail Tarif' : 'Tambah Detail Tarif' }}

                    </h5>


                    <button type="button" class="btn-close" wire:click="closeTariffModal"></button>

                </div>


                <form wire:submit="saveTariff">

                    <div class="modal-body">

                        <div class="row">

                            {{-- Kategori --}}

                            <div class="col-md-12">

                                <div class="mb-3">

                                    <label class="form-label">

                                        Kategori

                                        <span class="text-danger">*</span>

                                    </label>


                                    <select class="form-select @error('tariffCategoryId') is-invalid @enderror"
                                        wire:model="tariffCategoryId">

                                        <option value="">

                                            -- Pilih Kategori --

                                        </option>


                                        @foreach ($categoryOptions as $categoryOption)
                                            <option value="{{ $categoryOption->id }}">
                                                {{ $categoryOption->name }}
                                            </option>
                                        @endforeach

                                    </select>


                                    @error('tariffCategoryId')
                                        <div class="invalid-feedback">

                                            {{ $message }}

                                        </div>
                                    @enderror

                                </div>

                            </div>


                            {{-- Nama --}}

                            <div class="col-md-8">

                                <div class="mb-3">

                                    <label class="form-label">

                                        Nama Tarif

                                        <span class="text-danger">*</span>

                                    </label>


                                    <input type="text"
                                        class="form-control @error('tariffName') is-invalid @enderror"
                                        wire:model="tariffName" placeholder="Contoh: DIII">


                                    @error('tariffName')
                                        <div class="invalid-feedback">

                                            {{ $message }}

                                        </div>
                                    @enderror

                                </div>

                            </div>


                            {{-- Sort Order --}}

                            <div class="col-md-4">

                                <div class="mb-3">

                                    <label class="form-label">

                                        Urutan

                                        <span class="text-danger">*</span>

                                    </label>


                                    <input type="number" min="0"
                                        class="form-control @error('tariffSortOrder') is-invalid @enderror"
                                        wire:model="tariffSortOrder">


                                    @error('tariffSortOrder')
                                        <div class="invalid-feedback">

                                            {{ $message }}

                                        </div>
                                    @enderror

                                </div>

                            </div>


                            {{-- Amount --}}

                            <div class="col-md-6">

                                <div class="mb-3">

                                    <label class="form-label">

                                        Tarif

                                        <span class="text-danger">*</span>

                                    </label>


                                    <div class="input-group">

                                        <span class="input-group-text">

                                            Rp

                                        </span>


                                        <input type="number" min="0" step="1"
                                            class="form-control @error('tariffAmount') is-invalid @enderror"
                                            wire:model="tariffAmount">

                                    </div>


                                    @error('tariffAmount')
                                        <div class="text-danger small mt-1">

                                            {{ $message }}

                                        </div>
                                    @enderror

                                </div>

                            </div>


                            {{-- Unit --}}

                            <div class="col-md-6">

                                <div class="mb-3">

                                    <label class="form-label">

                                        Satuan

                                    </label>


                                    <input type="text"
                                        class="form-control @error('tariffUnit') is-invalid @enderror"
                                        wire:model="tariffUnit" placeholder="Contoh: Per Judul Penelitian">


                                    @error('tariffUnit')
                                        <div class="invalid-feedback">

                                            {{ $message }}

                                        </div>
                                    @enderror

                                </div>

                            </div>


                            {{-- Description --}}

                            <div class="col-md-12">

                                <div class="mb-3">

                                    <label class="form-label">

                                        Keterangan

                                    </label>


                                    <textarea rows="3" class="form-control @error('tariffDescription') is-invalid @enderror"
                                        wire:model="tariffDescription" placeholder="Keterangan tambahan..."></textarea>


                                    @error('tariffDescription')
                                        <div class="invalid-feedback">

                                            {{ $message }}

                                        </div>
                                    @enderror

                                </div>

                            </div>


                            {{-- Active --}}

                            <div class="col-md-12">

                                <div class="form-check form-switch">

                                    <input type="checkbox" class="form-check-input" id="tariffIsActive"
                                        wire:model="tariffIsActive">


                                    <label class="form-check-label" for="tariffIsActive">

                                        Tarif Aktif

                                    </label>

                                </div>

                            </div>

                        </div>

                    </div>


                    <div class="modal-footer">

                        <button type="button" class="btn btn-light" wire:click="closeTariffModal">

                            Batal

                        </button>


                        <button type="submit" class="btn btn-primary" wire:loading.attr="disabled"
                            wire:target="saveTariff">

                            <span wire:loading.remove wire:target="saveTariff">

                                <i class="ti ti-device-floppy me-1"></i>

                                Simpan

                            </span>


                            <span wire:loading wire:target="saveTariff">

                                <span class="spinner-border spinner-border-sm me-1"></span>

                                Menyimpan...

                            </span>

                        </button>

                    </div>

                </form>

            </div>

        </div>

    </div>


    {{-- ================================================================
        DELETE CATEGORY MODAL
    ================================================================= --}}

    <div wire:ignore.self class="modal fade" id="deleteCategoryModal" tabindex="-1" aria-hidden="true">

        <div class="modal-dialog modal-dialog-centered">

            <div class="modal-content">

                <div class="modal-header">

                    <h5 class="modal-title text-danger">

                        <i class="ti ti-alert-triangle me-1"></i>

                        Hapus Kategori

                    </h5>


                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>

                </div>


                <div class="modal-body">

                    <p class="mb-0">

                        Apakah Anda yakin ingin menghapus kategori ini?

                    </p>


                    <div class="alert alert-warning mt-3 mb-0">

                        <i class="ti ti-alert-triangle me-1"></i>

                        Seluruh detail tarif yang berada di dalam kategori
                        juga akan ikut dihapus.

                    </div>

                </div>


                <div class="modal-footer">

                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">

                        Batal

                    </button>


                    <button type="button" class="btn btn-danger" wire:click="deleteCategory"
                        wire:loading.attr="disabled" wire:target="deleteCategory">

                        <span wire:loading.remove wire:target="deleteCategory">

                            <i class="ti ti-trash me-1"></i>

                            Hapus

                        </span>


                        <span wire:loading wire:target="deleteCategory">

                            <span class="spinner-border spinner-border-sm me-1"></span>

                            Menghapus...

                        </span>

                    </button>

                </div>

            </div>

        </div>

    </div>


    {{-- ================================================================
        DELETE TARIF MODAL
    ================================================================= --}}

    <div wire:ignore.self class="modal fade" id="deleteTariffModal" tabindex="-1" aria-hidden="true">

        <div class="modal-dialog modal-dialog-centered">

            <div class="modal-content">

                <div class="modal-header">

                    <h5 class="modal-title text-danger">

                        <i class="ti ti-alert-triangle me-1"></i>

                        Hapus Detail Tarif

                    </h5>


                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>

                </div>


                <div class="modal-body">

                    <p class="mb-0">

                        Apakah Anda yakin ingin menghapus detail tarif ini?

                    </p>

                </div>


                <div class="modal-footer">

                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">

                        Batal

                    </button>


                    <button type="button" class="btn btn-danger" wire:click="deleteTariff"
                        wire:loading.attr="disabled" wire:target="deleteTariff">

                        <span wire:loading.remove wire:target="deleteTariff">

                            <i class="ti ti-trash me-1"></i>

                            Hapus

                        </span>


                        <span wire:loading wire:target="deleteTariff">

                            <span class="spinner-border spinner-border-sm me-1"></span>

                            Menghapus...

                        </span>

                    </button>

                </div>

            </div>

        </div>

    </div>


    {{-- ================================================================
        BOOTSTRAP MODAL JAVASCRIPT
    ================================================================= --}}

    @script
        <script>
            const categoryModalElement =
                document.getElementById('categoryModal');

            const tariffModalElement =
                document.getElementById('tariffModal');

            const deleteCategoryModalElement =
                document.getElementById('deleteCategoryModal');

            const deleteTariffModalElement =
                document.getElementById('deleteTariffModal');


            const categoryModal =
                new bootstrap.Modal(categoryModalElement);

            const tariffModal =
                new bootstrap.Modal(tariffModalElement);

            const deleteCategoryModal =
                new bootstrap.Modal(deleteCategoryModalElement);

            const deleteTariffModal =
                new bootstrap.Modal(deleteTariffModalElement);


            $wire.on('show-category-modal', () => {

                categoryModal.show();

            });


            $wire.on('hide-category-modal', () => {

                categoryModal.hide();

            });


            $wire.on('show-tariff-modal', () => {

                tariffModal.show();

            });


            $wire.on('hide-tariff-modal', () => {

                tariffModal.hide();

            });


            $wire.on('show-delete-category-modal', () => {

                deleteCategoryModal.show();

            });


            $wire.on('hide-delete-category-modal', () => {

                deleteCategoryModal.hide();

            });


            $wire.on('show-delete-tariff-modal', () => {

                deleteTariffModal.show();

            });


            $wire.on('hide-delete-tariff-modal', () => {

                deleteTariffModal.hide();

            });
        </script>
    @endscript

</div>
