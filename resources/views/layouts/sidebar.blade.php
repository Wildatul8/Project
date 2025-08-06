<!-- resources/views/layouts/sidebar.blade.php -->
<div class="col-md-3 col-lg-2 d-md-block sidebar collapse">
    <div class="position-sticky pt-3">
        <div class="text-center mb-4">
            <h4>Presensi Remaja Masjid</h4>
            <hr class="bg-light">
        </div>
        <ul class="nav flex-column">
            <li class="nav-item">
                <a class="nav-link {{ Request::is('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                    <i class="bi bi-speedometer2 me-2"></i>
                    Dashboard
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ Request::is('students*') ? 'active' : '' }}" href="{{ route('students.index') }}">
                    <i class="bi bi-people me-2"></i>
                    Data Siswa
                </a>
            </li>
            
            <li class="nav-item">
                <a class="nav-link {{ Request::is('presences*') ? 'active' : '' }}" href="{{ route('presences.index') }}">
                    <i class="bi bi-clipboard-check me-2"></i>
                    Presensi
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ Request::is('reports*') ? 'active' : '' }}" href="{{ route('reports.index') }}">
                    <i class="bi bi-file-earmark-text me-2"></i>
                    Laporan
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ Request::is('nilai*') ? 'active' : '' }}" href="{{ route('nilai.index') }}">
                    <i class="bi bi-file-earmark-text me-2"></i>
                    Nilai
                </a>
            </li>
            <li class="nav-item mt-3">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="nav-link bg-transparent border-0 w-100 text-start">
                        <i class="bi bi-box-arrow-right me-2"></i>
                        Logout
                    </button>
                </form>
            </li>
        </ul>
    </div>
</div>