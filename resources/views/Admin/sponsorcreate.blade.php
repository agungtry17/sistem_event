@extends('Admin.layouts.app')

@section('title', 'Tambah Sponsor')

@section('content')
<div class="page-content">
    <div class="container-fluid">

        <!-- start page title -->
        <div class="row">
            <div class="col-12">
                <div class="page-title-box d-flex align-items-center justify-content-between">
                    <h4 class="mb-0 font-size-18">Tambah Sponsor</h4>

                    <div class="page-title-right">
                        <ol class="breadcrumb m-0">
                            <li class="breadcrumb-item"><a href="{{ route('admin-sponsor.index') }}">Sponsor</a></li>
                            <li class="breadcrumb-item active">Tambah Sponsor</li>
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
                        <h4 class="card-title">Form Sponsor</h4>
                        <p class="card-subtitle mb-4">Isi data sponsor atau mitra event dengan lengkap.</p>

                        <form action="{{ route('admin-sponsor.store') }}" method="POST" enctype="multipart/form-data">
                            @csrf

                            <div class="form-group">
                                <label>Logo</label>
                                <div class="custom-file">
                                    <input type="file" id="logo" name="logo" accept=".jpg,.jpeg,.png,.webp"
                                           class="custom-file-input @error('logo') is-invalid @enderror">
                                    <label class="custom-file-label" id="logo-label" for="logo">Pilih file</label>
                                </div>
                                @error('logo')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                                <small class="text-muted">Format JPG, PNG, atau WEBP, maksimal 2 MB. Latar transparan (PNG) paling bagus.</small>
                                <div><img id="logo-preview" class="rounded mt-2 d-none" style="max-width: 200px"></div>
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

                            <div class="form-group">
                                <label for="nama">Nama Sponsor</label>
                                <input type="text" id="nama" name="nama" value="{{ old('nama') }}"
                                       class="form-control @error('nama') is-invalid @enderror"
                                       placeholder="Contoh: PT Maju Jaya">
                                @error('nama')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="tingkat">Tingkat Sponsor</label>
                                        <select id="tingkat" name="tingkat" class="form-control @error('tingkat') is-invalid @enderror">
                                            @foreach (\App\Models\Sponsor::TINGKAT as $nilai => $label)
                                                <option value="{{ $nilai }}" {{ old('tingkat', 'pendukung') === $nilai ? 'selected' : '' }}>{{ $label }}</option>
                                            @endforeach
                                        </select>
                                        @error('tingkat')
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

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="website">Website</label>
                                        <input type="url" id="website" name="website" value="{{ old('website') }}"
                                               class="form-control @error('website') is-invalid @enderror"
                                               placeholder="https://contoh.com">
                                        @error('website')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="urutan">Urutan Tampil</label>
                                        <input type="number" min="0" id="urutan" name="urutan" value="{{ old('urutan', 0) }}"
                                               class="form-control @error('urutan') is-invalid @enderror">
                                        @error('urutan')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                        <span class="help-block"><small>Angka kecil tampil lebih dulu.</small></span>
                                    </div>
                                </div>
                            </div>

                            <button type="submit" class="btn btn-success waves-effect waves-light">Simpan</button>
                            <a href="{{ route('admin-sponsor.index') }}" class="btn btn-secondary waves-effect">Batal</a>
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
        document.getElementById('logo').addEventListener('change', function () {
            const file = this.files[0];
            if (!file) return;
            document.getElementById('logo-label').textContent = file.name;
            const preview = document.getElementById('logo-preview');
            preview.src = URL.createObjectURL(file);
            preview.classList.remove('d-none');
        });
    });
</script>
@endsection