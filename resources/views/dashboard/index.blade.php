@extends('layouts.app')
@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')

@if(auth()->user()->isAdmin())
{{-- ════════════════════════════════════════════
     ADMIN DASHBOARD
════════════════════════════════════════════ --}}

{{-- Greeting --}}
<div class="mb-4" style="padding:.75rem 1rem;background:linear-gradient(135deg,#3d1535,#c2185b);border-radius:14px;color:#fff">
    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
        <div>
            <p style="margin:0;font-size:.78rem;opacity:.7">Selamat datang kembali</p>
            <h5 style="margin:0;font-weight:700">{{ auth()->user()->name }} <span style="opacity:.6;font-size:.85rem">— Admin</span></h5>
        </div>
        <div style="opacity:.5;font-size:.82rem">{{ now()->translatedFormat('l, d F Y') }}</div>
    </div>
</div>

{{-- Admin Stat Cards --}}
<div class="row g-3 mb-4">
    <div class="col-6 col-xl-3">
        <div class="stat-card text-white" style="background:linear-gradient(135deg,#7c4dff,#4527a0)">
            <i class="bi bi-people-fill stat-icon"></i>
            <div class="stat-label">Total Pengguna</div>
            <h2>{{ $totalUsers }}</h2>
            <a href="{{ route('users.index') }}" class="stat-link">
                Kelola <i class="bi bi-arrow-right ms-1"></i>
            </a>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="stat-card text-white" style="background:linear-gradient(135deg,#c2185b,#9e1060)">
            <i class="bi bi-heart-fill stat-icon"></i>
            <div class="stat-label">Total Hewan</div>
            <h2>{{ $totalPets }}</h2>
            <a href="{{ route('pets.index') }}" class="stat-link">
                Lihat semua <i class="bi bi-arrow-right ms-1"></i>
            </a>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="stat-card text-white" style="background:linear-gradient(135deg,#2979ff,#1565c0)">
            <i class="bi bi-clipboard2-pulse-fill stat-icon"></i>
            <div class="stat-label">Catatan Kesehatan</div>
            <h2>{{ $totalHealthRecords }}</h2>
            <span class="stat-link">Total rekam medis</span>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="stat-card text-white" style="background:linear-gradient(135deg,#ff7043,#d84315)">
            <i class="bi bi-shield-plus-fill stat-icon"></i>
            <div class="stat-label">Vaksin Mendatang</div>
            <h2>{{ $upcomingVaccinations->count() }}</h2>
            <span class="stat-link">Perlu dijadwalkan</span>
        </div>
    </div>
</div>

