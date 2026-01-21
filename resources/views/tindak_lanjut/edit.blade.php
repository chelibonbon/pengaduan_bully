@extends('layouts.app')

@section('title', 'Edit Tindak Lanjut')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
  <h4 class="fw-bold py-3 mb-4">
    <span class="text-muted fw-light">Tindak Lanjut /</span> Edit
  </h4>

  <div class="row">
    <div class="col-12">
      <div class="card">
        <div class="card-header">
          <h5 class="card-title mb-0">Edit Tindak Lanjut</h5>
        </div>
        <div class="card-body">
          <!-- Info Pengaduan -->
          <div class="alert alert-info mb-4">
            <h6><i class="ti ti-info-circle me-2"></i>Informasi Pengaduan</h6>
            <div class="row">
              <div class="col-md-6">
                <strong>Judul:</strong> {{ $tindakLanjut->pengaduan->judul }}<br>
                <strong>Siswa:</strong> {{ $tindakLanjut->pengaduan->is_anonim ? 'Anonim' : ($tindakLanjut->pengaduan->siswa->nama ?? '-') }}<br>
                <strong>Tanggal Kejadian:</strong> {{ $tindakLanjut->pengaduan->tanggal_kejadian->format('d/m/Y') }}
              </div>
              <div class="col-md-6">
                <strong>Tempat:</strong> {{ $tindakLanjut->pengaduan->tempat_kejadian }}<br>
                <strong>Status:</strong> <span class="badge bg-info">{{ $tindakLanjut->pengaduan->status_label }}</span>
              </div>
            </div>
          </div>

          <form method="POST" action="{{ route('tindak_lanjut.update', $tindakLanjut->id) }}" enctype="multipart/form-data">
            @csrf
            @method('PATCH')

            <div class="row">
              <div class="col-md-6 mb-4">
                <label for="jenis_tindakan" class="form-label">Jenis Tindakan <span class="text-danger">*</span></label>
                <select id="jenis_tindakan" name="jenis_tindakan" class="form-select" required>
                  <option value="">Pilih jenis tindakan</option>
                  @foreach(\App\Models\TindakLanjut::getJenisTindakanOptions() as $value => $label)
                    <option value="{{ $value }}" {{ $tindakLanjut->jenis_tindakan == $value ? 'selected' : '' }}>
                      {{ $label }}
                    </option>
                  @endforeach
                </select>
                @error('jenis_tindakan') <div class="text-danger mt-1">{{ $message }}</div> @enderror
              </div>

              <div class="col-md-6 mb-4">
                <label for="tanggal_tindakan" class="form-label">Tanggal Tindakan <span class="text-danger">*</span></label>
                <input type="date" id="tanggal_tindakan" name="tanggal_tindakan" class="form-control" 
                       value="{{ old('tanggal_tindakan', $tindakLanjut->tanggal_tindakan->format('Y-m-d')) }}" required>
                @error('tanggal_tindakan') <div class="text-danger mt-1">{{ $message }}</div> @enderror
              </div>
            </div>

            <div class="mb-4">
              <label for="deskripsi_tindakan" class="form-label">Deskripsi Tindakan <span class="text-danger">*</span></label>
              <textarea id="deskripsi_tindakan" name="deskripsi_tindakan" class="form-control" rows="4" 
                        placeholder="Jelaskan tindakan yang dilakukan..." required>{{ old('deskripsi_tindakan', $tindakLanjut->deskripsi_tindakan) }}</textarea>
              @error('deskripsi_tindakan') <div class="text-danger mt-1">{{ $message }}</div> @enderror
            </div>

            <div class="row">
              <div class="col-md-6 mb-4">
                <label for="hasil_tindakan" class="form-label">Hasil Tindakan</label>
                <textarea id="hasil_tindakan" name="hasil_tindakan" class="form-control" rows="3" 
                          placeholder="Jelaskan hasil dari tindakan...">{{ old('hasil_tindakan', $tindakLanjut->hasil_tindakan) }}</textarea>
                @error('hasil_tindakan') <div class="text-danger mt-1">{{ $message }}</div> @enderror
              </div>

              <div class="col-md-6 mb-4">
                <label for="tanggal_selesai_tindakan" class="form-label">Tanggal Selesai Tindakan</label>
                <input type="date" id="tanggal_selesai_tindakan" name="tanggal_selesai_tindakan" class="form-control" 
                       value="{{ old('tanggal_selesai_tindakan', $tindakLanjut->tanggal_selesai_tindakan ? $tindakLanjut->tanggal_selesai_tindakan->format('Y-m-d') : '') }}">
                @error('tanggal_selesai_tindakan') <div class="text-danger mt-1">{{ $message }}</div> @enderror
              </div>
            </div>

            <div class="mb-4">
              <label class="form-label">Upload Bukti Tambahan (Opsional)</label>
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
                               placeholder="Keterangan bukti">
                      </div>
                    </div>
                  </div>
                </div>
                <button type="button" class="btn btn-outline-primary btn-sm" onclick="addBuktiField()">
                  <i class="ti ti-plus me-1"></i> Tambah Bukti
                </button>
              </div>
            </div>

            <!-- Bukti yang sudah ada -->
            @if($tindakLanjut->buktiTindakLanjuts->count() > 0)
            <div class="mb-4">
              <h6>Bukti yang Sudah Ada:</h6>
              <div class="row">
                @foreach($tindakLanjut->buktiTindakLanjuts as $bukti)
                <div class="col-md-6 mb-2">
                  <div class="border rounded p-2">
                    <small class="text-muted">{{ $bukti->file_name }}</small><br>
                    <a href="{{ $bukti->file_url }}" target="_blank" class="btn btn-sm btn-outline-primary">
                      <i class="ti ti-download"></i> Download
                    </a>
                    <form action="{{ route('bukti_tindak_lanjut.destroy', $bukti->id) }}" method="POST" class="d-inline">
                      @csrf
                      @method('DELETE')
                      <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Hapus bukti ini?')">
                        <i class="ti ti-trash"></i>
                      </button>
                    </form>
                  </div>
                </div>
                @endforeach
              </div>
            </div>
            @endif

            <div class="row">
              <div class="col-12">
                <button type="submit" class="btn btn-primary me-2">
                  <i class="ti ti-save me-2"></i> Simpan Perubahan
                </button>
                <a href="{{ route('pengaduan.show', $tindakLanjut->pengaduan_id) }}" class="btn btn-secondary">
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
