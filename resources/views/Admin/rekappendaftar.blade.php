@extends('Admin.layouts.app')

@section('title', 'Rekap Pendaftar')

@section('content')
    <main class="page-content">
        <!--breadcrumb-->
        <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
            <div class="breadcrumb-title pr-3">Laporan</div>
            <div class="pl-3">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0 p-0 bg-transparent">
                        <li class="breadcrumb-item">
                            <a href="{{ route('admin-dashboard') }}"><i class="mdi mdi-home-outline"></i></a>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page">Rekap Pendaftar</li>
                    </ol>
                </nav>
            </div>
        </div>
        <!--end breadcrumb-->

        <h6 class="mb-0 text-uppercase">Rekap Pendaftar</h6>
        <hr/>

        <div class="d-flex justify-content-end mb-3">
            <form method="GET" action="{{ route('admin-rekap-pendaftar.index') }}" class="form-inline">
                <label class="mr-2">Event:</label>
                <select name="event" class="form-control" onchange="this.form.submit()">
                    @foreach ($eventList as $e)
                        <option value="{{ $e->id }}" @selected($event && $event->id === $e->id)>{{ strtoupper($e->title) }}</option>
                    @endforeach
                </select>
            </form>
        </div>

        @if (! $event)
            <div class="card">
                <div class="card-body text-muted">Belum ada event.</div>
            </div>
        @else
            <div class="row">
                @php
                    $kartu = [
                        ['Total Pendaftaran', $total['total']],
                        ['Lunas', $total['lunas']],
                        ['Menunggu', $total['menunggu']],
                        ['Batal', $total['batal']],
                        ['Race Pack Diambil', $total['racepack_sudah']],
                        ['Sudah Check-in', $total['hadir']],
                    ];
                @endphp
                @foreach ($kartu as [$judul, $nilai])
                    <div class="col-6 col-md-4 col-xl-2">
                        <div class="card">
                            <div class="card-body">
                                <h6 class="text-muted mb-2">{{ $judul }}</h6>
                                <h3 class="mb-0">{{ $nilai }}</h3>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="card">
                <div class="card-body">
                    <h6 class="mb-3">Rekap per Kategori</h6>

                    <div class="table-responsive">
                        <table class="table table-striped table-bordered" style="width:100%">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Kategori</th>
                                    <th>Jarak</th>
                                    <th>Kuota</th>
                                    <th>Terdaftar</th>
                                    <th>Lunas</th>
                                    <th>Menunggu</th>
                                    <th>Batal</th>
                                    <th>Sisa Kuota</th>
                                    <th style="min-width:160px">Keterisian</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($kategori as $k)
                                    @php
                                        $terisi = $k->total - $k->batal;
                                        $sisa = max(0, $k->kuota - $terisi);
                                        $persen = $k->kuota > 0 ? min(100, round($terisi / $k->kuota * 100, 1)) : 0;
                                    @endphp
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td><b>{{ $k->nama }}</b></td>
                                        <td>{{ $k->jarak_km }} km</td>
                                        <td>{{ $k->kuota }}</td>
                                        <td>{{ $k->total }}</td>
                                        <td>{{ $k->lunas }}</td>
                                        <td>{{ $k->menunggu }}</td>
                                        <td>{{ $k->batal }}</td>
                                        <td>{{ $sisa }}</td>
                                        <td>
                                            <div class="progress" style="height:8px">
                                                <div class="progress-bar {{ $persen >= 100 ? 'bg-danger' : 'bg-success' }}"
                                                    role="progressbar" style="width: {{ $persen > 0 ? max($persen, 2) : 0 }}%"></div>
                                            </div>
                                            <small class="text-muted">{{ number_format($persen, 1, ',', '.') }}%</small>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="10" class="text-center text-muted">Event ini belum punya kategori.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                            @if ($kategori->isNotEmpty())
                                <tfoot>
                                    <tr class="font-weight-bold">
                                        <td colspan="3" class="text-right">Total</td>
                                        <td>{{ $total['kuota'] }}</td>
                                        <td>{{ $total['total'] }}</td>
                                        <td>{{ $total['lunas'] }}</td>
                                        <td>{{ $total['menunggu'] }}</td>
                                        <td>{{ $total['batal'] }}</td>
                                        <td>{{ max(0, $total['kuota'] - $total['total']) }}</td>
                                        <td></td>
                                    </tr>
                                </tfoot>
                            @endif
                        </table>
                    </div>
                </div>
            </div>
        @endif
    </main>
@endsection