@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="row">

    <!-- Kartu Total Siswa -->
    <div class="col-md-3">
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted mb-2">Total Siswa</h6>
                        <h3 class="mb-0">{{ $totalStudents }}</h3>
                    </div>
                    <div class="stats-icon bg-info bg-opacity-10 text-info">
                        <i class="bi bi-people"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Kartu Tanggal Hari Ini -->
    <!-- <div class="col-md-3">
        <div class="card-counter danger">
            <i class="bi bi-calendar-date"></i>
            <span class="count-numbers">{{ date('d M Y') }}</span>
            <span class="count-name">Hari Ini</span>
        </div>
    </div> -->

    <!-- Kartu Hadir -->
    <div class="col-md-3">
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted mb-2">Hadir</h6>
                        <h3 class="mb-0">{{ App\Models\Presence::whereDate('date', today())->where('status', 'hadir')->count() }}</h3>
                    </div>
                    <div class="stats-icon bg-success bg-opacity-10 text-success">
                        <i class="bi bi-check-circle"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Kartu Sakit -->
    <div class="col-md-3">
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted mb-2">Sakit</h6>
                        <h3 class="mb-0">{{ App\Models\Presence::whereDate('date', today())->where('status', 'sakit')->count() }}</h3>
                    </div>
                    <div class="stats-icon bg-warning bg-opacity-10 text-warning">
                        <i class="bi bi-thermometer-half"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row mt-3">
    <!-- Kartu Izin -->
    <div class="col-md-3">
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted mb-2">Izin</h6>
                        <h3 class="mb-0">{{ App\Models\Presence::whereDate('date', today())->where('status', 'izin')->count() }}</h3>
                    </div>
                    <div class="stats-icon bg-info bg-opacity-10 text-info">
                        <i class="bi bi-envelope"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Kartu Alfa (Tidak Hadir) -->
    <div class="col-md-3">
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted mb-2">Alfa</h6>
                        <h3 class="mb-0">{{ App\Models\Presence::whereDate('date', today())->where('status', 'alfa')->count() }}</h3>
                    </div>
                    <div class="stats-icon bg-danger bg-opacity-10 text-danger">
                        <i class="bi bi-x-circle"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Tabel Presensi Hari Ini -->
<div class="row mt-4">
    <div class="col-md-12">
        <div class="card shadow">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">Presensi Hari Ini</h5>
            </div>
            <div class="card-body">
                @php
                    $todayPresences = App\Models\Presence::whereDate('date', today())->get();
                @endphp

                @if($todayPresences->isEmpty())
                    <div class="alert alert-info">
                        Belum ada presensi hari ini.
                    </div>
                @else
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nama Siswa</th>
                                    <th>Kelas</th>
                                    <th>Status</th>
                                    {{-- <th>Aktivitas</th> --}}
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($todayPresences as $index => $presence)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ $presence->student->name }}</td>
                                    <td>{{ $presence->student->class ?? '-' }}</td>
                                    <td>
                                        @if($presence->status == 'hadir')
                                            <span class="badge bg-success">Hadir</span>
                                        @elseif($presence->status == 'izin')
                                            <span class="badge bg-info">Izin</span>
                                        @elseif($presence->status == 'sakit')
                                            <span class="badge bg-warning">Sakit</span>
                                        @else
                                            <span class="badge bg-danger">Alfa</span>
                                        @endif
                                    </td>
                                    {{-- <td>{{ $presence->activity ?? '-' }}</td> --}}
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
