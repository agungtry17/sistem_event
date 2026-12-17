@extends('admin.layouts.app')

@section('title', 'Peringkat per Kategori')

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
                        <li class="breadcrumb-item active" aria-current="page">Peringkat per Kategori</li>
                    </ol>
                </nav>
            </div>
        </div>
        <!--end breadcrumb-->

        <h6 class="mb-0 text-uppercase">Peringkat per Kategori</h6>
        <hr/>

        <div class="card">
            <div class="card-body">

                <form method="GET" action="{{ route('admin-peringkat-kategori.index') }}" class="form-inline mb-3">
                    <label class="mr-2">Kategori:</label>
                    <select name="kategori" class="form-control" onchange="this.form.submit()">
                        @foreach ($kategoriList->groupBy('event_id') as $grup)
                            <optgroup label="{{ strtoupper($grup->first()->event->title ?? '-') }}">
                                @foreach ($grup as $k)
                                    <option value="{{ $k->id }}" {{ request('kategori') == $k->id ? 'selected' : '' }}>
                                        {{ strtoupper($k->event->title ?? '-') }} - {{ $k->nama }}
                                    </option>
                                @endforeach
                            </optgroup>
                        @endforeach
                    </select>
                </form>

                @if (! $kategori)
                    <div class="alert alert-danger mb-0">Belum ada kategori.</div>
                @else
                    <div class="mb-3">
                        <span class="badge badge-success p-2">Finish: {{ $rekap['finish'] ?? 0 }}</span>
                        <span class="badge badge-warning p-2">DNF: {{ $rekap['dnf'] ?? 0 }}</span>
                        <span class="badge badge-secondary p-2">DNS: {{ $rekap['dns'] ?? 0 }}</span>
                        <span class="badge badge-danger p-2">DSQ: {{ $rekap['dsq'] ?? 0 }}</span>
                    </div>

                    <div class="table-responsive">
                        <table id="example" class="table table-striped table-bordered" style="width:100%">
                            <thead>
                                <tr>
                                    <th>Peringkat</th>
                                    <th>Nomor Dada</th>
                                    <th>Nama</th>
                                    <th>Waktu Tempuh</th>
                                    <th>Selisih</th>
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
                                        <td>{{ strtoupper($h->pendaftaran->peserta->nama ?? '-') }}</td>
                                        <td>{{ $h->waktu_format }}</td>
                                        <td>{{ $h->selisih_format }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                            <tfoot>
                                <tr>
                                    <th>Peringkat</th>
                                    <th>Nomor Dada</th>
                                    <th>Nama</th>
                                    <th>Waktu Tempuh</th>
                                    <th>Selisih</th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                @endif

            </div>
        </div>
    </main>

    <script>
        window.addEventListener('load', function () {
            if ($('#example').length) {
                $('#example').DataTable({
                    pageLength: 25,
                    ordering: false,
                    language: {
                        search: 'Cari:',
                        lengthMenu: 'Tampilkan _MENU_ data',
                        info: 'Menampilkan _START_ - _END_ dari _TOTAL_ data',
                        infoEmpty: 'Tidak ada data',
                        emptyTable: 'Belum ada hasil Finish untuk kategori ini',
                        zeroRecords: 'Data tidak ditemukan',
                        paginate: { previous: 'Sebelumnya', next: 'Berikutnya' }
                    }
                });
            }

            // notifikasi dari session
            @if (session('success'))
                Swal.fire({ icon: 'success', title: 'BERHASIL', text: @json(session('success')), showConfirmButton: false, timer: 2000 });
            @elseif (session('error'))
                Swal.fire({ icon: 'error', title: 'GAGAL!!!', text: @json(session('error')), showConfirmButton: false, timer: 2000 });
            @endif
        });
    </script>
@endsection