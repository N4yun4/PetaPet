@extends('layouts.app')
@section('title', 'Tambah Catatan Kesehatan')
@section('page-title', 'Tambah Catatan Kesehatan')

@section('content')
<div class="d-flex align-items-center gap-2 mb-4">
    <a href="{{ route('health-records.index', $pet->id_pet) }}" class="btn btn-sm"
       style="background:#fdf5f8;color:#c2185b;border:1px solid #f0d6e4">
        <i class="bi bi-arrow-left"></i>
    </a>
    <div>
        <h5 style="font-weight:700;margin:0;color:#2d0a1e">Catatan Kesehatan Baru</h5>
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
    <div class="col-lg-9">
        <div class="card">
            <div class="card-header">
                <i class="bi bi-clipboard2-plus me-2"></i>Form Catatan Kesehatan
            </div>
            <div class="card-body" style="padding:1.5rem">
                <form method="POST" action="{{ route('health-records.store', $pet->id_pet) }}">
                    @csrf
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label" style="font-weight:600;font-size:.875rem;color:#3a1a2e">
                                Tanggal Pemeriksaan <span style="color:#e53935">*</span>
                            </label>
                            <input type="date" name="tanggal_pemeriksaan"
                                   class="form-control @error('tanggal_pemeriksaan') is-invalid @enderror"
                                   value="{{ old('tanggal_pemeriksaan', date('Y-m-d')) }}" required>
                            @error('tanggal_pemeriksaan')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" style="font-weight:600;font-size:.875rem;color:#3a1a2e">
                                Status Kesehatan <span style="color:#e53935">*</span>
                            </label>
                            <select name="status_kesehatan"
                                    class="form-select @error('status_kesehatan') is-invalid @enderror" required>
                                <option value="">-- Pilih Status --</option>
                                @foreach(['Sehat','Sakit','Dalam Perawatan'] as $s)
                                    <option value="{{ $s }}" {{ old('status_kesehatan') === $s ? 'selected' : '' }}>{{ $s }}</option>
                                @endforeach
                            </select>
                            @error('status_kesehatan')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-12">
                            <label class="form-label" style="font-weight:600;font-size:.875rem;color:#3a1a2e">
                                Keluhan <span style="color:#e53935">*</span>
                            </label>
                            <textarea name="keluhan" rows="3"
                                      class="form-control @error('keluhan') is-invalid @enderror"
                                      placeholder="Deskripsikan keluhan atau gejala yang dialami hewan" required>{{ old('keluhan') }}</textarea>
                            @error('keluhan')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-12">
                            <label class="form-label" style="font-weight:600;font-size:.875rem;color:#3a1a2e">
                                Diagnosis
                            </label>
                            <textarea name="diagnosis" rows="2"
                                      class="form-control @error('diagnosis') is-invalid @enderror"
                                      placeholder="Hasil diagnosis dokter">{{ old('diagnosis') }}</textarea>
                            @error('diagnosis')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-12">
                            <label class="form-label" style="font-weight:600;font-size:.875rem;color:#3a1a2e">
                                Tindakan Medis
                            </label>
                            <textarea name="tindakan_medis" rows="2"
                                      class="form-control @error('tindakan_medis') is-invalid @enderror"
                                      placeholder="Tindakan medis yang dilakukan">{{ old('tindakan_medis') }}</textarea>
                            @error('tindakan_medis')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" style="font-weight:600;font-size:.875rem;color:#3a1a2e">
                                Obat yang Diberikan
                            </label>
                            <input type="text" name="obat"
                                   class="form-control @error('obat') is-invalid @enderror"
                                   value="{{ old('obat') }}" placeholder="Nama obat / dosis">
                            @error('obat')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-12">
                            <label class="form-label" style="font-weight:600;font-size:.875rem;color:#3a1a2e">
                                Catatan Dokter
                            </label>
                            <textarea name="catatan_dokter" rows="2"
                                      class="form-control @error('catatan_dokter') is-invalid @enderror"
                                      placeholder="Catatan tambahan dari dokter">{{ old('catatan_dokter') }}</textarea>
                            @error('catatan_dokter')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>

                    <div style="border-top:1px solid #f0d6e4;margin:1.5rem 0"></div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-circle me-1"></i>Simpan Catatan
                        </button>
                        <a href="{{ route('health-records.index', $pet->id_pet) }}" class="btn btn-sm"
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
