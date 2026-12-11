@extends('Admin.layouts.app')

@section('title', 'Info Umum')

@section('content')
<div class="page-content">
    <div class="container-fluid">

        <!-- start page title -->
        <div class="row">
            <div class="col-12">
                <div class="page-title-box d-flex align-items-center justify-content-between">
                    <h4 class="mb-0 font-size-18">Info Umum</h4>

                    <div class="page-title-right">
                        <ol class="breadcrumb m-0">
                            <li class="breadcrumb-item">Pengaturan</li>
                            <li class="breadcrumb-item active">Info Umum</li>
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
                        <h4 class="card-title">Pengaturan Info Umum</h4>
                        <p class="card-subtitle mb-4">Data ini dipakai di landing page dan bagian footer.</p>

                        <form action="{{ route('admin-pengaturan.update') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')

                            <h6 class="text-uppercase mb-3">Identitas Situs</h6>

                            <div class="form-group">
                                <label for="nama_situs">Nama Situs</label>
                                <input type="text" id="nama_situs" name="nama_situs" value="{{ old('nama_situs', $pengaturan->nama_situs) }}" maxlength="100"
                                       class="form-control @error('nama_situs') is-invalid @enderror">
                                @error('nama_situs')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="tagline">Tagline</label>
                                <input type="text" id="tagline" name="tagline" value="{{ old('tagline', $pengaturan->tagline) }}" maxlength="150"
                                       class="form-control @error('tagline') is-invalid @enderror"
                                       placeholder="Contoh: Lari Bersama, Sehat Bersama">
                                @error('tagline')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="deskripsi">Deskripsi Singkat</label>
                                <textarea id="deskripsi" name="deskripsi" rows="3" maxlength="500"
                                          class="form-control @error('deskripsi') is-invalid @enderror"
                                          placeholder="Tentang penyelenggara atau event">{{ old('deskripsi', $pengaturan->deskripsi) }}</textarea>
                                @error('deskripsi')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <span class="help-block"><small>Maksimal 500 karakter.</small></span>
                            </div>

                            <div class="form-group">
                                <label>Logo</label>
                                <div class="custom-file">
                                    <input type="file" id="logo" name="logo" accept=".jpg,.jpeg,.png,.webp"
                                           class="custom-file-input @error('logo') is-invalid @enderror">
                                    <label class="custom-file-label" id="logo-label" for="logo">{{ $pengaturan->logo ?? 'Pilih file' }}</label>
                                </div>
                                @error('logo')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                                <small class="text-muted">Format JPG, PNG, atau WEBP, maksimal 2 MB. Kosongkan jika logo tidak diganti.</small>
                                <div>
                                    <img id="logo-preview" class="rounded mt-2 {{ $pengaturan->logo ? '' : 'd-none' }}" style="max-width: 200px"
                                         src="{{ $pengaturan->logo ? asset('storage/pengaturan/' . $pengaturan->logo) : '' }}">
                                </div>
                                @if ($pengaturan->logo)
                                    <div class="custom-control custom-checkbox mt-2">
                                        <input type="checkbox" class="custom-control-input" id="hapus_logo" name="hapus_logo" value="1">
                                        <label class="custom-control-label" for="hapus_logo">Hapus logo saat ini</label>
                                    </div>
                                @endif
                            </div>

                            <hr>
                            <h6 class="text-uppercase mb-3">Kontak</h6>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="email">Email</label>
                                        <input type="email" id="email" name="email" value="{{ old('email', $pengaturan->email) }}" maxlength="100"
                                               class="form-control @error('email') is-invalid @enderror"
                                               placeholder="panitia@contoh.com">
                                        @error('email')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="telepon">Telepon</label>
                                        <input type="text" id="telepon" name="telepon" value="{{ old('telepon', $pengaturan->telepon) }}" maxlength="20"
                                               class="form-control @error('telepon') is-invalid @enderror"
                                               placeholder="024 1234567">
                                        @error('telepon')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="whatsapp">WhatsApp</label>
                                <input type="text" id="whatsapp" name="whatsapp" value="{{ old('whatsapp', $pengaturan->whatsapp) }}" maxlength="20"
                                       class="form-control @error('whatsapp') is-invalid @enderror"
                                       placeholder="6281234567890">
                                @error('whatsapp')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <span class="help-block"><small>Gunakan format internasional tanpa tanda +, mis. 6281234567890.</small></span>
                            </div>

                            <div class="form-group">
                                <label for="alamat">Alamat</label>
                                <input type="text" id="alamat" name="alamat" value="{{ old('alamat', $pengaturan->alamat) }}" maxlength="255"
                                       class="form-control @error('alamat') is-invalid @enderror"
                                       placeholder="Alamat sekretariat">
                                @error('alamat')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <hr>
                            <h6 class="text-uppercase mb-3">Media Sosial</h6>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="instagram">Instagram</label>
                                        <input type="text" id="instagram" name="instagram" value="{{ old('instagram', $pengaturan->instagram) }}" maxlength="31"
                                               class="form-control @error('instagram') is-invalid @enderror"
                                               placeholder="akun_instagram">
                                        @error('instagram')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                        <span class="help-block"><small>Boleh dengan atau tanpa @.</small></span>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="tiktok">TikTok</label>
                                        <input type="text" id="tiktok" name="tiktok" value="{{ old('tiktok', $pengaturan->tiktok) }}" maxlength="25"
                                               class="form-control @error('tiktok') is-invalid @enderror"
                                               placeholder="akun_tiktok">
                                        @error('tiktok')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="facebook">Facebook</label>
                                <input type="url" id="facebook" name="facebook" value="{{ old('facebook', $pengaturan->facebook) }}" maxlength="255"
                                       class="form-control @error('facebook') is-invalid @enderror"
                                       placeholder="https://facebook.com/namahalaman">
                                @error('facebook')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group mb-3">
                                <label for="youtube">YouTube</label>
                                <input type="url" id="youtube" name="youtube" value="{{ old('youtube', $pengaturan->youtube) }}" maxlength="255"
                                       class="form-control @error('youtube') is-invalid @enderror"
                                       placeholder="https://youtube.com/@namakanal">
                                @error('youtube')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <button type="submit" class="btn btn-success waves-effect waves-light">Simpan Pengaturan</button>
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
        // pratinjau logo
        document.getElementById('logo').addEventListener('change', function () {
            const file = this.files[0];
            if (!file) return;
            document.getElementById('logo-label').textContent = file.name;
            const preview = document.getElementById('logo-preview');
            preview.src = URL.createObjectURL(file);
            preview.classList.remove('d-none');
        });

        // notifikasi dari session
        @if (session('success'))
            Swal.fire({
                icon: "success",
                title: "BERHASIL",
                text: "{{ session('success') }}",
                showConfirmButton: false,
                timer: 2000,
            });
        @endif
    });
</script>
@endsection