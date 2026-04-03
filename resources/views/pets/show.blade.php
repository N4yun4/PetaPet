@extends('layouts.app')
@section('title', $pet->nama_hewan)
@section('page-title', 'Detail Hewan')

@section('content')
<div class="d-flex align-items-center gap-2 mb-4">
    <a href="{{ route('pets.index') }}" class="btn btn-sm"
       style="background:#fdf5f8;color:#c2185b;border:1px solid #f0d6e4">
        <i class="bi bi-arrow-left"></i>
    </a>
    <div class="flex-grow-1">
        <h5 style="font-weight:700;margin:0;color:#2d0a1e">{{ $pet->nama_hewan }}</h5>
        <p style="color:#7a3a5a;font-size:.82rem;margin:.2rem 0 0">Detail lengkap hewan peliharaan</p>
    </div>
    <a href="{{ route('pets.edit', $pet->id_pet) }}" class="btn btn-sm"
       style="background:#fff8e1;color:#e65100;border:none">
        <i class="bi bi-pencil me-1"></i>Edit
    </a>
</div>

{{-- Pet Hero Card --}}
<div class="card mb-4">
    <div class="card-body" style="padding:1.5rem">
        <div class="d-flex align-items-center gap-4 flex-wrap">
            @if($pet->foto)
                <img src="{{ Storage::url($pet->foto) }}"
                     style="width:100px;height:100px;border-radius:16px;object-fit:cover;flex-shrink:0;box-shadow:0 4px 16px rgba(0,0,0,.1)"
                     alt="{{ $pet->nama_hewan }}">
            @else
                <div style="width:100px;height:100px;border-radius:16px;background:linear-gradient(135deg,#e8f5e9,#f8bbd0);display:flex;align-items:center;justify-content:center;flex-shrink:0">
                    <i class="bi bi-heart-fill" style="font-size:2.5rem;color:#c2185b"></i>
                </div>
            @endif
            <div class="flex-grow-1">
                <h4 style="font-weight:700;color:#2d0a1e;margin:0 0 .25rem">{{ $pet->nama_hewan }}</h4>
                <p style="color:#7a3a5a;margin:0 0 .75rem;font-size:.9rem">{{ $pet->jenis }}</p>
                <div class="d-flex flex-wrap gap-2">
                    @if($pet->jenis_kelamin === 'Jantan')
                        <span class="badge" style="background:#e3f2fd;color:#1565c0;padding:.4rem .75rem;font-size:.78rem">
                            <i class="bi bi-gender-male me-1"></i>Jantan
                        </span>
                    @else
                        <span class="badge" style="background:#fce4ec;color:#880e4f;padding:.4rem .75rem;font-size:.78rem">
                            <i class="bi bi-gender-female me-1"></i>Betina
                        </span>
                    @endif
                    @if($pet->umur)
                        <span class="badge" style="background:#e8f5e9;color:#2e7d32;padding:.4rem .75rem;font-size:.78rem">
                            <i class="bi bi-clock me-1"></i>{{ $pet->umur }} bulan
                        </span>
                    @endif
                    @if($pet->berat)
                        <span class="badge" style="background:#fff8e1;color:#e65100;padding:.4rem .75rem;font-size:.78rem">
                            <i class="bi bi-graph-up me-1"></i>{{ $pet->berat }} kg
                        </span>
                    @endif
                    @if($pet->warna)
                        <span class="badge" style="background:#f3e5f5;color:#6a1b9a;padding:.4rem .75rem;font-size:.78rem">
                            <i class="bi bi-palette me-1"></i>{{ $pet->warna }}
                        </span>
                    @endif
                    @if($pet->tanggal_lahir)
                        <span class="badge" style="background:#e0f2f1;color:#00695c;padding:.4rem .75rem;font-size:.78rem">
                            <i class="bi bi-calendar me-1"></i>{{ $pet->tanggal_lahir->format('d M Y') }}
                        </span>
                    @endif
                    @if(auth()->user()->isAdmin() && $pet->user)
                        <span class="badge" style="background:#fdf5f8;color:#5a2040;padding:.4rem .75rem;font-size:.78rem">
                            <i class="bi bi-person me-1"></i>{{ $pet->user->name }}
                        </span>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Tabs --}}
