@extends('layouts.app')

@section('title', 'Profil Saya')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
  <h4 class="fw-bold py-3 mb-4">
    <span class="text-muted fw-light">Akun /</span> Profil Saya
  </h4>

  <div class="row">
    <!-- Profile Info -->
    <div class="col-lg-4 mb-4">
      <div class="card">
        <div class="card-body text-center">
          <div class="avatar avatar-xl mb-3">
            <div class="avatar-initial bg-label-primary rounded-circle">
              {{ strtoupper(substr($user->name, 0, 2)) }}
            </div>
          </div>
          <h5 class="card-title mb-1">{{ $user->name }}</h5>
          <p class="card-text text-muted">{{ $user->role_label }}</p>
          
          @if($user->isSiswa() && $user->siswa)
            <div class="mt-3">
              <p class="mb-1"><strong>NIS:</strong> {{ $user->siswa->nis }}</p>
              <p class="mb-1"><strong>Rombel:</strong> {{ $user->siswa->rombel->nama ?? '-' }}</p>
            </div>
          @endif
          
          @if($user->isGuru() && $user->guru)
            <div class="mt-3">
              <p class="mb-1"><strong>NIP:</strong> {{ $user->guru->nip }}</p>
              <p class="mb-1"><strong>Rombel:</strong> {{ $user->guru->rombel->nama ?? '-' }}</p>
              @if($user->guru->is_kesiswaan)
                <p class="mb-1"><span class="badge bg-info">Guru Kesiswaan</span></p>
              @endif
            </div>
          @endif
        </div>
      </div>
    </div>

    <!-- Edit Profile Form -->
    <div class="col-lg-8 mb-4">
      <div class="card">
        <div class="card-header">
          <h5 class="card-title mb-0">Edit Profil</h5>
        </div>
        <div class="card-body">
          <form method="POST" action="{{ route('profile.update') }}">
            @csrf
            @method('PATCH')

            <div class="row">
              <div class="col-md-6 mb-4">
                <label for="name" class="form-label">Nama Lengkap</label>
                <input type="text" id="name" name="name" class="form-control" 
                       value="{{ old('name', $user->name) }}" required>
                @error('name') <div class="text-danger mt-1">{{ $message }}</div> @enderror
              </div>

              <div class="col-md-6 mb-4">
                <label for="email" class="form-label">Email</label>
                <input type="email" id="email" name="email" class="form-control" 
                       value="{{ old('email', $user->email) }}" required>
                @error('email') <div class="text-danger mt-1">{{ $message }}</div> @enderror
              </div>
            </div>

            <div class="row">
              <div class="col-md-6 mb-4">
                <label for="phone" class="form-label">No. Telepon</label>
                <input type="tel" id="phone" name="phone" class="form-control" 
                       value="{{ old('phone', $user->phone) }}" required>
                @error('phone') <div class="text-danger mt-1">{{ $message }}</div> @enderror
              </div>

              <div class="col-md-6 mb-4">
                <label class="form-label">Role</label>
                <input type="text" class="form-control" value="{{ $user->role_label }}" readonly>
              </div>
            </div>

            <div class="row">
              <div class="col-md-6 mb-4">
                <label for="current_password" class="form-label">Password Saat Ini</label>
                <input type="password" id="current_password" name="current_password" class="form-control" 
                       placeholder="Isi jika ingin mengubah password">
                @error('current_password') <div class="text-danger mt-1">{{ $message }}</div> @enderror
              </div>

              <div class="col-md-6 mb-4">
                <label for="new_password" class="form-label">Password Baru</label>
                <input type="password" id="new_password" name="new_password" class="form-control" 
                       placeholder="Kosongkan jika tidak ingin mengubah">
                @error('new_password') <div class="text-danger mt-1">{{ $message }}</div> @enderror
              </div>
            </div>

            <div class="row">
              <div class="col-md-6 mb-4">
                <label for="password_confirmation" class="form-label">Konfirmasi Password Baru</label>
                <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" 
                       placeholder="Konfirmasi password baru">
                @error('password_confirmation') <div class="text-danger mt-1">{{ $message }}</div> @enderror
              </div>
            </div>

            <div class="row">
              <div class="col-12">
                <button type="submit" class="btn btn-primary me-2">
                  <i class="ti ti-save me-2"></i> Simpan Perubahan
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

  <!-- Account Info -->
  <div class="row">
    <div class="col-12">
      <div class="card">
        <div class="card-header">
          <h5 class="card-title mb-0">Informasi Akun</h5>
        </div>
        <div class="card-body">
          <div class="row">
            <div class="col-md-3 mb-3">
              <div class="text-center">
                <h6 class="text-muted">Status Akun</h6>
                <span class="badge bg-{{ $user->is_active ? 'success' : 'danger' }} fs-6">
                  {{ $user->is_active ? 'Aktif' : 'Tidak Aktif' }}
                </span>
              </div>
            </div>
            <div class="col-md-3 mb-3">
              <div class="text-center">
                <h6 class="text-muted">Tanggal Daftar</h6>
                <p class="mb-0">{{ $user->created_at->format('d/m/Y') }}</p>
              </div>
            </div>
            <div class="col-md-3 mb-3">
              <div class="text-center">
                <h6 class="text-muted">Terakhir Update</h6>
                <p class="mb-0">{{ $user->updated_at->format('d/m/Y H:i') }}</p>
              </div>
            </div>
            <div class="col-md-3 mb-3">
              <div class="text-center">
                <h6 class="text-muted">Email Terverifikasi</h6>
                <span class="badge bg-{{ $user->is_verified ?? false ? 'success' : 'warning' }} fs-6">
                  {{ $user->is_verified ?? false ? 'Ya' : 'Tidak' }}
                </span>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection
