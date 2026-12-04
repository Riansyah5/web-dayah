@php
    $previousUrl = url()->previous();
    $currentUrl = url()->current();
    $reloadUrl = ($previousUrl && $previousUrl !== $currentUrl) ? $previousUrl : url('/');
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>419 - Sesi Halaman Berakhir</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;800&display=swap" rel="stylesheet">
    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #0f172a;
            color: #f8fafc;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            overflow: hidden;
        }

        .container {
            text-align: center;
            padding: 2rem;
            position: relative;
            max-width: 480px;
        }

        .glow {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 320px;
            height: 320px;
            background: radial-gradient(circle, rgba(245, 158, 11, 0.2) 0%, transparent 70%);
            z-index: -1;
        }

        .illustration {
            font-size: 4rem;
            margin-bottom: 1rem;
        }

        h1 {
            font-size: 7rem;
            margin: 0;
            font-weight: 800;
            background: linear-gradient(to right, #f59e0b, #ef4444);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            line-height: 1;
        }

        h2 {
            font-size: 1.4rem;
            margin-top: 0.75rem;
            color: #e2e8f0;
        }

        p {
            margin: 1rem auto 2rem;
            line-height: 1.6;
            color: #94a3b8;
            font-size: 0.95rem;
        }

        .actions {
            display: flex;
            flex-wrap: wrap;
            gap: 0.75rem;
            justify-content: center;
        }

        .btn-primary {
            display: inline-block;
            padding: 0.85rem 1.8rem;
            background-color: #6366f1;
            color: white;
            text-decoration: none;
            border-radius: 12px;
            font-weight: 600;
            transition: all 0.25s ease;
            box-shadow: 0 10px 15px -3px rgba(99, 102, 241, 0.35);
            border: none;
            cursor: pointer;
            font-size: 0.95rem;
        }

        .btn-primary:hover {
            background-color: #4f46e5;
            transform: translateY(-2px);
        }

        .btn-secondary {
            display: inline-block;
            padding: 0.85rem 1.5rem;
            background-color: rgba(255, 255, 255, 0.08);
            color: #e2e8f0;
            text-decoration: none;
            border-radius: 12px;
            font-weight: 600;
            transition: all 0.25s ease;
            border: 1px solid rgba(255, 255, 255, 0.12);
            font-size: 0.95rem;
        }

        .btn-secondary:hover {
            background-color: rgba(255, 255, 255, 0.14);
            transform: translateY(-2px);
        }
    </style>
</head>
<body>

    <div class="glow"></div>

    <div class="container">
        <div class="illustration">⏳</div>
        <h1>419</h1>
        <h2>Sesi Halaman Berakhir</h2>
        <p>
            Halaman ini terlalu lama dibuka tanpa aktivitas sehingga token keamanannya kedaluwarsa.
            Silakan muat ulang halaman untuk mendapatkan sesi baru tanpa perlu menutup browser.
        </p>

        <div class="actions">
            <a href="{{ $reloadUrl }}" class="btn-primary">Muat Ulang Halaman</a>
            <a href="{{ url('/') }}" class="btn-secondary">Ke Beranda / Login</a>
        </div>
    </div>

</body>
</html>
