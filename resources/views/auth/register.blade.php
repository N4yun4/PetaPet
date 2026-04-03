@extends('layouts.app')
@section('title', 'Daftar Akun')

@section('content')
<div style="min-height:100vh;background:linear-gradient(145deg,#1a0814 0%,#3d1535 50%,#c2185b 100%);display:flex;align-items:center;justify-content:center;padding:1.5rem;">
    <div style="width:100%;max-width:420px;">

        <div class="text-center mb-4">
            <div style="width:56px;height:56px;background:rgba(255,255,255,.12);border-radius:14px;display:inline-flex;align-items:center;justify-content:center;margin-bottom:.85rem;backdrop-filter:blur(8px);">
                <i class="bi bi-heart-pulse-fill text-white" style="font-size:1.5rem"></i>
            </div>
            <h4 style="color:#fff;font-weight:700;margin:0;letter-spacing:-.4px">PetaPet</h4>
            <p style="color:rgba(255,255,255,.5);font-size:.82rem;margin:.2rem 0 0">Catatan Kesehatan Hewan Peliharaan</p>
        </div>

        <div style="background:#fff;border-radius:18px;padding:2rem;box-shadow:0 20px 60px rgba(0,0,0,.25);">
            <h5 style="font-weight:700;margin-bottom:.25rem;color:#2d0a1e">Buat akun baru</h5>
            <p style="color:#9a5a72;font-size:.85rem;margin-bottom:1.5rem">Isi data di bawah untuk mendaftar</p>

            @if($errors->any())
                <div class="alert alert-danger py-2 mb-3">
                    <i class="bi bi-exclamation-circle me-1"></i>{{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('register') }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Nama Lengkap</label>
                    <input type="text" name="name"
                           class="form-control @error('name') is-invalid @enderror"
                           placeholder="Nama lengkap Anda"
                           value="{{ old('name') }}" required autofocus>
                    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email"
                           class="form-control @error('email') is-invalid @enderror"
                           placeholder="email@contoh.com"
                           value="{{ old('email') }}" required>
                    @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input type="password" name="password"
                           class="form-control @error('password') is-invalid @enderror"
                           placeholder="Minimal 6 karakter" required>
                    @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="mb-4">
                    <label class="form-label">Konfirmasi Password</label>
                    <input type="password" name="password_confirmation"
                           class="form-control"
                           placeholder="Ulangi password" required>
                </div>
                <button type="submit" class="btn btn-primary w-100 py-2" style="font-weight:600;font-size:.9rem;">
                    Buat Akun
                </button>
            </form>
        </div>

        <p class="text-center mt-3" style="color:rgba(255,255,255,.5);font-size:.83rem">
            Sudah punya akun?
            <a href="{{ route('login') }}" style="color:rgba(255,255,255,.85);font-weight:600;text-decoration:none">Masuk di sini</a>
        </p>
    </div>
</div>
@endsection
