@extends('admin.layouts.app')

@section('title', 'Nomor Dada')

@section('content')
<main class="page-content">
        <!--breadcrumb-->
        <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
            <div class="breadcrumb-title pr-3">Pendaftaran</div>
            <div class="pl-3">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0 p-0 bg-transparent">
                        <li class="breadcrumb-item">
                            <a href="{{ route('admin-dashboard') }}"><i class="mdi mdi-home-outline"></i></a>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page">Nomor Dada</li>
                    </ol>
                </nav>
            </div>
        </div>
        <!--end breadcrumb-->

        <h6 class="mb-0 text-uppercase">Nomor Dada</h6>
        <hr/>

        <div class="card">
            <div class="card-body">
                <div class="d-flex flex-wrap justify-content-between mb-3">
                    <form method="GET" action="{{ route('admin-nomordada.index') }}">
                        <select name="kategori_id" class="form-control" onchange="this.form.submit()">
                            <option value="">Semua Kategori</option>
                            @foreach ($daftarKategori as $kategori)
                                <option value="{{ $kategori->id }}" @if (request('kategori_id') == $kategori->id) selected @endif>
                                    {{ $kategori->event?->title }} / {{ $kategori->nama }}
                                </option>
                            @endforeach
                        </select>
                    </form>

                    @if ($belumBernomor > 0)
                        <form method="POST" action="{{ route('admin-nomordada.generate') }}">
                            @csrf
                            <button type="submit" class="btn btn-success">Buat {{ $belumBernomor }} Nomor Dada</button>
                        </form>
                    @endif
                </div>

                <div class="table-responsive">
                    <table id="example" class="table table-bordered">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nomor Dada</th>
                                <th>Nama</th>
                                <th>NIK</th>
                                <th>Event</th>
                                <th>Kategori</th>
                                <th>Race Pack</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($daftar as $item)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td><strong>{{ $item->nomor_dada ?? '-' }}</strong></td>
                                    <td>{{ $item->peserta?->nama }}</td>
                                    <td>{{ $item->peserta?->nik }}</td>
                                    <td>{{ $item->kategori?->event?->title }}</td>
                                    <td>{{ $item->kategori?->nama }}</td>
                                    <td>{{ ucfirst($item->status_racepack) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</main>

<script>
    window.addEventListener('load', function () {
        $('#example').DataTable({
            language: {
                search: 'Cari:',
                lengthMenu: 'Tampilkan _MENU_ data',
                info: 'Menampilkan _START_ - _END_ dari _TOTAL_ data',
                infoEmpty: 'Tidak ada data',
                zeroRecords: 'Data tidak ditemukan',
                emptyTable: 'Belum ada data',
                paginate: { previous: 'Sebelumnya', next: 'Berikutnya' }
            }
        });

        @if (session('success'))
            Swal.fire({ icon: 'success', title: 'BERHASIL', text: @json(session('success')) });
        @endif
    });
</script>
@endsection