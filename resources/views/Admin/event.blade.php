@extends('admin.layouts.app')

@section('title', 'Data Event')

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
                        <li class="breadcrumb-item active" aria-current="page">Daftar Event</li>
                    </ol>
                </nav>
            </div>
        </div>
        <!--end breadcrumb-->

        <h6 class="mb-0 text-uppercase">Daftar Event</h6>
        <hr/>
        <div class="card">
            <div class="card-body">
                <a href="{{ route('admin-events.create') }}" class="btn btn-md btn-success mb-3">Tambah Event</a>
                <div class="table-responsive">
                    <table id="example" class="table table-striped table-bordered" style="width:100%">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Banner</th>
                                <th>Nama Event</th>
                                <th>Tanggal</th>
                                <th>Lokasi</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($events as $item)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td class="text-center">
                                        @if ($item->banner)
                                            <img src="{{ asset('storage/eventbanner/' . $item->banner) }}"  class="rounded" style="width:80px;height:60px;object-fit:cover;">
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    <td>{{ strtoupper($item->title) }}</td>
                                    <td>
                                        {{ $item->start_date->translatedFormat('d F Y') }}
                                        @if (!$item->start_date->isSameDay($item->end_date))
                                            - {{ $item->end_date->translatedFormat('d F Y') }}
                                        @endif
                                    </td>
                                    <td>{{ $item->location }}</td>
                                    <td>
                                        @if ($item->status === 'published')
                                            <span class="badge badge-success">Published</span>
                                        @elseif ($item->status === 'finished')
                                            <span class="badge badge-info">Selesai</span>
                                        @else
                                            <span class="badge badge-secondary">Draft</span>
                                        @endif
                                    </td>
                                    <td class="text-nowrap">
                                        <form action="{{ route('admin-events.destroy', $item->id) }}" method="POST" class="form-delete">
                                            <a href="{{ route('admin-events.show', $item->id) }}" class="btn btn-sm btn-primary">LIHAT</a>
                                            <a href="{{ route('admin-events.edit', $item->id) }}" class="btn btn-sm btn-warning">UBAH</a>
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger" onclick="confirmDelete()">HAPUS</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr>
                                <th>No</th>
                                <th>Banner</th>
                                <th>Nama Event</th>
                                <th>Tanggal</th>
                                <th>Lokasi</th>
                                <th>Status</th>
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
                    title: 'Hapus event ini?',
                    text: 'Data yang dihapus tidak bisa dikembalikan.',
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