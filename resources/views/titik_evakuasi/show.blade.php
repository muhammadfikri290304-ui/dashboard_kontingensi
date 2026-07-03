<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Peta Titik Evakuasi — Tsunami</title>
    <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css"/>
    <link rel="stylesheet" href="{{ asset('asset/css/sigab-public.css') }}">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Segoe UI', sans-serif; background: var(--bg-deep); color: var(--text-hi); }
        .topbar {
            background: linear-gradient(90deg, #fff, #f0f9ff); padding: 12px 20px;
            display: flex; align-items: center; gap: 20px; border-bottom: 1px solid var(--border);
            box-shadow: 0 2px 12px rgba(37,99,235,0.06);
        }
        .topbar-brand { font-size: 15px; font-weight: 700; color: var(--accent-blue); display: flex; align-items: center; gap: 8px; }
        nav ul { list-style: none; display: flex; gap: 6px; }
        nav ul li a {
            padding: 6px 14px; border-radius: 6px; font-size: 13px; text-decoration: none;
            color: var(--text-lo); border: 1px solid transparent; transition: all .2s;
        }
        nav ul li a:hover, nav ul li a.active { color: var(--accent-blue); background: var(--bg-item); border-color: var(--border); }
        .layout { display: flex; height: calc(100vh - 53px); }
        .sidebar {
            width: 300px; background: var(--bg-dark); border-right: 1px solid var(--border);
            display: flex; flex-direction: column; overflow: hidden; flex-shrink: 0;
        }
        .sidebar-header { padding: 14px 16px; background: var(--bg-item); border-bottom: 1px solid var(--border); }
        .sidebar-title { font-size: 10px; font-weight: 700; color: var(--text-lo); text-transform: uppercase; letter-spacing: 1.2px; }
        .sidebar-count { font-size: 22px; font-weight: 700; color: var(--accent-blue); margin-top: 2px; }
        .sidebar-count span { font-size: 12px; color: var(--text-lo); font-weight: 400; }
        .sidebar-list { flex: 1; overflow-y: auto; padding: 10px; }
        .evak-item {
            background: var(--bg-card); border: 1px solid var(--border); border-radius: 8px;
            padding: 10px 12px; margin-bottom: 8px; cursor: pointer; transition: border-color .2s, background .2s;
        }
        .evak-item:hover { border-color: var(--accent-blue); background: var(--bg-item); }
        .evak-item:hover .evak-name { color: var(--accent-blue); }
        .evak-name { font-size: 12px; font-weight: 600; color: var(--text-hi); transition: color .2s; }
        .evak-meta { font-size: 10px; color: var(--text-lo); margin-top: 3px; }
        .evak-badges { display: flex; gap: 5px; margin-top: 5px; flex-wrap: wrap; }
        .badge { padding: 2px 8px; border-radius: 10px; font-size: 9px; font-weight: 700; }
        .badge-aktif { background: #f0fdf4; color: #16a34a; border: 1px solid #bbf7d0; }
        .badge-nonaktif { background: #fef2f2; color: #dc2626; border: 1px solid #fecaca; }
        .badge-kapasitas { background: #eff6ff; color: #2563eb; border: 1px solid #bfdbfe; }
        .sidebar-legend { padding: 10px 16px; border-top: 1px solid var(--border); background: var(--bg-item); }
        .legend-title { font-size: 9px; font-weight: 700; color: var(--text-lo); text-transform: uppercase; letter-spacing: 1px; margin-bottom: 6px; }
        .legend-item { display: flex; align-items: center; gap: 7px; font-size: 10px; color: var(--text-mid); margin-bottom: 4px; }
        .legend-dot { width: 10px; height: 10px; border-radius: 50%; flex-shrink: 0; }
        #map-evakuasi { flex: 1; }
        ::-webkit-scrollbar { width: 4px; }
        ::-webkit-scrollbar-track { background: var(--bg-deep); }
        ::-webkit-scrollbar-thumb { background: var(--border); border-radius: 10px; }
    </style>
</head>

<body>

{{-- TOPBAR --}}
<div class="topbar">
    <div class="topbar-brand">⚡ BENCANA</div>
    <nav>
        <ul>
            <li>
                <a href="{{ route('titik-evakuasi.index') }}"
                   class="{{ request()->routeIs('titik-evakuasi.*') ? 'active' : '' }}">
                    🏕 Titik Evakuasi
                </a>
            </li>
            <li>
                <a href="{{ route('ews.index') }}"
                   class="{{ request()->routeIs('ews.*') ? 'active' : '' }}">
                    🚨 EWS
                </a>
            </li>
        </ul>
    </nav>

    {{-- Dropdown filter wilayah (opsional) --}}
    <div style="margin-left:auto;font-size:11px;color:#4a6080;display:flex;align-items:center;gap:6px">
        🌏 <span style="color:#94a3b8">Sumatera Barat</span>
    </div>
</div>

{{-- MAIN LAYOUT --}}
<div class="layout">

    {{-- SIDEBAR --}}
    <div class="sidebar">

        <div class="sidebar-header">
            <div class="sidebar-title">Titik Evakuasi</div>
            <div class="sidebar-count">
                {{ $titikEvakuasi->count() }}
                <span>lokasi tsunami</span>
            </div>
        </div>

        <div class="sidebar-list">
            @forelse($titikEvakuasi as $evak)
            <div class="evak-item"
                 onclick="focusMarker({{ $evak->latitude }}, {{ $evak->longitude }}, '{{ addslashes($evak->nama_tempat) }}')">
                <div class="evak-name">🏕 {{ $evak->nama_tempat }}</div>
                <div class="evak-meta">{{ $evak->ancaman->nama_ancaman ?? '-' }}</div>
                <div class="evak-badges">
                    <span class="badge {{ $evak->status == 'aktif' ? 'badge-aktif' : 'badge-nonaktif' }}">
                        {{ strtoupper($evak->status) }}
                    </span>
                    <span class="badge badge-kapasitas">
                        Kap: {{ number_format($evak->kapasitas) }}
                    </span>
                </div>
            </div>
            @empty
            <div style="text-align:center;padding:30px 10px;color:#4a6080;font-size:11px">
                <div style="font-size:24px;margin-bottom:8px">🏕</div>
                Belum ada titik evakuasi tsunami.
            </div>
            @endforelse
        </div>

        {{-- LEGEND --}}
        <div class="sidebar-legend">
            <div class="legend-title">Keterangan</div>
            <div class="legend-item">
                <div class="legend-dot" style="background:#22c55e"></div>
                Titik Evakuasi Aktif
            </div>
            <div class="legend-item">
                <div class="legend-dot" style="background:#ef4444"></div>
                Tidak Aktif
            </div>
        </div>

    </div>

    {{-- MAP --}}
    <div id="map-evakuasi"></div>

</div>

<script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
<script>

// Peta utama
var map = L.map('map-evakuasi').setView([-0.9, 100.4], 10);

L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    attribution: 'Leaflet | &copy; OpenStreetMap contributors'
}).addTo(map);

// Icon evakuasi
var evakuasiIcon = L.icon({
    iconUrl: 'https://cdn-icons-png.flaticon.com/512/684/684908.png',
    iconSize: [38, 38],
    iconAnchor: [19, 38],
    popupAnchor: [0, -30]
});

// Simpan referensi marker untuk focusMarker()
var markers = {};

@foreach($titikEvakuasi as $evak)
    @if($evak->latitude && $evak->longitude)

    markers['{{ $evak->id }}'] = L.marker(
        [{{ $evak->latitude }}, {{ $evak->longitude }}],
        { icon: evakuasiIcon }
    )
    .addTo(map)
    .bindPopup(`
        <div style="min-width:210px;font-family:'Segoe UI',sans-serif">
            <h4 style="margin:0 0 6px;color:#111">🏕 {{ $evak->nama_tempat }}</h4>

            <p style="margin:3px 0;font-size:12px">
                <b>Ancaman:</b> {{ $evak->ancaman->nama_ancaman ?? '-' }}
            </p>

            <p style="margin:3px 0;font-size:12px">
                <b>Kapasitas:</b> {{ number_format($evak->kapasitas) }} jiwa
            </p>

            <p style="margin:3px 0;font-size:12px">
                <b>Alamat:</b> {{ $evak->alamat ?? 'Tidak tersedia' }}
            </p>

            <p style="margin:3px 0;font-size:12px">
                <b>Status:</b>
                <span style="
                    padding:2px 7px;border-radius:5px;color:white;font-size:11px;
                    background:{{ $evak->status == 'aktif' ? '#22c55e' : '#ef4444' }};
                ">{{ strtoupper($evak->status) }}</span>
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

// Fungsi zoom ke marker saat klik sidebar
function focusMarker(lat, lng, nama) {
    map.setView([lat, lng], 15, { animate: true });
    // Buka popup marker yang cocok
    map.eachLayer(function(layer) {
        if (layer instanceof L.Marker) {
            var pos = layer.getLatLng();
            if (Math.abs(pos.lat - lat) < 0.0001 && Math.abs(pos.lng - lng) < 0.0001) {
                layer.openPopup();
            }
        }
    });
}

</script>
</body>
</html>