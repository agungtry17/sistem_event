@extends('Admin.layouts.app')

@section('title', 'Pacer / Ambassador')

@section('content')
    <main class="page-content">
        <!--breadcrumb-->
        <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
            <div class="breadcrumb-title pr-3">Konten</div>
            <div class="pl-3">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0 p-0 bg-transparent">
                        <li class="breadcrumb-item">
                            <a href="{{ route('admin-dashboard') }}"><i class="mdi mdi-home-outline"></i></a>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page">Pacer / Ambassador</li>
                    </ol>
                </nav>
            </div>
        </div>
        <!--end breadcrumb-->

        <h6 class="mb-0 text-uppercase">Daftar Pacer / Ambassador</h6>
        <hr/>
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center flex-wrap mb-3">
                    <a href="{{ route('admin-ambassador.create') }}" class="btn btn-md btn-success">Tambah Pacer / Ambassador</a>

                    <form method="GET" action="{{ route('admin-ambassador.index') }}" class="form-inline">
                        <label class="mr-2">Event:</label>
                        <select name="event_id" class="form-control mr-3" onchange="this.form.submit()">
                            <option value="">Semua Event</option>
                            @foreach ($daftarEvent as $event)
                                <option value="{{ $event->id }}" {{ request('event_id') == $event->id ? 'selected' : '' }}>
                                    {{ strtoupper($event->title) }}
                                </option>
                            @endforeach
                        </select>

                        <label class="mr-2">Jenis:</label>
                        <select name="jenis" class="form-control" onchange="this.form.submit()">
                            <option value="">Semua Jenis</option>
                            @foreach (\App\Models\Ambassador::JENIS as $nilai => $label)
                                <option value="{{ $nilai }}" {{ request('jenis') == $nilai ? 'selected' : '' }}>{{ $label }}</option>
                            @endforeach
                        </select>
                    </form>
                </div>

                <div class="table-responsive">
                    <table id="example" class="table table-striped table-bordered" style="width:100%">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Foto</th>
                                <th>Nama</th>
                                <th>Jenis</th>
                                <th>Event</th>
                                <th>Kategori / Target</th>
                                <th>Instagram</th>
                                <th>Urutan</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($ambassador as $item)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td class="text-center">
                                        <img src="{{ asset('storage/ambassador/' . $item->foto) }}" class="rounded"
                                             style="width:60px;height:60px;object-fit:cover;">
                                    </td>
                                    <td>{{ $item->nama }}</td>
                                    <td>{{ $item->jenis_label }}</td>
                                    <td>{{ $item->event ? strtoupper($item->event->title) : '-' }}</td>
                                    <td>
                                        @if ($item->jenis === 'pacer')
                                            {{ $item->kategori?->nama ?? '-' }}<br>
                                            <small class="text-muted">
                                                {{ substr($item->target_waktu, 0, 5) }}
                                                @if ($item->pace) &middot; {{ $item->pace }} @endif
                                            </small>
                                        @else
                                            -
                                        @endif
                                    </td>
                                    <td>
                                        @if ($item->instagram)
                                            <a href="https://instagram.com/{{ $item->instagram }}" target="_blank" rel="noopener">&#64;{{ $item->instagram }}</a>
                                        @else
                                            -
                                        @endif
                                    </td>
                                    <td>{{ $item->urutan }}</td>
                                    <td>
                                        @if ($item->status === 'aktif')
                                            <span class="badge badge-success">Aktif</span>
                                        @else
                                            <span class="badge badge-secondary">Nonaktif</span>
                                        @endif
                                    </td>
                                    <td class="text-nowrap">
                                        <form action="{{ route('admin-ambassador.destroy', $item->id) }}" method="POST" class="form-delete">
                                            <a href="{{ route('admin-ambassador.show', $item->id) }}" class="btn btn-sm btn-primary">LIHAT</a>
                                            <a href="{{ route('admin-ambassador.edit', $item->id) }}" class="btn btn-sm btn-warning">UBAH</a>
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
                                <th>Foto</th>
                                <th>Nama</th>
                                <th>Jenis</th>
                                <th>Event</th>
                                <th>Kategori / Target</th>
                                <th>Instagram</th>
                                <th>Urutan</th>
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
                    title: 'Hapus data ini?',
                    text: 'Data dan fotonya tidak bisa dikembalikan.',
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