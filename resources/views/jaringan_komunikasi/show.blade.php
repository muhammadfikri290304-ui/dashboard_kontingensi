{{-- resources/views/jaringan_komunikasi/show.blade.php --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jaringan Komunikasi — {{ $ancaman->bencana->nama_bencana ?? 'Bencana' }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@300;400;500;600;700&family=JetBrains+Mono:wght@400;600&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --bg-deep: #f0f9ff;
            --bg-dark: #ffffff;
            --bg-panel: #ffffff;
            --bg-card: #f8fafc;
            --bg-item: #f1f5f9;
            --border: #bfdbfe;
            --border-hi: #2563eb;
            --text-hi: #0f172a;
            --text-mid: #334155;
            --text-lo: #64748b;
        }

        html, body { min-height: 100%; }

        body {
            font-family: 'Space Grotesk', sans-serif;
            background: var(--bg-deep);
            color: var(--text-hi);
            font-size: 12px;
        }

        /* ── TOPBAR ── */
        .topbar {
            background: linear-gradient(90deg, #ffffff, #f0f9ff);
            border-bottom: 1px solid var(--border);
            height: 52px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 18px;
            position: sticky;
            top: 0;
            z-index: 100;
            box-shadow: 0 2px 16px rgba(37, 99, 235, .08);
        }

        .topbar-left { display: flex; align-items: center; gap: 14px; }

        .logo-shield {
            width: 36px; height: 36px;
            background: linear-gradient(135deg, #2563eb, #f97316);
            border-radius: 8px;
            display: flex; align-items: center; justify-content: center;
            font-size: 18px;
            box-shadow: 0 0 12px rgba(37,99,235,.4);
            flex-shrink: 0;
        }

        .dash-title   { font-size: 13px; font-weight: 700; }
        .dash-subtitle{ font-size: 10px; color: var(--text-lo); margin-top: 1px; }

        .btn-back {
            background: var(--bg-card);
            border: 1px solid var(--border);
            color: #2563eb;
            padding: 6px 14px;
            border-radius: 6px;
            font-size: 11px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 4px;
            transition: border-color .2s;
        }
        .btn-back:hover { border-color: var(--border-hi); }

        /* ── PAGE BODY ── */
        .page-body {
            padding: 20px 24px;
            max-width: 1100px;
            margin: 0 auto;
        }

        /* ── HERO ── */
        .hero {
            background: linear-gradient(135deg, #eff6ff, #fff7ed 60%, #ffffff);
            border: 1px solid var(--border);
            border-radius: 14px;
            padding: 24px 28px;
            margin-bottom: 20px;
            position: relative;
            overflow: hidden;
        }

        .hero::before {
            content: '📡';
            position: absolute;
            right: 24px; top: 50%;
            transform: translateY(-50%);
            font-size: 90px;
            opacity: .05;
        }

        .hero-label {
            font-size: 9px; font-weight: 700;
            color: var(--text-lo);
            text-transform: uppercase;
            letter-spacing: 1.5px;
            margin-bottom: 6px;
        }

        .hero-title {
            font-size: 22px; font-weight: 700;
            color: #2563eb;
            margin-bottom: 4px;
        }

        .hero-sub { font-size: 12px; color: var(--text-lo); }

        .hero-stats {
            display: flex; gap: 12px;
            margin-top: 16px;
            flex-wrap: wrap;
        }

        .hero-stat {
            background: rgba(255,255,255,.8);
            border: 1px solid var(--border);
            border-radius: 8px;
            padding: 8px 18px;
            text-align: center;
            min-width: 80px;
        }

        .hero-stat-num {
            font-size: 20px; font-weight: 700;
            color: #2563eb;
            font-family: 'JetBrains Mono', monospace;
        }

        .hero-stat-num.green { color: #4ade80; }
        .hero-stat-num.gray  { color: #94a3b8; }

        .hero-stat-label { font-size: 9px; color: var(--text-lo); margin-top: 2px; }

        /* ── ACTION BAR ── */
        .action-bar {
            display: flex; gap: 8px;
            margin-bottom: 18px;
            flex-wrap: wrap;
        }

        .btn-action {
            background: var(--bg-card);
            border: 1px solid var(--border);
            color: #2563eb;
            padding: 7px 14px;
            border-radius: 7px;
            font-size: 11px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            font-family: 'Space Grotesk', sans-serif;
            transition: border-color .2s, background .2s;
            cursor: pointer;
        }
        .btn-action:hover { border-color: var(--border-hi); background: #eff6ff; }
        .btn-action.primary {
            background: linear-gradient(135deg, #2563eb, #1d4ed8);
            border-color: #2563eb;
            color: #ffffff;
        }
        .btn-action.primary:hover { background: linear-gradient(135deg, #1d4ed8, #2563eb); }

        /* ── FILTER BAR ── */
        .filter-bar {
            display: flex; gap: 6px;
            margin-bottom: 16px;
            flex-wrap: wrap;
        }

        .filter-btn {
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 10px; font-weight: 600;
            cursor: pointer;
            border: 1px solid var(--border);
            color: var(--text-lo);
            background: transparent;
            transition: all .15s;
            font-family: 'Space Grotesk', sans-serif;
        }
        .filter-btn.active {
            background: var(--bg-card);
            color: #2563eb;
            border-color: var(--border-hi);
        }

        /* ── GRID CARDS ── */
        .komuni-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
            gap: 12px;
        }

        /* ── KOMUNI CARD ── */
        .komuni-card {
            background: var(--bg-panel);
            border: 1px solid var(--border);
            border-radius: 12px;
            overflow: hidden;
            transition: border-color .2s, transform .15s;
        }

        .komuni-card:hover {
            border-color: #1e4976;
            transform: translateY(-2px);
        }

        .komuni-card-header {
            background: var(--bg-item);
            border-bottom: 1px solid var(--border);
            padding: 12px 14px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .komuni-icon-wrap {
            width: 40px; height: 40px;
            border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            font-size: 18px;
            flex-shrink: 0;
        }

        .komuni-icon-wrap.radio     { background: #fffbeb; border: 1px solid #fde68a; }
        .komuni-icon-wrap.telepon   { background: #f0fdf4; border: 1px solid #bbf7d0; }
        .komuni-icon-wrap.internet  { background: #eff6ff; border: 1px solid #bfdbfe; }
        .komuni-icon-wrap.satelit   { background: #f5f3ff; border: 1px solid #ddd6fe; }
        .komuni-icon-wrap.handy     { background: #fff7ed; border: 1px solid #fed7aa; }
        .komuni-icon-wrap.default   { background: #f1f5f9; border: 1px solid #e2e8f0; }

        .komuni-jenis {
            font-size: 13px; font-weight: 700;
            color: #2563eb;
            line-height: 1.2;
        }

        .komuni-instansi {
            font-size: 10px; color: var(--text-mid);
            margin-top: 2px;
        }

        .komuni-status {
            margin-left: auto;
            flex-shrink: 0;
        }

        .status-pill {
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 9px; font-weight: 700;
            font-family: 'JetBrains Mono', monospace;
        }

        .status-pill.aktif {
            background: #f0fdf4;
            color: #16a34a;
            border: 1px solid #bbf7d0;
        }

        .status-pill.nonaktif {
            background: #f1f5f9;
            color: #64748b;
            border: 1px solid #e2e8f0;
        }

        /* ── DETAIL ROWS ── */
        .komuni-body { padding: 12px 14px; }

        .detail-row {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 6px 0;
            border-bottom: 1px solid var(--border);
        }

        .detail-row:last-child { border-bottom: none; }

        .detail-icon {
            font-size: 13px;
            flex-shrink: 0;
            width: 18px;
            text-align: center;
        }

        .detail-label {
            font-size: 9px; font-weight: 700;
            color: var(--text-lo);
            text-transform: uppercase;
            letter-spacing: .8px;
            min-width: 72px;
        }

        .detail-val {
            font-size: 11px;
            color: var(--text-hi);
            font-family: 'JetBrains Mono', monospace;
            word-break: break-all;
        }

        .detail-val.keterangan {
            font-family: 'Space Grotesk', sans-serif;
            color: var(--text-mid);
            line-height: 1.5;
        }

        /* ── CARD FOOTER ── */
        .komuni-footer {
            border-top: 1px solid var(--border);
            padding: 8px 14px;
            display: flex;
            gap: 6px;
            justify-content: flex-end;
        }

        .btn-sm {
            font-size: 10px;
            padding: 4px 10px;
            border-radius: 5px;
            border: 1px solid var(--border);
            color: #2563eb;
            background: var(--bg-card);
            cursor: pointer;
            text-decoration: none;
            font-family: 'Space Grotesk', sans-serif;
            transition: border-color .2s;
        }
        .btn-sm:hover { border-color: var(--border-hi); }
        .btn-sm.danger { color: #dc2626; border-color: #fecaca; background: #fef2f2; }
        .btn-sm.danger:hover { border-color: #dc2626; }

        /* ── EMPTY ── */
        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: var(--text-lo);
        }
        .empty-state .icon { font-size: 40px; margin-bottom: 12px; }
        .empty-state p { font-size: 13px; margin-bottom: 16px; }

        /* ── SIGNAL PULSE (dekorasi aktif) ── */
        @keyframes signal-pulse {
            0%, 100% { box-shadow: 0 0 0 0 rgba(34,197,94,.4); }
            60%       { box-shadow: 0 0 0 6px rgba(34,197,94,0); }
        }

        .dot-aktif {
            width: 8px; height: 8px;
            background: #22c55e;
            border-radius: 50%;
            display: inline-block;
            margin-right: 4px;
            animation: signal-pulse 2s infinite;
            vertical-align: middle;
        }

        /* ── SCROLLBAR ── */
        ::-webkit-scrollbar { width: 4px; }
        ::-webkit-scrollbar-track { background: var(--bg-deep); }
        ::-webkit-scrollbar-thumb { background: #1a3554; border-radius: 10px; }

        @media (max-width: 640px) {
            .page-body { padding: 12px 14px; }
            .komuni-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>

    {{-- ════ TOPBAR ════ --}}
    <div class="topbar">
        <div class="topbar-left">
            <div class="logo-shield">📡</div>
            <div>
                <div class="dash-title">Jaringan Komunikasi</div>
                <div class="dash-subtitle">
                    {{ $ancaman->bencana->nama_bencana ?? '-' }} · {{ $ancaman->nama_ancaman }}
                </div>
            </div>
        </div>
        <div style="display:flex;align-items:center;gap:8px">
            <a href="{{ route('dashboard.tsunami', $ancaman_id) }}" class="btn-back">← Dashboard</a>
            <a href="{{ url()->previous() }}" class="btn-back">↩ Kembali</a>
        </div>
    </div>

    {{-- ════ BODY ════ --}}
    <div class="page-body">

        {{-- ── HERO ── --}}
        <div class="hero">
            <div class="hero-label">Rencana Kontingensi</div>
            <div class="hero-title">Detail Jaringan Komunikasi</div>
            <div class="hero-sub">
                {{ $ancaman->bencana->nama_bencana ?? '-' }} — {{ $ancaman->nama_ancaman }}
            </div>
            <div class="hero-stats">
                <div class="hero-stat">
                    <div class="hero-stat-num">{{ $jaringanList->count() }}</div>
                    <div class="hero-stat-label">Total Jaringan</div>
                </div>
                <div class="hero-stat">
                    <div class="hero-stat-num green">
                        {{ $jaringanList->where('status','aktif')->count() }}
                    </div>
                    <div class="hero-stat-label">Aktif</div>
                </div>
                <div class="hero-stat">
                    <div class="hero-stat-num gray">
                        {{ $jaringanList->where('status','nonaktif')->count() }}
                    </div>
                    <div class="hero-stat-label">Non-Aktif</div>
                </div>
                <div class="hero-stat">
                    <div class="hero-stat-num">
                        {{ $jaringanList->unique('jenis_komunikasi')->count() }}
                    </div>
                    <div class="hero-stat-label">Jenis Komunikasi</div>
                </div>
            </div>
        </div>

        {{-- ── FILTER ── --}}
        @if($jaringanList->count() > 0)
        <div class="filter-bar">
            <button class="filter-btn active" onclick="filterKomuni(this, 'semua')">Semua ({{ $jaringanList->count() }})</button>
            <button class="filter-btn" onclick="filterKomuni(this, 'aktif')">
                <span class="dot-aktif"></span>Aktif ({{ $jaringanList->where('status','aktif')->count() }})
            </button>
            <button class="filter-btn" onclick="filterKomuni(this, 'nonaktif')">
                Non-Aktif ({{ $jaringanList->where('status','nonaktif')->count() }})
            </button>
        </div>
        @endif

        {{-- ── GRID CARDS ── --}}
        @if($jaringanList->count() > 0)

            @php
                $jenis_icon = [
                    'radio'     => ['🔊', 'radio'],
                    'ht'        => ['📻', 'radio'],
                    'handy'     => ['📟', 'handy'],
                    'telepon'   => ['📞', 'telepon'],
                    'hp'        => ['📱', 'telepon'],
                    'internet'  => ['🌐', 'internet'],
                    'satelit'   => ['🛰',  'satelit'],
                    'fax'       => ['📠', 'handy'],
                ];
            @endphp

            <div class="komuni-grid" id="komunikasiGrid">
                @foreach($jaringanList as $jk)

                @php
                    $jenis_lower = strtolower($jk->jenis_komunikasi);
                    $icon_data   = ['📡', 'default'];
                    foreach ($jenis_icon as $key => [$ico, $cls]) {
                        if (str_contains($jenis_lower, $key)) {
                            $icon_data = [$ico, $cls];
                            break;
                        }
                    }
                    [$ico, $cls] = $icon_data;
                    $isAktif = ($jk->status ?? 'aktif') === 'aktif';
                @endphp

                <div class="komuni-card"
                     data-status="{{ $jk->status ?? 'aktif' }}">

                    {{-- Header --}}
                    <div class="komuni-card-header">
                        <div class="komuni-icon-wrap {{ $cls }}">{{ $ico }}</div>
                        <div style="flex:1;min-width:0">
                            <div class="komuni-jenis">{{ $jk->jenis_komunikasi }}</div>
                            <div class="komuni-instansi">🏢 {{ $jk->nama_instansi }}</div>
                        </div>
                        <div class="komuni-status">
                            <span class="status-pill {{ $isAktif ? 'aktif' : 'nonaktif' }}">
                                @if($isAktif)<span class="dot-aktif"></span>@endif
                                {{ $isAktif ? 'AKTIF' : 'NON-AKTIF' }}
                            </span>
                        </div>
                    </div>

                    {{-- Body --}}
                    <div class="komuni-body">

                        @if($jk->frekuensi)
                        <div class="detail-row">
                            <span class="detail-icon">📶</span>
                            <span class="detail-label">Frekuensi</span>
                            <span class="detail-val">{{ $jk->frekuensi }}</span>
                        </div>
                        @endif

                        @if($jk->kontak)
                        <div class="detail-row">
                            <span class="detail-icon">☎</span>
                            <span class="detail-label">Kontak</span>
                            <span class="detail-val">{{ $jk->kontak }}</span>
                        </div>
                        @endif

                        @if($jk->keterangan)
                        <div class="detail-row">
                            <span class="detail-icon">📝</span>
                            <span class="detail-label">Keterangan</span>
                            <span class="detail-val keterangan">{{ $jk->keterangan }}</span>
                        </div>
                        @endif

                        @if(!$jk->frekuensi && !$jk->kontak && !$jk->keterangan)
                        <div style="font-size:10px;color:var(--text-lo);font-style:italic;padding:4px 0">
                            Belum ada detail tambahan.
                        </div>
                        @endif

                    </div>
                </div>
                @endforeach
            </div>

        @else

            <div class="empty-state">
                <div class="icon">📡</div>
                <p>Belum ada data jaringan komunikasi untuk ancaman ini.</p>
                <a href="{{ route('jaringan_komunikasi.create') }}"
                   style="display:inline-block;
                          background:linear-gradient(135deg,#1d4ed8,#1e40af);
                          border:1px solid #2563eb;color:#bfdbfe;
                          padding:8px 18px;border-radius:8px;
                          text-decoration:none;font-size:12px">
                    ＋ Tambah Jaringan Pertama
                </a>
            </div>

        @endif

    </div>

    <script>
        function filterKomuni(btn, status) {
            // update tombol aktif
            document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
            btn.classList.add('active');

            // filter card
            document.querySelectorAll('.komuni-card').forEach(card => {
                if (status === 'semua') {
                    card.style.display = '';
                } else {
                    card.style.display = card.dataset.status === status ? '' : 'none';
                }
            });
        }
    </script>

</body>
</html>