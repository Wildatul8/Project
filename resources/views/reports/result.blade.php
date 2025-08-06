@extends('layouts.app')

@section('title', )

@section('content')
<div class="card shadow">
    <div class="card-header">
        <h4>Hasil Laporan Presensi Remaja Masjid</h4>
        <p class="mb-0">Periode: {{ $start_date }} s/d {{ $end_date }}</p>
    </div>
    <div class="card-body">
        @if($presences->count())
            {{-- Ambil aktivitas dan foto dari presensi pertama --}}
            @php
                $firstPresence = $presences->first();
                $activity = $firstPresence->activity ?? '-';
                $photo = $firstPresence->photo ?? null;
            @endphp

            {{-- Tampilkan aktivitas dan foto di atas tabel --}}
            <div class="mb-4 text-center">
                <h5><strong>Aktivitas Kegiatan:</strong> {{ $activity }}</h5>
                @if($photo)
                    <img src="{{ asset('storage/' . $photo) }}" alt="Foto Kegiatan" style="max-width:300px; max-height:300px; margin-top:10px;">
                @else
                    <p class="text-muted">Tidak ada foto kegiatan.</p>
                @endif
            </div>

            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead class="table-primary text-center">
                        <tr>
                            <th>No</th>
                            <th>Nama Siswa</th>
                            <th>Kelas</th>
                            <th>Tanggal</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($presences as $index => $item)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $item->student->name }}</td>
                            <td>{{ $item->student->class ?? '-' }}</td>
                            <td>{{ $item->date }}</td>
                            <td>{{ ucfirst($item->status) }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- Tombol Cetak PDF --}}
            <a href="{{ route('reports.print', [
                'start_date' => $start_date,
                'end_date' => $end_date,
                'status' => request('status')
            ]) }}" class="btn btn-success mt-3" target="_blank">
                Cetak PDF
            </a>
        @else
            <div class="alert alert-warning">Tidak ada data presensi sesuai filter yang dipilih.</div>
        @endif

        <a href="{{ route('reports.index') }}" class="btn btn-secondary mt-3">Kembali</a>
    </div>
</div>
@endsection
