@extends('Admin.layouts.app')

@section('title', 'Rundown')

@section('content')
    <main class="page-content">
        <!--breadcrumb-->
        <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
            <div class="breadcrumb-title pr-3">Rundown</div>
            <div class="pl-3">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0 p-0 bg-transparent">
                        <li class="breadcrumb-item">
                            <a href="{{ route('admin-dashboard') }}"><i class="mdi mdi-home-outline"></i></a>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page">Jadwal Acara</li>
                    </ol>
                </nav>
            </div>
        </div>
        <!--end breadcrumb-->

        <h6 class="mb-0 text-uppercase">Daftar Rundown</h6>
        <hr/>
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center flex-wrap mb-3">
                    <a href="{{ route('admin-rundown.create') }}" class="btn btn-md btn-success">Tambah Rundown</a>

                    <form method="GET" action="{{ route('admin-rundown.index') }}" class="form-inline">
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

                <div class="table-responsive">
                    <table id="example" class="table table-striped table-bordered" style="width:100%">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Event</th>
                                <th>Tanggal</th>
                                <th>Waktu</th>
                                <th>Kegiatan</th>
                                <th>Lokasi</th>
                                <th>Keterangan</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($rundown as $item)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $item->event ? strtoupper($item->event->title) : '-' }}</td>
                                    <td class="text-nowrap">{{ $item->tanggal->translatedFormat('d F Y') }}</td>
                                    <td class="text-nowrap">{{ $item->waktu }}</td>
                                    <td>{{ $item->kegiatan }}</td>
                                    <td>{{ $item->lokasi ?? '-' }}</td>
                                    <td>{{ $item->keterangan ?? '-' }}</td>
                                    <td class="text-nowrap">
                                        <form action="{{ route('admin-rundown.destroy', $item->id) }}" method="POST" class="form-delete">
                                            <a href="{{ route('admin-rundown.edit', $item->id) }}" class="btn btn-sm btn-warning">UBAH</a>
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger">HAPUS</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr>
                                <th>No</th>
                                <th>Event</th>
                                <th>Tanggal</th>
                                <th>Waktu</th>
                                <th>Kegiatan</th>
                                <th>Lokasi</th>
                                <th>Keterangan</th>
                                <th>Aksi</th>
                            </tr>
                        </tfoot>
                    </table>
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
                    emptyTable: 'Data masih kosong',
                    zeroRecords: 'Data tidak ditemukan',
                    paginate: { previous: 'Sebelumnya', next: 'Berikutnya' }
                }
            });

            // konfirmasi sebelum hapus
            $('.form-delete').on('submit', function (e) {
                e.preventDefault();
                const form = this;
                Swal.fire({
                    title: 'Hapus rundown ini?',
                    text: 'Data tidak bisa dikembalikan.',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Ya, hapus',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) form.submit();
                });
            });

            // notifikasi dari session
            @if (session('success'))
                Swal.fire({
                    icon: "success",
                    title: "BERHASIL",
                    text: "{{ session('success') }}",
                    showConfirmButton: false,
                    timer: 2000,
                });
            @elseif (session('error'))
                Swal.fire({
                    icon: "error",
                    title: "GAGAL!!!",
                    text: "{{ session('error') }}",
                    showConfirmButton: false,
                    timer: 2000,
                });
            @endif
        });
    </script>
@endsection