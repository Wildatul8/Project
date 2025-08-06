@extends('layouts.app')

@section('title', 'Edit Pembina')

@section('content')
<div class="container">
    <h3>Edit Pembina</h3>

    <form action="{{ route('pembinas.update', $pembina->id) }}" method="POST">
        @csrf @method('PUT')
        <div class="mb-3">
            <label>Nama</label>
            <input type="text" name="name" class="form-control" required value="{{ old('name', $pembina->name) }}">
        </div>
        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" class="form-control" required value="{{ old('email', $pembina->email) }}">
        </div>
        <div class="mb-3">
            <label>Password (Kosongkan jika tidak diubah)</label>
            <input type="password" name="password" class="form-control">
        </div>
        <button class="btn btn-warning">Update</button>
        <a href="{{ route('pembinas.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
