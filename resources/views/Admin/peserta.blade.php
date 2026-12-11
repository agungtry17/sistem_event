@extends('admin.layouts.app')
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

        <h6 class="mb-0 text-uppercase">Data Peserta</h6>
        <hr/>
        <div class="card">
            <div class="card-body">
                <a href="{{ route('admin-peserta.create') }}" class="btn btn-success mb-3">Tambah Peserta</a>

                <div class="table-responsive">
                    <table id="example" class="table table-bordered table-hover" style="width:100%">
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
                            @foreach ($daftarPendaftaran as $p)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $p->peserta->nama }}</td>
                                <td>{{ $p->peserta->nik }}</td>
                                <td>{{ $p->kategori->event->title ?? '-' }}</td>
                                <td>{{ $p->kategori->nama }}</td>
                                <td>{{ $p->nomor_dada ?? '-' }}</td>
                                <td>
                                    @php $warna = ['menunggu' => 'warning', 'lunas' => 'success', 'batal' => 'danger'][$p->status_bayar]; @endphp
                                    <span class="badge badge-{{ $warna }}">{{ ucfirst($p->status_bayar) }}</span>
                                </td>
                                <td>
                                    <span class="badge badge-{{ $p->status_racepack == 'sudah' ? 'success' : 'secondary' }}">
                                        {{ ucfirst($p->status_racepack) }}
                                    </span>
                                </td>
                                <td class="text-nowrap" style="width:1%">
                                    <form action="{{ route('admin-peserta.destroy', $p->id) }}" method="POST" class="form-hapus d-inline-flex">
                                        @csrf
                                        @method('DELETE')
                                        <a href="{{ route('admin-peserta.show', $p->id) }}" class="btn btn-sm btn-primary mr-1">LIHAT</a>
                                        <a href="{{ route('admin-peserta.edit', $p->id) }}" class="btn btn-sm btn-warning mr-1">UBAH</a>
                                        <button type="submit" class="btn btn-sm btn-danger">HAPUS</button>
                                    </form>
                                </td>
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

    // delegasi event, supaya tombol di halaman lain DataTables ikut berfungsi
    $(document).on('submit', '.form-hapus', function (e) {
        e.preventDefault();
        var form = this;
        Swal.fire({
            title: 'Hapus pendaftaran ini?',
            text: 'Data diri peserta tetap tersimpan.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Ya, hapus',
            cancelButtonText: 'Batal'
        }).then(function (r) { if (r.isConfirmed) form.submit(); });
    });

    @if (session('success'))
        Swal.fire('Berhasil', @json(session('success')), 'success');
    @endif
    @if (session('error'))
        Swal.fire('Gagal', @json(session('error')), 'error');
    @endif
});
</script>
@endsection