@extends('landing.layouts.app')

@section('content')
<section class="pt-120 pb-80">
    <div class="container">
        <h3>Status Pendaftaran</h3>

        @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
            </div>
        @endif

        <table class="table">
            <tr><th>Kode Pendaftaran</th><td>{{ $pendaftaran->kode_checkin }}</td></tr>
            <tr><th>Event</th><td>{{ $pendaftaran->kategori->event->title }}</td></tr>
            <tr><th>Kategori</th><td>{{ $pendaftaran->kategori->nama }}</td></tr>
            <tr><th>Nama</th><td>{{ $pendaftaran->peserta->nama }}</td></tr>
            <tr><th>Biaya</th><td>{{ $pendaftaran->kategori->biaya_rupiah }}</td></tr>
            <tr><th>Status Pembayaran</th><td><strong>{{ ucfirst($pendaftaran->status_bayar) }}</strong></td></tr>
            <tr><th>Nomor Dada</th><td>{{ $pendaftaran->nomor_dada ?? 'Diberikan setelah pembayaran lunas' }}</td></tr>
        </table>

        <p class="text-muted">Simpan kode pendaftaran atau alamat halaman ini untuk mengecek status kapan saja.</p>

        @if($pendaftaran->status_bayar !== 'lunas')
            @php $terakhir = $pendaftaran->pembayaran->sortByDesc('id')->first(); @endphp

            @if($terakhir && $terakhir->status === 'ditolak' && $terakhir->catatan_admin)
                <div class="alert alert-danger">Pembayaran ditolak: {{ $terakhir->catatan_admin }}</div>
            @endif

            <h4 class="mt-4">Pembayaran</h4>
            <p>Transfer <strong>{{ $pendaftaran->kategori->biaya_rupiah }}</strong> ke:<br>
               {{-- ASUMSI: ganti dengan rekening asli atau ambil dari Pengaturan > Info Umum --}}
               <strong>Bank BCA 1234567890 a.n. Panitia Palembang Run</strong></p>

            <form method="POST" action="{{ route('daftar.bayar', $pendaftaran->kode_checkin) }}" enctype="multipart/form-data">
                @csrf
                <div class="row">
                    <div class="col-md-4 form-group"><label>Nama Pengirim</label>
                        <input type="text" name="nama_pengirim" class="form-control" value="{{ old('nama_pengirim') }}" required></div>
                    <div class="col-md-4 form-group"><label>Tanggal Bayar</label>
                        <input type="date" name="tanggal_bayar" class="form-control" value="{{ old('tanggal_bayar') }}" required></div>
                    <div class="col-md-4 form-group"><label>Bukti Transfer (JPG/PNG, maks 2 MB)</label>
                        <input type="file" name="bukti" class="form-control" required></div>
                </div>
                <button type="submit" class="btn">Kirim Bukti</button>
            </form>
        @endif
    </div>
</section>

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