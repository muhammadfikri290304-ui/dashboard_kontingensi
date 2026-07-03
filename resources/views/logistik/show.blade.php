<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Logistik</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --bg-base:        #f0f9ff;
            --bg-card:        #ffffff;
            --bg-card-inner:  #f8fafc;
            --bg-hover:       #eff6ff;
            --border:         #bfdbfe;
            --border-accent:  #93c5fd;
            --text-primary:   #0f172a;
            --text-secondary: #475569;
            --text-muted:     #64748b;
            --accent-blue:    #2563eb;
            --accent-green:   #16a34a;
            --accent-orange:  #f97316;
            --accent-red:     #dc2626;
            --accent-label:   #334155;
            --tag-bg:         #eff6ff;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Inter', sans-serif;
            background: var(--bg-base);
            color: var(--text-primary);
            min-height: 100vh;
        }

        /* ── TOP NAV ── */
        .topbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 28px;
            height: 56px;
            background: #ffffff;
            border-bottom: 1px solid var(--border);
            position: sticky;
            top: 0;
            z-index: 50;
        }

        .topbar-left {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .topbar-icon {
            width: 34px; height: 34px;
            background: linear-gradient(135deg, #3b82f6, #1d4ed8);
            border-radius: 8px;
            display: flex; align-items: center; justify-content: center;
            font-size: 16px;
        }

        .topbar-title {
            font-size: 14px;
            font-weight: 600;
            color: var(--text-primary);
        }

        .topbar-sub {
            font-size: 12px;
            color: var(--text-muted);
            margin-top: 1px;
        }

        .topbar-actions {
            display: flex;
            gap: 8px;
        }

        .btn-nav {
            padding: 6px 14px;
            border-radius: 6px;
            font-size: 12px;
            font-weight: 500;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            transition: background 0.15s, border-color 0.15s;
            border: 1px solid var(--border-accent);
            background: var(--bg-card);
            color: var(--text-primary);
        }
        .btn-nav:hover { background: var(--bg-hover); border-color: var(--border-hi, #2563eb); }

        /* ── HERO CARD ── */
        .page-wrap {
            max-width: 1100px;
            margin: 0 auto;
            padding: 32px 28px;
        }

        .hero-card {
            background: linear-gradient(135deg, #ffffff 0%, #f0f9ff 60%, #fff7ed 100%);
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 32px 36px;
            margin-bottom: 28px;
            position: relative;
            overflow: hidden;
        }

        .hero-card::before {
            content: '';
            position: absolute;
            top: -60px; right: -60px;
            width: 220px; height: 220px;
            background: radial-gradient(circle, rgba(59,130,246,0.12) 0%, transparent 70%);
            pointer-events: none;
        }

        .hero-label {
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 0.12em;
            color: var(--text-muted);
            text-transform: uppercase;
            margin-bottom: 10px;
        }

        .hero-title {
            font-size: 26px;
            font-weight: 700;
            color: var(--text-primary);
            margin-bottom: 4px;
        }

        .hero-sub {
            font-size: 13px;
            color: var(--text-secondary);
            margin-bottom: 24px;
        }

        .stats-row {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
        }

        .stat-box {
            background: var(--bg-item);
            border: 1px solid var(--border);
            border-radius: 10px;
            padding: 14px 20px;
            min-width: 110px;
            text-align: center;
        }

        .stat-value {
            font-size: 22px;
            font-weight: 700;
            line-height: 1;
            margin-bottom: 4px;
        }

        .stat-value.green  { color: var(--accent-green); }
        .stat-value.orange { color: var(--accent-orange); }
        .stat-value.red    { color: var(--accent-red); }
        .stat-value.blue   { color: var(--accent-blue); }
        .stat-value.white  { color: var(--text-primary); }

        .stat-label {
            font-size: 11px;
            color: var(--text-muted);
            font-weight: 500;
        }

        /* ── FILTER TABS ── */
        .filter-row {
            display: flex;
            gap: 8px;
            margin-bottom: 20px;
        }

        .tab {
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 500;
            cursor: pointer;
            border: 1px solid var(--border);
            background: transparent;
            color: var(--text-secondary);
            transition: all 0.15s;
        }
        .tab.active {
            background: var(--bg-card);
            border-color: var(--border-accent);
            color: var(--text-primary);
        }
        .tab .dot {
            display: inline-block;
            width: 7px; height: 7px;
            border-radius: 50%;
            margin-right: 5px;
        }
        .tab .dot.green  { background: var(--accent-green); }
        .tab .dot.orange { background: var(--accent-orange); }
        .tab .dot.red    { background: var(--accent-red); }

        /* ── TABLE CARD ── */
        .table-card {
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: 14px;
            overflow: hidden;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        thead tr {
            background: var(--bg-card);
            border-bottom: 1px solid var(--border);
        }

        th {
            padding: 12px 18px;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            color: var(--text-muted);
            text-align: left;
        }

        td {
            padding: 14px 18px;
            font-size: 13px;
            color: var(--text-primary);
            border-bottom: 1px solid var(--border);
            vertical-align: middle;
        }

        tbody tr:last-child td { border-bottom: none; }

        tbody tr {
            transition: background 0.12s;
        }
        tbody tr:hover { background: var(--bg-hover); }

        .no-cell {
            color: var(--text-muted);
            font-size: 12px;
            width: 36px;
        }

        .nama-cell {
            font-weight: 600;
        }

        .jumlah-cell {
            font-family: 'SF Mono', 'Fira Code', monospace;
            font-size: 12px;
            color: var(--accent-blue);
        }

        /* ── STATUS BADGE ── */
        .badge {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.05em;
        }
        .badge-dot {
            width: 6px; height: 6px;
            border-radius: 50%;
        }

        .badge.aman {
            background: rgba(63,185,80,0.15);
            color: var(--accent-green);
            border: 1px solid rgba(63,185,80,0.3);
        }
        .badge.aman .badge-dot { background: var(--accent-green); }

        .badge.menipis {
            background: rgba(240,136,62,0.15);
            color: var(--accent-orange);
            border: 1px solid rgba(240,136,62,0.3);
        }
        .badge.menipis .badge-dot { background: var(--accent-orange); }

        .badge.kritis {
            background: rgba(248,81,73,0.15);
            color: var(--accent-red);
            border: 1px solid rgba(248,81,73,0.3);
        }
        .badge.kritis .badge-dot { background: var(--accent-red); box-shadow: 0 0 6px var(--accent-red); }

        /* ── PROGRESS ── */
        .progress-wrap { min-width: 140px; }

        .progress-bar-bg {
            height: 6px;
            background: var(--bg-hover);
            border-radius: 4px;
            overflow: hidden;
            margin-bottom: 5px;
        }

        .progress-fill {
            height: 100%;
            border-radius: 4px;
            transition: width 0.6s ease;
        }

        .progress-fill.aman    { background: linear-gradient(90deg, #238636, var(--accent-green)); }
        .progress-fill.menipis { background: linear-gradient(90deg, #b45309, var(--accent-orange)); }
        .progress-fill.kritis  { background: linear-gradient(90deg, #b91c1c, var(--accent-red)); }

        .progress-pct {
            font-size: 11px;
            color: var(--text-muted);
        }

        /* ── EMPTY ── */
        .empty-state {
            text-align: center;
            padding: 52px 20px;
        }
        .empty-state .icon { font-size: 36px; margin-bottom: 12px; }
        .empty-state p { color: var(--text-muted); font-size: 13px; }

        /* ── SCROLLBAR ── */
        ::-webkit-scrollbar { width: 6px; height: 6px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: #bfdbfe; border-radius: 3px; }
    </style>
</head>
<body>

<!-- TOP NAV -->
<div class="topbar">
    <div class="topbar-left">
        <div class="topbar-icon">📦</div>
        <div>
            <div class="topbar-title">Data Logistik</div>
            <div class="topbar-sub">{{ $ancaman->nama_ancaman ?? 'Rencana Kontingensi' }}</div>
        </div>
    </div>
    <div class="topbar-actions">
        <a href="/dashboard" class="btn-nav">← Dashboard</a>
        <a href="{{ url()->previous() }}" class="btn-nav">↩ Kembali</a>
    </div>
</div>

<div class="page-wrap">

    <!-- HERO CARD -->
    <div class="hero-card">
        <div class="hero-label">Rencana Kontingensi</div>
        <div class="hero-title">Detail Data Logistik</div>
        <div class="hero-sub">{{ $ancaman->nama_ancaman ?? '—' }}</div>

        @php
            $total   = $logistiks->count();
            $aman    = $logistiks->where('status_ketersediaan','aman')->count();
            $menipis = $logistiks->where('status_ketersediaan','menipis')->count();
            $kritis  = $logistiks->where('status_ketersediaan','kritis')->count();
        @endphp

        <div class="stats-row">
            <div class="stat-box">
                <div class="stat-value white">{{ $total }}</div>
                <div class="stat-label">Total Item</div>
            </div>
            <div class="stat-box">
                <div class="stat-value green">{{ $aman }}</div>
                <div class="stat-label">Aman</div>
            </div>
            <div class="stat-box">
                <div class="stat-value orange">{{ $menipis }}</div>
                <div class="stat-label">Menipis</div>
            </div>
            <div class="stat-box">
                <div class="stat-value red">{{ $kritis }}</div>
                <div class="stat-label">Kritis</div>
            </div>
        </div>
    </div>

    <!-- FILTER TABS -->
    <div class="filter-row">
        <button class="tab active">Semua ({{ $total }})</button>
        <button class="tab"><span class="dot green"></span>Aman ({{ $aman }})</button>
        <button class="tab"><span class="dot orange"></span>Menipis ({{ $menipis }})</button>
        <button class="tab"><span class="dot red"></span>Kritis ({{ $kritis }})</button>
    </div>

    <!-- TABLE -->
    <div class="table-card">
        @if($logistiks->count() > 0)
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Logistik</th>
                    <th>Jumlah</th>
                    <th>Status</th>
                    <th>Ketersediaan</th>
                </tr>
            </thead>
            <tbody>
                @foreach($logistiks as $i => $log)
                @php
                    $st = strtolower($log->status_ketersediaan);
                    $stClass = in_array($st, ['aman','menipis','kritis']) ? $st : 'kritis';
                @endphp
                <tr>
                    <td class="no-cell">{{ $i + 1 }}</td>
                    <td class="nama-cell">{{ $log->nama_logistik }}</td>
                    <td class="jumlah-cell">{{ number_format($log->jumlah) }} {{ $log->satuan }}</td>
                    <td>
                        <span class="badge {{ $stClass }}">
                            <span class="badge-dot"></span>
                            {{ strtoupper($log->status_ketersediaan) }}
                        </span>
                    </td>
                    <td>
                        <div class="progress-wrap">
                            <div class="progress-bar-bg">
                                <div class="progress-fill {{ $stClass }}"
                                     style="width: {{ $log->persentase }}%"></div>
                            </div>
                            <div class="progress-pct">{{ $log->persentase }}%</div>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @else
            <div class="empty-state">
                <div class="icon">📦</div>
                <p>Belum ada data logistik untuk ancaman ini.</p>
            </div>
        @endif
    </div>

</div>

</body>
</html>