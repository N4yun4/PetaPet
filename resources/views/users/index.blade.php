@extends('layouts.app')
@section('title', 'Manajemen Pengguna')
@section('page-title', 'Manajemen Pengguna')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h5 style="font-weight:700;margin:0;color:#2d0a1e">Daftar Pengguna</h5>
        <p style="color:#7a3a5a;font-size:.82rem;margin:.2rem 0 0">Kelola semua akun pengguna sistem</p>
    </div>
    <a href="{{ route('users.create') }}" class="btn btn-primary">
        <i class="bi bi-person-plus me-1"></i>Tambah Pengguna
    </a>
</div>

<div class="card">
    @if($users->isEmpty())
        <div class="empty-state">
            <i class="bi bi-people"></i>
            <h6>Belum ada pengguna terdaftar</h6>
            <p>Tambahkan akun pengguna baru</p>
        </div>
    @else
        <div class="table-responsive">
            <table class="table mb-0">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Pengguna</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Total Hewan</th>
                        <th>Terdaftar</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($users as $i => $user)
                    <tr>
                        <td style="color:#b07a90;font-size:.78rem">{{ $users->firstItem() + $i }}</td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <div class="d-flex align-items-center justify-content-center text-white fw-bold"
                                     style="width:36px;height:36px;border-radius:9px;font-size:.85rem;flex-shrink:0;background:{{ $user->isAdmin() ? '#7b1fa2' : '#c2185b' }}">
                                    {{ strtoupper(substr($user->name, 0, 1)) }}
                                </div>
                                <div>
                                    <div style="font-weight:600;font-size:.875rem;color:#2d0a1e">{{ $user->name }}</div>
                                    @if($user->id === auth()->id())
                                        <div style="font-size:.75rem;color:#b07a90">Anda</div>
                                    @endif
                                </div>
                            </div>
                        </td>
                        <td style="color:#5a2040;font-size:.875rem">{{ $user->email }}</td>
                        <td>
                            @if($user->isAdmin())
                                <span class="badge" style="background:#f3e5f5;color:#6a1b9a;padding:.35rem .7rem;font-size:.75rem">
                                    <i class="bi bi-shield-fill me-1"></i>Admin
                                </span>
                            @else
                                <span class="badge" style="background:#e8f5e9;color:#2e7d32;padding:.35rem .7rem;font-size:.75rem">
                                    <i class="bi bi-person-fill me-1"></i>Owner
                                </span>
                            @endif
                        </td>
                        <td style="color:#3a1a2e">{{ $user->pets()->count() }}</td>
                        <td style="color:#b07a90;font-size:.82rem">{{ $user->created_at->format('d M Y') }}</td>
                        <td>
                            <div class="d-flex gap-1 justify-content-center">
                                <a href="{{ route('users.edit', $user->id) }}"
                                   class="btn btn-sm" style="background:#fff8e1;color:#e65100;border:none" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                @if($user->id !== auth()->id())
                                <form method="POST" action="{{ route('users.destroy', $user->id) }}"
                                      onsubmit="return confirm('Hapus pengguna {{ $user->name }}?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm" style="background:#fdecea;color:#b71c1c;border:none" title="Hapus">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @if($users->hasPages())
        <div class="p-3 border-top" style="border-color:#f0d6e4!important">
            {{ $users->links() }}
        </div>
        @endif
    @endif
</div>
@endsection
