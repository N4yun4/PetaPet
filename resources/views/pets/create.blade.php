@extends('layouts.app')
@section('title', 'Tambah Hewan')
@section('page-title', 'Tambah Hewan')

@section('content')
<div class="d-flex align-items-center gap-2 mb-4">
    <a href="{{ route('pets.index') }}" class="btn btn-sm"
       style="background:#fdf5f8;color:#c2185b;border:1px solid #f0d6e4">
        <i class="bi bi-arrow-left"></i>
    </a>
    <div>
        <h5 style="font-weight:700;margin:0;color:#2d0a1e">Tambah Hewan Peliharaan</h5>
        <p style="color:#7a3a5a;font-size:.82rem;margin:.2rem 0 0">Isi data hewan peliharaan baru</p>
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
                <i class="bi bi-heart-fill me-2"></i>Data Hewan
            </div>
            <div class="card-body" style="padding:1.5rem">
                <form method="POST" action="{{ route('pets.store') }}" enctype="multipart/form-data" id="petForm">
                    @csrf
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label" style="font-weight:600;font-size:.875rem;color:#3a1a2e">
                                Nama Hewan <span style="color:#e53935">*</span>
                            </label>
                            <input type="text" name="nama_hewan"
                                   class="form-control @error('nama_hewan') is-invalid @enderror"
                                   value="{{ old('nama_hewan') }}" placeholder="contoh: Milo" required autofocus>
                            @error('nama_hewan')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" style="font-weight:600;font-size:.875rem;color:#3a1a2e">
                                Jenis Hewan <span style="color:#e53935">*</span>
                            </label>
                            <input type="text" name="jenis"
                                   class="form-control @error('jenis') is-invalid @enderror"
                                   value="{{ old('jenis') }}" placeholder="contoh: Kucing, Anjing, Kelinci" required>
                            @error('jenis')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" style="font-weight:600;font-size:.875rem;color:#3a1a2e">
                                Jenis Kelamin <span style="color:#e53935">*</span>
                            </label>
                            <select name="jenis_kelamin"
                                    class="form-select @error('jenis_kelamin') is-invalid @enderror" required>
                                <option value="">-- Pilih --</option>
                                <option value="Jantan" {{ old('jenis_kelamin') === 'Jantan' ? 'selected' : '' }}>Jantan</option>
                                <option value="Betina" {{ old('jenis_kelamin') === 'Betina' ? 'selected' : '' }}>Betina</option>
                            </select>
                            @error('jenis_kelamin')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" style="font-weight:600;font-size:.875rem;color:#3a1a2e">
                                Umur (bulan)
                            </label>
                            <input type="number" name="umur"
                                   class="form-control @error('umur') is-invalid @enderror"
                                   value="{{ old('umur') }}" placeholder="contoh: 12" min="0">
                            @error('umur')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" style="font-weight:600;font-size:.875rem;color:#3a1a2e">
                                Tanggal Lahir
                            </label>
                            <input type="date" name="tanggal_lahir"
                                   class="form-control @error('tanggal_lahir') is-invalid @enderror"
                                   value="{{ old('tanggal_lahir') }}">
                            @error('tanggal_lahir')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" style="font-weight:600;font-size:.875rem;color:#3a1a2e">
                                Warna
                            </label>
                            <input type="text" name="warna"
                                   class="form-control @error('warna') is-invalid @enderror"
                                   value="{{ old('warna') }}" placeholder="contoh: Oranye putih">
                            @error('warna')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" style="font-weight:600;font-size:.875rem;color:#3a1a2e">
                                Berat Badan (kg)
                            </label>
                            <input type="number" name="berat" step="0.01"
                                   class="form-control @error('berat') is-invalid @enderror"
                                   value="{{ old('berat') }}" placeholder="contoh: 3.50" min="0">
                            @error('berat')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" style="font-weight:600;font-size:.875rem;color:#3a1a2e">
                                Foto Hewan
                            </label>
                            <div style="border:2px dashed #e8c0d4;border-radius:10px;padding:1rem;text-align:center;cursor:pointer;transition:border-color .2s"
                                 onclick="document.getElementById('fotoInput').click()"
                                 id="fotoDropzone">
                                <div id="fotoPreviewWrap" style="display:none;margin-bottom:.5rem">
                                    <img id="fotoPreview" src="#" alt="Preview"
                                         style="max-height:100px;border-radius:8px;object-fit:cover">
                                </div>
                                <div id="fotoPlaceholder">
                                    <i class="bi bi-camera" style="font-size:1.5rem;color:#b07a90"></i>
                                    <p style="margin:.3rem 0 0;font-size:.82rem;color:#b07a90">Klik untuk pilih foto</p>
                                    <p style="margin:0;font-size:.75rem;color:#b0bbb1">JPG/PNG, maks. 2MB</p>
                                </div>
                            </div>
                            <input type="file" name="foto" id="fotoInput"
                                   class="@error('foto') is-invalid @enderror"
                                   accept="image/jpg,image/jpeg,image/png" style="display:none"
                                   onchange="previewFoto(this)">
                            @error('foto')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                        </div>
                    </div>

                    <div style="border-top:1px solid #f0d6e4;margin:1.5rem 0"></div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-circle me-1"></i>Simpan Hewan
                        </button>
                        <a href="{{ route('pets.index') }}" class="btn btn-sm"
                           style="background:#fdf5f8;color:#5a2040;border:1px solid #f0d6e4;padding:.5rem 1rem">
                            Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
function previewFoto(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = e => {
            document.getElementById('fotoPreview').src = e.target.result;
            document.getElementById('fotoPreviewWrap').style.display = 'block';
            document.getElementById('fotoPlaceholder').style.display = 'none';
        };
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
@endsection
