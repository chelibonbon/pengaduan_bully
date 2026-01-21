@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
  <h4 class="fw-bold py-3 mb-4">
    <span class="text-muted fw-light">Dashboard /</span> Admin
  </h4>

  <!-- Statistics Cards -->
  <div class="row">
    <div class="col-lg-2 col-md-4 col-6 mb-4">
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
              <small class="text-muted">Total</small>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="col-lg-2 col-md-4 col-6 mb-4">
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
              <small class="text-muted">Menunggu</small>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="col-lg-2 col-md-4 col-6 mb-4">
      <div class="card">
        <div class="card-body">
          <div class="d-flex align-items-center">
            <div class="avatar me-3">
              <div class="avatar-initial bg-label-info rounded-circle">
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

    <div class="col-lg-2 col-md-4 col-6 mb-4">
      <div class="card">
        <div class="card-body">
          <div class="d-flex align-items-center">
            <div class="avatar me-3">
              <div class="avatar-initial bg-label-secondary rounded-circle">
                <i class="ti ti-settings"></i>
              </div>
            </div>
            <div class="card-title">
              <h5 class="text-nowrap mb-1">{{ $stats['ditindak'] }}</h5>
              <small class="text-muted">Ditindak</small>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="col-lg-2 col-md-4 col-6 mb-4">
      <div class="card">
        <div class="card-body">
          <div class="d-flex align-items-center">
            <div class="avatar me-3">
              <div class="avatar-initial bg-label-success rounded-circle">
                <i class="ti ti-check-circle"></i>
              </div>
            </div>
            <div class="card-title">
              <h5 class="text-nowrap mb-1">{{ $stats['selesai'] }}</h5>
              <small class="text-muted">Selesai</small>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="col-lg-2 col-md-4 col-6 mb-4">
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

  <!-- Charts Row -->
  <div class="row mb-4">
    <div class="col-lg-8 mb-4">
      <div class="card">
        <div class="card-header">
          <h5 class="card-title mb-0">Statistik Bulanan</h5>
        </div>
        <div class="card-body">
          <canvas id="monthlyChart" height="300"></canvas>
        </div>
      </div>
    </div>
    <div class="col-lg-4 mb-4">
      <div class="card">
        <div class="card-header">
          <h5 class="card-title mb-0">Status Pengaduan</h5>
        </div>
        <div class="card-body">
          <canvas id="statusChart" height="300"></canvas>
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
            <div class="col-md-3 mb-3">
              <a href="{{ route('pengaduan.index') }}" class="btn btn-primary btn-lg d-block">
                <i class="ti ti-list me-2"></i>
                Semua Pengaduan
              </a>
            </div>
            <div class="col-md-3 mb-3">
              <a href="{{ route('pengaduan.index', ['status' => 'menunggu_persetujuan_wali_kelas']) }}" class="btn btn-warning btn-lg d-block">
                <i class="ti ti-clock me-2"></i>
                Menunggu Persetujuan
              </a>
            </div>
            <div class="col-md-3 mb-3">
              <a href="{{ route('pengaduan.index', ['status' => 'disetujui_wali_kelas']) }}" class="btn btn-info btn-lg d-block">
                <i class="ti ti-settings me-2"></i>
                Perlu Tindakan
              </a>
            </div>
            <div class="col-md-3 mb-3">
              <a href="{{ route('laporan.bulanan') }}" class="btn btn-outline-primary btn-lg d-block">
                <i class="ti ti-chart-bar me-2"></i>
                Laporan Bulanan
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
        <div class="card-header d-flex justify-content-between align-items-center">
          <h5 class="card-title mb-0">Pengaduan Terbaru</h5>
          <a href="{{ route('pengaduan.index') }}" class="btn btn-sm btn-outline-primary">Lihat Semua</a>
        </div>
        <div class="card-body">
          @if($recentPengaduans->count() > 0)
            <div class="table-responsive">
              <table class="table table-hover">
                <thead>
                  <tr>
                    <th>No</th>
                    <th>Siswa</th>
                    <th>Wali Kelas</th>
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
                    <td>{{ $pengaduan->siswa->nama ?? '-' }}</td>
                    <td>{{ $pengaduan->waliKelas->nama ?? '-' }}</td>
                    <td>{{ $pengaduan->judul }}</td>
                    <td>
                      <span class="badge bg-{{ 
                        $pengaduan->status === 'kasus_selesai' ? 'success' : 
                        ($pengaduan->status === 'ditolak_wali_kelas' ? 'danger' : 
                        ($pengaduan->status === 'disetujui_wali_kelas' ? 'info' : 
                        ($pengaduan->status === 'ditindak_kesiswaan' ? 'secondary' : 'warning'))) 
                      }}">
                        {{ $pengaduan->status_label }}
                      </span>
                    </td>
                    <td>{{ $pengaduan->created_at->format('d/m/Y H:i') }}</td>
                    <td>
                      <div class="btn-group">
                        <a href="{{ route('pengaduan.show', $pengaduan->id) }}" class="btn btn-sm btn-primary">
                          <i class="ti ti-eye"></i>
                        </a>
                        @if($pengaduan->status === 'disetujui_wali_kelas')
                          <a href="{{ route('tindak_lanjut.create', $pengaduan->id) }}" class="btn btn-sm btn-info">
                            <i class="ti ti-plus"></i> Tindak
                          </a>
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
              <p class="mt-3">Belum ada pengaduan.</p>
            </div>
          @endif
        </div>
      </div>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
  // Monthly Chart
  const monthlyCtx = document.getElementById('monthlyChart').getContext('2d');
  new Chart(monthlyCtx, {
    type: 'line',
    data: {
      labels: @json($monthlyStats->pluck('month')->map(function($month) {
        return \Carbon\Carbon::create()->month($month)->format('F');
      })),
      datasets: [{
        label: 'Jumlah Pengaduan',
        data: @json($monthlyStats->pluck('count')),
        borderColor: 'rgb(75, 192, 192)',
        backgroundColor: 'rgba(75, 192, 192, 0.2)',
        tension: 0.1
      }]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      scales: {
        y: {
          beginAtZero: true
        }
      }
    }
  });

  // Status Chart
  const statusCtx = document.getElementById('statusChart').getContext('2d');
  new Chart(statusCtx, {
    type: 'doughnut',
    data: {
      labels: @json($statusStats->pluck('status')->map(function($status) {
        return \App\Models\Pengaduan::getStatusOptions()[$status] ?? $status;
      })),
      datasets: [{
        data: @json($statusStats->pluck('count')),
        backgroundColor: [
          'rgba(255, 206, 86, 0.8)',
          'rgba(54, 162, 235, 0.8)',
          'rgba(255, 99, 132, 0.8)',
          'rgba(75, 192, 192, 0.8)',
          'rgba(153, 102, 255, 0.8)'
        ]
      }]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false
    }
  });
</script>
@endpush
