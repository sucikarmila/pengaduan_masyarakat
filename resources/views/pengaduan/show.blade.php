@extends('layouts.admin')

@section('title', 'Detail Pengaduan')

@section('content')
<div class="row">
    <div class="col-md-6">
        <div class="card shadow-sm" style="border-top: 4px solid #8B5E3C; border-radius: 12px;">
            <div class="card-header bg-white">
                <h3 class="card-title font-weight-bold" style="color: #4A3621;">
                    <i class="fas fa-info-circle mr-2" style="color: #8B5E3C;"></i> Rincian Pengaduan
                </h3>
            </div>
            <div class="card-body p-0">
                <table class="table table-striped mb-0">
                    <tr>
                        <th width="35%" class="pl-4">Pelapor</th>
                        <td>: <span class="font-weight-bold text-dark">{{ $pengaduan->pelapor->nama }}</span> <br> 
                            <small class="text-muted ml-2">(NIK: {{ $pengaduan->pelapor->nik }})</small>
                        </td>
                    </tr>
                    <tr>
                        <th class="pl-4">Tanggal Laporan</th>
                        <td>: {{ \Carbon\Carbon::parse($pengaduan->tg_pengaduan)->format('d F Y H:i') }}</td>
                    </tr>
                    <tr>
                        <th class="pl-4">Status Saat Ini</th>
                        <td>: 
                            @if($pengaduan->status == '0')
                                <span class="badge px-3 py-2" style="background-color: #FFEBEE; color: #C62828; border-radius: 20px;">Menunggu</span>
                            @elseif($pengaduan->status == 'proses')
                                <span class="badge px-3 py-2" style="background-color: #FFF3E0; color: #E65100; border-radius: 20px;">Diproses</span>
                            @else
                                <span class="badge px-3 py-2" style="background-color: #E8F5E9; color: #2E7D32; border-radius: 20px;">Selesai</span>
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <th class="pl-4">Isi Laporan</th>
                        <td style="white-space: normal;">: {{ $pengaduan->isi_laporan }}</td>
                    </tr>
                    <tr>
                        <th class="pl-4">Lampiran Foto</th>
                        <td>: <br>
                            @if($pengaduan->foto)
                                <a href="{{ asset('storage/' . $pengaduan->foto) }}" target="_blank">
                                    <img src="{{ asset('storage/' . $pengaduan->foto) }}" class="img-fluid shadow-sm mt-2 rounded" style="max-width: 100%; border: 1px solid #D7CCC8;">
                                </a>
                            @else
                                <span class="text-muted italic small">Tidak ada lampiran foto.</span>
                            @endif
                        </td>
                    </tr>
                </table>
            </div>
            <div class="card-footer bg-white border-0 py-3">
                <a href="/pengaduan" class="btn btn-sm px-4" style="background-color: #FAF8F7; color: #8B5E3C; border: 1px solid #D7CCC8; border-radius: 8px;">
                    <i class="fas fa-arrow-left mr-1"></i> Kembali
                </a>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card shadow-sm" style="border-top: 4px solid #A67B5B; border-radius: 12px;">
            <div class="card-header bg-white">
                <h3 class="card-title font-weight-bold" style="color: #4A3621;">
                    <i class="fas fa-comment-dots mr-2" style="color: #A67B5B;"></i> Tanggapan Petugas
                </h3>
            </div>
            <div class="card-body">
                @if(session('success'))
                    <div class="alert border-0 shadow-sm" style="background-color: #E8F5E9; color: #2E7D32;">{{ session('success') }}</div>
                @endif

                @if(auth()->user()->level != 'masyarakat')
                    <form action="/pengaduan/{{ $pengaduan->id }}/tanggapan" method="POST">
                        @csrf
                        <div class="form-group">
                            <label class="font-weight-600">Update Status</label>
                            <select name="status" class="form-control" style="border-radius: 8px; border: 1px solid #D7CCC8;">
                                <option value="0" {{ $pengaduan->status == '0' ? 'selected' : '' }}>Menunggu Verifikasi</option>
                                <option value="proses" {{ $pengaduan->status == 'proses' ? 'selected' : '' }}>Dalam Proses Pelaksanaan</option>
                                <option value="selesai" {{ $pengaduan->status == 'selesai' ? 'selected' : '' }}>Selesai Ditangani</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label class="font-weight-600">Berikan Tanggapan</label>
                            <textarea name="isi_tanggapan" class="form-control" rows="6" placeholder="Tuliskan respon atau instruksi tindak lanjut..." required style="border-radius: 8px; border: 1px solid #D7CCC8;">{{ $pengaduan->tanggapan->isi_tanggapan ?? '' }}</textarea>
                        </div>
                        <button type="submit" class="btn btn-block shadow-sm" style="background-color: #8B5E3C; color: white; border-radius: 8px;">
                            <i class="fas fa-paper-plane mr-2"></i> Simpan Tanggapan
                        </button>
                    </form>
                
                @else
                    @if($pengaduan->tanggapan)
                        <div class="p-4" style="background-color: #FDFCFB; border: 1px dashed #D7CCC8; border-radius: 12px;">
                            <div class="d-flex align-items-center mb-3">
                                <i class="fas fa-user-shield fa-2x text-muted mr-3"></i>
                                <div>
                                    <h6 class="mb-0 font-weight-bold text-dark">{{ $pengaduan->tanggapan->petugas->nama }}</h6>
                                    <small class="text-muted">{{ \Carbon\Carbon::parse($pengaduan->tanggapan->tg_tanggapan)->format('d F Y, H:i') }}</small>
                                </div>
                            </div>
                            <hr style="border-top: 1px solid #D7CCC8;">
                            <p class="mb-0" style="color: #4A3621; line-height: 1.6;">{{ $pengaduan->tanggapan->isi_tanggapan }}</p>
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class="fas fa-clock fa-3x mb-3" style="color: #D7CCC8;"></i>
                            <p class="text-muted italic">Belum ada tanggapan. Laporan Anda sedang dalam antrean verifikasi.</p>
                        </div>
                    @endif
                @endif
            </div>
        </div>
    </div>
</div>

<style>
    .font-weight-600 { font-weight: 600; color: #4A3621; }
    .table-striped tbody tr:nth-of-type(odd) {
        background-color: rgba(139, 94, 60, 0.02);
    }
    .form-control:focus {
        border-color: #8B5E3C;
        box-shadow: 0 0 0 0.2rem rgba(139, 94, 60, 0.1);
    }
</style>
@endsection