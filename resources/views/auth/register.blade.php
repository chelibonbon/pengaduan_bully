<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0" />
    <meta name="robots" content="noindex, nofollow" />

    <title>Registrasi - Sistem Pengaduan Bullying</title>

    <link rel="icon" type="image/jpg" href="{{ asset('uploads/favicon.jpg') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Crimson+Text:wght@400;600;700&display=swap" rel="stylesheet" />

    <link rel="stylesheet" href="{{ asset('assets/vendor/fonts/iconify-icons.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/node-waves/node-waves.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/vendor/css/core.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/css/demo.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/vendor/css/pages/page-auth.css') }}" />

    <style>
      input::placeholder {
        color: #f0f0f0;
      }
    </style>

    <script src="{{ asset('assets/vendor/js/helpers.js') }}"></script>
    <script src="{{ asset('assets/js/config.js') }}"></script>
  </head>

  <body style="background: linear-gradient(to bottom, white 50%, transparent 100%), url('{{ asset('assets/img/backgrounds/blue-bg.jpg') }}'); background-size: cover; background-position: center; background-repeat: no-repeat;">
    <div class="position-relative">
      <div class="authentication-wrapper authentication-basic container-p-y">
        <div class="authentication-inner py-6 mx-4">
          <div class="card p-sm-7 p-2" style="background-color: rgba(67, 112, 245, 0.7); border-radius: 50px;">

            <div class="card-body mt-1" style="color: white;">
              <h3 class="mb-4" style="color: white; text-align: center">Registrasi Akun</h3>
              <p class="mb-5">Buat akun baru untuk mengakses sistem pengaduan bullying</p>

              @if($errors->any())
                <div class="alert alert-danger">
                  <ul class="mb-0">
                    @foreach($errors->all() as $error)
                      <li>{{ $error }}</li>
                    @endforeach
                  </ul>
                </div>
              @endif

              <form method="POST" action="{{ route('register') }}" class="mb-5">
                @csrf

                <div class="mb-4">
                  <label for="name" class="form-label" style="color: white;">Nama Lengkap</label>
                  <input type="text" id="name" name="name" class="form-control" placeholder="Masukkan nama lengkap" value="{{ old('name') }}" required style="border: 1px solid white; color: white; border-radius: 10px;">
                  @error('name') <div class="text-white mt-1">{{ $message }}</div> @enderror
                </div>

                <div class="mb-4">
                  <label for="email" class="form-label" style="color: white;">Email</label>
                  <input type="email" id="email" name="email" class="form-control" placeholder="Masukkan email" value="{{ old('email') }}" required style="border: 1px solid white; color: white; border-radius: 10px;">
                  @error('email') <div class="text-white mt-1">{{ $message }}</div> @enderror
                </div>

                <div class="mb-4">
                  <label for="phone" class="form-label" style="color: white;">No. Telepon</label>
                  <input type="tel" id="phone" name="phone" class="form-control" placeholder="Masukkan nomor telepon" value="{{ old('phone') }}" required style="border: 1px solid white; color: white; border-radius: 10px;">
                  @error('phone') <div class="text-white mt-1">{{ $message }}</div> @enderror
                </div>

                <div class="mb-4">
                  <label for="role" class="form-label" style="color: white;">Daftar Sebagai</label>
                  <select id="role" name="role" class="form-control" required style="border: 1px solid white; color: white; border-radius: 10px; background-color: rgba(255,255,255,0.1);">
                    <option value="">Pilih peran</option>
                    <option value="siswa" {{ old('role') == 'siswa' ? 'selected' : '' }}>Siswa</option>
                    <option value="guru" {{ old('role') == 'guru' ? 'selected' : '' }}>Guru</option>
                  </select>
                  @error('role') <div class="text-white mt-1">{{ $message }}</div> @enderror
                </div>

                <div class="mb-4" id="siswa_field" style="display: none;">
                  <label for="siswa_id" class="form-label" style="color: white;">Data Siswa</label>
                  <select id="siswa_id" name="siswa_id" class="form-control" style="border: 1px solid white; color: white; border-radius: 10px; background-color: rgba(255,255,255,0.1);">
                    <option value="">Pilih data siswa</option>
                  </select>
                  @error('siswa_id') <div class="text-white mt-1">{{ $message }}</div> @enderror
                </div>

                <div class="mb-4" id="guru_field" style="display: none;">
                  <label for="guru_id" class="form-label" style="color: white;">Data Guru</label>
                  <select id="guru_id" name="guru_id" class="form-control" style="border: 1px solid white; color: white; border-radius: 10px; background-color: rgba(255,255,255,0.1);">
                    <option value="">Pilih data guru</option>
                  </select>
                  @error('guru_id') <div class="text-white mt-1">{{ $message }}</div> @enderror
                </div>

                <div class="mb-4">
                  <label for="password" class="form-label" style="color: white;">Password</label>
                  <input type="password" id="password" name="password" class="form-control" placeholder="Masukkan password" required style="border: 1px solid white; color: white; border-radius: 10px;">
                  @error('password') <div class="text-white mt-1">{{ $message }}</div> @enderror
                </div>

                <div class="mb-5">
                  <label for="password_confirmation" class="form-label" style="color: white;">Konfirmasi Password</label>
                  <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" placeholder="Konfirmasi password" required style="border: 1px solid white; color: white; border-radius: 10px;">
                  @error('password_confirmation') <div class="text-white mt-1">{{ $message }}</div> @enderror
                </div>

                <div class="mb-5">
                  <button class="btn btn-white d-grid w-100 rounded-pill" type="submit">Daftar</button>
                </div>

                <p class="text-center">
                  Sudah punya akun? <a href="{{ route('login.form') }}" class="text-white">Login di sini</a>
                </p>
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
      $(document).ready(function() {
        // Toggle fields based on role selection
        $('#role').change(function() {
          var role = $(this).val();
          
          $('#siswa_field, #guru_field').hide();
          $('#siswa_id, #guru_id').prop('required', false);
          
          if (role === 'siswa') {
            $('#siswa_field').show();
            $('#siswa_id').prop('required', true);
            loadSiswaData();
          } else if (role === 'guru') {
            $('#guru_field').show();
            $('#guru_id').prop('required', true);
            loadGuruData();
          }
        });

        function loadSiswaData() {
          $.get('{{ route("api.siswa.search") }}', {search: ''}, function(data) {
            $('#siswa_id').empty().append('<option value="">Pilih data siswa</option>');
            $.each(data, function(key, value) {
              $('#siswa_id').append('<option value="' + value.id + '">' + value.text + '</option>');
            });
          });
        }

        function loadGuruData() {
          $.get('{{ route("api.guru.search") }}', {search: ''}, function(data) {
            $('#guru_id').empty().append('<option value="">Pilih data guru</option>');
            $.each(data, function(key, value) {
              $('#guru_id').append('<option value="' + value.id + '">' + value.text + '</option>');
            });
          });
        }
      });
    </script>
  </body>
</html>
