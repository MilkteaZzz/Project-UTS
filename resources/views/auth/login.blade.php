<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Portal Profil & Biodata Mahasiswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            min-height: 100vh;
            background: linear-gradient(#D5B0B0 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            font-family: system-ui, -apple-system, sans-serif;
        }
        .login-card {
            width: 100%;
            max-width: 420px;
            border: none;
            border-radius: 16px;
            box-shadow: 0 20px 45px rgba(0, 0, 0, 0.28);
            overflow: hidden;
        }
        .login-header {
            background: #0f172a;
            color: #ffffff;
            padding: 28px 28px 22px;
            text-align: center;
        }
        .login-badge {
            display: inline-block;
            background: rgba(59, 130, 246, 0.2);
            color: #93c5fd;
            font-size: 12px;
            font-weight: 600;
            padding: 4px 12px;
            border-radius: 999px;
            margin-bottom: 10px;
            letter-spacing: 0.4px;
        }
        .login-body {
            background: #000000;
            padding: 28px;
        }
        .form-control {
            padding: 11px 14px;
            border-radius: 10px;
        }
        .form-control:focus {
            border-color: #;
            box-shadow: 0 0 0 0.2rem rgba(37, 99, 235, 0.15);
        }
        .btn-login {
            padding: 11px;
            border-radius: 10px;
            font-weight: 600;
            background: #2563eb;
            border: none;
        }
        .btn-login:hover {
            background: #1d4ed8;
        }
    </style>
</head>
<body>
    <div class="card login-card">
        <div class="login-header">
            <div class="login-badge">PORTAL BIODATA D3</div>
            <h4 class="mb-1 fw-bold">Selamat Datang</h4>
            <p class="mb-0 small text-light opacity-75">Masuk untuk mengelola data biodata mahasiswa</p>
        </div>

        <div class="login-body">
            @if ($errors->any())
                <div class="alert alert-danger py-2 px-3 small rounded-3">
                    <ul class="mb-0 ps-3">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('login.authenticate') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label for="email" class="form-label fw-semibold small text-secondary">Alamat Email</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email') }}"
                        class="form-control @error('email') is-invalid @enderror"
                        placeholder="contoh: admin@gmail.com"
                        required
                        autofocus
                    >
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="password" class="form-label fw-semibold small text-secondary">Password</label>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        class="form-control @error('password') is-invalid @enderror"
                        placeholder="Masukkan password"
                        required
                    >
                    @error('password')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit" class="btn btn-primary btn-login w-100 text-white">
                    Masuk
                </button>
            </form>
        </div>
    </div>
</body>
</html>
