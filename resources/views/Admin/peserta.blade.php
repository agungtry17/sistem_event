@extends('Admin.layouts.app')

@section('title', 'Data Peserta')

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
                        <li class="breadcrumb-item active" aria-current="page">Data Peserta</li>
                    </ol>
                </nav>
            </div>
        </div>
        <!--end breadcrumb-->

        <h6 class="mb-0 text-uppercase">Daftar Peserta</h6>
        <hr/>
        <div class="card">
            <div class="card-body">
                <a href="{{ route('admin-peserta.create') }}" class="btn btn-md btn-success mb-3">Tambah Peserta</a>

                <div class="table-responsive">
                    <table id="example" class="table table-striped table-bordered" style="width:100%">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama</th>
                                <th>NIK</th>
                                <th>Event</th>
                                <th>Kategori</th>
                                <th>Nomor Dada</th>
                                <th>Pembayaran</th>
                                <th>Race Pack</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($daftarPendaftaran as $p)
                                @php
                                    $nik   = $p->peserta->nik ?? '';
                                    $warna = ['menunggu' => 'warning', 'lunas' => 'success', 'batal' => 'danger'][$p->status_bayar] ?? 'secondary';
                                @endphp
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ strtoupper($p->peserta->nama ?? '-') }}</td>
                                    <td>
                                        {{-- NIK lengkap disembunyikan agar tetap bisa dicari lewat kotak Cari --}}
                                        <span class="d-none">{{ $nik }}</span>{{ $nik ? \Illuminate\Support\Str::mask($nik, '•', 4, 8) : '-' }}
                                    </td>
                                    <td>{{ strtoupper($p->kategori->event->title ?? '-') }}</td>
                                    <td>{{ strtoupper($p->kategori->nama ?? '-') }}</td>
                                    <td>{{ $p->nomor_dada ?? '-' }}</td>
                                    <td>
                                        <span class="badge badge-{{ $warna }}">{{ ucfirst($p->status_bayar) }}</span>
                                    </td>
                                    <td>
                                        <span class="badge badge-{{ $p->status_racepack === 'sudah' ? 'success' : 'secondary' }}">
                                            {{ ucfirst($p->status_racepack) }}
                                        </span>
                                    </td>
                                    <td class="text-nowrap">
                                        <a href="{{ route('admin-peserta.show', $p->id) }}" class="btn btn-sm btn-primary">LIHAT</a>
                                        <a href="{{ route('admin-peserta.edit', $p->id) }}" class="btn btn-sm btn-warning">UBAH</a>
                                    </td>
                                </tr>
                            @empty
                                {{-- dibiarkan kosong: DataTables menampilkan "Belum ada data" --}}
                            @endforelse
                        </tbody>
                        <tfoot>
                            <tr>
                                <th>No</th>
                                <th>Nama</th>
                                <th>NIK</th>
                                <th>Event</th>
                                <th>Kategori</th>
                                <th>Nomor Dada</th>
                                <th>Pembayaran</th>
                                <th>Race Pack</th>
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
                    infoEmpty: 'Tidak ada data',
                    emptyTable: 'Belum ada data',
                    zeroRecords: 'Data tidak ditemukan',
                    paginate: { previous: 'Sebelumnya', next: 'Berikutnya' }
                }
            });

            @if (session('success'))
                Swal.fire({
                    icon: "success",
                    title: "BERHASIL",
                    text: @json(session('success')),
                    showConfirmButton: false,
                    timer: 2000,
                });
            @elseif (session('error'))
                Swal.fire({
                    icon: "error",
                    title: "GAGAL!!!",
                    text: @json(session('error')),
                    showConfirmButton: false,
                    timer: 2000,
                });
            @endif
        });
    </script>
@endsection