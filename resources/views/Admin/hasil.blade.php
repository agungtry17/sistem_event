@extends('Admin.layouts.app')

@section('title', 'Input Hasil')

@section('content')
<main class="page-content">
    <div class="container-fluid">
        <div class="page-title-box d-flex align-items-center justify-content-between">
            <h4 class="mb-0 font-size-18">Input Hasil</h4>
            <ol class="breadcrumb m-0">
                <li class="breadcrumb-item"><a href="{{ route('admin-hasil.index') }}">Dashboard</a></li>
                <li class="breadcrumb-item active">Input Hasil</li>
            </ol>
        </div>

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">

                    @if (session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            @foreach ($errors->all() as $error)
                                <div>{{ $error }}</div>
                            @endforeach
                        </div>
                    @endif

                    <form method="GET" action="{{ route('admin-hasil.index') }}" class="mb-3">
                        <select name="kategori" class="form-control w-auto" onchange="this.form.submit()">
                            <option value="">Semua Kategori</option>
                            @foreach ($kategoriList as $k)
                                <option value="{{ $k->id }}" @selected(request('kategori') == $k->id)>
                                    {{ $k->event->nama ?? '-' }} - {{ $k->nama }}
                                </option>
                            @endforeach
                        </select>
                    </form>

                    <div class="table-responsive">
                        <table id="tabel-hasil" class="table table-bordered w-100">
                            <thead>
                                <tr>
                                    <th>Nomor Dada</th>
                                    <th>Nama</th>
                                    <th>Kategori</th>
                                    <th>Waktu Tempuh (JJ:MM:DD)</th>
                                    <th>Status</th>
                                    <th>Catatan</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($pendaftaran as $p)
                                    @php($h = $p->hasil)
                                    <tr>
                                        <td>
                                            <b>{{ $p->nomor_dada }}</b>
                                            <form id="form-{{ $p->id }}" method="POST" action="{{ route('admin-hasil.store') }}">
                                                @csrf
                                                <input type="hidden" name="pendaftaran_id" value="{{ $p->id }}">
                                            </form>
                                        </td>
                                        <td>{{ $p->peserta->nama ?? '-' }}</td>
                                        <td>{{ $p->kategori->nama ?? '-' }}</td>
                                        <td>
                                            <input type="text" name="waktu" form="form-{{ $p->id }}"
                                                class="form-control" placeholder="01:05:30" maxlength="9" style="width:120px"
                                                value="{{ $h && $h->waktu_tempuh_detik !== null ? $h->waktu_format : '' }}">
                                        </td>
                                        <td>
                                            <select name="status" form="form-{{ $p->id }}" class="form-control" style="width:200px">
                                                @foreach (\App\Models\HasilLomba::STATUS as $kode => $label)
                                                    <option value="{{ $kode }}" @selected(($h->status ?? 'finish') === $kode)>{{ $label }}</option>
                                                @endforeach
                                            </select>
                                        </td>
                                        <td>
                                            <input type="text" name="catatan" form="form-{{ $p->id }}"
                                                class="form-control" maxlength="255" value="{{ $h->catatan ?? '' }}">
                                        </td>
                                        <td>
                                            <button type="submit" form="form-{{ $p->id }}" class="btn btn-sm btn-success">SIMPAN</button>
                                            @if ($h)
                                                <form method="POST" action="{{ route('admin-hasil.destroy', $h) }}" class="d-inline"
                                                    onsubmit="return confirm('Kosongkan hasil nomor dada {{ $p->nomor_dada }}?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-danger">KOSONGKAN</button>
                                                </form>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                </div>
            </div>
        </div>
    </div>

    <script>
        $(function () {
            $('#tabel-hasil').DataTable({
                pageLength: 25,
                ordering: false,
                language: {
                    lengthMenu: 'Tampilkan _MENU_ data',
                    search: 'Cari:',
                    info: 'Menampilkan _START_ - _END_ dari _TOTAL_ data',
                    infoEmpty: 'Tidak ada data',
                    zeroRecords: 'Data tidak ditemukan',
                    paginate: { previous: 'Sebelumnya', next: 'Berikutnya' }
                }
            });
        });
    </script>
@endsection