@extends('layouts.app')

@section('title', 'Edit Film')

@section('content')
    <h1>Edit Film</h1>
    <form action="{{ route('films.update', $film) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label for="judul" class="form-label">Judul</label>
            <input type="text" class="form-control @error('judul') is-invalid @enderror" id="judul" name="judul" value="{{ old('judul', $film->judul) }}">
            @error('judul')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        <div class="mb-3">
            <label for="durasi" class="form-label">Durasi</label>
            <textarea class="form-control @error('durasi') is-invalid @enderror" id="durasi" name="durasi">{{ old('durasi', $film->durasi) }}</textarea>
            @error('durasi')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        <div class="mb-3">
            <label for="deskripsi" class="form-label">Deskripsi</label>
            <textarea class="form-control @error('deskripsi') is-invalid @enderror" id="deskripsi" name="deskripsi">{{ old('deskripsi', $film->deskripsi) }}</textarea>
            @error('deskripsi')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        <button type="submit" class="btn btn-primary">Update Film</button>
        <a href="{{ route('films.index') }}" class="btn btn-secondary">Cancel</a>
    </form>
@endsection