@extends('Admin.layouts.app')

@section('title', 'Export Data')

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
                        <li class="breadcrumb-item active" aria-current="page">Export Data</li>
                    </ol>
                </nav>
            </div>
        </div>
        <!--end breadcrumb-->

        <h6 class="mb-0 text-uppercase">Export Data</h6>
        <hr/>

        @if ($errors->any())
            <div class="alert alert-danger">{{ $errors->first() }}</div>
        @endif

        <form method="GET" action="{{ route('admin-export.index') }}" class="form-inline mb-3">
            <label class="mr-2">Event:</label>
            <select name="event" class="form-control" onchange="this.form.submit()">
                @foreach ($eventList as $e)
                    <option value="{{ $e->id }}" @selected($event && $event->id === $e->id)>{{ strtoupper($e->title) }}</option>
                @endforeach
            </select>
        </form>

        @if (! $event)
            <div class="card">
                <div class="card-body text-muted">Belum ada event.</div>
            </div>
        @else
            @php
                $daftar = [
                    ['pendaftar', 'Data Pendaftar', 'Nomor dada, nama, NIK, tanggal lahir, ukuran jersey, kategori, status bayar, race pack, check-in, dan tanggal daftar.'],
                    ['pembayaran', 'Data Pembayaran', 'Peserta, kategori, jumlah, metode, nama pengirim, tanggal bayar, status, dan catatan admin.'],
                    ['hasil', 'Hasil dan Peringkat', 'Per kategori: peringkat, nomor dada, nama, waktu tempuh, dan status (Finish, DNF, DNS, DSQ).'],
                    ['kehadiran', 'Race Pack dan Check-in', 'Peserta lunas bernomor dada: status pengambilan race pack, pengambil, dan status check-in.'],
                ];
            @endphp

            <div class="row">
                @foreach ($daftar as [$kode, $judul, $keterangan])
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-body">
                                <h6 class="mb-2">{{ $judul }}</h6>
                                <p class="text-muted">{{ $keterangan }}</p>
                                <a href="{{ route('admin-export.unduh', ['jenis' => $kode, 'event' => $event->id]) }}"
                                   class="btn btn-success">Unduh CSV</a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <p class="text-muted">
                File CSV memakai pemisah titik koma dan dapat dibuka langsung di Excel.
                Waktu yang tercatat mengikuti zona waktu aplikasi.
            </p>
        @endif
    </main>
@endsection