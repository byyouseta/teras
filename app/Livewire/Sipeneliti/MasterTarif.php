<?php

namespace App\Livewire\Sipeneliti;

use App\Models\ResearchTariff;
use App\Models\ResearchTariffCategories;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\WithPagination;

class MasterTarif extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    /*
    |--------------------------------------------------------------------------
    | General
    |--------------------------------------------------------------------------
    */

    public $search = '';

    public $selectedCategoryId = null;

    /*
    |--------------------------------------------------------------------------
    | Category Form
    |--------------------------------------------------------------------------
    */

    public $categoryId = null;

    public $categoryName = '';

    public $categoryDescription = '';

    public $categoryIsActive = true;

    public $showCategoryModal = false;

    /*
    |--------------------------------------------------------------------------
    | Tariff Form
    |--------------------------------------------------------------------------
    */

    public $tariffId = null;

    public $tariffCategoryId = null;

    public $tariffName = '';

    public $tariffAmount = 0;

    public $tariffUnit = '';

    public $tariffDescription = '';

    public $tariffSortOrder = 0;

    public $tariffIsActive = true;

    public $showTariffModal = false;

    /*
    |--------------------------------------------------------------------------
    | Confirmation
    |--------------------------------------------------------------------------
    */

    public $deleteCategoryId = null;

    public $deleteTariffId = null;

    /*
    |--------------------------------------------------------------------------
    | Validation
    |--------------------------------------------------------------------------
    */

    protected function categoryRules(): array
    {
        return [
            'categoryName' => [
                'required',
                'string',
                'max:255',
            ],

            'categoryDescription' => [
                'nullable',
                'string',
            ],

            'categoryIsActive' => [
                'boolean',
            ],
        ];
    }

    protected function tariffRules(): array
    {
        return [
            'tariffCategoryId' => [
                'required',
                'exists:research_tariff_categories,id',
            ],

            'tariffName' => [
                'required',
                'string',
                'max:255',
            ],

            'tariffAmount' => [
                'required',
                'numeric',
                'min:0',
            ],

            'tariffUnit' => [
                'nullable',
                'string',
                'max:100',
            ],

            'tariffDescription' => [
                'nullable',
                'string',
            ],

            'tariffSortOrder' => [
                'required',
                'integer',
                'min:0',
            ],

            'tariffIsActive' => [
                'boolean',
            ],
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Search
    |--------------------------------------------------------------------------
    */

    public function updatedSearch()
    {
        $this->resetPage();
    }

    /*
    |--------------------------------------------------------------------------
    | Category
    |--------------------------------------------------------------------------
    */

    public function createCategory()
    {
        $this->resetCategoryForm();

        $this->showCategoryModal = true;

        $this->dispatch('show-category-modal');
    }

    public function editCategory($id)
    {
        $category = ResearchTariffCategories::findOrFail($id);

        $this->categoryId = $category->id;

        $this->categoryName = $category->name;

        $this->categoryDescription = $category->description;

        $this->categoryIsActive = $category->is_active;

        $this->resetValidation();

        $this->showCategoryModal = true;

        $this->dispatch('show-category-modal');
    }

    public function saveCategory()
    {
        $this->validate($this->categoryRules());

        try {

            DB::transaction(function () {

                ResearchTariffCategories::updateOrCreate(
                    [
                        'id' => $this->categoryId,
                    ],
                    [
                        'name' => $this->categoryName,
                        'description' => $this->categoryDescription,
                        'is_active' => $this->categoryIsActive,
                    ]
                );

            });

            $this->closeCategoryModal();

            session()->flash(
                'success',
                $this->categoryId
                    ? 'Kategori tarif berhasil diperbarui.'
                    : 'Kategori tarif berhasil ditambahkan.'
            );

            $this->resetCategoryForm();

        } catch (\Throwable $e) {

            report($e);

            session()->flash(
                'error',
                'Terjadi kesalahan saat menyimpan kategori tarif.'
            );
        }
    }

    public function confirmDeleteCategory($id)
    {
        $this->deleteCategoryId = $id;

        $this->dispatch('show-delete-category-modal');
    }

    public function deleteCategory()
    {
        if (! $this->deleteCategoryId) {
            return;
        }

        try {

            $category = ResearchTariffCategories::findOrFail(
                $this->deleteCategoryId
            );

            /*
             * FK cascadeOnDelete() akan menghapus
             * seluruh detail tarif.
             */
            $category->delete();

            if (
                $this->selectedCategoryId &&
                $this->selectedCategoryId == $this->deleteCategoryId
            ) {
                $this->selectedCategoryId = null;
            }

            $this->deleteCategoryId = null;

            $this->dispatch('hide-delete-category-modal');

            session()->flash(
                'success',
                'Kategori tarif berhasil dihapus.'
            );

        } catch (\Throwable $e) {

            report($e);

            session()->flash(
                'error',
                'Kategori tarif gagal dihapus.'
            );
        }
    }

    /*
    |--------------------------------------------------------------------------
    | Select Category
    |--------------------------------------------------------------------------
    */

    public function selectCategory($id)
    {
        if ($this->selectedCategoryId == $id) {

            $this->selectedCategoryId = null;

        } else {

            $this->selectedCategoryId = $id;
        }

        $this->resetPage();
    }

    /*
    |--------------------------------------------------------------------------
    | Tariff
    |--------------------------------------------------------------------------
    */

    public function createTariff($categoryId = null)
    {
        $this->resetTariffForm();

        if ($categoryId) {

            $this->tariffCategoryId = $categoryId;

            /*
             * Ambil sort_order terakhir dalam kategori
             */
            $lastOrder = ResearchTariff::query()
                ->where(
                    'research_tariff_category_id',
                    $categoryId
                )
                ->max('sort_order');

            $this->tariffSortOrder = ($lastOrder ?? 0) + 1;
        }

        $this->showTariffModal = true;

        $this->dispatch('show-tariff-modal');
    }

    public function editTariff($id)
    {
        $tariff = ResearchTariff::findOrFail($id);

        $this->tariffId = $tariff->id;

        $this->tariffCategoryId =
            $tariff->research_tariff_category_id;

        $this->tariffName = $tariff->name;

        $this->tariffAmount = $tariff->amount;

        $this->tariffUnit = $tariff->unit;

        $this->tariffDescription = $tariff->description;

        $this->tariffSortOrder = $tariff->sort_order;

        $this->tariffIsActive = $tariff->is_active;

        $this->resetValidation();

        $this->showTariffModal = true;

        $this->dispatch('show-tariff-modal');
    }

    public function saveTariff()
    {
        $this->validate($this->tariffRules());

        try {

            DB::transaction(function () {

                ResearchTariff::updateOrCreate(
                    [
                        'id' => $this->tariffId,
                    ],
                    [
                        'research_tariff_category_id' => $this->tariffCategoryId,

                        'name' => $this->tariffName,

                        'amount' => $this->tariffAmount,

                        'unit' => $this->tariffUnit,

                        'description' => $this->tariffDescription,

                        'sort_order' => $this->tariffSortOrder,

                        'is_active' => $this->tariffIsActive,
                    ]
                );

            });

            $this->closeTariffModal();

            session()->flash(
                'success',
                $this->tariffId
                    ? 'Detail tarif berhasil diperbarui.'
                    : 'Detail tarif berhasil ditambahkan.'
            );

            $this->resetTariffForm();

        } catch (\Throwable $e) {

            report($e);

            session()->flash(
                'error',
                'Terjadi kesalahan saat menyimpan detail tarif.'
            );
        }
    }

    public function confirmDeleteTariff($id)
    {
        $this->deleteTariffId = $id;

        $this->dispatch('show-delete-tariff-modal');
    }

    public function deleteTariff()
    {
        if (! $this->deleteTariffId) {
            return;
        }

        try {

            ResearchTariff::findOrFail(
                $this->deleteTariffId
            )->delete();

            $this->deleteTariffId = null;

            $this->dispatch('hide-delete-tariff-modal');

            session()->flash(
                'success',
                'Detail tarif berhasil dihapus.'
            );

        } catch (\Throwable $e) {

            report($e);

            session()->flash(
                'error',
                'Detail tarif gagal dihapus.'
            );
        }
    }

    /*
    |--------------------------------------------------------------------------
    | Modal
    |--------------------------------------------------------------------------
    */

    public function closeCategoryModal()
    {
        $this->showCategoryModal = false;

        $this->dispatch('hide-category-modal');
    }

    public function closeTariffModal()
    {
        $this->showTariffModal = false;

        $this->dispatch('hide-tariff-modal');
    }

    /*
    |--------------------------------------------------------------------------
    | Reset
    |--------------------------------------------------------------------------
    */

    public function resetCategoryForm()
    {
        $this->categoryId = null;

        $this->categoryName = '';

        $this->categoryDescription = '';

        $this->categoryIsActive = true;

        $this->resetValidation();
    }

    public function resetTariffForm()
    {
        $this->tariffId = null;

        $this->tariffCategoryId =
            $this->selectedCategoryId;

        $this->tariffName = '';

        $this->tariffAmount = 0;

        $this->tariffUnit = '';

        $this->tariffDescription = '';

        $this->tariffSortOrder = 1;

        $this->tariffIsActive = true;

        $this->resetValidation();
    }

    /*
    |--------------------------------------------------------------------------
    | Render
    |--------------------------------------------------------------------------
    */

    public function render()
    {
        $categories = ResearchTariffCategories::query()
            ->withCount([
                'tariffs',
                'tariffs as active_tariffs_count' => function ($query) {
                    $query->where('is_active', true);
                },
            ])
            ->with([
                'tariffs' => function ($query) {
                    $query
                        ->orderBy('sort_order')
                        ->orderBy('name');
                },
            ])
            ->when(
                $this->search,
                function ($query) {

                    $search = '%'.$this->search.'%';

                    $query->where(function ($q) use ($search) {

                        $q->where(
                            'name',
                            'like',
                            $search
                        )
                            ->orWhere(
                                'description',
                                'like',
                                $search
                            )
                            ->orWhereHas(
                                'tariffs',
                                function ($tariffQuery) use ($search) {

                                    $tariffQuery
                                        ->where(
                                            'name',
                                            'like',
                                            $search
                                        )

                                        ->orWhere(
                                            'unit',
                                            'like',
                                            $search
                                        )

                                        ->orWhere(
                                            'description',
                                            'like',
                                            $search
                                        );
                                }
                            );

                    });

                }
            )
            ->orderBy('name')
            ->paginate(10);

        $categoryOptions = ResearchTariffCategories::query()
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        return view(
            'livewire.sipeneliti.master-tarif',
            compact('categories', 'categoryOptions')
        );
    }
}

// public function render()
// {
//     return view('livewire.sipeneliti.master-tarif');
// }
// }
