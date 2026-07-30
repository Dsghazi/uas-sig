<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rute Otomatis</title>
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
    <link rel="stylesheet" href="stylesheet" href="https://unpkg.com/leaflet-routing-machine@latest/dist/leaflet-routing-machine.css">

    <style>
        body { margin: 0; padding: 0; font-family: sans-serif; }
        #map { height: 100vh; width: 100vw; }
        .leaflet-routing-container {
            background-color: white;
            padding-top: 4px;
            transition: all 0.2s ease;
            box-shadow: 0 1px 5px rgba(0, 0, 0, 65);
            border-radius: 4px;
        }
    </style>
</head>
<body>
    
    <div id="map"></div>

    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    
    <script src="https://unpkg.com/leaflet-routing-machine@latest/dist/leaflet-routing-machine.js"></script>

    <script>
        // Inisialisasi Peta (Kamera difokuskan ke Jombang)
        const map = L.map('map').setView([-7.546, 112.233], 12); 
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png').addTo(map);

        // ==========================================
        // MEMANGGIL MESIN PENCARI RUTE OTOMATIS
        // ==========================================
        var routingControl = L.Routing.control({
            
            // Tentukan Titik A (Start) dan Titik B (Finish)
            waypoints: [
                L.latLng([-7.546, 112.233]), // Contoh: Jombang
                L.latLng([-7.445, 112.233])  // Contoh: Ploso
            ],
            
            // AKTIFKAN PENCARIAN RUTE ALTERNATIF
            showAlternatives: true, 

            // STYLING RUTE UTAMA (Warna Biru)
            lineOptions: {
                styles: [
                    {color: 'black', opacity: 0.15, weight: 9}, // Bayangan bawah
                    {color: 'white', opacity: 0.8, weight: 6},  // Garis tengah
                    {color: '#2980b9', opacity: 1, weight: 4}   // Warna Utama
                ]
            },

            // STYLING RUTE ALTERNATIF (Warna Orange Putus-putus)
            altLineOptions: {
                styles: [
                    {color: 'black', opacity: 0.15, weight: 9},
                    {color: 'white', opacity: 0.8, weight: 6},
                    {color: '#e67e22', opacity: 1, weight: 4, dashArray: '10, 10'} // Putus-putus
                ]
            },

            // Mengizinkan pengguna menyeret rute ke jalan lain (seperti di Google Maps)
            routeWhileDragging: true,
            
            // Mengubah bahasa panel instruksi ke Bahasa Indonesia
            language: 'id'

        }).addTo(map);

        // ==========================================
        // EVENT LISTENER: MENDAPATKAN KOORDINAT HASIL
        // ==========================================
        // Karena sistem mencari jalan otomatis, kita tidak tahu titik-titiknya ada di mana saja.
        // Fungsi ini akan "menangkap" hasil koordinat aspal tersebut ketika mesin selesai mencarinya.
        
        routingControl.on('routesfound', function(e) {
            var routes = e.routes;
            
            console.log("Rute Ditemukan!");
            console.log("Jumlah Rute (Utama + Alternatif): " + routes.length);
            
            // Rute Utama selalu berada di index ke-0
            var ruteUtama = routes[0];
            console.log("Jarak Rute Utama: " + (ruteUtama.summary.totalDistance / 1000).toFixed(2) + " km");
            
            // Ini adalah Array Koordinat yang melengkung mengikuti aspal
            // Data inilah yang nanti bisa kamu kirim ke Database jika ingin disimpan
            var koordinatAspal = ruteUtama.coordinates;
            console.log("Sistem menghasilkan " + koordinatAspal.length + " titik belokan aspal.");
        });

    </script>
</body>
</html>