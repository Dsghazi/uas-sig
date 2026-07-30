<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>SIG Pemetaan Rute Manual & Otomatis</title>

    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <link rel="stylesheet" href="https://unpkg.com/leaflet-routing-machine@latest/dist/leaflet-routing-machine.css" />
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11.7.3/dist/sweetalert2.min.css" rel="stylesheet">

    <style>
        :root {
            --sidebar-w: 360px;
            --sidebar-bg: rgba(255, 255, 255, .98);
            --shadow: 0 20px 50px rgba(0, 0, 0, .18);
            --line: #dce3ea;
            --primary: #3498db;
            --success: #2ecc71;
            --danger: #e74c3c;
            --warning: #f39c12;
            --dark: #34495e;
        }

        * {
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            overflow: hidden;
            background: #eef3f8;
        }

        #map {
            height: 100vh;
            width: 100vw;
            z-index: 1;
            cursor: crosshair;
        }

        .menu-toggle {
            position: fixed;
            top: 18px;
            left: 18px;
            width: 48px;
            height: 48px;
            z-index: 11000;
            background: linear-gradient(145deg, #2c3e50, #1f2d3a);
            color: white;
            border: none;
            border-radius: 14px;
            cursor: pointer;
            font-size: 1.45em;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.22);
            transition: 0.22s ease;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 0;
            backdrop-filter: blur(6px);
        }

        .menu-toggle:hover {
            transform: translateY(-1px) scale(1.03);
        }

        .sidebar {
            position: fixed;
            top: 0;
            left: calc(var(--sidebar-w) * -1 - 20px);
            width: var(--sidebar-w);
            max-width: calc(100vw - 24px);
            height: 100vh;
            background: var(--sidebar-bg);
            backdrop-filter: blur(10px);
            z-index: 10000;
            transition: left 0.32s cubic-bezier(.2, .8, .2, 1);
            box-shadow: 8px 0 30px rgba(0, 0, 0, .18);
            padding: 78px 18px 18px 18px;
            overflow-y: auto;
            border-right: 1px solid rgba(0, 0, 0, .04);
        }

        .sidebar.active {
            left: 0;
        }

        .sidebar::-webkit-scrollbar {
            width: 8px;
        }

        .sidebar::-webkit-scrollbar-track {
            background: transparent;
        }

        .sidebar::-webkit-scrollbar-thumb {
            background: #c8d1db;
            border-radius: 10px;
        }

        .form-group {
            margin-bottom: 15px;
            padding: 14px;
            border-radius: 14px;
            border: 1px solid rgba(0, 0, 0, .06);
            background: #fff;
            box-shadow: 0 4px 12px rgba(0, 0, 0, .04);
        }

        .form-group label {
            display: block;
            margin-bottom: 6px;
            font-weight: 700;
            font-size: 0.92em;
            color: #243447;
        }

        input,
        select {
            width: 100%;
            padding: 11px 12px;
            border-radius: 10px;
            border: 1px solid #cfd8e3;
            outline: none;
            background: #fff;
            transition: 0.2s;
        }

        input:focus,
        select:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(52, 152, 219, .12);
        }

        button {
            cursor: pointer;
            border: none;
            padding: 12px;
            border-radius: 10px;
            font-weight: 700;
            width: 100%;
            margin-bottom: 8px;
            transition: 0.2s;
        }

        button:hover {
            transform: translateY(-1px);
        }

        .btn-primary {
            background: var(--primary);
            color: white;
        }

        .btn-primary:hover {
            background: #2d86c0;
        }

        .btn-success {
            background: var(--success);
            color: white;
        }

        .btn-success:hover {
            background: #25b861;
        }

        .btn-danger {
            background: var(--danger);
            color: white;
        }

        .btn-danger:hover {
            background: #c53a2e;
        }

        .btn-warning {
            background: var(--warning);
            color: white;
        }

        .btn-warning:hover {
            background: #d68910;
        }

        .btn-dark {
            background: var(--dark);
            color: white;
        }

        .btn-dark:hover {
            background: #2c3e50;
        }

        .info-box {
            background: linear-gradient(180deg, #eef7fb, #e8f4f8);
            padding: 15px;
            border-left: 4px solid var(--primary);
            border-radius: 12px;
            margin-top: 15px;
            font-size: 0.88em;
            line-height: 1.55;
        }

        hr {
            border: 0;
            border-top: 1px solid #e5e9ef;
            margin: 16px 0;
        }

        .vertex-icon {
            cursor: grab !important;
        }

        .vertex-icon:active {
            cursor: grabbing !important;
        }

        #routeFilter {
            background-color: #f8f9fa;
            border: 2px solid #3498db;
            cursor: pointer;
            font-weight: bold;
        }

        .leaflet-routing-container,
        .leaflet-routing-alt,
        .leaflet-routing-geocoders,
        .leaflet-routing-collapse-btn {
            display: none !important;
        }

        .leaflet-routing-container::-webkit-scrollbar {
            width: 8px;
        }

        .leaflet-routing-container::-webkit-scrollbar-thumb {
            background: #cfd9e6;
            border-radius: 20px;
        }

        .leaflet-routing-alt {
            max-height: none !important;
        }

        .leaflet-routing-alt h2 {
            font-size: 1rem;
            color: #2c3e50;
            margin-bottom: 10px;
            border-bottom: 1px solid #ecf0f1;
            padding-bottom: 8px;
        }

        .leaflet-routing-alt table {
            width: 100%;
            border-collapse: collapse;
        }

        .leaflet-routing-alt tr {
            transition: 0.2s ease;
            border-radius: 12px;
        }

        .leaflet-routing-alt tr:hover {
            background: #f4f9ff;
            transform: scale(1.01);
        }

        .leaflet-routing-alt td {
            padding: 10px 8px;
            font-size: 0.92rem;
            vertical-align: top;
        }

        .leaflet-routing-icon {
            transform: scale(1.15);
        }

        .leaflet-routing-geocoders {
            display: none !important;
        }

        .leaflet-routing-collapse-btn {
            display: none !important;
        }

        #routeStatsCard {
            position: fixed;
            top: 18px;
            left: 50%;
            transform: translateX(-50%);
            z-index: 6000;

            display: flex;
            align-items: center;
            gap: 18px;

            background: rgba(255, 255, 255, 0.94);
            backdrop-filter: blur(14px);

            border-radius: 22px;
            padding: 16px 22px;

            box-shadow:
                0 10px 30px rgba(0, 0, 0, 0.14),
                inset 0 1px 0 rgba(255, 255, 255, 0.7);

            border: 1px solid rgba(255, 255, 255, 0.7);
        }

        .stats-item span {
            font-size: 0.8rem;
            color: #7f8c8d;
            display: block;
            margin-bottom: 4px;
        }

        .stats-item h2 {
            margin: 0;
            font-size: 1.35rem;
            color: #2c3e50;
        }

        .stats-divider {
            width: 1px;
            height: 45px;
            background: #dfe6e9;
        }

        @media (max-width:768px) {
            :root {
                --sidebar-w: min(92vw, 360px);
            }

            .sidebar {
                padding-top: 74px;
                border-radius: 0 18px 18px 0;
            }

            .leaflet-routing-container {
                top: auto !important;
                bottom: 16px;
                left: 12px;
                right: 12px;
                width: auto;
                max-height: 35vh;
            }

            #routeStatsCard {
                left: 50%;
                right: auto;
                top: 70px;
                transform: translateX(-50%);
                justify-content: space-between;
                width: calc(100vw - 24px);
                max-width: 360px;
            }
        }
    </style>
