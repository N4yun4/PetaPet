@extends('layouts.app')
@section('title', 'Masuk')

@section('content')
<div style="min-height:100vh;background:linear-gradient(145deg,#1a0814 0%,#3d1535 50%,#c2185b 100%);display:flex;align-items:center;justify-content:center;padding:1.5rem;">
    <div style="width:100%;max-width:400px;">

        <div class="text-center mb-4">
            <div style="width:56px;height:56px;background:rgba(255,255,255,.12);border-radius:14px;display:inline-flex;align-items:center;justify-content:center;margin-bottom:.85rem;backdrop-filter:blur(8px);">
                <i class="bi bi-heart-pulse-fill text-white" style="font-size:1.5rem"></i>
            </div>
            <h4 style="color:#fff;font-weight:700;margin:0;letter-spacing:-.4px">PetaPet</h4>
            <p style="color:rgba(255,255,255,.5);font-size:.82rem;margin:.2rem 0 0">Catatan Kesehatan Hewan Peliharaan</p>
        </div>

        <div style="background:#fff;border-radius:18px;padding:2rem;box-shadow:0 20px 60px rgba(0,0,0,.25);">
            <h5 style="font-weight:700;margin-bottom:.25rem;color:#2d0a1e">Selamat datang</h5>
            <p style="color:#9a5a72;font-size:.85rem;margin-bottom:1.5rem">Masuk ke akun PetaPet Anda</p>

            @if($errors->any())
                <div class="alert alert-danger py-2 mb-3">
                    <i class="bi bi-exclamation-circle me-1"></i>{{ $errors->first() }}
                </div>
            @endif
            @if(session('success'))
                <div class="alert alert-success py-2 mb-3">
                    <i class="bi bi-check-circle me-1"></i>{{ session('success') }}
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email"
                           class="form-control @error('email') is-invalid @enderror"
                           placeholder="email@contoh.com"
                           value="{{ old('email') }}" required autofocus>
                </div>
                <div class="mb-4">
                    <label class="form-label">Password</label>
                    <input type="password" name="password"
                           class="form-control @error('password') is-invalid @enderror"
                           placeholder="••••••••" required>
                </div>
                <div class="d-flex align-items-center justify-content-between mb-4">
                    <div class="form-check mb-0">
                        <input type="checkbox" class="form-check-input" name="remember" id="remember"
                               style="border-color:#c2185b">
                        <label class="form-check-label" for="remember"
                               style="font-size:.83rem;color:#7a3a5a">Ingat saya</label>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary w-100 py-2" style="font-weight:600;font-size:.9rem;">
                    Masuk
                </button>
            </form>
        </div>

        <p class="text-center mt-3" style="color:rgba(255,255,255,.5);font-size:.83rem">
            Belum punya akun?
            <a href="{{ route('register') }}" style="color:rgba(255,255,255,.85);font-weight:600;text-decoration:none">Daftar sekarang</a>
        </p>
    </div>
</div>
@endsection
