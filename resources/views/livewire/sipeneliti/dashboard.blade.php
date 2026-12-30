<div>

    {{-- ========================================================= --}}
    {{-- STATISTIC CARDS --}}
    {{-- ========================================================= --}}

    <div class="row">

        {{-- Total Penelitian --}}
        <div class="col-md-6 col-xl-3">
            <div class="card shadow-sm">
                <div class="card-body">

                    <div class="d-flex align-items-center">

                        <div class="avtar avtar-l bg-light-primary rounded">
                            <i class="ti ti-users fs-3 text-primary"></i>
                        </div>

                        <div class="ms-3">
                            <p class="text-muted mb-1">
                                Peneliti Diusulkan
                            </p>

                            <h3 class="mb-0">
                                {{ number_format($totalResearchers, 0, ',', '.') }}
                            </h3>
                        </div>

                    </div>

                </div>
            </div>
        </div>


        {{-- Disetujui --}}
        <div class="col-md-6 col-xl-3">
            <div class="card shadow-sm">
                <div class="card-body">

                    <div class="d-flex align-items-center">

                        <div class="avtar avtar-l bg-light-success rounded">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round"
                                class="icon icon-tabler icons-tabler-outline icon-tabler-circle-check">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                <path d="M3 12a9 9 0 1 0 18 0a9 9 0 1 0 -18 0" />
                                <path d="M9 12l2 2l4 -4" />
                            </svg>
                        </div>

                        <div class="ms-3">
                            <p class="text-muted mb-1">
                                Penelitian Disetujui
                            </p>

                            <h3 class="mb-0 text-success">
                                {{ number_format($approvedResearchers, 0, ',', '.') }}
                            </h3>
                        </div>

                    </div>

                </div>
            </div>
        </div>


        {{-- Berproses --}}
        <div class="col-md-6 col-xl-3">
            <div class="card shadow-sm">
                <div class="card-body">

                    <div class="d-flex align-items-center">

                        <div class="avtar avtar-l bg-light-warning rounded">

                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round"
                                class="icon icon-tabler icons-tabler-outline icon-tabler-progress-check">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                <path d="M10 20.777a8.942 8.942 0 0 1 -2.48 -.969" />
                                <path d="M14 3.223a9.003 9.003 0 0 1 0 17.554" />
                                <path d="M4.579 17.093a8.961 8.961 0 0 1 -1.227 -2.592" />
                                <path d="M3.124 10.5c.16 -.95 .468 -1.85 .9 -2.675l.169 -.305" />
                                <path d="M6.907 4.579a8.954 8.954 0 0 1 3.093 -1.356" />
                                <path d="M9 12l2 2l4 -4" />
                            </svg>
                        </div>

                        <div class="ms-3">
                            <p class="text-muted mb-1">
                                Sedang Berproses
                            </p>

                            <h3 class="mb-0 text-warning">
                                {{ number_format($processingResearchers, 0, ',', '.') }}
                            </h3>
                        </div>

                    </div>

                </div>
            </div>
        </div>


        {{-- Pendapatan --}}
        <div class="col-md-6 col-xl-3">
            <div class="card shadow-sm">
                <div class="card-body">

                    <div class="d-flex align-items-center">

                        <div class="avtar avtar-l bg-light-info rounded">
                            <i class="ti ti-cash fs-3 text-info"></i>
                        </div>

                        <div class="ms-3">

                            <p class="text-muted mb-1">
                                Pendapatan Penelitian
                            </p>

                            <h4 class="mb-0 text-info">
                                Rp {{ number_format($totalRevenue, 0, ',', '.') }}
                            </h4>

                        </div>

                    </div>

                </div>
            </div>
        </div>

    </div>


    {{-- ========================================================= --}}
    {{-- CHART --}}
    {{-- ========================================================= --}}

    <div class="row">

        {{-- TREND --}}
        <div class="col-xl-8">
            <div class="card shadow-sm">

                <div class="card-header">
                    <div class="d-flex align-items-center justify-content-between gap-2">

                        <h5 class="mb-0">
                            <i class="ti ti-chart-line me-1"></i>
                            Tren Penelitian
                        </h5>

                        <select class="form-select form-select-sm w-auto" wire:model.live.debounce.500ms="selectedYear">

                            @foreach ($availableYears as $year)
                                <option value="{{ $year }}">
                                    {{ $year }}
                                </option>
                            @endforeach

                        </select>

                    </div>
                </div>

                <div class="card-body">

                    <div id="researchTrendChart" wire:ignore style="min-height: 350px;">
                    </div>

                </div>

            </div>
        </div>


        {{-- JENIS --}}
        <div class="col-xl-4">
            <div class="card shadow-sm">

                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="ti ti-chart-donut me-1"></i>
                        Jenis Penelitian
                    </h5>
                </div>

                <div class="card-body">

                    <div id="researchTypeChart" wire:ignore style="min-height: 350px;">
                    </div>

                </div>

            </div>
        </div>

    </div>


    {{-- STATUS --}}
    <div class="card shadow-sm">

        <div class="card-header">
            <h5 class="mb-0">
                <i class="ti ti-chart-bar me-1"></i>
                Status Penelitian
            </h5>
        </div>

        <div class="card-body">

            <div id="researchStatusChart" wire:ignore style="min-height: 320px;">
            </div>

        </div>

    </div>

    <script>
        document.addEventListener('livewire:initialized', () => {

            let trendChart;
            let typeChart;
            let statusChart;


            // ==========================================================
            // TREND CHART
            // ==========================================================

            trendChart = new ApexCharts(
                document.querySelector("#researchTrendChart"), {
                    chart: {
                        type: 'area',
                        height: 350,
                        toolbar: {
                            show: false
                        }
                    },

                    series: [{
                        name: 'Penelitian',
                        data: @json($monthlyData ?? [])
                    }],

                    xaxis: {
                        categories: @json($monthlyLabels ?? [])
                    },

                    stroke: {
                        curve: 'smooth',
                        width: 3
                    },

                    dataLabels: {
                        enabled: true
                    }
                }
            );

            trendChart.render();


            // ==========================================================
            // JENIS PENELITIAN
            // ==========================================================

            typeChart = new ApexCharts(
                document.querySelector("#researchTypeChart"), {
                    chart: {
                        type: 'donut',
                        height: 350
                    },

                    series: [
                        Number(@json($clinicalResearch ?? 0)),
                        Number(@json($nonClinicalResearch ?? 0))
                    ],

                    labels: [
                        'Klinis',
                        'Non Klinis'
                    ],

                    legend: {
                        position: 'bottom'
                    },

                    dataLabels: {
                        enabled: true
                    }
                }
            );

            typeChart.render();


            // ==========================================================
            // STATUS
            // ==========================================================

            statusChart = new ApexCharts(
                document.querySelector("#researchStatusChart"), {
                    chart: {
                        type: 'bar',
                        height: 320,
                        toolbar: {
                            show: false
                        }
                    },

                    series: [{
                        name: 'Penelitian',
                        data: @json($statusData ?? [])
                    }],

                    xaxis: {
                        categories: @json($statusLabels ?? [])
                    },

                    plotOptions: {
                        bar: {
                            horizontal: false,
                            columnWidth: '50%',
                            borderRadius: 5
                        }
                    },

                    dataLabels: {
                        enabled: true
                    }
                }
            );

            statusChart.render();


            // ==========================================================
            // LIVEWIRE UPDATE
            // ==========================================================

            Livewire.on('updateResearchChart', (event) => {

                console.log('Research chart update:', event);


                // ------------------------------------------------------
                // Trend
                // ------------------------------------------------------

                if (trendChart) {

                    trendChart.updateOptions({
                        series: [{
                            name: 'Penelitian',
                            data: (event.monthlyData ?? []).map(Number)
                        }],

                        xaxis: {
                            categories: event.monthlyLabels ?? []
                        }
                    });

                }


                // ------------------------------------------------------
                // Jenis
                // ------------------------------------------------------

                if (typeChart) {

                    typeChart.updateSeries([
                        Number(event.clinicalResearch ?? 0),
                        Number(event.nonClinicalResearch ?? 0)
                    ]);

                }


                // ------------------------------------------------------
                // Status
                // ------------------------------------------------------

                if (statusChart) {

                    statusChart.updateOptions({

                        series: [{
                            name: 'Penelitian',
                            data: (event.statusData ?? []).map(Number)
                        }],

                        xaxis: {
                            categories: event.statusLabels ?? []
                        }

                    });

                }

            });

        });
    </script>
