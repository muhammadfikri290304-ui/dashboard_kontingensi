{{-- resources/views/dashboard/gunung_marapi.blade.php --}}
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Rencana Kontingensi — {{ $ancaman->bencana->nama_bencana ?? 'Gunung Marapi' }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@300;400;500;600;700&family=JetBrains+Mono:wght@400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css"/>
    <script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
    <style>
        *,
        *::before,
        *::after {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        :root {
            --bg-deep:  #fffaf8;
            --bg-dark:  #ffffff;
            --bg-panel: #ffffff;
            --bg-card:  #fff5f0;
            --bg-item:  #fff8f5;
            --border:   #fecaca;
            --border-hi:#ea580c;
            --accent-orange: #f97316;
            --accent-red: #dc2626;
            --text-hi:  #1c1917;
            --text-mid: #57534e;
            --text-lo:  #78716c;
        }

        html, body { height: 100%; }

        body {
            font-family: 'Space Grotesk', sans-serif;
            background: var(--bg-deep);
            color: var(--text-hi);
            font-size: 12px;
        }

        /* ── TOPBAR ── */
        .topbar {
            background: linear-gradient(90deg, #ffffff, #fff7ed);
            border-bottom: 1px solid var(--border);
            height: 52px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 18px;
            position: sticky;
            top: 0;
            z-index: 100;
            box-shadow: 0 2px 16px rgba(234, 88, 12, .08);
        }

        .topbar-left {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .dash-title {
            font-size: 13px;
            font-weight: 700;
            color: var(--text-hi);
        }

        .dash-subtitle {
            font-size: 10px;
            color: var(--text-lo);
            margin-top: 1px;
        }

        .status-badge {
            padding: 5px 14px;
            border-radius: 5px;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: .8px;
            font-family: 'JetBrains Mono', monospace;
            text-transform: uppercase;
        }

        .status-badge.normal  { background:#fff7ed; color:#ea580c; border:1px solid #fed7aa; }
        .status-badge.siaga   { background:#fff7ed; color:#c2410c; border:1px solid #fdba74; }
        .status-badge.awas    { background:#7c2d12; color:#fcd34d; border:1px solid #ca8a04; }
        .status-badge.darurat {
            background:#dc2626; color:#fff; border:1px solid #ef4444;
            box-shadow:0 0 14px rgba(220,38,38,.5);
            animation: stab-pulse 2s infinite;
        }

        @keyframes stab-pulse {
            0%,100% { box-shadow:0 0 14px rgba(220,38,38,.5) }
            50%      { box-shadow:0 0 24px rgba(220,38,38,.85) }
        }

        .clock-wrap { text-align: right; }

        .clock-time {
            font-family: 'JetBrains Mono', monospace;
            font-size: 14px;
            font-weight: 600;
            color: #ea580c;
        }

        .clock-date { font-size:10px; color:var(--text-lo); margin-top:1px; }

        .btn-back {
            background: var(--bg-card);
            border: 1px solid var(--border);
            color: #dc2626;
            padding: 6px 14px;
            border-radius: 6px;
            font-size: 11px;
            cursor: pointer;
            font-family: 'Space Grotesk', sans-serif;
            text-decoration: none;
            display: inline-block;
        }

        /* ── ALERT BANNER ── */
        .alert-banner {
            background: linear-gradient(90deg,#fff7ed,#fef2f2,#fff7ed);
            border-bottom: 2px solid #fecaca;
            color: #991b1b;
            padding: 7px 18px;
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 11px;
        }

        .alert-dot {
            width: 9px; height: 9px;
            background: #f87171;
            border-radius: 50%;
            flex-shrink: 0;
            animation: blink 1s infinite;
        }

        @keyframes blink {
            0%,100% { opacity:1; box-shadow:0 0 0 0 rgba(248,113,113,.6) }
            50%      { opacity:.5; box-shadow:0 0 0 5px rgba(248,113,113,0) }
        }

        /* ── LAYOUT ── */
        .dash-body { padding:12px 16px; display:flex; flex-direction:column; gap:10px; }
        .stat-row  { display:grid; grid-template-columns:repeat(4,1fr); gap:10px; }
        .row-3col  { display:grid; grid-template-columns:1.3fr 1fr 1.2fr; gap:10px; }
        .row-3col2 { display:grid; grid-template-columns:1fr 1.2fr 1fr; gap:10px; }
        .row-4col  { display:grid; grid-template-columns:repeat(4,1fr); gap:10px; }

        /* ── STAT CARD ── */
        .stat-card {
            background: var(--bg-panel);
            border: 1px solid var(--border);
            border-radius: 10px;
            padding: 14px 16px;
            position: relative;
            overflow: hidden;
            cursor: pointer;
            transition: transform .15s, border-color .2s;
        }

        .stat-card:hover { transform: translateY(-1px); }

        .stat-card::before {
            content:''; position:absolute;
            top:0; left:0; right:0; height:3px;
            border-radius:10px 10px 0 0;
        }

        .stat-card.red::before    { background:linear-gradient(90deg,#991b1b,#dc2626); }
        .stat-card.orange::before { background:linear-gradient(90deg,#9a3412,#ea580c); }
        .stat-card.amber::before  { background:linear-gradient(90deg,#92400e,#d97706); }
        .stat-card.rose::before   { background:linear-gradient(90deg,#9f1239,#e11d48); }

        .stat-card:hover.red    { border-color:#dc2626; }
        .stat-card:hover.orange { border-color:#ea580c; }
        .stat-card:hover.amber  { border-color:#d97706; }
        .stat-card:hover.rose   { border-color:#e11d48; }

        .sc-label { font-size:9px; color:var(--text-lo); text-transform:uppercase; letter-spacing:1px; margin-bottom:6px; font-weight:600; }
        .sc-value { font-size:20px; font-weight:700; line-height:1.1; }
        .sc-value.red    { color:#f87171; }
        .sc-value.orange { color:#fb923c; }
        .sc-value.amber  { color:#fbbf24; }
        .sc-value.rose   { color:#fda4af; }
        .sc-sub { font-size:10px; color:var(--text-lo); margin-top:3px; }
        .sc-badges { display:flex; flex-wrap:wrap; gap:4px; margin-top:8px; }

        .badge { display:inline-flex; align-items:center; gap:3px; padding:3px 8px; border-radius:12px; font-size:9px; font-weight:600; }
        .badge.red    { background:#fef2f2; color:#dc2626; border:1px solid #fecaca; }
        .badge.orange { background:#fff7ed; color:#ea580c; border:1px solid #fed7aa; }
        .badge.amber  { background:#fffbeb; color:#d97706; border:1px solid #fde68a; }
        .badge.rose   { background:#fff1f2; color:#e11d48; border:1px solid #fecdd3; }
        .badge.green  { background:#f0fdf4; color:#16a34a; border:1px solid #bbf7d0; }
        .badge.yellow { background:#fffbeb; color:#d97706; border:1px solid #fde68a; }
        .badge.gray   { background:#f5f5f4; color:#78716c; border:1px solid #e7e5e4; }

        /* ── PANEL ── */
        .panel {
            background: var(--bg-panel);
            border: 1px solid var(--border);
            border-radius: 10px;
            overflow: hidden;
            display: flex;
            flex-direction: column;
        }

        .panel-header {
            background: var(--bg-item);
            border-bottom: 1px solid var(--border);
            padding: 9px 14px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-shrink: 0;
        }

        .panel-title {
            font-size: 10px;
            font-weight: 700;
            color: #dc2626;
            text-transform: uppercase;
            letter-spacing: .8px;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .panel-tag { font-size:9px; color:var(--text-lo); font-family:'JetBrains Mono',monospace; }

        .panel-body { padding:12px 14px; flex:1; overflow-y:auto; }

        .section-label {
            font-size: 9px;
            font-weight: 700;
            color: var(--text-lo);
            text-transform: uppercase;
            letter-spacing: 1.2px;
            padding-bottom: 4px;
            border-bottom: 1px solid var(--border);
            margin-bottom: 8px;
        }

        /* ── MAP ── */
        .map-wrap {
            background: var(--bg-item);
            border-radius: 8px;
            height: 185px;
            position: relative;
            overflow: hidden;
            cursor: pointer;
            border: 1px solid var(--border);
        }

        .map-overlay {
            position: absolute;
            inset: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            background: rgba(255,255,255,.55);
            transition: background .2s;
        }

        .map-wrap:hover .map-overlay { background:rgba(255,255,255,.35); }

        .map-label {
            background: rgba(255,255,255,.95);
            color: #dc2626;
            font-size: 11px;
            padding: 5px 12px;
            border-radius: 5px;
            border: 1px solid #fecaca;
            font-weight: 600;
        }

        .zone-legend { display:flex; flex-wrap:wrap; gap:6px; margin-top:8px; }

        .zone-item { display:flex; align-items:center; gap:4px; font-size:10px; color:var(--text-mid); }
        .zone-dot  { width:8px; height:8px; border-radius:50%; flex-shrink:0; }

        .map-action {
            margin-top: 8px;
            background: var(--bg-card);
            border: 1px solid var(--border);
            color: #ea580c;
            padding: 6px 10px;
            border-radius: 6px;
            font-size: 10px;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 4px;
            width: 100%;
            justify-content: center;
            font-family: 'Space Grotesk', sans-serif;
            font-weight: 500;
            transition: border-color .2s;
            text-decoration: none;
        }

        .map-action:hover { border-color:var(--border-hi); background:#fff7ed; }

        /* ── SKENARIO ── */
        .prob-ring { width:82px; height:82px; margin:0 auto 8px; position:relative; }
        .prob-ring svg { width:82px; height:82px; transform:rotate(-90deg); }

        .prob-inner {
            position: absolute; inset:0;
            display: flex; align-items:center; justify-content:center; flex-direction:column;
        }

        .prob-pct { font-size:20px; font-weight:700; color:#f97316; font-family:'JetBrains Mono',monospace; }
        .prob-sub { font-size:9px; color:var(--text-lo); }

        .skenario-row {
            display:flex; justify-content:space-between; align-items:center;
            padding:4px 0; border-bottom:1px solid var(--border);
        }
        .skenario-row:last-child { border-bottom:none; }
        .skenario-label { color:var(--text-lo); font-size:10px; }
        .skenario-val   { font-size:10px; font-weight:600; color:var(--text-hi); max-width:55%; text-align:right; }
        .skenario-val.red    { color:#f87171; }
        .skenario-val.orange { color:#fb923c; }

        .time-row { display:flex; gap:6px; margin-top:8px; }

        .time-box { flex:1; background:#fff7ed; border-radius:6px; padding:4px 6px; text-align:center; border:1px solid #fed7aa; }
        .time-box.alt { background:#fef2f2; border-color:#fecaca; }
        .time-num { font-size:9px; font-weight:700; color:#ea580c; font-family:'JetBrains Mono',monospace; }
        .time-num.alt { color:#dc2626; }
        .time-unit { font-size:9px; color:var(--text-lo); margin-top:1px; }

        /* ── KRB ── */
        .krb-item {
            display:flex; align-items:center; gap:8px;
            padding:5px 8px; background:var(--bg-item);
            border-radius:6px; border:1px solid var(--border);
            font-size:10px; margin-bottom:5px;
        }

        .krb-badge {
            width:22px; height:22px; border-radius:4px;
            display:flex; align-items:center; justify-content:center;
            font-size:9px; font-weight:700; flex-shrink:0;
        }

        .krb-badge.tinggi { background:#fef2f2; color:#dc2626; border:1px solid #fecaca; }
        .krb-badge.sedang { background:#fff7ed; color:#ea580c; border:1px solid #fed7aa; }
        .krb-badge.rendah { background:#f0fdf4; color:#16a34a; border:1px solid #bbf7d0; }

        /* ── LOGISTIK ── */
        .logistik-item { margin-bottom:8px; }
        .logistik-item:last-child { margin-bottom:0; }
        .logistik-header { display:flex; justify-content:space-between; align-items:center; margin-bottom:4px; }
        .logistik-name  { font-size:11px; color:var(--text-hi); }
        .logistik-pct   { font-size:10px; font-weight:700; font-family:'JetBrains Mono',monospace; }
        .prog-track     { height:7px; background:var(--bg-item); border-radius:4px; overflow:hidden; }
        .prog-fill      { height:100%; border-radius:4px; transition:width .6s; }
        .prog-fill.aman    { background:linear-gradient(90deg,#15803d,#22c55e); }
        .prog-fill.menipis { background:linear-gradient(90deg,#c2410c,#f97316); }
        .prog-fill.habis   { background:linear-gradient(90deg,#991b1b,#ef4444); }

        /* ── OPERASI ── */
        .ops-card { background:var(--bg-item); border:1px solid var(--border); border-radius:7px; padding:8px 10px; margin-bottom:5px; }
        .ops-card:last-child { margin-bottom:0; }
        .ops-fase    { font-size:10px; font-weight:700; color:#dc2626; margin-bottom:4px; }
        .ops-tindakan{ font-size:10px; color:var(--text-lo); line-height:1.5; }

        /* ── EVAKUASI ── */
        .evak-stats  { display:grid; grid-template-columns:1fr 1fr; gap:6px; margin-bottom:8px; }

        .evak-stat   { background:var(--bg-item); border-radius:7px; padding:7px 10px; text-align:center; border:1px solid var(--border); }
        .evak-num    { font-size:18px; font-weight:700; color:#fb923c; font-family:'JetBrains Mono',monospace; }
        .evak-label  { font-size:9px; color:var(--text-lo); margin-top:1px; }

        .evak-item {
            display:flex; justify-content:space-between;
            font-size:10px; padding:3px 0; border-bottom:1px solid var(--border);
        }
        .evak-item:last-child { border-bottom:none; }

        /* ── JARINGAN ── */
        .jaringan-item { display:flex; align-items:center; gap:8px; padding:6px 0; border-bottom:1px solid var(--border); }
        .jaringan-item:last-child { border-bottom:none; }

        .j-icon   { width:30px; height:30px; background:var(--bg-card); border-radius:6px; display:flex; align-items:center; justify-content:center; font-size:15px; flex-shrink:0; border:1px solid var(--border); }
        .j-name   { font-size:11px; color:var(--text-hi); font-weight:600; }
        .j-detail { font-size:9px; color:var(--text-lo); margin-top:1px; }
        .j-status { margin-left:auto; }

        .j-badge        { padding:3px 8px; border-radius:10px; font-size:9px; font-weight:700; }
        .j-badge.aktif  { background:#f0fdf4; color:#16a34a; border:1px solid #bbf7d0; }
        .j-badge.standby{ background:#fff7ed; color:#ea580c; border:1px solid #fed7aa; }

        /* ── ALBUM ── */
        .album-grid { display:grid; grid-template-columns:1fr 1fr; gap:6px; }

        .album-card { background:var(--bg-item); border:1px solid var(--border); border-radius:7px; overflow:hidden; cursor:pointer; transition:border-color .2s; }
        .album-card:hover { border-color:#dc2626; }

        .album-thumb { height:56px; display:flex; align-items:center; justify-content:center; background:linear-gradient(135deg,#fff7ed,#fef2f2); overflow:hidden; }
        .album-thumb img { width:100%; height:100%; object-fit:cover; }
        .album-label { padding:4px 7px 6px; font-size:9px; color:var(--text-lo); }

        /* ── EMPTY STATE ── */
        .empty-state { text-align:center; padding:20px 10px; color:var(--text-lo); font-size:10px; }
        .empty-state .icon { font-size:24px; margin-bottom:6px; }

        ::-webkit-scrollbar { width:4px; }
        ::-webkit-scrollbar-track { background:var(--bg-deep); }
        ::-webkit-scrollbar-thumb { background:#fecaca; border-radius:10px; }

        /* ══════════════════════════════
           ASUMSI DAMPAK — ITEM LINK
        ══════════════════════════════ */
        .asumsi-item {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 6px 8px;
            border-radius: 7px;
            background: var(--bg-item);
            border: 1px solid var(--border);
            margin-bottom: 5px;
            text-decoration: none;
            color: var(--text-hi);
            transition: border-color .2s, background .2s, transform .15s;
            cursor: pointer;
        }

        .asumsi-item:hover {
            border-color: #ea580c;
            background: #fff7ed;
            transform: translateX(3px);
            color: var(--text-hi);
        }

        .asumsi-num {
            width: 22px;
            height: 22px;
            border-radius: 5px;
            background: #fff7ed;
            border: 1px solid #fed7aa;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 9px;
            font-weight: 700;
            color: #ea580c;
            font-family: 'JetBrains Mono', monospace;
            flex-shrink: 0;
        }

        .asumsi-item:hover .asumsi-num {
            background: #ffedd5;
            border-color: #ea580c;
        }

        .asumsi-body { flex: 1; min-width: 0; }

        .asumsi-kategori {
            font-size: 11px;
            color: var(--text-hi);
            font-weight: 500;
            line-height: 1.4;
        }

        .asumsi-keterangan {
            font-size: 10px;
            color: var(--text-lo);
            margin-top: 2px;
            line-height: 1.4;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            max-width: 200px;
        }

        .asumsi-nilai {
            padding: 2px 8px;
            border-radius: 5px;
            font-size: 10px;
            font-weight: 700;
            font-family: 'JetBrains Mono', monospace;
            background: #fef2f2;
            color: #dc2626;
            border: 1px solid #fecaca;
            flex-shrink: 0;
            white-space: nowrap;
        }

        .asumsi-arrow {
            color: #ea580c;
            font-size: 12px;
            flex-shrink: 0;
            opacity: 0;
            transition: opacity .15s, transform .15s;
        }

        .asumsi-item:hover .asumsi-arrow {
            opacity: 1;
            transform: translateX(2px);
        }

        /* ── CUSTOM MODAL ── */
        .custom-modal-backdrop {
            display: none;
            position: fixed;
            inset: 0;
            z-index: 9999;
            background: rgba(15,23,42,.35);
            backdrop-filter: blur(6px);
            -webkit-backdrop-filter: blur(6px);
            align-items: center;
            justify-content: center;
        }

        .custom-modal-backdrop.show { display:flex; }

        .custom-modal-dialog {
            background: #ffffff;
            border: 1px solid #fecaca;
            border-radius: 14px;
            width: 90%;
            max-width: 560px;
            max-height: 80vh;
            display: flex;
            flex-direction: column;
            box-shadow: 0 24px 60px rgba(234,88,12,.12);
            animation: modal-pop .2s ease;
        }

        @keyframes modal-pop {
            from { opacity:0; transform:scale(0.95) translateY(-10px); }
            to   { opacity:1; transform:scale(1) translateY(0); }
        }

        .custom-modal-header {
            padding: 16px 20px;
            border-bottom: 1px solid #fecaca;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-shrink: 0;
        }

        .custom-modal-title { font-size:14px; font-weight:700; color:#dc2626; }

        .custom-modal-close {
            background: #fff7ed;
            border: 1px solid #fecaca;
            color: #ea580c;
            width: 30px; height: 30px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 16px;
            display: flex; align-items:center; justify-content:center;
            transition: background .2s, border-color .2s;
            flex-shrink: 0;
        }

        .custom-modal-close:hover { background:#ffedd5; border-color:#ea580c; }

        .custom-modal-body { padding:16px 20px; overflow-y:auto; flex:1; }

        .custom-modal-body input[type="text"] {
            width: 100%;
            background: #fff8f5;
            border: 1px solid #fecaca;
            border-radius: 8px;
            color: #1c1917;
            padding: 9px 14px;
            font-size: 12px;
            font-family: 'Space Grotesk', sans-serif;
            outline: none;
            margin-bottom: 12px;
            transition: border-color .2s;
        }

        .custom-modal-body input[type="text"]:focus { border-color:#dc2626; }
        .custom-modal-body input[type="text"]::placeholder { color:#a8a29e; }

        .ancaman-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 14px;
            border-radius: 10px;
            margin-bottom: 8px;
            background: #fff7ed;
            border: 1px solid #fed7aa;
            text-decoration: none;
            color: #1c1917;
            transition: background .2s, border-color .2s, transform .15s;
        }

        .ancaman-item:hover {
            background: #ffedd5;
            border-color: #ea580c;
            color: #1c1917;
            transform: translateX(4px);
        }

        .btn-ancaman {
            border: none;
            background: #dc2626;
            color: #fff;
            padding: 10px 14px;
            border-radius: 10px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            transition: background .2s, transform .2s;
            font-family: 'Space Grotesk', sans-serif;
        }

        .btn-ancaman:hover { background:#ef4444; transform:translateY(-2px); }
    </style>
</head>

<body>

    {{-- ════════ TOPBAR ════════ --}}
    <div class="topbar">
        <div class="topbar-left">
            <img src="{{ asset('asset/img/bpbd.png') }}" alt="Logo" style="height:36px;width:auto;object-fit:contain;">
            <div>
                <div class="dash-title">Dashboard Rencana Kontingensi — {{ $ancaman->bencana->nama_bencana ?? 'Gunung Marapi' }}</div>
                <div class="dash-subtitle">{{ $ancaman->bencana->jenis_bencana ?? '-' }}</div>
            </div>
        </div>

        <div>
            <span class="status-badge {{ $ancaman->status }}">
                {{ $ancaman->status === 'darurat' ? '🌋 TANGGAP DARURAT' : strtoupper($ancaman->status) }}
            </span>
        </div>

        <div style="display:flex;align-items:center;gap:12px">
            <div class="clock-wrap">
                <div class="clock-time" id="clock">00:00:00</div>
                <div class="clock-date" id="cdate"></div>
            </div>
            <a href="{{ url('/') }}" class="btn-back">← Kembali</a>
        </div>
    </div>

    {{-- ════════ ALERT BANNER ════════ --}}
    @if(in_array($ancaman->status, ['darurat','siaga','awas']))
    <div class="alert-banner">
        <div class="alert-dot"></div>
        <span style="color:#fca5a5;font-weight:700">🌋 AKTIVITAS VULKANIK MENINGKAT</span>
        <span style="color:#f87171;margin-left:6px">
            — {{ $ancaman->nama_ancaman }} terdeteksi
            @if($ancaman->magnitudo) · Magnitudo {{ $ancaman->magnitudo }} @endif
            @if($ancaman->radius_erupsi) · Radius Erupsi {{ $ancaman->radius_erupsi }} @endif
            @if($ancaman->tinggi_kolom_abu) · Kolom Abu {{ $ancaman->tinggi_kolom_abu }} @endif
        </span>
        <span style="color:#7a3d3d;margin-left:auto;font-family:'JetBrains Mono',monospace;font-size:10px">EWS PVMBG · ESDM ●</span>
    </div>
    @endif

    {{-- ════════ BODY ════════ --}}
    <div class="dash-body">

        {{-- ── ROW 1: STAT CARDS ── --}}
        <div class="stat-row">

            <div class="stat-card red">
                <div class="sc-label">⚠ Ancaman Utama</div>
                <div class="sc-value red">{{ $ancaman->nama_ancaman }}</div>
                <div class="sc-sub">{{ $ancaman->bencana->nama_bencana ?? '-' }}</div>
                <div class="sc-sub" style="margin-top:3px;color:#fb923c">{{ $ancaman->aktivitas_vulkanik }}</div>
                <div class="sc-badges">
                    @if($ancaman->magnitudo)
                    <span class="badge red">🔴 {{ $ancaman->magnitudo }}</span>
                    @endif
                    @if($ancaman->tinggi_kolom_abu)
                    <span class="badge orange">☄ Abu: {{ $ancaman->tinggi_kolom_abu }}</span>
                    @endif
                    @if($ancaman->arah_abu)
                    <span class="badge red">Arah Abu: {{ $ancaman->arah_abu }}</span>
                    @endif
                    <span class="badge {{ $ancaman->status === 'darurat' ? 'red' : ($ancaman->status === 'siaga' ? 'orange' : 'green') }}">
                        STATUS: {{ strtoupper($ancaman->status) }}
                    </span>
                </div>
            </div>

            <div class="stat-card orange">
                <div class="sc-label">🌋 Radius Erupsi</div>
                <div class="sc-value orange">{{ $ancaman->radius_erupsi ?? '-' }}</div>
                <div class="sc-sub">Skenario Paling Buruk</div>
                <div class="sc-badges">
                    @if($skenario)
                    @if($skenario->jarak)
                    <span class="badge orange">Jarak: {{ $skenario->jarak }}</span>
                    @endif
                    @if($skenario->jenis_erupsi)
                    <span class="badge red">Tipe: {{ $skenario->jenis_erupsi }}</span>
                    @endif
                    @endif
                </div>
            </div>

            <div class="stat-card amber">
                <div class="sc-label">👥 Penduduk Terdampak</div>
                <div class="sc-value amber">{{ number_format($ancaman->penduduk_terdampak) }} Jiwa</div>
                <div class="sc-sub">{{ $ancaman->bencana->nama_bencana ?? '' }}</div>
                <div class="sc-badges">
                    <span class="badge amber">± {{ number_format($ancaman->pengungsi) }} Mengungsi</span>
                    @if($totalWilayah['luka_berat'] > 0)
                    <span class="badge orange">{{ number_format($totalWilayah['luka_berat']) }} Luka Berat</span>
                    @endif
                </div>
            </div>

            <div class="stat-card rose">
                <div class="sc-label">📋 Korban Jiwa</div>
                <div class="sc-value rose">{{ number_format($ancaman->korban_jiwa) }} Jiwa</div>
                <div class="sc-sub">Estimasi Korban</div>
                <div class="sc-badges">
                    @if($totalWilayah['hilang'] > 0)
                    <span class="badge orange">{{ number_format($totalWilayah['hilang']) }} Hilang</span>
                    @endif
                    @if($totalWilayah['wna_terdampak'] > 0)
                    <span class="badge gray">{{ number_format($totalWilayah['wna_terdampak']) }} WNA</span>
                    @endif
                </div>
            </div>

        </div>

        {{-- ── ROW 2: PETA ERUPSI + SKENARIO + KOMANDO ── --}}
        <div class="row-3col">

            {{-- Peta Kawasan Rawan Erupsi --}}
            <div class="panel">
                <div class="panel-header">
                    <div class="panel-title">🌋 Peta Kawasan Rawan Erupsi</div>
                    <span class="panel-tag">peta_rawans</span>
                </div>
                <div class="panel-body">
                    <a href="{{ route('peta-rawan.show', $ancaman_id) }}"
                       class="map-wrap"
                       style="display:block;text-decoration:none;position:relative;margin-bottom:12px">

                        <div id="mini-map" style="width:100%;height:185px;border-radius:8px;z-index:1"></div>

                        <div class="map-overlay" style="pointer-events:none">
                            <div class="map-label">
                                @if($petaRawans->flatten()->count() > 0)
                                    🌋 {{ $petaRawans->flatten()->count() }} Titik Rawan
                                @else
                                    🌋 Belum ada data peta
                                @endif
                            </div>
                        </div>
                    </a>

                    <div class="section-label" style="margin-top:4px">Kawasan Rawan Bencana Gunung Api</div>

                    @foreach(['tinggi' => ['III','tinggi','BAHAYA'], 'sedang' => ['II','sedang','WASPADA'], 'rendah' => ['I','rendah','AMAN']] as $level => [$romawi, $cls, $labelBadge])
                    @if(isset($petaRawans[$level]))
                    <div class="krb-item">
                        <div class="krb-badge {{ $cls }}">{{ $romawi }}</div>
                        <div style="flex:1">
                            <div style="font-size:10px;font-weight:600;color:{{ $cls === 'tinggi' ? '#fca5a5' : ($cls === 'sedang' ? '#fdba74' : '#86efac') }}">
                                KRB {{ $romawi }} — {{ $petaRawans[$level]->count() }} Lokasi
                            </div>
                            <div style="font-size:9px;color:var(--text-lo)">
                                {{ $petaRawans[$level]->pluck('nama_lokasi')->take(2)->implode(', ') }}
                                {{ $petaRawans[$level]->count() > 2 ? '...' : '' }}
                            </div>
                        </div>
                        <span class="badge {{ $cls === 'tinggi' ? 'red' : ($cls === 'sedang' ? 'orange' : 'green') }}">{{ $labelBadge }}</span>
                    </div>
                    @endif
                    @endforeach

                    @if($petaRawans->flatten()->isEmpty())
                    <div class="empty-state">
                        <div class="icon">🏘</div>Belum ada data KRB.
                    </div>
                    @endif

                    <a href="{{ route('peta-rawan.show', $ancaman_id) }}" class="map-action">
                        🌋 Buka Peta Interaktif →
                    </a>
                </div>
            </div>

            {{-- Skenario Erupsi --}}
            <div class="panel">
                <div class="panel-header">
                    <div class="panel-title">🔥 Skenario Erupsi</div>
                    <span class="panel-tag">skenario_kejadians</span>
                </div>
                <div class="panel-body">
                    @if($skenario)
                    <div style="text-align:center;margin-bottom:10px">
                        <div class="prob-ring">
                            <svg viewBox="0 0 82 82">
                                <circle cx="41" cy="41" r="34" fill="none" stroke="#fecaca" stroke-width="7"/>
                                <circle cx="41" cy="41" r="34" fill="none" stroke="#f97316" stroke-width="7"
                                    stroke-dasharray="213.6" stroke-dashoffset="53.4" stroke-linecap="round"/>
                            </svg>
                            <div class="prob-inner">
                                <div class="prob-pct">75%</div>
                                <div class="prob-sub">Probabilitas</div>
                            </div>
                        </div>
                        <div style="font-size:10px;color:#fb923c;font-weight:600">Risiko TINGGI</div>
                    </div>

                    <div style="display:flex;flex-direction:column;gap:3px">
                        @if($skenario->waktu_kejadian)
                        <div class="skenario-row">
                            <span class="skenario-label">Waktu Kejadian</span>
                            <span class="skenario-val red">{{ $skenario->waktu_kejadian }}</span>
                        </div>
                        @endif
                        @if($skenario->lokasi)
                        <div class="skenario-row">
                            <span class="skenario-label">Lokasi</span>
                            <span class="skenario-val">{{ $skenario->lokasi }}</span>
                        </div>
                        @endif
                        @if($skenario->jenis_erupsi)
                        <div class="skenario-row">
                            <span class="skenario-label">Jenis Erupsi</span>
                            <span class="skenario-val red">{{ $skenario->jenis_erupsi }}</span>
                        </div>
                        @endif
                        @if($skenario->pemicu)
                        <div class="skenario-row">
                            <span class="skenario-label">Pemicu</span>
                            <span class="skenario-val orange">{{ $skenario->pemicu }}</span>
                        </div>
                        @endif
                        @if($skenario->jarak)
                        <div class="skenario-row">
                            <span class="skenario-label">Radius Bahaya</span>
                            <span class="skenario-val">{{ $skenario->jarak }}</span>
                        </div>
                        @endif
                        @if($skenario->potensi_lahar)
                        <div class="skenario-row">
                            <span class="skenario-label">Potensi Lahar</span>
                            <span class="skenario-val orange">{{ $skenario->potensi_lahar }}</span>
                        </div>
                        @endif
                        @if($skenario->arah_luncuran)
                        <div class="skenario-row">
                            <span class="skenario-label">Arah Luncuran</span>
                            <span class="skenario-val">{{ $skenario->arah_luncuran }}</span>
                        </div>
                        @endif
                        @if($skenario->durasi)
                        <div class="skenario-row">
                            <span class="skenario-label">Durasi Erupsi</span>
                            <span class="skenario-val">{{ $skenario->durasi }}</span>
                        </div>
                        @endif
                        @if($skenario->cakupan_wilayah)
                        <div class="skenario-row">
                            <span class="skenario-label">Cakupan Wilayah</span>
                            <span class="skenario-val">{{ $skenario->cakupan_wilayah }}</span>
                        </div>
                        @endif
                        @if($skenario->peringatan_dini)
                        <div class="skenario-row">
                            <span class="skenario-label">Peringatan Dini</span>
                            <span class="skenario-val orange">{{ $skenario->peringatan_dini }}</span>
                        </div>
                        @endif
                    </div>

                    <div class="time-row">
                        @if($skenario->gelombang_pertama)
                        <div class="time-box">
                            <div class="time-num">{{ $skenario->gelombang_pertama }}</div>
                            <div class="time-unit">Erupsi Pertama</div>
                        </div>
                        @endif
                        @if($skenario->gelombang_lanjutan)
                        <div class="time-box alt">
                            <div class="time-num alt">{{ $skenario->gelombang_lanjutan }}</div>
                            <div class="time-unit">Erupsi Lanjutan</div>
                        </div>
                        @endif
                    </div>

                    @if($skenario->video_url)
                    @php
                        preg_match('/(?:youtube\.com\/watch\?v=|youtu\.be\/)([^\&\?\/]+)/',$skenario->video_url,$match);
                        $youtubeId = $match[1] ?? null;
                    @endphp
                    @if($youtubeId)
                    <div style="margin-top:10px">
                        <div style="font-size:10px;color:#ea580c;margin-bottom:6px;font-weight:600;text-transform:uppercase;letter-spacing:1px">
                            🎬 Dokumentasi Skenario
                        </div>
                        <div style="border-radius:8px;overflow:hidden;border:1px solid #fecaca;background:#fff8f5">
                            <iframe width="100%" height="170"
                                src="https://www.youtube.com/embed/{{ $youtubeId }}?autoplay=1&mute=1&loop=1&playlist={{ $youtubeId }}"
                                title="Video Dokumentasi" frameborder="0"
                                allow="autoplay; encrypted-media" allowfullscreen>
                            </iframe>
                        </div>
                    </div>
                    @endif
                    @endif

                    @else
                    <div class="empty-state">
                        <div class="icon">🌋</div>
                        Belum ada data skenario erupsi.<br>Tambahkan di menu Skenario.
                    </div>
                    @endif
                </div>
            </div>

            {{-- Struktur Komando --}}
            <div class="panel">
                <div class="panel-header">
                    <div class="panel-title">🏛 Struktur Komando</div>
                    <span class="panel-tag">struktur_komandos</span>
                </div>
                <div class="panel-body" style="padding:10px">

                    @if($ancaman->foto)
                    <div style="border-radius:8px;overflow:hidden;border:1px solid var(--border);cursor:pointer;position:relative"
                         onclick="bukaFotoKomando('{{ asset('storage/' . $ancaman->foto) }}', '{{ $ancaman->nama_ancaman }}')">

                        <img src="{{ asset('storage/' . $ancaman->foto) }}"
                             alt="{{ $ancaman->nama_ancaman }}"
                             style="width:100%;height:260px;object-fit:contain;object-position:center;display:block;background:var(--bg-item);transition:opacity .2s"
                             onmouseover="this.style.opacity='.85'"
                             onmouseout="this.style.opacity='1'">

                        <div style="position:absolute;bottom:0;left:0;right:0;padding:6px 10px;background:linear-gradient(transparent,rgba(255,255,255,.85));font-size:9px;color:#fca5a5;font-weight:600;letter-spacing:.5px;pointer-events:none">
                            📸 {{ $ancaman->nama_ancaman }} · Klik untuk perbesar
                        </div>
                    </div>
                    @else
                    <div class="empty-state">
                        <div class="icon">🏛</div>
                        Belum ada foto struktur komando.<br>Upload foto di menu Edit Ancaman.
                    </div>
                    @endif

                    <a href="{{ route('struktur-komando.show', $ancaman_id) }}" class="map-action" style="margin-top:10px">
                        🏛 Lihat Struktur Lengkap →
                    </a>
                </div>
            </div>

        </div>

        {{-- ── ROW 3: LOGISTIK + ASUMSI DAMPAK + OPERASI ── --}}
        <div class="row-3col2">

            {{-- Logistik --}}
            <div class="panel">
                <div class="panel-header">
                    <div class="panel-title">📦 Sumber Daya & Logistik</div>
                    <span class="panel-tag">logistiks</span>
                </div>
                <div class="panel-body">
                    @if($logistiks->count() > 0)
                    @foreach($logistiks as $log)
                    <div class="logistik-item">
                        <div class="logistik-header">
                            <span class="logistik-name">{{ $log->nama_logistik }}</span>
                            <span class="logistik-pct" style="color:{{ $log->status_ketersediaan === 'aman' ? '#22c55e' : ($log->status_ketersediaan === 'menipis' ? '#f97316' : '#ef4444') }}">
                                {{ $log->persentase }}%
                            </span>
                        </div>
                        <div class="prog-track">
                            <div class="prog-fill {{ $log->status_ketersediaan }}" style="width:{{ $log->persentase }}%"></div>
                        </div>
                        <div style="font-size:9px;color:var(--text-lo);margin-top:2px">
                            {{ number_format($log->jumlah) }} {{ $log->satuan }}
                            · <span style="color:{{ $log->status_ketersediaan === 'aman' ? '#4ade80' : ($log->status_ketersediaan === 'menipis' ? '#fb923c' : '#f87171') }}">
                                {{ strtoupper($log->status_ketersediaan) }}
                            </span>
                        </div>
                    </div>
                    @endforeach
                    @else
                    <div class="empty-state">
                        <div class="icon">📦</div>Belum ada data logistik.
                    </div>
                    @endif
                    <a href="{{ route('logistik.show', $ancaman_id) }}" class="map-action" style="margin-top:10px">📦 Kelola Logistik →</a>
                </div>
            </div>

            {{-- ══════════════════════════════════════════
                 ASUMSI DAMPAK — tiap item = link ke show
            ══════════════════════════════════════════ --}}
            <div class="panel">
                <div class="panel-header">
                    <div class="panel-title">📊 Asumsi Dampak</div>
                    <span class="panel-tag">asumsi_dampaks</span>
                </div>

                <div class="panel-body">

                    @if($asumsiDampaks->count() > 0)

                        @foreach($asumsiDampaks as $kat => $items)

                            {{-- Header kategori --}}
                            <div style="
                                font-size:9px;
                                font-weight:700;
                                color:var(--text-lo);
                                text-transform:uppercase;
                                letter-spacing:1.2px;
                                font-family:'JetBrains Mono',monospace;
                                padding:6px 0 5px;
                                border-bottom:1px solid var(--border);
                                margin-bottom:5px;
                                margin-top:10px;
                            ">
                                {{ $kat }}
                            </div>

                            @foreach($items as $i => $a)
                            {{-- ✅ SETIAP ITEM JADI LINK KE SHOW --}}
                            <a href="{{ route('asumsi-dampak.show', $a->id) }}"
                               class="asumsi-item"
                               title="Klik untuk melihat detail">

                                {{-- Nomor --}}
                                <div class="asumsi-num">{{ $i + 1 }}</div>

                                {{-- Isi --}}
                                <div class="asumsi-body">
                                    <div class="asumsi-kategori">{{ $a->kategori }}</div>
                                    @if(!empty($a->keterangan))
                                    <div class="asumsi-keterangan">{{ $a->keterangan }}</div>
                                    @endif
                                </div>

                                {{-- Nilai badge --}}
                                @if(!empty($a->nilai))
                                <span class="asumsi-nilai">{{ $a->nilai }}</span>
                                @endif

                                {{-- Arrow hint --}}
                                <span class="asumsi-arrow">→</span>

                            </a>
                            @endforeach

                        @endforeach

                    @else
                        <div class="empty-state">
                            <div class="icon">📊</div>
                            Belum ada data asumsi dampak.
                        </div>
                    @endif

                    <a href="{{ route('asumsi-dampak.show', $ancaman_id) }}"
                       class="map-action"
                       style="margin-top:10px">
                        Detail Asumsi Dampak →
                    </a>

                </div>
            </div>

            {{-- Operasi Tanggap Darurat --}}
                        <div class="panel">
    <div class="panel-header">
        <div class="panel-title">📈 Operasi Tanggap Darurat</div>
        <span class="panel-tag">operasi_tanggap_darurats</span>
    </div>

    <div class="panel-body">

        <div class="section-label">Fase Operasi (nama_fase · tindakan)</div>

        @if($OperasiTanggapDaruratFase->count() > 0)
@foreach($OperasiTanggapDaruratFase as $i => $ops)
    <a href="{{ route('operasi.show.single', $ops->id) }}"
       class="ops-card"
       style="display:block;text-decoration:none;color:inherit;transition:border-color .2s,background .2s;"
       onmouseenter="this.style.borderColor='#2563eb';this.style.background='#eff6ff'"
       onmouseleave="this.style.borderColor='';this.style.background=''">
        <div class="ops-fase">
            {{ ['🚨','🚁','🏕','🔄','✅'][$i % 5] }} {{ $ops->nama_fase }}
        </div>
        <div style="font-size:9px;color:var(--text-lo);margin-top:3px">Klik untuk detail →</div>
    </a>
@endforeach
        @else
            <div class="empty-state">
                <div class="icon">📋</div>
                Belum ada data fase operasi.
            </div>
        @endif

    </div>
</div>

        </div>

        {{-- ── ROW 4: EWS + POSKO + KOMUNIKASI + ALBUM ── --}}
        <div class="row-4col">

            {{-- EWS --}}
            <div class="panel">
                <div class="panel-header">
                    <div class="panel-title">🚨 Early Warning System (EWS)</div>
                    <span class="panel-tag">ews</span>
                </div>
                <div class="panel-body">

                    <a href="{{ route('peta.index', $ancaman_id) }}"
                       class="map-wrap"
                       style="display:block;text-decoration:none;position:relative">
                        <div id="mini-ews-map" style="width:100%;height:185px;border-radius:8px;z-index:1"></div>
                        <div class="map-overlay" style="pointer-events:none">
                            <div class="map-label">
                                @if($ews->count() > 0)
                                    🚨 {{ $ews->count() }} Titik EWS
                                @else
                                    🚨 Belum ada data EWS
                                @endif
                            </div>
                        </div>
                    </a>

                    <div class="evak-stats">
                        <div class="evak-stat">
                            <div class="evak-num">{{ $ewsAktif }}</div>
                            <div class="evak-label">EWS Aktif</div>
                        </div>
                        <div class="evak-stat">
                            <div class="evak-num">{{ $ewsTidakAktif }}</div>
                            <div class="evak-label">Tidak Aktif</div>
                        </div>
                    </div>

                    @if($ews->count() > 0)
                        @foreach($ews->take(4) as $item)
                        <div class="evak-item">
                            <span>🚨 {{ $item->nama }}</span>
                            <span class="badge {{ $item->kondisi == 'aktif' ? 'green' : 'red' }}">
                                {{ strtoupper($item->kondisi) }}
                            </span>
                        </div>
                        @endforeach
                        @if($ews->count() > 4)
                        <div style="font-size:10px;text-align:center;color:#aaa;margin-top:4px">
                            +{{ $ews->count() - 4 }} lainnya
                        </div>
                        @endif
                    @else
                        <div class="empty-state">
                            <div class="icon">🚨</div>Belum ada data EWS.
                        </div>
                    @endif

                    <a href="{{ route('peta.index', $ancaman_id) }}" class="map-action" style="margin-top:8px">
                        🗺 Lihat Peta EWS →
                    </a>
                </div>
            </div>

            {{-- Posko Komando --}}
            <div class="panel">
                <div class="panel-header">
                    <div class="panel-title">🗺 Komando Kendali</div>
                    <span class="panel-tag">posko_komandos</span>
                </div>
                <div class="panel-body">
                    <a href="{{ route('posko-komando.index', $ancaman_id) }}"
                       style="display:block;text-decoration:none;position:relative">
                        <div id="mini-posko-map" style="height:185px;width:100%;border-radius:8px"></div>
                        <div class="map-overlay" style="pointer-events:none">
                            <div class="map-label">
                                @if($poskoKomandos->count() > 0)
                                    🏢 {{ $poskoKomandos->count() }} Posko Aktif
                                @else
                                    🏢 Belum ada posko
                                @endif
                            </div>
                        </div>
                    </a>

                    @if($poskoKomandos->count() > 0)
                    @foreach($poskoKomandos->take(3) as $posko)
                    <div style="font-size:10px;display:flex;justify-content:space-between;padding:4px 0;border-bottom:1px solid #fecaca">
                        <span>{{ $posko->nama_posko }}</span>
                        <span class="badge gray">{{ $posko->jenis_posko }}</span>
                    </div>
                    @endforeach
                    @else
                    <div style="font-size:10px;text-align:center;color:#7a3d3d;padding:6px">
                        Belum ada data posko.
                    </div>
                    @endif

                    <a href="{{ route('posko-komando.show', $ancaman_id) }}" class="map-action">
                        🗺 Buka Peta Posko Komando →
                    </a>
                </div>
            </div>

            {{-- Jaringan Komunikasi --}}
            <div class="panel">
                <div class="panel-header">
                    <div class="panel-title">📡 Jaringan Komunikasi</div>
                    <span class="panel-tag">jaringan_komunikasis</span>
                </div>
                <div class="panel-body">
                    @if($jaringanKomunikasis->count() > 0)
                    @foreach($jaringanKomunikasis as $jk)
                    <div class="jaringan-item">
                        <div class="j-icon">📡</div>
                        <div>
                            <div class="j-name">{{ $jk->jenis_komunikasi }}</div>
                            <div class="j-detail">
                                {{ $jk->nama_instansi }}
                                @if($jk->frekuensi) · {{ $jk->frekuensi }} @endif
                                @if($jk->kontak) · {{ $jk->kontak }} @endif
                            </div>
                            @if($jk->keterangan)
                            <div style="font-size:9px;color:var(--text-lo);margin-top:1px">{{ $jk->keterangan }}</div>
                            @endif
                        </div>
                        <div class="j-status"><span class="j-badge aktif">AKTIF</span></div>
                    </div>
                    @endforeach
                    @else
                    <div class="empty-state">
                        <div class="icon">📡</div>Belum ada data jaringan komunikasi.
                    </div>
                    @endif
                    <a href="{{ route('jaringan_komunikasi.show', $ancaman_id) }}" class="map-action" style="margin-top:8px">📡 Detail Komunikasi →</a>
                </div>
            </div>

            {{-- Album Peta --}}
            <div class="panel">
                <div class="panel-header">
                    <div class="panel-title">🖼 Album Peta</div>
                    <span class="panel-tag">album_petas</span>
                </div>
                <div class="panel-body">
                    @if($albumPetas->count() > 0)
                    <div class="album-grid">
                        @foreach($albumPetas->take(4) as $album)
                        <a href="{{ asset('storage/' . $album->gambar) }}" target="_blank" class="album-card" style="text-decoration:none">
                            <div class="album-thumb">
                                <img src="{{ asset('storage/' . $album->gambar) }}"
                                    alt="{{ $album->judul_peta }}"
                                    onerror="this.style.display='none';this.nextElementSibling.style.display='flex'">
                                <div style="display:none;font-size:22px;align-items:center;justify-content:center;width:100%;height:100%">🌋</div>
                            </div>
                            <div class="album-label" title="{{ $album->deskripsi }}">{{ $album->judul_peta }}</div>
                        </a>
                        @endforeach
                    </div>
                    @if($albumPetas->count() > 4)
                    <div style="font-size:9px;color:var(--text-lo);text-align:center;margin-top:6px">
                        +{{ $albumPetas->count() - 4 }} peta lainnya
                    </div>
                    @endif
                    @else
                    <div class="empty-state">
                        <div class="icon">🖼</div>Belum ada album peta.<br>Upload di menu Album Peta.
                    </div>
                    @endif
                    <a href="{{ route('album-peta.show', $albumPetas->first()->id) }}" class="map-action" style="margin-top:8px">
                        🖼 Kelola Album Peta →
                    </a>
                </div>
            </div>

        </div>

    </div>{{-- end dash-body --}}

    <!-- MODAL ANCAMAN GUNUNG API -->
    <div class="custom-modal-backdrop" id="modalAncaman">
        <div class="custom-modal-dialog">
            <div class="custom-modal-header">
                <div class="custom-modal-title">🌋 Pilih Ancaman Gunung Api</div>
                <button class="custom-modal-close" onclick="tutupModal()">✕</button>
            </div>
            <div class="custom-modal-body">
                <input type="text" id="searchAncaman" placeholder="🔍 Cari ancaman...">
                <div id="listAncaman">
                    @foreach($semuaAncaman as $item)
                    <a href="{{ route('dashboard.gunung_marapi', $item->id) }}" class="ancaman-item">
                        <div>
                            <div style="font-weight:700;font-size:12px">{{ $item->nama_ancaman }}</div>
                            <small style="color:#c4a09a;font-size:10px">{{ $item->bencana->nama_bencana }}</small>
                        </div>
                        <span class="badge {{ $item->status === 'darurat' ? 'red' : ($item->status === 'siaga' ? 'orange' : 'green') }}">
                            {{ strtoupper($item->status) }}
                        </span>
                    </a>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    {{-- MODAL PREVIEW FOTO KOMANDO --}}
    <div id="modalFotoKomando" style="
        display:none; position:fixed; inset:0; z-index:9999;
        background:rgba(15,23,42,.35); backdrop-filter:blur(8px);
        align-items:center; justify-content:center;
    " onclick="this.style.display='none'">
        <div style="max-width:680px;width:90%;text-align:center" onclick="event.stopPropagation()">
            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:10px">
                <div id="fotoKomandoLabel" style="font-size:13px;font-weight:700;color:#dc2626"></div>
                <button onclick="document.getElementById('modalFotoKomando').style.display='none'"
                    style="background:#fff7ed;border:1px solid #fecaca;color:#ea580c;width:30px;height:30px;border-radius:6px;cursor:pointer;font-size:16px">✕</button>
            </div>
            <img id="fotoKomandoImg" src="" alt=""
                style="max-width:100%;max-height:75vh;border-radius:10px;border:1px solid #fecaca;object-fit:contain">
        </div>
    </div>

    <script>
        // ── Clock ──
        (function tick() {
            const now = new Date();
            const pad = n => String(n).padStart(2, '0');
            document.getElementById('clock').textContent =
                `${pad(now.getHours())}:${pad(now.getMinutes())}:${pad(now.getSeconds())} WIB`;
            const days   = ['Minggu','Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'];
            const months = ['Januari','Februari','Maret','April','Mei','Juni',
                            'Juli','Agustus','September','Oktober','November','Desember'];
            document.getElementById('cdate').textContent =
                `${days[now.getDay()]}, ${now.getDate()} ${months[now.getMonth()]} ${now.getFullYear()} · WIB`;
            setTimeout(tick, 1000);
        })();

        // ── Mini Map: Peta Rawan ──
        const miniMap = L.map('mini-map', {
            zoomControl:false, attributionControl:false,
            dragging:false, scrollWheelZoom:false,
            doubleClickZoom:false, boxZoom:false,
            keyboard:false, tap:false, touchZoom:false
        }).setView([-0.3816, 100.4728], 10);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { attribution:'' }).addTo(miniMap);

        @foreach($petaRawans->flatten() as $titik)
        @php
            $warna = $titik->level_risiko == 'tinggi' ? '#ef4444' :
                    ($titik->level_risiko == 'sedang' ? '#f97316' : '#fbbf24');
        @endphp
        L.circleMarker(
            [{{ $titik->latitude ?? '-0.3816' }}, {{ $titik->longitude ?? '100.4728' }}],
            { radius:7, color:'{{ $warna }}', fillColor:'{{ $warna }}', fillOpacity:0.9 }
        ).addTo(miniMap);
        @endforeach

        // ── Mini Map: Evakuasi ──
        document.addEventListener("DOMContentLoaded", function () {
            var mapEvak = L.map('mini-evakuasi-map').setView([-0.3816, 100.4728], 10);
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png').addTo(mapEvak);

            @foreach($titikEvakuasis as $evak)
            @if($evak->latitude && $evak->longitude)
            L.marker([{{ $evak->latitude }}, {{ $evak->longitude }}])
                .addTo(mapEvak)
                .bindPopup("<b>{{ $evak->nama_tempat }}</b><br>Kapasitas: {{ $evak->kapasitas }} jiwa");
            @endif
            @endforeach
        });

        // ── Mini Map: Posko ──
        document.addEventListener("DOMContentLoaded", function () {
            var mapPosko = L.map('mini-posko-map').setView([-0.3816, 100.4728], 10);
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png').addTo(mapPosko);

            var poskoIcon = L.icon({
                iconUrl:'https://cdn-icons-png.flaticon.com/512/684/684809.png',
                iconSize:[38,38], iconAnchor:[19,38], popupAnchor:[0,-30]
            });

            @foreach($poskoKomandos as $posko)
            @if($posko->latitude && $posko->longitude)
            L.marker([{{ $posko->latitude }}, {{ $posko->longitude }}], { icon:poskoIcon })
                .addTo(mapPosko)
                .bindPopup(`
                    <div style="min-width:200px">
                        <h4 style="margin:0">🏢 {{ $posko->nama_posko }}</h4>
                        <p style="margin:3px 0"><b>Jenis:</b> {{ $posko->jenis_posko }}</p>
                        <p style="margin:3px 0"><b>Alamat:</b> {{ $posko->alamat ?? '-' }}</p>
                        <a href="https://www.google.com/maps?q={{ $posko->latitude }},{{ $posko->longitude }}"
                           target="_blank" style="color:#ef4444;font-size:11px">
                           📍 Buka di Google Maps
                        </a>
                    </div>
                `);
            @endif
            @endforeach
        });

        // ── Mini Map: EWS ──
        document.addEventListener("DOMContentLoaded", function () {
            var mapEws = L.map('mini-ews-map', {
                zoomControl:false, attributionControl:false
            }).setView([-0.3816, 100.4728], 10);

            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png').addTo(mapEws);

            var ewsIcon = L.icon({
                iconUrl:'https://cdn-icons-png.flaticon.com/512/564/564619.png',
                iconSize:[25, 25]
            });

            @foreach($ews as $item)
            @if($item->lintang && $item->bujur)
            L.marker([{{ $item->lintang }}, {{ $item->bujur }}], { icon:ewsIcon }).addTo(mapEws);
            @endif
            @endforeach
        });

        // ── Modal Ancaman ──
        function bukaModal() {
            document.getElementById('modalAncaman').classList.add('show');
            document.body.style.overflow = 'hidden';
        }

        function tutupModal() {
            document.getElementById('modalAncaman').classList.remove('show');
            document.body.style.overflow = '';
        }

        document.getElementById('modalAncaman').addEventListener('click', function(e) {
            if (e.target === this) tutupModal();
        });

        document.getElementById('searchAncaman').addEventListener('keyup', function () {
            const value = this.value.toLowerCase();
            document.querySelectorAll('.ancaman-item').forEach(item => {
                item.style.display = item.innerText.toLowerCase().includes(value) ? 'flex' : 'none';
            });
        });

        // ── Foto Komando Modal ──
        function bukaFotoKomando(src, nama) {
            document.getElementById('fotoKomandoImg').src = src;
            document.getElementById('fotoKomandoLabel').textContent = '📸 ' + nama;
            document.getElementById('modalFotoKomando').style.display = 'flex';
        }

        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                document.getElementById('modalFotoKomando').style.display = 'none';
                tutupModal();
            }
        });
    </script>
</body>
</html>