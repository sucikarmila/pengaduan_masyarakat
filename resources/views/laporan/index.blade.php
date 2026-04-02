@extends('layouts.admin')

@section('title', 'Daftar Laporan')

@section('content')
<div class="card shadow-sm" style="border-top: 4px solid #4A3621; border-radius: 12px;">
    <div class="card-header bg-white py-3">
        <h3 class="card-title font-weight-bold" style="color: #4A3621;">
            <i class="fas fa-file-invoice mr-2" style="color: #8B5E3C;"></i> Data Seluruh Pengaduan
        </h3>
        <div class="card-tools">
            <a href="/laporan/cetak" target="_blank" class="btn btn-sm shadow-sm px-3" style="background-color: #2E7D32; color: white; border-radius: 8px;">
                <i class="fas fa-print mr-1"></i> Cetak Laporan 
            </a>
        </div>
    </div>

    <div class="card-body p-0">
        <div class="px-4 py-2 bg-light border-bottom">
            <small class="text-muted text-uppercase font-weight-bold" style="letter-spacing: 1px;">
                Total Catatan: <span style="color: #8B5E3C;">{{ count($pengaduans) }} Laporan Terdaftar</span>
            </small>
        </div>

        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead style="background-color: #FAF8F7; color: #4A3621;">
                    <tr>
                        <th width="5%" class="text-center">No</th>
                        <th width="15%">Tanggal Melapor</th>
                        <th width="20%">Nama Pelapor</th>
                        <th>Deskripsi Laporan</th>
                        <th width="10%" class="text-center">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pengaduans as $key => $item)
                    <tr>
                        <td class="text-center align-middle font-weight-bold text-muted">{{ $key + 1 }}</td>
                        <td class="align-middle">
                            <div style="font-size: 0.9rem; color: #4A3621;">
                                <i class="far fa-calendar-alt mr-1 text-muted"></i> 
                                {{ \Carbon\Carbon::parse($item->tg_pengaduan)->format('d/m/Y') }}
                            </div>
                        </td>
                        <td class="align-middle">
                            <span class="font-weight-600 d-block">{{ $item->pelapor->nama }}</span>
                            <small class="badge badge-light border text-muted" style="font-size: 10px;">NIK: {{ $item->pelapor->nik }}</small>
                        </td>
                        <td class="align-middle" style="white-space: normal; font-size: 0.9rem; line-height: 1.4; color: #5D4037;">
                            {{ Str::limit($item->isi_laporan, 150) }}
                        </td>
                        <td class="align-middle text-center">
                            @if($item->status == '0')
                                <span class="status-dot bg-danger"></span> <small class="text-danger font-weight-bold">Menunggu</small>
                            @elseif($item->status == 'proses')
                                <span class="status-dot bg-warning"></span> <small class="text-warning font-weight-bold" style="color: #E65100 !important;">Diproses</small>
                            @else
                                <span class="status-dot bg-success"></span> <small class="text-success font-weight-bold">Selesai</small>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center py-5">
                            <i class="fas fa-folder-open fa-3x mb-3 d-block text-muted" style="opacity: 0.3;"></i>
                            <span class="text-muted italic">Data laporan tidak ditemukan dalam database.</span>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="card-footer bg-white py-3 border-top">
        <p class="small text-muted mb-0 italic">
            <i class="fas fa-info-circle mr-1"></i> Data yang ditampilkan adalah data pengaduan masuk hingga tanggal {{ date('d F Y') }}.
        </p>
    </div>
</div>

<style>
    .font-weight-600 { font-weight: 600; color: #4A3621; }
    
    .table thead th {
        border-top: none;
        border-bottom: 2px solid #D7CCC8;
        font-size: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 1px;
    }
    .table td {
        padding: 15px !important;
        border-bottom: 1px solid #F1F1F1;
    }
    .table-hover tbody tr:hover {
        background-color: rgba(139, 94, 60, 0.02);
    }

    .status-dot {
        height: 8px;
        width: 8px;
        border-radius: 50%;
        display: inline-block;
        margin-right: 5px;
    }
    
    .italic { font-style: italic; }
</style>
@endsection