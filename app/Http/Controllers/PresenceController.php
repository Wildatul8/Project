<?php

namespace App\Http\Controllers;

use App\Models\Presence;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class PresenceController extends Controller
{
    public function index(Request $request)
    {
        $tanggal = $request->query('tanggal', date('Y-m-d'));

        $presences = Presence::with('student')
            ->where('date', $tanggal)
            ->get()
            ->keyBy('student_id');

        $students = Student::orderBy('class')->orderBy('name')->get();

        return view('presences.index', compact('students', 'presences', 'tanggal'));
    }

    public function create(Request $request)
    {
        $tanggal = $request->query('tanggal', date('Y-m-d'));

        $students = Student::orderBy('class')->orderBy('name')->get();

        // Ambil presensi yang sudah ada di tanggal tersebut
        $presences = Presence::where('date', $tanggal)->get()->keyBy('student_id');

        return view('presences.create', compact('students', 'presences', 'tanggal'));
    }

    public function store(Request $request)
    {
        $tanggal = $request->input('tanggal');

        $request->validate([
            'presensi' => 'required|array',
            'presensi.*' => 'required|in:hadir,izin,sakit,alfa',
            'activity' => 'nullable|string|max:255',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048', // validasi foto
        ]);

        try {
            // Upload foto jika ada
            $photoPath = null;
            if ($request->hasFile('photo')) {
                $photoPath = $request->file('photo')->store('presences/photos', 'public');
            }

            // Hapus presensi lama
            Presence::where('date', $tanggal)->delete();

            foreach ($request->input('presensi') as $studentId => $status) {
                Presence::create([
                    'student_id' => $studentId,
                    'date' => $tanggal,
                    'status' => $status,
                    'activity' => $request->input('activity'),
                    'photo' => $photoPath, // Foto yang sama untuk semua siswa
                ]);
            }

            return redirect()->route('presences.index', ['tanggal' => $tanggal])
                ->with('success', 'Presensi berhasil disimpan.');
        } catch (\Exception $e) {
            Log::error('Gagal menyimpan presensi: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Terjadi kesalahan saat menyimpan presensi.');
        }
    }
}
