@extends('layouts.app')
@section('title', 'Edit Pengguna')
@section('page-title', 'Edit Pengguna')

@section('content')
<div class="d-flex align-items-center gap-2 mb-4">
    <a href="{{ route('users.index') }}" class="btn btn-sm"
       style="background:#fdf5f8;color:#c2185b;border:1px solid #f0d6e4">
        <i class="bi bi-arrow-left"></i>
    </a>
    <div>
        <h5 style="font-weight:700;margin:0;color:#2d0a1e">Edit: {{ $user->name }}</h5>
        <p style="color:#7a3a5a;font-size:.82rem;margin:.2rem 0 0">Perbarui data pengguna</p>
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
                <i class="bi bi-person-gear me-2"></i>Edit Data Pengguna
            </div>
            <div class="card-body" style="padding:1.5rem">
                <form method="POST" action="{{ route('users.update', $user->id) }}">
                    @csrf @method('PUT')
                    <div class="mb-3">
                        <label class="form-label" style="font-weight:600;font-size:.875rem;color:#3a1a2e">
                            Nama Lengkap <span style="color:#e53935">*</span>
                        </label>
                        <input type="text" name="name"
                               class="form-control @error('name') is-invalid @enderror"
                               value="{{ old('name', $user->name) }}" required>
                        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label" style="font-weight:600;font-size:.875rem;color:#3a1a2e">
                            Email <span style="color:#e53935">*</span>
                        </label>
                        <input type="email" name="email"
                               class="form-control @error('email') is-invalid @enderror"
                               value="{{ old('email', $user->email) }}" required>
                        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label" style="font-weight:600;font-size:.875rem;color:#3a1a2e">
                            Role <span style="color:#e53935">*</span>
                        </label>
                        <select name="role" class="form-select @error('role') is-invalid @enderror" required>
                            <option value="owner" {{ old('role', $user->role) === 'owner' ? 'selected' : '' }}>Owner (Pemilik Hewan)</option>
                            <option value="admin" {{ old('role', $user->role) === 'admin' ? 'selected' : '' }}>Admin</option>
                        </select>
                        @error('role')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div style="border-top:1px solid #f0d6e4;margin:1.25rem 0"></div>
                    <p style="font-size:.82rem;color:#b07a90;margin:0 0 .75rem">
                        <i class="bi bi-info-circle me-1"></i>Kosongkan password jika tidak ingin mengubah
                    </p>

                    <div class="mb-3">
                        <label class="form-label" style="font-weight:600;font-size:.875rem;color:#3a1a2e">
                            Password Baru
                        </label>
                        <input type="password" name="password"
                               class="form-control @error('password') is-invalid @enderror"
                               placeholder="Minimal 6 karakter">
                        @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-4">
                        <label class="form-label" style="font-weight:600;font-size:.875rem;color:#3a1a2e">
                            Konfirmasi Password Baru
                        </label>
                        <input type="password" name="password_confirmation"
                               class="form-control" placeholder="Ulangi password baru">
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-circle me-1"></i>Simpan Perubahan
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
