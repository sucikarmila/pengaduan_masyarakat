@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
<div class="row">
    <div class="col-lg-12">
        <div class="card shadow-sm" style="border-top: 4px solid #8B5E3C; border-radius: 12px;">
            <div class="card-body p-4">
                <h5 class="card-title" style="color: #4A3621; font-weight: 600;">
                    <i class="fas fa-hand-sparkles mr-2" style="color: #8B5E3C;"></i>
                    Selamat Datang, <strong>{{ auth()->user()->nama }}</strong>!
                </h5>
                <br>
                <div class="mt-3 p-3" style="background-color: #FAF8F7; border-left: 4px solid #D7CCC8; border-radius: 4px;">
                    <p class="card-text text-muted">
                        Anda berhasil login ke dalam sistem Pengaduan Masyarakat sebagai 
                        <span class="badge" style="background-color: #8B5E3C; color: #fff;">{{ strtoupper(auth()->user()->level) }}</span>.
                        <br><br>
                        Yuk Pilih menu yang tersedia di samping kiri untuk mulai mengelola atau melihat laporan pengaduan.
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .card {
        transition: transform 0.3s ease;
    }
    .card:hover {
        transform: translateY(-5px);
    }
</style>
@endsection