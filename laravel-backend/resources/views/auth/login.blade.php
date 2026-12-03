<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>Portal Sign In | Carlos Hilado Memorial State University</title>
  <link rel="icon" type="image/png" href="{{ asset('assets/images/chmsu-logo.png') }}">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
  <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/css/responsive.css') }}">
</head>
<body style="min-height:100vh; display:flex; align-items:center; justify-content:center; background:radial-gradient(circle at 10% 20%, #041c10 0%, #0b4d2c 60%, #145a35 100%); padding:24px;">
  <div class="card" style="max-width:460px; width:100%; padding:0; overflow:hidden;">
    <div style="background:linear-gradient(135deg, #041c10 0%, #0b4d2c 100%); color:#fff; padding:32px 28px; text-align:center; border-bottom:3px solid #c59b27;">
      <img src="{{ asset('assets/images/chmsu-logo.png') }}" alt="CHMSU Seal" style="width:68px; height:68px; border-radius:50%; background:#fff; padding:3px; margin-bottom:12px;">
      <h2 style="color:#fff; margin:0 0 4px;">CHMSU SIPMS Portal</h2>
      <p style="color:#cbd5e1; font-size:0.82rem; margin:0;">Institutional Sign In</p>
    </div>

    <div style="padding:28px;">
      @if ($errors->any())
        <div style="background:#fee2e2; color:#991b1b; padding:10px 14px; border-radius:8px; font-size:0.82rem; margin-bottom:16px;">
          {{ $errors->first() }}
        </div>
      @endif

      <form method="POST" action="{{ route('login.submit') }}">
        @csrf
        <div class="form-group">
          <label class="form-label required">Institutional Email</label>
          <input type="email" name="email" class="form-control" value="{{ old('email') }}" placeholder="name@university.edu" required autofocus>
        </div>

        <div class="form-group">
          <label class="form-label required">Password</label>
          <input type="password" name="password" class="form-control" placeholder="Enter your password" required>
        </div>

        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:18px; font-size:0.82rem;">
          <label style="display:flex; align-items:center; gap:6px; cursor:pointer;">
            <input type="checkbox" name="remember"> Remember me
          </label>
          <a href="{{ route('portal.index') }}">Back to Public Portal</a>
        </div>

        <button type="submit" class="btn btn-primary" style="width:100%;">
          <i class="fa-solid fa-right-to-bracket"></i> Sign In to Portal
        </button>
      </form>
    </div>
  </div>
</body>
</html>
