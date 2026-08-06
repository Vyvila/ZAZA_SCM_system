<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sign in · ZAZA SCM</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <link rel="stylesheet" href="{{ asset('assets/css/app.css') }}">
    <style>
        body { min-height: 100vh; display: flex; align-items: center; justify-content: center; background: linear-gradient(180deg, #0F1720 0%, #111827 46%, #F4F6F9 46%); }
        .login-card { width: 380px; }
        .brand-mark { width: 44px; height: 44px; border-radius: 12px; background: var(--zaza-accent); display: flex; align-items: center; justify-content: center; color: #fff; font-weight: 800; font-size: 19px; margin: 0 auto 14px; }
    </style>
</head>
<body>
    <div class="card-clean login-card p-4 p-sm-5 shadow-sm">
        <div class="brand-mark">Z</div>
        <h1 class="h5 fw-bold text-center mb-1">Sign in to ZAZA SCM</h1>
        <p class="text-center section-sub mb-4">Supply Chain Management System</p>

        @if ($errors->any())
            <div class="alert-inline danger mb-3" style="background: var(--zaza-danger-bg); border-color: #F3C7C4; color: var(--zaza-danger);">
                <i class="bi bi-exclamation-circle"></i>
                <div>@foreach ($errors->all() as $error)<div>{{ $error }}</div>@endforeach</div>
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf
            <div class="mb-3">
                <label for="email" class="form-label-zaza">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" class="form-control form-control-zaza @error('email') is-invalid @enderror" placeholder="name@zaza.com" required autofocus autocomplete="email">
            </div>
            <div class="mb-3">
                <label for="password" class="form-label-zaza">Password</label>
                <input id="password" type="password" name="password" class="form-control form-control-zaza @error('password') is-invalid @enderror" placeholder="••••••••" required autocomplete="current-password">
            </div>
            <button type="submit" class="btn btn-zaza w-100 mt-2">Sign in</button>
        </form>

        <p class="text-center section-sub mt-4 mb-0" style="font-size: 12px;">Accounts are issued by an Admin. Suppliers use the temporary email and password provided when their profile is created.</p>
    </div>
</body>
</html>
