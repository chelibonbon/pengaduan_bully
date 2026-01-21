@extends('layouts.app')

@section('title', 'Laporan Bulanan')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
  <h4 class="fw-bold py-3 mb-4">
    <span class="text-muted fw-light">Laporan /</span> Bulanan
  </h4>

  <!-- Filter -->
  <div class="row mb-4">
    <div class="col-12">
      <div class="card">
        <div class="card-body">
          <form method="GET" action="{{ route('laporan.bulanan') }}">
            <div class="row">
              <div class="col-md-3 mb-3">
                <label class="form-label">Bulan</label>
                <select name="bulan" class="form-select">
                  @for($i = 1; $i <= 12; $i++)
                    <option value="{{ $i }}" {{ $bulan == $i ? 'selected' : '' }}>
                      {{ \Carbon\Carbon::create()->month($i)->format('F') }}
                    </option>
                  @endfor
                </select>
              </div>
              <div class="col-md-3 mb-3">
                <label class="form-label">Tahun</label>
                <select name="tahun" class="form-select">
                  @for($i = date('Y'); $i >= date('Y') - 5; $i--)
                    <option value="{{ $i }}" {{ $tahun == $i ? 'selected' : '' }}>
                      {{ $i }}
                    </option>
                  @endfor
                </select>
              </div>
              <div class="col-md-3 mb-3">
                <label class="form-label">&nbsp;</label>
                <div class="d-flex gap-2">
                  <button type="submit" class="btn btn-primary">
                    <i class="ti ti-filter me-1"></i> Filter
                  </button>
                  <a href="{{ route('laporan.bulanan') }}" class="btn btn-secondary">
                    <i class="ti ti-refresh me-1"></i> Reset
                  </a>
                </div>
              </div>
              <div class="col-md-3 mb-3">
                <label class="form-label">&nbsp;</label>
                <div class="d-flex gap-2">
                  <a href="{{ route('laporan.export', ['bulan' => $bulan, 'tahun' => $tahun]) }}" class="btn btn-success">
                    <i class="ti ti-download me-1"></i> Export Excel
                  </a>
                  <a href="{{ route('laporan.print', ['bulan' => $bulan, 'tahun' => $tahun]) }}" class="btn btn-info" target="_blank">
                    <i class="ti ti-printer me-1"></i> Print
                  </a>
                </div>
              </div>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>

  <!-- Statistics Cards -->
  <div class="row mb-4">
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
              <h5 class="text-nowrap mb-1">{{ $stats['total'] }}</h5>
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
              <h5 class="text-nowrap mb-1">{{ $stats['menunggu'] }}</h5>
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

  <!-- Table -->
  <div class="row">
    <div class="col-12">
      <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
          <h5 class="card-title mb-0">
            Laporan Bulan {{ \Carbon\Carbon::create()->month($bulan)->format('F') }} {{ $tahun }}
          </h5>
          <div>
            <span class="badge bg-primary me-2">Total: {{ $pengaduans->count() }}</span>
          </div>
        </div>
        <div class="card-body">
          @if($pengaduans->count() > 0)
            <div class="table-responsive">
              <table class="table table-hover">
                <thead>
                  <tr>
                    <th>No</th>
                    <th>Tanggal</th>
                    <th>Siswa</th>
                    <th>Wali Kelas</th>
                    <th>Judul</th>
                    <th>Status</th>
                    <th>Tindakan</th>
                    <th>Aksi</th>
                  </tr>
                </thead>
                <tbody>
                  @foreach($pengaduans as $index => $pengaduan)
                  <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $pengaduan->created_at->format('d/m/Y') }}</td>
                    <td>{{ $pengaduan->is_anonim ? 'Anonim' : ($pengaduan->siswa->nama ?? '-') }}</td>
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
                    <td>
                      @if($pengaduan->tindakLanjuts->count() > 0)
                        @foreach($pengaduan->tindakLanjuts as $tindakLanjut)
                          <span class="badge bg-info">{{ $tindakLanjut->jenis_tindakan_label }}</span>
                        @endforeach
                      @else
                        <span class="text-muted">-</span>
                      @endif
                    </td>
                    <td>
                      <div class="btn-group">
                        <a href="{{ route('pengaduan.show', $pengaduan->id) }}" class="btn btn-sm btn-primary">
                          <i class="ti ti-eye"></i>
                        </a>
                        @if($pengaduan->status === 'disetujui_wali_kelas')
                          <a href="{{ route('tindak_lanjut.create', $pengaduan->id) }}" class="btn btn-sm btn-info">
                            <i class="ti ti-plus"></i>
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
            <div class="text-center py-5">
              <i class="ti ti-file-off" style="font-size: 3rem;"></i>
              <h5 class="mt-3">Tidak ada data</h5>
              <p class="text-muted">Tidak ada pengaduan pada bulan {{ \Carbon\Carbon::create()->month($bulan)->format('F') }} {{ $tahun }}.</p>
            </div>
          @endif
        </div>
      </div>
    </div>
  </div>
</div>
@endsection
