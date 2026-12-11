@extends('Admin.layouts.app')

@section('title', 'Ukuran Jersey')

@section('content')
<main class="page-content">
        <!--breadcrumb-->
        <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
            <div class="breadcrumb-title pr-3">Event</div>
            <div class="pl-3">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0 p-0 bg-transparent">
                        <li class="breadcrumb-item">
                            <a href="{{ route('admin-dashboard') }}"><i class="mdi mdi-home-outline"></i></a>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page">Kategori Lomba</li>
                    </ol>
                </nav>
            </div>
        </div>
        <!--end breadcrumb-->

        <h6 class="mb-0 text-uppercase">Jersey</h6>
        <hr/>
        <div class="card">
            <div class="card-body">
                <form method="GET" action="{{ route('admin-jersey.index') }}" class="form-inline">
                    <label class="mr-2">Event:</label>
                    <select name="event_id" class="form-control" onchange="this.form.submit()">
                        @foreach ($daftarEvent as $event)
                            <option value="{{ $event->id }}" @selected($eventId == $event->id)>
                                {{ strtoupper($event->title) }}
                            </option>
                        @endforeach
                    </select>
                </form>
            </div>
        </div>

        {{-- Ringkasan --}}
        <div class="row">
            <div class="col-md-3">
                <div class="card">
                    <div class="card-body">
                        <p class="text-muted mb-1">Total Jersey</p>
                        <h4 class="mb-0">{{ number_format($ringkasan['total'], 0, ',', '.') }}</h4>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card">
                    <div class="card-body">
                        <p class="text-muted mb-1">Sudah Diambil</p>
                        <h4 class="mb-0 text-success">{{ number_format($ringkasan['sudah'], 0, ',', '.') }}</h4>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card">
                    <div class="card-body">
                        <p class="text-muted mb-1">Belum Diambil</p>
                        <h4 class="mb-0 text-warning">{{ number_format($ringkasan['belum'], 0, ',', '.') }}</h4>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card">
                    <div class="card-body">
                        <p class="text-muted mb-1">Ukuran Terbanyak</p>
                        <h4 class="mb-0">{{ $ringkasan['terbanyak'] }}</h4>
                    </div>
                </div>
            </div>
        </div>

        @if ($ringkasan['tanpa'] > 0)
            <div class="alert alert-warning">
                {{ $ringkasan['tanpa'] }} peserta lunas belum mengisi ukuran jersey (baris "Belum diisi").
                Lengkapi datanya sebelum memesan jersey.
            </div>
        @endif

        {{-- Tabel rekap --}}
        <div class="card">
            <div class="card-body">
                <h6 class="mb-3">Rekap Ukuran per Kategori</h6>

                <div class="table-responsive">
                    <table class="table table-bordered table-striped text-center">
                        <thead>
                            <tr>
                                <th class="text-left">Ukuran</th>
                                @foreach ($kategori as $k)
                                    <th>{{ $k->nama }}</th>
                                @endforeach
                                <th>Total</th>
                                <th>Sudah Diambil</th>
                                <th>Belum Diambil</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($baris as $b)
                                <tr>
                                    <td class="text-left"><b>{{ $b['ukuran'] === '-' ? 'Belum diisi' : $b['ukuran'] }}</b></td>
                                    @foreach ($kategori as $k)
                                        <td>{{ $b['per_kategori'][$k->id] ?: '-' }}</td>
                                    @endforeach
                                    <td><b>{{ $b['total'] }}</b></td>
                                    <td><span class="badge badge-success">{{ $b['sudah'] }}</span></td>
                                    <td>
                                        @if ($b['total'] - $b['sudah'] > 0)
                                            <span class="badge badge-warning">{{ $b['total'] - $b['sudah'] }}</span>
                                        @else
                                            <span class="text-muted">0</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="{{ $kategori->count() + 4 }}" class="text-muted">
                                        Belum ada peserta lunas pada event ini.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                        @if ($baris->isNotEmpty())
                            <tfoot>
                                <tr>
                                    <th class="text-left">Total</th>
                                    @foreach ($kategori as $k)
                                        <th>{{ $totalKategori[$k->id] }}</th>
                                    @endforeach
                                    <th>{{ $ringkasan['total'] }}</th>
                                    <th>{{ $ringkasan['sudah'] }}</th>
                                    <th>{{ $ringkasan['belum'] }}</th>
                                </tr>
                            </tfoot>
                        @endif
                    </table>
                </div>
            </div>
        </div>
    </main>
@endsection