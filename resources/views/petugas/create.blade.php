@extends('layouts.admin')

@section('title', 'Tambah Akun Baru')

@section('content')
<div class="row">
    <div class="col-md-7">
        <div class="card shadow-sm" style="border-top: 4px solid #8B5E3C; border-radius: 12px;">
            <div class="card-header bg-white">
                <h3 class="card-title font-weight-bold" style="color: #4A3621;">
                    <i class="fas fa-user-plus mr-2" style="color: #8B5E3C;"></i> Form Tambah Petugas
                </h3>
            </div>
            
            <form action="/data-petugas" method="POST">
                @csrf
                <div class="card-body">
                    @if($errors->any())
                        <div class="alert border-0 shadow-sm" style="background-color: #FFEBEE; color: #C62828;">
                            <ul class="mb-0">
                                @foreach($errors->all() as $error)
                                    <li><small>{{ $error }}</small></li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="font-weight-600"><i class="fas fa-id-card mr-1 small"></i> NIK</label>
                                <input type="number" name="nik" class="form-control custom-input" placeholder="16 Digit NIK" required value="{{ old('nik') }}">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="font-weight-600"><i class="fas fa-user mr-1 small"></i> Nama Lengkap</label>
                                <input type="text" name="nama" class="form-control custom-input" placeholder="Nama Lengkap" required value="{{ old('nama') }}">
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="font-weight-600"><i class="fas fa-at mr-1 small"></i> Username</label>
                                <input type="text" name="username" class="form-control custom-input" placeholder="Username login" required value="{{ old('username') }}">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="font-weight-600"><i class="fas fa-lock mr-1 small"></i> Password</label>
                                <input type="password" name="password" class="form-control custom-input" placeholder="Minimal 6 karakter" required>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="font-weight-600"><i class="fas fa-phone mr-1 small"></i> No. Telepon</label>
                        <input type="number" name="telp" class="form-control custom-input" placeholder="08xxxxxxxxxx" required value="{{ old('telp') }}">
                    </div>

                    <div class="form-group">
                        <label class="font-weight-600"><i class="fas fa-user-shield mr-1 small"></i> Level Akses</label>
                        <select name="level" class="form-control custom-input" required>
                            <option value="petugas" {{ old('level') == 'petugas' ? 'selected' : '' }}>Petugas </option>
                            <option value="admin" {{ old('level') == 'admin' ? 'selected' : '' }}>Administrator </option>
                        </select>
                    </div>
                </div>
                
                <div class="card-footer bg-white border-top-0 pb-4">
                    <button type="submit" class="btn px-4 shadow-sm" style="background-color: #8B5E3C; color: white; border-radius: 8px;">
                        <i class="fas fa-save mr-1"></i> Simpan Data
                    </button>
                    <a href="/data-petugas" class="btn btn-light float-right px-4" style="border-radius: 8px; color: #8B5E3C; border: 1px solid #D7CCC8;">
                        Batal
                    </a>
                </div>
            </form>
        </div>
    </div>

    <div class="col-md-5">
        <div class="card border-0 shadow-sm" style="background-color: #F4ECE8; border-radius: 12px;">
            <div class="card-body">
                <h6 class="font-weight-bold text-dark"><i class="fas fa-info-circle mr-2" style="color: #8B5E3C;"></i> Keterangan Role:</h6>
                <hr>
                <div class="mb-3">
                    <strong style="color: #4A3621;">Petugas:</strong>
                    <p class="small text-muted mb-0">Hanya dapat melihat laporan masyarakat, mengubah status laporan (Proses/Selesai), dan memberikan tanggapan.</p>
                </div>
                <div>
                    <strong style="color: #4A3621;">Administrator:</strong>
                    <p class="small text-muted mb-0">Memiliki semua akses Petugas, ditambah kemampuan mengelola data petugas lainnya dan mencetak laporan rekapitulasi.</p>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .font-weight-600 { font-weight: 600; color: #4A3621; font-size: 0.9rem; }
    .custom-input {
        border-radius: 8px !important;
        border: 1px solid #D7CCC8 !important;
        padding: 10px 15px;
        height: auto;
    }
    .custom-input:focus {
        border-color: #8B5E3C !important;
        box-shadow: 0 0 0 0.2rem rgba(139, 94, 60, 0.1) !important;
    }
</style>
@endsection