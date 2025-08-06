@extends('layouts.app')

@section('content')
<div class="container">
    <h2>{{ isset($nilai) ? 'Edit Nilai' : 'Tambah Nilai' }}</h2>

    <form action="{{ isset($nilai) ? route('nilai.update', $nilai->id) : route('nilai.store') }}" method="POST">
        @csrf
        @if(isset($nilai)) @method('PUT') @endif

        <div class="mb-3">
            <label class="form-label">Siswa</label>
            <select class="form-control" name="student_id">
                @foreach($students as $student)
                <option value="{{ $student->id }}" {{ isset($nilai) && $nilai->student_id == $student->id ? 'selected' : '' }}>
                    {{ $student->name }}
                </option>
                @endforeach
            </select>
        </div>
        
        <div class="mb-3">
            <label class="form-label">Tanggal Kehadiran</label>
            <select class="form-control" name="presence_id">
                @foreach($presences as $presence)
                    <option value="{{ $presence->id }}" {{ isset($nilai) && $nilai->presence_id == $presence->id ? 'selected' : '' }}>
                        {{ $presence->date }} 
                    </option>
                @endforeach
            </select>
        </div>

       

        <div class="mb-3">
            <label class="form-label">Nilai</label>
            <input type="text" name="score" class="form-control" value="{{ $nilai->score ?? '' }}">

        </div>

        <button class="btn btn-success">{{ isset($nilai) ? 'Update' : 'Simpan' }}</button>
    </form>
</div>
@endsection