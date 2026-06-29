<?php

namespace App\Livewire\Etika;

use Illuminate\Support\Facades\DB;
use Livewire\Attributes\On;
use Livewire\Component;

class KpiLaporan extends Component
{
    public $selectedYear;

    public $avgResponse = 0;
    public $avgSelesai = 0;
    public $backlog = 0;

    public function mount($selectedYear = null)
    {
        $this->selectedYear = $selectedYear ?? date('Y');
        $this->loadData();
    }

    #[On('yearChanged')]
    public function updateYear($year)
    {
        $this->selectedYear = $year;
        $this->loadData();
    }

    public function loadData()
    {
        // 🔥 AVG RESPONSE (jam)
        $this->avgResponse = DB::table('pelaporan_etiks as p')
            ->leftJoin('tindak_lanjut_etikas as t', 'p.id', '=', 't.pelaporan_etik_id')
            ->whereYear('p.created_at', $this->selectedYear)
            ->selectRaw('
        AVG(
            TIMESTAMPDIFF(
                HOUR,
                p.created_at,
                COALESCE(t.created_at, NOW())
            )
        ) as avg_respon
    ')
            ->value('avg_respon') ?? 0;

        // 🔥 AVG SELESAI (hari)
        $this->avgSelesai = DB::table('pelaporan_etiks as p')
            ->leftJoin('tindak_lanjut_etikas as t', 'p.id', '=', 't.pelaporan_etik_id')
            ->whereYear('p.created_at', $this->selectedYear)
            ->whereNotNull('p.resolved_at') // pastikan sudah selesai
            ->selectRaw('AVG(TIMESTAMPDIFF(DAY, p.created_at, p.resolved_at)) as avg_selesai')
            ->value('avg_selesai') ?? 0;

        // 🔥 BACKLOG
        $this->backlog = DB::table('pelaporan_etiks as p')
            ->leftJoin('tindak_lanjut_etikas as t', 'p.id', '=', 't.pelaporan_etik_id')
            ->whereYear('p.created_at', $this->selectedYear)
            ->whereNull('t.id') // belum ada tindak lanjut
            ->count();
    }

    public function render()
    {
        return view('livewire.etika.kpi-laporan');
    }
}
