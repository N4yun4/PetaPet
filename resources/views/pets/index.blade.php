@extends('layouts.app')
@section('title', 'Hewan Peliharaan')
@section('page-title', 'Hewan Peliharaan')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h5 style="font-weight:700;margin:0;color:#2d0a1e">Daftar Hewan</h5>
        <p style="color:#7a3a5a;font-size:.82rem;margin:.2rem 0 0">Kelola semua hewan peliharaan</p>
    </div>
    <a href="{{ route('pets.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1"></i>Tambah Hewan
    </a>
</div>

<div class="card">
    @if($pets->isEmpty())
        <div class="empty-state">
            <i class="bi bi-heart-fill"></i>
            <h6>Belum ada hewan terdaftar</h6>
            <p>Mulai tambahkan hewan peliharaan pertama Anda</p>
            <a href="{{ route('pets.create') }}" class="btn btn-primary btn-sm">
                <i class="bi bi-plus-circle me-1"></i>Tambah Hewan
            </a>
        </div>
    @else
        <div class="table-responsive">
            <table class="table mb-0">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Hewan</th>
                        <th>Jenis</th>
                        <th>Kelamin</th>
                        <th>Umur</th>
                        <th>Berat</th>
                        @if(auth()->user()->isAdmin())<th>Pemilik</th>@endif
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($pets as $i => $pet)
                    <tr>
                        <td style="color:#b07a90;font-size:.78rem">{{ $pets->firstItem() + $i }}</td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                @if($pet->foto)
                                    <img src="{{ Storage::url($pet->foto) }}"
                                         style="width:38px;height:38px;border-radius:9px;object-fit:cover;flex-shrink:0"
                                         alt="{{ $pet->nama_hewan }}">
                                @else
                                    <div style="width:38px;height:38px;border-radius:9px;background:#e8f5e9;display:flex;align-items:center;justify-content:center;flex-shrink:0">
                                        <i class="bi bi-heart-fill" style="color:#c2185b"></i>
                                    </div>
                                @endif
                                <div>
                                    <div style="font-weight:600;font-size:.875rem">{{ $pet->nama_hewan }}</div>
                                    @if($pet->warna)
                                    <div style="font-size:.75rem;color:#b07a90">{{ $pet->warna }}</div>
                                    @endif
                                </div>
                            </div>
                        </td>
                        <td style="color:#3a1a2e">{{ $pet->jenis }}</td>
                        <td>
                            @if($pet->jenis_kelamin === 'Jantan')
                                <span class="badge" style="background:#e3f2fd;color:#1565c0">
                                    <i class="bi bi-gender-male me-1"></i>Jantan
                                </span>
                            @else
                                <span class="badge" style="background:#fce4ec;color:#880e4f">
                                    <i class="bi bi-gender-female me-1"></i>Betina
                                </span>
                            @endif
                        </td>
                        <td style="color:#3a1a2e">{{ $pet->umur ? $pet->umur.' bln' : '—' }}</td>
                        <td style="color:#3a1a2e">{{ $pet->berat ? $pet->berat.' kg' : '—' }}</td>
                        @if(auth()->user()->isAdmin())
                        <td style="font-size:.82rem;color:#7a3a5a">{{ $pet->user->name ?? '—' }}</td>
                        @endif
                        <td>
                            <div class="d-flex gap-1 justify-content-center">
                                <a href="{{ route('pets.show', $pet->id_pet) }}"
                                   class="btn btn-sm" style="background:#fdf0f5;color:#c2185b;border:none" title="Detail">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="{{ route('pets.edit', $pet->id_pet) }}"
                                   class="btn btn-sm" style="background:#fff8e1;color:#e65100;border:none" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form method="POST" action="{{ route('pets.destroy', $pet->id_pet) }}"
                                      onsubmit="return confirm('Hapus {{ $pet->nama_hewan }}?')">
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
        @if($pets->hasPages())
        <div class="p-3 border-top" style="border-color:#f0d6e4!important">
            {{ $pets->links() }}
        </div>
        @endif
    @endif
</div>
@endsection
