@extends('Admin.layouts.app')

@section('title', 'Ubah Pacer / Ambassador')

@section('content')
    <main class="page-content">
        <!--breadcrumb-->
        <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
            <div class="breadcrumb-title pr-3">Konten</div>
            <div class="pl-3">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0 p-0 bg-transparent">
                        <li class="breadcrumb-item">
                            <a href="{{ route('admin-dashboard') }}"><i class="mdi mdi-home-outline"></i></a>
                        </li>
                        <li class="breadcrumb-item"><a href="{{ route('admin-ambassador.index') }}">Pacer / Ambassador</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Ubah Pacer / Ambassador</li>
                    </ol>
                </nav>
            </div>
        </div>
        <!--end breadcrumb-->

        <h6 class="mb-0 text-uppercase">Ubah Pacer / Ambassador</h6>
        <hr/>

        @php
            $targetWaktu = $ambassador->target_waktu ? substr($ambassador->target_waktu, 0, 5) : '';
        @endphp

        <div class="card">
            <div class="card-body">
                <form action="{{ route('admin-ambassador.update', $ambassador->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="form-group mb-3">
                        <label class="font-weight-bold">FOTO</label>
                        <div class="mb-2">
                            <img id="foto-preview" class="rounded {{ $ambassador->foto ? '' : 'd-none' }}"
                                @if ($ambassador->foto) src="{{ asset('storage/ambassador/' . $ambassador->foto) }}" @endif
                                style="max-width:240px;" alt="Foto">
                        </div>
                        <input type="file" id="foto" class="form-control @error('foto') is-invalid @enderror"
                            name="foto" accept=".jpg,.jpeg,.png,.webp">
                        <small class="text-muted">Kosongkan jika tidak ingin mengganti foto. JPG, PNG, atau WEBP, maksimal 2 MB.</small>

                        @error('foto')
                            <div class="alert alert-danger mt-2">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group mb-3">
                        <label class="font-weight-bold">NAMA</label>
                        <input type="text" class="form-control @error('nama') is-invalid @enderror" maxlength="100"
                            name="nama" value="{{ old('nama', $ambassador->nama) }}" placeholder="Masukkan Nama">

                        @error('nama')
                            <div class="alert alert-danger mt-2">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group mb-3">
                        <label class="font-weight-bold">EVENT</label>
                        <select id="event_id" name="event_id" class="form-control @error('event_id') is-invalid @enderror">
                            <option value="">-- Pilih Event --</option>
                            @foreach ($daftarEvent as $event)
                                <option value="{{ $event->id }}" @selected(old('event_id', $ambassador->event_id) == $event->id)>
                                    {{ strtoupper($event->title) }}
                                </option>
                            @endforeach
                        </select>

                        @error('event_id')
                            <div class="alert alert-danger mt-2">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-row">
                        <div class="form-group col-md-6 mb-3">
                            <label class="font-weight-bold">JENIS</label>
                            <select id="jenis" name="jenis" class="form-control @error('jenis') is-invalid @enderror">
                                @foreach (\App\Models\Ambassador::JENIS as $nilai => $label)
                                    <option value="{{ $nilai }}" @selected(old('jenis', $ambassador->jenis) === $nilai)>{{ $label }}</option>
                                @endforeach
                            </select>

                            @error('jenis')
                                <div class="alert alert-danger mt-2">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group col-md-6 mb-3">
                            <label class="font-weight-bold">STATUS</label>
                            <select name="status" class="form-control @error('status') is-invalid @enderror">
                                <option value="aktif" @selected(old('status', $ambassador->status) === 'aktif')>Aktif</option>
                                <option value="nonaktif" @selected(old('status', $ambassador->status) === 'nonaktif')>Nonaktif</option>
                            </select>

                            @error('status')
                                <div class="alert alert-danger mt-2">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="form-row" id="blok-pacer">
                        <div class="form-group col-md-6 mb-3">
                            <label class="font-weight-bold">KATEGORI</label>
                            <select id="kategori_id" name="kategori_id" class="form-control @error('kategori_id') is-invalid @enderror">
                                <option value="">-- Pilih Kategori --</option>
                                @foreach ($daftarKategori as $k)
                                    <option value="{{ $k->id }}" data-event="{{ $k->event_id }}" @selected(old('kategori_id', $ambassador->kategori_id) == $k->id)>
                                        {{ $k->nama }} ({{ $k->jarak_km }} K)
                                    </option>
                                @endforeach
                            </select>

                            @error('kategori_id')
                                <div class="alert alert-danger mt-2">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group col-md-6 mb-3">
                            <label class="font-weight-bold">TARGET WAKTU FINISH</label>
                            <input type="time" class="form-control @error('target_waktu') is-invalid @enderror"
                                name="target_waktu" value="{{ old('target_waktu', $targetWaktu) }}">
                            <small class="text-muted">Format jam:menit, mis. 01:00 untuk 1 jam.</small>

                            @error('target_waktu')
                                <div class="alert alert-danger mt-2">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group col-md-6 mb-3">
                            <label class="font-weight-bold">INSTAGRAM</label>
                            <input type="text" class="form-control @error('instagram') is-invalid @enderror"
                                name="instagram" value="{{ old('instagram', $ambassador->instagram) }}" placeholder="akun_instagram">
                            <small class="text-muted">Boleh dengan atau tanpa @.</small>

                            @error('instagram')
                                <div class="alert alert-danger mt-2">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group col-md-6 mb-3">
                            <label class="font-weight-bold">URUTAN TAMPIL</label>
                            <input type="number" min="0" class="form-control @error('urutan') is-invalid @enderror"
                                name="urutan" value="{{ old('urutan', $ambassador->urutan) }}">
                            <small class="text-muted">Angka kecil tampil lebih dulu.</small>

                            @error('urutan')
                                <div class="alert alert-danger mt-2">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="form-group mb-4">
                        <label class="font-weight-bold">BIO</label>
                        <textarea class="form-control @error('bio') is-invalid @enderror" rows="5" maxlength="1000"
                            name="bio" placeholder="Masukkan Bio">{{ old('bio', $ambassador->bio) }}</textarea>

                        @error('bio')
                            <div class="alert alert-danger mt-2">{{ $message }}</div>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-primary">SIMPAN</button>
                    <a href="{{ route('admin-ambassador.index') }}" class="btn btn-secondary">BATAL</a>
                </form>
            </div>
        </div>
    </main>

    <script>
        window.addEventListener('load', function () {
            document.getElementById('foto').addEventListener('change', function () {
                const file = this.files[0];
                if (!file) return;
                const preview = document.getElementById('foto-preview');
                preview.src = URL.createObjectURL(file);
                preview.classList.remove('d-none');
            });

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