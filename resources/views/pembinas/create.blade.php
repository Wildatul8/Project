@extends('layouts.app')

@section('title', 'Tambah Pembina')

@section('content')
<div class="container">
    <h3>Tambah Pembina</h3>

    <form action="{{ route('pembinas.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label>Nama</label>
            <input type="text" name="name" class="form-control" required value="{{ old('name') }}">
        </div>
        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" class="form-control" required value="{{ old('email') }}">
        </div>
        <div class="mb-3">
            <label>Password</label>
            <input type="password" name="password" class="form-control" required>
        </div>
        <button class="btn btn-success">Simpan</button>
        <a href="{{ route('pembinas.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
