@extends('Admin.layouts.app')

@section('title', 'Pengambilan Race Pack')

@section('content')
    <main class="page-content">
        <!--breadcrumb-->
        <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
            <div class="breadcrumb-title pr-3">Race Pack</div>
            <div class="pl-3">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0 p-0 bg-transparent">
                        <li class="breadcrumb-item">
                            <a href="{{ route('admin-dashboard') }}"><i class="mdi mdi-home-outline"></i></a>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page">Pengambilan Race Pack</li>
                    </ol>
                </nav>
            </div>
        </div>
        <!--end breadcrumb-->

        <h6 class="mb-0 text-uppercase">Pengambilan Race Pack</h6>
        <hr/>

        <div class="card">
            <div class="card-body">

                <form method="GET" action="{{ route('admin-racepack.index') }}" class="form-inline mb-3">
                    <select name="kategori" class="form-control mr-2 mb-2" onchange="this.form.submit()">
                        <option value="">Semua Kategori</option>
                        @foreach ($kategoriList as $k)
                            <option value="{{ $k->id }}" @selected(request('kategori') == $k->id)>
                                {{ strtoupper($k->event->title ?? '-') }} - {{ $k->nama }}
                            </option>
                        @endforeach
                    </select>
                    <select name="status" class="form-control mb-2" onchange="this.form.submit()">
                        <option value="">Semua Status</option>
                        <option value="belum" @selected(request('status') === 'belum')>Belum diambil</option>
                        <option value="sudah" @selected(request('status') === 'sudah')>Sudah diambil</option>
                    </select>
                </form>

                <div class="mb-3">
                    <span class="badge badge-success p-2">Sudah diambil: {{ $rekap['sudah'] }}</span>
                    <span class="badge badge-warning p-2">Belum diambil: {{ $rekap['belum'] }}</span>
                </div>

                <div class="table-responsive">
                    <table id="example" class="table table-striped table-bordered" style="width:100%">
                        <thead>
                            <tr>
                                <th>Nomor Dada</th>
                                <th>Nama</th>
                                <th>Kategori</th>
                                <th>Jersey</th>
                                <th>Status</th>
                                <th>Diambil Oleh</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($pendaftaran as $p)
                                <tr>
                                    <td><b>{{ $p->nomor_dada }}</b></td>
                                    <td>{{ strtoupper($p->peserta->nama ?? '-') }}</td>
                                    <td>{{ strtoupper($p->kategori->nama ?? '-') }}</td>
                                    <td>{{ $p->peserta->ukuran_jersey ?? '-' }}</td>
                                    <td>
                                        @if ($p->status_racepack === 'sudah')
                                            <span class="badge badge-success">Sudah</span>
                                        @else
                                            <span class="badge badge-warning">Belum</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if ($p->status_racepack === 'sudah')
                                            {{ $p->racepack_pengambil ?? '-' }}<br>
                                            <small class="text-muted">{{ $p->racepack_diambil_at?->format('d/m/Y H:i') }}</small>
                                        @else
                                            -
                                        @endif
                                    </td>
                                    <td class="text-nowrap">
                                        @if ($p->status_racepack === 'sudah')
                                            <form id="batalkan-{{ $p->id }}" method="POST"
                                                action="{{ route('admin-racepack.batalkan', $p) }}">
                                                @csrf
                                                <button type="button" class="btn btn-sm btn-danger"
                                                    onclick="konfirmasi('batalkan-{{ $p->id }}', 'Race pack nomor dada {{ $p->nomor_dada }} akan dikembalikan ke status belum diambil.')">
                                                    BATALKAN
                                                </button>
                                            </form>
                                        @else
                                            <form id="serahkan-{{ $p->id }}" method="POST"
                                                action="{{ route('admin-racepack.serahkan', $p) }}"
                                                class="form-inline"
                                                onsubmit="event.preventDefault(); this.querySelector('button').click();">
                                                @csrf
                                                <input type="text" name="pengambil" class="form-control form-control-sm mr-2"
                                                    maxlength="100" style="width:180px" required
                                                    value="{{ $p->peserta->nama ?? '' }}" placeholder="Nama pengambil">
                                                <button type="button" class="btn btn-sm btn-success"
                                                    onclick="konfirmasi('serahkan-{{ $p->id }}', 'Nomor dada {{ $p->nomor_dada }} diserahkan kepada ' + document.querySelector('#serahkan-{{ $p->id }} [name=pengambil]').value)">
                                                    SERAHKAN
                                                </button>
                                            </form>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                {{-- dibiarkan kosong: DataTables menampilkan pesan "Belum ada data" --}}
                            @endforelse
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </main>

    <script>
        function konfirmasi(formId, pesan) {
            Swal.fire({
                icon: 'question',
                title: 'Yakin?',
                text: pesan,
                showCancelButton: true,
                confirmButtonText: 'Ya, lanjutkan',
                cancelButtonText: 'Batal'
            }).then(function (hasil) {
                if (hasil.isConfirmed) {
                    document.getElementById(formId).submit();
                }
            });
        }

        window.addEventListener('load', function () {
            $('#example').DataTable({
                pageLength: 25,
                ordering: false,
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
                Swal.fire({
                    icon: 'success',
                    title: 'BERHASIL',
                    text: @json(session('success')),
                    showConfirmButton: false,
                    timer: 2000,
                });
            @elseif ($errors->any())
                Swal.fire({
                    icon: 'error',
                    title: 'GAGAL!!!',
                    text: @json($errors->first()),
                    showConfirmButton: false,
                    timer: 2500,
                });
            @endif
        });
    </script>
@endsection