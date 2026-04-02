@extends('layouts.admin')

@section('title', 'Data Pengaduan')

@section('content')
<div class="card shadow-sm" style="border-top: 4px solid #8B5E3C; border-radius: 12px;">
    <div class="card-header bg-white py-3 d-flex align-items-center justify-content-between">
    <h3 class="card-title font-weight-bold m-0" style="color: #4A3621;">
        <i class="fas fa-list-ul mr-2" style="color: #8B5E3C;"></i> Daftar Pengaduan
    </h3>

    <div class="card-tools ml-auto">
        @if(auth()->user()->level == 'masyarakat')
            <a href="/pengaduan/create" class="btn btn-sm shadow-sm px-3" style="background-color: #8B5E3C; color: white; border-radius: 8px;">
                <i class="fas fa-plus mr-1"></i> Buat Pengaduan
            </a>
        @endif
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
                    <th width="15%">Tgl Pengaduan</th>
                    <th width="30%">Isi Laporan</th>
                    <th width="15%" class="text-center">Foto</th>
                    <th width="10%" class="text-center">Status</th>
                    <th width="15%">Pelapor</th>
                    <th width="10%" class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pengaduans as $key => $item)
                <tr>
                    <td class="text-center font-weight-bold text-muted">{{ $key + 1 }}</td>
                    <td><span class="text-muted"><i class="far fa-calendar-alt mr-1"></i> {{ \Carbon\Carbon::parse($item->tg_pengaduan)->format('d M Y') }}</span></td>
                    <td style="white-space: normal; min-width: 250px;">{{ Str::limit($item->isi_laporan, 100) }}</td>
                    <td class="text-center">
                        @if($item->foto)
                            <a href="{{ asset('storage/' . $item->foto) }}" target="_blank">
                                <img src="{{ asset('storage/' . $item->foto) }}" alt="Foto" width="60" class="img-thumbnail shadow-sm" style="border-radius: 8px;">
                            </a>
                        @else
                            <small class="text-muted italic">Tidak ada foto</small>
                        @endif
                    </td>
                    <td class="text-center">
                        @if($item->status == '0')
                            <span class="badge px-3 py-2" style="background-color: #FFEBEE; color: #C62828; border-radius: 20px;">Menunggu</span>
                        @elseif($item->status == 'proses')
                            <span class="badge px-3 py-2" style="background-color: #FFF3E0; color: #E65100; border-radius: 20px;">Diproses</span>
                        @else
                            <span class="badge px-3 py-2" style="background-color: #E8F5E9; color: #2E7D32; border-radius: 20px;">Selesai</span>
                        @endif
                    </td>
                    <td><i class="fas fa-user-circle mr-1 text-muted"></i> {{ $item->pelapor->nama ?? 'Unknown' }}</td>
                    <td class="text-center">
                        <a href="/pengaduan/{{ $item->id }}" class="btn btn-sm px-3 shadow-sm" style="background-color: #F4ECE8; color: #8B5E3C; border: 1px solid #D7CCC8; border-radius: 8px;">
                            <i class="fas fa-eye"></i> Detail
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center py-5 text-muted">
                        <i class="fas fa-folder-open fa-3x mb-3 d-block" style="opacity: 0.3;"></i>
                        Belum ada data pengaduan.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<style>
    .table-hover tbody tr:hover {
        background-color: rgba(139, 94, 60, 0.05) !important;
    }
    
    .table thead th {
        border-top: none;
        border-bottom: 2px solid #D7CCC8;
        font-size: 0.85rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .table td {
        vertical-align: middle !important;
        border-bottom: 1px solid #F1F1F1;
    }
</style>
@endsection