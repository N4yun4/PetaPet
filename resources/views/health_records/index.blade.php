@extends('layouts.app')
@section('title', 'Catatan Kesehatan')
@section('page-title', 'Catatan Kesehatan')

@section('content')
<div class="d-flex align-items-center gap-2 mb-4">
    <a href="{{ route('pets.show', $pet->id_pet) }}" class="btn btn-sm"
       style="background:#fdf5f8;color:#c2185b;border:1px solid #f0d6e4">
        <i class="bi bi-arrow-left"></i>
    </a>
    <div class="flex-grow-1">
        <h5 style="font-weight:700;margin:0;color:#2d0a1e">Catatan Kesehatan: {{ $pet->nama_hewan }}</h5>
        <p style="color:#7a3a5a;font-size:.82rem;margin:.2rem 0 0">{{ $pet->jenis }} &bull; {{ $pet->jenis_kelamin }}</p>
    </div>
    <a href="{{ route('health-records.create', $pet->id_pet) }}" class="btn btn-primary btn-sm">
        <i class="bi bi-plus-circle me-1"></i>Tambah Catatan
    </a>
</div>

<div class="card">
    @if($records->isEmpty())
        <div class="empty-state">
            <i class="bi bi-clipboard2"></i>
            <h6>Belum ada catatan kesehatan</h6>
            <p>Catat pemeriksaan pertama untuk {{ $pet->nama_hewan }}</p>
            <a href="{{ route('health-records.create', $pet->id_pet) }}" class="btn btn-primary btn-sm">
                <i class="bi bi-plus-circle me-1"></i>Tambah Sekarang
            </a>
        </div>
    @else
        <div class="table-responsive">
            <table class="table mb-0">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Keluhan</th>
                        <th>Diagnosis</th>
                        <th>Obat</th>
                        <th>Status</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($records as $record)
                    @php
                        $statusStyle = match($record->status_kesehatan) {
                            'Sehat'           => 'background:#e8f5e9;color:#2e7d32',
                            'Sakit'           => 'background:#fdecea;color:#b71c1c',
                            'Dalam Perawatan' => 'background:#fff8e1;color:#e65100',
                            default           => 'background:#fdf5f8;color:#5a2040'
                        };
                    @endphp
                    <tr>
                        <td style="color:#3a1a2e;white-space:nowrap">{{ $record->tanggal_pemeriksaan->format('d M Y') }}</td>
                        <td style="max-width:200px;color:#3a1a2e" class="text-truncate">{{ $record->keluhan }}</td>
                        <td style="max-width:180px;color:#5a2040" class="text-truncate">{{ $record->diagnosis ?? '—' }}</td>
                        <td style="color:#5a2040">{{ $record->obat ?? '—' }}</td>
                        <td>
                            <span class="badge" style="{{ $statusStyle }};font-size:.75rem;padding:.35rem .65rem">
                                {{ $record->status_kesehatan }}
                            </span>
                        </td>
                        <td>
                            <div class="d-flex gap-1 justify-content-center">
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
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @if($records->hasPages())
        <div class="p-3 border-top" style="border-color:#f0d6e4!important">
            {{ $records->links() }}
        </div>
        @endif
    @endif
</div>
@endsection
