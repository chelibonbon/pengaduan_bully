@extends('layouts.app')

@section('title', 'Daftar Pengaduan')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
  <h4 class="fw-bold py-3 mb-4">
    <span class="text-muted fw-light">Pengaduan /</span> Daftar Pengaduan
  </h4>

  <!-- Filters -->
  <div class="row mb-4">
    <div class="col-12">
      <div class="card">
        <div class="card-body">
          <form method="GET" action="{{ route('pengaduan.index') }}">
            <div class="row">
              <div class="col-md-3 mb-3">
                <label class="form-label">Status</label>
                <select name="status" class="form-select">
                  <option value="">Semua Status</option>
                  @foreach(\App\Models\Pengaduan::getStatusOptions() as $value => $label)
                    <option value="{{ $value }}" {{ request('status') == $value ? 'selected' : '' }}>
                      {{ $label }}
                    </option>
                  @endforeach
                </select>
              </div>
              <div class="col-md-3 mb-3">
                <label class="form-label">Bulan</label>
                <select name="bulan" class="form-select">
                  <option value="">Semua Bulan</option>
                  @for($i = 1; $i <= 12; $i++)
                    <option value="{{ $i }}" {{ request('bulan') == $i ? 'selected' : '' }}>
                      {{ \Carbon\Carbon::create()->month($i)->format('F') }}
                    </option>
                  @endfor
                </select>
              </div>
              <div class="col-md-3 mb-3">
                <label class="form-label">Tahun</label>
                <select name="tahun" class="form-select">
                  <option value="">Semua Tahun</option>
                  @for($i = date('Y'); $i >= date('Y') - 5; $i--)
                    <option value="{{ $i }}" {{ request('tahun') == $i ? 'selected' : '' }}>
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
                  <a href="{{ route('pengaduan.index') }}" class="btn btn-secondary">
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
        <div class="card-header d-flex justify-content-between align-items-center">
          <h5 class="card-title mb-0">Daftar Pengaduan</h5>
          @if(auth()->user()->canCreatePengaduan())
            <a href="{{ route('pengaduan.create') }}" class="btn btn-primary">
              <i class="ti ti-plus me-1"></i> Buat Pengaduan
            </a>
          @endif
        </div>
        <div class="card-body">
          @if($pengaduans->count() > 0)
            <div class="table-responsive">
              <table class="table table-hover">
                <thead>
                  <tr>
                    <th>No</th>
                    @if(auth()->user()->isAdmin() || auth()->user()->isGuru())
                      <th>Siswa</th>
                    @endif
                    <th>Judul</th>
                    <th>Status</th>
                    <th>Tanggal Kejadian</th>
                    <th>Dibuat</th>
                    <th>Aksi</th>
                  </tr>
                </thead>
                <tbody>
                  @foreach($pengaduans as $index => $pengaduan)
                  <tr>
                    <td>{{ ($pengaduans->currentPage() - 1) * $pengaduans->perPage() + $index + 1 }}</td>
                    @if(auth()->user()->isAdmin() || auth()->user()->isGuru())
                      <td>
                        {{ $pengaduan->is_anonim ? 'Anonim' : ($pengaduan->siswa->nama ?? '-') }}
                        @if($pengaduan->siswa && $pengaduan->siswa->rombel)
                          <br><small class="text-muted">{{ $pengaduan->siswa->rombel->nama }}</small>
                        @endif
                      </td>
                    @endif
                    <td>
                      <strong>{{ $pengaduan->judul }}</strong>
                      @if($pengaduan->buktiPengaduans->count() > 0)
                        <br><small class="text-info">
                          <i class="ti ti-photo"></i> {{ $pengaduan->buktiPengaduans->count() }} bukti
                        </small>
                      @endif
                    </td>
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
                    <td>{{ $pengaduan->tanggal_kejadian->format('d/m/Y') }}</td>
                    <td>{{ $pengaduan->created_at->format('d/m/Y H:i') }}</td>
                    <td>
                      <div class="btn-group">
                        <a href="{{ route('pengaduan.show', $pengaduan->id) }}" class="btn btn-sm btn-primary">
                          <i class="ti ti-eye"></i>
                        </a>
                        
                        @if(auth()->user()->isGuru() && $pengaduan->status === 'menunggu_persetujuan_wali_kelas')
                          @if($pengaduan->wali_kelas_id === auth()->user()->guru_id)
                            <form action="{{ route('pengaduan.approve', $pengaduan->id) }}" method="POST" class="d-inline">
                              @csrf
                              <button type="submit" class="btn btn-sm btn-success" onclick="return confirm('Setujui pengaduan ini?')" title="Setujui">
                                <i class="ti ti-check"></i>
                              </button>
                            </form>
                            <button type="button" class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#rejectModal{{ $pengaduan->id }}" title="Tolak">
                              <i class="ti ti-x"></i>
                            </button>
                          @endif
                        @endif
                        
                        @if(auth()->user()->isAdmin() && $pengaduan->status === 'disetujui_wali_kelas')
                          <a href="{{ route('tindak_lanjut.create', $pengaduan->id) }}" class="btn btn-sm btn-info" title="Tambah Tindakan">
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
            
            <!-- Pagination -->
            <div class="d-flex justify-content-between align-items-center mt-3">
              <div>
                Menampilkan {{ $pengaduans->firstItem() }} sampai {{ $pengaduans->lastItem() }} dari {{ $pengaduans->total() }} data
              </div>
              {{ $pengaduans->links() }}
            </div>
          @else
            <div class="text-center py-5">
              <i class="ti ti-file-off" style="font-size: 3rem;"></i>
              <h5 class="mt-3">Tidak ada pengaduan</h5>
              <p class="text-muted">Belum ada pengaduan yang sesuai dengan filter yang dipilih.</p>
              @if(auth()->user()->canCreatePengaduan())
                <a href="{{ route('pengaduan.create') }}" class="btn btn-primary">
                  <i class="ti ti-plus me-2"></i> Buat Pengaduan Pertama
                </a>
              @endif
            </div>
          @endif
        </div>
      </div>
    </div>
  </div>
</div>
@endsection

<!-- Reject Modals -->
@foreach($pengaduans as $pengaduan)
  @if(auth()->user()->isGuru() && $pengaduan->status === 'menunggu_persetujuan_wali_kelas' && $pengaduan->wali_kelas_id === auth()->user()->guru_id)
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
@endforeach
