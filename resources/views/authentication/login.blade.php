<x-head />

<body>
  <div class="page-wrapper d-flex align-items-center justify-content-center min-vh-100"
    style="background: linear-gradient(135deg, #f5f7fa, #c3cfe2);">

    <div class="col-md-8 col-lg-6 col-xxl-3">
      <div class="card mb-0 shadow-lg rounded-4 p-4 p-md-5"
        style="backdrop-filter: blur(10px); background: rgba(255,255,255,0.85); transition: transform 0.3s;">

        <a class="text-center d-block mb-3">
          <img src="{{ asset('images/logo.png') }}" alt="Logo" style="height: 70px;">
        </a>

        <p class="text-center fs-5 fw-bolder mb-4 text-success" style="letter-spacing: 1px;">
          Clinical Decision Support System of Coding
        </p>

        <form action="{{ route('login-post') }}" method="POST">
          @csrf

          <div class="mb-3 position-relative">
            <label for="username" class="form-label fw-semibold">Username</label>
            <input type="text" class="form-control form-control-md @error('username') is-invalid @enderror"
              id="username" name="username" placeholder="Enter your username" style="transition: all 0.3s;">
            @error('username')
            <div class="invalid-feedback mt-1">
              <i class="fa-solid fa-triangle-exclamation"></i>
              {{ $message }}
            </div>
            @enderror
          </div>

          <div class="mb-4 position-relative">
            <label for="password" class="form-label fw-semibold">Password</label>
            <input type="password" class="form-control form-control-md @error('password') is-invalid @enderror"
              id="password" name="password" placeholder="Enter your password"
              style="transition: all 0.3s; padding-right: 40px;">
            @error('password')
            <div class="invalid-feedback mt-1">
              <i class="fa-solid fa-triangle-exclamation"></i>
              {{ $message }}
            </div>
            @enderror
          </div>

          <button type="submit" class="btn w-100 py-2 fs-5 fw-bold rounded-2"
            style="background: linear-gradient(135deg, #28a745, #218838); color: white; transition: all 0.3s;">
            Sign In
          </button>
        </form>
      </div>
    </div>
  </div>

  <x-script />
</body>

</html>