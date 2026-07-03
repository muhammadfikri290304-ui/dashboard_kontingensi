<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Peta Interaktif Tsunami</title>
    <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css"/>
    <link rel="stylesheet" href="{{ asset('asset/css/sigab-public.css') }}">
    <script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
    <style>
        body { margin: 0; }
        #map { width: 100%; height: 100vh; }
        .map-topbar {
            position: absolute;
            top: 15px;
            left: 15px;
            z-index: 1000;
            background: rgba(255,255,255,0.95);
            padding: 12px 16px;
            border-radius: 10px;
            border: 1px solid #bfdbfe;
            box-shadow: 0 4px 16px rgba(37,99,235,0.1);
            color: #0f172a;
        }
        .map-topbar h3 {
            margin: 0 0 4px;
            color: #2563eb;
            font-size: 15px;
        }
        .map-topbar .sub { font-size: 12px; color: #64748b; }
        .map-topbar .btn {
            display: inline-block;
            margin-top: 10px;
            color: #2563eb;
            text-decoration: none;
            font-size: 12px;
            font-weight: 600;
            padding: 5px 12px;
            background: #eff6ff;
            border: 1px solid #bfdbfe;
            border-radius: 6px;
        }
        .map-topbar .btn:hover { background: #dbeafe; }
    </style>
</head>
<body>

<div class="map-topbar">
    <h3>Peta Rawan Tsunami</h3>
    <div class="sub">{{ $ancaman->nama_ancaman }}</div>
    <a href="{{ url()->previous() }}" class="btn">← Kembali Dashboard</a>
</div>

<div id="map"></div>

<script>
    const map = L.map('map').setView([-0.9471, 100.4172], 8);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap'
    }).addTo(map);

    @foreach($petaRawans as $lokasi)
        L.circleMarker([
            {{ $lokasi->latitude }},
            {{ $lokasi->longitude }}
        ],{
            radius: 10,
            color: '{{ $lokasi->warna_marker ?? "#ef4444" }}',
            fillOpacity: 0.8
        })
        .addTo(map)
        .bindPopup(`
            <b>{{ $lokasi->nama_lokasi }}</b><br>
            Risiko: {{ strtoupper($lokasi->level_risiko) }}
        `);
    @endforeach
</script>

</body>
</html>
