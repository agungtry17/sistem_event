@extends('Admin.layouts.app')

@section('title', 'Ubah Berita')

@section('content')
<div class="page-content">
    <div class="container-fluid">

        <!-- start page title -->
        <div class="row">
            <div class="col-12">
                <div class="page-title-box d-flex align-items-center justify-content-between">
                    <h4 class="mb-0 font-size-18">Ubah Berita</h4>

                    <div class="page-title-right">
                        <ol class="breadcrumb m-0">
                            <li class="breadcrumb-item"><a href="{{ route('admin-berita.index') }}">Berita</a></li>
                            <li class="breadcrumb-item active">Ubah Berita</li>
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
                        <h4 class="card-title">Form Berita</h4>
                        <p class="card-subtitle mb-4">Perbarui berita. Gambar hanya diganti jika Anda memilih file baru.</p>

                        <form action="{{ route('admin-berita.update', $berita->id) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')

                            <div class="form-group">
                                <label>Gambar Sampul</label>
                                <div class="custom-file">
                                    <input type="file" id="gambar" name="gambar" accept=".jpg,.jpeg,.png,.webp"
                                           class="custom-file-input @error('gambar') is-invalid @enderror">
                                    <label class="custom-file-label" id="gambar-label" for="gambar">Pilih file baru (opsional)</label>
                                </div>
                                @error('gambar')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                                <small class="text-muted">Format JPG, PNG, atau WEBP, maksimal 2 MB.</small>
                                <div>
                                    <img id="gambar-preview" src="{{ asset('storage/berita/' . $berita->gambar) }}"
                                         class="rounded mt-2" style="max-width: 300px">
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="judul">Judul</label>
                                <input type="text" id="judul" name="judul" value="{{ old('judul', $berita->judul) }}"
                                       class="form-control @error('judul') is-invalid @enderror">
                                @error('judul')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <span class="help-block"><small>Alamat berita (/{{ $berita->slug }}) tidak ikut berubah.</small></span>
                            </div>

                            <div class="form-group">
                                <label for="event_id">Event</label>
                                <select id="event_id" name="event_id" class="form-control @error('event_id') is-invalid @enderror">
                                    <option value="">-- Umum (tanpa event) --</option>
                                    @foreach ($daftarEvent as $event)
                                        <option value="{{ $event->id }}" {{ old('event_id', $berita->event_id) == $event->id ? 'selected' : '' }}>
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
                                            @foreach (\App\Models\Berita::JENIS as $nilai => $label)
                                                <option value="{{ $nilai }}" {{ old('jenis', $berita->jenis) === $nilai ? 'selected' : '' }}>{{ $label }}</option>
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
                                            <option value="draft" {{ old('status', $berita->status) === 'draft' ? 'selected' : '' }}>Draft</option>
                                            <option value="terbit" {{ old('status', $berita->status) === 'terbit' ? 'selected' : '' }}>Terbit</option>
                                        </select>
                                        @error('status')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="ringkasan">Ringkasan</label>
                                <textarea id="ringkasan" name="ringkasan" rows="2" maxlength="300"
                                          class="form-control @error('ringkasan') is-invalid @enderror">{{ old('ringkasan', $berita->ringkasan) }}</textarea>
                                @error('ringkasan')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <span class="help-block"><small>Maksimal 300 karakter.</small></span>
                            </div>

                            <div class="form-group">
                                <label for="isi">Isi Berita</label>
                                <textarea id="isi" name="isi" rows="10"
                                          class="form-control @error('isi') is-invalid @enderror">{{ old('isi', $berita->isi) }}</textarea>
                                @error('isi')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group mb-3">
                                <label for="terbit_at">Tanggal Terbit</label>
                                <input type="datetime-local" id="terbit_at" name="terbit_at"
                                       value="{{ old('terbit_at', $berita->terbit_at?->format('Y-m-d\TH:i')) }}"
                                       class="form-control @error('terbit_at') is-invalid @enderror">
                                @error('terbit_at')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <span class="help-block"><small>Kosongkan untuk terbit sekarang (jika status Terbit). Isi tanggal masa depan untuk menjadwalkan.</small></span>
                            </div>

                            <button type="submit" class="btn btn-success waves-effect waves-light">Simpan</button>
                            <a href="{{ route('admin-berita.index') }}" class="btn btn-secondary waves-effect">Batal</a>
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
        document.getElementById('gambar').addEventListener('change', function () {
            const file = this.files[0];
            if (!file) return;
            document.getElementById('gambar-label').textContent = file.name;
            document.getElementById('gambar-preview').src = URL.createObjectURL(file);
        });
    });
</script>
@endsection