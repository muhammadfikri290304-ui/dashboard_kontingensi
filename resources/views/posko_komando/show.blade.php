<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Peta Posko Komando</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Space+Mono:wght@400;700&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css"/>

    <style>
        :root {
            --bg:        #f0f9ff;
            --surface:   #ffffff;
            --border:    #bfdbfe;
            --text:      #0f172a;
            --muted:     #64748b;
            --green:     #16a34a;
            --red:       #dc2626;
            --yellow:    #f59e0b;
            --blue:      #2563eb;
            --orange:    #f97316;
            --radius:    10px;
            --nav-h:     60px;
            --panel-w:   300px;
        }

        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'DM Sans', sans-serif;
            background: var(--bg);
            color: var(--text);
            height: 100dvh;
            display: flex;
            flex-direction: column;
            overflow: hidden;
        }

        /* ── NAVBAR ── */
        nav {
            height: var(--nav-h);
            background: var(--surface);
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            padding: 0 20px;
            gap: 8px;
            flex-shrink: 0;
            z-index: 1000;
        }

        .nav-brand {
            font-family: 'Space Mono', monospace;
            font-size: 14px;
            font-weight: 700;
            color: var(--blue);
            letter-spacing: -0.5px;
            margin-right: 12px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .nav-brand::after {
            content: '';
            width: 1px;
            height: 24px;
            background: var(--border);
        }

        .nav-title {
            font-size: 14px;
            font-weight: 600;
            color: var(--text);
            display: flex;
            align-items: center;
            gap: 7px;
        }

        .nav-title .dot {
            width: 7px; height: 7px;
            border-radius: 50%;
            background: var(--blue);
            flex-shrink: 0;
        }

        .nav-spacer { flex: 1; }

        .nav-badge {
            font-family: 'Space Mono', monospace;
            font-size: 10px;
            color: var(--muted);
            border: 1px solid var(--border);
            border-radius: 4px;
            padding: 3px 8px;
        }

        .nav-btn {
            display: flex;
            align-items: center;
            gap: 7px;
            padding: 7px 16px;
            border-radius: 6px;
            border: 1px solid var(--border);
            background: transparent;
            color: var(--muted);
            font-family: 'DM Sans', sans-serif;
            font-size: 13px;
            font-weight: 500;
            cursor: pointer;
            text-decoration: none;
            transition: all .2s;
        }
        .nav-btn:hover {
            color: var(--text);
            background: rgba(255,255,255,.05);
            border-color: rgba(255,255,255,.15);
        }

        /* ── LAYOUT ── */
        .main {
            flex: 1;
            display: flex;
            overflow: hidden;
            position: relative;
        }

        /* ── SIDE PANEL ── */
        .panel {
            width: var(--panel-w);
            background: var(--surface);
            border-right: 1px solid var(--border);
            display: flex;
            flex-direction: column;
            overflow: hidden;
            flex-shrink: 0;
            z-index: 500;
        }

        .panel-header {
            padding: 16px;
            border-bottom: 1px solid var(--border);
        }

        .panel-title {
            font-family: 'Space Mono', monospace;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: var(--muted);
            margin-bottom: 6px;
        }

        .panel-count {
            font-size: 24px;
            font-weight: 600;
            color: var(--text);
        }

        .panel-count span {
            font-size: 13px;
            font-weight: 400;
            color: var(--muted);
            margin-left: 4px;
        }

        /* Search box */
        .panel-search {
            padding: 10px 12px;
            border-bottom: 1px solid var(--border);
        }

        .panel-search input {
            width: 100%;
            background: var(--bg);
            border: 1px solid var(--border);
            border-radius: 6px;
            padding: 7px 10px;
            font-family: 'DM Sans', sans-serif;
            font-size: 12px;
            color: var(--text);
            outline: none;
            transition: border-color .2s;
        }
        .panel-search input::placeholder { color: var(--muted); }
        .panel-search input:focus { border-color: rgba(59,130,246,.5); }

        .panel-body {
            flex: 1;
            overflow-y: auto;
            padding: 12px;
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .panel-body::-webkit-scrollbar { width: 4px; }
        .panel-body::-webkit-scrollbar-track { background: transparent; }
        .panel-body::-webkit-scrollbar-thumb { background: var(--border); border-radius: 4px; }

        /* ── LIST CARD ── */
        .list-card {
            background: var(--bg);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 12px 14px;
            cursor: pointer;
            transition: all .2s;
            position: relative;
            overflow: hidden;
        }

        .list-card::before {
            content: '';
            position: absolute;
            left: 0; top: 0; bottom: 0;
            width: 3px;
            background: var(--blue);
            border-radius: 3px 0 0 3px;
            opacity: 0;
            transition: opacity .2s;
        }

        .list-card:hover { border-color: rgba(59,130,246,.3); }
        .list-card:hover::before { opacity: 1; }

        .card-name {
            font-size: 13px;
            font-weight: 600;
            color: var(--text);
            margin-bottom: 5px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .card-meta {
            display: flex;
            align-items: center;
            gap: 6px;
            flex-wrap: wrap;
        }

        .card-addr {
            font-size: 11px;
            color: var(--muted);
            margin-top: 4px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        /* ── BADGE ── */
        .badge {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            font-size: 10px;
            font-weight: 600;
            padding: 2px 7px;
            border-radius: 4px;
            font-family: 'Space Mono', monospace;
            text-transform: uppercase;
            letter-spacing: .3px;
        }
        .badge-blue   { background: rgba(59,130,246,.12);  color: var(--blue); }
        .badge-green  { background: rgba(34,197,94,.12);   color: var(--green); }
        .badge-orange { background: rgba(249,115,22,.12);  color: var(--orange); }
        .badge-yellow { background: rgba(245,158,11,.12);  color: var(--yellow); }
        .badge-gray   { background: rgba(139,148,158,.12); color: var(--muted); }

        /* ── LEGEND ── */
        .panel-legend {
            padding: 12px 16px;
            border-top: 1px solid var(--border);
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .legend-title {
            font-family: 'Space Mono', monospace;
            font-size: 10px;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: var(--muted);
            margin-bottom: 2px;
        }

        .legend-item {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 12px;
            color: var(--muted);
        }

        .legend-dot {
            width: 8px; height: 8px;
            border-radius: 3px;
            flex-shrink: 0;
        }

        /* ── MAP ── */
        #map {
            flex: 1;
            z-index: 1;
        }

        /* Leaflet popup override */
        .leaflet-popup-content-wrapper {
            background: var(--surface) !important;
            border: 1px solid var(--border) !important;
            border-radius: var(--radius) !important;
            color: var(--text) !important;
            box-shadow: 0 8px 32px rgba(0,0,0,.5) !important;
        }

        .leaflet-popup-tip { background: var(--surface) !important; }

        .leaflet-popup-content {
            margin: 14px 18px !important;
            font-family: 'DM Sans', sans-serif !important;
            font-size: 13px !important;
            line-height: 1.6 !important;
            color: var(--text) !important;
        }

        .leaflet-popup-content b {
            display: block;
            font-size: 14px;
            margin-bottom: 6px;
        }

        .popup-row {
            display: flex;
            flex-direction: column;
            gap: 2px;
            margin-bottom: 6px;
        }

        .popup-label {
            font-size: 10px;
            font-family: 'Space Mono', monospace;
            text-transform: uppercase;
            letter-spacing: .5px;
            color: var(--muted);
        }

        .popup-val {
            font-weight: 600;
            font-size: 13px;
        }

        .popup-link {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            margin-top: 8px;
            padding: 5px 10px;
            background: rgba(59,130,246,.12);
            border: 1px solid rgba(59,130,246,.25);
            border-radius: 5px;
            color: var(--blue) !important;
            font-size: 11px;
            font-weight: 600;
            text-decoration: none;
            transition: background .2s;
        }
        .popup-link:hover { background: rgba(59,130,246,.22) !important; }

        .leaflet-container a.leaflet-popup-close-button { color: var(--muted) !important; }

        /* ── SHIMMER ── */
        @keyframes shimmer {
            0%   { background-position: -300px 0; }
            100% { background-position:  300px 0; }
        }
        .shimmer {
            background: linear-gradient(90deg, var(--border) 25%, rgba(255,255,255,.05) 50%, var(--border) 75%);
            background-size: 600px 100%;
            animation: shimmer 1.5s infinite;
            border-radius: 6px;
            height: 60px;
        }

        /* ── RESPONSIVE ── */
        @media (max-width: 768px) {
            :root { --panel-w: 100%; }
            .main { flex-direction: column-reverse; }
            .panel {
                width: 100%;
                height: 45vh;
                border-right: none;
                border-top: 1px solid var(--border);
                flex-shrink: 0;
            }
            #map { height: 55vh; flex: unset; }
            .nav-badge { display: none; }
        }

        @media (max-width: 480px) {
            nav { padding: 0 12px; gap: 4px; }
            .nav-btn { padding: 6px 10px; font-size: 12px; }
            .nav-brand { font-size: 12px; }
        }
    </style>
</head>

<body>

<!-- ── NAVBAR ── -->
<nav>
    <div class="nav-brand">
        ⚡ BENCANA<span></span>
    </div>

    <div class="nav-title">
        <span class="dot"></span>
        Posko Komando
    </div>

    <div class="nav-spacer"></div>

    <div class="nav-badge">🗺 Sumatera</div>

    <a href="{{ url()->previous() }}" class="nav-btn">↩ Kembali</a>
</nav>

<!-- ── MAIN ── -->
<div class="main">

    <!-- Side Panel -->
    <aside class="panel">
        <div class="panel-header">
            <div class="panel-title">Posko Komando</div>
            <div class="panel-count" id="panelCount">
                <span id="countNum">—</span>
                <span>posko</span>
            </div>
        </div>

        <div class="panel-search">
            <input type="text" id="searchInput" placeholder="🔍  Cari posko..." oninput="filterCards(this.value)">
        </div>

        <div class="panel-body" id="panelBody">
            <div class="shimmer"></div>
            <div class="shimmer"></div>
            <div class="shimmer"></div>
        </div>

        <div class="panel-legend">
            <div class="legend-title">Jenis Posko</div>
            <div class="legend-item">
                <div class="legend-dot" style="background:var(--blue)"></div>
                Posko Utama
            </div>
            <div class="legend-item">
                <div class="legend-dot" style="background:var(--orange)"></div>
                Posko Lapangan
            </div>
            <div class="legend-item">
                <div class="legend-dot" style="background:var(--yellow)"></div>
                Posko Pendukung
            </div>
        </div>
    </aside>

    <!-- Map -->
    <div id="map"></div>

</div>

<script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
<script>
// ── MAP INIT ────────────────────────────────────────────
var map = L.map('map', {
    center: [0.0, 102.0],   // tengah Sumatera
    zoom: 7,
    zoomControl: false
});

L.control.zoom({ position: 'bottomright' }).addTo(map);

var sumatraBounds = L.latLngBounds(
    L.latLng(-6.5, 94.5),
    L.latLng(6.5, 109.0)
);
map.setMaxBounds(sumatraBounds);
map.setMinZoom(6);

L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>',
    maxZoom: 19
}).addTo(map);

// ── ICON ────────────────────────────────────────────────
function getPoskoIcon(jenis) {
    var cfg = {
        'Utama'      : { color: '#3b82f6', glow: 'rgba(59,130,246,.45)',  emoji: '🏢' },
        'Lapangan'   : { color: '#f97316', glow: 'rgba(249,115,22,.45)',  emoji: '⛺' },
        'Pendukung'  : { color: '#f59e0b', glow: 'rgba(245,158,11,.45)',  emoji: '🏗' },
    };
    var c = cfg[jenis] || { color: '#8b949e', glow: 'rgba(139,148,158,.3)', emoji: '🏠' };
    return L.divIcon({
        className: '',
        html: `<div style="
            width:34px;height:34px;
            background:rgba(0,0,0,.35);
            border:2px solid ${c.color};
            border-radius:8px;
            display:flex;align-items:center;justify-content:center;
            font-size:15px;
            box-shadow:0 0 12px ${c.glow};
        ">${c.emoji}</div>`,
        iconSize: [34, 34],
        iconAnchor: [17, 17],
        popupAnchor: [0, -20]
    });
}

function badgeClass(jenis) {
    var map = {
        'Utama'     : 'badge-blue',
        'Lapangan'  : 'badge-orange',
        'Pendukung' : 'badge-yellow',
    };
    return map[jenis] || 'badge-gray';
}

// ── DATA ────────────────────────────────────────────────
var poskoData = [];
var allCards  = [];
var bounds    = [];

@foreach($poskoKomando as $posko)
@if(!empty($posko->latitude) && !empty($posko->longitude))
(function(){
    var jenis  = "{{ $posko->jenis_posko ?? 'Lainnya' }}";
    var nama   = "{{ addslashes($posko->nama_posko) }}";
    var alamat = "{{ addslashes($posko->alamat ?? '-') }}";
    var lat    = {{ $posko->latitude }};
    var lng    = {{ $posko->longitude }};

    var marker = L.marker([lat, lng], { icon: getPoskoIcon(jenis) }).addTo(map);

    marker.bindPopup(`
        <b>🏢 ${nama}</b>
        <div style="display:flex;flex-direction:column;gap:6px;margin-top:6px">
            <div class="popup-row">
                <span class="popup-label">Jenis</span>
                <span class="popup-val">${jenis}</span>
            </div>
            <div class="popup-row">
                <span class="popup-label">Alamat</span>
                <span class="popup-val" style="font-weight:400">${alamat}</span>
            </div>
        </div>
        <a href="https://www.google.com/maps?q=${lat},${lng}"
           target="_blank" class="popup-link">
            📍 Buka di Google Maps
        </a>
    `);

    poskoData.push({ nama, jenis, alamat, marker, lat, lng });
    bounds.push([lat, lng]);
})();
@endif
@endforeach

// ── RENDER PANEL ────────────────────────────────────────
function renderPanel(data) {
    var body = document.getElementById('panelBody');
    body.innerHTML = '';
    document.getElementById('countNum').textContent = data.length;

    if (data.length === 0) {
        body.innerHTML = '<div style="color:var(--muted);font-size:13px;text-align:center;padding:30px 0">Tidak ada data</div>';
        return;
    }

    data.forEach(function(d) {
        var card = document.createElement('div');
        card.className = 'list-card';
        card.innerHTML = `
            <div class="card-name">🏢 ${d.nama}</div>
            <div class="card-meta">
                <span class="badge ${badgeClass(d.jenis)}">${d.jenis}</span>
            </div>
            <div class="card-addr">${d.alamat}</div>
        `;
        card.addEventListener('click', function() {
            d.marker.openPopup();
            map.setView(d.marker.getLatLng(), 14, { animate: true });
        });
        body.appendChild(card);
        allCards.push({ el: card, data: d });
    });
}

function filterCards(query) {
    var q = query.toLowerCase().trim();
    var body = document.getElementById('panelBody');
    body.innerHTML = '';
    var filtered = poskoData.filter(function(d) {
        return d.nama.toLowerCase().includes(q) || d.jenis.toLowerCase().includes(q) || d.alamat.toLowerCase().includes(q);
    });
    renderPanel(filtered);
}

// ── INIT ────────────────────────────────────────────────
renderPanel(poskoData);

// Tidak pakai fitBounds agar peta tetap tampil level Sumatera.
// Klik card untuk zoom ke marker.
</script>

</body>
</html>