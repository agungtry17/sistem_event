@extends('admin.layouts.app')

@section('title', 'Ubah Event')

@section('content')
<main class="page-content">
        <!--breadcrumb-->
        <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
            <div class="breadcrumb-title pr-3">Event</div>
            <div class="pl-3">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0 p-0 bg-transparent">
                        <li class="breadcrumb-item">
                            <a href="{{ route('admin-dashboard') }}"><i class="mdi mdi-home-outline"></i></a>
                        </li>
                        <li class="breadcrumb-item"><a href="{{ route('admin-kategori.index') }}">Kategori Lomba</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Ubah Kategori</li>
                    </ol>
                </nav>
            </div>
        </div>
        <!--end breadcrumb-->

        <h6 class="mb-0 text-uppercase">Ubah Kategori Lomba</h6>
        <hr/>
        <!-- end page title -->

        @php
            $tglMulai = $event->start_date ? \Carbon\Carbon::parse($event->start_date)->format('Y-m-d') : '';
            $tglSelesai = $event->end_date ? \Carbon\Carbon::parse($event->end_date)->format('Y-m-d') : '';
        @endphp

        <div class="row">
            <div class="col-xl-8">
                <div class="card">
                    <div class="card-body">

                        <form action="{{ route('admin-events.update', $event->id) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')

                            <div class="form-group">
                                <label for="banner">Banner</label>
                                @if ($event->banner)
                                    <div class="mb-2">
                                        <img id="banner-lama" src="{{ asset('storage/eventbanner/' . $event->banner) }}" class="rounded" style="max-width:240px;" alt="Banner saat ini">
                                    </div>
                                @endif
                                <input type="file" id="banner" name="banner" accept=".jpg,.jpeg,.png"
                                       class="form-control @error('banner') is-invalid @enderror">
                                <span class="help-block"><small>Kosongkan jika tidak ingin mengganti banner.</small></span>
                                @error('banner')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <img id="banner-preview" class="rounded mt-2 d-none" style="max-width:240px;" alt="Pratinjau banner baru">
                            </div>

                            <div class="form-group">
                                <label for="title">Nama Event</label>
                                <input type="text" id="title" name="title" value="{{ old('title', $event->title) }}"
                                       class="form-control @error('title') is-invalid @enderror"
                                       placeholder="Masukkan nama event">
                                @error('title')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="description">Deskripsi</label>
                                <textarea id="description" name="description" rows="4"
                                          class="form-control @error('description') is-invalid @enderror"
                                          placeholder="Masukkan deskripsi event">{{ old('description', $event->description) }}</textarea>
                                @error('description')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="location">Lokasi</label>
                                        <input type="text" id="location" name="location" value="{{ old('location', $event->location) }}"
                                               class="form-control @error('location') is-invalid @enderror"
                                               placeholder="Masukkan lokasi event">
                                        @error('location')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="quota">Kuota Peserta</label>
                                        <input type="number" min="1" id="quota" name="quota" value="{{ old('quota', $event->quota) }}"
                                               class="form-control @error('quota') is-invalid @enderror"
                                               placeholder="Contoh: 500">
                                        @error('quota')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="start_date">Tanggal Mulai</label>
                                        <input type="date" id="start_date" name="start_date" value="{{ old('start_date', $tglMulai) }}"
                                               class="form-control @error('start_date') is-invalid @enderror">
                                        @error('start_date')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="end_date">Tanggal Selesai</label>
                                        <input type="date" id="end_date" name="end_date" value="{{ old('end_date', $tglSelesai) }}"
                                               class="form-control @error('end_date') is-invalid @enderror">
                                        @error('end_date')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="status">Status</label>
                                <select id="status" name="status" class="form-control @error('status') is-invalid @enderror">
                                    <option value="draft" {{ old('status', $event->status) === 'draft' ? 'selected' : '' }}>Draft</option>
                                    <option value="published" {{ old('status', $event->status) === 'published' ? 'selected' : '' }}>Dipublikasikan</option>
                                    <option value="finished" {{ old('status', $event->status) === 'finished' ? 'selected' : '' }}>Selesai</option>
                                </select>
                                @error('status')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group mb-3">
                                <div class="custom-control custom-checkbox">
                                    <input type="checkbox" class="custom-control-input" id="is_featured" name="is_featured" value="1"
                                           {{ old('is_featured', $event->is_featured) ? 'checked' : '' }}>
                                    <label class="custom-control-label" for="is_featured">Tampilkan sebagai event unggulan</label>
                                </div>
                                <span class="help-block"><small>Hanya satu event yang bisa unggulan; yang sebelumnya otomatis dilepas.</small></span>
                            </div>

                            <button type="submit" class="btn btn-success waves-effect waves-light">Simpan</button>
                            <a href="{{ route('admin-events.index') }}" class="btn btn-secondary waves-effect">Batal</a>
                        </form>

                    </div> <!-- end card-body-->
                </div> <!-- end card -->
            </div> <!-- end col -->
        </div>
        <!-- end row-->

    </> <!-- container-fluid -->
<main>

<script>
    window.addEventListener('load', function () {
        var input = document.getElementById('banner');
        var preview = document.getElementById('banner-preview');

        input.addEventListener('change', function () {
            if (input.files && input.files[0]) {
                preview.src = URL.createObjectURL(input.files[0]);
                preview.classList.remove('d-none');
            } else {
                preview.classList.add('d-none');
            }
        });
    });
</script>
@endsection