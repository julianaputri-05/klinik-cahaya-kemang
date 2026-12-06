<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Login - Klinik Cahaya Kemang</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body {
            background:
                url("{{ asset('images/klinik/login.gif') }}") center/cover no-repeat;
        }

        .text-ck-navy {
            color: #123763;
        }

        .btn-ck-orange {
            background-color: #F39221;
            border-color: #F39221;
            color: #fff;
        }

        .btn-ck-orange:hover,
        .btn-ck-orange:focus {
            background-color: #d97e16;
            border-color: #d97e16;
            color: #fff;
        }
    </style>
</head>

<body>
    <div class="container vh-100 d-flex justify-content-center align-items-center">
        <div class="card border-0 shadow p-4" style="width: 100%; max-width: 400px;">
            <div class="card-body">
                <h4 class="text-center fw-bold text-ck-navy mb-1">Login Admin</h4>
                <p class="text-center text-muted small mb-4">Klinik Cahaya Kemang</p>

                @if (session('error'))
                    <div class="alert alert-danger py-2 small">
                        {{ session('error') }}
                    </div>
                @endif

                <form action="{{ route('login.action') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control" id="email" name="email"
                            value="{{ old('email') }}" placeholder="Masukkan email" required autofocus>
                    </div>
                    <div class="mb-4">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" class="form-control" id="password" name="password"
                            placeholder="Masukkan password" required>
                    </div>
                    <button type="submit" class="btn btn-ck-orange py-2 w-100 fw-semibold">Login</button>
                </form>
                <div class="text-center">
                    <p class="text-muted">Email : juliana@example.com</p>
                    <p class="text-muted">Password : password</p>
                    <p class="text-muted">Klinik | Cahaya Kemang</p>
                </div>

                <div class="text-center mt-4 pt-3 border-top">
                    <a href="{{ url('/') }}" class="text-decoration-none small text-muted">
                        &larr; Kembali ke Beranda
                    </a>
                </div>
            </div>
        </div>
    </div>
</body>

</html>