</head>

<body>
    <button class="menu-toggle" onclick="toggleSidebar()">☰</button>

    <div class="sidebar" id="mySidebar">
        <input type="hidden" id="editRouteId" value="">
        <input type="hidden" id="editRouteName" value="">
        <input type="hidden" id="editRouteCategory" value="">

        <div class="form-group" style="background: linear-gradient(180deg,#f3f9ff,#eaf2f8); border-color:#bde0fe;">
            <label style="font-size: 1.05em; color: #2c3e50;">🔍 Cari & Hitung Jarak Rute</label>
            <input type="text" id="searchDari" placeholder="📍 Dari Kota... (Cth: Jombang)"
                style="margin-bottom: 8px;">
            <input type="text" id="searchKe" placeholder="🏁 Ke Kota... (Cth: Ploso)" style="margin-bottom: 8px;">
            <button class="btn-dark" onclick="searchAndCalculate()">🚀 Temukan & Kalkulasi Jarak</button>
        </div>

        <div id="editMapPanel" class="form-group"
            style="display:none; background: #fff8e8; border: 1px dashed #f39c12;">
            <label style="font-size: 1.05em; color: #d35400;">🗺️ Mode Editor Aktif</label>
            <div id="editDistanceInfo"
                style="font-size: 0.95em; color: #2980b9; font-weight: bold; margin-bottom: 12px; background: white; padding: 10px; border-radius: 10px; border: 1px solid #dde6ef; text-align: center;">
                📏 Jarak: 0.00 km</div>
            <button class="btn-success" onclick="saveMapEdit()">💾 Simpan Perubahan Jalur</button>
            <button class="btn-danger" onclick="cancelMapEdit()">❌ Batal Edit</button>
        </div>

        <div id="createPanel" class="form-group"
            style="background: linear-gradient(180deg,#f3f9ff,#eaf2f8); border-color:#bde0fe;">
            <label style="font-size: 1.05em; color: #2c3e50;">✍️ Buat Rute Baru</label>

            <label style="font-size: 0.85em; color: #34495e;">Metode Penggambaran Peta:</label>
            <select id="creationMode" onchange="switchCreationMode()"
                style="margin-bottom: 12px; background: #fff; font-weight: bold; border: 2px solid #2ecc71;">
                <option value="manual">🖊️ Gambar Garis Manual (Titik per Titik)</option>
                <option value="automatic">🤖 Jalur Otomatis (Klik Awal & Tujuan)</option>
            </select>

            <select id="saveMode" onchange="toggleSaveMode()"
                style="margin-bottom: 8px; background: #fff; font-weight: bold; border: 1px solid #3498db;">
                <option value="new">🌟 Buat Kelompok Rute Baru</option>
                <option value="existing">➕ Tambah ke Kelompok Lama</option>
            </select>

            <div id="newRouteInputs">
                <input type="text" id="inputDari" placeholder="📍 Dari (Cth: Jombang)" style="margin-bottom: 8px;">
                <input type="text" id="inputKe" placeholder="🏁 Ke (Cth: Ploso)" style="margin-bottom: 8px;">
            </div>

            <select id="existingRouteName"
                style="margin-bottom: 8px; display: none; background: #fdf2e9; border: 1px solid #e67e22;">
                <option value="">-- Pilih Rute yang Sudah Ada --</option>
                @foreach ($groupedRoutes as $baseName => $versions)
                    <option value="{{ $baseName }}">{{ $baseName }}</option>
                @endforeach
            </select>

            <select id="routeCategory" style="margin-bottom: 8px; font-weight:bold; border: 2px solid #e74c3c;">
                <option value="utama">Rute Utama (Biru)</option>
                <option value="alternatif">Rute Alternatif (Orange)</option>
            </select>

            <div id="route-info"
                style="font-size: 0.88em; color: #c0392b; font-weight: bold; margin-bottom: 10px; background: white; padding: 10px; border-radius: 10px; border: 1px solid #dde6ef; text-align: center;">
                Belum ada titik tergambar.
            </div>

            <button class="btn-success" onclick="saveRoute()">💾 Simpan Rute</button>
            <button class="btn-danger" onclick="resetDrawing()">❌ Bersihkan Garis</button>
            <button class="btn-warning" id="btnUndo" onclick="undoLastPoint()"
                style="display: none; margin-top: 8px; color: #fff;">↩️ Hapus Titik Terakhir</button>
        </div>

        <button id="btnGPS" class="btn-primary" onclick="toggleTracking()"
            style="font-size: 1.05em; border: 2px solid #2980b9;">📡 GPS Live: OFF</button>
        <hr>

        <div id="listPanel" class="form-group">
            <label>🗂️ Daftar Rute Tersimpan</label>
            <select id="routeFilter" onchange="handleRouteSelection(this.value)">
                <option value="">-- 🔽 Pilih Rute / Konfigurasi --</option>
                <option value="all">👁️ TAMPILKAN SEMUA RUTE</option>
                @foreach ($groupedRoutes as $baseName => $versions)
                    <optgroup label="📍 {{ $baseName }}">
                        <option value="group_{{ implode(',', $versions->pluck('id')->toArray()) }}">↳ 🗺️ Tampilkan
                            Seluruh Variasi</option>
                        @foreach ($versions as $v)
                            <option value="{{ $v->id }}">↳ Jalur {{ ucfirst($v->category) }}</option>
                        @endforeach
                    </optgroup>
                @endforeach
            </select>
        </div>

        <div id="actionButtons" style="display: none; gap: 8px; flex-direction: column;">
            <button id="btnEditLanjutan" type="button" class="btn-warning" onclick="editRoute()">⚙️ Edit Mode
                Lanjutan</button>
            <button type="button" class="btn-danger" onclick="deleteSelectedRoute()">🗑️ Hapus Rute</button>
        </div>

        <hr>

        <div class="info-box">
            <b>Status Syarat (Poin 6):</b><br>
            Utama: <b>{{ $utamaCount }}</b> | Alternatif: <b>{{ $alternatifCount }}</b> <br>
            @if ($utamaCount >= 1 && $alternatifCount >= 2)
                <span style="color: #27ae60; font-weight: bold;">✅ Syarat Terpenuhi!</span>
            @else
                <span style="color: #c0392b; font-weight: bold;">❌ Syarat Belum Terpenuhi</span>
            @endif
        </div>
    </div>

    <div id="routeStatsCard">
        <div class="stats-item">
            <span>📏 Total Jarak</span>
            <h2 id="totalDistance">0 km</h2>
        </div>

        <div class="stats-divider"></div>

        <div class="stats-item">
            <span>⏱️ Estimasi</span>
            <h2 id="estimatedTime">0 menit</h2>
        </div>
    </div>

    <div id="map"></div>

    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script src="https://unpkg.com/leaflet-routing-machine@latest/dist/leaflet-routing-machine.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        // ==========================================
        // INIT MAP
        // ==========================================
        const map = L.map('map', {
            zoomControl: false
        }).setView([-7.546, 112.233], 12);

        L.tileLayer('https://{s}.basemaps.cartocdn.com/light_all/{z}/{x}/{y}{r}.png', {
            attribution: '&copy; OpenStreetMap & CartoDB',
            subdomains: 'abcd',
            maxZoom: 20
        }).addTo(map);

        L.control.zoom({
            position: 'bottomright'
        }).addTo(map);

        function toggleSidebar() {
            document.getElementById('mySidebar').classList.toggle('active');
            setTimeout(() => map.invalidateSize(), 350);
        }

        // ==========================================
        // GLOBAL STATE
        // ==========================================
        let currentCoordinates = [];
        let tempPolyline = null;
        let drawingLayer = L.layerGroup().addTo(map);
        let routeLayerGroup = L.layerGroup().addTo(map);
        let layerAlternatifGaib = L.layerGroup().addTo(map);
        let routingControl = null;
        let routeLayers = {};
        let ruteMassal = [];
        let currentSelectedDeleteIds = [];
        let isEditMode = false;
        let editMarkers = [];
        let isTracking = false;
        let isRerouting = false;
        let isFetchingAlternatives = false;
        let isRouteLoading = false;
        let lastRerouteTime = 0;
        const REROUTE_COOLDOWN = 10000;
        const MAX_ALT_MULTIPLIER = 1.35;
        let userMarker = null;
        let userAccuracyCircle = null;

        const existingRoutes = @json($routes);

        const iconUserLive = L.icon({
            iconUrl: 'https://cdn-icons-png.flaticon.com/512/741/741407.png',
            iconSize: [40, 40],
            iconAnchor: [20, 20],
            popupAnchor: [0, -20]
        });

        const vertexIcon = L.divIcon({
            className: 'vertex-icon',
            html: '<div style="width:14px; height:14px; background:#e056fd; border:2px solid white; border-radius:50%; box-shadow:0 0 5px rgba(0,0,0,0.5);"></div>',
            iconSize: [14, 14],
            iconAnchor: [7, 7]
        });

        function safeNodes(route) {
            return route?.nodes || route?.node || [];
        }

        function calculateTotalDistance(coordsArray) {
            if (!coordsArray || coordsArray.length < 2) return '0.00';
            let totalMeters = 0;
            for (let i = 0; i < coordsArray.length - 1; i++) {
                totalMeters += L.latLng(coordsArray[i]).distanceTo(L.latLng(coordsArray[i + 1]));
            }
            return (totalMeters / 1000).toFixed(2);
        }

        function calculateEstimatedTime(distanceKm) {
            const averageSpeed = 40;
            const timeHours = distanceKm / averageSpeed;
            const totalMinutes = Math.round(timeHours * 60);

            if (totalMinutes < 60) {
                return `${totalMinutes} menit`;
            }

            const hours = Math.floor(totalMinutes / 60);
            const minutes = totalMinutes % 60;
            return `${hours} jam ${minutes} menit`;
        }

        function updateRouteStats(distanceMeters, durationSeconds = null) {
            const distanceKm = (distanceMeters / 1000).toFixed(2);
            document.getElementById('totalDistance').innerHTML = `${distanceKm} km`;

            if (durationSeconds && durationSeconds > 0) {
                const minutes = Math.round(durationSeconds / 60);
                if (minutes < 60) {
                    document.getElementById('estimatedTime').innerHTML = `${minutes} menit`;
                } else {
                    const hours = Math.floor(minutes / 60);
                    const rem = minutes % 60;
                    document.getElementById('estimatedTime').innerHTML = `${hours} jam ${rem} menit`;
                }
            } else {
                document.getElementById('estimatedTime').innerHTML = calculateEstimatedTime(parseFloat(distanceKm));
            }
        }

        function updateRouteStatsFromKm(distanceKm) {
            document.getElementById('totalDistance').innerHTML = `${distanceKm} km`;
            document.getElementById('estimatedTime').innerHTML = calculateEstimatedTime(parseFloat(distanceKm));
        }

        // ==========================================
        // RENDER SAVED ROUTES
        // ==========================================
        existingRoutes.forEach(route => {
            const routeNodes = safeNodes(route);
            if (!routeNodes.length) return;

            const latlngs = routeNodes.map(n => [parseFloat(n.latitude), parseFloat(n.longitude)]);
            const isUtama = route.category === 'utama';
            const routeColor = isUtama ? '#2980b9' : '#e67e22';
            const routeDash = isUtama ? '' : '10, 10';
            const distanceKm = calculateTotalDistance(latlngs);

            const pointsGroup = L.layerGroup();
            if (latlngs.length <= 30) {
                latlngs.forEach(coord => {
                    pointsGroup.addLayer(L.circleMarker(coord, {
                        radius: 5,
                        fillColor: 'white',
                        color: routeColor,
                        weight: 2,
                        fillOpacity: 1
                    }));
                });
            } else {
                pointsGroup.addLayer(L.circleMarker(latlngs[0], {
                    radius: 6,
                    fillColor: 'white',
                    color: '#2ecc71',
                    weight: 3,
                    fillOpacity: 1
                }));
                pointsGroup.addLayer(L.circleMarker(latlngs[latlngs.length - 1], {
                    radius: 6,
                    fillColor: 'white',
                    color: '#e74c3c',
                    weight: 3,
                    fillOpacity: 1
                }));
            }

            const polylineShadow = L.polyline(latlngs, {
                color: '#000',
                weight: 10,
                opacity: 0.15
            });

            const polyline = L.polyline(latlngs, {
                color: routeColor,
                weight: 5,
                opacity: 1,
                dashArray: routeDash
            }).bindPopup(
                `<b>${route.name}</b><br>Kategori: ${route.category}<br>📏 Jarak: <b>${distanceKm} km</b>`);

            routeLayers[route.id] = L.layerGroup([
                polylineShadow,
                polyline,
                pointsGroup
            ]);
        });

        // ==========================================
        // SEARCH
        // ==========================================
        function searchAndCalculate() {
            const dari = document.getElementById('searchDari').value.toLowerCase().trim();
            const ke = document.getElementById('searchKe').value.toLowerCase().trim();
            if (!dari || !ke) return Swal.fire('Perhatian', 'Isi nama kota asal (Dari) dan tujuan (Ke)!', 'warning');

            const foundRouteIds = [];
            let resultHtml = `<div style="text-align:left; font-size:0.9em; margin-top:10px;">`;

            existingRoutes.forEach(route => {
                const name = String(route.name || '').toLowerCase();
                if (name.includes(dari) && name.includes(ke)) {
                    foundRouteIds.push(route.id);
                    const coords = safeNodes(route).map(n => ({
                        lat: parseFloat(n.latitude),
                        lng: parseFloat(n.longitude)
                    }));
                    const color = route.category === 'utama' ? '#2980b9' : '#e67e22';
                    resultHtml +=
                        `<div style="padding:8px; border-left:4px solid ${color}; background:#f9f9f9; margin-bottom:6px; border-radius:8px;"><b>${route.name}</b> (${String(route.category || '').toUpperCase()})<br>📏 Total Jarak: <b>${calculateTotalDistance(coords)} km</b></div>`;
                }
            });

            resultHtml += `</div>`;

            if (foundRouteIds.length > 0) {
                showRouteGroup(foundRouteIds);
                Swal.fire({
                    title: '✅ Rute Ditemukan!',
                    html: `Sistem menemukan <b>${foundRouteIds.length} variasi jalur</b>:<br>${resultHtml}`,
                    icon: 'success'
                });
            } else {
                Swal.fire('Tidak Ditemukan', 'Belum ada rute tersimpan.', 'error');
            }
        }

        // ==========================================
        // CREATION MODE
        // ==========================================
        function switchCreationMode() {
            resetDrawing();
            const mode = document.getElementById('creationMode').value;
            if (mode === 'automatic') {
                Swal.fire('Mode Otomatis', 'Klik <b>Titik Awal</b> lalu <b>Titik Tujuan</b>.', 'info');
                document.getElementById('btnUndo').style.display = 'none';
            } else {
                Swal.fire('Mode Manual', 'Klik titik-titik di peta untuk menggambar garis.', 'info');
            }
        }

        function toggleSaveMode() {
            const mode = document.getElementById('saveMode').value;
            document.getElementById('newRouteInputs').style.display = mode === 'new' ? 'block' : 'none';
            document.getElementById('existingRouteName').style.display = mode === 'new' ? 'none' : 'block';
        }

        // ==========================================
        // MAP CLICK
        // ==========================================
        map.on('click', function(e) {
            const lat = e.latlng.lat;
            const lng = e.latlng.lng;

            if (isEditMode) {
                currentCoordinates.push({
                    lat,
                    lng
                });
                createDraggableMarker(lat, lng, currentCoordinates.length - 1);
                tempPolyline.setLatLngs(currentCoordinates.map(c => [c.lat, c.lng]));
                return;
            }

            const mode = document.getElementById('creationMode').value;

            if (mode === 'manual') {
                currentCoordinates.push({
                    lat,
                    lng
                });
                L.circleMarker([lat, lng], {
                    radius: 6,
                    color: '#e74c3c',
                    fillColor: 'white',
                    fillOpacity: 1,
                    weight: 2
                }).addTo(drawingLayer);
                if (tempPolyline) drawingLayer.removeLayer(tempPolyline);
                tempPolyline = L.polyline(currentCoordinates.map(c => [c.lat, c.lng]), {
                    color: '#e74c3c',
                    dashArray: '8, 8',
                    weight: 4
                }).addTo(drawingLayer);
                tampilkanInfoPembuatan(lat, lng, calculateTotalDistance(currentCoordinates));
                updateRouteStatsFromKm(parseFloat(calculateTotalDistance(currentCoordinates)));
                document.getElementById('btnUndo').style.display = 'block';
            } else if (mode === 'automatic') {
                if (currentCoordinates.length >= 2) return Swal.fire('Limit Titik',
                    'Hanya perlu 2 titik. Klik Bersihkan Garis untuk mengulang.', 'warning');
                currentCoordinates.push({
                    lat,
                    lng
                });
                L.circleMarker([lat, lng], {
                        radius: 8,
                        color: '#3498db',
                        fillColor: 'white',
                        fillOpacity: 1,
                        weight: 3
                    }).addTo(drawingLayer).bindPopup(`Titik ${currentCoordinates.length === 1 ? 'Awal' : 'Tujuan'}`)
                    .openPopup();
                if (currentCoordinates.length === 2) {
                    Swal.fire({
                        title: 'Menghitung Rute...',
                        text: 'Menghubungi server OSRM...',
                        allowOutsideClick: false,
                        didOpen: () => Swal.showLoading()
                    });
                    jalankanRoutingOtomatis();
                }
            }
        });

        // ==========================================
        // ROUTE DISTANCE / OFF ROUTE
        // ==========================================
        function distancePointToSegmentMeters(point, segmentStart, segmentEnd) {
            const toRad = deg => (deg * Math.PI) / 180;
            const R = 6371000;
            const lat1 = toRad(segmentStart.lat),
                lat2 = toRad(segmentEnd.lat),
                lat3 = toRad(point.lat);
            const x1 = toRad(segmentStart.lng) * Math.cos(lat1),
                y1 = lat1;
            const x2 = toRad(segmentEnd.lng) * Math.cos(lat2),
                y2 = lat2;
            const x3 = toRad(point.lng) * Math.cos(lat3),
                y3 = lat3;
            const dx = x2 - x1,
                dy = y2 - y1;
            if (dx === 0 && dy === 0) return map.distance([point.lat, point.lng], [segmentStart.lat, segmentStart.lng]);
            let t = (((x3 - x1) * dx + (y3 - y1) * dy) / (dx * dx + dy * dy));
            t = Math.max(0, Math.min(1, t));
            const projX = x1 + t * dx,
                projY = y1 + t * dy;
            const dLat = projY - y3,
                dLng = projX - x3;
            return Math.sqrt(dLat * dLat + dLng * dLng) * R;
        }

        function isUserOffRoute(userPos, routeCoords) {
            if (!routeCoords || routeCoords.length < 2) return false;
            let minDistance = Infinity;
            for (let i = 0; i < routeCoords.length - 1; i++) {
                const dist = distancePointToSegmentMeters(userPos, routeCoords[i], routeCoords[i + 1]);
                if (dist < minDistance) minDistance = dist;
            }
            return minDistance > 80;
        }

        function updateUserMarker(latlng, accuracy) {
            const radius = Math.max(accuracy / 2, 10);
            if (!userMarker) {
                userMarker = L.marker(latlng, {
                    icon: iconUserLive
                }).addTo(map);
                userAccuracyCircle = L.circle(latlng, {
                    radius,
                    color: '#3498db',
                    fillColor: '#3498db',
                    fillOpacity: 0.15
                }).addTo(map);
            } else {
                userMarker.setLatLng(latlng);
                userAccuracyCircle.setLatLng(latlng);
                userAccuracyCircle.setRadius(radius);
            }
        }

        // ==========================================
        // GPS EVENTS
        // ==========================================
        map.on('locationfound', function(e) {
            Swal.close();
            updateUserMarker(e.latlng, e.accuracy);
            if (isTracking) map.panTo(e.latlng);

            if (!isTracking || isRerouting || isRouteLoading) return;
            if (!ruteMassal.length || !ruteMassal[0] || !ruteMassal[0].coordinates) return;

            const now = Date.now();
            if (now - lastRerouteTime < REROUTE_COOLDOWN) return;

            if (isUserOffRoute(e.latlng, ruteMassal[0].coordinates)) {
                isRerouting = true;
                lastRerouteTime = now;

                Swal.fire({
                    toast: true,
                    position: 'top-end',
                    showConfirmButton: false,
                    timer: 2500,
                    icon: 'warning',
                    title: 'Keluar jalur! Menghitung ulang...'
                });

                if (currentCoordinates.length >= 2) {
                    currentCoordinates[0] = {
                        lat: e.latlng.lat,
                        lng: e.latlng.lng
                    };
                    jalankanRoutingOtomatis(e.latlng.lat, e.latlng.lng);
                }

                setTimeout(() => {
                    isRerouting = false;
                }, 3500);
            }
        });

        map.on('locationerror', function() {
            Swal.fire({
                toast: true,
                position: 'top-end',
                icon: 'warning',
                title: 'GPS gagal diakses',
                timer: 2500,
                showConfirmButton: false
            });
            stopTracking();
        });

        // ==========================================
        // GPS CONTROL
        // ==========================================
        function startTracking() {
            if (isTracking) return;
            map.locate({
                setView: true,
                watch: true,
                maxZoom: 16,
                enableHighAccuracy: true
            });
            isTracking = true;
            const btn = document.getElementById('btnGPS');
            btn.innerHTML = '🛑 Hentikan GPS (Live)';
            btn.classList.replace('btn-primary', 'btn-danger');
            Swal.fire({
                toast: true,
                position: 'top-end',
                icon: 'info',
                title: 'GPS aktif',
                timer: 2500,
                showConfirmButton: false
            });
        }

        function stopTracking() {
            if (!isTracking) return;
            map.stopLocate();
            if (userMarker) {
                map.removeLayer(userMarker);
                map.removeLayer(userAccuracyCircle);
                userMarker = null;
                userAccuracyCircle = null;
            }
            isTracking = false;
            const btn = document.getElementById('btnGPS');
            btn.innerHTML = '📡 GPS Live: OFF';
            btn.classList.replace('btn-danger', 'btn-primary');
        }

        function toggleTracking() {
            if (!isTracking) startTracking();
            else stopTracking();
        }

        // ==========================================
        // ROUTING
        // ==========================================
        async function jalankanRoutingOtomatis(latStart = null, lngStart = null) {
            if (routingControl) {
                map.removeControl(routingControl);
                routingControl = null;
            }

            layerAlternatifGaib.clearLayers();
            ruteMassal = [];
            isFetchingAlternatives = false;

            if (latStart !== null && lngStart !== null) {
                currentCoordinates[0] = {
                    lat: latStart,
                    lng: lngStart
                };
            }

            if (currentCoordinates.length < 2) {
                Swal.fire('Perhatian', 'Titik awal dan tujuan belum lengkap.', 'warning');
                return;
            }

            const latA = currentCoordinates[0].lat;
            const lngA = currentCoordinates[0].lng;
            const latB = currentCoordinates[1].lat;
            const lngB = currentCoordinates[1].lng;

            isRouteLoading = true;

            Swal.fire({
                title: 'Menghitung Rute...',
                text: 'Menghubungi server OSRM...',
                allowOutsideClick: false,
                didOpen: () => Swal.showLoading()
            });

            routingControl = L.Routing.control({
                waypoints: [
                    L.latLng(latA, lngA),
                    L.latLng(latB, lngB)
                ],
                showAlternatives: false,
                routeWhileDragging: false,
                createMarker: function() {
                    return null;
                },
                lineOptions: {
                    styles: [{
                            color: '#1f2937',
                            opacity: 0.25,
                            weight: 12
                        },
                        {
                            color: '#ffffff',
                            opacity: 0.9,
                            weight: 7
                        },
                        {
                            color: '#2563eb',
                            opacity: 1,
                            weight: 5
                        }
                    ]
                }
            }).addTo(map);

            routingControl.on('routesfound', async function(e) {
                const routeUtama = e.routes[0];
                const coordsUtama = routeUtama.coordinates.map(c => ({
                    lat: c.lat,
                    lng: c.lng
                }));

                ruteMassal[0] = {
                    category: 'utama',
                    coordinates: coordsUtama,
                    distance: routeUtama.distance
                };

                updateRouteStats(routeUtama.distance, routeUtama.summary ? routeUtama.summary.totalTime :
                    null);

                Swal.close();
                isRouteLoading = false;

                await cariAlternatifCerdas(latA, lngA, latB, lngB, routeUtama.distance);

                startTracking();
            });

            routingControl.on('routingerror', function() {
                Swal.close();
                isRouteLoading = false;
                Swal.fire('Error', 'Gagal menemukan rute.', 'error');
                resetDrawing();
            });
        }

        function drawAlternativeRoute(coords, index) {
            const latLngs = coords.map(c => [c.lat, c.lng]);
            const color = index === 1 ? '#e67e22' : '#d35400';
            const dashArray = index === 1 ? '10,10' : '6,8';
            L.polyline(latLngs, {
                color: 'white',
                opacity: 0.9,
                weight: 8
            }).addTo(layerAlternatifGaib);
            L.polyline(latLngs, {
                color,
                opacity: 0.95,
                weight: 4,
                dashArray
            }).addTo(layerAlternatifGaib);
        }

        function buildPhantomCandidates(latA, lngA, latB, lngB) {
            const midLat = (latA + latB) / 2;
            const midLng = (lngA + lngB) / 2;
            const dx = latB - latA;
            const dy = lngB - lngA;
            const routeDistance = map.distance([latA, lngA], [latB, lngB]);
            const offsetMeters = Math.max(150, Math.min(routeDistance * 0.04, 700));

            const latScale = 1 / 111320;
            const lngScale = 1 / (111320 * Math.cos(midLat * Math.PI / 180) || 1);

            const perpLat = -dy;
            const perpLng = dx;
            const norm = Math.sqrt(perpLat * perpLat + perpLng * perpLng) || 1;

            const unitLat = perpLat / norm;
            const unitLng = perpLng / norm;

            const offsetLat1 = unitLat * offsetMeters * latScale;
            const offsetLng1 = unitLng * offsetMeters * lngScale;

            const offsetLat2 = unitLat * (offsetMeters * 1.4) * latScale;
            const offsetLng2 = unitLng * (offsetMeters * 1.4) * lngScale;

            return [{
                    lat: midLat + offsetLat1,
                    lng: midLng + offsetLng1
                },
                {
                    lat: midLat - offsetLat1,
                    lng: midLng - offsetLng1
                },
                {
                    lat: midLat + offsetLat2,
                    lng: midLng + offsetLng2
                },
                {
                    lat: midLat - offsetLat2,
                    lng: midLng - offsetLng2
                }
            ];
        }

        async function fetchOSRMPhantom(latA, lngA, latM, lngM, latB, lngB) {
            const url =
                `https://router.project-osrm.org/route/v1/driving/${lngA},${latA};${lngM},${latM};${lngB},${latB}?geometries=geojson&overview=full&steps=false`;
            const controller = new AbortController();
            const timeoutId = setTimeout(() => controller.abort(), 5000);

            try {
                const response = await fetch(url, {
                    signal: controller.signal
                });
                clearTimeout(timeoutId);

                if (!response.ok) return null;

                const data = await response.json();
                if (!data.routes || !data.routes.length) return null;

                const route = data.routes[0];
                const coordsFinal = route.geometry.coordinates.map(c => ({
                    lat: c[1],
                    lng: c[0]
                }));

                return {
                    coordinates: coordsFinal,
                    distance: route.distance || map.distance([latA, lngA], [latB, lngB])
                };
            } catch (err) {
                return null;
            }
        }

        async function fetchNativeAlternatives(latA, lngA, latB, lngB) {
            const url =
                `https://router.project-osrm.org/route/v1/driving/${lngA},${latA};${lngB},${latB}?alternatives=true&geometries=geojson&overview=full&steps=false`;
            const controller = new AbortController();
            const timeoutId = setTimeout(() => controller.abort(), 5000);
            try {
                const response = await fetch(url, {
                    signal: controller.signal
                });
                clearTimeout(timeoutId);
                if (!response.ok) return [];
                const data = await response.json();
                return Array.isArray(data.routes) ? data.routes : [];
            } catch (err) {
                return [];
            }
        }

        async function cariAlternatifCerdas(latA, lngA, latB, lngB, mainDistanceMeters) {
            if (isFetchingAlternatives) return;
            isFetchingAlternatives = true;

            try {
                const acceptedRoutes = [];
                const seenKeys = new Set();

                function addRouteIfValid(routeObj) {
                    if (!routeObj || !routeObj.coordinates || routeObj.coordinates.length < 2) return false;

                    const routeDistance = routeObj.distance || mainDistanceMeters;
                    if (routeDistance > mainDistanceMeters * MAX_ALT_MULTIPLIER) return false;

                    const first = routeObj.coordinates[0];
                    const last = routeObj.coordinates[routeObj.coordinates.length - 1];
                    const key =
                        `${Math.round(first.lat * 10000)}_${Math.round(first.lng * 10000)}_${Math.round(last.lat * 10000)}_${Math.round(last.lng * 10000)}_${Math.round(routeDistance / 100)}`;

                    if (seenKeys.has(key)) return false;
                    seenKeys.add(key);

                    acceptedRoutes.push(routeObj);
                    return true;
                }

                const nativeRoutes = await fetchNativeAlternatives(latA, lngA, latB, lngB);

                if (nativeRoutes.length > 1) {
                    for (let i = 1; i < nativeRoutes.length; i++) {
                        const route = nativeRoutes[i];
                        if (route.distance > mainDistanceMeters * MAX_ALT_MULTIPLIER) continue;

                        const coords = route.geometry.coordinates.map(c => ({
                            lat: c[1],
                            lng: c[0]
                        }));

                        addRouteIfValid({
                            coordinates: coords,
                            distance: route.distance
                        });
                    }
                }

                if (acceptedRoutes.length < 2) {
                    const candidates = buildPhantomCandidates(latA, lngA, latB, lngB);

                    for (const candidate of candidates) {
                        if (acceptedRoutes.length >= 2) break;

                        const altRoute = await fetchOSRMPhantom(
                            latA, lngA,
                            candidate.lat, candidate.lng,
                            latB, lngB
                        );

                        addRouteIfValid(altRoute);
                    }
                }

                acceptedRoutes.slice(0, 2).forEach((routeObj, index) => {
                    ruteMassal[index + 1] = {
                        category: 'alternatif',
                        coordinates: routeObj.coordinates,
                        distance: routeObj.distance
                    };

                    drawAlternativeRoute(routeObj.coordinates, index + 1);
                });

            } finally {
                isFetchingAlternatives = false;
            }
        }

        // ==========================================
        // DRAW INFO
        // ==========================================
        function tampilkanInfoPembuatan(lat, lng, distanceKm) {
            document.getElementById('route-info').innerHTML = `
                <div style="text-align:left; line-height:1.5;">
                    <b>📍 Titik Terakhir:</b><br>
                    Lat: ${lat.toFixed(5)}<br>
                    Lng: ${lng.toFixed(5)}<br><br>
                    <div style="background:#eaf2f8; padding:8px; border-radius:10px; border:1px solid #bde0fe; color:#2980b9; font-size:1.05em; text-align:center;">
                        <b>📏 Jarak: ${distanceKm} km</b>
                    </div>
                </div>
            `;
        }

        function undoLastPoint() {
            if (currentCoordinates.length === 0) return;
            currentCoordinates.pop();
            drawingLayer.clearLayers();

            if (currentCoordinates.length > 0) {
                currentCoordinates.forEach((coord) => {
                    L.circleMarker([coord.lat, coord.lng], {
                        radius: 6,
                        color: '#e74c3c',
                        fillColor: 'white',
                        fillOpacity: 1,
                        weight: 2
                    }).addTo(drawingLayer);
                });

                if (currentCoordinates.length > 1) {
                    tempPolyline = L.polyline(currentCoordinates.map(c => [c.lat, c.lng]), {
                        color: '#e74c3c',
                        dashArray: '8, 8',
                        weight: 4
                    }).addTo(drawingLayer);
                } else {
                    tempPolyline = null;
                }

                const lastCoord = currentCoordinates[currentCoordinates.length - 1];
                tampilkanInfoPembuatan(lastCoord.lat, lastCoord.lng, calculateTotalDistance(currentCoordinates));
                updateRouteStatsFromKm(parseFloat(calculateTotalDistance(currentCoordinates)));
            } else {
                resetDrawing();
            }
        }

        function resetDrawing() {
            currentCoordinates = [];
            drawingLayer.clearLayers();
            tempPolyline = null;
            layerAlternatifGaib.clearLayers();
            ruteMassal = [];

            if (routingControl) {
                map.removeControl(routingControl);
                routingControl = null;
            }

            isRouteLoading = false;
            isFetchingAlternatives = false;
            stopTracking();

            document.getElementById('route-info').innerHTML = 'Belum ada titik tergambar.';
            document.getElementById('btnUndo').style.display = 'none';
            document.getElementById('totalDistance').innerHTML = '0 km';
            document.getElementById('estimatedTime').innerHTML = '0 menit';
        }

        function saveRoute() {
            const saveMode = document.getElementById('saveMode').value;
            const modePembuatan = document.getElementById('creationMode').value;
            const dari = document.getElementById('inputDari').value.trim();
            const ke = document.getElementById('inputKe').value.trim();
            let baseName = '';

            if (saveMode === 'new') {
                if (!dari || !ke) return Swal.fire('Perhatian', 'Kolom Dari dan Ke wajib diisi!', 'warning');
                baseName = `${dari} ke ${ke}`;
            } else {
                baseName = document.getElementById('existingRouteName').value;
                if (!baseName) return Swal.fire('Perhatian', 'Pilih rute dari daftar!', 'warning');
            }

            const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

            if (modePembuatan === 'automatic' && saveMode === 'new') {
                if (!ruteMassal.length) return Swal.fire('Error', 'Belum ada rute!', 'error');

                const validRoutes = ruteMassal.filter(Boolean);
                if (!validRoutes.length) return Swal.fire('Error', 'Belum ada rute valid!', 'error');

                Swal.fire({
                    title: 'Simpan Semua Jalur?',
                    text: `Sistem mendeteksi ${validRoutes.length} variasi jalur. Simpan semuanya?`,
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonText: 'Ya, Simpan Massal!',
                    cancelButtonText: 'Batal'
                }).then(async (result) => {
                    if (!result.isConfirmed) return;
                    Swal.fire({
                        title: 'Menyimpan...',
                        allowOutsideClick: false,
                        didOpen: () => Swal.showLoading()
                    });
                    let successCount = 0;
                    for (const routeData of validRoutes) {
                        try {
                            const response = await fetch('/routes', {
                                method: 'POST',
                                headers: {
                                    'Content-Type': 'application/json',
                                    'X-CSRF-TOKEN': csrfToken,
                                    'Accept': 'application/json'
                                },
                                body: JSON.stringify({
                                    name: baseName,
                                    category: routeData.category,
                                    coordinates: routeData.coordinates
                                })
                            });
                            const resData = await response.json();
                            if (resData.status === 'success') successCount++;
                        } catch (err) {}
                    }
                    if (successCount > 0) Swal.fire('Berhasil!',
                        `Berhasil menyimpan ${successCount} jalur sekaligus!`, 'success').then(() =>
                        location.reload());
                    else Swal.fire('Gagal', 'Terjadi kesalahan sistem', 'error');
                });
                return;
            }

            const category = document.getElementById('routeCategory').value;
            let targetCoords = [];
            if (modePembuatan === 'manual') targetCoords = currentCoordinates;
            else if (modePembuatan === 'automatic' && ruteMassal[0]) targetCoords = ruteMassal[0].coordinates;
            if (targetCoords.length < 2) return Swal.fire('Perhatian', 'Gambar atau cari rute terlebih dahulu di peta!',
                'warning');

            Swal.fire({
                title: 'Menyimpan...',
                allowOutsideClick: false,
                didOpen: () => Swal.showLoading()
            });
            fetch('/routes', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    name: baseName,
                    category,
                    coordinates: targetCoords
                })
            }).then(res => res.json()).then(data => {
                if (data.status === 'success') {
                    Swal.fire('Berhasil!', `Jalur ditambahkan sebagai <b>RUTE ${category.toUpperCase()}</b>!`,
                        'success').then(() => location.reload());
                } else {
                    Swal.fire('Gagal', data.message || 'Terjadi kesalahan.', 'error');
                }
            }).catch(() => Swal.fire('Error', 'Terjadi kesalahan.', 'error'));
        }

        // ==========================================
        // ROUTE FILTERS / DISPLAY
        // ==========================================
        function handleRouteSelection(selectedValue) {
            if (isEditMode) return Swal.fire('Oops', 'Selesaikan mode edit!', 'warning');
            if (!selectedValue) {
                routeLayerGroup.clearLayers();
                document.getElementById('actionButtons').style.display = 'none';
                currentSelectedDeleteIds = [];
                return;
            }
            if (selectedValue === 'all') {
                showAllRoutes();
                currentSelectedDeleteIds = [];
                return;
            }
            if (selectedValue.startsWith('group_')) {
                const ids = selectedValue.replace('group_', '').split(',');
                showRouteGroup(ids);
            } else {
                showSpecificRoute(selectedValue);
            }
        }

        function showRouteGroup(routeIds) {
            routeLayerGroup.clearLayers();
            const groupBounds = L.latLngBounds();
            routeIds.forEach(id => {
                if (routeLayers[id]) {
                    routeLayers[id].addTo(routeLayerGroup);
                    const layers = routeLayers[id].getLayers();
                    if (layers[0]) groupBounds.extend(layers[0].getBounds());
                }
            });
            if (groupBounds.isValid()) map.fitBounds(groupBounds, {
                padding: [50, 50]
            });
            currentSelectedDeleteIds = routeIds;
            document.getElementById('actionButtons').style.display = 'flex';
            document.getElementById('btnEditLanjutan').style.display = 'none';
        }

        function showSpecificRoute(routeId) {
            routeLayerGroup.clearLayers();
            if (routeLayers[routeId]) {
                routeLayers[routeId].addTo(routeLayerGroup);
                const layers = routeLayers[routeId].getLayers();
                if (layers[0]) map.fitBounds(layers[0].getBounds(), {
                    padding: [50, 50]
                });
                currentSelectedDeleteIds = [routeId];
                document.getElementById('actionButtons').style.display = 'flex';
                document.getElementById('btnEditLanjutan').style.display = 'block';
            }
        }

        function showAllRoutes() {
            routeLayerGroup.clearLayers();
            const allBounds = L.latLngBounds();
            Object.values(routeLayers).forEach(layer => {
                layer.addTo(routeLayerGroup);
                const child = layer.getLayers()[0];
                if (child) allBounds.extend(child.getBounds());
            });
            document.getElementById('actionButtons').style.display = 'none';
            if (allBounds.isValid()) map.fitBounds(allBounds, {
                padding: [30, 30]
            });
        }

        // ==========================================
        // DELETE / EDIT
        // ==========================================
        async function deleteSelectedRoute() {
            if (currentSelectedDeleteIds.length === 0) return;
            const isGroup = currentSelectedDeleteIds.length > 1;
            const textMsg = isGroup ?
                `Yakin ingin menghapus SELURUH JALUR (${currentSelectedDeleteIds.length} rute) di kelompok ini sekaligus?` :
                'Yakin ingin menghapus rute ini secara permanen?';

            Swal.fire({
                title: 'Konfirmasi Hapus',
                text: textMsg,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal',
                confirmButtonColor: '#e74c3c'
            }).then(async (result) => {
                if (!result.isConfirmed) return;
                Swal.fire({
                    title: 'Menghapus...',
                    allowOutsideClick: false,
                    didOpen: () => Swal.showLoading()
                });
                const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
                let successCount = 0;
                for (const id of currentSelectedDeleteIds) {
                    try {
                        await fetch(`/routes/${id}`, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/x-www-form-urlencoded',
                                'X-CSRF-TOKEN': csrfToken
                            },
                            body: '_method=DELETE'
                        });
                        successCount++;
                    } catch (e) {}
                }
                if (successCount > 0) Swal.fire('Terhapus!', `${successCount} rute berhasil dihapus.`,
                    'success').then(() => location.reload());
                else Swal.fire('Gagal', 'Terjadi kesalahan.', 'error');
            });
        }

        function editRoute() {
            if (currentSelectedDeleteIds.length !== 1) return;
            const selectedId = currentSelectedDeleteIds[0];
            const routeData = existingRoutes.find(r => r.id == selectedId);
            if (!routeData) return;

            Swal.fire({
                title: 'Pilih Mode Edit',
                showCancelButton: true,
                showDenyButton: true,
                confirmButtonText: '📝 Edit Nama',
                denyButtonText: '🗺️ Edit Peta',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    Swal.fire({
                        title: 'Edit Info',
                        html: `
                            <input id="editName" class="swal2-input" value="${routeData.name}">
                            <select id="editCategory" class="swal2-select" style="margin-top:10px;">
                                <option value="utama" ${routeData.category === 'utama' ? 'selected' : ''}>Utama</option>
                                <option value="alternatif" ${routeData.category === 'alternatif' ? 'selected' : ''}>Alternatif</option>
                            </select>
                        `,
                        showCancelButton: true,
                        confirmButtonText: 'Update'
                    }).then((res) => {
                        if (res.isConfirmed) processUpdate(selectedId, {
                            name: document.getElementById('editName').value,
                            category: document.getElementById('editCategory').value
                        });
                    });
                } else if (result.isDenied) {
                    startMapEditMode(selectedId, routeData);
                }
            });
        }

        function startMapEditMode(id, data) {
            const nodes = safeNodes(data);
            if (nodes.length > 50) Swal.fire({
                title: 'Peringatan!',
                text: 'Rute ini besar. Menggeser titik mungkin lambat.',
                icon: 'warning'
            });

            isEditMode = true;
            document.getElementById('editRouteId').value = id;
            document.getElementById('editRouteName').value = data.name;
            document.getElementById('editRouteCategory').value = data.category;
            document.getElementById('createPanel').style.display = 'none';
            document.getElementById('listPanel').style.display = 'none';
            document.getElementById('actionButtons').style.display = 'none';
            document.getElementById('editMapPanel').style.display = 'block';

            routeLayerGroup.clearLayers();
            drawingLayer.clearLayers();
            editMarkers = [];

            currentCoordinates = nodes.map(n => ({
                lat: parseFloat(n.latitude),
                lng: parseFloat(n.longitude)
            }));
            tempPolyline = L.polyline(currentCoordinates.map(c => [c.lat, c.lng]), {
                color: '#e056fd',
                weight: 5,
                dashArray: '10, 10'
            }).addTo(drawingLayer);
            document.getElementById('editDistanceInfo').innerHTML =
                `📏 Jarak Jalur: <b>${calculateTotalDistance(currentCoordinates)} km</b>`;

            currentCoordinates.forEach((coord, index) => createDraggableMarker(coord.lat, coord.lng, index));

            if (tempPolyline.getBounds().isValid()) map.fitBounds(tempPolyline.getBounds(), {
                padding: [50, 50]
            });
        }

        function createDraggableMarker(lat, lng, index) {
            const marker = L.marker([lat, lng], {
                draggable: true,
                icon: vertexIcon
            }).addTo(drawingLayer);
            marker.on('drag', function(e) {
                const newPos = e.target.getLatLng();
                currentCoordinates[index] = {
                    lat: newPos.lat,
                    lng: newPos.lng
                };
                tempPolyline.setLatLngs(currentCoordinates.map(c => [c.lat, c.lng]));
                document.getElementById('editDistanceInfo').innerHTML =
                    `📏 Jarak Jalur: <b>${calculateTotalDistance(currentCoordinates)} km</b>`;
            });
            editMarkers.push(marker);
        }

        function cancelMapEdit() {
            isEditMode = false;
            drawingLayer.clearLayers();
            currentCoordinates = [];
            editMarkers = [];
            document.getElementById('editMapPanel').style.display = 'none';
            document.getElementById('createPanel').style.display = 'block';
            document.getElementById('listPanel').style.display = 'block';
            document.getElementById('routeFilter').value = '';
            map.setView([-7.546, 112.233], 12);
        }

        function saveMapEdit() {
            const id = document.getElementById('editRouteId').value;
            const name = document.getElementById('editRouteName').value;
            const category = document.getElementById('editRouteCategory').value;
            if (!id || currentCoordinates.length < 2) {
                Swal.fire('Perhatian', 'Rute belum valid.', 'warning');
                return;
            }
            processUpdate(id, {
                name,
                category,
                coordinates: currentCoordinates
            });
        }

        function processUpdate(id, payload) {
            const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
            Swal.fire({
                title: 'Menyimpan...',
                didOpen: () => Swal.showLoading(),
                allowOutsideClick: false
            });
            fetch(`/routes/${id}`, {
                method: 'PUT',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },
                body: JSON.stringify(payload)
            }).then(res => res.json()).then(data => {
                if (data.status === 'success') Swal.fire('Berhasil!', '', 'success').then(() => location.reload());
                else Swal.fire('Gagal', data.message || 'Terjadi kesalahan.', 'error');
            }).catch(() => Swal.fire('Gagal', 'Terjadi kesalahan.', 'error'));
        }

        function locateUser() {
            map.locate({
                setView: true,
                maxZoom: 16
            });
        }
    </script>
</body>

</html>
