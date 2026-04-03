@extends('layouts.app')
@section('title', 'Edit Hewan')
@section('page-title', 'Edit Hewan')

@section('content')
<div class="d-flex align-items-center gap-2 mb-4">
    <a href="{{ route('pets.show', $pet->id_pet) }}" class="btn btn-sm"
       style="background:#fdf5f8;color:#c2185b;border:1px solid #f0d6e4">
        <i class="bi bi-arrow-left"></i>
    </a>
    <div>
        <h5 style="font-weight:700;margin:0;color:#2d0a1e">Edit: {{ $pet->nama_hewan }}</h5>
        <p style="color:#7a3a5a;font-size:.82rem;margin:.2rem 0 0">Perbarui data hewan peliharaan</p>
    </div>
</div>

@if($errors->any())
<div class="alert alert-danger py-2 mb-3">
    <i class="bi bi-exclamation-circle me-1"></i>{{ $errors->first() }}
</div>
@endif

<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <i class="bi bi-pencil-square me-2"></i>Edit Data Hewan
            </div>
            <div class="card-body" style="padding:1.5rem">
                <form method="POST" action="{{ route('pets.update', $pet->id_pet) }}" enctype="multipart/form-data">
                    @csrf @method('PUT')
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label" style="font-weight:600;font-size:.875rem;color:#3a1a2e">
                                Nama Hewan <span style="color:#e53935">*</span>
                            </label>
                            <input type="text" name="nama_hewan"
                                   class="form-control @error('nama_hewan') is-invalid @enderror"
                                   value="{{ old('nama_hewan', $pet->nama_hewan) }}" required>
                            @error('nama_hewan')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" style="font-weight:600;font-size:.875rem;color:#3a1a2e">
                                Jenis Hewan <span style="color:#e53935">*</span>
                            </label>
                            <input type="text" name="jenis"
                                   class="form-control @error('jenis') is-invalid @enderror"
                                   value="{{ old('jenis', $pet->jenis) }}" required>
                            @error('jenis')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" style="font-weight:600;font-size:.875rem;color:#3a1a2e">
                                Jenis Kelamin <span style="color:#e53935">*</span>
                            </label>
                            <select name="jenis_kelamin"
                                    class="form-select @error('jenis_kelamin') is-invalid @enderror" required>
                                <option value="Jantan" {{ old('jenis_kelamin', $pet->jenis_kelamin) === 'Jantan' ? 'selected' : '' }}>Jantan</option>
                                <option value="Betina" {{ old('jenis_kelamin', $pet->jenis_kelamin) === 'Betina' ? 'selected' : '' }}>Betina</option>
                            </select>
                            @error('jenis_kelamin')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" style="font-weight:600;font-size:.875rem;color:#3a1a2e">
                                Umur (bulan)
                            </label>
                            <input type="number" name="umur"
                                   class="form-control @error('umur') is-invalid @enderror"
                                   value="{{ old('umur', $pet->umur) }}" min="0">
                            @error('umur')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" style="font-weight:600;font-size:.875rem;color:#3a1a2e">
                                Tanggal Lahir
                            </label>
                            <input type="date" name="tanggal_lahir"
                                   class="form-control @error('tanggal_lahir') is-invalid @enderror"
                                   value="{{ old('tanggal_lahir', $pet->tanggal_lahir?->format('Y-m-d')) }}">
                            @error('tanggal_lahir')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" style="font-weight:600;font-size:.875rem;color:#3a1a2e">
                                Warna
                            </label>
                            <input type="text" name="warna"
                                   class="form-control @error('warna') is-invalid @enderror"
                                   value="{{ old('warna', $pet->warna) }}">
                            @error('warna')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" style="font-weight:600;font-size:.875rem;color:#3a1a2e">
                                Berat Badan (kg)
                            </label>
                            <input type="number" name="berat" step="0.01"
                                   class="form-control @error('berat') is-invalid @enderror"
                                   value="{{ old('berat', $pet->berat) }}" min="0">
                            @error('berat')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" style="font-weight:600;font-size:.875rem;color:#3a1a2e">
                                Foto Hewan
                            </label>
                            @if($pet->foto)
                            <div style="margin-bottom:.75rem;padding:.75rem;background:#fef5f8;border-radius:10px;border:1px solid #f0d6e4">
                                <div class="d-flex align-items-center gap-2">
                                    <img src="{{ Storage::url($pet->foto) }}"
                                         style="width:56px;height:56px;border-radius:8px;object-fit:cover" alt="Foto saat ini">
                                    <div>
                                        <div style="font-size:.82rem;font-weight:600;color:#3a1a2e">Foto saat ini</div>
                                        <div style="font-size:.75rem;color:#b07a90">Upload baru untuk mengganti</div>
                                    </div>
                                </div>
                            </div>
                            @endif
                            <input type="file" name="foto"
                                   class="form-control @error('foto') is-invalid @enderror"
                                   accept="image/jpg,image/jpeg,image/png">
                            <small style="color:#b07a90;font-size:.78rem">Kosongkan jika tidak ingin mengubah foto</small>
                            @error('foto')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>

                    <div style="border-top:1px solid #f0d6e4;margin:1.5rem 0"></div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-circle me-1"></i>Simpan Perubahan
                        </button>
                        <a href="{{ route('pets.show', $pet->id_pet) }}" class="btn btn-sm"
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
