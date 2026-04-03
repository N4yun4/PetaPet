@extends('layouts.app')
@section('title', 'Vaksinasi')
@section('page-title', 'Data Vaksinasi')

@section('content')
<div class="d-flex align-items-center gap-2 mb-4">
    <a href="{{ route('pets.show', $pet->id_pet) }}" class="btn btn-sm"
       style="background:#fdf5f8;color:#c2185b;border:1px solid #f0d6e4">
        <i class="bi bi-arrow-left"></i>
    </a>
    <div class="flex-grow-1">
        <h5 style="font-weight:700;margin:0;color:#2d0a1e">Vaksinasi: {{ $pet->nama_hewan }}</h5>
        <p style="color:#7a3a5a;font-size:.82rem;margin:.2rem 0 0">{{ $pet->jenis }} &bull; {{ $pet->jenis_kelamin }}</p>
    </div>
    <a href="{{ route('vaccinations.create', $pet->id_pet) }}" class="btn btn-primary btn-sm">
        <i class="bi bi-plus-circle me-1"></i>Tambah Vaksin
    </a>
</div>

<div class="card">
    @if($vaccinations->isEmpty())
        <div class="empty-state">
            <i class="bi bi-shield-plus-fill"></i>
            <h6>Belum ada data vaksinasi</h6>
            <p>Tambahkan jadwal vaksin untuk {{ $pet->nama_hewan }}</p>
            <a href="{{ route('vaccinations.create', $pet->id_pet) }}" class="btn btn-primary btn-sm">
                <i class="bi bi-plus-circle me-1"></i>Tambah Sekarang
            </a>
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
                    @foreach($vaccinations as $vac)
                    @php
                        $sc = [
                            'Sudah'     => ['background:#e8f5e9;color:#2e7d32'],
                            'Belum'     => ['background:#fdecea;color:#b71c1c'],
                            'Terjadwal' => ['background:#fff8e1;color:#e65100'],
                        ];
                        $badgeStyle = ($sc[$vac->status] ?? ['background:#fdf5f8;color:#5a2040'])[0];
                        $overdue = $vac->vaksin_berikutnya && $vac->vaksin_berikutnya->isPast() && $vac->status !== 'Sudah';
                    @endphp
                    <tr>
                        <td style="font-weight:600;color:#2d0a1e">{{ $vac->nama_vaksin }}</td>
                        <td style="color:#3a1a2e;white-space:nowrap">{{ $vac->tanggal_vaksin->format('d M Y') }}</td>
                        <td style="white-space:nowrap">
                            @if($vac->vaksin_berikutnya)
                                <span style="{{ $overdue ? 'color:#b71c1c;font-weight:600' : 'color:#3a1a2e' }}">
                                    {{ $vac->vaksin_berikutnya->format('d M Y') }}
                                </span>
                                @if($overdue)
                                    <span class="badge ms-1" style="background:#fdecea;color:#b71c1c;font-size:.7rem">Terlambat</span>
                                @endif
                            @else
                                <span style="color:#b07a90">—</span>
                            @endif
                        </td>
                        <td>
                            <span class="badge" style="{{ $badgeStyle }};font-size:.75rem;padding:.35rem .65rem">
                                {{ $vac->status }}
                            </span>
                        </td>
                        <td style="max-width:150px;color:#5a2040;font-size:.85rem" class="text-truncate">
                            {{ $vac->keterangan ?? '—' }}
                        </td>
                        <td>
                            <div class="d-flex gap-1 justify-content-center">
                                <a href="{{ route('vaccinations.edit', [$pet->id_pet, $vac->id]) }}"
                                   class="btn btn-sm" style="background:#fff8e1;color:#e65100;border:none" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form method="POST"
                                      action="{{ route('vaccinations.destroy', [$pet->id_pet, $vac->id]) }}"
                                      onsubmit="return confirm('Hapus data vaksin ini?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm" style="background:#fdecea;color:#b71c1c;border:none" title="Hapus">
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
        @if($vaccinations->hasPages())
        <div class="p-3 border-top" style="border-color:#f0d6e4!important">
            {{ $vaccinations->links() }}
        </div>
        @endif
    @endif
</div>
@endsection
