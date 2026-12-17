@extends('Admin.layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="page-content">
    <div class="container-fluid">

        <!-- start page title -->
        <div class="row">
            <div class="col-12">
                <div class="page-title-box d-flex align-items-center justify-content-between flex-wrap">
                    <h4 class="mb-0 font-size-18">Dashboard</h4>

                    <form method="GET" action="{{ route('admin-dashboard') }}" class="form-inline">
                        <label class="mr-2">Event:</label>
                        <select name="event_id" class="form-control" onchange="this.form.submit()">
                            <option value="">Semua Event</option>
                            @foreach ($daftarEvent as $event)
                                <option value="{{ $event->id }}" {{ request('event_id') == $event->id ? 'selected' : '' }}>
                                    {{ strtoupper($event->title) }}
                                </option>
                            @endforeach
                        </select>
                    </form>
                </div>
            </div>
        </div>
        <!-- end page title -->

        <!-- kartu ringkasan -->
        <div class="row">
            <div class="col-xl-3 col-md-6">
                <div class="card">
                    <div class="card-body">
                        <p class="text-uppercase text-muted mb-2">Total Pendaftar</p>
                        <h3 class="mb-1">{{ number_format($totalPendaftar, 0, ',', '.') }}</h3>
                        <small class="text-muted">{{ number_format($totalLunas, 0, ',', '.') }} sudah lunas</small>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6">
                <div class="card">
                    <div class="card-body">
                        <p class="text-uppercase text-muted mb-2">Menunggu Verifikasi</p>
                        <h3 class="mb-1">{{ number_format($menungguVerifikasi, 0, ',', '.') }}</h3>
                        <small><a href="{{ route('admin-pembayaran.index') }}">Periksa pembayaran</a></small>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6">
                <div class="card">
                    <div class="card-body">
                        <p class="text-uppercase text-muted mb-2">Total Pendapatan</p>
                        <h3 class="mb-1">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</h3>
                        <small class="text-muted">Dari pembayaran terverifikasi</small>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6">
                <div class="card">
                    <div class="card-body">
                        <p class="text-uppercase text-muted mb-2">Race Pack Diambil</p>
                        <h3 class="mb-1">{{ number_format($racepackSudah, 0, ',', '.') }}</h3>
                        <small class="text-muted">{{ $persenRacepack }}% dari peserta lunas</small>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <!-- kolom kiri -->
            <div class="col-xl-8">

                <!-- grafik pendaftaran -->
                <div class="card">
                    <div class="card-body">
                        <h4 class="card-title">Pendaftaran 14 Hari Terakhir</h4>
                        <p class="card-subtitle mb-3">Jumlah pendaftar baru per hari.</p>
                        <div style="height:300px">
                            <canvas id="grafik-pendaftaran"></canvas>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <!-- status pembayaran -->
                    <div class="col-md-5">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title">Status Pembayaran</h4>
                                <p class="card-subtitle mb-3">Proporsi pendaftar per status.</p>

                                @if (array_sum($grafikStatus['data']) > 0)
                                    <div style="height:240px">
                                        <canvas id="grafik-status"></canvas>
                                    </div>
                                @else
                                    <p class="text-muted text-center py-5 mb-0">Belum ada data.</p>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- kategori terpopuler -->
                    <div class="col-md-7">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title">Kategori Terpopuler</h4>
                                <p class="card-subtitle mb-3">5 kategori dengan pendaftar terbanyak.</p>

                                @php $populer = $kategori->where('pendaftaran_count', '>', 0)->sortByDesc('pendaftaran_count')->take(5); @endphp

                                @if ($populer->isNotEmpty())
                                    <table class="table table-sm mb-0">
                                        @foreach ($populer as $k)
                                            <tr>
                                                <td>
                                                    {{ $k->nama }}
                                                    <small class="text-muted">({{ $k->event ? strtoupper($k->event->title) : '-' }})</small>
                                                </td>
                                                <td class="text-right"><b>{{ $k->pendaftaran_count }}</b></td>
                                            </tr>
                                        @endforeach
                                    </table>
                                @else
                                    <p class="text-muted text-center py-5 mb-0">Belum ada pendaftar.</p>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                <!-- pendaftaran terbaru -->
                <div class="card">
                    <div class="card-body">
                        <h4 class="card-title mb-3">Pendaftaran Terbaru</h4>

                        <div class="table-responsive">
                            <table class="table table-striped table-bordered mb-0">
                                <thead>
                                    <tr>
                                        <th>Nama</th>
                                        <th>Event / Kategori</th>
                                        <th>Pembayaran</th>
                                        <th>Waktu Daftar</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($terbaru as $item)
                                        @php $warna = ['menunggu' => 'warning', 'lunas' => 'success', 'batal' => 'danger'][$item->status_bayar] ?? 'secondary'; @endphp
                                        <tr>
                                            <td>{{ $item->peserta->nama ?? '-' }}</td>
                                            <td>{{ $item->kategori->event ? strtoupper($item->kategori->event->title) : '-' }} / {{ $item->kategori->nama }}</td>
                                            <td><span class="badge badge-{{ $warna }}">{{ ucfirst($item->status_bayar) }}</span></td>
                                            <td class="text-nowrap">{{ $item->created_at->translatedFormat('d M Y H:i') }}</td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="4" class="text-center text-muted">Belum ada pendaftaran.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

            </div>

            <!-- kolom kanan: kuota -->
            <div class="col-xl-4">
                <div class="card">
                    <div class="card-body">
                        <h4 class="card-title">Kuota per Kategori</h4>
                        <p class="card-subtitle mb-3">Pendaftar dibanding kuota.</p>

                        <div style="max-height:640px; overflow-y:auto; padding-right:6px;">
                            @forelse ($kategori as $k)
                                @php
                                    $persen = $k->kuota > 0 ? min(100, round($k->pendaftaran_count / $k->kuota * 100)) : 0;
                                    $warna = $persen >= 100 ? 'bg-danger' : ($persen >= 80 ? 'bg-warning' : 'bg-success');
                                @endphp
                                <div class="mb-3">
                                    <div class="d-flex justify-content-between">
                                        <span>
                                            {{ $k->nama }}
                                            @if (!request('event_id'))
                                                <small class="text-muted">({{ $k->event ? strtoupper($k->event->title) : '-' }})</small>
                                            @endif
                                        </span>
                                        <small class="text-muted">{{ $k->pendaftaran_count }} / {{ $k->kuota }}</small>
                                    </div>
                                    <div class="progress" style="height:8px">
                                        <div class="progress-bar {{ $warna }}" role="progressbar" style="width: {{ $persen }}%"></div>
                                    </div>
                                </div>
                            @empty
                                <p class="text-muted mb-0">Belum ada kategori.</p>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div> <!-- container-fluid -->
</div>

<script src="{{ asset('assets/plugins/chart-js/chart.min.js') }}"></script>
<script>
    window.addEventListener('load', function () {
        // Chart.js bawaan template berversi 2.x; versi 3 ke atas memakai format sumbu berbeda
        const versiBaru = Chart.version && parseInt(Chart.version) >= 3;

        // garis: pendaftaran per hari
        new Chart(document.getElementById('grafik-pendaftaran'), {
            type: 'line',
            data: {
                labels: @json($labelGrafik),
                datasets: [{
                    label: 'Pendaftar',
                    data: @json($dataGrafik),
                    borderColor: '#2ecc71',
                    backgroundColor: 'rgba(46, 204, 113, 0.15)',
                    fill: true,
                    lineTension: 0.3,
                    tension: 0.3
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                legend: { display: false },
                plugins: { legend: { display: false } },
                scales: versiBaru
                    ? { y: { beginAtZero: true, ticks: { precision: 0 } } }
                    : { yAxes: [{ ticks: { beginAtZero: true, precision: 0 } }] }
            }
        });

        // pie: status pembayaran (hanya ada bila ada data)
        const kanvasStatus = document.getElementById('grafik-status');
        if (kanvasStatus) {
            new Chart(kanvasStatus, {
                type: 'pie',
                data: {
                    labels: @json($grafikStatus['label']),
                    datasets: [{
                        data: @json($grafikStatus['data']),
                        backgroundColor: ['#31cb72', '#f5b83d', '#ef4444']
                    }]
                },
                options: { responsive: true, maintainAspectRatio: false }
            });
        }
    });
</script>
@endsection