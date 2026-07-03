<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Peta — {{ $ancaman->bencana->nama_bencana ?? 'Bencana' }}</title>
    <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css"/>
    <link rel="stylesheet" href="{{ asset('asset/css/sigab-public.css') }}">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Segoe UI', sans-serif; background: var(--bg-deep); color: var(--text-hi); }
        .topbar {
            background: linear-gradient(90deg, #fff, #f0f9ff);
            padding: 12px 20px; display: flex; align-items: center; gap: 20px;
            border-bottom: 1px solid var(--border);
            box-shadow: 0 2px 12px rgba(37,99,235,0.06);
        }
        .topbar-brand { font-size: 15px; font-weight: 700; color: var(--accent-blue); }
        nav ul { list-style: none; display: flex; gap: 6px; }
        nav ul li a {
            padding: 6px 14px; border-radius: 6px; font-size: 13px; text-decoration: none;
            color: var(--text-lo); border: 1px solid transparent; transition: all .2s;
        }
        nav ul li a:hover, nav ul li a.active {
            color: var(--accent-blue); background: var(--bg-item); border-color: var(--border);
        }
        .context-badge {
            margin-left: auto; background: var(--bg-item); border: 1px solid var(--border);
            color: var(--accent-blue); padding: 4px 12px; border-radius: 6px; font-size: 11px;
            display: flex; align-items: center; gap: 6px;
        }
        .btn-back {
            background: var(--bg-card); border: 1px solid var(--border); color: var(--accent-blue);
            padding: 6px 14px; border-radius: 6px; font-size: 11px; text-decoration: none;
        }
        .layout { display: flex; height: calc(100vh - 53px); }
        .sidebar {
            width: 300px; background: var(--bg-dark); border-right: 1px solid var(--border);
            display: flex; flex-direction: column; overflow: hidden; flex-shrink: 0;
        }
        .sidebar-tabs { display: flex; border-bottom: 1px solid var(--border); }
        .stab {
            flex: 1; padding: 10px; text-align: center; font-size: 11px; font-weight: 700;
            cursor: pointer; color: var(--text-lo); border-bottom: 2px solid transparent; transition: all .2s;
        }
        .stab.active { color: var(--accent-blue); border-bottom-color: var(--accent-blue); background: var(--bg-item); }
        .sidebar-header { padding: 12px 16px; background: var(--bg-item); border-bottom: 1px solid var(--border); }
        .sidebar-title { font-size: 9px; font-weight: 700; color: var(--text-lo); text-transform: uppercase; letter-spacing: 1.2px; }
        .sidebar-count { font-size: 20px; font-weight: 700; color: var(--accent-blue); margin-top: 2px; }
        .sidebar-count span { font-size: 11px; color: var(--text-lo); font-weight: 400; }
        .sidebar-list { flex: 1; overflow-y: auto; padding: 10px; }
        .list-item {
            background: var(--bg-card); border: 1px solid var(--border); border-radius: 8px;
            padding: 10px 12px; margin-bottom: 8px; cursor: pointer; transition: border-color .2s, background .2s;
        }
        .list-item:hover { border-color: var(--accent-blue); background: var(--bg-item); }
        .list-name { font-size: 12px; font-weight: 600; color: var(--text-hi); }
        .list-meta { font-size: 10px; color: var(--text-lo); margin-top: 3px; }
        .badges { display: flex; gap: 5px; margin-top: 5px; flex-wrap: wrap; }
        .badge { padding: 2px 8px; border-radius: 10px; font-size: 9px; font-weight: 700; }
        .badge-green  { background:#f0fdf4; color:#16a34a; border:1px solid #bbf7d0; }
        .badge-red    { background:#fef2f2; color:#dc2626; border:1px solid #fecaca; }
        .badge-blue   { background:#eff6ff; color:#2563eb; border:1px solid #bfdbfe; }
        .badge-orange { background:#fff7ed; color:#ea580c; border:1px solid #fed7aa; }
        .tab-panel { display: none; flex-direction: column; height: 100%; }
        .tab-panel.active { display: flex; }
        .sidebar-legend { padding: 10px 16px; border-top: 1px solid var(--border); background: var(--bg-item); }
        .legend-title { font-size: 9px; font-weight: 700; color: var(--text-lo); text-transform: uppercase; letter-spacing: 1px; margin-bottom: 6px; }
        .legend-item { display: flex; align-items: center; gap: 7px; font-size: 10px; color: var(--text-mid); margin-bottom: 4px; }
        .legend-dot { width: 10px; height: 10px; border-radius: 50%; flex-shrink: 0; }
        #map-main { flex: 1; }
        ::-webkit-scrollbar { width: 4px; }
        ::-webkit-scrollbar-track { background: var(--bg-deep); }
        ::-webkit-scrollbar-thumb { background: var(--border); border-radius: 10px; }
        .empty-state { text-align: center; padding: 30px 10px; color: var(--text-lo); font-size: 11px; }
        .empty-state .icon { font-size: 24px; margin-bottom: 8px; }
    </style>
</head>
<body>

{{-- ── TOPBAR ── --}}
<div class="topbar">
    <div class="topbar-brand">⚡ BENCANA</div>

    <nav>
        <ul>
            {{-- Tab Titik Evakuasi --}}
            <li>
                <a href="#"
                   id="tab-evak-btn"
                   class="active"
                   onclick="switchTab('evak'); return false;">
                    🏕 Titik Evakuasi
                    <span style="background:#052e16;color:#4ade80;padding:1px 6px;
                                 border-radius:8px;font-size:9px;margin-left:4px">
                        {{ $titikEvakuasi->count() }}
                    </span>
                </a>
            </li>
            {{-- Tab EWS --}}
@if($ancaman->nama_ancaman != 'Gunung Marapi')
<li>
    <a href="#"
       id="tab-ews-btn"
       onclick="switchTab('ews'); return false;">
        🚨 EWS
        <span style="background:#1e3a5f;color:#93c5fd;padding:1px 6px;
                     border-radius:8px;font-size:9px;margin-left:4px">
            {{ $ews->count() }}
        </span>
    </a>
</li>
@endif
        </ul>
    </nav>

    {{-- Context bencana --}}
    <div class="context-badge">
        🌊 {{ $ancaman->bencana->nama_bencana ?? '-' }}
        <span style="color:#4a6080">· {{ $ancaman->nama_ancaman }}</span>
    </div>

    <a href="{{ route('dashboard.tsunami', $ancaman_id) }}" class="btn-back">
        ← Kembali ke Dashboard
    </a>
</div>

{{-- ── LAYOUT ── --}}
<div class="layout">

    {{-- ── SIDEBAR ── --}}
    <div class="sidebar">

        {{-- Panel Titik Evakuasi --}}
        <div class="tab-panel active" id="panel-evak">

            <div class="sidebar-header">
                <div class="sidebar-title">Titik Evakuasi</div>
                <div class="sidebar-count">
                    {{ $titikEvakuasi->count() }}
                    <span>lokasi</span>
                </div>
            </div>

            <div class="sidebar-list">
                @forelse($titikEvakuasi as $evak)
                <div class="list-item"
                     onclick="focusMarker({{ $evak->latitude }}, {{ $evak->longitude }})">
                    <div class="list-name">🏕 {{ $evak->nama_tempat }}</div>
                    <div class="list-meta">Kap: {{ number_format($evak->kapasitas) }} jiwa</div>
                    <div class="badges">
                        <span class="badge {{ $evak->status == 'aktif' ? 'badge-green' : 'badge-red' }}">
                            {{ strtoupper($evak->status) }}
                        </span>
                    </div>
                </div>
                @empty
                <div class="empty-state">
                    <div class="icon">🏕</div>
                    Belum ada titik evakuasi.
                </div>
                @endforelse
            </div>

            <div class="sidebar-legend">
                <div class="legend-title">Keterangan</div>
                <div class="legend-item">
                    <div class="legend-dot" style="background:#22c55e"></div> Titik Evakuasi Aktif
                </div>
                <div class="legend-item">
                    <div class="legend-dot" style="background:#ef4444"></div> Tidak Aktif
                </div>
            </div>

        </div>

        {{-- Panel EWS --}}
        @if($ews->count())
<div class="tab-panel" id="panel-ews">
@endif

            <div class="sidebar-header">
                <div class="sidebar-title">Early Warning System</div>
                <div class="sidebar-count">
                    {{ $ews->count() }}
                    <span>sensor</span>
                </div>
            </div>

            <div class="sidebar-list">
                @forelse($ews as $item)
                <div class="list-item"
                     onclick="focusMarker({{ $item->lintang }}, {{ $item->bujur }})">
                    <div class="list-name">🚨 {{ $item->nama }}</div>
                    <div class="list-meta">{{ $item->kab_kota ?? '-' }} · {{ $item->tahun ?? '-' }}</div>
                    <div class="badges">
                        <span class="badge {{ $item->kondisi == 'Aktif' ? 'badge-green' : 'badge-red' }}">
                            {{ strtoupper($item->kondisi) }}
                        </span>
                    </div>
                </div>
                @empty
                <div class="empty-state">
                    <div class="icon">🚨</div>
                    Belum ada data EWS.
                </div>
                @endforelse
            </div>

            <div class="sidebar-legend">
                <div class="legend-title">Status EWS</div>
                <div class="legend-item">
                    <div class="legend-dot" style="background:#22c55e"></div> Aktif
                </div>
                <div class="legend-item">
                    <div class="legend-dot" style="background:#ef4444"></div> Rusak / Tidak Aktif
                </div>
            </div>

        </div>

    </div>

    {{-- ── MAP ── --}}
    <div id="map-main"></div>

</div>

<script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
<script>

// ── Inisialisasi Peta ──
var map = L.map('map-main').setView([-0.9, 100.4], 10);

L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    attribution: 'Leaflet | &copy; OpenStreetMap contributors'
}).addTo(map);

// ── Icon Evakuasi ──
var evakIcon = L.icon({
    iconUrl: 'https://cdn-icons-png.flaticon.com/512/684/684908.png',
    iconSize: [36, 36],
    iconAnchor: [18, 36],
    popupAnchor: [0, -30]
});

// ── Icon EWS ──
var ewsIcon = L.icon({
    iconUrl: 'https://cdn-icons-png.flaticon.com/512/564/564619.png',
    iconSize: [28, 28],
    iconAnchor: [14, 28],
    popupAnchor: [0, -24]
});

// ── Layer groups (bisa toggle per tab) ──
var layerEvak = L.layerGroup().addTo(map);
var layerEws  = L.layerGroup().addTo(map);

// ── Marker Titik Evakuasi ──
@foreach($titikEvakuasi as $evak)
    @if($evak->latitude && $evak->longitude)
    L.marker([{{ $evak->latitude }}, {{ $evak->longitude }}], { icon: evakIcon })
        .addTo(layerEvak)
        .bindPopup(`
            <div style="min-width:200px;font-family:'Segoe UI',sans-serif">
                <h4 style="margin:0 0 6px;color:#111">🏕 {{ $evak->nama_tempat }}</h4>
                <p style="margin:2px 0;font-size:12px">
                    <b>Kapasitas:</b> {{ number_format($evak->kapasitas) }} jiwa
                </p>
                <p style="margin:2px 0;font-size:12px">
                    <b>Alamat:</b> {{ $evak->alamat ?? 'Tidak tersedia' }}
                </p>
                <p style="margin:2px 0;font-size:12px">
                    <b>Status:</b>
                    <span style="padding:2px 7px;border-radius:5px;color:#fff;font-size:11px;
                        background:{{ $evak->status == 'aktif' ? '#22c55e' : '#ef4444' }}">
                        {{ strtoupper($evak->status) }}
                    </span>
                </p>
                <a href="https://www.google.com/maps?q={{ $evak->latitude }},{{ $evak->longitude }}"
                   target="_blank"
                   style="display:inline-block;margin-top:6px;font-size:11px;color:#2563eb">
                   📍 Buka di Google Maps
                </a>
            </div>
        `);
    @endif
@endforeach

// ── Marker EWS ──
@foreach($ews as $item)
    @if($item->lintang && $item->bujur)
    L.marker([{{ $item->lintang }}, {{ $item->bujur }}], { icon: ewsIcon })
        .addTo(layerEws)
        .bindPopup(`
            <div style="min-width:200px;font-family:'Segoe UI',sans-serif">
                <h4 style="margin:0 0 6px;color:#111">🚨 {{ $item->nama }}</h4>
                <p style="margin:2px 0;font-size:12px">
                    <b>Kab/Kota:</b> {{ $item->kab_kota ?? '-' }}
                </p>
                <p style="margin:2px 0;font-size:12px">
                    <b>Tahun:</b> {{ $item->tahun ?? '-' }}
                </p>
                <p style="margin:2px 0;font-size:12px">
                    <b>Kondisi:</b>
                    <span style="padding:2px 7px;border-radius:5px;color:#fff;font-size:11px;
                        background:{{ $item->kondisi == 'Aktif' ? '#22c55e' : '#ef4444' }}">
                        {{ strtoupper($item->kondisi) }}
                    </span>
                </p>
            </div>
        `);
    @endif
@endforeach

// ── Tab Switcher ──
function switchTab(tab) {
    // Toggle panel sidebar
    document.getElementById('panel-evak').classList.toggle('active', tab === 'evak');
    document.getElementById('panel-ews').classList.toggle('active', tab === 'ews');

    // Toggle nav link active
    document.getElementById('tab-evak-btn').classList.toggle('active', tab === 'evak');
    document.getElementById('tab-ews-btn').classList.toggle('active', tab === 'ews');

    // Toggle layer di peta
    if (tab === 'evak') {
        map.addLayer(layerEvak);
        map.removeLayer(layerEws);
    } else {
        map.addLayer(layerEws);
        map.removeLayer(layerEvak);
    }
}

// ── Focus marker dari sidebar ──
function focusMarker(lat, lng) {
    map.setView([lat, lng], 15, { animate: true });
    map.eachLayer(function(layer) {
        if (layer instanceof L.Marker) {
            var pos = layer.getLatLng();
            if (Math.abs(pos.lat - lat) < 0.001 && Math.abs(pos.lng - lng) < 0.001) {
                layer.openPopup();
            }
        }
    });
}

function switchTab(tab) {

    let evakBtn = document.getElementById('tab-evak-btn');
    let ewsBtn  = document.getElementById('tab-ews-btn');

    document.getElementById('panel-evak').classList.toggle('active', tab === 'evak');

    if (document.getElementById('panel-ews')) {
        document.getElementById('panel-ews').classList.toggle('active', tab === 'ews');
    }

    evakBtn.classList.toggle('active', tab === 'evak');

    if (ewsBtn) {
        ewsBtn.classList.toggle('active', tab === 'ews');
    }

    if (tab === 'evak') {
        map.addLayer(layerEvak);
        map.removeLayer(layerEws);
    } else {
        map.addLayer(layerEws);
        map.removeLayer(layerEvak);
    }
}

</script>
</body>
</html>