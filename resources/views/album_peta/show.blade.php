<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Album Peta</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="{{ asset('asset/css/sigab-public.css') }}">
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: var(--bg-deep);
            margin: 0;
            padding: 24px;
            min-height: 100vh;
        }
        .container { max-width: 800px; margin: auto; }
        .card {
            background: var(--bg-panel);
            border-radius: 16px;
            border: 1px solid var(--border);
            box-shadow: 0 4px 20px rgba(37,99,235,0.08);
            padding: 24px;
        }
        .image img { width: 100%; border-radius: 12px; border: 1px solid var(--border); }
        h2 { margin-bottom: 16px; color: var(--text-hi); }
        .meta { color: var(--text-lo); margin-top: 12px; line-height: 1.6; }
        .btn-back {
            display: inline-block;
            margin-top: 20px;
            padding: 8px 16px;
            background: var(--bg-item);
            border: 1px solid var(--border);
            color: var(--accent-blue);
            border-radius: 8px;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
        }
        .btn-back:hover { background: #eff6ff; border-color: var(--border-hi); }
    </style>
</head>
<body>

<div class="container">
    <div class="card">
        <h2>{{ $albumPeta->judul_peta ?? 'Album Peta' }}</h2>

        @if($albumPeta->gambar)
        <div class="image">
            <img src="{{ asset('storage/' . $albumPeta->gambar) }}" alt="{{ $albumPeta->judul_peta }}">
        </div>
        @endif

        @if($albumPeta->deskripsi)
        <div class="meta">{{ $albumPeta->deskripsi }}</div>
        @endif

        <a href="{{ url()->previous() }}" class="btn-back">← Kembali</a>
    </div>
</div>

</body>
</html>
