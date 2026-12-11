@extends('Admin.layouts.app')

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
                        <li class="breadcrumb-item"><a href="{{ route('admin-events.index') }}">Data Event</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Ubah Event</li>
                    </ol>
                </nav>
            </div>
        </div>
        <!--end breadcrumb-->

        <h6 class="mb-0 text-uppercase">Ubah Event</h6>
        <hr/>

        @php
            $tglMulai = $event->start_date ? \Carbon\Carbon::parse($event->start_date)->format('Y-m-d') : '';
            $tglSelesai = $event->end_date ? \Carbon\Carbon::parse($event->end_date)->format('Y-m-d') : '';
        @endphp

        <div class="card">
            <div class="card-body">
                <form action="{{ route('admin-events.update', $event->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="form-group mb-3">
                        <label class="font-weight-bold">BANNER</label>
                        @if ($event->banner)
                            <div class="mb-2">
                                <img src="{{ asset('storage/eventbanner/' . $event->banner) }}" class="rounded" style="max-width:240px;">
                            </div>
                        @endif
                        <input type="file" class="form-control @error('banner') is-invalid @enderror" name="banner">
                        <small class="text-muted">Kosongkan jika tidak ingin mengganti banner.</small>

                        @error('banner')
                            <div class="alert alert-danger mt-2">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group mb-3">
                        <label class="font-weight-bold">NAMA EVENT</label>
                        <input type="text" class="form-control @error('title') is-invalid @enderror"
                            name="title" value="{{ old('title', $event->title) }}" placeholder="Masukkan Nama Event">

                        @error('title')
                            <div class="alert alert-danger mt-2">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group mb-3">
                        <label class="font-weight-bold">DESKRIPSI</label>
                        <textarea class="form-control @error('description') is-invalid @enderror" rows="5"
                            name="description" placeholder="Masukkan Deskripsi Event">{{ old('description', $event->description) }}</textarea>

                        @error('description')
                            <div class="alert alert-danger mt-2">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group mb-3">
                        <label class="font-weight-bold">LOKASI</label>
                        <input type="text" class="form-control @error('location') is-invalid @enderror"
                            name="location" value="{{ old('location', $event->location) }}" placeholder="Masukkan Lokasi Event">

                        @error('location')
                            <div class="alert alert-danger mt-2">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group mb-3">
                        <label class="font-weight-bold">KUOTA</label>
                        <input type="number" min="1" class="form-control @error('quota') is-invalid @enderror"
                            name="quota" value="{{ old('quota', $event->quota) }}" placeholder="Masukkan Kuota Peserta">

                        @error('quota')
                            <div class="alert alert-danger mt-2">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-row">
                        <div class="form-group col-md-6 mb-3">
                            <label class="font-weight-bold">TANGGAL MULAI</label>
                            <input type="date" class="form-control @error('start_date') is-invalid @enderror"
                                name="start_date" value="{{ old('start_date', $tglMulai) }}">

                            @error('start_date')
                                <div class="alert alert-danger mt-2">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group col-md-6 mb-3">
                            <label class="font-weight-bold">TANGGAL SELESAI</label>
                            <input type="date" class="form-control @error('end_date') is-invalid @enderror"
                                name="end_date" value="{{ old('end_date', $tglSelesai) }}">

                            @error('end_date')
                                <div class="alert alert-danger mt-2">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="form-group mb-3">
                        <label class="font-weight-bold">STATUS</label>
                        <select name="status" class="form-control @error('status') is-invalid @enderror">
                            <option value="draft" @selected(old('status', $event->status) === 'draft')>Draft</option>
                            <option value="published" @selected(old('status', $event->status) === 'published')>Dipublikasikan</option>
                            <option value="finished" @selected(old('status', $event->status) === 'finished')>Selesai</option>
                        </select>

                        @error('status')
                            <div class="alert alert-danger mt-2">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group form-check mb-4">
                        <input type="checkbox" class="form-check-input" id="is_featured" name="is_featured" value="1"
                            @checked(old('is_featured', $event->is_featured))>
                        <label class="form-check-label" for="is_featured">Tampilkan sebagai event unggulan</label>
                    </div>

                    <button type="submit" class="btn btn-primary">SIMPAN</button>
                    <a href="{{ route('admin-events.index') }}" class="btn btn-secondary">BATAL</a>
                </form>
            </div>
        </div>
    </main>
@endsection