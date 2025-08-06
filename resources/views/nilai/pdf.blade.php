<!DOCTYPE html>
<html>
<head>
    <title>Laporan Nilai</title>
    <style>
        body { font-family: sans-serif; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #000; padding: 8px; text-align: center; }
        th { background-color: #f0f0f0; }
    </style>
</head>
<body>
    <h2>Penilaian Remaja Masjid - {{ \Carbon\Carbon::now()->format('d M Y') }}</h2>

    {{-- Tampilkan Semester dan Tahun Ajaran --}}
    <p><strong>Semester:</strong> {{ $semester ?? '-' }}</p>
    <p><strong>Tahun Ajaran:</strong> {{ $tahun_ajaran ?? '-' }}</p>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Siswa</th>
                <th>Nilai</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($students as $index => $student)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $student->name }}</td>
                    <td>{{ $nilaiData[$student->id] ?? '-' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
