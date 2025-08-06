@extends('layouts.app')

@section('title', 'Penilaian Remaja Masjid')

@section('content')
<div class="card shadow">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h4 class="m-0 text-primary">Penilaian Remaja Masjid</h4>
        
        <form method="GET" action="{{ route('nilai.index') }}">
            <input type="date" name="tanggal" value="{{ request('tanggal', now()->format('Y-m-d')) }}" onchange="this.form.submit()">
        </form>
    </div>

    <div class="card-body">
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @elseif(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <form method="POST" action="{{ route('nilai.store') }}">
            @csrf
            <input type="hidden" name="tanggal" value="{{ request('tanggal', now()->format('Y-m-d')) }}">

            {{-- Input Semester dan Tahun Ajaran sejajar --}}
            <div class="row mb-3 align-items-center">
                <div class="col-md-6">
                    <label for="semester" class="form-label fw-bold">Semester</label>
                    <select name="semester" id="semester" class="form-select" required>
                        <option value="">-- Pilih Semester --</option>
                        <option value="Ganjil" {{ old('semester') == 'Ganjil' ? 'selected' : '' }}>Ganjil</option>
                        <option value="Genap" {{ old('semester') == 'Genap' ? 'selected' : '' }}>Genap</option>
                    </select>
                </div>

                <div class="col-md-6">
                    <label for="tahun_ajaran" class="form-label fw-bold">Tahun Ajaran</label>
                    <input type="text" name="tahun_ajaran" id="tahun_ajaran" class="form-control" placeholder="Contoh: 2024/2025" value="{{ old('tahun_ajaran') }}" required>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-bordered text-center">
                    <thead class="table-primary">
                        <tr>
                            <th>No</th>
                            <th>Nama Siswa</th>
                            <th>Sangat Baik</th>
                            <th>Baik</th>
                            <th>Cukup</th>
                            <th>Tidak Aktif</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($students as $index => $student)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $student->name }}</td>
                            @foreach(['Sangat Baik', 'Baik', 'Cukup', 'Tidak Aktif'] as $kategori)
                            <td>
                                <input type="radio" 
                                       name="nilai[{{ $student->id }}]" 
                                       value="{{ $kategori }}" 
                                       required
                                       {{ old("nilai.{$student->id}", 'Sangat Baik') == $kategori ? 'checked' : '' }}>
                            </td>
                            @endforeach
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            
            <div class="d-flex gap-3 mt-3">
                <button type="submit" class="btn btn-primary">Simpan Nilai</button>

                <a href="{{ route('nilai.cetak-pdf', ['tanggal' => request('tanggal', now()->format('Y-m-d'))]) }}" 
                target="_blank" 
                class="btn btn-success">
                <i class="fas fa-file-pdf"></i> Cetak PDF
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
