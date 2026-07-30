# Hasil Pengujian Teknis

## Berhasil diperiksa

- Sintaks seluruh file PHP baru: **lolos**.
- Sintaks module JavaScript baru: **lolos**.
- Sintaks script dalam `home.f7` dan `app.f7`: **lolos**.
- Parsing `framework7.json`, `package.json`, dan `cordova/config.xml`: **lolos**.
- Registrasi route Laravel:
  - `GET /api/health`
  - `GET /api/locations`
  - `POST /api/locations`
  - `GET /api/locations/{location}`
  - `PUT/PATCH /api/locations/{location}`
  - `DELETE /api/locations/{location}`
  - `POST /api/routing/route`

## Test otomatis yang disediakan

- `LocationApiTest`: CRUD, penolakan lokasi sekitar 11 meter, dan penerimaan lokasi sekitar 33 meter.
- `RoutingApiTest`: memastikan routing memakai ID lokasi dari database serta membaca jarak, durasi, dan GeoJSON.

## Batas pengujian lingkungan

- PHPUnit tidak dapat dijalankan di container pemeriksaan karena ekstensi PHP `dom`, `mbstring`, `xml`, dan `xmlwriter` tidak tersedia.
- Migrasi SQLite tidak dapat dijalankan karena driver PDO SQLite tidak tersedia.
- Build Vite penuh tidak dapat diselesaikan di container karena dependency dalam ZIP asal dibuat untuk Windows dan registry internal gagal menyediakan salah satu paket transitive. Versi revisi sengaja tidak menyertakan `node_modules`; lakukan `npm install` baru di komputer tujuan agar dependency sesuai sistem operasi.
