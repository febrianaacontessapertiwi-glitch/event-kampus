{{-- Pastikan form utama di create.blade.php atau edit.blade.php memiliki enctype="multipart/form-data" --}}

<div class="mb-3">
    <label for="nama_event" class="form-label">Nama Event <span class="text-danger">*</span></label>
    <input
        type="text"
        class="form-control @error('nama_event') is-invalid @enderror"
        id="nama_event"
        name="nama_event"
        value="{{ old('nama_event', $event->nama_event ?? '') }}"
        placeholder="Contoh: Seminar Teknologi AI 2026"
        required
    >
    @error('nama_event')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="row">
    <div class="col-md-6 mb-3">
        <label for="tanggal" class="form-label">Tanggal Event <span class="text-danger">*</span></label>
        <input
            type="date"
            class="form-control @error('tanggal') is-invalid @enderror"
            id="tanggal"
            name="tanggal"
            value="{{ old('tanggal', isset($event->tanggal) ? \Carbon\Carbon::parse($event->tanggal)->format('Y-m-d') : '') }}"
            required
        >
        @error('tanggal')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6 mb-3">
        <label for="tempat" class="form-label">Tempat <span class="text-danger">*</span></label>
        <input
            type="text"
            class="form-control @error('tempat') is-invalid @enderror"
            id="tempat"
            name="tempat"
            value="{{ old('tempat', $event->tempat ?? '') }}"
            placeholder="Contoh: Auditorium Utama / Zoom Meeting"
            required
        >
        @error('tempat')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>

<div class="row">
    <div class="col-md-6 mb-3">
        <label for="kuota" class="form-label">Kuota Peserta <span class="text-danger">*</span></label>
        <input
            type="number"
            min="0"
            class="form-control @error('kuota') is-invalid @enderror"
            id="kuota"
            name="kuota"
            value="{{ old('kuota', $event->kuota ?? 0) }}"
            required
        >
        @error('kuota')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6 mb-3">
        <label for="peserta_terdaftar" class="form-label">Peserta Terdaftar</label>
        <input
            type="number"
            min="0"
            class="form-control @error('peserta_terdaftar') is-invalid @enderror"
            id="peserta_terdaftar"
            name="peserta_terdaftar"
            value="{{ old('peserta_terdaftar', $event->peserta_terdaftar ?? 0) }}"
        >
        @error('peserta_terdaftar')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>

<div class="mb-3">
    <label for="poster" class="form-label">Poster Event</label>
    <input
        type="file"
        class="form-control @error('poster') is-invalid @enderror"
        id="poster"
        name="poster"
        accept="image/*"
    >
    <div class="form-text">Format gambar (JPG, PNG, WEBP). Kosongkan jika tidak ingin mengubah poster saat edit.</div>
    @error('poster')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror

    @if (!empty($event->poster))
        <div class="mt-2">
            <small class="d-block text-muted mb-1">Poster saat ini:</small>
            <img
                src="{{ asset('storage/' . $event->poster) }}"
                alt="Poster {{ $event->nama_event }}"
                class="img-thumbnail"
                style="max-height: 180px;"
            >
        </div>
    @endif
</div>

<div class="mb-3">
    <label for="deskripsi" class="form-label">Deskripsi</label>
    <textarea
        class="form-control @error('deskripsi') is-invalid @enderror"
        id="deskripsi"
        name="deskripsi"
        rows="4"
        placeholder="Tuliskan detail acara, rundown, atau informasi penting lainnya..."
    >{{ old('deskripsi', $event->deskripsi ?? '') }}</textarea>
    @error('deskripsi')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>
