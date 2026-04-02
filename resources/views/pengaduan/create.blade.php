@extends('layouts.admin')

@section('title', 'Tulis Pengaduan Baru')

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card shadow-sm" style="border-top: 4px solid #8B5E3C; border-radius: 12px;">
            <div class="card-header bg-white">
                <h3 class="card-title font-weight-bold" style="color: #4A3621;">
                    <i class="fas fa-edit mr-2" style="color: #8B5E3C;"></i> Form Laporan Pengaduan
                </h3>
            </div>
            
            <form action="/pengaduan" method="POST" enctype="multipart/form-data">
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

                    <div class="form-group">
                        <label style="color: #4A3621; font-weight: 600;">Isi Laporan <span class="text-danger">*</span></label>
                        <textarea name="isi_laporan" class="form-control custom-input" rows="5" placeholder="Tuliskan detail kejadian atau keluhan Anda di sini..." required style="border-radius: 10px; border: 1px solid #D7CCC8;">{{ old('isi_laporan') }}</textarea>
                    </div>

                    <div class="form-group">
                        <label style="color: #4A3621; font-weight: 600;">Foto Pendukung </label>
                        <div class="input-group">
                            <div class="custom-file">
                                <input type="file" name="foto" class="custom-file-input" id="fotoInput" accept="image/*">
                                <label class="custom-file-label" for="fotoInput" style="border-radius: 10px; border: 1px solid #D7CCC8;">Pilih file gambar...</label>
                            </div>
                        </div>
                        <small class="form-text text-muted"><i class="fas fa-info-circle mr-1"></i> Format: JPG, JPEG, PNG. Maksimal 2MB.</small>
                    </div>
                </div>
                
                <div class="card-footer bg-white border-top-0 pb-4">
                    <button type="submit" class="btn btn-primary px-4 shadow-sm" style="background-color: #8B5E3C; border: none; border-radius: 10px; transition: 0.3s;">
                        <i class="fas fa-paper-plane mr-1"></i> Kirim Laporan
                    </button>
                    <a href="/pengaduan" class="btn btn-light float-right px-4" style="border-radius: 10px; color: #8B5E3C; border: 1px solid #D7CCC8; background-color: #FAF8F7;">
                        Batal
                    </a>
                </div>
            </form>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card border-0 shadow-sm" style="background-color: #F4ECE8; border-radius: 12px;">
            <div class="card-body">
                <h6 class="font-weight-bold" style="color: #8B5E3C;"><i class="fas fa-lightbulb mr-2"></i> Tips Melapor:</h6>
                <ul class="small text-muted pl-3 mt-2">
                    <li>Berikan deskripsi kejadian secara jelas dan lengkap.</li>
                    <li>Sertakan lokasi kejadian jika diperlukan.</li>
                    <li>Unggah foto yang relevan sebagai bukti pendukung.</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<style>
    .custom-input:focus {
        border-color: #A67B5B !important;
        box-shadow: 0 0 0 0.2rem rgba(139, 94, 60, 0.15) !important;
    }

    .btn-primary:hover {
        background-color: #A67B5B !important;
        transform: translateY(-2px);
    }

    .custom-file-input:focus ~ .custom-file-label {
        border-color: #A67B5B !important;
        box-shadow: none;
    }
</style>

<script>
    document.querySelector('.custom-file-input').addEventListener('change', function(e) {
        var fileName = document.getElementById("fotoInput").files[0].name;
        var nextSibling = e.target.nextElementSibling;
        nextSibling.innerText = fileName;
    });
</script>
@endsection