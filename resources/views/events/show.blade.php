@extends('layouts.admin')
@section('title', 'Detail Event')
@section('action-button')
    <a href="{{ route('events.index') }}" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm"><i
            class="fas fa-download fa-sm text-white-50"> Kembali</i> </a>
@endsection

@section('content')
    @php
        $title = $event->nama_event ?? $event->judul ?? $event->title ?? $event->name ?? 'Detail Event';
        $description = $event->deskripsi ?? $event->description ?? null;
        $image = $event->gambar ?? $event->foto ?? $event->image ?? null;
        $date = $event->tanggal ?? $event->tanggal_event ?? $event->date ?? null;
        $location = $event->lokasi ?? $event->tempat ?? $event->location ?? null;
    @endphp

    <div class="container-fluid px-0">
        <div class="card border-0 shadow-sm overflow-hidden" style="border-radius: 16px;">
       @if (!empty($event->poster))
    <img src="{{ asset('storage/posters/' . $event->poster) }}"
         alt="{{ $title }}" class="w-100" style="max-height: 500px; object-fit: contain;">
@else
    <div class="d-flex justify-content-center align-items-center text-white"
         style="height: 240px; background: linear-gradient(135deg, #4e73df, #7952b3);">
        <i class="fas fa-calendar-alt" style="font-size: 4rem;"></i>
    </div>
@endif

            <div class="card-body p-4 p-md-5">
                <span class="badge badge-primary px-3 py-2 mb-3">DETAIL EVENT</span>
                <h1 class="h2 font-weight-bold text-gray-800 mb-4">{{ $title }}</h1>

                <div class="row">
                    @if ($date)
                        <div class="col-md-6 mb-3">
                            <div class="d-flex align-items-center h-100 p-3" style="background: #f8f9fc; border-radius: 12px;">
                                <i class="far fa-calendar-alt fa-lg text-primary mr-3"></i>
                                <div><small class="text-muted d-block">Tanggal</small><strong>{{ $date }}</strong></div>
                            </div>
                        </div>
                    @endif
                    @if ($location)
                        <div class="col-md-6 mb-3">
                            <div class="d-flex align-items-center h-100 p-3" style="background: #f8f9fc; border-radius: 12px;">
                                <i class="fas fa-map-marker-alt fa-lg text-primary mr-3"></i>
                                <div><small class="text-muted d-block">Lokasi</small><strong>{{ $location }}</strong></div>
                            </div>
                        </div>
                    @endif
                </div>

                @if ($description)
                    <div class="mt-3">
                        <h2 class="h5 font-weight-bold text-gray-800 mb-3">Tentang Event</h2>
                        <p class="text-gray-700 mb-0" style="line-height: 1.8; white-space: pre-line;">{{ $description }}</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection