<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struktur Komando — {{ $ancaman->bencana->nama_bencana ?? 'Bencana' }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&family=JetBrains+Mono:wght@400;600&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --bg:        #f0f9ff;
            --bg2:       #ffffff;
            --bg3:       #f8fafc;
            --bg4:       #f1f5f9;
            --border:    #bfdbfe;
            --border-hi: #2563eb;
            --text-1:    #0f172a;
            --text-2:    #475569;
            --text-3:    #94a3b8;
            --accent:    #2563eb;
            --accent-lo: #eff6ff;
            --accent-md: #dbeafe;
        }

        html, body { height: 100%; }
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: var(--bg);
            color: var(--text-1);
            font-size: 13px;
            min-height: 100vh;
        }

        /* ══ TOPBAR ══ */
        .topbar {
            height: 52px;
            background: var(--bg2);
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 20px;
            position: sticky;
            top: 0;
            z-index: 100;
            gap: 12px;
        }
        .topbar-left { display: flex; align-items: center; gap: 12px; }
        .logo {
            width: 34px; height: 34px;
            background: var(--accent-lo);
            border: 1px solid var(--border-hi);
            border-radius: 9px;
            display: flex; align-items: center; justify-content: center;
            font-size: 17px; flex-shrink: 0;
        }
        .top-title { font-size: 13px; font-weight: 600; color: var(--text-1); }
        .top-sub   { font-size: 10px; color: var(--text-3); margin-top: 1px; }
        .topbar-actions { display: flex; gap: 6px; }
        .btn {
            background: var(--bg3);
            border: 1px solid var(--border);
            color: var(--text-2);
            padding: 5px 12px;
            border-radius: 7px;
            font-size: 11px;
            font-family: 'Plus Jakarta Sans', sans-serif;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            transition: border-color .15s, background .15s;
        }
        .btn:hover { border-color: var(--border-hi); background: var(--bg4); color: var(--text-1); }

        /* ══ PAGE BODY ══ */
        .page { padding: 20px 22px; max-width: 1240px; margin: 0 auto; }

        /* ══ HERO ══ */
        .hero {
            background: var(--bg2);
            border: 1px solid var(--border);
            border-radius: 14px;
            padding: 20px 24px;
            margin-bottom: 16px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            flex-wrap: wrap;
        }
        .hero-eyebrow {
            font-size: 10px; font-weight: 600; color: var(--text-3);
            text-transform: uppercase; letter-spacing: 1.2px; margin-bottom: 5px;
        }
        .hero-title { font-size: 20px; font-weight: 700; color: var(--text-1); margin-bottom: 3px; }
        .hero-sub   { font-size: 12px; color: var(--text-2); }
        .hero-stats { display: flex; gap: 10px; flex-shrink: 0; }
        .stat {
            background: var(--bg4);
            border: 1px solid var(--border);
            border-radius: 10px;
            padding: 10px 18px;
            text-align: center;
            min-width: 80px;
        }
        .stat-num {
            font-size: 22px; font-weight: 700;
            color: var(--accent);
            font-family: 'JetBrains Mono', monospace;
            line-height: 1;
        }
        .stat-lbl { font-size: 10px; color: var(--text-3); margin-top: 4px; }

        /* ══ MAIN LAYOUT ══ */
        .layout {
            display: grid;
            grid-template-columns: 290px 1fr;
            gap: 14px;
            align-items: start;
        }

        /* ══ PANEL ══ */
        .panel {
            background: var(--bg2);
            border: 1px solid var(--border);
            border-radius: 13px;
            overflow: hidden;
        }
        .panel-hdr {
            background: var(--bg4);
            border-bottom: 1px solid var(--border);
            padding: 10px 14px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .panel-hdr-title {
            font-size: 11px; font-weight: 600;
            color: var(--text-2);
            text-transform: uppercase; letter-spacing: .7px;
        }
        .panel-badge {
            font-size: 10px;
            font-family: 'JetBrains Mono', monospace;
            background: var(--bg3);
            border: 1px solid var(--border);
            border-radius: 20px;
            padding: 2px 9px;
            color: var(--text-3);
        }
        .panel-body { padding: 12px; }

        /* ══ ORG TREE ══ */
        .tree { display: flex; flex-direction: column; align-items: center; }
        .tree-root {
            background: var(--accent-lo);
            border: 1.5px solid var(--accent);
            border-radius: 10px;
            padding: 10px 20px;
            text-align: center;
            min-width: 210px;
            color: var(--text-1);
            font-weight: 700;
            font-size: 13px;
        }
        .tree-root-sub { font-size: 10px; color: var(--text-2); font-weight: 400; margin-top: 3px; }
        .tree-vline { width: 1.5px; height: 14px; background: var(--border-hi); flex-shrink: 0; }
        .tree-branch { width: 100%; display: flex; flex-direction: column; gap: 3px; }

        .tree-node {
            display: flex;
            align-items: center;
            gap: 7px;
            padding: 8px 10px;
            border-radius: 8px;
            border: 1px solid transparent;
            border-left: 2px solid var(--accent);
            background: var(--bg4);
            cursor: pointer;
            transition: border-color .15s, background .15s;
        }
        .tree-node:hover { background: var(--bg3); border-color: var(--border-hi); border-left-color: var(--accent); }
        .tree-node.active { background: var(--accent-lo); border-color: var(--border-hi); border-left-color: #60a5fa; }

        .node-num {
            font-size: 10px;
            font-family: 'JetBrains Mono', monospace;
            color: var(--text-3);
            background: var(--bg3);
            border: 1px solid var(--border);
            border-radius: 4px;
            padding: 1px 5px;
            flex-shrink: 0;
            min-width: 30px;
            text-align: center;
        }
        .tree-node.active .node-num { background: var(--bg4); color: var(--accent); }
        .node-info { flex: 1; min-width: 0; }
        .node-name {
            font-size: 11px; font-weight: 600; color: var(--text-1);
            white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
        }
        .node-count { font-size: 10px; color: var(--text-2); margin-top: 1px; }
        .node-arrow { font-size: 11px; color: var(--text-3); flex-shrink: 0; }

        /* ══ DETAIL CARDS ══ */
        .detail-cards { display: flex; flex-direction: column; gap: 8px; }
        .detail-card {
            background: var(--bg4);
            border: 1px solid var(--border);
            border-radius: 11px;
            overflow: hidden;
            scroll-margin-top: 62px;
            transition: border-color .2s;
        }
        .detail-card.highlighted {
            border-color: var(--border-hi);
            box-shadow: 0 0 0 1px rgba(59,130,246,.15);
        }
        .card-hdr {
            background: var(--bg3);
            border-bottom: 1px solid var(--border);
            padding: 10px 14px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
        }
        .card-hdr-left { display: flex; align-items: center; gap: 10px; }
        .card-icon {
            width: 36px; height: 36px;
            background: var(--accent-lo);
            border: 1px solid var(--border-hi);
            border-radius: 8px;
            display: flex; align-items: center; justify-content: center;
            font-size: 15px; flex-shrink: 0;
        }
        .card-title  { font-size: 13px; font-weight: 700; color: var(--text-1); }
        .card-count  { font-size: 11px; color: var(--text-2); margin-top: 2px; }
        .card-idx {
            font-size: 10px;
            font-family: 'JetBrains Mono', monospace;
            background: var(--bg2);
            border: 1px solid var(--border);
            border-radius: 4px;
            padding: 2px 8px;
            color: var(--text-3);
            flex-shrink: 0;
        }
        .card-body { padding: 11px 14px; }

        /* ── Tugas list ── */
        .tugas-lbl {
            font-size: 10px; font-weight: 600; color: var(--text-3);
            text-transform: uppercase; letter-spacing: .9px; margin-bottom: 8px;
        }
        .tugas-list { display: flex; flex-direction: column; gap: 6px; }
        .tugas-item {
            background: var(--bg2);
            border: 1px solid var(--border);
            border-left: 2px solid var(--accent);
            border-radius: 7px;
            padding: 8px 12px;
        }
        .tugas-judul { font-size: 12px; font-weight: 600; color: var(--text-1); }
        .tugas-desc  { font-size: 11px; color: var(--text-2); margin-top: 4px; line-height: 1.6; }
        .tugas-empty { font-size: 12px; color: var(--text-3); font-style: italic; }

        /* ══ EMPTY STATE ══ */
        .empty-state { text-align: center; padding: 40px 20px; color: var(--text-3); }
        .empty-state .icon { font-size: 36px; margin-bottom: 10px; }
        .empty-state p { font-size: 12px; margin-bottom: 14px; }
        .btn-add {
            background: linear-gradient(135deg, #1d4ed8, #1e40af);
            border: 1px solid #3b82f6;
            color: #bfdbfe;
            padding: 8px 18px;
            border-radius: 8px;
            text-decoration: none;
            font-size: 12px;
            display: inline-block;
        }

        ::-webkit-scrollbar { width: 4px; }
        ::-webkit-scrollbar-track { background: var(--bg); }
        ::-webkit-scrollbar-thumb { background: var(--border); border-radius: 10px; }

        @media (max-width: 960px) { .layout { grid-template-columns: 1fr; } }
        @media (max-width: 600px) {
            .hero { flex-direction: column; align-items: flex-start; }
            .hero-stats { flex-wrap: wrap; }
            .page { padding: 12px; }
        }
    </style>
</head>
<body>

    {{-- ════ TOPBAR ════ --}}
    <div class="topbar">
        <div class="topbar-left">
            <div class="logo">🏛</div>
            <div>
                <div class="top-title">Struktur Komando Tanggap Darurat</div>
                <div class="top-sub">
                    {{ $ancaman->bencana->nama_bencana ?? '-' }} · {{ $ancaman->nama_ancaman }}
                </div>
            </div>
        </div>
        <div class="topbar-actions">
            <a href="{{ route('dashboard.tsunami', $ancaman->id) }}" class="btn">← Dashboard</a>
            <a href="{{ url()->previous() }}" class="btn">↩ Kembali</a>
        </div>
    </div>

    <div class="page">

        {{-- ── HERO ── --}}
        <div class="hero">
            <div>
                <div class="hero-eyebrow">📋 Rencana Kontingensi</div>
                <div class="hero-title">Struktur Komando Lengkap</div>
                <div class="hero-sub">
                    {{ $ancaman->bencana->nama_bencana ?? '-' }} — {{ $ancaman->nama_ancaman }}
                </div>
            </div>
            <div class="hero-stats">
                <div class="stat">
                    <div class="stat-num">{{ $strukturKomandos->count() }}</div>
                    <div class="stat-lbl">Total Bidang</div>
                </div>
                <div class="stat">
                    <div class="stat-num">
                        {{ $strukturKomandos->sum(fn($sk) => $sk->tugasFungsi->count()) }}
                    </div>
                    <div class="stat-lbl">Total Tugas</div>
                </div>
            </div>
        </div>

        {{-- ── MAIN LAYOUT ── --}}
       

            {{-- ── DETAIL CARDS (kanan) ── --}}
            <div class="panel">
                <div class="panel-hdr">
                    <span class="panel-hdr-title">📄 Detail Setiap Bidang</span>
                    <span class="panel-badge">urut: terlama ↑ terbaru ↓</span>
                </div>
                <div class="panel-body">

                    @if($strukturKomandos->count() > 0)

                    @php
                        $icons = ['🚨','📡','💰','📋','🏛','📻','📓','🛡','⚡','🚁'];
                    @endphp

                    <div class="detail-cards">
                        @foreach($strukturKomandos as $i => $sk)
                        <div class="detail-card" id="card-{{ $sk->id }}">

                            <div class="card-hdr">
                                <div class="card-hdr-left">
                                    <div class="card-icon">{{ $icons[$i % count($icons)] }}</div>
                                    <div>
                                        <div class="card-title">{{ $sk->nama_bidang }}</div>
                                        <div class="card-count">
                                            {{ $sk->tugasFungsi->count() }} Tugas & Fungsi
                                        </div>
                                    </div>
                                </div>
                                <span class="card-idx">#{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</span>
                            </div>

                            <div class="card-body">
                                <div class="tugas-lbl">Tugas &amp; Fungsi</div>

                                @if($sk->tugasFungsi->count() > 0)
                                <div class="tugas-list">
                                    @foreach($sk->tugasFungsi as $tf)
                                    <div class="tugas-item">
                                        <div class="tugas-judul">{{ $tf->judul }}</div>
                                        @if($tf->deskripsi)
                                        <div class="tugas-desc">{{ $tf->deskripsi }}</div>
                                        @endif
                                    </div>
                                    @endforeach
                                </div>
                                @else
                                <div class="tugas-empty">Belum ada tugas & fungsi untuk bidang ini.</div>
                                @endif
                            </div>

                        </div>
                        @endforeach
                    </div>

                    @else
                    <div class="empty-state">
                        <div class="icon">🏛</div>
                        <p>Belum ada data struktur komando untuk ancaman ini.</p>
                        <a href="{{ route('struktur-komando.create') }}" class="btn-add">
                            ＋ Tambah Bidang Pertama
                        </a>
                    </div>
                    @endif

                </div>
            </div>

        </div>
    </div>

    <script>
        function activateNode(id) {
            document.querySelectorAll('.tree-node').forEach(n => n.classList.remove('active'));
            document.querySelectorAll('.detail-card').forEach(c => c.classList.remove('highlighted'));

            const node = document.getElementById('node-' + id);
            const card = document.getElementById('card-' + id);
            if (node) node.classList.add('active');
            if (card) {
                card.classList.add('highlighted');
                card.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
            }
        }

        document.addEventListener('DOMContentLoaded', function () {
            const firstNode = document.querySelector('.tree-node');
            if (firstNode) {
                const id = firstNode.id.replace('node-', '');
                activateNode(parseInt(id));
            }
        });
    </script>

</body>
</html>