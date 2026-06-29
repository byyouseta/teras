<div>
    <h6 class="mb-2 f-w-400 text-muted d-flex align-items-center gap-2">
        Agenda yang diajukan
        <select name="tahun" class="form-control form-control-sm w-auto pe-5"
            wire:model.live.debounce.500ms="selectedYear">

            @foreach ($availableYears as $year)
                <option value="{{ $year }}">{{ $year }}</option>
            @endforeach

        </select>
    </h6>
    <h3 class="mb-0">{{ array_sum($dataPoints ?? []) }}</h3>
    {{--
        Wadah untuk Chart.
        ID ini akan digunakan oleh JavaScript (ApexCharts) untuk me-render grafik.
    --}}
    <div id="apexChartContainer" wire:ignore></div>

    {{--
        Skrip JavaScript untuk me-render ApexCharts.
        Kita menggunakan Livewire hooks 'dom:load' untuk memastikan elemen sudah dimuat.
    --}}

    <script>
        let chart;

        document.addEventListener('livewire:initialized', () => {

            chart = new ApexCharts(document.querySelector("#apexChartContainer"), {
                chart: {
                    type: 'bar',
                    height: 350
                },
                series: [{
                    name: 'Agenda Diajukan',
                    data: @json($dataPoints ?? [])
                }],
                xaxis: {
                    categories: @json($labels ?? [])
                },
                plotOptions: {
                    bar: {
                        horizontal: false,
                        columnWidth: '50%', // Mengubah lebar batang
                        borderRadius: 5, // Membuat sudut batang membulat
                    },
                },
                dataLabels: {
                    enabled: true // <-- Atur ini menjadi 'false'
                },
            });

            chart.render();

            Livewire.on('updateChart', (event) => {

                let data = event.data ?? event.detail?.data ?? [];
                let labels = event.labels ?? event.detail?.labels ?? [];

                console.log('UPDATE:', data, labels);

                if (!chart) return;

                chart.updateOptions({
                    series: [{
                        data: data.map(Number) // 🔥 pastikan number
                    }],
                    xaxis: {
                        categories: labels
                    }
                });

            });

        });
    </script>
</div>
