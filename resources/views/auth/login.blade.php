
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0" />
    <meta name="robots" content="noindex, nofollow" />

    <title>Login - {{ $pengaturan->judul ?? 'Home' }} </title>


    <link rel="icon" type="image/jpg" href="{{ asset('uploads/favicon.jpg') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Crimson+Text:wght@400;600;700&display=swap" rel="stylesheet" />

    <link rel="stylesheet" href="../assets/vendor/fonts/iconify-icons.css" />
    <link rel="stylesheet" href="../assets/vendor/libs/node-waves/node-waves.css" />
    <link rel="stylesheet" href="../assets/vendor/css/core.css" />
    <link rel="stylesheet" href="../assets/css/demo.css" />
    <link rel="stylesheet" href="../assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.css" />
    <link rel="stylesheet" href="../assets/vendor/css/pages/page-auth.css" />

    <style>
      input::placeholder {
        color: #f0f0f0; /* Light white color for placeholders */
      }
    </style>

    <script src="../assets/vendor/js/helpers.js"></script>
    <script src="../assets/js/config.js"></script>
  </head>

  <body style="background: linear-gradient(to bottom, white 50%, transparent 100%), url('{{ asset('assets/img/backgrounds/blue-bg.jpg') }}'); background-size: cover; background-position: center; background-repeat: no-repeat;">
    <div class="position-relative">
      <div class="authentication-wrapper authentication-basic container-p-y">
        <div class="authentication-inner py-6 mx-4">
          <div class="card p-sm-7 p-2" style="background-color: rgba(67, 112, 245, 0.7); border-radius: 50px;">


            <div class="card-body mt-1" style="color: white;">
              <h3 class="mb-4" style="color: white; text-align: center">LOGIN to {{ $pengaturan->judul ?? 'Home' }}</h3>
              <p class="mb-5">Please sign-in to your account and start the adventure</p>

              <!-- Laravel Login Form -->
              <form method="POST" action="{{ route('login') }}" class="mb-5">
                @csrf

                <div class="mb-5">
                  <label for="email" class="form-label" style="color: white;">Email</label>
                  <input type="email" id="email" name="email" class="form-control" placeholder="Enter your email" value="{{ old('email') }}" required autofocus style="border: 1px solid white; color: white; border-radius: 10px;">
                  @error('email') <div class="text-white mt-1">{{ $message }}</div> @enderror
                </div>

                <div class="mb-5">
                  <label for="password" class="form-label" style="color: white;">Password</label>
                    <input type="password" id="password" name="password" class="form-control" placeholder="••••••••" required style="border: 1px solid white; color: white; border-radius: 10px;">
                  @error('password') <div class="text-white mt-1">{{ $message }}</div> @enderror
                </div>

                <div class="mb-5 pb-2 d-flex justify-content-between pt-2 align-items-center">
                  <div class="form-check mb-0">
                  <input class="form-check-input" type="checkbox" name="remember" id="remember-me" {{ old('remember') ? 'checked' : '' }}>
<label class="form-check-label" for="remember-me"> Remember Me </label>

                  </div>

                </div>

                <div class="mb-5">
                  <button class="btn btn-white d-grid w-100 rounded-pill" type="submit">Login</button>

                </div>
              </form>
              
              <div class="text-center mb-4">
                <p class="mb-0">Belum punya akun? <a href="{{ route('register.form') }}" class="text-white text-decoration-underline">Daftar di sini</a></p>
              </div>
            </div>
          </div>

<script>
  document.addEventListener('DOMContentLoaded', function () {

    togglePassword.addEventListener('click', function () {
      const isPasswordVisible = passwordInput.type === 'text';
      passwordInput.type = isPasswordVisible ? 'password' : 'text';
      icon.classList.toggle('ri-eye-off-line', isPasswordVisible);
      icon.classList.toggle('ri-eye-line', !isPasswordVisible);
    });
  });


</script>

        </div>
      </div>
    </div>
  </body>
</html>
