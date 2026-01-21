@extends('layouts.app')

@section('title', 'Histori Pengaduan')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
  <h4 class="fw-bold py-3 mb-4">
    <span class="text-muted fw-light">Laporan /</span> Histori
  </h4>

  <!-- Filter -->
  <div class="row mb-4">
    <div class="col-12">
      <div class="card">
        <div class="card-body">
          <form method="GET" action="{{ route('laporan.filter') }}">
            <div class="row">
              <div class="col-md-3 mb-3">
                <label class="form-label">Aksi</label>
                <select name="aksi" class="form-select">
                  <option value="">Semua Aksi</option>
                  @foreach($aksiOptions as $value => $label)
                    <option value="{{ $value }}" {{ request('aksi') == $value ? 'selected' : '' }}>
                      {{ $label }}
                    </option>
                  @endforeach
                </select>
              </div>
              <div class="col-md-3 mb-3">
                <label class="form-label">Tanggal</label>
                <input type="date" name="tanggal" class="form-control" value="{{ request('tanggal') }}">
              </div>
              <div class="col-md-3 mb-3">
                <label class="form-label">&nbsp;</label>
                <div class="d-flex gap-2">
                  <button type="submit" class="btn btn-primary">
                    <i class="ti ti-filter me-1"></i> Filter
                  </button>
                  <a href="{{ route('laporan.histori') }}" class="btn btn-secondary">
                    <i class="ti ti-refresh me-1"></i> Reset
                  </a>
                </div>
              </div>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>

  <!-- Table -->
  <div class="row">
    <div class="col-12">
      <div class="card">
        <div class="card-header">
          <h5 class="card-title mb-0">Histori Perubahan Pengaduan</h5>
        </div>
        <div class="card-body">
          @if($histori->count() > 0)
            <div class="table-responsive">
              <table class="table table-hover">
                <thead>
                  <tr>
                    <th>No</th>
                    <th>Tanggal & Waktu</th>
                    <th>Aksi</th>
                    <th>Pengaduan</th>
                    <th>Deskripsi</th>
                    <th>User</th>
                  </tr>
                </thead>
                <tbody>
                  @foreach($histori as $index => $item)
                  <tr>
                    <td>{{ ($histori->currentPage() - 1) * $histori->perPage() + $index + 1 }}</td>
                    <td>{{ $item->created_at->format('d/m/Y H:i') }}</td>
                    <td>
                      <span class="badge bg-{{ 
                        $item->aksi === 'pengaduan_dibuat' ? 'primary' : 
                        ($item->aksi === 'disetujui_wali_kelas' ? 'success' : 
                        ($item->aksi === 'ditolak_wali_kelas' ? 'danger' : 
                        ($item->aksi === 'ditindak_kesiswaan' ? 'info' : 
                        ($item->aksi === 'tindakan_ditambahkan' ? 'secondary' : 
                        ($item->aksi === 'kasus_selesai' ? 'success' : 'warning'))) 
                      }}">
                        {{ $item->aksi_label }}
                      </span>
                    </td>
                    <td>
                      @if($item->pengaduan)
                        <a href="{{ route('pengaduan.show', $item->pengaduan->id) }}" class="text-primary">
                          {{ $item->pengaduan->judul }}
                        </a>
                        <br>
                        <small class="text-muted">
                          Siswa: {{ $item->pengaduan->is_anonim ? 'Anonim' : ($item->pengaduan->siswa->nama ?? '-') }}
                        </small>
                      @else
                        -
                      @endif
                    </td>
                    <td>{{ $item->deskripsi }}</td>
                    <td>{{ $item->user->name }}</td>
                  </tr>
                  @endforeach
                </tbody>
              </table>
            </div>
            
            <!-- Pagination -->
            <div class="d-flex justify-content-between align-items-center mt-3">
              <div>
                Menampilkan {{ $histori->firstItem() }} sampai {{ $histori->lastItem() }} dari {{ $histori->total() }} data
              </div>
              {{ $histori->links() }}
            </div>
          @else
            <div class="text-center py-5">
              <i class="ti ti-history" style="font-size: 3rem;"></i>
              <h5 class="mt-3">Tidak ada histori</h5>
              <p class="text-muted">Belum ada histori perubahan pengaduan.</p>
            </div>
          @endif
        </div>
      </div>
    </div>
  </div>
</div>
@endsection
