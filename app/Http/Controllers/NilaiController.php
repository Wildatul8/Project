<?php

namespace App\Http\Controllers;

use App\Models\Nilai;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\Student;
use App\Models\Presence;
use Illuminate\Http\Request;

class NilaiController extends Controller
{
    public function index(Request $request)
    {
        $tanggal = $request->input('tanggal', now()->format('Y-m-d'));
        $semester = $request->input('semester', '');
        $tahunAjaran = $request->input('tahun_ajaran', '');

        $students = Student::all();

        $nilai = Nilai::with('student', 'presence')
            ->when($semester != '', function ($query) use ($semester) {
                $query->where('semester', $semester);
            })
            ->when($tahunAjaran != '', function ($query) use ($tahunAjaran) {
                $query->where('tahun_ajaran', $tahunAjaran);
            })
            ->whereHas('presence', function ($query) use ($tanggal) {
                $query->where('date', $tanggal);
            })
            ->get();

        return view('nilai.index', compact('students', 'nilai', 'tanggal', 'semester', 'tahunAjaran'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'semester' => 'required|string|max:20',
            'tahun_ajaran' => 'required|string|max:20',
            'nilai' => 'required|array',
        ]);

        $tanggal = $request->input('tanggal', now()->format('Y-m-d'));
        $semester = $request->input('semester');
        $tahunAjaran = $request->input('tahun_ajaran');
        $nilaiInput = $request->input('nilai');

        foreach ($nilaiInput as $studentId => $kategori) {
            $presence = Presence::firstOrCreate(
                ['student_id' => $studentId, 'date' => $tanggal],
                ['status' => 'hadir']
            );

            Nilai::updateOrCreate(
                ['student_id' => $studentId, 'presence_id' => $presence->id],
                [
                    'score' => $kategori,
                    'semester' => $semester,
                    'tahun_ajaran' => $tahunAjaran,
                ]
            );
        }

        return redirect()->route('nilai.index', [
            'tanggal' => $tanggal,
            'semester' => $semester,
            'tahun_ajaran' => $tahunAjaran,
        ])->with('success', 'Data nilai berhasil disimpan.');
    }

    public function cetakPdf(Request $request)
    {
        $semester = $request->input('semester', '-');
        $tahunAjaran = $request->input('tahun_ajaran', '-');

        $students = Student::all();

        $nilaiQuery = Nilai::query();

        if ($semester !== '-') {
            $nilaiQuery->where('semester', $semester);
        }
        if ($tahunAjaran !== '-') {
            $nilaiQuery->where('tahun_ajaran', $tahunAjaran);
        }

        $nilai = $nilaiQuery->get();

        // Buat array [student_id => score]
        $nilaiData = $nilai->pluck('score', 'student_id')->toArray();

        $pdf = PDF::loadView('nilai.pdf', [
            'students' => $students,
            'nilaiData' => $nilaiData,
            'semester' => $semester,
            'tahunAjaran' => $tahunAjaran,
        ]);

        return $pdf->download('penilaian_semua_siswa.pdf');
    }
}