<div class="row g-3">
    {{-- Upcoming Vaccinations --}}
    <div class="col-lg-7">
        <div class="card h-100">
            <div class="card-header justify-content-between">
                <span><i class="bi bi-calendar2-check"></i> Vaksinasi Mendatang</span>
                <span class="badge" style="background:#e8f5e9;color:#2e7d32;font-weight:600">
                    {{ $upcomingVaccinations->count() }} item
                </span>
            </div>
            @if($upcomingVaccinations->isEmpty())
                <div class="empty-state">
                    <i class="bi bi-shield-check"></i>
                    <h6>Tidak ada vaksinasi mendatang</h6>
                    <p>Semua hewan sudah tervaksin dengan baik</p>
                </div>
            @else
                <div class="table-responsive">
                    <table class="table mb-0">
                        <thead>
                            <tr>
                                <th>Hewan</th>
                                <th>Vaksin</th>
                                <th>Jadwal</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($upcomingVaccinations as $vac)
                            @php
                                $sc = ['Sudah'=>['#e8f5e9','#2e7d32'],'Belum'=>['#fdecea','#b71c1c'],'Terjadwal'=>['#fff8e1','#e65100']];
                                $s = $sc[$vac->status] ?? ['#fdf5f8','#5a2040'];
                            @endphp
                            <tr>
                                <td>
                                    <div style="font-weight:600;font-size:.875rem;color:#2d0a1e">{{ $vac->pet->nama_hewan }}</div>
                                    <div style="font-size:.75rem;color:#b07a90">{{ $vac->pet->jenis }}</div>
                                </td>
                                <td style="color:#3a1a2e">{{ $vac->nama_vaksin }}</td>
                                <td>
                                    <span style="font-size:.82rem;{{ $vac->vaksin_berikutnya->isPast() ? 'color:#b71c1c;font-weight:600' : 'color:#3a1a2e' }}">
                                        {{ $vac->vaksin_berikutnya->format('d M Y') }}
                                    </span>
                                </td>
                                <td>
                                    <span class="badge" style="background:{{ $s[0] }};color:{{ $s[1] }}">{{ $vac->status }}</span>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>

    {{-- Recent Users --}}
    <div class="col-lg-5">
        <div class="card h-100">
            <div class="card-header justify-content-between">
                <span><i class="bi bi-people"></i> Pengguna Terbaru</span>
                <a href="{{ route('users.index') }}"
                   style="font-size:.78rem;color:#c2185b;text-decoration:none;font-weight:600">
                    Lihat semua <i class="bi bi-arrow-right"></i>
                </a>
            </div>
            @php
                $recentUsers = \App\Models\User::latest()->take(6)->get();
            @endphp
            @if($recentUsers->isEmpty())
                <div class="empty-state">
                    <i class="bi bi-people"></i>
                    <h6>Belum ada pengguna</h6>
                </div>
            @else
                <div class="p-2">
                    @foreach($recentUsers as $u)
                    <div class="d-flex align-items-center gap-3 p-2 rounded-3"
                         style="transition:background .15s"
                         onmouseover="this.style.background='#fdf5f8'"
                         onmouseout="this.style.background='transparent'">
                        <div class="d-flex align-items-center justify-content-center text-white fw-bold"
                             style="width:36px;height:36px;border-radius:9px;font-size:.82rem;flex-shrink:0;background:{{ $u->isAdmin() ? '#7b1fa2' : '#c2185b' }}">
                            {{ strtoupper(substr($u->name, 0, 1)) }}
                        </div>
                        <div class="flex-grow-1 overflow-hidden">
                            <div style="font-weight:600;font-size:.85rem;color:#2d0a1e" class="text-truncate">{{ $u->name }}</div>
                            <div style="font-size:.75rem;color:#b07a90">{{ ucfirst($u->role) }} &bull; {{ $u->pets()->count() }} hewan</div>
                        </div>
                        @if($u->id === auth()->id())
                            <span class="badge" style="background:#e8f5e9;color:#2e7d32;font-size:.7rem">Anda</span>
                        @endif
                    </div>
                    @endforeach
                </div>
                <div class="px-3 pb-3">
                    <a href="{{ route('users.index') }}" class="btn btn-sm w-100"
                       style="background:#fdf5f8;color:#c2185b;border:1px solid #f0d6e4;font-weight:600">
                        Kelola Semua Pengguna
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>

@else
{{-- ════════════════════════════════════════════
     OWNER DASHBOARD
════════════════════════════════════════════ --}}

{{-- Greeting --}}
<div class="mb-4" style="padding:.75rem 1rem;background:linear-gradient(135deg,#3d1535,#c2185b);border-radius:14px;color:#fff">
    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
        <div>
            <p style="margin:0;font-size:.78rem;opacity:.7">Selamat datang kembali</p>
            <h5 style="margin:0;font-weight:700">{{ auth()->user()->name }}</h5>
        </div>
        <div style="opacity:.5;font-size:.82rem">{{ now()->translatedFormat('l, d F Y') }}</div>
    </div>
</div>

{{-- Owner Stat Cards --}}
@php $myPetCount = auth()->user()->pets()->count(); @endphp
<div class="row g-3 mb-4">
    <div class="col-6 col-md-4">
        <div class="stat-card text-white" style="background:linear-gradient(135deg,#c2185b,#9e1060)">
            <i class="bi bi-heart-fill stat-icon"></i>
            <div class="stat-label">Hewan Saya</div>
            <h2>{{ $myPetCount }}</h2>
            <a href="{{ route('pets.index') }}" class="stat-link">
                Lihat semua <i class="bi bi-arrow-right ms-1"></i>
            </a>
        </div>
    </div>
    <div class="col-6 col-md-4">
        <div class="stat-card text-white" style="background:linear-gradient(135deg,#2979ff,#1565c0)">
            <i class="bi bi-clipboard2-pulse-fill stat-icon"></i>
            <div class="stat-label">Catatan Kesehatan</div>
            <h2>{{ $totalHealthRecords }}</h2>
            <span class="stat-link">Total rekam medis</span>
        </div>
    </div>
    <div class="col-6 col-md-4">
        <div class="stat-card text-white" style="background:linear-gradient(135deg,#ff7043,#d84315)">
            <i class="bi bi-shield-plus-fill stat-icon"></i>
            <div class="stat-label">Vaksin Mendatang</div>
            <h2>{{ $upcomingVaccinations->count() }}</h2>
            <span class="stat-link">Perlu dijadwalkan</span>
        </div>
    </div>
</div>

