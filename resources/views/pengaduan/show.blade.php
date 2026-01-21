@extends('layouts.app')

@section('title', 'Detail Pengaduan')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
  <h4 class="fw-bold py-3 mb-4">
    <span class="text-muted fw-light">Pengaduan /</span> Detail
  </h4>

  <div class="row">
    <div class="col-12">
      <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
          <h5 class="card-title mb-0">{{ $pengaduan->judul }}</h5>
          <span class="badge bg-{{ 
            $pengaduan->status === 'kasus_selesai' ? 'success' : 
            ($pengaduan->status === 'ditolak_wali_kelas' ? 'danger' : 
            ($pengaduan->status === 'disetujui_wali_kelas' ? 'info' : 
            ($pengaduan->status === 'ditindak_kesiswaan' ? 'secondary' : 'warning'))) 
          }}">
            {{ $pengaduan->status_label }}
          </span>
        </div>
        <div class="card-body">
          <!-- Informasi Pengaduan -->
          <div class="row mb-4">
            <div class="col-md-6">
              <h6 class="mb-3">Informasi Pengaduan</h6>
              <table class="table table-sm">
                <tr>
                  <td width="150"><strong>Pelapor:</strong></td>
                  <td>{{ $pengaduan->pelapor }}</td>
                </tr>
                <tr>
                  <td><strong>Siswa:</strong></td>
                  <td>{{ $pengaduan->is_anonim ? 'Anonim' : ($pengaduan->siswa->nama ?? '-') }}</td>
                </tr>
                @if(!$pengaduan->is_anonim && $pengaduan->siswa && $pengaduan->siswa->rombel)
                <tr>
                  <td><strong>Rombel:</strong></td>
                  <td>{{ $pengaduan->siswa->rombel->nama }}</td>
                </tr>
                @endif
                <tr>
                  <td><strong>Wali Kelas:</strong></td>
                  <td>{{ $pengaduan->waliKelas->nama ?? '-' }}</td>
                </tr>
                <tr>
                  <td><strong>Tanggal Kejadian:</strong></td>
                  <td>{{ $pengaduan->tanggal_kejadian->format('d/m/Y') }} {{ $pengaduan->waktu_kejadian ? $pengaduan->waktu_kejadian->format('H:i') : '' }}</td>
                </tr>
                <tr>
                  <td><strong>Tempat:</strong></td>
                  <td>{{ $pengaduan->tempat_kejadian }}</td>
                </tr>
                <tr>
                  <td><strong>Dibuat:</strong></td>
                  <td>{{ $pengaduan->created_at->format('d/m/Y H:i') }}</td>
                </tr>
              </table>
            </div>
            <div class="col-md-6">
              <h6 class="mb-3">Deskripsi Kejadian</h6>
              <div class="border rounded p-3" style="background-color: #f8f9fa;">
                {{ nl2br($pengaduan->deskripsi) }}
              </div>
            </div>
          </div>

          <!-- Bukti Pengaduan -->
          @if($pengaduan->buktiPengaduans->count() > 0)
          <div class="row mb-4">
            <div class="col-12">
              <h6 class="mb-3">Bukti Pengaduan</h6>
              <div class="row">
                @foreach($pengaduan->buktiPengaduans as $bukti)
                <div class="col-md-4 mb-3">
                  <div class="card">
                    <div class="card-body text-center">
                      @if(str_starts_with($bukti->mime_type, 'image/'))
                        <img src="{{ $bukti->file_url }}" class="img-fluid mb-2" style="max-height: 200px; object-fit: cover;">
                      @else
                        <i class="ti ti-file" style="font-size: 3rem;"></i>
                      @endif
                      <h6 class="card-title">{{ $bukti->jenis_bukti_label }}</h6>
                      <p class="card-text small text-muted">{{ $bukti->file_name }}</p>
                      <p class="card-text small">{{ $bukti->keterangan }}</p>
                      <a href="{{ $bukti->file_url }}" target="_blank" class="btn btn-sm btn-primary">
                        <i class="ti ti-download"></i> Download
                      </a>
                    </div>
                  </div>
                </div>
                @endforeach
              </div>
            </div>
          </div>
          @endif

          <!-- Alasan Penolakan -->
          @if($pengaduan->status === 'ditolak_wali_kelas' && $pengaduan->alasan_penolakan)
          <div class="row mb-4">
            <div class="col-12">
              <div class="alert alert-danger">
                <h6><i class="ti ti-alert-circle me-2"></i>Alasan Penolakan</h6>
                <p class="mb-0">{{ $pengaduan->alasan_penolakan }}</p>
              </div>
            </div>
          </div>
          @endif

          <!-- Tindak Lanjut -->
          @if($pengaduan->tindakLanjuts->count() > 0)
          <div class="row mb-4">
            <div class="col-12">
              <h6 class="mb-3">Tindak Lanjut</h6>
              @foreach($pengaduan->tindakLanjuts as $tindakLanjut)
              <div class="card mb-3">
                <div class="card-header">
                  <h6 class="card-title mb-0">
                    {{ $tindakLanjut->jenis_tindakan_label }}
                    <small class="text-muted">- {{ $tindakLanjut->kesiswaan->nama }}</small>
                  </h6>
                </div>
                <div class="card-body">
                  <div class="row">
                    <div class="col-md-6">
                      <strong>Deskripsi:</strong><br>
                      {{ $tindakLanjut->deskripsi_tindakan }}
                    </div>
                    <div class="col-md-6">
                      <strong>Tanggal:</strong><br>
                      {{ $tindakLanjut->tanggal_tindakan->format('d/m/Y') }}
                    </div>
                  </div>
                  
                  @if($tindakLanjut->hasil_tindakan)
                  <div class="row mt-3">
                    <div class="col-12">
                      <strong>Hasil Tindakan:</strong><br>
                      {{ $tindakLanjut->hasil_tindakan }}
                    </div>
                  </div>
                  @endif

                  <!-- Bukti Tindak Lanjut -->
                  @if($tindakLanjut->buktiTindakLanjuts->count() > 0)
                  <div class="row mt-3">
                    <div class="col-12">
                      <strong>Bukti Tindak Lanjut:</strong>
                      <div class="row mt-2">
                        @foreach($tindakLanjut->buktiTindakLanjuts as $bukti)
                        <div class="col-md-4 mb-2">
                          <a href="{{ $bukti->file_url }}" target="_blank" class="btn btn-sm btn-outline-primary me-2 mb-2">
                            <i class="ti ti-file"></i> {{ $bukti->file_name }}
                          </a>
                        </div>
                        @endforeach
                      </div>
                    </div>
                  </div>
                  @endif
                </div>
              </div>
              @endforeach
            </div>
          </div>
          @endif

          <!-- Keterangan Penyelesaian -->
          @if($pengaduan->status === 'kasus_selesai' && $pengaduan->keterangan_penyelesaian)
          <div class="row mb-4">
            <div class="col-12">
              <div class="alert alert-success">
                <h6><i class="ti ti-check-circle me-2"></i>Penyelesaian Kasus</h6>
                <p class="mb-0">{{ $pengaduan->keterangan_penyelesaian }}</p>
                @if($pengaduan->tanggal_selesai)
                <p class="mb-0"><small>Tanggal Selesai: {{ $pengaduan->tanggal_selesai->format('d/m/Y') }}</small></p>
                @endif
              </div>
            </div>
          </div>
          @endif

          <!-- Action Buttons -->
          <div class="row">
            <div class="col-12">
              <div class="d-flex gap-2">
                <a href="{{ route('pengaduan.index') }}" class="btn btn-secondary">
                  <i class="ti ti-arrow-left me-2"></i> Kembali
                </a>

                @if(auth()->user()->isGuru() && $pengaduan->status === 'menunggu_persetujuan_wali_kelas')
                  @if($pengaduan->wali_kelas_id === auth()->user()->guru_id)
                    <form action="{{ route('pengaduan.approve', $pengaduan->id) }}" method="POST" class="d-inline">
                      @csrf
                      <button type="submit" class="btn btn-success" onclick="return confirm('Setujui pengaduan ini?')">
                        <i class="ti ti-check me-2"></i> Setujui
                      </button>
                    </form>
                    <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#rejectModal">
                      <i class="ti ti-x me-2"></i> Tolak
                    </button>
                  @endif
                @endif

                @if(auth()->user()->isAdmin() && $pengaduan->status === 'disetujui_wali_kelas')
                  <a href="{{ route('tindak_lanjut.create', $pengaduan->id) }}" class="btn btn-info">
                    <i class="ti ti-plus me-2"></i> Tambah Tindak Lanjut
                  </a>
                @endif
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Histori Pengaduan -->
  <div class="row">
    <div class="col-12">
      <div class="card">
        <div class="card-header">
          <h5 class="card-title mb-0">Histori Perubahan</h5>
        </div>
        <div class="card-body">
          @if($pengaduan->historiPengaduans->count() > 0)
            <div class="timeline">
              @foreach($pengaduan->historiPengaduans as $histori)
              <div class="timeline-item">
                <div class="timeline-point bg-primary"></div>
                <div class="timeline-content">
                  <div class="d-flex justify-content-between align-items-start">
                    <div>
                      <h6 class="mb-1">{{ $histori->aksi_label }}</h6>
                      <p class="mb-1">{{ $histori->deskripsi }}</p>
                      <small class="text-muted">{{ $histori->user->name }} - {{ $histori->created_at->format('d/m/Y H:i') }}</small>
                    </div>
                  </div>
                </div>
              </div>
              @endforeach
            </div>
          @else
            <p class="text-muted">Belum ada histori perubahan.</p>
          @endif
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Reject Modal -->
@if(auth()->user()->isGuru() && $pengaduan->status === 'menunggu_persetujuan_wali_kelas' && $pengaduan->wali_kelas_id === auth()->user()->guru_id)
<div class="modal fade" id="rejectModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Tolak Pengaduan</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <form action="{{ route('pengaduan.reject', $pengaduan->id) }}" method="POST">
        @csrf
        <div class="modal-body">
          <div class="mb-3">
            <label class="form-label">Alasan Penolakan <span class="text-danger">*</span></label>
            <textarea name="alasan_penolakan" class="form-control" rows="4" required placeholder="Masukkan alasan penolakan..."></textarea>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-danger">Tolak Pengaduan</button>
        </div>
      </form>
    </div>
  </div>
</div>
@endif
@endsection

@push('styles')
<style>
.timeline {
  position: relative;
  padding-left: 30px;
}

.timeline-item {
  position: relative;
  padding-bottom: 20px;
}

.timeline-point {
  position: absolute;
  left: -30px;
  top: 5px;
  width: 10px;
  height: 10px;
  border-radius: 50%;
}

.timeline-content {
  margin-left: 10px;
  padding: 10px;
  background-color: #f8f9fa;
  border-radius: 5px;
  border-left: 3px solid #007bff;
}
</style>
@endpush
