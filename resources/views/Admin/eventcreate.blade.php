@extends('Admin.layouts.app')

@section('title', 'Tambah Event')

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
                        <li class="breadcrumb-item"><a href="{{ route('admin-events.index') }}">Data Event</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Tambah Event</li>
                    </ol>
                </nav>
            </div>
        </div>
        <!--end breadcrumb-->

        <h6 class="mb-0 text-uppercase">Tambah Event</h6>
        <hr/>

        <div class="card">
            <div class="card-body">
                <form action="{{ route('admin-events.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="form-group mb-3">
                        <label class="font-weight-bold">BANNER</label>
                        <input type="file" class="form-control @error('banner') is-invalid @enderror"
                            name="banner" accept=".jpg,.jpeg,.png">

                        @error('banner')
                            <div class="alert alert-danger mt-2">{{ $message }}</div>
                        @enderror

                        <img id="banner-preview" class="rounded mt-2 d-none" style="max-width:300px;">
                    </div>

                    <div class="form-group mb-3">
                        <label class="font-weight-bold">NAMA EVENT</label>
                        <input type="text" class="form-control @error('title') is-invalid @enderror"
                            name="title" value="{{ old('title') }}" placeholder="Contoh: Semarang 10K Run">

                        @error('title')
                            <div class="alert alert-danger mt-2">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group mb-3">
                        <label class="font-weight-bold">DESKRIPSI</label>
                        <textarea class="form-control @error('description') is-invalid @enderror" rows="5"
                            name="description" placeholder="Masukkan Deskripsi Event">{{ old('description') }}</textarea>

                        @error('description')
                            <div class="alert alert-danger mt-2">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group mb-3">
                        <label class="font-weight-bold">LOKASI</label>
                        <input type="text" class="form-control @error('location') is-invalid @enderror"
                            name="location" value="{{ old('location') }}" placeholder="Contoh: Simpang Lima, Semarang">

                        @error('location')
                            <div class="alert alert-danger mt-2">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group mb-3">
                        <label class="font-weight-bold">KUOTA</label>
                        <input type="number" min="1" class="form-control @error('quota') is-invalid @enderror"
                            name="quota" value="{{ old('quota') }}" placeholder="Contoh: 500">

                        @error('quota')
                            <div class="alert alert-danger mt-2">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-row">
                        <div class="form-group col-md-6 mb-3">
                            <label class="font-weight-bold">TANGGAL MULAI</label>
                            <input type="date" class="form-control @error('start_date') is-invalid @enderror"
                                name="start_date" value="{{ old('start_date') }}">

                            @error('start_date')
                                <div class="alert alert-danger mt-2">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group col-md-6 mb-3">
                            <label class="font-weight-bold">TANGGAL SELESAI</label>
                            <input type="date" class="form-control @error('end_date') is-invalid @enderror"
                                name="end_date" value="{{ old('end_date') }}">

                            @error('end_date')
                                <div class="alert alert-danger mt-2">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="form-group mb-3">
                        <label class="font-weight-bold">STATUS</label>
                        <select name="status" class="form-control @error('status') is-invalid @enderror">
                            <option value="draft" @selected(old('status', 'draft') === 'draft')>Draft</option>
                            <option value="published" @selected(old('status') === 'published')>Dipublikasikan</option>
                            <option value="finished" @selected(old('status') === 'finished')>Selesai</option>
                        </select>

                        @error('status')
                            <div class="alert alert-danger mt-2">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group form-check mb-4">
                        <input type="checkbox" class="form-check-input" id="is_featured" name="is_featured" value="1"
                            @checked(old('is_featured'))>
                        <label class="form-check-label" for="is_featured">Tampilkan sebagai event unggulan</label>
                        <small class="d-block text-muted">Hanya satu event yang bisa unggulan; yang sebelumnya otomatis dilepas.</small>
                    </div>

                    <button type="submit" class="btn btn-primary">SIMPAN</button>
                    <button type="reset" class="btn btn-warning">RESET</button>
                    <a href="{{ route('admin-events.index') }}" class="btn btn-secondary">BATAL</a>
                </form>
            </div>
        </div>
    </main>
@endsection
