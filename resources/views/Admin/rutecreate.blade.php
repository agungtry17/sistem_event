@extends('Admin.layouts.app')

@section('title', 'Tambah Rute')

@section('content')
<div class="page-content">
    <div class="container-fluid">

        <!-- start page title -->
        <div class="row">
            <div class="col-12">
                <div class="page-title-box d-flex align-items-center justify-content-between">
                    <h4 class="mb-0 font-size-18">Tambah Rute</h4>

                    <div class="page-title-right">
                        <ol class="breadcrumb m-0">
                            <li class="breadcrumb-item"><a href="{{ route('admin-rute.index') }}">Rute Lomba</a></li>
                            <li class="breadcrumb-item active">Tambah Rute</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>
        <!-- end page title -->

        <div class="row">
            <div class="col-xl-8">
                <div class="card">
                    <div class="card-body">
                        <h4 class="card-title">Form Rute Lomba</h4>
                        <p class="card-subtitle mb-4">Unggah peta rute untuk ditampilkan di landing page.</p>

                        <form action="{{ route('admin-rute.store') }}" method="POST" enctype="multipart/form-data">
                            @csrf

                            <div class="form-group">
                                <label>Gambar Peta</label>
                                <div class="custom-file">
                                    <input type="file" id="peta" name="peta" accept=".jpg,.jpeg,.png,.webp"
                                           class="custom-file-input @error('peta') is-invalid @enderror">
                                    <label class="custom-file-label" id="peta-label" for="peta">Pilih file</label>
                                </div>
                                @error('peta')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                                <small class="text-muted">Format JPG, PNG, atau WEBP, maksimal 2 MB.</small>
                                <div><img id="peta-preview" class="rounded mt-2 d-none" style="max-width: 300px"></div>
                            </div>

                            <div class="form-group">
                                <label for="nama">Nama Rute</label>
                                <input type="text" id="nama" name="nama" value="{{ old('nama') }}" maxlength="150"
                                       class="form-control @error('nama') is-invalid @enderror"
                                       placeholder="Contoh: Rute 21K Half Marathon">
                                @error('nama')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="event_id">Event</label>
                                        <select id="event_id" name="event_id" class="form-control @error('event_id') is-invalid @enderror">
                                            <option value="">-- Pilih Event --</option>
                                            @foreach ($daftarEvent as $event)
                                                <option value="{{ $event->id }}" {{ old('event_id') == $event->id ? 'selected' : '' }}>
                                                    {{ strtoupper($event->title) }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('event_id')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="kategori_id">Kategori</label>
                                        <select id="kategori_id" name="kategori_id" class="form-control @error('kategori_id') is-invalid @enderror">
                                            <option value="">-- Semua Kategori --</option>
                                            @foreach ($daftarKategori as $k)
                                                <option value="{{ $k->id }}" data-event="{{ $k->event_id }}" {{ old('kategori_id') == $k->id ? 'selected' : '' }}>
                                                    {{ $k->nama }} ({{ $k->jarak_km }} K)
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('kategori_id')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                        <span class="help-block"><small>Kosongkan bila rute berlaku untuk semua kategori.</small></span>
                                    </div>
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="link_peta">Link Peta</label>
                                <input type="url" id="link_peta" name="link_peta" value="{{ old('link_peta') }}" maxlength="255"
                                       class="form-control @error('link_peta') is-invalid @enderror"
                                       placeholder="https://maps.app.goo.gl/...">
                                @error('link_peta')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <span class="help-block"><small>Opsional. Link Google Maps atau Strava.</small></span>
                            </div>

                            <div class="form-group">
                                <label for="deskripsi">Deskripsi</label>
                                <textarea id="deskripsi" name="deskripsi" rows="4" maxlength="1000"
                                          class="form-control @error('deskripsi') is-invalid @enderror"
                                          placeholder="Gambaran singkat rute, titik penting, dan kondisi jalan">{{ old('deskripsi') }}</textarea>
                                @error('deskripsi')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="urutan">Urutan Tampil</label>
                                        <input type="number" id="urutan" name="urutan" value="{{ old('urutan', 0) }}" min="0"
                                               class="form-control @error('urutan') is-invalid @enderror">
                                        @error('urutan')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                        <span class="help-block"><small>Angka kecil tampil lebih dulu.</small></span>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="status">Status</label>
                                        <select id="status" name="status" class="form-control @error('status') is-invalid @enderror">
                                            <option value="aktif" {{ old('status', 'aktif') === 'aktif' ? 'selected' : '' }}>Aktif</option>
                                            <option value="nonaktif" {{ old('status') === 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                                        </select>
                                        @error('status')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <button type="submit" class="btn btn-success waves-effect waves-light">Simpan</button>
                            <a href="{{ route('admin-rute.index') }}" class="btn btn-secondary waves-effect">Batal</a>
                        </form>

                    </div> <!-- end card-body-->
                </div> <!-- end card -->
            </div> <!-- end col -->
        </div>
        <!-- end row-->

    </div> <!-- container-fluid -->
</div>

<script>
    window.addEventListener('load', function () {
        // pratinjau gambar peta
        document.getElementById('peta').addEventListener('change', function () {
            const file = this.files[0];
            if (!file) return;
            document.getElementById('peta-label').textContent = file.name;
            const preview = document.getElementById('peta-preview');
            preview.src = URL.createObjectURL(file);
            preview.classList.remove('d-none');
        });

        // kategori disaring sesuai event
        const selEvent = document.getElementById('event_id');
        const selKategori = document.getElementById('kategori_id');

        function saringKategori() {
            Array.from(selKategori.options).forEach(function (o) {
                if (!o.value) return;
                const cocok = o.dataset.event === selEvent.value;
                o.hidden = !cocok;
                o.disabled = !cocok;
            });

            const terpilih = selKategori.options[selKategori.selectedIndex];
            if (terpilih && terpilih.value && terpilih.disabled) selKategori.value = '';
        }

        selEvent.addEventListener('change', saringKategori);
        saringKategori();
    });
</script>
@endsection