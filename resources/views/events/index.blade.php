@extends('layouts.admin')
@section('title','Data Event')

@section('action-button')
  <a href="{{ route('events.create') }}" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm"><i
          class="fas fa-download fa-sm text-white-50"> </i></a>
@endsection


@section('content')


<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Daftar Event</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #7c5cff;
            --primary-soft: #efeaff;
            --pink: #ff7eb6;
            --text: #2d2a45;
            --muted: #8a87a3;
        }

        body {
            font-family: 'Poppins', sans-serif;
            color: var(--text);
            min-height: 100vh;
            background:
                radial-gradient(circle at 10% 10%, #ffe3f1 0, transparent 40%),
                radial-gradient(circle at 90% 20%, #e3dcff 0, transparent 40%),
                radial-gradient(circle at 50% 100%, #dff3ff 0, transparent 45%),
                #faf8ff;
            background-attachment: fixed;
        }

        .page-title {
            font-weight: 700;
            background: linear-gradient(90deg, var(--primary), var(--pink));
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }

        .btn-main {
            background: linear-gradient(135deg, var(--primary), var(--pink));
            border: 0;
            color: #fff;
            border-radius: 50px;
            padding: .6rem 1.4rem;
            font-weight: 500;
            box-shadow: 0 8px 20px rgba(124, 92, 255, .3);
            transition: transform .2s, box-shadow .2s;
        }
        .btn-main:hover {
            color: #fff;
            transform: translateY(-2px);
            box-shadow: 0 12px 26px rgba(124, 92, 255, .4);
        }

        .card-glass {
            background: rgba(255, 255, 255, .8);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, .9);
            border-radius: 24px;
            box-shadow: 0 20px 50px rgba(124, 92, 255, .12);
        }

        table.table-aesthetic {
            border-collapse: separate;
            border-spacing: 0 12px;
            margin-bottom: 0;
        }
        table.table-aesthetic thead th {
            border: 0;
            background: transparent;
            color: var(--muted);
            font-size: .75rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: .08em;
            padding: .5rem 1rem;
            white-space: nowrap;
        }
        table.table-aesthetic tbody tr {
            background: #fff;
            box-shadow: 0 4px 14px rgba(45, 42, 69, .05);
            transition: transform .2s, box-shadow .2s;
        }
        table.table-aesthetic tbody tr:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 24px rgba(124, 92, 255, .15);
        }
        table.table-aesthetic tbody td {
            border: 0;
            padding: 1rem;
            vertical-align: middle;
        }
        table.table-aesthetic tbody td:first-child { border-radius: 16px 0 0 16px; }
        table.table-aesthetic tbody td:last-child  { border-radius: 0 16px 16px 0; }

        .poster {
            width: 64px; height: 84px;
            object-fit: cover;
            border-radius: 12px;
            box-shadow: 0 6px 14px rgba(0, 0, 0, .12);
        }
        .poster-empty {
            width: 64px; height: 84px;
            border-radius: 12px;
            background: var(--primary-soft);
            color: var(--primary);
            display: flex; align-items: center; justify-content: center;
            font-size: 1.5rem;
        }

        .event-name { font-weight: 600; }
        .event-desc {
            color: var(--muted);
            font-size: .85rem;
            max-width: 240px;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .chip {
            display: inline-flex; align-items: center; gap: .35rem;
            background: var(--primary-soft);
            color: var(--primary);
            border-radius: 50px;
            padding: .3rem .8rem;
            font-size: .8rem;
            font-weight: 500;
            white-space: nowrap;
        }
        .chip.place { background: #ffeaf4; color: #e0529a; }

        .progress {
            height: 8px;
            border-radius: 50px;
            background: #eee9ff;
            min-width: 110px;
        }
        .progress-bar {
            border-radius: 50px;
            background: linear-gradient(90deg, var(--primary), var(--pink));
        }
        .quota-text { font-size: .78rem; color: var(--muted); }

        .btn-icon {
            width: 36px; height: 36px;
            border-radius: 12px;
            border: 0;
            display: inline-flex; align-items: center; justify-content: center;
            text-decoration: none;
            transition: transform .15s;
        }
        .btn-icon:hover { transform: scale(1.12); }
        .btn-view  { background: #e3f4ff; color: #2b8fd6; }
        .btn-edit  { background: #fff3d6; color: #d99200; }
        .btn-del   { background: #ffe3e8; color: #e0405e; }

        .empty-state { color: var(--muted); padding: 2.5rem 1rem !important; }
        .empty-state i { font-size: 2.5rem; color: #cfc6ff; }
    </style>
</head>
<body>

<div class="container py-5">

    <!-- Header -->
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h2 class="page-title mb-1">Daftar Event ✨</h2>
            <p class="mb-0 text-muted">Kelola semua event kamu di satu tempat</p>
        </div>
        <a href="{{ route('events.create') }}" class="btn btn-main">
            <i class="bi bi-plus-lg me-1"></i> Tambah Event
        </a>
    </div>

    <!-- Notifikasi -->
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show rounded-4" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Tabel -->
    <div class="card-glass p-4">
        <div class="table-responsive">
            <table class="table table-aesthetic align-middle">
                <thead>
                    <tr>
                        <th class="text-center">No</th>
                        <th>Poster</th>
                        <th>Nama Event</th>
                        <th>Deskripsi</th>
                        <th>Tanggal</th>
                        <th>Tempat</th>
                        <th class="text-center">Kuota</th>
                        <th>Peserta Terdaftar</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($events as $event)
                        <tr>
                            <td class="text-center fw-semibold">
                                {{ method_exists($events, 'firstItem') ? $events->firstItem() + $loop->index : $loop->iteration }}
                            </td>

                            <td>
                                @if ($event->poster)
                                    <img src="{{ asset('storage/posters/' . $event->poster) }}" class="poster" alt="Poster {{ $event->nama_event }}">
                                @else
                                    <div class="poster-empty"><i class="bi bi-image"></i></div>
                                @endif
                            </td>

                            <td class="event-name">{{ $event->nama_event }}</td>

                            <td><div class="event-desc">{{ $event->deskripsi }}</div></td>

                            <td>
                                <span class="chip">
                                    <i class="bi bi-calendar-event"></i>
                                    {{ \Carbon\Carbon::parse($event->tanggal)->translatedFormat('d M Y') }}
                                </span>
                            </td>

                            <td>
                                <span class="chip place">
                                    <i class="bi bi-geo-alt"></i> {{ $event->tempat }}
                                </span>
                            </td>

                            <td class="text-center fw-semibold">{{ $event->kuota }}</td>

                            <td>
                                @php
                                    $persen = $event->kuota > 0
                                        ? min(100, round(($event->peserta_terdaftar / $event->kuota) * 100))
                                        : 0;
                                @endphp
                                <div class="fw-semibold mb-1">{{ $event->peserta_terdaftar }} peserta</div>
                                <div class="progress mb-1">
                                    <div class="progress-bar" style="width: {{ $persen }}%"></div>
                                </div>
                                <div class="quota-text">{{ $persen }}% dari kuota</div>
                            </td>

                            <td class="text-center text-nowrap">
                                <!-- View -->
                                <a href="{{ route('events.show', $event->id) }}" class="btn-icon btn-view" title="Lihat">
                                    <i class="bi bi-eye"></i>
                                </a>

                                <!-- Edit -->
                                <a href="{{ route('events.edit', $event->id) }}" class="btn-icon btn-edit" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>

                                <!-- Delete -->
                                <form action="{{ route('events.destroy', $event->id) }}" method="POST" class="d-inline"
                                      onsubmit="return confirm('Yakin mau hapus event &quot;{{ $event->nama_event }}&quot;?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-icon btn-del" title="Hapus">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center empty-state">
                                <i class="bi bi-calendar2-x d-block mb-2"></i>
                                Belum ada event
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination (aktifkan kalau di controller pakai ->paginate()) -->
        @if (method_exists($events, 'links'))
            <div class="mt-3 d-flex justify-content-end">
                {{ $events->links('pagination::bootstrap-5') }}
            </div>
        @endif
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

@endsection