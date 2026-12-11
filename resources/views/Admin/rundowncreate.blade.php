@extends('Admin.layouts.app')

@section('title', 'Tambah Rundown')

@section('content')
<div class="page-content">
    <div class="container-fluid">

        <!-- start page title -->
        <div class="row">
            <div class="col-12">
                <div class="page-title-box d-flex align-items-center justify-content-between">
                    <h4 class="mb-0 font-size-18">Tambah Rundown</h4>

                    <div class="page-title-right">
                        <ol class="breadcrumb m-0">
                            <li class="breadcrumb-item"><a href="{{ route('admin-rundown.index') }}">Rundown</a></li>
                            <li class="breadcrumb-item active">Tambah Rundown</li>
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
                        <h4 class="card-title">Form Rundown</h4>
                        <p class="card-subtitle mb-4">Tambahkan satu acara dalam jadwal event.</p>

                        <form action="{{ route('admin-rundown.store') }}" method="POST">
                            @csrf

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
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="tanggal">Tanggal</label>
                                        <input type="date" id="tanggal" name="tanggal" value="{{ old('tanggal') }}"
                                               class="form-control @error('tanggal') is-invalid @enderror">
                                        @error('tanggal')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="jam_mulai">Jam Mulai</label>
                                        <input type="time" id="jam_mulai" name="jam_mulai" value="{{ old('jam_mulai') }}"
                                               class="form-control @error('jam_mulai') is-invalid @enderror">
                                        @error('jam_mulai')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="jam_selesai">Jam Selesai</label>
                                        <input type="time" id="jam_selesai" name="jam_selesai" value="{{ old('jam_selesai') }}"
                                               class="form-control @error('jam_selesai') is-invalid @enderror">
                                        @error('jam_selesai')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                        <span class="help-block"><small>Boleh dikosongkan.</small></span>
                                    </div>
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="kegiatan">Kegiatan</label>
                                <input type="text" id="kegiatan" name="kegiatan" value="{{ old('kegiatan') }}" maxlength="150"
                                       class="form-control @error('kegiatan') is-invalid @enderror"
                                       placeholder="Contoh: Flag Off 21K">
                                @error('kegiatan')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="lokasi">Lokasi</label>
                                <input type="text" id="lokasi" name="lokasi" value="{{ old('lokasi') }}" maxlength="100"
                                       class="form-control @error('lokasi') is-invalid @enderror"
                                       placeholder="Contoh: Garis Start / Finish">
                                @error('lokasi')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group mb-3">
                                <label for="keterangan">Keterangan</label>
                                <textarea id="keterangan" name="keterangan" rows="3" maxlength="500"
                                          class="form-control @error('keterangan') is-invalid @enderror"
                                          placeholder="Catatan tambahan untuk peserta atau panitia">{{ old('keterangan') }}</textarea>
                                @error('keterangan')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <span class="help-block"><small>Maksimal 500 karakter.</small></span>
                            </div>

                            <button type="submit" class="btn btn-success waves-effect waves-light">Simpan</button>
                            <a href="{{ route('admin-rundown.index') }}" class="btn btn-secondary waves-effect">Batal</a>
                        </form>

                    </div> <!-- end card-body-->
                </div> <!-- end card -->
            </div> <!-- end col -->
        </div>
        <!-- end row-->

    </div> <!-- container-fluid -->
</div>
@endsection