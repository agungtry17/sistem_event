@extends('Admin.layouts.app')

@section('title', 'Input Hasil')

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
                        <li class="breadcrumb-item active" aria-current="page">Input Hasil</li>
                    </ol>
                </nav>
            </div>
        </div>
        <!--end breadcrumb-->

        <h6 class="mb-0 text-uppercase">Input Hasil Lomba</h6>
        <hr/>
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-end align-items-center flex-wrap mb-3">
                    <form method="GET" action="{{ route('admin-hasil.index') }}" class="form-inline">
                        <label class="mr-2">Kategori:</label>
                        <select name="kategori" class="form-control" onchange="this.form.submit()">
                            <option value="">Semua Kategori</option>
                            @foreach ($kategoriList as $k)
                                <option value="{{ $k->id }}" {{ request('kategori') == $k->id ? 'selected' : '' }}>
                                    {{ strtoupper($k->event->title ?? '-') }} - {{ $k->nama }}
                                </option>
                            @endforeach
                        </select>
                    </form>
                </div>

                <div class="table-responsive">
                    <table id="tabel-hasil" class="table table-striped table-bordered" style="width:100%">
                        <thead>
                            <tr>
                                <th>Nomor Dada</th>
                                <th>Nama</th>
                                <th>Kategori</th>
                                <th>Waktu Tempuh (JJ:MM:DT)</th>
                                <th>Status</th>
                                <th>Catatan</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($pendaftaran as $p)
                                @php
                                    $h = $p->hasil;
                                    $barisLama = old('pendaftaran_id') == $p->id;
                                    $waktuTampil = $barisLama ? old('waktu') : ($h && $h->waktu_tempuh_detik !== null ? $h->waktu_format : '');
                                    $statusTerpilih = $barisLama ? old('status') : ($h->status ?? '');
                                    $catatanTampil = $barisLama ? old('catatan') : ($h->catatan ?? '');
                                @endphp
                                <tr>
                                    <td>
                                        <b>{{ $p->nomor_dada }}</b>
                                        <form id="form-{{ $p->id }}" method="POST" action="{{ route('admin-hasil.store') }}">
                                            @csrf
                                            <input type="hidden" name="pendaftaran_id" value="{{ $p->id }}">
                                        </form>
                                    </td>
                                    <td>{{ strtoupper($p->peserta->nama ?? '-') }}</td>
                                    <td>{{ strtoupper($p->kategori->nama ?? '-') }}
                                        <small class="d-block text-muted">{{ $p->kategori->event->title ?? '-' }}</small>
                                    </td>

                                    <td>
                                        <input type="text" name="waktu" form="form-{{ $p->id }}"
                                            class="form-control" placeholder="01:05:30" maxlength="9" style="width:120px"
                                            value="{{ $h && $h->waktu_tempuh_detik !== null ? $h->waktu_format : '' }}">
                                    </td>
                                    <td>
                                        <select name="status" form="form-{{ $p->id }}" class="form-control" style="width:200px" required>
                                            <option value="">-- Pilih Status --</option>
                                            @foreach (\App\Models\HasilLomba::STATUS as $kode => $label)
                                                <option value="{{ $kode }}" {{ $statusTerpilih === $kode ? 'selected' : '' }}>{{ $label }}</option>
                                            @endforeach
                                        </select>
                                    </td>
                                    <td>
                                        <input type="text" name="catatan" form="form-{{ $p->id }}"
                                            class="form-control" maxlength="255" value="{{ $h->catatan ?? '' }}">
                                    </td>
                                    <td class="text-nowrap">
                                        <button type="submit" form="form-{{ $p->id }}" class="btn btn-sm btn-success">SIMPAN</button>
                                        @if ($h)
                                            <form action="{{ route('admin-hasil.destroy', $h->id) }}" method="POST"
                                                id="delete-form-{{ $h->id }}" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="button" class="btn btn-sm btn-danger"
                                                    onclick="confirmDelete({{ $h->id }}, '{{ $p->nomor_dada }}')">KOSONGKAN</button>
                                            </form>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                {{-- dibiarkan kosong: DataTables menampilkan pesan data kosong --}}
                            @endforelse
                        </tbody>
                        <tfoot>
                            <tr>
                                <th>Nomor Dada</th>
                                <th>Nama</th>
                                <th>Kategori</th>
                                <th>Waktu Tempuh (JJ:MM:DT)</th>
                                <th>Status</th>
                                <th>Catatan</th>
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
            $('#tabel-hasil').DataTable({
                pageLength: 25,
                ordering: false,
                stateSave: true,
                language: {
                    search: 'Cari:',
                    lengthMenu: 'Tampilkan _MENU_ data',
                    info: 'Menampilkan _START_ - _END_ dari _TOTAL_ data',
                    infoEmpty: 'Tidak ada data',
                    emptyTable: 'Belum ada peserta yang lunas dan bernomor dada',
                    zeroRecords: 'Data tidak ditemukan',
                    paginate: { previous: 'Sebelumnya', next: 'Berikutnya' }
                }
            });

            @if (session('success'))
                const pesan = @json(session('success'));
                const perhatian = pesan.includes('Perhatian');

                Swal.fire({
                    icon: perhatian ? 'warning' : 'success',
                    title: perhatian ? 'TERSIMPAN' : 'BERHASIL',
                    text: pesan,
                    showConfirmButton: perhatian,
                    timer: perhatian ? undefined : 2000,
                });
            @elseif (session('error'))
                Swal.fire({
                    icon: "error",
                    title: "GAGAL!!!",
                    text: "{{ session('error') }}",
                    showConfirmButton: false,
                    timer: 2000,
                });
            @elseif ($errors->any())
                Swal.fire({
                    icon: "error",
                    title: "GAGAL!!!",
                    text: @json($errors->first()),
                    showConfirmButton: false,
                    timer: 2500,
                });
            @endif
        });
    </script>

    <script>
        function confirmDelete(hasilId, nomorDada) {
            Swal.fire({
                title: 'Apakah Anda yakin?',
                text: 'Hasil nomor dada ' + nomorDada + ' akan dihapus dan bisa diinput ulang.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Saya Yakin!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('delete-form-' + hasilId).submit();
                }
            });
        }
    </script>
@endsection