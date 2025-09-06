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
                    <form action="{{ route('backend.user.update', $edit->id) }}" method="post" enctype="multipart/form-data">
                        @method('put')
                        @csrf
                        <div class="row">
                            <div class="col-md-4">
                                <div class="card">
                                    <div class="card-body text-center">
                                        <!-- Profile Picture -->
                                        <div class="profile-picture-container mb-3">
                                            @if ($edit->foto)
                                            <img src="{{ asset('storage/img-user/' . $edit->foto) }}"
                                                class="foto-preview rounded-circle shadow"
                                                id="imagePreview"
                                                style="width: 200px; height: 200px; object-fit: cover;">
                                            @else
                                            <img src="{{ asset('storage/img-user/img-default.jpg') }}"
                                                class="foto-preview rounded-circle shadow"
                                                id="imagePreview"
                                                style="width: 200px; height: 200px; object-fit: cover;">
                                            @endif
                                        </div>

                                        <!-- File Upload -->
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
                                        <!-- User Details -->
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="form-control-label">Nama Lengkap</label>
                                                    <input type="text" name="nama"
                                                        value="{{ old('nama', $edit->nama) }}"
                                                        class="form-control @error('nama') is-invalid @enderror"
                                                        placeholder="Masukkan Nama">
                                                    @error('nama')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>

                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="form-control-label">Email</label>
                                                    <input type="email" name="email"
                                                        value="{{ old('email', $edit->email) }}"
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
                                                    <label class="form-control-label">Nomor HP</label>
                                                    <input type="text" name="hp"
                                                        onkeypress="return hanyaAngka(event)"
                                                        value="{{ old('hp', $edit->hp) }}"
                                                        class="form-control @error('hp') is-invalid @enderror"
                                                        placeholder="Masukkan Nomor HP">
                                                    @error('hp')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>

                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="form-control-label">Hak Akses</label>
                                                    <select name="role" class="form-control @error('role') is-invalid @enderror">
                                                        <option value="">- Pilih Hak Akses -</option>
                                                        @foreach($roles as $value => $label)
                                                        <option value="{{ $value }}" {{ old('role', $edit->role) == $value ? 'selected' : '' }}>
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
                                                    <label class="form-control-label">Status</label>
                                                    <select name="status" class="form-control @error('status') is-invalid @enderror">
                                                        <option value="1" {{ old('status', $edit->status) == '1' ? 'selected' : '' }}>
                                                            Aktif
                                                        </option>
                                                        <option value="0" {{ old('status', $edit->status) == '0' ? 'selected' : '' }}>
                                                            NonAktif
                                                        </option>
                                                    </select>
                                                    @error('status')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row mt-4">
                                            <div class="col-md-12 text-end">
                                                <button type="submit" class="btn btn-primary">
                                                    <i class="fas fa-save me-1"></i> Perbaharui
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
<script>
    // Fungsi preview foto yang diperbaiki
    function previewFoto() {
        const input = document.getElementById('fotoUpload');
        const preview = document.getElementById('imagePreview');
        
        // Pastikan file dipilih
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            
            reader.onload = function(e) {
                // Update src gambar preview
                preview.src = e.target.result;
                
                // Tambahkan class untuk efek visual
                preview.classList.add('has-image');
            }
            
            reader.readAsDataURL(input.files[0]);
        }
    }

    // Tambahkan event listener untuk label
    document.addEventListener('DOMContentLoaded', function() {
        const label = document.querySelector('label[for="fotoUpload"]');
        const preview = document.getElementById('imagePreview');
        
        label.addEventListener('click', function() {
            // Reset input file ketika label diklik
            document.getElementById('fotoUpload').value = '';
            
            // Sembunyikan preview sementara
            preview.src = "{{ asset('storage/img-user/img-default.jpg') }}";
            preview.classList.remove('has-image');
        });
    });
</script>
<!-- contentAkhir -->
@endsection