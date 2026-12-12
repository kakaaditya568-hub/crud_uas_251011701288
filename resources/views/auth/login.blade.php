<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk | Warung Rasa Nusantara</title>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,600;12..96,700&family=Figtree:wght@400;500;600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
    <style>
        .login-side{background:var(--chili);color:#fff;display:flex;flex-direction:column;justify-content:flex-end;padding:3rem;min-height:100vh;
            background-image:repeating-linear-gradient(135deg,rgba(255,255,255,.05) 0 2px,transparent 2px 22px)}
        .login-side h1{font-size:clamp(2.2rem,4vw,3.4rem);line-height:1.05;max-width:12ch}
        .login-box{width:100%;max-width:380px}
    </style>
</head>
<body>
<div class="container-fluid">
    <div class="row">
        <div class="col-lg-6 d-none d-lg-flex p-0">
            <div class="login-side w-100">
                <h1>Dapur rapi, menu selalu terbarui.</h1>
                <p class="mt-3 mb-0 opacity-75">Masuk untuk menambah, mengubah, dan mencetak laporan menu restoran.</p>
            </div>
        </div>
        <div class="col-lg-6 d-flex align-items-center justify-content-center py-5" style="min-height:100vh">
            <div class="login-box">
                <h2 class="mb-1">Masuk</h2>
                <p class="text-muted mb-4">Gunakan akun admin untuk mengelola menu.</p>

                @if (session('success'))
                    <div class="alert alert-success py-2">{{ session('success') }}</div>
                @endif

                <form action="{{ route('login.process') }}" method="POST" novalidate>
                    @csrf
                    <div class="mb-3">
                        <label for="username" class="form-label">Username</label>
                        <input type="text" id="username" name="username" value="{{ old('username') }}"
                               class="form-control @error('username') is-invalid @enderror" autofocus autocomplete="username">
                        @error('username') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label">Password</label>
                        <div class="input-group has-validation">
                            <input type="password" id="password" name="password"
                                   class="form-control @error('password') is-invalid @enderror" autocomplete="current-password">
                            <button class="btn btn-outline-secondary" type="button" id="togglePw" aria-label="Tampilkan password"><i class="bi bi-eye"></i></button>
                            @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>
                    <div class="form-check mb-4">
                        <input class="form-check-input" type="checkbox" name="remember" id="remember">
                        <label class="form-check-label" for="remember">Ingat saya</label>
                    </div>
                    <button class="btn btn-chili w-100 py-2" type="submit">Masuk</button>
                </form>

                <div class="text-center mt-4"><a href="{{ route('home') }}" class="small">Kembali ke halaman menu</a></div>
            </div>
        </div>
    </div>
</div>
<script>
    document.getElementById('togglePw').addEventListener('click', function () {
        const f = document.getElementById('password');
        const show = f.type === 'password';
        f.type = show ? 'text' : 'password';
        this.innerHTML = show ? '<i class="bi bi-eye-slash"></i>' : '<i class="bi bi-eye"></i>';
    });
</script>
</body>
</html>
