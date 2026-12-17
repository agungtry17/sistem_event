@extends('Admin.layouts.app')

@section('title', 'Check-in Peserta')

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
                        <li class="breadcrumb-item active" aria-current="page">Check-in (QR)</li>
                    </ol>
                </nav>
            </div>
        </div>
        <!--end breadcrumb-->

        <h6 class="mb-0 text-uppercase">Check-in Peserta</h6>
        <hr/>

        <div class="row">
            {{-- Pemindai --}}
            <div class="col-lg-4 order-lg-2">
                <div class="card">
                    <div class="card-body">
                        <h6 class="mb-3">Pemindai QR</h6>

                        <div id="reader" style="width:100%"></div>

                        <div class="mt-3 mb-3">
                            <button type="button" class="btn btn-success btn-sm" onclick="mulaiKamera()">Mulai Kamera</button>
                            <button type="button" class="btn btn-secondary btn-sm" onclick="hentikanKamera()">Hentikan Kamera</button>
                        </div>

                        <div class="input-group mb-3">
                            <input type="text" id="kode-manual" class="form-control" maxlength="50"
                                placeholder="Ketik / scan kode, lalu Enter" autocomplete="off">
                            <div class="input-group-append">
                                <button type="button" class="btn btn-primary" onclick="kirimManual()">Kirim</button>
                            </div>
                        </div>

                        <div id="hasil-scan" class="text-muted">Belum ada pemindaian.</div>
                    </div>
                </div>
            </div>

            {{-- Daftar hadir --}}
            <div class="col-lg-8 order-lg-1">
                <div class="card">
                    <div class="card-body">

                        <form method="GET" action="{{ route('admin-checkin.index') }}" class="form-inline mb-3">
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
                                <option value="hadir" @selected(request('status') === 'hadir')>Sudah check-in</option>
                                <option value="belum" @selected(request('status') === 'belum')>Belum check-in</option>
                            </select>
                        </form>

                        <div class="mb-3">
                            <span class="badge badge-success p-2">Sudah check-in: <span id="rekap-hadir">{{ $rekap['hadir'] }}</span></span>
                            <span class="badge badge-warning p-2">Belum check-in: <span id="rekap-belum">{{ $rekap['belum'] }}</span></span>
                        </div>

                        <div class="table-responsive">
                            <table id="example" class="table table-striped table-bordered" style="width:100%">
                                <thead>
                                    <tr>
                                        <th>Nomor Dada</th>
                                        <th>Nama</th>
                                        <th>Kategori</th>
                                        <th>Race Pack</th>
                                        <th>Check-in</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($pendaftaran as $p)
                                        <tr id="row-{{ $p->id }}">
                                            <td><b>{{ $p->nomor_dada }}</b></td>
                                            <td>{{ strtoupper($p->peserta->nama ?? '-') }}</td>
                                            <td>{{ strtoupper($p->kategori->nama ?? '-') }}</td>
                                            <td>
                                                @if ($p->status_racepack === 'sudah')
                                                    <span class="badge badge-success">Sudah</span>
                                                @else
                                                    <span class="badge badge-warning">Belum</span>
                                                @endif
                                            </td>
                                            <td class="kolom-checkin">
                                                @if ($p->checkin_at)
                                                    <span class="badge badge-success">Hadir</span><br>
                                                    <small class="text-muted">{{ $p->checkin_at->format('d/m/Y H:i') }}</small>
                                                @else
                                                    <span class="badge badge-secondary">Belum</span>
                                                @endif
                                            </td>
                                            <td class="text-nowrap kolom-aksi">
                                                @if ($p->checkin_at)
                                                    <form id="batalkan-{{ $p->id }}" method="POST"
                                                        action="{{ route('admin-checkin.batalkan', $p) }}" class="d-inline">
                                                        @csrf
                                                        <button type="button" class="btn btn-sm btn-danger"
                                                            onclick="konfirmasi('batalkan-{{ $p->id }}', 'Check-in nomor dada {{ $p->nomor_dada }} akan dibatalkan.')">
                                                            BATALKAN
                                                        </button>
                                                    </form>
                                                @else
                                                    <form id="masuk-{{ $p->id }}" method="POST"
                                                        action="{{ route('admin-checkin.masuk', $p) }}" class="d-inline">
                                                        @csrf
                                                        <button type="button" class="btn btn-sm btn-success"
                                                            onclick="konfirmasi('masuk-{{ $p->id }}', 'Catat check-in nomor dada {{ $p->nomor_dada }} ({{ $p->peserta->nama ?? '' }})?')">
                                                            CHECK-IN
                                                        </button>
                                                    </form>
                                                @endif
                                                <button type="button" class="btn btn-sm btn-info" onclick="tampilQr(this)"
                                                    data-kode="{{ $p->kode_checkin }}"
                                                    data-nomor="{{ $p->nomor_dada }}"
                                                    data-nama="{{ $p->peserta->nama ?? '' }}">QR</button>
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
            </div>
        </div>
    </main>

    {{-- Modal QR --}}
    <div class="modal fade" id="modalQr" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-sm" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">QR Check-in</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Tutup"><span aria-hidden="true">&times;</span></button>
                </div>
                <div class="modal-body text-center">
                    <div id="qr-box" class="d-flex justify-content-center mb-2"></div>
                    <h6 id="qr-nama" class="mb-0"></h6>
                    <div>No. Dada <b id="qr-nomor"></b></div>
                    <small id="qr-kode" class="text-muted"></small>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
                    <button type="button" class="btn btn-primary" onclick="cetakQr()">Cetak</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>

    <script>
        let scanner = null;
        let sibuk = false;
        let tabel;

        function esc(s) {
            return String(s ?? '').replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
        }

        function csrf() {
            return document.querySelector('meta[name="csrf-token"]').content;
        }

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

        // ---------- Kamera ----------
        function mulaiKamera() {
            if (scanner) return;
            scanner = new Html5Qrcode('reader');
            scanner.start(
                { facingMode: 'environment' },
                { fps: 10, qrbox: { width: 220, height: 220 } },
                (teks) => kirimKode(teks),
                () => {}
            ).catch(() => {
                scanner = null;
                Swal.fire({
                    icon: 'error',
                    title: 'Kamera tidak bisa dibuka',
                    text: 'Izinkan akses kamera di browser, atau pakai kolom kode / tombol CHECK-IN di tabel.'
                });
            });
        }

        function hentikanKamera() {
            if (!scanner) return;
            scanner.stop().then(() => { scanner.clear(); scanner = null; });
        }

        // ---------- Kirim kode ----------
        function kirimManual() {
            const input = document.getElementById('kode-manual');
            if (input.value.trim() === '') return;
            kirimKode(input.value);
            input.value = '';
            input.focus();
        }

        function kirimKode(kode) {
            if (sibuk) return;
            sibuk = true;

            fetch(@json(route('admin-checkin.scan')), {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrf()
                },
                body: JSON.stringify({ kode: kode })
            })
            .then(r => r.json())
            .then(tampilHasil)
            .catch(() => Swal.fire({ icon: 'error', title: 'GAGAL!', text: 'Tidak dapat menghubungi server.' }))
            .finally(() => setTimeout(() => { sibuk = false; }, 2500));
        }

        function tampilHasil(res) {
            const kotak = document.getElementById('hasil-scan');

            if (res.status === 'tidak_ditemukan' || !res.nama) {
                const pesan = res.pesan || res.message || 'Kode tidak valid.';
                kotak.innerHTML = '<span class="text-danger">' + esc(pesan) + '</span>';
                Swal.fire({ icon: 'error', title: 'GAGAL!', text: pesan, showConfirmButton: false, timer: 2500 });
                return;
            }

            const ikon = res.status === 'ok' ? 'success' : (res.status === 'sudah' ? 'warning' : 'error');
            const judul = res.status === 'ok' ? 'BERHASIL' : (res.status === 'sudah' ? 'SUDAH CHECK-IN' : 'GAGAL!');
            const peringatan = (res.status === 'ok' && !res.racepack) ? '<div class="text-warning mt-2">Race pack belum diambil.</div>' : '';

            kotak.innerHTML =
                '<div><b>' + esc(res.nama) + '</b></div>' +
                '<div>No. Dada ' + esc(res.nomor_dada) + ' &middot; ' + esc(res.kategori) + '</div>' +
                '<div>Jersey: ' + esc(res.jersey) + '</div>' +
                '<div class="mt-1">' + esc(res.pesan) + '</div>' + peringatan;

            Swal.fire({
                icon: ikon,
                title: judul,
                html: '<b>' + esc(res.nama) + '</b><br>No. Dada ' + esc(res.nomor_dada) + ' &middot; ' + esc(res.kategori) +
                      '<br>' + esc(res.pesan) + peringatan,
                showConfirmButton: false,
                timer: 2500
            });

            if (res.status === 'ok') {
                perbaruiBaris(res);
            }
        }

        // Perbarui baris tanpa memuat ulang (aman untuk baris di halaman DataTables lain)
        function perbaruiBaris(res) {
            const baris = tabel.row('#row-' + res.id).node();
            if (!baris) return; // peserta tidak ada di tabel (beda filter)

            baris.querySelector('.kolom-checkin').innerHTML =
                '<span class="badge badge-success">Hadir</span><br><small class="text-muted">' + esc(res.waktu) + '</small>';

            const aksi = baris.querySelector('.kolom-aksi');
            const formLama = aksi.querySelector('form');
            if (formLama) {
                const formBaru = document.createElement('form');
                formBaru.id = 'batalkan-' + res.id;
                formBaru.method = 'POST';
                formBaru.action = formLama.action.replace('/masuk', '/batalkan');
                formBaru.className = 'd-inline';
                formBaru.innerHTML =
                    '<input type="hidden" name="_token" value="' + csrf() + '">' +
                    '<button type="button" class="btn btn-sm btn-danger">BATALKAN</button>';
                formBaru.querySelector('button').addEventListener('click', function () {
                    konfirmasi('batalkan-' + res.id, 'Check-in nomor dada ' + res.nomor_dada + ' akan dibatalkan.');
                });
                aksi.replaceChild(formBaru, formLama);
            }

            const hadir = document.getElementById('rekap-hadir');
            const belum = document.getElementById('rekap-belum');
            hadir.textContent = parseInt(hadir.textContent) + 1;
            belum.textContent = Math.max(0, parseInt(belum.textContent) - 1);
        }

        // ---------- QR per peserta ----------
        function tampilQr(tombol) {
            const box = document.getElementById('qr-box');
            box.innerHTML = '';
            new QRCode(box, { text: tombol.dataset.kode, width: 220, height: 220 });

            document.getElementById('qr-nama').textContent = tombol.dataset.nama;
            document.getElementById('qr-nomor').textContent = tombol.dataset.nomor;
            document.getElementById('qr-kode').textContent = tombol.dataset.kode;

            $('#modalQr').modal('show');
        }

        function cetakQr() {
            const canvas = document.querySelector('#qr-box canvas');
            const gambar = document.querySelector('#qr-box img');
            const src = canvas ? canvas.toDataURL('image/png') : (gambar ? gambar.src : '');

            const nama = esc(document.getElementById('qr-nama').textContent);
            const nomor = esc(document.getElementById('qr-nomor').textContent);
            const kode = esc(document.getElementById('qr-kode').textContent);

            const w = window.open('', '_blank', 'width=420,height=560');
            w.document.write(
                '<html><head><title>QR Check-in</title></head>' +
                '<body style="text-align:center;font-family:sans-serif">' +
                '<img src="' + src + '" width="260"><h3>' + nama + '</h3>' +
                '<p>No. Dada <b>' + nomor + '</b></p><small>' + kode + '</small></body></html>'
            );
            w.document.close();
            w.focus();
            setTimeout(() => w.print(), 300);
        }

        // ---------- Tabel + notifikasi (jalan setelah jQuery dimuat layout) ----------
        window.addEventListener('load', function () {
            document.getElementById('kode-manual').addEventListener('keydown', function (e) {
                if (e.key === 'Enter') { e.preventDefault(); kirimManual(); }
            });

            tabel = $('#example').DataTable({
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