<div class="row g-3">
    {{-- Upcoming Vaccinations --}}
    <div class="col-lg-7">
        <div class="card h-100">
            <div class="card-header">
                <i class="bi bi-calendar2-check"></i> Jadwal Vaksinasi Mendatang
            </div>
            @if($upcomingVaccinations->isEmpty())
                <div class="empty-state">
                    <i class="bi bi-shield-check"></i>
                    <h6>Tidak ada vaksinasi mendatang</h6>
                    <p>Semua hewan sudah tervaksin dengan baik</p>
                </div>
            @else
                <div class="table-responsive">
                    <table class="table mb-0">
                        <thead>
                            <tr>
                                <th>Hewan</th>
                                <th>Vaksin</th>
                                <th>Jadwal</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($upcomingVaccinations as $vac)
                            @php
                                $sc = ['Sudah'=>['#e8f5e9','#2e7d32'],'Belum'=>['#fdecea','#b71c1c'],'Terjadwal'=>['#fff8e1','#e65100']];
                                $s = $sc[$vac->status] ?? ['#fdf5f8','#5a2040'];
                            @endphp
                            <tr>
                                <td>
                                    <div style="font-weight:600;font-size:.875rem;color:#2d0a1e">{{ $vac->pet->nama_hewan }}</div>
                                    <div style="font-size:.75rem;color:#b07a90">{{ $vac->pet->jenis }}</div>
                                </td>
                                <td style="color:#3a1a2e">{{ $vac->nama_vaksin }}</td>
                                <td>
                                    <span style="font-size:.82rem;{{ $vac->vaksin_berikutnya->isPast() ? 'color:#b71c1c;font-weight:600' : 'color:#3a1a2e' }}">
                                        {{ $vac->vaksin_berikutnya->format('d M Y') }}
                                    </span>
                                </td>
                                <td>
                                    <span class="badge" style="background:{{ $s[0] }};color:{{ $s[1] }}">{{ $vac->status }}</span>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>

    {{-- My Pets --}}
    <div class="col-lg-5">
        <div class="card h-100">
            <div class="card-header justify-content-between">
                <span><i class="bi bi-heart-fill"></i> Hewan Peliharaan</span>
                <a href="{{ route('pets.create') }}"
                   style="width:28px;height:28px;border-radius:7px;background:#e8f5e9;color:#c2185b;display:inline-flex;align-items:center;justify-content:center;text-decoration:none;flex-shrink:0"
                   title="Tambah Hewan">
                    <i class="bi bi-plus" style="font-size:1rem"></i>
                </a>
            </div>
            @php
                $myPets = auth()->user()->pets()->latest()->take(6)->get();
            @endphp
            @if($myPets->isEmpty())
                <div class="empty-state">
                    <i class="bi bi-emoji-smile"></i>
                    <h6>Belum ada hewan</h6>
                    <p>Tambahkan hewan peliharaan pertama Anda</p>
                    <a href="{{ route('pets.create') }}" class="btn btn-primary btn-sm">
                        <i class="bi bi-plus-circle me-1"></i>Tambah Sekarang
                    </a>
                </div>
            @else
                <div class="p-2">
                    @foreach($myPets as $pet)
                    <a href="{{ route('pets.show', $pet->id_pet) }}"
                       class="d-flex align-items-center gap-3 p-2 rounded-3 text-decoration-none"
                       style="transition:background .15s"
                       onmouseover="this.style.background='#fdf5f8'"
                       onmouseout="this.style.background='transparent'">
                        @if($pet->foto)
                            <img src="{{ Storage::url($pet->foto) }}"
                                 style="width:40px;height:40px;border-radius:10px;object-fit:cover;flex-shrink:0"
                                 alt="{{ $pet->nama_hewan }}">
                        @else
                            <div style="width:40px;height:40px;border-radius:10px;background:#e8f5e9;display:flex;align-items:center;justify-content:center;flex-shrink:0">
                                <i class="bi bi-heart-fill" style="color:#c2185b;font-size:.95rem"></i>
                            </div>
                        @endif
                        <div class="flex-grow-1 overflow-hidden">
                            <div style="font-weight:600;font-size:.875rem;color:#2d0a1e" class="text-truncate">{{ $pet->nama_hewan }}</div>
                            <div style="font-size:.75rem;color:#b07a90">{{ $pet->jenis }} &bull; {{ $pet->jenis_kelamin }}</div>
                        </div>
                        <i class="bi bi-chevron-right" style="color:#cdd8ce;font-size:.78rem;flex-shrink:0"></i>
                    </a>
                    @endforeach
                </div>
                <div class="px-3 pb-3">
                    <a href="{{ route('pets.index') }}" class="btn btn-sm w-100"
                       style="background:#fdf5f8;color:#c2185b;border:1px solid #f0d6e4;font-weight:600">
                        Lihat Semua Hewan
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>
@endif

@endsection
