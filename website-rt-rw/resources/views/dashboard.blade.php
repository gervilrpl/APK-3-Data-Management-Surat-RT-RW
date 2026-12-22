<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard - Surat Digital RT/RW</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: system-ui, -apple-system, "Segoe UI", sans-serif; background: #ecf5f1; color: #1f2937; }
        header { background: #0f766e; color: #fff; padding: 16px 24px; display: flex; justify-content: space-between; align-items: center; gap: 12px; }
        header button { background: #fff; color: #0f766e; border: 0; border-radius: 8px; padding: 8px 14px; font-weight: 600; cursor: pointer; }
        main { max-width: 900px; margin: 0 auto; padding: 24px; }
        .grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(190px, 1fr)); gap: 16px; margin-top: 20px; }
        .menu { background: #fff; border-radius: 12px; padding: 20px; }
        .menu p { color: #6b7280; font-size: 14px; margin-top: 6px; }
    </style>
</head>
<body>
    <header>
        <strong>Surat Digital RT/RW</strong>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit">Keluar</button>
        </form>
    </header>

    <main>
        <h1>Halo, {{ auth()->user()->name }}!</h1>
        <div class="grid">
            <div class="menu"><h3>Data Warga</h3><p>Segera hadir</p></div>
            <div class="menu"><h3>Pengajuan Surat</h3><p>Segera hadir</p></div>
            <div class="menu"><h3>Surat Masuk</h3><p>Segera hadir</p></div>
            <div class="menu"><h3>Surat Keluar</h3><p>Segera hadir</p></div>
        </div>
    </main>
</body>
</html>