</div>

{{-- @push('scripts')
    <script>
        document.addEventListener('livewire:init', () => {

            let trendChart;
            let typeChart;
            let statusChart;

            function renderCharts() {

                // =====================================================
                // TREND
                // =====================================================

                const monthlyData = @json($monthlyResearch);

                const months = [
                    'Jan', 'Feb', 'Mar', 'Apr',
                    'Mei', 'Jun', 'Jul', 'Agu',
                    'Sep', 'Okt', 'Nov', 'Des'
                ];

                const trendData = [];

                for (let i = 1; i <= 12; i++) {
                    trendData.push(
                        monthlyData[i]?.total ?? 0
                    );
                }

                if (trendChart) {
                    trendChart.destroy();
                }

                trendChart = new ApexCharts(
                    document.querySelector('#researchTrendChart'), {
                        chart: {
                            type: 'area',
                            height: 350,
                            toolbar: {
                                show: false
                            }
                        },

                        series: [{
                            name: 'Penelitian',
                            data: trendData
                        }],

                        xaxis: {
                            categories: months
                        },

                        stroke: {
                            curve: 'smooth',
                            width: 3
                        },

                        dataLabels: {
                            enabled: false
                        },

                        yaxis: {
                            min: 0,
                            forceNiceScale: true
                        },

                        tooltip: {
                            y: {
                                formatter: function(value) {
                                    return value + ' penelitian';
                                }
                            }
                        }
                    }
                );

                trendChart.render();


                // =====================================================
                // JENIS PENELITIAN
                // =====================================================

                if (typeChart) {
                    typeChart.destroy();
                }

                typeChart = new ApexCharts(
                    document.querySelector('#researchTypeChart'), {
                        chart: {
                            type: 'donut',
                            height: 350
                        },

                        series: [
                            {{ $clinicalResearch }},
                            {{ $nonClinicalResearch }}
                        ],

                        labels: [
                            'Klinis',
                            'Non Klinis'
                        ],

                        legend: {
                            position: 'bottom'
                        },

                        dataLabels: {
                            enabled: true
                        },

                        tooltip: {
                            y: {
                                formatter: function(value) {
                                    return value + ' penelitian';
                                }
                            }
                        }
                    }
                );

                typeChart.render();


                // =====================================================
                // STATUS
                // =====================================================

                const statusData = @json($statusResearch);

                const statusLabels = Object.keys(statusData);
                const statusValues = Object.values(statusData);

                if (statusChart) {
                    statusChart.destroy();
                }

                statusChart = new ApexCharts(
                    document.querySelector('#researchStatusChart'), {
                        chart: {
                            type: 'bar',
                            height: 320,
                            toolbar: {
                                show: false
                            }
                        },

                        series: [{
                            name: 'Penelitian',
                            data: statusValues
                        }],

                        xaxis: {
                            categories: statusLabels
                        },

                        plotOptions: {
                            bar: {
                                borderRadius: 5,
                                horizontal: false
                            }
                        },

                        dataLabels: {
                            enabled: true
                        }
                    }
                );

                statusChart.render();
            }


            renderCharts();


            // Render ulang setelah Livewire update
            Livewire.hook('morph.updated', () => {
                setTimeout(() => {
                    renderCharts();
                }, 50);
            });

        });
    </script>
@endpush --}}
