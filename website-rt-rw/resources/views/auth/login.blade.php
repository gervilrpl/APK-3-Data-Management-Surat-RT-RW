<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk - Surat Digital RT/RW</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: system-ui, -apple-system, "Segoe UI", sans-serif; background: #ecf5f1; color: #1f2937;
               min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 16px; }
        .card { width: 100%; max-width: 820px; display: flex; flex-wrap: wrap; background: #fff; border-radius: 16px; overflow: hidden;
                box-shadow: 0 10px 30px rgba(15, 23, 42, .08); }
        .brand { flex: 1 1 320px; background: #0f766e; color: #fff; padding: 40px 32px; display: flex; flex-direction: column; justify-content: center; }
        .brand svg { margin-bottom: 20px; }
        .brand h2 { font-size: 26px; line-height: 1.25; margin-bottom: 12px; }
        .brand p { font-size: 14px; line-height: 1.6; opacity: .9; }
        .form { flex: 1 1 320px; padding: 40px 32px; }
        h1 { font-size: 24px; margin-bottom: 4px; }
        .sub { color: #6b7280; font-size: 14px; margin-bottom: 24px; }
        label { display: block; font-size: 14px; font-weight: 600; margin-bottom: 6px; }
        input[type=email], input[type=password], input[type=text] { width: 100%; padding: 11px 12px; font-size: 15px;
               border: 1px solid #d1d5db; border-radius: 8px; margin-bottom: 16px; }
        input:focus { outline: 2px solid #0f766e; border-color: transparent; }
        .row { display: flex; justify-content: space-between; font-size: 14px; margin-bottom: 20px; }
        .row label { display: flex; gap: 6px; align-items: center; font-weight: 400; margin: 0; cursor: pointer; }
        button { width: 100%; padding: 12px; border: 0; border-radius: 8px; background: #0f766e; color: #fff;
                 font-size: 15px; font-weight: 600; cursor: pointer; }
        button:hover { background: #115e59; }
        .error { background: #fef2f2; color: #b91c1c; border: 1px solid #fecaca; border-radius: 8px;
                 padding: 10px 12px; font-size: 14px; margin-bottom: 16px; }
    </style>
</head>
<body>
    <main class="card">
        <section class="brand">
            <svg width="56" height="56" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/>
            </svg>
            <h2>Sistem Surat Digital RT/RW</h2>
            <p>Kelola data surat warga dengan lebih rapi, cepat, dan mudah dicari.</p>
        </section>

        <section class="form">
        <h1>Masuk</h1>
        <p class="sub">Masuk untuk mengelola surat warga</p>

        @if ($errors->any())
            <div class="error">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}"
                   placeholder="nama@email.com" required autofocus autocomplete="email">

            <label for="password">Password</label>
            <input type="password" id="password" name="password"
                   placeholder="Masukkan password" required autocomplete="current-password">

            <div class="row">
                <label><input type="checkbox" name="remember"> Ingat saya</label>
                <label><input type="checkbox" id="show"> Lihat password</label>
            </div>

            <button type="submit">Masuk</button>
        </form>
        </section>
    </main>

    <script>
        document.getElementById('show').addEventListener('change', function () {
            document.getElementById('password').type = this.checked ? 'text' : 'password';
        });
    </script>
</body>
</html>
