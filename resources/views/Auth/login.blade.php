<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login | School Management</title>

  <!-- Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Bootstrap Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

  <style>
    body {
      background: linear-gradient(135deg, #4e73df, #1cc88a);
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
    .card {
      border-radius: 20px;
      overflow: hidden;
    }
    .card-header {
      font-size: 1.5rem;
      font-weight: bold;
    }
    .form-control {
      border-radius: 10px;
    }
    .btn {
      border-radius: 10px;
    }
    .login-box {
      width: 100%;
      max-width: 420px;
    }
  </style>
</head>
<body>
    <!-- Error / Success Alerts -->



  <div class="container d-flex justify-content-center align-items-center" style="min-height: 100vh;">
    <div class="login-box">
        @if(session('login_error'))
  <div class="alert alert-danger alert-dismissible fade show" role="alert">
    {{ session('login_error') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
@endif

@if(session('success'))
  <div class="alert alert-success alert-dismissible fade show" role="alert">
    {{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
@endif


      <div class="card shadow-lg">
        <div class="card-header bg-primary text-white text-center">
          <i class="bi bi-person-circle fs-1 d-block mb-2"></i>
          🔐 Login
        </div>
        <div class="card-body p-4">

          <!-- Error / Success Alerts -->
          @if ($errors->any())
            <div class="alert alert-danger">
              @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
              @endforeach
            </div>
          @endif

          @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
          @endif

          <!-- Login Form -->
          <form action="{{ route('login.attempt') }}" method="POST">
            @csrf

            <!-- Email -->
            <div class="mb-3">
              <label class="form-label fw-bold">Email Address</label>
              <div class="input-group">
                <span class="input-group-text"><i class="bi bi-envelope-fill"></i></span>
                <input type="email" name="email" value="{{ old('email') }}" class="form-control shadow-sm" placeholder="Enter your email" required>
              </div>
              @error('email')
                <small class="text-danger">{{ $message }}</small>
              @enderror
            </div>

            <!-- Password -->
            <div class="mb-3">
              <label class="form-label fw-bold">Password</label>
              <div class="input-group">
                <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
                <input type="password" name="password" class="form-control shadow-sm" placeholder="Enter your password" required>
              </div>
              @error('password')
                <small class="text-danger">{{ $message }}</small>
              @enderror
            </div>

            <!-- Remember Me -->
            <div class="form-check mb-3">
              <input class="form-check-input" type="checkbox" name="remember" id="remember">
              <label class="form-check-label" for="remember"> Remember me</label>
            </div>

            <!-- Submit -->
            <div class="d-grid mb-3">
              <button type="submit" class="btn btn-success shadow-sm">
                <i class="bi bi-box-arrow-in-right"></i> Login
              </button>
            </div>

            <!-- Extra Links -->
            <div class="text-center mb-3">
              <a href="#" class="text-decoration-none">Forgot Password?</a>
            </div>

            <!-- Back Button -->
            <div class="text-center">
              <a href="/" class="btn btn-outline-secondary btn-sm rounded-pill shadow-sm">
                <i class="bi bi-arrow-left"></i> Back
              </a>
            </div>

          </form>

        </div>
      </div>

    </div>
  </div>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
