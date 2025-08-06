@extends('layouts.app')

@section('title', 'Data Pembina')

@section('content')
<div class="container">
    <h3>Data Pembina</h3>
    <a href="{{ route('pembinas.create') }}" class="btn btn-primary mb-3">Tambah Pembina</a>

    @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Email</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($pembinas as $index => $pembina)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $pembina->name }}</td>
                <td>{{ $pembina->email }}</td>
                <td>
                    <a href="{{ route('pembinas.edit', $pembina->id) }}" class="btn btn-warning btn-sm">Edit</a>
                    <form action="{{ route('pembinas.destroy', $pembina->id) }}" method="POST" class="d-inline"
                        onsubmit="return confirm('Yakin ingin menghapus?')">
                        @csrf @method('DELETE')
                        <button class="btn btn-danger btn-sm">Hapus</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
