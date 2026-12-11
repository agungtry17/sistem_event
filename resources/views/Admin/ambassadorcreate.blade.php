@extends('Admin.layouts.app')

@section('title', 'Tambah Pacer / Ambassador')

@section('content')
<div class="page-content">
    <div class="container-fluid">

        <!-- start page title -->
        <div class="row">
            <div class="col-12">
                <div class="page-title-box d-flex align-items-center justify-content-between">
                    <h4 class="mb-0 font-size-18">Tambah Pacer / Ambassador</h4>

                    <div class="page-title-right">
                        <ol class="breadcrumb m-0">
                            <li class="breadcrumb-item"><a href="{{ route('admin-ambassador.index') }}">Pacer / Ambassador</a></li>
                            <li class="breadcrumb-item active">Tambah Pacer / Ambassador</li>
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
                        <h4 class="card-title">Form Pacer / Ambassador</h4>
                        <p class="card-subtitle mb-4">Data yang tampil di landing page. Kategori dan target waktu hanya diisi untuk Pacer.</p>

                        <form action="{{ route('admin-ambassador.store') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')

                            <div class="form-group">
                                <label>Foto</label>
                                <div class="custom-file">
                                    <input type="file" id="foto" name="foto" accept=".jpg,.jpeg,.png,.webp"
                                           class="custom-file-input @error('foto') is-invalid @enderror">
                                    <label class="custom-file-label" id="foto-label" for="foto">{{ $ambassador->foto }}</label>
                                </div>
                                @error('foto')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                                <small class="text-muted">Kosongkan jika foto tidak diganti. Format JPG, PNG, atau WEBP, maksimal 2 MB.</small>
                                <div><img id="foto-preview" src="{{ asset('storage/ambassador/' . $ambassador->foto) }}" class="rounded mt-2" style="max-width: 300px"></div>
                            </div>

                            <div class="form-group">
                                <label for="nama">Nama</label>
                                <input type="text" id="nama" name="nama" value="{{ old('nama') }}" maxlength="100"
                                       class="form-control @error('nama') is-invalid @enderror"
                                       placeholder="Contoh: Budi Santoso">
                                @error('nama')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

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

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="jenis">Jenis</label>
                                        <select id="jenis" name="jenis" class="form-control @error('jenis') is-invalid @enderror">
                                            @foreach (\App\Models\Ambassador::JENIS as $nilai => $label)
                                                <option value="{{ $nilai }}" {{ old('jenis', 'pacer') === $nilai ? 'selected' : '' }}>{{ $label }}</option>
                                            @endforeach
                                        </select>
                                        @error('jenis')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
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

                            <div class="row" id="blok-pacer">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="kategori_id">Kategori</label>
                                        <select id="kategori_id" name="kategori_id" class="form-control @error('kategori_id') is-invalid @enderror">
                                            <option value="">-- Pilih Kategori --</option>
                                            @foreach ($daftarKategori as $k)
                                                <option value="{{ $k->id }}" data-event="{{ $k->event_id }}" {{ old('kategori_id') == $k->id ? 'selected' : '' }}>
                                                    {{ $k->nama }} ({{ $k->jarak_km }} K)
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('kategori_id')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="target_waktu">Target Waktu Finish</label>
                                        <input type="time" id="target_waktu" name="target_waktu" value="{{ old('target_waktu') }}"
                                               class="form-control @error('target_waktu') is-invalid @enderror">
                                        @error('target_waktu')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                        <span class="help-block"><small>Format jam:menit, mis. 01:00 untuk 1 jam.</small></span>
                                    </div>
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="bio">Bio</label>
                                <textarea id="bio" name="bio" rows="3" maxlength="1000"
                                          class="form-control @error('bio') is-invalid @enderror"
                                          placeholder="Profil singkat yang tampil di landing page">{{ old('bio') }}</textarea>
                                @error('bio')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="instagram">Instagram</label>
                                        <input type="text" id="instagram" name="instagram" value="{{ old('instagram') }}" maxlength="31"
                                               class="form-control @error('instagram') is-invalid @enderror"
                                               placeholder="akun_instagram">
                                        @error('instagram')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                        <span class="help-block"><small>Boleh diketik dengan atau tanpa @.</small></span>
                                    </div>
                                </div>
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
                            </div>

                            <button type="submit" class="btn btn-success waves-effect waves-light">Simpan</button>
                            <a href="{{ route('admin-ambassador.index') }}" class="btn btn-secondary waves-effect">Batal</a>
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
        // pratinjau foto
        document.getElementById('foto').addEventListener('change', function () {
            const file = this.files[0];
            if (!file) return;
            document.getElementById('foto-label').textContent = file.name;
            const preview = document.getElementById('foto-preview');
            preview.src = URL.createObjectURL(file);
            preview.classList.remove('d-none');
        });

        // blok kategori + target waktu hanya untuk pacer, kategori disaring sesuai event
        const selEvent = document.getElementById('event_id');
        const selJenis = document.getElementById('jenis');
        const selKategori = document.getElementById('kategori_id');
        const blokPacer = document.getElementById('blok-pacer');

        function aturForm() {
            blokPacer.style.display = selJenis.value === 'pacer' ? '' : 'none';

            Array.from(selKategori.options).forEach(function (o) {
                if (!o.value) return;
                const cocok = o.dataset.event === selEvent.value;
                o.hidden = !cocok;
                o.disabled = !cocok;
            });

            const terpilih = selKategori.options[selKategori.selectedIndex];
            if (terpilih && terpilih.value && terpilih.disabled) selKategori.value = '';
        }

        selEvent.addEventListener('change', aturForm);
        selJenis.addEventListener('change', aturForm);
        aturForm();
    });
</script>
@endsection