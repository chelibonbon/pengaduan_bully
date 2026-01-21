@extends('layouts.app')

@section('title', 'Tambah Tindak Lanjut')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
  <h4 class="fw-bold py-3 mb-4">
    <span class="text-muted fw-light">Tindak Lanjut /</span> Tambah
  </h4>

  <div class="row">
    <div class="col-12">
      <div class="card">
        <div class="card-header">
          <h5 class="card-title mb-0">Form Tindak Lanjut</h5>
        </div>
        <div class="card-body">
          <!-- Info Pengaduan -->
          <div class="alert alert-info mb-4">
            <h6><i class="ti ti-info-circle me-2"></i>Informasi Pengaduan</h6>
            <div class="row">
              <div class="col-md-6">
                <strong>Judul:</strong> {{ $pengaduan->judul }}<br>
                <strong>Siswa:</strong> {{ $pengaduan->is_anonim ? 'Anonim' : ($pengaduan->siswa->nama ?? '-') }}<br>
                <strong>Tanggal Kejadian:</strong> {{ $pengaduan->tanggal_kejadian->format('d/m/Y') }}
              </div>
              <div class="col-md-6">
                <strong>Tempat:</strong> {{ $pengaduan->tempat_kejadian }}<br>
                <strong>Status:</strong> <span class="badge bg-info">{{ $pengaduan->status_label }}</span>
              </div>
            </div>
          </div>

          <form method="POST" action="{{ route('tindak_lanjut.store', $pengaduan->id) }}" enctype="multipart/form-data">
            @csrf

            <div class="row">
              <div class="col-md-6 mb-4">
                <label for="jenis_tindakan" class="form-label">Jenis Tindakan <span class="text-danger">*</span></label>
                <select id="jenis_tindakan" name="jenis_tindakan" class="form-select" required>
                  <option value="">Pilih jenis tindakan</option>
                  @foreach(\App\Models\TindakLanjut::getJenisTindakanOptions() as $value => $label)
                    <option value="{{ $value }}">{{ $label }}</option>
                  @endforeach
                </select>
                @error('jenis_tindakan') <div class="text-danger mt-1">{{ $message }}</div> @enderror
              </div>

              <div class="col-md-6 mb-4">
                <label for="tanggal_tindakan" class="form-label">Tanggal Tindakan <span class="text-danger">*</span></label>
                <input type="date" id="tanggal_tindakan" name="tanggal_tindakan" class="form-control" 
                       value="{{ old('tanggal_tindakan') }}" required>
                @error('tanggal_tindakan') <div class="text-danger mt-1">{{ $message }}</div> @enderror
              </div>
            </div>

            <div class="mb-4">
              <label for="deskripsi_tindakan" class="form-label">Deskripsi Tindakan <span class="text-danger">*</span></label>
              <textarea id="deskripsi_tindakan" name="deskripsi_tindakan" class="form-control" rows="4" 
                        placeholder="Jelaskan tindakan yang akan dilakukan..." required>{{ old('deskripsi_tindakan') }}</textarea>
              @error('deskripsi_tindakan') <div class="text-danger mt-1">{{ $message }}</div> @enderror
            </div>

            <div class="mb-4">
              <label class="form-label">Upload Bukti Tindakan (Opsional)</label>
              <div class="border rounded p-3">
                <div id="bukti-container">
                  <div class="bukti-item mb-3">
                    <div class="row">
                      <div class="col-md-8 mb-2">
                        <input type="file" name="bukti[]" class="form-control" accept="image/*,.pdf,.doc,.docx">
                        <small class="text-muted">Format: JPG, PNG, PDF, DOC, DOCX (Max: 10MB)</small>
                      </div>
                      <div class="col-md-4 mb-2">
                        <input type="text" name="keterangan_bukti[]" class="form-control" 
                               placeholder="Keterangan bukti" value="{{ old('keterangan_bukti.0') }}">
                      </div>
                    </div>
                  </div>
                </div>
                <button type="button" class="btn btn-outline-primary btn-sm" onclick="addBuktiField()">
                  <i class="ti ti-plus me-1"></i> Tambah Bukti
                </button>
              </div>
            </div>

            <div class="row">
              <div class="col-12">
                <button type="submit" class="btn btn-primary me-2">
                  <i class="ti ti-save me-2"></i> Simpan Tindak Lanjut
                </button>
                <a href="{{ route('pengaduan.show', $pengaduan->id) }}" class="btn btn-secondary">
                  <i class="ti ti-arrow-left me-2"></i> Kembali
                </a>
              </div>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>

@push('scripts')
<script>
  let buktiCount = 1;

  function addBuktiField() {
    buktiCount++;
    const buktiHtml = `
      <div class="bukti-item mb-3">
        <div class="row">
          <div class="col-md-8 mb-2">
            <input type="file" name="bukti[]" class="form-control" accept="image/*,.pdf,.doc,.docx">
            <small class="text-muted">Format: JPG, PNG, PDF, DOC, DOCX (Max: 10MB)</small>
          </div>
          <div class="col-md-3 mb-2">
            <input type="text" name="keterangan_bukti[]" class="form-control" placeholder="Keterangan bukti">
          </div>
          <div class="col-md-1 mb-2">
            <button type="button" class="btn btn-danger btn-sm" onclick="removeBuktiField(this)">
              <i class="ti ti-trash"></i>
            </button>
          </div>
        </div>
      </div>
    `;
    
    document.getElementById('bukti-container').insertAdjacentHTML('beforeend', buktiHtml);
  }

  function removeBuktiField(button) {
    const buktiItem = button.closest('.bukti-item');
    buktiItem.remove();
  }
</script>
@endpush
