@extends('layouts.app')

@section('title', 'Resumen en tiempo real')

@section('content')
<div class="container-fluid">
    <h1 class="mb-4">Resumen en tiempo real</h1>

    @if($election)
        <!-- Candidate Summary Cards -->
        <div class="row mb-4">
            @foreach($candidates->take(3) as $index => $candidate)
                <div class="col-md-4">
                    <div class="candidate-card {{ $index === 0 ? 'dark' : 'medium' }}">
                        <div class="d-flex align-items-center mb-3">
                            <i class="fas fa-user me-2"></i>
                            <h5 class="mb-0">{{ $candidate['nombre'] }}</h5>
                        </div>
                        <div class="text-center">
                            <h6>Votos</h6>
                            <h2 class="mb-0">{{ number_format($candidate['votos']) }}</h2>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Last Update -->
        <div class="text-muted mb-4">
            ultima actualizacion: {{ $lastUpdate->format('d/m/Y h:iA') }}
        </div>

        <!-- Charts Row -->
        <div class="row">
            <!-- Line Chart -->
            <div class="col-md-8">
                <div class="chart-container">
                    <h5 class="mb-3">Tendencia de Votos</h5>
                    <div style="height: 300px; position: relative;">
                        <canvas id="lineChart"></canvas>
                    </div>
                </div>
            </div>

            <!-- Donut Chart -->
            <div class="col-md-4">
                <div class="chart-container">
                    <h5 class="mb-3">Distribución de Votos</h5>
                    <div class="donut-chart">
                        <canvas id="donutChart"></canvas>
                    </div>
                    <div class="legend">
                        @foreach($candidates->take(3) as $index => $candidate)
                            <div class="legend-item">
                                <div class="legend-color" style="background-color: {{ $candidate['color_hex'] }}"></div>
                                <span>{{ $candidate['nombre'] }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    @else
        <div class="alert alert-info text-center">
            <i class="fas fa-info-circle me-2"></i>
            No hay elecciones activas. 
            <a href="{{ route('elections.create') }}" class="alert-link">Crear una elección</a>
        </div>
    @endif
</div>

@if($election)
<script>
// Line Chart
const lineCtx = document.getElementById('lineChart').getContext('2d');
const lineChart = new Chart(lineCtx, {
    type: 'line',
    data: {
        labels: ['Hora 1', 'Hora 2', 'Hora 3', 'Hora 4', 'Hora 5', 'Hora 6'],
        datasets: [
            {
                label: '{{ $candidates->first()["nombre"] ?? "Candidato A" }}',
                data: [45, 52, 48, 55, 58, 60],
                borderColor: '{{ $candidates->first()["color_hex"] ?? "#2c3e50" }}',
                backgroundColor: 'rgba(44, 62, 80, 0.1)',
                borderWidth: 2,
                pointBackgroundColor: '{{ $candidates->first()["color_hex"] ?? "#2c3e50" }}',
                pointBorderColor: '#fff',
                pointBorderWidth: 1,
                pointRadius: 4,
                tension: 0.3
            },
            {
                label: '{{ $candidates->get(1)["nombre"] ?? "Candidato B" }}',
                data: [35, 42, 38, 45, 48, 50],
                borderColor: '{{ $candidates->get(1)["color_hex"] ?? "#95a5a6" }}',
                backgroundColor: 'rgba(149, 165, 166, 0.1)',
                borderWidth: 2,
                pointBackgroundColor: '{{ $candidates->get(1)["color_hex"] ?? "#95a5a6" }}',
                pointBorderColor: '#fff',
                pointBorderWidth: 1,
                pointRadius: 4,
                tension: 0.3
            }
        ]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        scales: {
            y: {
                beginAtZero: true,
                max: 70,
                min: 30,
                ticks: {
                    stepSize: 10,
                    font: {
                        size: 12
                    }
                },
                grid: {
                    color: 'rgba(0,0,0,0.1)'
                }
            },
            x: {
                ticks: {
                    font: {
                        size: 12
                    }
                },
                grid: {
                    color: 'rgba(0,0,0,0.1)'
                }
            }
        },
        plugins: {
            legend: {
                position: 'top',
                labels: {
                    font: {
                        size: 12
                    },
                    usePointStyle: true,
                    pointStyle: 'circle'
                }
            }
        },
        elements: {
            line: {
                borderWidth: 2
            },
            point: {
                radius: 4
            }
        }
    }
});

// Donut Chart
const donutCtx = document.getElementById('donutChart').getContext('2d');
const donutChart = new Chart(donutCtx, {
    type: 'doughnut',
    data: {
        labels: [
            @foreach($candidates->take(3) as $candidate)
                '{{ $candidate["nombre"] }}',
            @endforeach
        ],
        datasets: [{
            data: [
                @foreach($candidates->take(3) as $candidate)
                    {{ $candidate['votos'] }},
                @endforeach
            ],
            backgroundColor: [
                @foreach($candidates->take(3) as $candidate)
                    '{{ $candidate["color_hex"] }}',
                @endforeach
            ],
            borderWidth: 0
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                display: false
            },
            tooltip: {
                callbacks: {
                    label: function(context) {
                        const total = context.dataset.data.reduce((a, b) => a + b, 0);
                        const percentage = ((context.parsed / total) * 100).toFixed(1);
                        return context.label + ': ' + context.parsed.toLocaleString() + ' votos (' + percentage + '%)';
                    }
                }
            }
        }
    }
});

// Center text in donut chart
const centerText = {
    id: 'centerText',
    afterDatasetsDraw(chart, args, options) {
        const { ctx, chartArea: { left, right, top, bottom, width, height } } = chart;
        
        ctx.save();
        ctx.textAlign = 'center';
        ctx.textBaseline = 'middle';
        ctx.font = 'bold 16px Arial';
        ctx.fillStyle = '#2c3e50';
        
        const centerX = left + width / 2;
        const centerY = top + height / 2;
        
        ctx.fillText('{{ number_format($totalVotes) }}', centerX, centerY - 10);
        ctx.font = '12px Arial';
        ctx.fillText('Total Votos', centerX, centerY + 10);
        
        ctx.restore();
    }
};

donutChart.options.plugins.centerText = centerText;
donutChart.update();
</script>
@endif
@endsection
