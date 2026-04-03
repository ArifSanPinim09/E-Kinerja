@props([
    'id' => 'horizontalBarChart',
    'labels' => [],
    'data' => [],
    'label' => 'Data',
    'backgroundColor' => 'rgba(59, 130, 246, 0.8)',
    'borderColor' => 'rgba(59, 130, 246, 1)',
    'height' => '300'
])

<div class="w-full">
    <canvas id="{{ $id }}" height="{{ $height }}" data-chart-type="horizontal-bar"></canvas>
</div>

@push('scripts')
<script>
    (function() {
        const chartId = '{{ $id }}';
        const chartData = {
            labels: @json($labels),
            datasets: [{
                label: '{{ $label }}',
                data: @json($data),
                backgroundColor: '{{ $backgroundColor }}',
                borderColor: '{{ $borderColor }}',
                borderWidth: 1,
                borderRadius: 4,
            }]
        };

        const chartOptions = {
            indexAxis: 'y',
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: true,
                    position: 'top',
                    labels: {
                        font: {
                            family: "'Inter', sans-serif",
                            size: 12
                        },
                        padding: 15,
                        usePointStyle: true,
                        color: document.documentElement.classList.contains('dark') ? 'rgba(255, 255, 255, 0.9)' : 'rgba(0, 0, 0, 0.9)'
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
                            let label = context.dataset.label || '';
                            if (label) {
                                label += ': ';
                            }
                            if (context.parsed.x !== null) {
                                label += context.parsed.x.toFixed(2);
                            }
                            return label;
                        }
                    }
                }
            },
            scales: {
                x: {
                    beginAtZero: true,
                    grid: {
                        color: 'rgba(0, 0, 0, 0.05)',
                        drawBorder: false
                    },
                    ticks: {
                        font: {
                            family: "'Inter', sans-serif",
                            size: 11
                        }
                    }
                },
                y: {
                    grid: {
                        display: false,
                        drawBorder: false
                    },
                    ticks: {
                        font: {
                            family: "'Inter', sans-serif",
                            size: 11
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

            // Update colors based on current theme
            const isDark = document.documentElement.classList.contains('dark');
            chartOptions.plugins.legend.labels.color = isDark ? 'rgba(255, 255, 255, 0.9)' : 'rgba(0, 0, 0, 0.9)';
            chartOptions.scales.x.ticks.color = isDark ? 'rgba(255, 255, 255, 0.7)' : 'rgba(0, 0, 0, 0.7)';
            chartOptions.scales.y.ticks.color = isDark ? 'rgba(255, 255, 255, 0.7)' : 'rgba(0, 0, 0, 0.7)';
            chartOptions.scales.x.grid.color = isDark ? 'rgba(255, 255, 255, 0.1)' : 'rgba(0, 0, 0, 0.05)';

            const ctx = canvas.getContext('2d');
            const chart = new Chart(ctx, {
                type: 'bar',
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
                        chart.options.plugins.legend.labels.color = isDark ? 'rgba(255, 255, 255, 0.9)' : 'rgba(0, 0, 0, 0.9)';
                        chart.options.scales.x.ticks.color = isDark ? 'rgba(255, 255, 255, 0.7)' : 'rgba(0, 0, 0, 0.7)';
                        chart.options.scales.y.ticks.color = isDark ? 'rgba(255, 255, 255, 0.7)' : 'rgba(0, 0, 0, 0.7)';
                        chart.options.scales.x.grid.color = isDark ? 'rgba(255, 255, 255, 0.1)' : 'rgba(0, 0, 0, 0.05)';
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
