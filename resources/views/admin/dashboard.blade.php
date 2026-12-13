@extends('admin.template')

@section('title', 'Dashboard')
@section('page_title', 'Dashboard')

@section('content')
    <div class="card shadow-sm  mb-4">
        <div class="card-body p-4">
            <div style="position: relative; height: 380px;">
                <canvas id="chartHargaProduk"></canvas>
            </div>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-body p-4">
            <div style="position: relative; height: 320px;">
                <canvas id="chartKategori"></canvas>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const ctxHarga = document.getElementById('chartHargaProduk');
            new Chart(ctxHarga, {
                type: 'bar',
                data: {
                    labels: @json($produkHarga->keys()),
                    datasets: [{
                        label: 'Harga Produk (Rp)',
                        data: @json($produkHarga->values()),
                        backgroundColor: '#56A5EC',
                        borderColor: '#56A5EC',
                        borderWidth: 0,
                        borderRadius: 0,
                        barPercentage: 0.55,
                        categoryPercentage: 0.7
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        title: {
                            display: true,
                            text: 'Harga Produk',
                            font: {
                                size: 15,
                                weight: 'bold'
                            },
                            color: '#444',
                            padding: {
                                bottom: 10
                            }
                        },
                        legend: {
                            display: true,
                            position: 'top',
                            labels: {
                                boxWidth: 36,
                                boxHeight: 12,
                                color: '#555'
                            }
                        }
                    },
                    scales: {
                        x: {
                            grid: {
                                display: true,
                                color: '#e5e7eb'
                            },
                            ticks: {
                                color: '#555'
                            }
                        },
                        y: {
                            beginAtZero: true,
                            grid: {
                                display: true,
                                color: '#e5e7eb'
                            },
                            ticks: {
                                color: '#555',
                                callback: value => 'Rp ' + value.toLocaleString('id-ID')
                            }
                        }
                    }
                }
            });

            const ctxKategori = document.getElementById('chartKategori');
            new Chart(ctxKategori, {
                type: 'bar',
                data: {
                    labels: @json($perKategori->keys()),
                    datasets: [{
                        label: 'Jumlah Produk',
                        data: @json($perKategori->values()),
                        backgroundColor: '#F86C6B',
                        borderColor: '#F86C6B',
                        borderWidth: 0,
                        borderRadius: 0,
                        barPercentage: 0.45,
                        categoryPercentage: 0.6
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        title: {
                            display: true,
                            text: 'Jumlah Produk per Kategori',
                            font: {
                                size: 15,
                                weight: 'bold'
                            },
                            color: '#444',
                            padding: {
                                bottom: 10
                            }
                        },
                        legend: {
                            display: true,
                            position: 'top',
                            labels: {
                                boxWidth: 36,
                                boxHeight: 12,
                                color: '#555'
                            }
                        }
                    },
                    scales: {
                        x: {
                            grid: {
                                display: true,
                                color: '#e5e7eb'
                            },
                            ticks: {
                                color: '#555'
                            }
                        },
                        y: {
                            beginAtZero: true,
                            grid: {
                                display: true,
                                color: '#e5e7eb'
                            },
                            ticks: {
                                stepSize: 1,
                                color: '#555'
                            }
                        }
                    }
                }
            });
        });
    </script>
@endpush
