@extends('landing.layouts.app')

@section('content')
@php
    $tabMap = ['hasil' => 'rute'];
    $activeTab = $tabMap[request('tab', 'info')] ?? request('tab', 'info');
@endphp
<section class="breadcrumb-area pt-120 pb-120" style="background-image:url('{{ asset('storage/eventbanner/' . $event->banner) }}'); background-size:cover;">
    <div class="container">
        <h2 class="text-white">{{ $event->title }}</h2>
        <p class="text-white">
            <i class="fas fa-map-marker-alt"></i> {{ $event->location }} &nbsp;|&nbsp;
            <i class="fas fa-calendar-alt"></i>
            {{ $event->start_date->translatedFormat('d F Y') }}
            @if(!$event->start_date->isSameDay($event->end_date))
                - {{ $event->end_date->translatedFormat('d F Y') }}
            @endif

        </p>
            
        <p class="mb-0 text-white">{!! nl2br(e($event->description)) !!}</p>

    </div>
</section>

<section class="event fix pt-80 pb-80">
    <div class="container">
        <div class="row mb-80">
            <div class="col-lg-12">
                <nav class="wow fadeInDown animated" data-animation="fadeInDown animated" data-delay=".2s">
                    <div class="nav nav-tabs nav-fill" id="nav-tab" role="tablist">
                        <a class="nav-item nav-link {{ $activeTab === 'info' ? 'active' : '' }}" id="nav-info-tab" data-toggle="tab" href="#info" role="tab" aria-selected="{{ $activeTab === 'info' ? 'true' : 'false' }}">
                            <img src="{{ asset('landing/img/t-icon.png') }}" alt="img" class="drk-icon">
                            <img src="{{ asset('landing/img/t-w-icon1.png') }}" alt="img" class="lgt-icon">
                            <div class="nav-content">
                                <strong>Kategori</strong>
                                <span>Daftar kategori event</span>
                            </div>
                        </a>
                        <a class="nav-item nav-link {{ $activeTab === 'rute' ? 'active' : '' }}" id="nav-rute-tab" data-toggle="tab" href="#rute" role="tab" aria-selected="{{ $activeTab === 'rute' ? 'true' : 'false' }}">
                            <img src="{{ asset('landing/img/t-icon.png') }}" alt="img" class="drk-icon">
                            <img src="{{ asset('landing/img/t-w-icon1.png') }}" alt="img" class="lgt-icon">
                            <div class="nav-content">
                                <strong>Hasil</strong>
                                <span>Hasil perlombaan</span>
                            </div>
                        </a>
                    </div>
                </nav>
                <div class="tab-content py-3 px-3 px-sm-0 wow fadeInDown animated" data-animation="fadeInDown animated" data-delay=".2s" id="nav-tabContent">
                    {{-- Konten Tab Daftar Kategori Event --}}
                    <div class="tab-pane fade {{ $activeTab === 'info' ? 'show active' : '' }}" id="info" role="tabpanel" aria-labelledby="nav-info-tab">
                        <div class="row justify-content-center">
                            @forelse($kategoriList as $k)
                                @php $sisa = max($k->kuota - $k->pendaftaran_count, 0); @endphp
                                <div class="col-lg-3 col-md-6 mb-4">
                                    <div class="card h-100 text-center">
                                        <div class="card-body">
                                            <h2>{{ $k->nama }}</h2>
                                            <p class="mb-1">{{ $k->jarak_km }} km</p>
                                            <h4>{{ $k->biaya_rupiah }}</h4>
                                            <p class="mb-1">Batas waktu: {{ $k->batas_waktu }}</p>
                                            <p class="mb-1">Usia min. {{ $k->usia_minimum }} tahun</p>
                                            <p class="mb-3">Sisa kuota: {{ $sisa }}</p>
                
                                            @if($event->status === 'published' && $sisa > 0)
                                                {{-- nanti diganti route pendaftaran --}}
                                                <a href="{{ route('daftar.create', [$event->slug, $k->id]) }}" class="btn">Daftar</a>
                                            @else
                                                <button class="btn" disabled>{{ $sisa > 0 ? 'Ditutup' : 'Kuota Penuh' }}</button>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <p>Kategori lomba belum tersedia.</p>
                            @endforelse
                        </div>
                    </div>

                    {{-- Konten Tab Hasil Lomba --}}
                    <div class="tab-pane fade {{ $activeTab === 'rute' ? 'show active' : '' }}" id="rute" role="tabpanel" aria-labelledby="nav-rute-tab">
                        @foreach($kategoriList as $kategori)
                            <div class="mb-5">
                                <h4>Kategori {{ $kategori->nama }}</h4>
                                
                                @php $hasilList = $hasilLists[$kategori->id] ?? collect(); @endphp
                                
                                @if($hasilList->isNotEmpty())
                                    <div class="table-responsive">
                                        <table class="table table-borderless table-striped mb-0">
                                            <thead class="text-black">
                                                <tr>
                                                    <th style="width:70px">Peringkat</th>
                                                    <th style="width:100px">No. Dada</th>
                                                    <th>Nama Peserta</th>
                                                    <th style="width:130px">Waktu Tempuh</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @php $rank = ($hasilList->currentPage() - 1) * $hasilList->perPage(); @endphp
                                                @foreach($hasilList as $h)
                                                    @php
                                                        $rank++;
                                                        $waktu = $h->waktu_tempuh_detik !== null ? 
                                                            $h->waktu_tempuh_detik : null;
                                                        $jam = $waktu !== null ? sprintf('%02d', intdiv($waktu, 3600)) : '00';
                                                        $menit = $waktu !== null ? sprintf('%02d', intdiv($waktu % 3600, 60)) : '00';
                                                        $detik = $waktu !== null ? sprintf('%02d', $waktu % 60) : '00';
                                                    @endphp
                                                    <tr>
                                                        <td class="text-center font-weight-bold">
                                                            {{ $rank }}
                                                        </td>
                                                        <td class="text-center">
                                                            {{ $h->pendaftaran->nomor_dada ?: '-' }}
                                                        </td>
                                                        <td>
                                                            {{ $h->pendaftaran->peserta->nama_lengkap ?? '-' }}
                                                        </td>
                                                        <td class="text-center">
                                                            @if($waktu)
                                                                <strong>{{ $jam }}:{{ $menit }}:{{ $detik }}</strong>
                                                            @else
                                                                <span class="badge badge-warning">{{ strtoupper($h->status) }}</span>
                                                            @endif
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                            <tfoot class="bg-light">
                                                <tr>
                                                    <td colspan="4" class="text-right align-middle border-0 p-2">
                                                        <div class="d-flex justify-content-end">
                                                            {{ $hasilList->links('pagination::bootstrap-4') }}
                                                        </div>
                                                    </td>
                                                </tr>
                                            </tfoot>
                                        </table>
                                    </div>
                                @else
                                    <p>Belum ada hasil perlombaan tercatat.</p>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection