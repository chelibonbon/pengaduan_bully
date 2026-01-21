<!doctype html>
<html lang="en" class="layout-wide customizer-hide" data-assets-path="../assets/" data-template="vertical-menu-template-free">

<head>
  <meta charset="utf-8" />
  <meta name="viewport"
    content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0" />
  <meta name="robots" content="noindex, nofollow" />
  <title>Verify Account - {{ $pengaturan->judul ?? 'Home' }} </title>

  <link rel="icon" type="image/jpg" href="{{ asset('uploads/favicon.jpg') }}">
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link
    href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&ampdisplay=swap"
    rel="stylesheet" />

  <link rel="stylesheet" href="../assets/vendor/fonts/iconify-icons.css" />
  <link rel="stylesheet" href="../assets/vendor/libs/node-waves/node-waves.css" />
  <link rel="stylesheet" href="../assets/vendor/css/core.css" />
  <link rel="stylesheet" href="../assets/css/demo.css" />
  <link rel="stylesheet" href="../assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.css" />
  <link rel="stylesheet" href="../assets/vendor/css/pages/page-auth.css" />

  <script src="../assets/vendor/js/helpers.js"></script>
  <script src="../assets/js/config.js"></script>
</head>

<body>
  <div class="position-relative">
    <div class="authentication-wrapper authentication-basic container-p-y">
      <div class="authentication-inner py-6 mx-4">
        <div class="card p-sm-7 p-2">
          <div class="app-brand justify-content-center mt-5">
            <a href="{{ route('home') }}" class="app-brand-link gap-3">
              <img
                src="{{ asset(!empty($pengaturan->logo) ? 'uploads/' . $pengaturan->logo : 'assets/img/logo-white.png') }}"
                alt="Logo" style="max-height: 50px;" />
              <span class="app-brand-text demo text-heading fw-semibold">
                {{ $pengaturan->judul ?? 'Home' }}
              </span>
            </a>
          </div>
          <div class="card-body mt-1">
            <h4 class="mb-1">Verify Your Account 🔑</h4>
            <p class="mb-5">Enter the activation code we sent to your email.</p>

            <form method="POST" action="{{ route('verify.submit') }}">
              @csrf

              <div class="form-floating form-floating-outline mb-4">
                <input type="email" class="form-control" id="email" name="email"
                  placeholder="Enter your email" value="{{ old('email') }}" required />
                <label for="email">Email</label>
                @error('email') <div class="text-danger mt-1">{{ $message }}</div> @enderror
              </div>

              <div class="form-floating form-floating-outline mb-4">
                <input type="text" class="form-control" id="activation_code"
                  name="activation_code" placeholder="Enter activation code" required />
                <label for="activation_code">Activation Code</label>
                @error('activation_code') <div class="text-danger mt-1">{{ $message }}</div> @enderror
              </div>

              <button type="submit" class="btn btn-success d-grid w-100 mb-3">Verify</button>
              <p class="text-center">
                <span>Didn’t receive the code?</span>
                <a href="{{ route('register.form') }}"><span>Register again</span></a>
              </p>
            </form>
          </div>
        </div>
        <img src="../assets/img/illustrations/tree-3.png" alt="auth-tree"
          class="authentication-image-object-left d-none d-lg-block" />
        <img src="../assets/img/illustrations/auth-basic-mask-light.png"
          class="authentication-image d-none d-lg-block scaleX-n1-rtl" height="172" alt="triangle-bg" />
        <img src="../assets/img/illustrations/tree.png" alt="auth-tree"
          class="authentication-image-object-right d-none d-lg-block" />
      </div>
    </div>
  </div>

  <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/js/all.min.js"
    crossorigin="anonymous"></script>
</body>
</html>
