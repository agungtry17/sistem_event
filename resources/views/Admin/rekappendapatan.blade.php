@extends('Admin.layouts.app')

@section('title', 'Rekap Pendapatan')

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
                        <li class="breadcrumb-item active" aria-current="page">Rekap Pendapatan</li>
                    </ol>
                </nav>
            </div>
        </div>
        <!--end breadcrumb-->

        <h6 class="mb-0 text-uppercase">Rekap Pendapatan</h6>
        <hr/>

        @php
            $rp = fn ($n) => 'Rp ' . number_format($n, 0, ',', '.');
            $labelMetode = ['transfer' => 'Transfer Bank', 'qris' => 'QRIS', 'tunai' => 'Tunai'];
        @endphp

        @if ($errors->any())
            <div class="alert alert-danger">{{ $errors->first() }}</div>
        @endif

        <form method="GET" action="{{ route('admin-rekap-pendapatan.index') }}" class="form-inline mb-3">
            <label class="mr-2">Event:</label>
            <select name="event" class="form-control mr-3 mb-2" onchange="this.form.submit()">
                @foreach ($eventList as $e)
                    <option value="{{ $e->id }}" @selected($event && $event->id === $e->id)>{{ strtoupper($e->title) }}</option>
                @endforeach
            </select>

            <label class="mr-2">Tanggal bayar:</label>
            <input type="date" name="dari" value="{{ request('dari') }}" class="form-control mr-2 mb-2">
            <span class="mr-2 mb-2">s/d</span>
            <input type="date" name="sampai" value="{{ request('sampai') }}" class="form-control mr-2 mb-2">

            <button type="submit" class="btn btn-primary mr-2 mb-2">Terapkan</button>
            <a href="{{ route('admin-rekap-pendapatan.index', ['event' => $event?->id]) }}" class="btn btn-secondary mb-2">Reset</a>
        </form>

        @if (! $event)
            <div class="card">
                <div class="card-body text-muted">Belum ada event.</div>
            </div>
        @else
            <div class="row">
                <div class="col-md-6 col-xl-3">
                    <div class="card">
                        <div class="card-body">
                            <h6 class="text-muted mb-2">Total Pendapatan</h6>
                            <h4 class="mb-0 text-success">{{ $rp($ringkasan['pendapatan']) }}</h4>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-xl-3">
                    <div class="card">
                        <div class="card-body">
                            <h6 class="text-muted mb-2">Transaksi Terverifikasi</h6>
                            <h4 class="mb-0">{{ $ringkasan['transaksi'] }}</h4>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-xl-3">
                    <div class="card">
                        <div class="card-body">
                            <h6 class="text-muted mb-2">Menunggu Verifikasi ({{ $ringkasan['menunggu'] }})</h6>
                            <h4 class="mb-0 text-warning">{{ $rp($ringkasan['menunggu_rp']) }}</h4>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-xl-3">
                    <div class="card">
                        <div class="card-body">
                            <h6 class="text-muted mb-2">Pembayaran Ditolak</h6>
                            <h4 class="mb-0 text-danger">{{ $ringkasan['ditolak'] }}</h4>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-body">
                    <h6 class="mb-3">Pendapatan per Kategori</h6>

                    <div class="table-responsive">
                        <table class="table table-striped table-bordered" style="width:100%">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Kategori</th>
                                    <th>Biaya</th>
                                    <th>Transaksi Terverifikasi</th>
                                    <th>Pendapatan</th>
                                    <th>Menunggu Verifikasi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($kategori as $k)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td><b>{{ $k->nama }}</b></td>
                                        <td>{{ $rp($k->biaya) }}</td>
                                        <td>{{ $k->transaksi }}</td>
                                        <td>{{ $rp($k->pendapatan) }}</td>
                                        <td>{{ $rp($k->menunggu_rp) }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center text-muted">Event ini belum punya kategori.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                            @if ($kategori->isNotEmpty())
                                <tfoot>
                                    <tr class="font-weight-bold">
                                        <td colspan="3" class="text-right">Total</td>
                                        <td>{{ $ringkasan['transaksi'] }}</td>
                                        <td>{{ $rp($ringkasan['pendapatan']) }}</td>
                                        <td>{{ $rp($ringkasan['menunggu_rp']) }}</td>
                                    </tr>
                                </tfoot>
                            @endif
                        </table>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-body">
                    <h6 class="mb-3">Pendapatan per Metode Pembayaran</h6>

                    <div class="table-responsive">
                        <table class="table table-striped table-bordered" style="width:100%">
                            <thead>
                                <tr>
                                    <th>Metode</th>
                                    <th>Transaksi</th>
                                    <th>Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($metode as $kode => $m)
                                    <tr>
                                        <td>{{ $labelMetode[$kode] ?? ucfirst($kode) }}</td>
                                        <td>{{ $m['transaksi'] }}</td>
                                        <td>{{ $rp($m['total']) }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="text-center text-muted">Belum ada pembayaran terverifikasi.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        @endif
    </main>
@endsection