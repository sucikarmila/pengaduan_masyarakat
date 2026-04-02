@extends('layouts.admin')

@section('title', 'Kelola Data Pengguna')

@section('content')
<div class="card shadow-sm" style="border-top: 4px solid #8B5E3C; border-radius: 12px;">
    <div class="card-header bg-white py-3">
        <h3 class="card-title font-weight-bold" style="color: #4A3621;">
            <i class="fas fa-user-tie mr-2" style="color: #8B5E3C;"></i> Daftar Akun Pengguna
        </h3>
        <div class="card-tools">
            <a href="/data-petugas/create" class="btn btn-sm shadow-sm px-3" style="background-color: #8B5E3C; color: white; border-radius: 8px;">
                <i class="fas fa-plus-circle mr-1"></i> Tambah Baru
            </a>
        </div>
    </div>

    <div class="card-body table-responsive p-0">
        @if(session('success'))
            <div class="alert m-3 border-0 shadow-sm" style="background-color: #E8F5E9; color: #2E7D32;">
                <i class="fas fa-check-circle mr-2"></i> {{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div class="alert m-3 border-0 shadow-sm" style="background-color: #FFEBEE; color: #C62828;">
                <i class="fas fa-exclamation-circle mr-2"></i> {{ session('error') }}
            </div>
        @endif

        <table class="table table-hover text-nowrap">
            <thead style="background-color: #FAF8F7; color: #4A3621;">
                <tr>
                    <th width="5%" class="text-center">No</th>
                    <th>Informasi Profil</th>
                    <th>Nama Pengguna</th>
                    <th>Kontak</th>
                    <th class="text-center">Status</th>
                    <th width="10%" class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($petugas as $key => $item)
                <tr>
                    <td class="text-center font-weight-bold text-muted">{{ $key + 1 }}</td>
                    <td>
                        <div class="d-flex align-items-center">
                            <div class="mr-3">
                                <img src="https://ui-avatars.com/api/?name={{ urlencode($item->nama) }}&background=F4ECE8&color=8B5E3C" class="rounded-circle" width="35">
                            </div>
                            <div>
                                <span class="font-weight-bold d-block" style="color: #4A3621;">{{ $item->nama }}</span>
                                <small class="text-muted"><i class="fas fa-id-card mr-1"></i>{{ $item->nik }}</small>
                            </div>
                        </div>
                    </td>
                    <td class="align-middle"><code style="color: #A67B5B; background: #FAF8F7; padding: 2px 6px; border-radius: 4px;">{{ $item->username }}</code></td>
                    <td class="align-middle text-muted"><i class="fas fa-phone-alt mr-1 small"></i> {{ $item->telp }}</td>
                    <td class="align-middle text-center">
                        @if($item->level == 'admin')
                            <span class="badge px-3 py-2 shadow-sm" style="background-color: #4A3621; color: #ffffff; border-radius: 20px;">
                                <i class="fas fa-user-shield mr-1"></i> Admin
                            </span>
                        @else
                            <span class="badge px-3 py-2 shadow-sm" style="background-color: #D7CCC8; color: #4A3621; border-radius: 20px;">
                                <i class="fas fa-user-gear mr-1"></i> Petugas
                            </span>
                        @endif
                    </td>
                    <td class="align-middle text-center">
                        <form action="/data-petugas/{{ $item->id }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus akses aparatur ini?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm shadow-sm btn-delete-custom">
                                <i class="fas fa-user-minus"></i> Hapus
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center py-5 text-muted">
                        <i class="fas fa-users-slash fa-3x mb-3 d-block" style="opacity: 0.2;"></i>
                        Belum ada data petugas yang terdaftar.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<style>
    .table thead th {
        border-top: none;
        border-bottom: 2px solid #D7CCC8;
        font-size: 0.8rem;
        text-transform: uppercase;
        letter-spacing: 1px;
    }
    .table td {
        vertical-align: middle !important;
        border-bottom: 1px solid #F1F1F1;
        font-size: 0.95rem;
    }
    .table-hover tbody tr:hover {
        background-color: rgba(139, 94, 60, 0.03) !important;
    }

    .btn-delete-custom {
        background-color: #FFF5F5;
        color: #C62828;
        border: 1px solid #FFEBEE;
        border-radius: 8px;
        transition: 0.3s;
    }
    .btn-delete-custom:hover {
        background-color: #C62828;
        color: white;
        transform: translateY(-2px);
    }
</style>
@endsection