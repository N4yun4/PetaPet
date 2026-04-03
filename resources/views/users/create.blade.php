@extends('layouts.app')
@section('title', 'Tambah Pengguna')
@section('page-title', 'Tambah Pengguna')

@section('content')
<div class="d-flex align-items-center gap-2 mb-4">
    <a href="{{ route('users.index') }}" class="btn btn-sm"
       style="background:#fdf5f8;color:#c2185b;border:1px solid #f0d6e4">
        <i class="bi bi-arrow-left"></i>
    </a>
    <div>
        <h5 style="font-weight:700;margin:0;color:#2d0a1e">Tambah Pengguna Baru</h5>
        <p style="color:#7a3a5a;font-size:.82rem;margin:.2rem 0 0">Buat akun pengguna baru</p>
    </div>
</div>

@if($errors->any())
<div class="alert alert-danger py-2 mb-3">
    <i class="bi bi-exclamation-circle me-1"></i>{{ $errors->first() }}
</div>
@endif

<div class="row">
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header">
                <i class="bi bi-person-plus me-2"></i>Data Pengguna
            </div>
            <div class="card-body" style="padding:1.5rem">
                <form method="POST" action="{{ route('users.store') }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label" style="font-weight:600;font-size:.875rem;color:#3a1a2e">
                            Nama Lengkap <span style="color:#e53935">*</span>
                        </label>
                        <input type="text" name="name"
                               class="form-control @error('name') is-invalid @enderror"
                               value="{{ old('name') }}" placeholder="Nama lengkap" required autofocus>
                        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label" style="font-weight:600;font-size:.875rem;color:#3a1a2e">
                            Email <span style="color:#e53935">*</span>
                        </label>
                        <input type="email" name="email"
                               class="form-control @error('email') is-invalid @enderror"
                               value="{{ old('email') }}" placeholder="email@contoh.com" required>
                        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label" style="font-weight:600;font-size:.875rem;color:#3a1a2e">
                            Role <span style="color:#e53935">*</span>
                        </label>
                        <select name="role" class="form-select @error('role') is-invalid @enderror" required>
                            <option value="owner" {{ old('role') === 'owner' ? 'selected' : '' }}>Owner (Pemilik Hewan)</option>
                            <option value="admin" {{ old('role') === 'admin' ? 'selected' : '' }}>Admin</option>
                        </select>
                        @error('role')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div style="border-top:1px solid #f0d6e4;margin:1.25rem 0"></div>

                    <div class="mb-3">
                        <label class="form-label" style="font-weight:600;font-size:.875rem;color:#3a1a2e">
                            Password <span style="color:#e53935">*</span>
                        </label>
                        <input type="password" name="password"
                               class="form-control @error('password') is-invalid @enderror"
                               placeholder="Minimal 6 karakter" required>
                        @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-4">
                        <label class="form-label" style="font-weight:600;font-size:.875rem;color:#3a1a2e">
                            Konfirmasi Password <span style="color:#e53935">*</span>
                        </label>
                        <input type="password" name="password_confirmation"
                               class="form-control" placeholder="Ulangi password" required>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-circle me-1"></i>Simpan Pengguna
                        </button>
                        <a href="{{ route('users.index') }}" class="btn btn-sm"
                           style="background:#fdf5f8;color:#5a2040;border:1px solid #f0d6e4;padding:.5rem 1rem">
                            Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
