@extends('layouts.app')

@section('title', 'Film List')

@section('content')
    <h1 class="mb-4">Film List</h1>
    
    <a href="{{ route('films.create') }}" class="btn btn-primary mb-3">Add New Task</a>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Judul</th>
                <th>Durasi</th>
                <th>Deskripsi</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($films as $film)
                <tr>
                    <td>{{ $film->judul }}</td>
                    <td>{{ $film->durasi }}</td>
                    <td>{{ $film->deskripsi }}</td>
                    <td>
                        <a href="{{ route('films.edit', $film) }}" class="btn btn-sm btn-warning">Edit</a>
                        <form action="{{ route('films.destroy', $film) }}" method="POST" style="display: inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endsection