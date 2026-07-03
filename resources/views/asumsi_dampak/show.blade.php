<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Detail Asumsi Dampak — {{ $item->kategori }}</title>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

<style>
*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

:root {
    --bg:      #f1f5f9;
    --surface: #ffffff;
    --border:  #e2e8f0;
    --text:    #0f172a;
    --muted:   #64748b;
    --accent:  #2563eb;
    --accent2: #1d4ed8;
    --radius:  12px;
    --font:    'Plus Jakarta Sans', sans-serif;
}

html, body {
    min-height: 100vh;
    background: var(--bg);
    color: var(--text);
    font-family: var(--font);
    font-size: 14px;
    line-height: 1.6;
}

/* ── TOPBAR ── */
.topbar {
    position: sticky;
    top: 0;
    z-index: 200;
    background: #fff;
    border-bottom: 1px solid var(--border);
    height: 56px;
    padding: 0 clamp(16px, 4vw, 48px);
    display: flex;
    align-items: center;
    justify-content: space-between;
    animation: slideDown .35s ease both;
}

@keyframes slideDown {
    from { transform: translateY(-100%); opacity: 0; }
    to   { transform: translateY(0); opacity: 1; }
}

.topbar-brand {
    display: flex;
    align-items: center;
    gap: 10px;
}

.brand-icon {
    width: 32px; height: 32px;
    background: var(--accent);
    border-radius: 8px;
    display: flex; align-items: center; justify-content: center;
    color: #fff;
    font-size: 15px;
    flex-shrink: 0;
}

.brand-name {
    font-size: 13px;
    font-weight: 700;
    color: var(--text);
    line-height: 1.2;
}

.brand-sub {
    font-size: 11px;
    color: var(--muted);
    font-weight: 400;
}

.btn-back {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 7px 16px;
    background: var(--accent);
    color: #fff;
    border: none;
    border-radius: 8px;
    font-family: var(--font);
    font-size: 13px;
    font-weight: 600;
    text-decoration: none;
    cursor: pointer;
    transition: background .2s, transform .15s;
}

.btn-back:hover { background: var(--accent2); transform: translateX(-2px); }

/* ── HERO ── */
.hero {
    background: linear-gradient(105deg, #eff6ff 0%, #f8fafc 55%, #f0fdf4 100%);
    border-bottom: 1px solid var(--border);
    padding: 20px clamp(16px, 4vw, 48px);
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 20px;
    flex-wrap: wrap;
    animation: fadeUp .4s ease .05s both;
}

@keyframes fadeUp {
    from { transform: translateY(14px); opacity: 0; }
    to   { transform: translateY(0);    opacity: 1; }
}

.hero-eyebrow {
    font-size: 10px;
    font-weight: 700;
    letter-spacing: 2px;
    text-transform: uppercase;
    color: var(--accent);
    margin-bottom: 4px;
}

.hero-title {
    font-size: clamp(16px, 2.2vw, 20px);
    font-weight: 700;
    color: var(--text);
    line-height: 1.25;
}

.hero-sub {
    font-size: 12px;
    color: var(--muted);
    margin-top: 3px;
}

.hero-badge {
    display: flex;
    align-items: center;
    gap: 8px;
    background: #fff;
    border: 1px solid var(--border);
    border-radius: 10px;
    padding: 10px 18px;
    flex-shrink: 0;
}

.hero-badge-label {
    font-size: 10px;
    font-weight: 700;
    letter-spacing: 1px;
    text-transform: uppercase;
    color: var(--muted);
    margin-top: 2px;
}

.hero-badge-val {
    font-size: 15px;
    font-weight: 700;
    color: var(--accent);
    line-height: 1.3;
    max-width: 200px;
}

/* ── WRAPPER ── */
.wrapper {
    max-width: 860px;
    margin: 0 auto;
    padding: clamp(20px, 3vw, 36px) clamp(16px, 4vw, 48px);
}

/* ── CARD ── */
.detail-card {
    background: #fff;
    border: 1px solid var(--border);
    border-radius: var(--radius);
    overflow: hidden;
    animation: fadeUp .45s ease .15s both;
    opacity: 0;
}

/* ── FOTO (gambar) ── */
.card-foto {
    width: 100%;
    max-height: 420px;
    background: #f1f5f9;
    overflow: hidden;
    position: relative;
    cursor: pointer;
}

.card-foto img {
    width: 100%;
    height: 100%;
    object-fit: contain;
    display: block;
    transition: transform .35s ease;
    max-height: 420px;
}

.card-foto:hover img { transform: scale(1.02); }

.foto-overlay {
    position: absolute;
    inset: 0;
    background: rgba(15,23,42,.0);
    display: flex;
    align-items: center;
    justify-content: center;
    transition: background .25s;
}

.card-foto:hover .foto-overlay { background: rgba(15,23,42,.3); }

.foto-overlay-icon {
    color: #fff;
    opacity: 0;
    transition: opacity .25s;
    font-size: 32px;
}

.card-foto:hover .foto-overlay-icon { opacity: 1; }

/* ── PDF PREVIEW ── */
.pdf-preview-wrap {
    width: 100%;
    background: #1e293b;
    position: relative;
}

.pdf-preview-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 10px 16px;
    background: #0f172a;
    border-bottom: 1px solid #334155;
}

.pdf-preview-title {
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 12px;
    font-weight: 600;
    color: #cbd5e1;
}

.pdf-icon-badge {
    background: #dc2626;
    color: #fff;
    font-size: 10px;
    font-weight: 700;
    padding: 2px 7px;
    border-radius: 4px;
    letter-spacing: .5px;
}

.pdf-preview-header a {
    font-size: 11px;
    color: #93c5fd;
    text-decoration: none;
    padding: 4px 10px;
    border: 1px solid #334155;
    border-radius: 6px;
    transition: background .15s;
}

.pdf-preview-header a:hover { background: #1e3a5f; }

.pdf-iframe {
    width: 100%;
    height: 520px;
    border: none;
    display: block;
}

/* ── WORD / OFFICE PREVIEW ── */
.office-preview-wrap {
    width: 100%;
    background: #f8fafc;
    position: relative;
}

.office-preview-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 10px 16px;
    background: #fff;
    border-bottom: 1px solid var(--border);
}

.office-icon-badge {
    font-size: 10px;
    font-weight: 700;
    padding: 2px 7px;
    border-radius: 4px;
    letter-spacing: .5px;
}

.badge-word  { background: #2563eb; color: #fff; }
.badge-excel { background: #16a34a; color: #fff; }
.badge-ppt   { background: #ea580c; color: #fff; }

.office-iframe {
    width: 100%;
    height: 520px;
    border: none;
    display: block;
    background: #f8fafc;
}

/* ── FILE LAIN (unknown) ── */
.file-unknown-wrap {
    width: 100%;
    padding: 40px 24px;
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 12px;
    background: linear-gradient(135deg, #f8fafc, #eff6ff);
    border-bottom: 1px solid var(--border);
    text-align: center;
}

.file-icon-big {
    width: 72px;
    height: 72px;
    border-radius: 16px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 34px;
    border: 2px solid var(--border);
    background: #fff;
}

.file-unknown-name {
    font-size: 13px;
    font-weight: 600;
    color: var(--text);
    word-break: break-all;
    max-width: 400px;
}

.file-unknown-ext {
    font-size: 11px;
    color: var(--muted);
}

.file-unknown-action {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 9px 20px;
    background: var(--accent);
    color: #fff;
    border-radius: 8px;
    font-size: 13px;
    font-weight: 600;
    text-decoration: none;
    margin-top: 4px;
    transition: background .2s;
}

.file-unknown-action:hover { background: var(--accent2); }

/* ── PLACEHOLDER (no file) ── */
.card-foto-empty {
    width: 100%;
    padding: 52px 20px;
    background: #f8fafc;
    border-bottom: 1px solid var(--border);
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 8px;
    color: var(--muted);
}

.card-foto-empty .ico-empty { font-size: 36px; opacity: .25; }
.card-foto-empty span { font-size: 12px; opacity: .55; font-weight: 500; }

/* ── CARD BODY ── */
.card-body {
    padding: 20px 24px;
    display: flex;
    flex-direction: column;
    gap: 14px;
}

.card-header-row {
    display: flex;
    align-items: flex-start;
    gap: 10px;
}

.card-num-badge {
    background: rgba(37,99,235,.1);
    color: var(--accent);
    border-radius: 6px;
    padding: 3px 10px;
    font-size: 10px;
    font-weight: 700;
    letter-spacing: 1px;
    text-transform: uppercase;
    flex-shrink: 0;
    margin-top: 2px;
}

.card-kategori {
    font-size: 17px;
    font-weight: 700;
    color: var(--text);
    line-height: 1.35;
}

.keterangan-box {
    background: #f8fafc;
    border: 1px solid var(--border);
    border-left: 3px solid var(--accent);
    border-radius: 0 8px 8px 0;
    padding: 12px 16px;
    font-size: 13px;
    color: var(--muted);
    line-height: 1.7;
}

.nilai-badge {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 7px 16px;
    background: #fff7ed;
    border: 1px solid #fed7aa;
    border-radius: 8px;
    font-size: 13px;
    font-weight: 700;
    color: #ea580c;
    font-family: monospace;
    align-self: flex-start;
}

/* ── FILE ROW (bawah) ── */
.card-file-row {
    display: flex;
    align-items: center;
    gap: 10px;
    padding-top: 14px;
    border-top: 1px solid var(--border);
    flex-wrap: wrap;
}

.file-label {
    font-size: 10px;
    font-weight: 700;
    letter-spacing: 1px;
    text-transform: uppercase;
    color: var(--muted);
    flex-shrink: 0;
}

.file-link {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    font-size: 12px;
    font-weight: 600;
    color: var(--accent);
    text-decoration: none;
    background: rgba(37,99,235,.08);
    border: 1px solid rgba(37,99,235,.2);
    border-radius: 6px;
    padding: 5px 12px;
    transition: background .15s;
}

.file-link:hover { background: rgba(37,99,235,.16); }

.file-dl-link {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    font-size: 12px;
    font-weight: 600;
    color: #16a34a;
    text-decoration: none;
    background: #f0fdf4;
    border: 1px solid #bbf7d0;
    border-radius: 6px;
    padding: 5px 12px;
    transition: background .15s;
}

.file-dl-link:hover { background: #dcfce7; }

.no-file {
    font-size: 12px;
    color: var(--muted);
    opacity: .6;
}

/* ── FOOTER ── */
.page-footer {
    margin-top: 32px;
    padding-top: 18px;
    border-top: 1px solid var(--border);
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 16px;
    flex-wrap: wrap;
    animation: fadeUp .5s ease .6s both;
    opacity: 0;
}

.footer-note { font-size: 11px; color: var(--muted); font-style: italic; }

/* ── LIGHTBOX ── */
#lightbox {
    display: none;
    position: fixed;
    inset: 0;
    z-index: 9999;
    background: rgba(15,23,42,.92);
    align-items: center;
    justify-content: center;
    padding: 20px;
    backdrop-filter: blur(4px);
}

#lightbox.active { display: flex; }

.lb-inner {
    position: relative;
    max-width: 860px;
    width: 100%;
}

.lb-img {
    width: 100%;
    max-height: 82vh;
    object-fit: contain;
    border-radius: 10px;
    display: block;
    background: #000;
}

.lb-caption {
    margin-top: 12px;
    text-align: center;
    color: rgba(255,255,255,.7);
    font-size: 13px;
}

.lb-close {
    position: absolute;
    top: -14px;
    right: -14px;
    width: 36px; height: 36px;
    background: #fff;
    border: none;
    border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
    cursor: pointer;
    font-size: 18px;
    color: var(--text);
    transition: background .15s;
    line-height: 1;
}

.lb-close:hover { background: #fee2e2; color: #dc2626; }

@media (max-width: 640px) {
    .hero-badge { display: none; }
    .page-footer { flex-direction: column; align-items: flex-start; }
    .pdf-iframe, .office-iframe { height: 360px; }
}
</style>
</head>
<body>

<!-- TOPBAR -->
<header class="topbar">
    <div class="topbar-brand">
        <div class="brand-icon">📋</div>
        <div>
            <div class="brand-name">Asumsi Dampak</div>
            <div class="brand-sub">Rencana Kontingensi Bencana</div>
        </div>
    </div>
    <a href="{{ url()->previous() }}" class="btn-back">
        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
            <path d="M19 12H5M12 5l-7 7 7 7"/>
        </svg>
        Kembali
    </a>
</header>

<!-- HERO -->
<div class="hero">
    <div>
        <div class="hero-eyebrow">Rencana Kontingensi · Asumsi Dampak</div>
        <div class="hero-title">{{ $item->kategori }}</div>
        <div class="hero-sub">Data analisis dampak bencana wilayah Sumatera Barat</div>
    </div>
    <div class="hero-badge">
        <div>
            <div class="hero-badge-val">{{ Str::limit($item->kategori, 22) }}</div>
            <div class="hero-badge-label">Asumsi Dampak</div>
        </div>
    </div>
</div>

<!-- MAIN -->
<div class="wrapper">

    <div class="detail-card">

        {{-- ══ TENTUKAN TIPE FILE ══ --}}
        @php
            $file     = $item->file ?? null;
            $fileUrl  = $file ? asset('storage/' . $file) : null;
            $fileFullUrl = $file ? url('storage/' . $file) : null;
            $ext      = $file ? strtolower(pathinfo($file, PATHINFO_EXTENSION)) : null;
            $fileName = $file ? basename($file) : null;

            $isGambar  = in_array($ext, ['jpg','jpeg','png','gif','webp','svg']);
            $isPdf     = ($ext === 'pdf');
            $isWord    = in_array($ext, ['doc','docx']);
            $isExcel   = in_array($ext, ['xls','xlsx']);
            $isPpt     = in_array($ext, ['ppt','pptx']);
            $isOffice  = $isWord || $isExcel || $isPpt;

            // Icon untuk tipe file
            $fileIcon = match(true) {
                $isPdf    => '📄',
                $isWord   => '📝',
                $isExcel  => '📊',
                $isPpt    => '📑',
                default   => '📎',
            };

            $extBadgeClass = match(true) {
                $isWord   => 'badge-word',
                $isExcel  => 'badge-excel',
                $isPpt    => 'badge-ppt',
                default   => '',
            };

            $extLabel = match(true) {
                $isPdf    => 'PDF',
                $isWord   => strtoupper($ext),
                $isExcel  => strtoupper($ext),
                $isPpt    => strtoupper($ext),
                default   => strtoupper($ext ?? 'FILE'),
            };

            // Google Docs Viewer URL (untuk Word, Excel, PPT)
            $gdocsUrl = $isOffice
                ? 'https://docs.google.com/gview?url=' . urlencode($fileFullUrl) . '&embedded=true'
                : null;
        @endphp

        {{-- ══ AREA PREVIEW FILE ══ --}}

        @if(!$file)
            {{-- Tidak ada file --}}
            <div class="card-foto-empty">
                <span class="ico-empty">🗂️</span>
                <span>Belum ada file yang dilampirkan</span>
            </div>

        @elseif($isGambar)
            {{-- GAMBAR: tampil langsung, klik untuk lightbox --}}
            <div class="card-foto"
                 onclick="openLightbox('{{ $fileUrl }}', '{{ addslashes($item->kategori) }}')"
                 title="Klik untuk perbesar">
                <img src="{{ $fileUrl }}"
                     alt="Foto {{ $item->kategori }}"
                     loading="lazy"
                     onerror="this.closest('.card-foto').innerHTML='<div style=\'padding:40px;text-align:center;color:#94a3b8\'>Gambar tidak dapat dimuat</div>'">
                <div class="foto-overlay">
                    <span class="foto-overlay-icon">🔍</span>
                </div>
            </div>

        @elseif($isPdf)
            {{-- PDF: iframe langsung --}}
            <div class="pdf-preview-wrap">
                <div class="pdf-preview-header">
                    <div class="pdf-preview-title">
                        <span class="pdf-icon-badge">PDF</span>
                        <span>{{ $fileName }}</span>
                    </div>
                    <a href="{{ $fileUrl }}" target="_blank" download>
                        ⬇ Unduh PDF
                    </a>
                </div>
                <iframe class="pdf-iframe"
                        src="{{ $fileUrl }}#toolbar=1&navpanes=0&scrollbar=1"
                        title="Preview PDF {{ $item->kategori }}">
                    <p style="padding:20px;color:#94a3b8">
                        Browser Anda tidak mendukung preview PDF.
                        <a href="{{ $fileUrl }}" target="_blank" style="color:#60a5fa">Klik di sini untuk membuka.</a>
                    </p>
                </iframe>
            </div>

        @elseif($isOffice)
            {{-- WORD / EXCEL / PPT: Google Docs Viewer --}}
            <div class="office-preview-wrap">
                <div class="office-preview-header">
                    <div class="pdf-preview-title">
                        <span class="office-icon-badge {{ $extBadgeClass }}">{{ $extLabel }}</span>
                        <span style="color:var(--muted);font-size:12px">{{ $fileName }}</span>
                    </div>
                    <div style="display:flex;gap:8px">
                        <a href="{{ $fileUrl }}" target="_blank" download
                           style="font-size:11px;color:#16a34a;text-decoration:none;padding:4px 10px;border:1px solid #bbf7d0;border-radius:6px;background:#f0fdf4;transition:background .15s"
                           onmouseover="this.style.background='#dcfce7'"
                           onmouseout="this.style.background='#f0fdf4'">
                            ⬇ Unduh File
                        </a>
                        <a href="{{ $gdocsUrl }}" target="_blank"
                           style="font-size:11px;color:#2563eb;text-decoration:none;padding:4px 10px;border:1px solid #bfdbfe;border-radius:6px;background:#eff6ff;transition:background .15s"
                           onmouseover="this.style.background='#dbeafe'"
                           onmouseout="this.style.background='#eff6ff'">
                            ↗ Buka di Tab Baru
                        </a>
                    </div>
                </div>
                {{-- Loading state --}}
                <div id="office-loading" style="
                    display:flex;flex-direction:column;align-items:center;
                    justify-content:center;gap:10px;padding:32px;
                    background:#f8fafc;border-bottom:1px solid var(--border);
                ">
                    <div style="font-size:28px">{{ $fileIcon }}</div>
                    <div style="font-size:13px;color:var(--muted)">Memuat preview dokumen...</div>
                    <div style="
                        width:180px;height:4px;background:#e2e8f0;
                        border-radius:4px;overflow:hidden;
                    ">
                        <div style="
                            height:100%;width:40%;background:var(--accent);
                            border-radius:4px;
                            animation: loading-bar 1.2s ease-in-out infinite alternate;
                        "></div>
                    </div>
                </div>
                <iframe class="office-iframe"
                        id="office-iframe"
                        src="{{ $gdocsUrl }}"
                        title="Preview {{ $extLabel }} {{ $item->kategori }}"
                        style="display:none"
                        onload="
                            document.getElementById('office-loading').style.display='none';
                            this.style.display='block';
                        ">
                </iframe>
                <style>
                    @keyframes loading-bar {
                        from { width: 10%; margin-left: 0; }
                        to   { width: 60%; margin-left: 40%; }
                    }
                </style>
            </div>

        @else
            {{-- FILE LAIN: tampil info + tombol unduh --}}
            <div class="file-unknown-wrap">
                <div class="file-icon-big">{{ $fileIcon }}</div>
                <div class="file-unknown-name">{{ $fileName }}</div>
                <div class="file-unknown-ext">
                    Tipe file: <strong>{{ strtoupper($ext ?? 'tidak diketahui') }}</strong>
                    · Preview tidak tersedia untuk tipe ini
                </div>
                <a href="{{ $fileUrl }}" target="_blank" download class="file-unknown-action">
                    ⬇ Unduh & Buka File
                </a>
            </div>
        @endif

        {{-- ══ CARD BODY: info data ══ --}}
        <div class="card-body">

            {{-- Header --}}
            <div class="card-header-row">
                <span class="card-num-badge">Detail</span>
                <div class="card-kategori">{{ $item->kategori }}</div>
            </div>

            {{-- Keterangan --}}
            @if(!empty($item->keterangan))
            <div class="keterangan-box">
                {{ $item->keterangan }}
            </div>
            @endif

            {{-- Nilai --}}
            @if(!empty($item->nilai))
            <div class="nilai-badge">
                📊 {{ $item->nilai }}
            </div>
            @endif

            {{-- File row di bawah --}}
            @if($file)
            <div class="card-file-row">
                <span class="file-label">📎 File Terlampir</span>
                <a href="{{ $fileUrl }}" target="_blank" class="file-link">
                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none"
                         stroke="currentColor" stroke-width="2.5"
                         stroke-linecap="round" stroke-linejoin="round">
                        <path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/>
                        <polyline points="15 3 21 3 21 9"/>
                        <line x1="10" y1="14" x2="21" y2="3"/>
                    </svg>
                    Buka di Tab Baru
                </a>
                <a href="{{ $fileUrl }}" download class="file-dl-link">
                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none"
                         stroke="currentColor" stroke-width="2.5"
                         stroke-linecap="round" stroke-linejoin="round">
                        <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
                        <polyline points="7 10 12 15 17 10"/>
                        <line x1="12" y1="15" x2="12" y2="3"/>
                    </svg>
                    Unduh
                </a>
                <span style="font-size:11px;color:var(--muted);margin-left:auto">
                    {{ $extLabel }} · {{ $fileName }}
                </span>
            </div>
            @else
            <div class="card-file-row">
                <span class="file-label">📎 File</span>
                <span class="no-file">Tidak ada file yang dilampirkan</span>
            </div>
            @endif

        </div>
    </div>
</div>

<!-- LIGHTBOX (untuk gambar) -->
<div id="lightbox" role="dialog" aria-modal="true" aria-label="Pratinjau foto">
    <div class="lb-inner">
        <button class="lb-close" onclick="closeLightbox()" aria-label="Tutup">✕</button>
        <img class="lb-img" id="lbImg" src="" alt="">
        <p class="lb-caption" id="lbCaption"></p>
    </div>
</div>

<script>
function openLightbox(src, caption) {
    document.getElementById('lbImg').src = src;
    document.getElementById('lbCaption').textContent = caption || '';
    document.getElementById('lightbox').classList.add('active');
    document.body.style.overflow = 'hidden';
}

function closeLightbox() {
    document.getElementById('lightbox').classList.remove('active');
    document.getElementById('lbImg').src = '';
    document.body.style.overflow = '';
}

document.getElementById('lightbox').addEventListener('click', function(e) {
    if (e.target === this) closeLightbox();
});

document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') closeLightbox();
});
</script>

</body>
</html>