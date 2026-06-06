<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - SPMS</title>
    <link rel="stylesheet" href="{{ asset('css/spms.css') }}">
</head>
<body>
    <main class="login-page">
        <section class="login-card">
            <div class="login-visual">
                <div>
                    <h1>SPMS</h1>
                    <p>Sistem Manajemen Proyek Perangkat Lunak</p>
                </div>

                <div class="login-steps">
                    <div class="login-step">
                        <strong>01. Kelola proyek</strong><br>
                        <span>Rencana, anggaran, klien, dan tim dalam satu tempat.</span>
                    </div>
                    <div class="login-step">
                        <strong>02. Pantau tugas</strong><br>
                        <span>Status To Do, In Progress, dan Done terlihat cepat.</span>
                    </div>
                    <div class="login-step">
                        <strong>03. Terima feedback</strong><br>
                        <span>Klien bisa melihat progres dan memberi komentar.</span>
                    </div>
                </div>
            </div>

            <div class="login-form">
                <h1>Masuk</h1>
                <p>Gunakan akun sesuai role untuk mengakses dashboard.</p>

                @if(session('status'))
                    <div class="alert alert-success">{{ session('status') }}</div>
                @endif

                @if($errors->any())
                    <div class="alert alert-danger">{{ $errors->first() }}</div>
                @endif

                <form method="POST" action="{{ route('login.store') }}">
                    @csrf
                    <div class="field">
                        <label for="username">Username</label>
                        <input id="username" name="username" value="{{ old('username') }}" autocomplete="username" autofocus required>
                    </div>

                    <div class="field mt-16">
                        <label for="password">Password</label>
                        <input id="password" type="password" name="password" autocomplete="current-password" required>
                    </div>

                    <button class="btn btn-primary mt-16" type="submit">Login</button>
                </form>

                <p class="muted mt-16">Akun demo: admin / password</p>
            </div>
        </section>
    </main>
</body>
</html>
