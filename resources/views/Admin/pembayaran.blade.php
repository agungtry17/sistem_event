@extends('admin.layouts.app')
@section('title', 'Verifikasi Pembayaran')

@section('content')
<main class="page-content">
    <div class="container-fluid">
        <div class="page-title-box d-flex align-items-center justify-content-between">
            <h4 class="font-size-18">VERIFIKASI PEMBAYARAN</h4>
            <ol class="breadcrumb m-0">
                <li class="breadcrumb-item"><a href="{{ route('admin-dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item active">Verifikasi Pembayaran</li>
            </ol>
        </div>

        <div class="card">
            <div class="card-body">
                <a href="{{ route('admin-pembayaran.create') }}" class="btn btn-success mb-3">Catat Pembayaran</a>

                <table id="example" class="table table-bordered table-hover" style="width:100%">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Tanggal Bayar</th>
                            <th>Peserta</th>
                            <th>Event / Kategori</th>
                            <th>Jumlah</th>
                            <th>Metode</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($daftarPembayaran as $b)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $b->tanggal_bayar->format('d-m-Y') }}</td>
                            <td>{{ $b->pendaftaran->peserta->nama }}</td>
                            <td>{{ $b->pendaftaran->kategori->event->title ?? '-' }} / {{ $b->pendaftaran->kategori->nama }}</td>
                            <td class="text-nowrap">Rp {{ number_format($b->jumlah, 0, ',', '.') }}</td>
                            <td>{{ strtoupper($b->metode) }}</td>
                            <td>
                                @php $warna = ['menunggu' => 'warning', 'diverifikasi' => 'success', 'ditolak' => 'danger'][$b->status]; @endphp
                                <span class="badge badge-{{ $warna }}">{{ ucfirst($b->status) }}</span>
                            </td>
                            <td class="text-nowrap" style="width:1%">
                                <form action="{{ route('admin-pembayaran.destroy', $b->id) }}" method="POST" class="form-hapus d-inline-flex">
                                    @csrf
                                    @method('DELETE')
                                    <a href="{{ route('admin-pembayaran.show', $b->id) }}" class="btn btn-sm btn-primary mr-1">
                                        {{ $b->status == 'menunggu' ? 'VERIFIKASI' : 'LIHAT' }}
                                    </a>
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

    $(document).on('submit', '.form-hapus', function (e) {
        e.preventDefault();
        var form = this;
        Swal.fire({
            title: 'Hapus data pembayaran?',
            text: 'File bukti pembayaran ikut terhapus.',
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