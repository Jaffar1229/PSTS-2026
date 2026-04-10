@extends('layouts.app')
@section('title', 'Dashboard')
@section('content')
<div class="row mb-4">
    <div class="col-12">
        <div class="card border-0 shadow-sm overflow-hidden">
            <div class="card-body p-4 p-sm-5">
                <div class="d-flex flex-column flex-md-row align-items-start align-items-md-center justify-content-between gap-3">
                    <div>
                        <h1 class="h3 mb-2">Selamat Datang di Dashboard</h1>
                        <p class="mb-3 text-muted">Kelola data kelas, siswa, guru, mata pelajaran, dan nilai dengan cepat dari satu halaman.</p>
                        <a href="{{ route('grades.index') }}" class="btn btn-primary btn-sm shadow-sm">
                            <i class="bi bi-journal-bookmark me-2"></i> Kelola Kelas
                        </a>
                    </div>
                    <div class="text-md-end">
                        <span class="badge bg-primary px-3 py-2 fs-6">PSTS WebPro 8</span>
                        <p class="mb-0 text-muted mt-2">{{ now()->format('d M Y') }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4 mb-4">
    <div class="col-lg-4 col-sm-6">
        <div class="card h-100 border-0 shadow-sm text-white bg-gradient-primary">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="p-3 rounded-circle bg-white bg-opacity-25 me-3">
                        <i class="bi bi-journal-bookmark fs-2"></i>
                    </div>
                    <div>
                        <h2 class="mb-1">{{ $totalGrades }}</h2>
                        <p class="mb-0">Total Kelas</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-4 col-sm-6">
        <div class="card h-100 border-0 shadow-sm text-white bg-gradient-success">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="p-3 rounded-circle bg-white bg-opacity-25 me-3">
                        <i class="bi bi-people fs-2"></i>
                    </div>
                    <div>
                        <h2 class="mb-1">{{ $totalStudents }}</h2>
                        <p class="mb-0">Total Siswa</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-4 col-sm-6">
        <div class="card h-100 border-0 shadow-sm text-white bg-gradient-warning">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="p-3 rounded-circle bg-white bg-opacity-25 me-3">
                        <i class="bi bi-person-badge fs-2"></i>
                    </div>
                    <div>
                        <h2 class="mb-1">{{ $totalTeachers }}</h2>
                        <p class="mb-0">Total Guru</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4 mb-4">
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex align-items-center justify-content-between mb-4">
                    <div>
                        <h5 class="mb-1"><i class="bi bi-clipboard-list me-2 text-danger"></i>Ringkasan Nilai</h5>
                        <p class="text-muted mb-0 small">Statistik lengkap nilai siswa.</p>
                    </div>
                </div>
                <div class="row g-3">
                    <div class="col-6">
                        <div class="text-center">
                            <div class="display-6 text-danger fw-bold">{{ $totalScores }}</div>
                            <p class="text-muted mb-0 small">Total Nilai</p>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="text-center">
                            <div class="display-6 text-primary fw-bold">{{ number_format($averageScore, 1) }}</div>
                            <p class="text-muted mb-0 small">Rata-rata</p>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="text-center">
                            <div class="display-6 text-success fw-bold">{{ $highestScore }}</div>
                            <p class="text-muted mb-0 small">Tertinggi</p>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="text-center">
                            <div class="display-6 text-warning fw-bold">{{ $lowestScore }}</div>
                            <p class="text-muted mb-0 small">Terendah</p>
                        </div>
                    </div>
                    <div class="col-12">
                        <hr>
                        <p class="text-muted mb-2 small"><strong>Distribusi Grade:</strong></p>
                        <div class="d-flex justify-content-between align-items-center small">
                            <span><span class="badge bg-success">A</span> {{ $gradeDistribution['A'] }}</span>
                            <span><span class="badge bg-info">B</span> {{ $gradeDistribution['B'] }}</span>
                            <span><span class="badge bg-warning">C</span> {{ $gradeDistribution['C'] }}</span>
                            <span><span class="badge bg-danger">D</span> {{ $gradeDistribution['D'] }}</span>
                            <span><span class="badge bg-danger">E</span> {{ $gradeDistribution['E'] }}</span>
                        </div>
                    </div>
                </div>
                <div class="mt-3">
                    <a href="{{ route('scores.index') }}" class="btn btn-outline-danger btn-sm w-100">
                        <i class="bi bi-arrow-right me-1"></i>Lihat Semua Nilai
                    </a>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex align-items-center justify-content-between mb-4">
                    <div>
                        <h5 class="mb-1"><i class="bi bi-book me-2 text-info"></i>Ringkasan Mata Pelajaran</h5>
                        <p class="text-muted mb-0 small">Data dan informasi mata pelajaran.</p>
                    </div>
                </div>
                <div class="row g-3">
                    <div class="col-6">
                        <div class="text-center">
                            <div class="display-6 text-info fw-bold">{{ $totalSubjects }}</div>
                            <p class="text-muted mb-0 small">Total Matpel</p>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="text-center">
                            <div class="display-6 text-success fw-bold">{{ $totalSKS }}</div>
                            <p class="text-muted mb-0 small">Total SKS</p>
                        </div>
                    </div>
                    <div class="col-12">
                        <hr>
                        <p class="text-muted mb-2 small"><strong>Mata Pelajaran Terbaru:</strong></p>
                        <div class="list-group list-group-sm">
                            @forelse($recentSubjects as $subject)
                            <a href="{{ route('subjects.edit', $subject) }}" class="list-group-item list-group-item-action py-2 px-0 border-0">
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="small">{{ $subject->name }}</span>
                                    <span class="badge bg-secondary">{{ $subject->credits }} SKS</span>
                                </div>
                            </a>
                            @empty
                            <p class="text-muted small mb-0">Belum ada mata pelajaran</p>
                            @endforelse
                        </div>
                    </div>
                </div>
                <div class="mt-3">
                    <a href="{{ route('subjects.index') }}" class="btn btn-outline-info btn-sm w-100">
                        <i class="bi bi-arrow-right me-1"></i>Lihat Semua Matpel
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-12">
        <div class="card border-0 shadow-sm bg-light">
            <div class="card-body">
                <h5 class="mb-4"><i class="bi bi-lightning-charge me-2 text-warning"></i>Aksi Cepat</h5>
                <div class="row g-3">
                    <div class="col-md-4">
                        <a href="{{ route('grades.index') }}" class="btn btn-primary w-100 py-3">
                            <i class="bi bi-journal-bookmark me-2"></i> Kelola Kelas
                        </a>
                    </div>
                    <div class="col-md-4">
                        <a href="{{ route('students.index') }}" class="btn btn-success w-100 py-3">
                            <i class="bi bi-people me-2"></i> Kelola Siswa
                        </a>
                    </div>
                    <div class="col-md-4">
                        <a href="{{ route('teachers.index') }}" class="btn btn-warning w-100 py-3">
                            <i class="bi bi-person-badge me-2"></i> Kelola Guru
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection