{{-- resources/views/operasi_tanggap_darurat/show_single.blade.php --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Fase Operasi — {{ $operasi->nama_fase }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@300;400;500;600;700&family=JetBrains+Mono:wght@400;600&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --bg-deep:   #f0f9ff;
            --bg-panel:  #ffffff;
            --bg-card:   #f8fafc;
            --bg-item:   #f1f5f9;
            --border:    #bfdbfe;
            --border-hi: #2563eb;
            --text-hi:   #0f172a;
            --text-mid:  #334155;
            --text-lo:   #64748b;
        }

        html, body { min-height: 100%; }

        body {
            font-family: 'Space Grotesk', sans-serif;
            background: var(--bg-deep);
            color: var(--text-hi);
            font-size: 12px;
        }

        /* ══ TOPBAR ══ */
        .topbar {
            background: linear-gradient(90deg, #ffffff, #f0f9ff);
            border-bottom: 1px solid var(--border);
            height: 52px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 20px;
            position: sticky;
            top: 0;
            z-index: 100;
            box-shadow: 0 2px 16px rgba(37,99,235,.07);
        }

        .topbar-left { display: flex; align-items: center; gap: 12px; }

        .logo-shield {
            width: 36px; height: 36px;
            background: linear-gradient(135deg, #2563eb, #f97316);
            border-radius: 8px;
            display: flex; align-items: center; justify-content: center;
            font-size: 17px;
            flex-shrink: 0;
        }

        .dash-title    { font-size: 13px; font-weight: 700; color: var(--text-hi); }
        .dash-subtitle { font-size: 10px; color: var(--text-lo); margin-top: 1px; }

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
            font-family: 'Space Grotesk', sans-serif;
            transition: border-color .2s, background .2s;
            white-space: nowrap;
        }
        .btn-back:hover { border-color: var(--border-hi); background: #eff6ff; }

        /* ══ PAGE BODY ══ */
        .page-body {
            padding: 24px;
            max-width: 860px;
            margin: 0 auto;
            display: flex;
            flex-direction: column;
            gap: 18px;
        }

        /* ══ BREADCRUMB ══ */
        .breadcrumb {
            display: flex;
            align-items: center;
            gap: 6px;
            font-size: 11px;
            color: var(--text-lo);
            flex-wrap: wrap;
        }
        .breadcrumb a { color: #2563eb; text-decoration: none; }
        .breadcrumb a:hover { text-decoration: underline; }
        .breadcrumb-sep { color: var(--border); }

        /* ══ HERO ══ */
        .hero {
            background: linear-gradient(135deg, #eff6ff 0%, #fff7ed 60%, #ffffff 100%);
            border: 1px solid var(--border);
            border-radius: 14px;
            padding: 28px 32px;
            position: relative;
            overflow: hidden;
        }
        .hero::before {
            content: '📋';
            position: absolute;
            right: 28px; top: 50%;
            transform: translateY(-50%);
            font-size: 90px;
            opacity: .04;
            pointer-events: none;
        }
        .hero-eyebrow {
            font-size: 9px; font-weight: 700;
            color: var(--text-lo);
            text-transform: uppercase; letter-spacing: 1.6px;
            margin-bottom: 8px;
            display: flex; align-items: center; gap: 6px;
        }
        .hero-id-pill {
            background: #eff6ff; color: #2563eb;
            border: 1px solid #bfdbfe; border-radius: 20px;
            padding: 2px 10px;
            font-family: 'JetBrains Mono', monospace;
            font-size: 9px; font-weight: 700;
        }
        .hero-title {
            font-size: 26px; font-weight: 700;
            color: #1e40af; margin-bottom: 6px; line-height: 1.25;
        }
        .hero-sub { font-size: 12px; color: var(--text-lo); margin-bottom: 18px; }
        .hero-meta-row { display: flex; gap: 10px; flex-wrap: wrap; }
        .meta-pill {
            display: inline-flex; align-items: center; gap: 5px;
            padding: 5px 12px; border-radius: 20px;
            font-size: 10px; font-weight: 600; border: 1px solid;
        }
        .meta-pill.blue   { background: #eff6ff; color: #1e40af; border-color: #bfdbfe; }
        .meta-pill.orange { background: #fff7ed; color: #c2410c; border-color: #fed7aa; }
        .meta-pill.green  { background: #f0fdf4; color: #15803d; border-color: #bbf7d0; }
        .meta-pill.gray   { background: #f1f5f9; color: #475569; border-color: #e2e8f0; }

        /* ══ PANEL ══ */
        .panel {
            background: var(--bg-panel);
            border: 1px solid var(--border);
            border-radius: 12px;
            overflow: hidden;
        }
        .panel-header {
            background: var(--bg-item);
            border-bottom: 1px solid var(--border);
            padding: 11px 18px;
            display: flex; align-items: center; justify-content: space-between;
        }
        .panel-title {
            font-size: 10px; font-weight: 700;
            color: #2563eb;
            text-transform: uppercase; letter-spacing: .9px;
            display: flex; align-items: center; gap: 6px;
        }
        .panel-tag {
            font-size: 9px; color: var(--text-lo);
            font-family: 'JetBrains Mono', monospace;
        }
        .panel-body { padding: 18px 20px; }

        /* ══ TINDAKAN ══ */
        .tindakan-text {
            font-size: 13px; color: var(--text-mid);
            line-height: 1.85; white-space: pre-line;
        }
        .tindakan-text-empty {
            font-size: 12px; color: var(--text-lo);
            font-style: italic; padding: 20px 0; text-align: center;
        }

        /* ══ STEP LIST ══ */
        .step-list { display: flex; flex-direction: column; gap: 10px; margin-top: 4px; }
        .step-item {
            display: flex; align-items: flex-start; gap: 12px;
            padding: 12px 14px;
            background: var(--bg-item); border: 1px solid var(--border); border-radius: 9px;
            transition: border-color .2s, background .2s;
        }
        .step-item:hover { border-color: #93c5fd; background: #f8fbff; }
        .step-num {
            width: 26px; height: 26px; border-radius: 6px;
            background: #eff6ff; border: 1px solid #bfdbfe;
            display: flex; align-items: center; justify-content: center;
            font-size: 10px; font-weight: 700; color: #1e40af;
            font-family: 'JetBrains Mono', monospace; flex-shrink: 0;
        }
        .step-text { font-size: 12px; color: var(--text-mid); line-height: 1.7; padding-top: 3px; }

        /* ══ FILE PREVIEW ══ */
        .file-preview-wrap {
            border: 1px solid var(--border);
            border-radius: 10px;
            overflow: hidden;
            margin-bottom: 14px;
        }

        /* Gambar */
        .file-preview-wrap img {
            width: 100%; max-height: 420px;
            object-fit: contain;
            display: block;
            background: var(--bg-item);
        }

        /* PDF embed */
        .file-preview-wrap iframe {
            width: 100%; height: 520px;
            border: none; display: block;
        }

        /* Word/Excel/PPT — download card */
        .file-doc-card {
            display: flex; align-items: center; gap: 16px;
            padding: 20px 24px;
            background: var(--bg-item);
        }
        .file-doc-icon {
            width: 52px; height: 52px; border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            font-size: 26px; flex-shrink: 0; border: 1px solid var(--border);
        }
        .file-doc-icon.word  { background: #eff6ff; }
        .file-doc-icon.excel { background: #f0fdf4; }
        .file-doc-icon.ppt   { background: #fff7ed; }
        .file-doc-info { flex: 1; min-width: 0; }
        .file-doc-name {
            font-size: 13px; font-weight: 600; color: var(--text-hi);
            margin-bottom: 3px;
            white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
        }
        .file-doc-note {
            font-size: 10px; color: var(--text-lo); line-height: 1.5;
        }

        /* Tombol aksi file */
        .file-actions { display: flex; gap: 8px; flex-wrap: wrap; }
        .btn-file {
            display: inline-flex; align-items: center; gap: 6px;
            padding: 8px 16px; border-radius: 7px;
            font-size: 11px; font-weight: 600;
            font-family: 'Space Grotesk', sans-serif;
            text-decoration: none; cursor: pointer;
            border: 1px solid; transition: opacity .2s, transform .15s;
        }
        .btn-file:hover { opacity: .85; transform: translateY(-1px); }
        .btn-file.primary {
            background: #1e40af; color: #fff; border-color: #1e40af;
        }
        .btn-file.secondary {
            background: #eff6ff; color: #1e40af; border-color: #bfdbfe;
        }

        /* Spinner loading untuk mammoth */
        .file-loading {
            padding: 40px 20px; text-align: center; color: var(--text-lo);
            font-size: 12px;
        }
        .spinner {
            width: 28px; height: 28px;
            border: 3px solid #bfdbfe;
            border-top-color: #2563eb;
            border-radius: 50%;
            animation: spin .7s linear infinite;
            margin: 0 auto 10px;
        }
        @keyframes spin { to { transform: rotate(360deg); } }

        /* Konten hasil render docx */
        #docx-output {
            padding: 16px 20px;
            font-size: 13px; color: var(--text-mid); line-height: 1.8;
        }
        #docx-output h1,#docx-output h2,#docx-output h3 {
            color: #1e40af; margin: 12px 0 6px; font-weight: 700;
        }
        #docx-output p { margin-bottom: 8px; }
        #docx-output table {
            width: 100%; border-collapse: collapse; margin: 10px 0;
        }
        #docx-output td, #docx-output th {
            border: 1px solid #bfdbfe; padding: 6px 10px; font-size: 12px;
        }
        #docx-output th { background: #eff6ff; color: #1e40af; font-weight: 700; }

        /* ══ INFO GRID ══ */
        .info-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }
        @media (max-width: 560px) { .info-grid { grid-template-columns: 1fr; } }
        .info-item {
            background: var(--bg-item); border: 1px solid var(--border);
            border-radius: 9px; padding: 12px 14px;
        }
        .info-label {
            font-size: 9px; font-weight: 700; color: var(--text-lo);
            text-transform: uppercase; letter-spacing: 1px; margin-bottom: 4px;
        }
        .info-value { font-size: 13px; font-weight: 600; color: var(--text-hi); }
        .info-value.mono {
            font-family: 'JetBrains Mono', monospace; font-size: 12px; color: #1e40af;
        }

        /* ══ NAV FASE ══ */
        .nav-fase { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }
        .nav-fase-card {
            background: var(--bg-panel); border: 1px solid var(--border);
            border-radius: 10px; padding: 12px 16px;
            text-decoration: none; color: var(--text-hi);
            display: flex; align-items: center; gap: 10px;
            transition: border-color .2s, background .2s, transform .15s;
        }
        .nav-fase-card:hover { border-color: #2563eb; background: #eff6ff; transform: translateY(-1px); }
        .nav-fase-card.disabled { opacity: .4; pointer-events: none; }
        .nav-arrow { font-size: 18px; flex-shrink: 0; color: #2563eb; }
        .nav-dir { font-size: 9px; color: var(--text-lo); text-transform: uppercase; letter-spacing: 1px; margin-bottom: 2px; }
        .nav-nama { font-size: 11px; font-weight: 600; color: #1e40af; line-height: 1.4; }

        /* ══ TOMBOL SEMUA FASE ══ */
        .btn-all-fase {
            display: flex; align-items: center; justify-content: center; gap: 6px;
            width: 100%; padding: 11px;
            background: linear-gradient(135deg, #1d4ed8, #1e40af);
            border: none; border-radius: 9px;
            color: #bfdbfe; font-size: 12px; font-weight: 600;
            font-family: 'Space Grotesk', sans-serif;
            text-decoration: none; cursor: pointer;
            transition: opacity .2s, transform .15s;
        }
        .btn-all-fase:hover { opacity: .9; transform: translateY(-1px); }

        ::-webkit-scrollbar { width: 4px; }
        ::-webkit-scrollbar-track { background: var(--bg-deep); }
        ::-webkit-scrollbar-thumb { background: #bfdbfe; border-radius: 10px; }

        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(12px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        .fade-up { animation: fadeUp .35s ease both; }
        .fade-up:nth-child(2) { animation-delay: .06s; }
        .fade-up:nth-child(3) { animation-delay: .12s; }
        .fade-up:nth-child(4) { animation-delay: .18s; }
        .fade-up:nth-child(5) { animation-delay: .24s; }
        .fade-up:nth-child(6) { animation-delay: .30s; }
    </style>
</head>
<body>

{{-- ════════ TOPBAR ════════ --}}
<div class="topbar">
    <div class="topbar-left">
        <div class="logo-shield">📋</div>
        <div>
            <div class="dash-title">Detail Fase Operasi</div>
            <div class="dash-subtitle">
                {{ $ancaman->bencana->nama_bencana ?? '-' }} · {{ $ancaman->nama_ancaman }}
            </div>
        </div>
    </div>
    <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap">
        <a href="{{ route('operasi.show', $ancaman_id) }}" class="btn-back">← Semua Fase</a>
        <a href="{{ route('dashboard.tsunami', $ancaman_id) }}" class="btn-back">🏠 Dashboard</a>
    </div>
</div>

{{-- ════════ PAGE BODY ════════ --}}
<div class="page-body">

    {{-- ── BREADCRUMB ── --}}
    <div class="breadcrumb fade-up">
        <a href="{{ route('dashboard.tsunami', $ancaman_id) }}">Dashboard</a>
        <span class="breadcrumb-sep">›</span>
        <a href="{{ route('operasi.show', $ancaman_id) }}">Operasi Tanggap Darurat</a>
        <span class="breadcrumb-sep">›</span>
        <span>{{ $operasi->nama_fase }}</span>
    </div>

    {{-- ── HERO ── --}}
    <div class="hero fade-up">
        <div class="hero-eyebrow">
            📋 Fase Operasi
            <span class="hero-id-pill">ID #{{ $operasi->id }}</span>
        </div>
        <div class="hero-title">{{ $operasi->nama_fase }}</div>
    </div>

    {{-- ── INFO GRID ── --}}
    

    {{-- ══════════════════════════════════════════ --}}
    {{-- ── PANEL FILE ─────────────────────────── --}}
    {{-- ══════════════════════════════════════════ --}}
    @if($operasi->file)
    @php
        $filePath  = asset('storage/' . $operasi->file);
        $fileName  = basename($operasi->file);
        $ext       = strtolower(pathinfo($operasi->file, PATHINFO_EXTENSION));
        $isImage   = in_array($ext, ['jpg','jpeg','png','gif','webp']);
        $isPdf     = $ext === 'pdf';
        $isWord    = in_array($ext, ['doc','docx']);
        $isExcel   = in_array($ext, ['xls','xlsx']);
        $isPpt     = in_array($ext, ['ppt','pptx']);
        $isOffice  = $isWord || $isExcel || $isPpt;
    @endphp

    <div class="panel fade-up">
        <div class="panel-header">
            <div class="panel-title">
                📎 File Lampiran
            </div>
            <span class="panel-tag">
                {{ strtoupper($ext) }} · {{ $fileName }}
            </span>
        </div>
        <div class="panel-body">

            {{-- ══ 1. GAMBAR ══ --}}
            @if($isImage)
                <div class="file-preview-wrap" style="margin-bottom:14px">
                    <img src="{{ $filePath }}" alt="{{ $fileName }}">
                </div>

            {{-- ══ 2. PDF — embed langsung, pasti tampil ══ --}}
            @elseif($isPdf)
                <div class="file-preview-wrap" style="margin-bottom:14px">
                    {{--
                        Gunakan <object> bukan <iframe> agar fallback lebih baik.
                        Browser modern (Chrome, Firefox, Edge) render PDF native.
                    --}}
                    <object data="{{ $filePath }}" type="application/pdf"
                            style="width:100%;height:560px;display:block">
                        {{-- fallback jika browser tidak support PDF embed --}}
                        <div style="padding:30px;text-align:center;color:var(--text-lo)">
                            <div style="font-size:32px;margin-bottom:8px">📄</div>
                            Browser Anda tidak mendukung preview PDF langsung.<br>
                            Gunakan tombol di bawah untuk membuka atau mengunduh.
                        </div>
                    </object>
                </div>

            {{-- ══ 3. WORD (.doc / .docx) — render pakai mammoth.js ══ --}}
            @elseif($isWord)
                {{--
                    mammoth.js mengkonversi .docx → HTML di browser secara lokal.
                    Tidak butuh koneksi internet ke Google, tidak butuh URL publik.
                    Hanya support .docx (bukan .doc lama).
                --}}
                @if($ext === 'docx')
                    <div id="docx-loading" class="file-loading">
                        <div class="spinner"></div>
                        Memuat dokumen Word...
                    </div>
                    <div class="file-preview-wrap" id="docx-wrap"
                         style="display:none;max-height:560px;overflow-y:auto;margin-bottom:14px">
                        <div id="docx-output"></div>
                    </div>
                @else
                    {{-- .doc lama tidak bisa di-render browser, tampilkan info --}}
                    <div class="file-preview-wrap" style="margin-bottom:14px">
                        <div class="file-doc-card">
                            <div class="file-doc-icon word">📄</div>
                            <div class="file-doc-info">
                                <div class="file-doc-name">{{ $fileName }}</div>
                                <div class="file-doc-note">
                                    Format <strong>.doc</strong> (Word 97-2003) tidak dapat
                                    dipreview di browser. Silakan unduh dan buka di Microsoft Word,
                                    LibreOffice, atau Google Docs.
                                </div>
                            </div>
                        </div>
                    </div>
                @endif

            {{-- ══ 4. EXCEL (.xls / .xlsx) — render pakai SheetJS + tabel HTML ══ --}}
            @elseif($isExcel)
                @if($ext === 'xlsx')
                    <div id="xlsx-loading" class="file-loading">
                        <div class="spinner"></div>
                        Memuat spreadsheet Excel...
                    </div>
                    <div class="file-preview-wrap" id="xlsx-wrap"
                         style="display:none;max-height:560px;overflow-x:auto;overflow-y:auto;margin-bottom:14px">
                        <div id="xlsx-output" style="padding:12px"></div>
                    </div>
                @else
                    <div class="file-preview-wrap" style="margin-bottom:14px">
                        <div class="file-doc-card">
                            <div class="file-doc-icon excel">📊</div>
                            <div class="file-doc-info">
                                <div class="file-doc-name">{{ $fileName }}</div>
                                <div class="file-doc-note">
                                    Format <strong>.xls</strong> (Excel 97-2003) tidak dapat
                                    dipreview di browser. Silakan unduh dan buka di Microsoft Excel
                                    atau Google Sheets.
                                </div>
                            </div>
                        </div>
                    </div>
                @endif

            {{-- ══ 5. PowerPoint (.ppt / .pptx) ══ --}}
            @elseif($isPpt)
                {{--
                    .pptx tidak bisa dirender browser secara native.
                    Tampilkan info + tombol download yang jelas.
                --}}
                <div class="file-preview-wrap" style="margin-bottom:14px">
                    <div class="file-doc-card">
                        <div class="file-doc-icon ppt">📊</div>
                        <div class="file-doc-info">
                            <div class="file-doc-name">{{ $fileName }}</div>
                            <div class="file-doc-note">
                                File PowerPoint (<strong>.{{ $ext }}</strong>) tidak dapat dipreview
                                langsung di browser karena membutuhkan koneksi ke Google Docs Viewer
                                yang tidak mendukung URL lokal/intranet.<br>
                                <strong>Silakan unduh</strong> dan buka di Microsoft PowerPoint,
                                LibreOffice Impress, atau upload ke Google Slides.
                            </div>
                        </div>
                    </div>
                </div>

            {{-- ══ 6. File lain (zip, mp4, dll) ══ --}}
            @else
                <div class="file-preview-wrap" style="margin-bottom:14px">
                    <div class="file-doc-card">
                        <div class="file-doc-icon word">📁</div>
                        <div class="file-doc-info">
                            <div class="file-doc-name">{{ $fileName }}</div>
                            <div class="file-doc-note">
                                Tipe file <strong>.{{ $ext }}</strong> tidak dapat dipreview
                                di browser. Gunakan tombol di bawah untuk mengunduh.
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            {{-- ══ TOMBOL AKSI — selalu tampil di semua tipe file ══ --}}
            <div class="file-actions">
                <a href="{{ $filePath }}" target="_blank" class="btn-file secondary">
                    👁 Buka di Tab Baru
                </a>
                <a href="{{ $filePath }}" download="{{ $fileName }}" class="btn-file primary">
                    ⬇ Download {{ strtoupper($ext) }}
                </a>
            </div>

        </div>
    </div>
    @endif
    {{-- ── END PANEL FILE ── --}}


    {{-- ── TINDAKAN ── --}}
    <div class="panel fade-up">
        <div class="panel-header">
            <div class="panel-title">📄 Tindakan & Prosedur</div>
            <span class="panel-tag">operasi_tanggap_darurats.tindakan</span>
        </div>
        <div class="panel-body">

            @if($operasi->tindakans && $operasi->tindakans->count())
                <div class="step-list">
                    @foreach($operasi->tindakans as $i => $t)
                        <div class="step-item">
                            <div class="step-num">{{ $i + 1 }}</div>
                            <div class="step-text">{{ $t->tindakan }}</div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="tindakan-text-empty">
                    <div style="font-size:28px;margin-bottom:8px">📋</div>
                    Belum ada tindakan untuk fase ini.
                </div>
            @endif

        </div>
    </div>

    {{-- ── NAVIGASI FASE (Prev / Next) ── --}}
    @php
        $prevFase = \App\Models\OperasiTanggapDaruratFase::where('ancaman_id', $ancaman_id)
                        ->where('id', '<', $operasi->id)
                        ->orderBy('id', 'desc')->first();
        $nextFase = \App\Models\OperasiTanggapDaruratFase::where('ancaman_id', $ancaman_id)
                        ->where('id', '>', $operasi->id)
                        ->orderBy('id', 'asc')->first();
    @endphp

    {{-- ── TOMBOL SEMUA FASE ── --}}
    <a href="{{ route('operasi.show', $ancaman_id) }}" class="btn-all-fase fade-up">
        📋 Lihat Semua Fase Operasi
    </a>

</div>{{-- end page-body --}}

{{-- ════════════════════════════════════════════════════════ --}}
{{-- JS: mammoth.js (render .docx) + SheetJS (render .xlsx)  --}}
{{-- ════════════════════════════════════════════════════════ --}}

@if($operasi->file)
@php
    $extJs = strtolower(pathinfo($operasi->file, PATHINFO_EXTENSION));
@endphp

{{-- ── DOCX ── --}}
@if($extJs === 'docx')
<script src="https://cdnjs.cloudflare.com/ajax/libs/mammoth/1.6.0/mammoth.browser.min.js"></script>
<script>
(async function () {
    try {
        const url      = "{{ asset('storage/' . $operasi->file) }}";
        const resp     = await fetch(url);
        const buf      = await resp.arrayBuffer();
        const result   = await mammoth.convertToHtml({ arrayBuffer: buf });

        document.getElementById('docx-output').innerHTML = result.value;
        document.getElementById('docx-loading').style.display = 'none';
        document.getElementById('docx-wrap').style.display    = 'block';
    } catch (e) {
        document.getElementById('docx-loading').innerHTML =
            '<div style="color:#dc2626;padding:20px;text-align:center">' +
            '⚠ Gagal memuat file Word. Gunakan tombol Download di bawah.</div>';
    }
})();
</script>
@endif

{{-- ── XLSX ── --}}
@if($extJs === 'xlsx')
<script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>
<script>
(async function () {
    try {
        const url  = "{{ asset('storage/' . $operasi->file) }}";
        const resp = await fetch(url);
        const buf  = await resp.arrayBuffer();
        const wb   = XLSX.read(buf, { type: 'array' });

        let html = '';
        wb.SheetNames.forEach(function(sheetName) {
            const ws  = wb.Sheets[sheetName];
            const tbl = XLSX.utils.sheet_to_html(ws, { editable: false });

            html += '<div style="font-size:10px;font-weight:700;color:#1e40af;' +
                    'text-transform:uppercase;letter-spacing:1px;' +
                    'margin:8px 0 4px;padding:4px 0;' +
                    'border-bottom:1px solid #bfdbfe">📊 ' + sheetName + '</div>';
            html += '<div style="overflow-x:auto">' + tbl + '</div>';
        });

        // Style tabel hasil SheetJS
        const style = document.createElement('style');
        style.textContent =
            '#xlsx-output table{width:100%;border-collapse:collapse;font-size:12px}' +
            '#xlsx-output td,#xlsx-output th{border:1px solid #bfdbfe;padding:5px 9px;' +
            'white-space:nowrap}' +
            '#xlsx-output tr:first-child td,#xlsx-output tr:first-child th{' +
            'background:#eff6ff;color:#1e40af;font-weight:700}' +
            '#xlsx-output tr:nth-child(even) td{background:#f8fafc}';
        document.head.appendChild(style);

        document.getElementById('xlsx-output').innerHTML = html;
        document.getElementById('xlsx-loading').style.display = 'none';
        document.getElementById('xlsx-wrap').style.display    = 'block';
    } catch (e) {
        document.getElementById('xlsx-loading').innerHTML =
            '<div style="color:#dc2626;padding:20px;text-align:center">' +
            '⚠ Gagal memuat file Excel. Gunakan tombol Download di bawah.</div>';
    }
})();
</script>
@endif

@endif {{-- end @if file --}}

</body>
</html>