@extends('Admin.layouts.app')

@section('title', 'Detail Peserta')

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
                        <li class="breadcrumb-item"><a href="{{ route('admin-peserta.index') }}">Data Peserta</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Detail Peserta</li>
                    </ol>
                </nav>
            </div>
        </div>
        <!--end breadcrumb-->

        <h6 class="mb-0 text-uppercase">Detail Peserta</h6>
        <hr/>

        @php
            $peserta  = $pendaftaran->peserta;
            $kategori = $pendaftaran->kategori;
            $hasil    = $pendaftaran->hasil;
            $warna    = ['menunggu' => 'warning', 'lunas' => 'success', 'batal' => 'danger'][$pendaftaran->status_bayar] ?? 'secondary';
            $jarak    = $kategori ? rtrim(rtrim(number_format($kategori->jarak_km, 2, ',', '.'), '0'), ',') : null;
        @endphp

        <div class="card">
            <div class="card-body">
                <div class="container mt-3 mb-3">
                    <div class="row">
                        <div class="col-md-4">
                            <div class="card border-0 shadow-sm rounded">
                                <div class="card-body text-center">
                                    <p class="text-muted mb-1">NOMOR DADA</p>
                                    <h1 class="display-3 font-weight-bold mb-0">{{ $pendaftaran->nomor_dada ?? '-' }}</h1>
                                    <p class="text-muted mb-4">{{ strtoupper($kategori->nama ?? '-') }}</p>

                                    <p class="text-muted mb-1">KODE CHECK-IN</p>
                                    <h5 class="mb-1" style="letter-spacing:2px;">{{ $pendaftaran->kode_checkin ?? '-' }}</h5>
                                    <small class="text-muted">QR dapat dibuka dari menu Race Pack &gt; Check-in</small>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-8">
                            <div class="card border-0 shadow-sm rounded">
                                <div class="card-body">
                                    <h3>{{ strtoupper($peserta->nama ?? '-') }}</h3>

                                    <span class="badge badge-{{ $warna }}">Pembayaran {{ ucfirst($pendaftaran->status_bayar) }}</span>

                                    @if ($pendaftaran->status_racepack === 'sudah')
                                        <span class="badge badge-success">Race Pack Sudah Diambil</span>
                                    @else
                                        <span class="badge badge-secondary">Race Pack Belum Diambil</span>
                                    @endif

                                    @if ($pendaftaran->checkin_at)
                                        <span class="badge badge-info">Sudah Check-in</span>
                                    @else
                                        <span class="badge badge-secondary">Belum Check-in</span>
                                    @endif

                                    <hr>

                                    <h6 class="text-uppercase">Data Diri</h6>
                                    <p class="mb-1"><b>NIK:</b> {{ $peserta->nik ?? '-' }}</p>
                                    <p class="mb-1"><b>Email:</b> {{ $peserta->email ?: '-' }}</p>
                                    <p class="mb-1"><b>Telepon:</b> {{ $peserta->telepon ?? '-' }}</p>
                                    <p class="mb-1">
                                        <b>Tanggal Lahir:</b>
                                        @if ($peserta?->tanggal_lahir)
                                            {{ \Carbon\Carbon::parse($peserta->tanggal_lahir)->translatedFormat('d F Y') }}
                                            ({{ \Carbon\Carbon::parse($peserta->tanggal_lahir)->age }} tahun)
                                        @else
                                            -
                                        @endif
                                    </p>
                                    <p class="mb-1"><b>Jenis Kelamin:</b> {{ ucfirst($peserta->jenis_kelamin ?? '-') }}</p>
                                    <p class="mb-1"><b>Golongan Darah:</b> {{ $peserta->golongan_darah ?? '-' }}</p>
                                    <p class="mb-3"><b>Ukuran Jersey:</b> {{ $peserta->ukuran_jersey ?? '-' }}</p>

                                    <h6 class="text-uppercase">Kontak Darurat</h6>
                                    <p class="mb-1"><b>Nama:</b> {{ $peserta->kontak_darurat_nama ?? '-' }}</p>
                                    <p class="mb-3">
                                        <b>Telepon:</b>
                                        @if ($peserta?->kontak_darurat_telp)
                                            <a href="tel:{{ $peserta->kontak_darurat_telp }}">{{ $peserta->kontak_darurat_telp }}</a>
                                        @else
                                            -
                                        @endif
                                    </p>

                                    <h6 class="text-uppercase">Data Pendaftaran</h6>
                                    <p class="mb-1"><b>Event:</b> {{ strtoupper($kategori->event->title ?? '-') }}</p>
                                    <p class="mb-1">
                                        <b>Kategori:</b> {{ $kategori->nama ?? '-' }}
                                        @if ($jarak) ({{ $jarak }} K) @endif
                                    </p>
                                    <p class="mb-1"><b>Terdaftar Pada:</b> {{ $pendaftaran->created_at?->translatedFormat('d F Y H:i') ?? '-' }}</p>
                                    <p class="mb-1">
                                        <b>Race Pack Diambil:</b>
                                        @if ($pendaftaran->racepack_diambil_at)
                                            {{ $pendaftaran->racepack_diambil_at->translatedFormat('d F Y H:i') }}
                                            @if ($pendaftaran->racepack_pengambil) oleh {{ $pendaftaran->racepack_pengambil }} @endif
                                        @else
                                            -
                                        @endif
                                    </p>
                                    <p class="mb-3">
                                        <b>Check-in:</b>
                                        {{ $pendaftaran->checkin_at ? $pendaftaran->checkin_at->translatedFormat('d F Y H:i') : '-' }}
                                    </p>

                                    @if ($hasil)
                                        <h6 class="text-uppercase">Hasil Lomba</h6>
                                        <p class="mb-1">
                                            <b>Status:</b> {{ \App\Models\HasilLomba::STATUS[$hasil->status] ?? strtoupper($hasil->status) }}
                                        </p>
                                        <p class="mb-1">
                                            <b>Waktu Tempuh:</b>
                                            {{ $hasil->waktu_tempuh_detik !== null ? $hasil->waktu_format : '-' }}
                                        </p>
                                        <p class="mb-3"><b>Catatan:</b> {{ $hasil->catatan ?: '-' }}</p>
                                    @endif

                                    <a href="{{ route('admin-peserta.edit', $pendaftaran->id) }}" class="btn btn-warning">UBAH</a>
                                    <a href="{{ route('admin-peserta.index') }}" class="btn btn-secondary">KEMBALI</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
@endsection