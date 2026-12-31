@extends('layouts.admin')
@section('title', 'Tambah Event')

@section('action-button')
    <a href="{{ route('events.index') }}" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm">
        <i class="fas fa-download fa-sm text-white-50"></i> Kembali
    </a>
@endsection

@section('content')
<form action="{{ route('events.update', $event->id) }}" method="POST" enctype="multipart/form-data">

    @csrf
    @method('PUT')
    @include('events._form')


    <div class="d-flex gap-3 mt-3">
        <button type="submit" class="btn btn-primary">
            <i class="fas fa-save"></i> Simpan
        </button>
        <button type="reset" class="btn btn-secondary mx-2">
            <i class="fas fa-redo"></i> Reset
        </button>
        <a href="{{ route('events.index') }}" class="btn btn-danger">
            <i class="fas fa-times"></i> Batal
        </a>
    </div>

</form>
@endsection