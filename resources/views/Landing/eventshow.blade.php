@extends('landing.layouts.app')

@section('content')
<section class="breadcrumb-area pt-120 pb-120" style="background-image:url('{{ asset('storage/eventbanner/' . $event->banner) }}'); background-size:cover;">
    <div class="container">
        <h2 class="text-white">{{ $event->title }}</h2>
        <p class="text-white mb-0">
            <i class="fas fa-map-marker-alt"></i> {{ $event->location }} &nbsp;|&nbsp;
            <i class="fas fa-calendar-alt"></i>
            {{ $event->start_date->translatedFormat('d F Y') }}
            @if(!$event->start_date->isSameDay($event->end_date))
                - {{ $event->end_date->translatedFormat('d F Y') }}
            @endif
        </p>
    </div>
</section>

<section class="pt-80 pb-80">
    <div class="container">
        <div class="mb-5">
            <h3>Tentang Event</h3>
            {!! nl2br(e($event->description)) !!}
        </div>

        <h3 class="mb-4">Kategori Lomba</h3>
        <div class="row">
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
</section>
@endsection