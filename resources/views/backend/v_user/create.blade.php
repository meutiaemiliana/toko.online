@extends('backend.v_layouts.app')
@section('content')
<!-- contentAwal -->
<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            <div class="card mb-4">
                <div class="card-header pb-0 d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">{{ $judul }}</h5>
                    <a href="{{ route('backend.user.index') }}" class="btn btn-secondary btn-sm">
                        <i class="fas fa-arrow-left me-1"></i> Kembali
                    </a>
                </div>
                <div class="card-body">
                    <form action="{{ route('backend.user.store') }}" method="post" enctype="multipart/form-data">
                        @csrf
                        <div class="row">
                            <div class="col-md-4">
                                <div class="card">
                                    <div class="card-body text-center">
                                        <div class="profile-picture-container mb-3">
                                            <img src="{{ asset('storage/img-user/img-default.jpg') }}"
                                                class="foto-preview rounded-circle shadow"
                                                id="imagePreview"
                                                style="width: 200px; height: 200px; object-fit: cover;">
                                        </div>

                                        <div class="form-group">
                                            <label for="fotoUpload" class="btn btn-outline-primary btn-sm">
                                                <i class="fas fa-camera me-1"></i> Pilih Foto
                                            </label>
                                            <input type="file" id="fotoUpload" name="foto"
                                                class="d-none @error('foto') is-invalid @enderror"
                                                onchange="previewFoto()">
                                            @error('foto')
                                            <div class="invalid-feedback d-block">{{ $message }}</div>
                                            @enderror
                                            <small class="text-muted d-block mt-2">Format: JPG, PNG (Max 2MB)</small>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-8">
                                <div class="card">
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label>Nama Lengkap</label>
                                                    <input type="text" name="nama" value="{{ old('nama') }}"
                                                        class="form-control @error('nama') is-invalid @enderror"
                                                        placeholder="Masukkan Nama">
                                                    @error('nama')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>

                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label>Email</label>
                                                    <input type="email" name="email" value="{{ old('email') }}"
                                                        class="form-control @error('email') is-invalid @enderror"
                                                        placeholder="Masukkan Email">
                                                    @error('email')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row mt-3">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label>Nomor HP</label>
                                                    <input type="text" name="hp" value="{{ old('hp') }}"
                                                        onkeypress="return hanyaAngka(event)"
                                                        class="form-control @error('hp') is-invalid @enderror"
                                                        placeholder="Masukkan Nomor HP">
                                                    @error('hp')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>

                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label>Hak Akses</label>
                                                    <select name="role" class="form-control @error('role') is-invalid @enderror">
                                                        <option value="">- Pilih Hak Akses -</option>
                                                        @foreach($roles as $value => $label)
                                                        <option value="{{ $value }}" {{ old('role') == $value ? 'selected' : '' }}>
                                                            {{ $label }}
                                                        </option>
                                                        @endforeach
                                                    </select>
                                                    @error('role')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row mt-3">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label>Password</label>
                                                    <input type="password" name="password"
                                                        class="form-control @error('password') is-invalid @enderror"
                                                        placeholder="Masukkan Password">
                                                    @error('password')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>

                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label>Konfirmasi Password</label>
                                                    <input type="password" name="password_confirmation"
                                                        class="form-control"
                                                        placeholder="Konfirmasi Password">
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row mt-4">
                                            <div class="col-md-12 text-end">
                                                <button type="submit" class="btn btn-primary">
                                                    <i class="fas fa-save me-1"></i> Simpan
                                                </button>
                                                <a href="{{ route('backend.user.index') }}" class="btn btn-secondary">
                                                    <i class="fas fa-times me-1"></i> Batal
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- contentAkhir -->
@endsection