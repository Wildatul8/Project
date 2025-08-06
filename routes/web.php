<?php
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\PembinaAuthController;
use App\Http\Controllers\PembinaController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\PresenceController;
use App\Http\Controllers\NilaiController;

use App\Http\Controllers\DashboardController;


// Route::get('/', function () {
//     return view('welcome');
// });




Route::get('nilai/cetak-pdf', [NilaiController::class, 'cetakPdf'])->name('nilai.cetak-pdf');
Route::resource('nilai', NilaiController::class);


// Route::resource('students', StudentController::class);
// Route::resource('presences', PresenceController::class);
Route::resource('pembinas', PembinaController::class);

Route::get('/', function () {
    return view('home');
});

Route::get('/login', [PembinaAuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [PembinaAuthController::class, 'login']);
Route::get('/register', [PembinaAuthController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [PembinaAuthController::class, 'register']);
Route::post('/logout', [PembinaAuthController::class, 'logout'])->name('logout');

// Protected Routes
Route::middleware(['auth:pembina'])->group(function () {
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Students
    Route::resource('students', StudentController::class);
 // Presensi
    Route::get('presences', [PresenceController::class, 'index'])->name('presences.index');
    Route::get('presences/create', [PresenceController::class, 'create'])->name('presences.create');
    Route::post('presences', [PresenceController::class, 'store'])->name('presences.store');
    Route::get('presences/{presence}/edit', [PresenceController::class, 'edit'])->name('presences.edit');
    Route::put('presences/{presence}', [PresenceController::class, 'update'])->name('presences.update');
    Route::delete('presences/{presence}', [PresenceController::class, 'destroy'])->name('presences.destroy');
    
    // Reports
    Route::get('reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('reports/generate', [ReportController::class, 'generate'])->name('reports.generate');
    Route::get('/reports/print', [ReportController::class, 'print'])->name('reports.print');

});


