@extends('layouts.app')

@section('title', 'Buat Pengaduan Baru')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
  <h4 class="fw-bold py-3 mb-4">
    <span class="text-muted fw-light">Pengaduan /</span> Buat Pengaduan Baru
  </h4>

  <div class="row">
    <div class="col-12">
      <div class="card">
        <div class="card-header">
          <h5 class="card-title mb-0">Form Pengaduan</h5>
        </div>
        <div class="card-body">
          <form method="POST" action="{{ route('pengaduan.store') }}" enctype="multipart/form-data">
            @csrf

            <div class="row">
              <div class="col-md-6 mb-4">
                <label for="judul" class="form-label">Judul Pengaduan <span class="text-danger">*</span></label>
                <input type="text" id="judul" name="judul" class="form-control" 
                       placeholder="Masukkan judul pengaduan" value="{{ old('judul') }}" required>
                @error('judul') <div class="text-danger mt-1">{{ $message }}</div> @enderror
              </div>

              <div class="col-md-6 mb-4">
                <label for="tempat_kejadian" class="form-label">Tempat Kejadian <span class="text-danger">*</span></label>
                <input type="text" id="tempat_kejadian" name="tempat_kejadian" class="form-control" 
                       placeholder="Misal: Kelas X-1, Lapangan, Kantin, dll" value="{{ old('tempat_kejadian') }}" required>
                @error('tempat_kejadian') <div class="text-danger mt-1">{{ $message }}</div> @enderror
              </div>
            </div>

            <div class="row">
              <div class="col-md-6 mb-4">
                <label for="tanggal_kejadian" class="form-label">Tanggal Kejadian <span class="text-danger">*</span></label>
                <input type="date" id="tanggal_kejadian" name="tanggal_kejadian" class="form-control" 
                       value="{{ old('tanggal_kejadian') }}" required max="{{ date('Y-m-d') }}">
                @error('tanggal_kejadian') <div class="text-danger mt-1">{{ $message }}</div> @enderror
              </div>

              <div class="col-md-6 mb-4">
                <label for="waktu_kejadian" class="form-label">Waktu Kejadian</label>
                <input type="time" id="waktu_kejadian" name="waktu_kejadian" class="form-control" 
                       value="{{ old('waktu_kejadian') }}">
                @error('waktu_kejadian') <div class="text-danger mt-1">{{ $message }}</div> @enderror
              </div>
            </div>

            <div class="mb-4">
              <label for="deskripsi" class="form-label">Deskripsi Kejadian <span class="text-danger">*</span></label>
              <textarea id="deskripsi" name="deskripsi" class="form-control" rows="5" 
                        placeholder="Jelaskan secara detail kejadian yang dialami..." required>{{ old('deskripsi') }}</textarea>
              @error('deskripsi') <div class="text-danger mt-1">{{ $message }}</div> @enderror
            </div>

            <div class="row">
              <div class="col-md-6 mb-4">
                <label for="pelapor" class="form-label">Nama Pelapor (jika tidak anonim)</label>
                <input type="text" id="pelapor" name="pelapor" class="form-control" 
                       placeholder="Masukkan nama pelapor (kosongkan jika anonim)" value="{{ old('pelapor') }}">
                @error('pelapor') <div class="text-danger mt-1">{{ $message }}</div> @enderror
              </div>

              <div class="col-md-6 mb-4">
                <div class="form-check mt-4">
                  <input class="form-check-input" type="checkbox" name="is_anonim" id="is_anonim" 
                         value="1" {{ old('is_anonim') ? 'checked' : '' }}>
                  <label class="form-check-label" for="is_anonim">
                    Saya ingin melaporkan secara anonim
                  </label>
                </div>
              </div>
            </div>

            <div class="mb-4">
              <label class="form-label">Upload Bukti (Opsional)</label>
              <div class="border rounded p-3">
                <div id="bukti-container">
                  <div class="bukti-item mb-3">
                    <div class="row">
                      <div class="col-md-8 mb-2">
                        <input type="file" name="bukti[]" class="form-control" accept="image/*,video/*,.pdf,.doc,.docx">
                        <small class="text-muted">Format: JPG, PNG, MP4, PDF, DOC, DOCX (Max: 10MB)</small>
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
                <div class="alert alert-info">
                  <i class="ti ti-info-circle me-2"></i>
                  <strong>Informasi Penting:</strong>
                  <ul class="mb-0 mt-2">
                    <li>Pengaduan akan ditinjau terlebih dahulu oleh wali kelas</li>
                    <li>Setelah disetujui, pengaduan akan ditindaklanjuti oleh pihak kesiswaan</li>
                    <li>Semua pengaduan akan dirahasiakan identitas pelapor jika memilih opsi anonim</li>
                    <li>Harap memberikan informasi yang akurat dan jujur</li>
                  </ul>
                </div>
              </div>
            </div>

            <div class="row">
              <div class="col-12">
                <button type="submit" class="btn btn-primary me-2">
                  <i class="ti ti-send me-2"></i> Kirim Pengaduan
                </button>
                <a href="{{ route('dashboard') }}" class="btn btn-secondary">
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
@endsection

@push('scripts')
<script>
  let buktiCount = 1;

  function addBuktiField() {
    buktiCount++;
    const buktiHtml = `
      <div class="bukti-item mb-3">
        <div class="row">
          <div class="col-md-8 mb-2">
            <input type="file" name="bukti[]" class="form-control" accept="image/*,video/*,.pdf,.doc,.docx">
            <small class="text-muted">Format: JPG, PNG, MP4, PDF, DOC, DOCX (Max: 10MB)</small>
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

  // Auto-hide pelapor field when anonim is checked
  document.getElementById('is_anonim').addEventListener('change', function() {
    const pelaporField = document.getElementById('pelapor');
    if (this.checked) {
      pelaporField.value = '';
      pelaporField.disabled = true;
    } else {
      pelaporField.disabled = false;
    }
  });
</script>
@endpush
