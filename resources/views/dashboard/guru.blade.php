@extends('layouts.app')

@section('title', 'Dashboard Guru')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
  <h4 class="fw-bold py-3 mb-4">
    <span class="text-muted fw-light">Dashboard /</span> Guru
  </h4>

  <!-- Statistics Cards -->
  <div class="row">
    <div class="col-lg-3 col-md-6 col-6 mb-4">
      <div class="card">
        <div class="card-body">
          <div class="d-flex align-items-center">
            <div class="avatar me-3">
              <div class="avatar-initial bg-label-primary rounded-circle">
                <i class="ti ti-file-text"></i>
              </div>
            </div>
            <div class="card-title">
              <h5 class="text-nowrap mb-1">{{ $stats['total_pengaduan'] }}</h5>
              <small class="text-muted">Total Pengaduan</small>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="col-lg-3 col-md-6 col-6 mb-4">
      <div class="card">
        <div class="card-body">
          <div class="d-flex align-items-center">
            <div class="avatar me-3">
              <div class="avatar-initial bg-label-warning rounded-circle">
                <i class="ti ti-clock"></i>
              </div>
            </div>
            <div class="card-title">
              <h5 class="text-nowrap mb-1">{{ $stats['menunggu_persetujuan'] }}</h5>
              <small class="text-muted">Menunggu Persetujuan</small>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="col-lg-3 col-md-6 col-6 mb-4">
      <div class="card">
        <div class="card-body">
          <div class="d-flex align-items-center">
            <div class="avatar me-3">
              <div class="avatar-initial bg-label-success rounded-circle">
                <i class="ti ti-check"></i>
              </div>
            </div>
            <div class="card-title">
              <h5 class="text-nowrap mb-1">{{ $stats['disetujui'] }}</h5>
              <small class="text-muted">Disetujui</small>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="col-lg-3 col-md-6 col-6 mb-4">
      <div class="card">
        <div class="card-body">
          <div class="d-flex align-items-center">
            <div class="avatar me-3">
              <div class="avatar-initial bg-label-danger rounded-circle">
                <i class="ti ti-x"></i>
              </div>
            </div>
            <div class="card-title">
              <h5 class="text-nowrap mb-1">{{ $stats['ditolak'] }}</h5>
              <small class="text-muted">Ditolak</small>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Quick Actions -->
  <div class="row mb-4">
    <div class="col-12">
      <div class="card">
        <div class="card-header">
          <h5 class="card-title mb-0">Aksi Cepat</h5>
        </div>
        <div class="card-body">
          <div class="row">
            <div class="col-md-4 mb-3">
              <a href="{{ route('pengaduan.index') }}" class="btn btn-primary btn-lg d-block">
                <i class="ti ti-list me-2"></i>
                Lihat Semua Pengaduan
              </a>
            </div>
            <div class="col-md-4 mb-3">
              <a href="{{ route('pengaduan.index', ['status' => 'menunggu_persetujuan_wali_kelas']) }}" class="btn btn-warning btn-lg d-block">
                <i class="ti ti-clock me-2"></i>
                Menunggu Persetujuan
              </a>
            </div>
            <div class="col-md-4 mb-3">
              <a href="{{ route('laporan.histori') }}" class="btn btn-outline-primary btn-lg d-block">
                <i class="ti ti-history me-2"></i>
                Histori
              </a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Recent Pengaduan -->
  <div class="row">
    <div class="col-12">
      <div class="card">
        <div class="card-header">
          <h5 class="card-title mb-0">Pengaduan Terbaru</h5>
        </div>
        <div class="card-body">
          @if($recentPengaduans->count() > 0)
            <div class="table-responsive">
              <table class="table table-hover">
                <thead>
                  <tr>
                    <th>No</th>
                    <th>Siswa</th>
                    <th>Judul</th>
                    <th>Status</th>
                    <th>Tanggal</th>
                    <th>Aksi</th>
                  </tr>
                </thead>
                <tbody>
                  @foreach($recentPengaduans as $index => $pengaduan)
                  <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $pengaduan->siswa->nama }}</td>
                    <td>{{ $pengaduan->judul }}</td>
                    <td>
                      <span class="badge bg-{{ 
                        $pengaduan->status === 'kasus_selesai' ? 'success' : 
                        ($pengaduan->status === 'ditolak_wali_kelas' ? 'danger' : 
                        ($pengaduan->status === 'disetujui_wali_kelas' ? 'success' : 'warning')) 
                      }}">
                        {{ $pengaduan->status_label }}
                      </span>
                    </td>
                    <td>{{ $pengaduan->created_at->format('d/m/Y') }}</td>
                    <td>
                      <div class="btn-group">
                        <a href="{{ route('pengaduan.show', $pengaduan->id) }}" class="btn btn-sm btn-primary">
                          <i class="ti ti-eye"></i>
                        </a>
                        @if($pengaduan->status === 'menunggu_persetujuan_wali_kelas')
                          <form action="{{ route('pengaduan.approve', $pengaduan->id) }}" method="POST" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-success" onclick="return confirm('Setujui pengaduan ini?')">
                              <i class="ti ti-check"></i>
                            </button>
                          </form>
                          <button type="button" class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#rejectModal{{ $pengaduan->id }}">
                            <i class="ti ti-x"></i>
                          </button>
                        @endif
                      </div>
                    </td>
                  </tr>
                  @endforeach
                </tbody>
              </table>
            </div>
          @else
            <div class="text-center py-4">
              <i class="ti ti-file-off" style="font-size: 3rem;"></i>
              <p class="mt-3">Belum ada pengaduan dari siswa.</p>
            </div>
          @endif
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Reject Modals -->
@foreach($recentPengaduans as $pengaduan)
  @if($pengaduan->status === 'menunggu_persetujuan_wali_kelas')
  <div class="modal fade" id="rejectModal{{ $pengaduan->id }}" tabindex="-1">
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
              <label class="form-label">Alasan Penolakan</label>
              <textarea name="alasan_penolakan" class="form-control" rows="3" required placeholder="Masukkan alasan penolakan..."></textarea>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
            <button type="submit" class="btn btn-danger">Tolak</button>
          </div>
        </form>
      </div>
    </div>
  </div>
  @endif
@endforeach
@endsection
