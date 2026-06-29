<div>
    <h6 class="mb-3 text-muted">
        Pelapor (Korban vs Saksi) - {{ $selectedYear }}
    </h6>

    <div id="donutChartPelapor" wire:ignore></div>
</div>

<script>
    document.addEventListener('livewire:initialized', () => {

        let chart = null;

        function renderChart(data, labels) {
            let options = {
                chart: {
                    type: 'donut',
                    height: 320
                },
                series: data,
                labels: labels,
                legend: {
                    position: 'bottom'
                },
                dataLabels: {
                    enabled: true
                }
            };

            if (chart) {
                chart.updateOptions(options);
            } else {
                chart = new ApexCharts(document.querySelector("#donutChartPelapor"), options);
                chart.render();
            }
        }

        // initial render
        renderChart(@json($data), @json($labels));

        // listen update dari Livewire
        Livewire.on('updateDonutChart', (event) => {

            let payload = event[0]; // 🔥 ini kuncinya

            chart.updateSeries(payload.data);
            chart.updateOptions({
                labels: payload.labels
            });
        });

    });
</script>
