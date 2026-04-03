@extends('layouts.app')
@section('title', 'Tentang Aplikasi')
@section('page-title', 'Tentang')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">

        {{-- App Hero --}}
        <div class="card mb-4 text-center">
            <div class="card-body" style="padding:2.5rem 2rem">
                <div style="width:72px;height:72px;background:linear-gradient(135deg,#c2185b,#3d1535);border-radius:18px;display:inline-flex;align-items:center;justify-content:center;margin-bottom:1rem;box-shadow:0 8px 24px rgba(47,106,79,.25)">
                    <i class="bi bi-heart-pulse-fill text-white" style="font-size:2rem"></i>
                </div>
                <h2 style="font-weight:700;color:#2d0a1e;margin:0 0 .25rem">PetaPet</h2>
                <p style="color:#7a3a5a;margin:0 0 1rem">Catatan Kesehatan Hewan Peliharaan</p>
                <span class="badge" style="background:#e8f5e9;color:#2e7d32;padding:.5rem 1rem;font-size:.85rem;border-radius:20px">
                    Versi 1.0.0
                </span>
                <p style="max-width:480px;margin:1.25rem auto 0;color:#5a2040;font-size:.9rem;line-height:1.6">
                    PetaPet adalah sistem manajemen catatan kesehatan hewan peliharaan berbasis web
                    yang membantu pemilik hewan memantau kondisi kesehatan dan jadwal vaksinasi
                    secara mudah dan terorganisir.
                </p>
            </div>
        </div>

        {{-- Kelompok Card --}}
        <div class="card mb-4">
            <div class="card-header">
                <i class="bi bi-people-fill me-2"></i>Kelompok 7 — TRK 4C
            </div>
            <div class="card-body" style="padding:1.25rem">
                <div class="row g-3">

                    {{-- Priti --}}
                    <div class="col-md-4">
                        <div class="text-center p-3 rounded-3 h-100"
                             style="background:#fdf0f5;border:1.5px solid #f8bbd0">
                            <div style="width:60px;height:60px;border-radius:14px;background:linear-gradient(135deg,#c2185b,#3d1535);display:inline-flex;align-items:center;justify-content:center;margin-bottom:.75rem">
                                <span style="color:#fff;font-weight:700;font-size:1.3rem">PS</span>
                            </div>
                            <h6 style="font-weight:700;margin:0 0 .2rem;color:#2d0a1e">Priti Shinta</h6>
                            <small style="color:#b07a90;display:block;margin-bottom:.5rem">246662004</small>
                            <span class="badge" style="background:#c2185b;color:#fff;padding:.35rem .8rem;border-radius:20px;font-size:.78rem">
                                <i class="bi bi-gear-fill me-1"></i>Controller
                            </span>
                            <p style="color:#7a3a5a;font-size:.78rem;margin:.6rem 0 0;line-height:1.5">
                                AuthController, DashboardController, PetController,
                                HealthRecordController, VaccinationController, UserController
                            </p>
                        </div>
                    </div>

                    {{-- Aditya --}}
                    <div class="col-md-4">
                        <div class="text-center p-3 rounded-3 h-100"
                             style="background:#e8f4fd;border:1.5px solid #bbdefb">
                            <div style="width:60px;height:60px;border-radius:14px;background:linear-gradient(135deg,#1976d2,#0d47a1);display:inline-flex;align-items:center;justify-content:center;margin-bottom:.75rem">
                                <span style="color:#fff;font-weight:700;font-size:1.3rem">AD</span>
                            </div>
                            <h6 style="font-weight:700;margin:0 0 .2rem;color:#2d0a1e">Aditya Damestu</h6>
                            <small style="color:#b07a90;display:block;margin-bottom:.5rem">246662003</small>
                            <span class="badge" style="background:#1976d2;color:#fff;padding:.35rem .8rem;border-radius:20px;font-size:.78rem">
                                <i class="bi bi-diagram-3-fill me-1"></i>Model
                            </span>
                            <p style="color:#7a3a5a;font-size:.78rem;margin:.6rem 0 0;line-height:1.5">
                                Model User, Model Pet, Model HealthRecord,
                                Model Vaccination beserta relasi antar model
                            </p>
                        </div>
                    </div>

                    {{-- Zidan --}}
                    <div class="col-md-4">
                        <div class="text-center p-3 rounded-3 h-100"
                             style="background:#fdf3e8;border:1.5px solid #ffe0b2">
                            <div style="width:60px;height:60px;border-radius:14px;background:linear-gradient(135deg,#f57c00,#e65100);display:inline-flex;align-items:center;justify-content:center;margin-bottom:.75rem">
                                <span style="color:#fff;font-weight:700;font-size:1.3rem">ZI</span>
                            </div>
                            <h6 style="font-weight:700;margin:0 0 .2rem;color:#2d0a1e">Zidan Ikhlasoul Ammal</h6>
                            <small style="color:#b07a90;display:block;margin-bottom:.5rem">246662018</small>
                            <span class="badge" style="background:#f57c00;color:#fff;padding:.35rem .8rem;border-radius:20px;font-size:.78rem">
                                <i class="bi bi-layout-text-window-reverse me-1"></i>View
                            </span>
                            <p style="color:#7a3a5a;font-size:.78rem;margin:.6rem 0 0;line-height:1.5">
                                Login, Register, Dashboard, Pet List, Detail Hewan,
                                Catatan Kesehatan, Vaksinasi, Manajemen Pengguna
                            </p>
                        </div>
                    </div>

                </div>
            </div>
        </div>

        {{-- Tech Stack --}}
        <div class="card mb-4">
            <div class="card-header">
                <i class="bi bi-stack me-2"></i>Teknologi yang Digunakan
            </div>
            <div class="card-body" style="padding:1.25rem">
                <div class="row g-3">
                    @php
                        $techs = [
                            ['icon' => 'bi-filetype-php',    'name' => 'Laravel 12',     'desc' => 'PHP Framework',       'color' => '#f05340'],
                            ['icon' => 'bi-filetype-php',    'name' => 'PHP 8.2',        'desc' => 'Backend Language',    'color' => '#8892be'],
                            ['icon' => 'bi-bootstrap-fill',  'name' => 'Bootstrap 5',    'desc' => 'CSS Framework',       'color' => '#7952b3'],
                            ['icon' => 'bi-database-fill',   'name' => 'MySQL',           'desc' => 'Database (XAMPP)',    'color' => '#00758f'],
                            ['icon' => 'bi-braces',          'name' => 'Blade',           'desc' => 'Template Engine',     'color' => '#e44d26'],
                            ['icon' => 'bi-shield-lock-fill','name' => 'Laravel Auth',   'desc' => 'Authentication',      'color' => '#c2185b'],
                        ];
                    @endphp
                    @foreach($techs as $tech)
                    <div class="col-6 col-md-4">
                        <div class="d-flex align-items-center gap-3 p-2 rounded-3"
                             style="background:#fef5f8;border:1px solid #f0d6e4">
                            <div style="width:40px;height:40px;border-radius:10px;background:{{ $tech['color'] }}20;display:flex;align-items:center;justify-content:center;flex-shrink:0">
                                <i class="bi {{ $tech['icon'] }}" style="color:{{ $tech['color'] }};font-size:1.1rem"></i>
                            </div>
                            <div>
                                <div style="font-weight:600;font-size:.85rem;color:#2d0a1e">{{ $tech['name'] }}</div>
                                <div style="font-size:.75rem;color:#b07a90">{{ $tech['desc'] }}</div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- Fitur --}}
        <div class="card">
            <div class="card-header">
                <i class="bi bi-check2-circle me-2"></i>Fitur Aplikasi
            </div>
            <div class="card-body" style="padding:1.25rem">
                <div class="row g-2">
                    @php
                        $features = [
                            'Manajemen data hewan peliharaan (CRUD)',
                            'Catatan kesehatan & riwayat pemeriksaan',
                            'Jadwal dan riwayat vaksinasi',
                            'Dashboard ringkasan informasi',
                            'Upload foto hewan peliharaan',
                            'Sistem autentikasi (Login & Register)',
                            'Role-based access control (Admin & Owner)',
                            'Manajemen pengguna oleh Admin',
                            'Pengingat vaksin yang akan datang',
                            'Responsive design (Mobile & Desktop)',
                        ];
                    @endphp
                    @foreach($features as $feature)
                    <div class="col-md-6">
                        <div class="d-flex align-items-center gap-2 py-1">
                            <i class="bi bi-check-circle-fill" style="color:#c2185b;flex-shrink:0"></i>
                            <span style="font-size:.875rem;color:#3a1a2e">{{ $feature }}</span>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

    </div>
</div>
@endsection
