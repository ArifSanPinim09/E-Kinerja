@props([
    'id' => 'doughnutChart',
    'labels' => [],
    'data' => [],
    'backgroundColor' => [
        'rgba(59, 130, 246, 0.8)',
        'rgba(16, 185, 129, 0.8)',
        'rgba(251, 191, 36, 0.8)',
        'rgba(239, 68, 68, 0.8)',
        'rgba(139, 92, 246, 0.8)',
        'rgba(236, 72, 153, 0.8)',
    ],
    'height' => '300'
])

<div class="w-full">
    <canvas id="{{ $id }}" height="{{ $height }}" data-chart-type="doughnut"></canvas>
</div>

@push('scripts')
<script>
    (function() {
        const chartId = '{{ $id }}';
        const chartData = {
            labels: @json($labels),
            datasets: [{
                data: @json($data),
                backgroundColor: @json($backgroundColor),
                borderWidth: 2,
                borderColor: '#ffffff',
            }]
        };

        const chartOptions = {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: true,
                    position: 'bottom',
                    labels: {
                        font: {
                            family: "'Inter', sans-serif",
                            size: 12
                        },
                        padding: 15,
                        usePointStyle: true,
                        color: document.documentElement.classList.contains('dark') ? 'rgba(255, 255, 255, 0.9)' : 'rgba(0, 0, 0, 0.9)',
                        generateLabels: function(chart) {
                            const data = chart.data;
                            if (data.labels.length && data.datasets.length) {
                                return data.labels.map((label, i) => {
                                    const value = data.datasets[0].data[i];
                                    const total = data.datasets[0].data.reduce((a, b) => a + b, 0);
                                    const percentage = ((value / total) * 100).toFixed(1);
                                    return {
                                        text: `${label}: ${value} (${percentage}%)`,
                                        fillStyle: data.datasets[0].backgroundColor[i],
                                        hidden: false,
                                        index: i
                                    };
                                });
                            }
                            return [];
                        }
                    }
                },
                tooltip: {
                    enabled: true,
                    backgroundColor: 'rgba(0, 0, 0, 0.8)',
                    titleFont: {
                        family: "'Inter', sans-serif",
                        size: 13
                    },
                    bodyFont: {
                        family: "'Inter', sans-serif",
                        size: 12
                    },
                    padding: 12,
                    cornerRadius: 8,
                    displayColors: true,
                    callbacks: {
                        label: function(context) {
                            const label = context.label || '';
                            const value = context.parsed;
                            const total = context.dataset.data.reduce((a, b) => a + b, 0);
                            const percentage = ((value / total) * 100).toFixed(1);
                            return `${label}: ${value} (${percentage}%)`;
                        }
                    }
                }
            }
        };

        function initChart() {
            const canvas = document.getElementById(chartId);
            if (!canvas) return;

            // Destroy existing chart instance if exists
            if (window.chartInstances && window.chartInstances[chartId]) {
                window.chartInstances[chartId].destroy();
            }

            // Update legend color based on current theme
            chartOptions.plugins.legend.labels.color = document.documentElement.classList.contains('dark')
                ? 'rgba(255, 255, 255, 0.9)'
                : 'rgba(0, 0, 0, 0.9)';

            const ctx = canvas.getContext('2d');
            const chart = new Chart(ctx, {
                type: 'doughnut',
                data: chartData,
                options: chartOptions
            });

            // Store chart instance for cleanup
            if (!window.chartInstances) window.chartInstances = {};
            window.chartInstances[chartId] = chart;

            // Listen for theme changes
            const observer = new MutationObserver((mutations) => {
                mutations.forEach((mutation) => {
                    if (mutation.attributeName === 'class') {
                        const isDark = document.documentElement.classList.contains('dark');
                        chart.options.plugins.legend.labels.color = isDark
                            ? 'rgba(255, 255, 255, 0.9)'
                            : 'rgba(0, 0, 0, 0.9)';
                        chart.update();
                    }
                });
            });

            observer.observe(document.documentElement, {
                attributes: true,
                attributeFilter: ['class']
            });

            // Store observer for cleanup
            if (!window.chartObservers) window.chartObservers = {};
            window.chartObservers[chartId] = observer;
        }

        // Initialize on DOMContentLoaded
        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', initChart);
        } else {
            initChart();
        }

        // Re-initialize on SPA navigation
        document.addEventListener('spa:contentLoaded', initChart);
    })();
</script>
@endpush
