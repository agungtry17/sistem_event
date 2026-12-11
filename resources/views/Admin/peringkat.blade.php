@extends('Admin.layouts.app')

@section('title', 'Peringkat Keseluruhan')

@section('content')
    <main class="page-content">
        <!--breadcrumb-->
        <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
            <div class="breadcrumb-title pr-3">Hasil Lomba</div>
            <div class="pl-3">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0 p-0 bg-transparent">
                        <li class="breadcrumb-item">
                            <a href="{{ route('admin-dashboard') }}"><i class="mdi mdi-home-outline"></i></a>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page">Peringkat Keseluruhan</li>
                    </ol>
                </nav>
            </div>
        </div>
        <!--end breadcrumb-->

        <h6 class="mb-0 text-uppercase">Peringkat Keseluruhan</h6>
        <hr/>

        <div class="card">
            <div class="card-body">

                <form method="GET" action="{{ route('admin-peringkat.index') }}" class="form-inline mb-3">
                    <label class="mr-2">Event:</label>
                    <select name="event" class="form-control" onchange="this.form.submit()">
                        @foreach ($eventList as $e)
                            <option value="{{ $e->id }}" @selected($event && $event->id === $e->id)>{{ strtoupper($e->title) }}</option>
                        @endforeach
                    </select>
                </form>

                @if (! $event)
                    <p class="text-muted mb-0">Belum ada event.</p>
                @else
                    <div class="mb-3">
                        <span class="badge badge-success p-2">Finish: {{ $rekap['finish'] ?? 0 }}</span>
                        <span class="badge badge-warning p-2">DNF: {{ $rekap['dnf'] ?? 0 }}</span>
                        <span class="badge badge-secondary p-2">DNS: {{ $rekap['dns'] ?? 0 }}</span>
                        <span class="badge badge-danger p-2">DSQ: {{ $rekap['dsq'] ?? 0 }}</span>
                    </div>

                    <div class="table-responsive">
                        <table id="tabel-peringkat" class="table table-striped table-bordered" style="width:100%">
                            <thead>
                                <tr>
                                    <th>Peringkat</th>
                                    <th>Nomor Dada</th>
                                    <th>Nama</th>
                                    <th>Kategori</th>
                                    <th>Waktu Tempuh</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($peringkat as $h)
                                    <tr>
                                        <td>
                                            @if ($h->peringkat <= 3)
                                                <span class="badge badge-primary p-2">{{ $h->peringkat }}</span>
                                            @else
                                                {{ $h->peringkat }}
                                            @endif
                                        </td>
                                        <td><b>{{ $h->pendaftaran->nomor_dada ?? '-' }}</b></td>
                                        <td>{{ $h->pendaftaran->peserta->nama ?? '-' }}</td>
                                        <td>{{ $h->pendaftaran->kategori->nama ?? '-' }}</td>
                                        <td>{{ $h->waktu_format }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif

            </div>
        </div>
    </main>
@endsection

@push('scripts')
    <script>
        $(function () {
            if ($('#tabel-peringkat').length) {
                $('#tabel-peringkat').DataTable({
                    pageLength: 25,
                    ordering: false,
                    language: {
                        lengthMenu: 'Tampilkan _MENU_ data',
                        search: 'Cari:',
                        info: 'Menampilkan _START_ - _END_ dari _TOTAL_ data',
                        infoEmpty: 'Tidak ada data',
                        zeroRecords: 'Belum ada hasil Finish untuk event ini',
                        emptyTable: 'Belum ada hasil Finish untuk event ini',
                        paginate: { previous: 'Sebelumnya', next: 'Berikutnya' }
                    }
                });
            }
        });
    </script>
@endpush