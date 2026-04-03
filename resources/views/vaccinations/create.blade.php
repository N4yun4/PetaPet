@extends('layouts.app')
@section('title', 'Tambah Vaksinasi')
@section('page-title', 'Tambah Vaksinasi')

@section('content')
<div class="d-flex align-items-center gap-2 mb-4">
    <a href="{{ route('vaccinations.index', $pet->id_pet) }}" class="btn btn-sm"
       style="background:#fdf5f8;color:#c2185b;border:1px solid #f0d6e4">
        <i class="bi bi-arrow-left"></i>
    </a>
    <div>
        <h5 style="font-weight:700;margin:0;color:#2d0a1e">Tambah Vaksinasi</h5>
        <p style="color:#7a3a5a;font-size:.82rem;margin:.2rem 0 0">
            Untuk: <strong>{{ $pet->nama_hewan }}</strong> ({{ $pet->jenis }})
        </p>
    </div>
</div>

@if($errors->any())
<div class="alert alert-danger py-2 mb-3">
    <i class="bi bi-exclamation-circle me-1"></i>{{ $errors->first() }}
</div>
@endif

<div class="row">
    <div class="col-lg-7">
        <div class="card">
            <div class="card-header">
                <i class="bi bi-shield-plus me-2"></i>Form Vaksinasi
            </div>
            <div class="card-body" style="padding:1.5rem">
                <form method="POST" action="{{ route('vaccinations.store', $pet->id_pet) }}">
                    @csrf
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label" style="font-weight:600;font-size:.875rem;color:#3a1a2e">
                                Nama Vaksin <span style="color:#e53935">*</span>
                            </label>
                            <input type="text" name="nama_vaksin"
                                   class="form-control @error('nama_vaksin') is-invalid @enderror"
                                   value="{{ old('nama_vaksin') }}"
                                   placeholder="contoh: Rabies, Distemper, FCV" required autofocus>
                            @error('nama_vaksin')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" style="font-weight:600;font-size:.875rem;color:#3a1a2e">
                                Tanggal Vaksin <span style="color:#e53935">*</span>
                            </label>
                            <input type="date" name="tanggal_vaksin"
                                   class="form-control @error('tanggal_vaksin') is-invalid @enderror"
                                   value="{{ old('tanggal_vaksin', date('Y-m-d')) }}" required>
                            @error('tanggal_vaksin')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" style="font-weight:600;font-size:.875rem;color:#3a1a2e">
                                Vaksin Berikutnya
                            </label>
                            <input type="date" name="vaksin_berikutnya"
                                   class="form-control @error('vaksin_berikutnya') is-invalid @enderror"
                                   value="{{ old('vaksin_berikutnya') }}">
                            @error('vaksin_berikutnya')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" style="font-weight:600;font-size:.875rem;color:#3a1a2e">
                                Status <span style="color:#e53935">*</span>
                            </label>
                            <select name="status"
                                    class="form-select @error('status') is-invalid @enderror" required>
                                @foreach(['Terjadwal','Sudah','Belum'] as $s)
                                    <option value="{{ $s }}" {{ old('status', 'Terjadwal') === $s ? 'selected' : '' }}>{{ $s }}</option>
                                @endforeach
                            </select>
                            @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-12">
                            <label class="form-label" style="font-weight:600;font-size:.875rem;color:#3a1a2e">
                                Keterangan
                            </label>
                            <textarea name="keterangan" rows="2"
                                      class="form-control @error('keterangan') is-invalid @enderror"
                                      placeholder="Catatan tambahan (opsional)">{{ old('keterangan') }}</textarea>
                            @error('keterangan')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>

                    <div style="border-top:1px solid #f0d6e4;margin:1.5rem 0"></div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-circle me-1"></i>Simpan Vaksinasi
                        </button>
                        <a href="{{ route('vaccinations.index', $pet->id_pet) }}" class="btn btn-sm"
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
