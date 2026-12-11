@extends('Admin.layouts.app')

@section('title', 'Kategori Lomba')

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
                        <li class="breadcrumb-item active" aria-current="page">Daftar Kategori Lomba</li>
                    </ol>
                </nav>
            </div>
        </div>
        <!--end breadcrumb-->

        <h6 class="mb-0 text-uppercase">Daftar Kategori Lomba</h6>
        <hr/>
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center flex-wrap mb-3">
                    <a href="{{ route('admin-kategori.create') }}" class="btn btn-md btn-success">Tambah Kategori</a>

                    <form method="GET" action="{{ route('admin-kategori.index') }}" class="form-inline">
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
                                <th>Kategori</th>
                                <th>Jarak</th>
                                <th>Biaya</th>
                                <th>Kuota</th>
                                <th>Waktu Start</th>
                                <th>Batas Waktu</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($kategori as $item)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ strtoupper($item->event?->title) }}</td>
                                    <td>{{ strtoupper($item->nama) }}</td>
                                    <td>{{ rtrim(rtrim(number_format($item->jarak_km, 2, ',', '.'), '0'), ',') }} K</td>
                                    <td>{{ $item->biaya_rupiah }}</td>
                                    <td>{{ number_format($item->kuota, 0, ',', '.') }}</td>
                                    <td>{{ $item->waktu_mulai ? \Carbon\Carbon::parse($item->waktu_mulai)->format('H:i') . ' WIB' : '-' }}</td>
                                    <td>{{ $item->batas_waktu }}</td>
                                    <td>
                                        @if ($item->status === 'aktif')
                                            <span class="badge badge-success">Aktif</span>
                                        @else
                                            <span class="badge badge-secondary">Nonaktif</span>
                                        @endif
                                    </td>
                                    <td class="text-nowrap">
                                        <form action="{{ route('admin-kategori.destroy', $item->id) }}" method="POST" id="delete-form-{{ $item->id }}">
                                            <a href="{{ route('admin-kategori.show', $item->id) }}" class="btn btn-sm btn-primary">LIHAT</a>
                                            <a href="{{ route('admin-kategori.edit', $item->id) }}" class="btn btn-sm btn-warning">UBAH</a>
                                            @csrf
                                            @method('DELETE')
                                            <button type="button" class="btn btn-sm btn-danger" onclick="confirmDelete({{ $item->id }})">HAPUS</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                {{-- dibiarkan kosong: DataTables menampilkan "Data masih kosong" --}}
                            @endforelse
                        </tbody>
                        <tfoot>
                            <tr>
                                <th>No</th>
                                <th>Event</th>
                                <th>Kategori</th>
                                <th>Jarak</th>
                                <th>Biaya</th>
                                <th>Kuota</th>
                                <th>Waktu Start</th>
                                <th>Batas Waktu</th>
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

    <script>
        function confirmDelete(kategoriId) {
            Swal.fire({
                title: 'Apakah Anda yakin?',
                text: "Data yang dihapus tidak dapat dikembalikan!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Saya Yakin!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('delete-form-' + kategoriId).submit();
                }
            });
        }
    </script>
@endsection