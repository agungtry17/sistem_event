@extends('admin.layouts.app')

@section('title', 'Tambah Event')

@section('content')
<div class="page-content">
    <div class="container-fluid">

        <!-- start page title -->
        <div class="row">
            <div class="col-12">
                <div class="page-title-box d-flex align-items-center justify-content-between">
                    <h4 class="mb-0 font-size-18">Tambah Event</h4>

                    <div class="page-title-right">
                        <ol class="breadcrumb m-0">
                            <li class="breadcrumb-item"><a href="{{ route('admin-events.index') }}">Event</a></li>
                            <li class="breadcrumb-item active">Tambah Event</li>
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
                        <h4 class="card-title">Form Event</h4>
                        <p class="card-subtitle mb-4">Isi data event lari dengan lengkap.</p>

                        <form action="{{ route('admin-events.store') }}" method="POST" enctype="multipart/form-data">
                            @csrf

                            <div class="form-group">
                                <label>Banner</label>
                                <div class="custom-file">
                                    <label class="custom-file-label" for="banner">Pilih file</label>
                                    <input type="file" class="custom-file-input @error('banner') is-invalid @enderror"
                                           name="banner" accept=".jpg,.jpeg,.png">
                                </div>
                                @error('banner')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                                <img id="banner-preview" class="rounded mt-2 d-none" style="max-width: 300px">
                            </div>

                            <div class="form-group">
                                <label for="title">Nama Event</label>
                                <input type="text" id="title" name="title" value="{{ old('title') }}"
                                       class="form-control @error('title') is-invalid @enderror"
                                       placeholder="Contoh: Semarang 10K Run">
                                @error('title')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="description">Deskripsi</label>
                                <textarea id="description" name="description" rows="4"
                                          class="form-control @error('description') is-invalid @enderror"
                                          placeholder="Deskripsi event">{{ old('description') }}</textarea>
                                @error('description')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="location">Lokasi</label>
                                <input type="text" id="location" name="location" value="{{ old('location') }}"
                                       class="form-control @error('location') is-invalid @enderror"
                                       placeholder="Contoh: Simpang Lima, Semarang">
                                @error('location')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="quota">Kuota Peserta</label>
                                <input type="number" name="quota" id="quota" min="1"
                                    class="form-control @error('quota') is-invalid @enderror"
                                    value="{{ old('quota') }}" placeholder="Contoh: 500">
                                @error('quota')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="start_date">Tanggal Mulai</label>
                                        <input type="date" id="start_date" name="start_date" value="{{ old('start_date') }}"
                                               class="form-control @error('start_date') is-invalid @enderror">
                                        @error('start_date')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="end_date">Tanggal Selesai</label>
                                        <input type="date" id="end_date" name="end_date" value="{{ old('end_date') }}"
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
                                    <option value="draft" {{ old('status', 'draft') === 'draft' ? 'selected' : '' }}>Draft</option>
                                    <option value="published" {{ old('status') === 'published' ? 'selected' : '' }}>Published</option>
                                    <option value="finished" {{ old('status') === 'finished' ? 'selected' : '' }}>Selesai</option>
                                </select>
                                @error('status')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group mb-3">
                                <div class="custom-control custom-checkbox">
                                    <input type="checkbox" class="custom-control-input" id="is_featured"
                                           name="is_featured" value="1" {{ old('is_featured') ? 'checked' : '' }}>
                                    <label class="custom-control-label" for="is_featured">Jadikan event unggulan</label>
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

    </div> <!-- container-fluid -->
</div>
@endsection