<ul class="nav mb-0" id="petTabs" style="border-bottom:2px solid #f0d6e4;gap:.25rem">
    <li class="nav-item">
        <a class="nav-link active" data-bs-toggle="tab" href="#tab-health"
           style="font-weight:600;font-size:.875rem;padding:.6rem 1rem;border-radius:8px 8px 0 0;color:#5a2040;border:none">
            <i class="bi bi-clipboard2-pulse me-1"></i>Catatan Kesehatan
            <span class="badge ms-1" style="background:#e8f5e9;color:#2e7d32">{{ $pet->healthRecords->count() }}</span>
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link" data-bs-toggle="tab" href="#tab-vaccination"
           style="font-weight:600;font-size:.875rem;padding:.6rem 1rem;border-radius:8px 8px 0 0;color:#5a2040;border:none">
            <i class="bi bi-shield-plus me-1"></i>Vaksinasi
            <span class="badge ms-1" style="background:#e8f5e9;color:#2e7d32">{{ $pet->vaccinations->count() }}</span>
        </a>
    </li>
</ul>

<div class="tab-content">
    {{-- Health Records Tab --}}
    <div class="tab-pane fade show active" id="tab-health">
        <div class="card" style="border-radius:0 14px 14px 14px">
            <div class="d-flex justify-content-between align-items-center p-3"
                 style="border-bottom:1px solid #f0d6e4">
                <span style="font-weight:600;font-size:.875rem;color:#2d0a1e">Riwayat Kesehatan</span>
                <a href="{{ route('health-records.create', $pet->id_pet) }}" class="btn btn-sm btn-primary">
                    <i class="bi bi-plus-circle me-1"></i>Tambah Catatan
                </a>
            </div>
            @if($pet->healthRecords->isEmpty())
                <div class="empty-state">
                    <i class="bi bi-clipboard2"></i>
                    <h6>Belum ada catatan kesehatan</h6>
                    <p>Catat pemeriksaan pertama untuk {{ $pet->nama_hewan }}</p>
                </div>
            @else
                <div class="p-3 d-flex flex-column gap-3">
                    @foreach($pet->healthRecords->sortByDesc('tanggal_pemeriksaan') as $record)
                    @php
                        $statusStyle = match($record->status_kesehatan) {
                            'Sehat'           => 'background:#e8f5e9;color:#2e7d32',
                            'Sakit'           => 'background:#fdecea;color:#b71c1c',
                            'Dalam Perawatan' => 'background:#fff8e1;color:#e65100',
                            default           => 'background:#fdf5f8;color:#5a2040'
                        };
                    @endphp
                    <div style="border:1px solid #f0d6e4;border-radius:12px;padding:1rem">
                        <div class="d-flex justify-content-between align-items-start mb-2 flex-wrap gap-2">
                            <div class="d-flex align-items-center gap-2 flex-wrap">
                                <span class="badge" style="{{ $statusStyle }};padding:.35rem .7rem;font-size:.78rem">
                                    {{ $record->status_kesehatan }}
                                </span>
                                <span style="font-size:.82rem;color:#b07a90">
                                    <i class="bi bi-calendar3 me-1"></i>
                                    {{ $record->tanggal_pemeriksaan->format('d M Y') }}
                                </span>
                            </div>
                            <div class="d-flex gap-1">
                                <a href="{{ route('health-records.edit', [$pet->id_pet, $record->id_healthrecord]) }}"
                                   class="btn btn-sm" style="background:#fff8e1;color:#e65100;border:none" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form method="POST"
                                      action="{{ route('health-records.destroy', [$pet->id_pet, $record->id_healthrecord]) }}"
                                      onsubmit="return confirm('Hapus catatan ini?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm" style="background:#fdecea;color:#b71c1c;border:none" title="Hapus">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                        <div class="row g-2 mt-1">
                            <div class="col-md-6">
                                <p style="font-size:.75rem;font-weight:600;color:#b07a90;margin:0">KELUHAN</p>
                                <p style="margin:.2rem 0 0;font-size:.875rem;color:#3a1a2e">{{ $record->keluhan }}</p>
                            </div>
                            @if($record->diagnosis)
                            <div class="col-md-6">
                                <p style="font-size:.75rem;font-weight:600;color:#b07a90;margin:0">DIAGNOSIS</p>
                                <p style="margin:.2rem 0 0;font-size:.875rem;color:#3a1a2e">{{ $record->diagnosis }}</p>
                            </div>
                            @endif
                            @if($record->tindakan_medis)
                            <div class="col-md-6">
                                <p style="font-size:.75rem;font-weight:600;color:#b07a90;margin:0">TINDAKAN MEDIS</p>
                                <p style="margin:.2rem 0 0;font-size:.875rem;color:#3a1a2e">{{ $record->tindakan_medis }}</p>
                            </div>
                            @endif
                            @if($record->obat)
                            <div class="col-md-6">
                                <p style="font-size:.75rem;font-weight:600;color:#b07a90;margin:0">OBAT</p>
                                <p style="margin:.2rem 0 0;font-size:.875rem;color:#3a1a2e">{{ $record->obat }}</p>
                            </div>
                            @endif
                            @if($record->catatan_dokter)
                            <div class="col-12">
                                <p style="font-size:.75rem;font-weight:600;color:#b07a90;margin:0">CATATAN DOKTER</p>
                                <p style="margin:.2rem 0 0;font-size:.875rem;color:#5a2040;font-style:italic">{{ $record->catatan_dokter }}</p>
                            </div>
                            @endif
                        </div>
                    </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>

    {{-- Vaccinations Tab --}}
    <div class="tab-pane fade" id="tab-vaccination">
        <div class="card" style="border-radius:0 14px 14px 14px">
            <div class="d-flex justify-content-between align-items-center p-3"
                 style="border-bottom:1px solid #f0d6e4">
                <span style="font-weight:600;font-size:.875rem;color:#2d0a1e">Riwayat Vaksinasi</span>
                <a href="{{ route('vaccinations.create', $pet->id_pet) }}" class="btn btn-sm btn-primary">
                    <i class="bi bi-plus-circle me-1"></i>Tambah Vaksin
                </a>
            </div>
            @if($pet->vaccinations->isEmpty())
                <div class="empty-state">
                    <i class="bi bi-shield"></i>
                    <h6>Belum ada data vaksinasi</h6>
                    <p>Tambahkan jadwal vaksin untuk {{ $pet->nama_hewan }}</p>
                </div>
            @else
                <div class="table-responsive">
                    <table class="table mb-0">
                        <thead>
                            <tr>
                                <th>Nama Vaksin</th>
                                <th>Tgl. Vaksin</th>
                                <th>Vaksin Berikutnya</th>
                                <th>Status</th>
                                <th>Keterangan</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($pet->vaccinations as $vac)
                            @php $sc = ['Sudah'=>['#e8f5e9','#2e7d32'],'Belum'=>['#fdecea','#b71c1c'],'Terjadwal'=>['#fff8e1','#e65100']] @endphp
                            <tr>
                                <td style="font-weight:600;color:#2d0a1e">{{ $vac->nama_vaksin }}</td>
                                <td style="color:#3a1a2e">{{ $vac->tanggal_vaksin->format('d M Y') }}</td>
                                <td>
                                    @if($vac->vaksin_berikutnya)
                                        <span style="{{ $vac->vaksin_berikutnya->isPast() && $vac->status !== 'Sudah' ? 'color:#b71c1c;font-weight:600' : 'color:#3a1a2e' }}">
                                            {{ $vac->vaksin_berikutnya->format('d M Y') }}
                                        </span>
                                        @if($vac->vaksin_berikutnya->isPast() && $vac->status !== 'Sudah')
                                            <span class="badge ms-1" style="background:#fdecea;color:#b71c1c;font-size:.7rem">Terlambat</span>
                                        @endif
                                    @else
                                        <span style="color:#b07a90">—</span>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge" style="background:{{ ($sc[$vac->status] ?? ['#fdf5f8','#5a2040'])[0] }};color:{{ ($sc[$vac->status] ?? ['#fdf5f8','#5a2040'])[1] }}">
                                        {{ $vac->status }}
                                    </span>
                                </td>
                                <td style="color:#5a2040;font-size:.85rem">{{ $vac->keterangan ?? '—' }}</td>
                                <td>
                                    <div class="d-flex gap-1 justify-content-center">
                                        <a href="{{ route('vaccinations.edit', [$pet->id_pet, $vac->id]) }}"
                                           class="btn btn-sm" style="background:#fff8e1;color:#e65100;border:none">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <form method="POST"
                                              action="{{ route('vaccinations.destroy', [$pet->id_pet, $vac->id]) }}"
                                              onsubmit="return confirm('Hapus data vaksin ini?')">
                                            @csrf @method('DELETE')
                                            <button class="btn btn-sm" style="background:#fdecea;color:#b71c1c;border:none">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
</div>

<style>
#petTabs .nav-link.active {
    background: #fff;
    color: #c2185b !important;
    border-bottom: 2px solid #c2185b;
    margin-bottom: -2px;
}
#petTabs .nav-link:hover:not(.active) { background: #fdf5f8; }
</style>
@endsection
