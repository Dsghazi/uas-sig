# Analisis dan Perubahan Project UAS SIG

## 1. Ringkasan kondisi project awal

Project sudah mempunyai dua bagian:

- **Frontend:** Framework7 Core 9, Vite, Leaflet, dan Cordova Android.
- **Backend:** Laravel dengan model `Route` dan `Node`.

Fondasi Framework7 Core sudah sesuai permintaan. Namun frontend dan backend belum benar-benar terhubung. Frontend memilih koordinat awal dan tujuan secara bebas dari peta/GPS, sedangkan backend hanya menyimpan garis rute dan node. Belum ada entitas lokasi/POI yang dapat dikelola melalui CRUD.

## 2. Gap terhadap kebutuhan

| Kebutuhan | Kondisi awal | Perubahan pada versi revisi |
|---|---|---|
| CRUD lokasi ke database dan tampil di peta | Belum ada tabel/model lokasi | Ditambahkan tabel `locations`, model, REST API, form tambah/edit/hapus, daftar lokasi, dan marker Leaflet |
| Rute berasal dari data database | Input masih berupa koordinat bebas | Asal dan tujuan dipilih dari `locations` melalui ID database |
| Tolak lokasi dalam radius 20 m | Pembulatan 4 desimal diterapkan pada node rute, bukan lokasi | Validasi server-side memakai bounding box dan perhitungan Haversine akurat |
| Jarak dan waktu perjalanan | Sudah diambil langsung dari OSRM di frontend | Routing dipindah ke backend; API mengembalikan meter, detik, teks jarak, teks waktu, dan GeoJSON |
| Framework7 Core Android | Sudah ada | Dipertahankan dan dibersihkan menjadi aplikasi spesifik SIG |

## 3. Masalah teknis penting pada project awal

1. `Frontend_SIG/src/pages/home.f7` berisi lebih dari 1.100 baris dan mencampur tampilan, CSS, penyimpanan offline, QR, GPS, routing, serta event handler dalam satu file.
2. Tidak ada `routes/api.php`, sehingga Laravel belum menyediakan REST API untuk aplikasi Android.
3. Fungsi `deleteGraphFromDB()` dan variabel `roadGraph` dipanggil tetapi tidak didefinisikan pada file aktif.
4. Pembulatan koordinat menjadi 4 desimal bukan aturan radius 20 meter. Hasilnya berubah menurut arah dan lintang serta tidak benar-benar membandingkan jarak.
5. Pengunduhan massal tile dari server standar OpenStreetMap tidak aman untuk dipertahankan. Versi revisi hanya menampilkan tile secara normal.
6. Endpoint OSRM dipanggil langsung dari perangkat. Versi revisi memindahkannya ke backend agar konfigurasi routing dapat diganti melalui `.env`.
7. Project menyertakan `node_modules`, `vendor`, `.env`, hasil build, dan banyak file cadangan. Hal ini membuat ZIP besar, rawan membawa dependency lintas sistem operasi, dan berisiko membocorkan konfigurasi.
8. CSP awal sangat longgar dan aplikasi memuat skrip QR dari CDN saat runtime. Fitur tersebut tidak diperlukan oleh spesifikasi inti dan dikeluarkan dari versi revisi.

## 4. Arsitektur revisi

```text
Framework7 Core + Cordova Android
        |
        | JSON REST API
        v
Laravel API
  |-- /api/locations          CRUD lokasi
  |-- /api/routing/route      routing berdasarkan origin_id dan destination_id
  |-- /api/health             pemeriksaan koneksi
        |
        +-- Database locations
        +-- OSRM / routing server
```

## 5. Validasi radius 20 meter

Validasi dilakukan di backend melalui dua tahap:

1. Menyaring kandidat lokasi dengan bounding box kecil di sekitar koordinat baru.
2. Menghitung jarak sebenarnya dengan rumus Haversine.

Lokasi ditolak ketika jaraknya **kurang dari atau sama dengan 20 meter**. Respons API menggunakan HTTP `422` dan kode `LOCATION_TOO_CLOSE`, serta menyertakan nama lokasi terdekat dan jaraknya.

Validasi dilakukan saat **create** dan **update**. Pada update, data yang sedang diedit dikecualikan dari pemeriksaan.

## 6. File baru dan file utama yang diubah

### Backend

- `app/Models/Location.php`
- `app/Http/Controllers/Api/LocationController.php`
- `app/Http/Controllers/Api/RoutingController.php`
- `database/migrations/2026_07_29_000001_create_locations_table.php`
- `routes/api.php`
- `config/cors.php`
- `bootstrap/app.php`
- `config/services.php`
- `tests/Feature/LocationApiTest.php`
- `tests/Feature/RoutingApiTest.php`

### Frontend

- `src/js/api.js`
- `src/js/config.js`
- `src/pages/home.f7`
- `src/app.f7`
- `src/js/routes.js`
- `src/js/store.js`
- `src/css/app.less`
- `src/index.html`
- `cordova/config.xml`

## 7. Menjalankan backend

```bash
cd Backend_SIG
cp .env.example .env
composer install
php artisan key:generate
```

Atur database pada `.env`, kemudian:

```bash
php artisan migrate
php artisan serve --host=0.0.0.0 --port=8000
```

Tes API:

```text
http://127.0.0.1:8000/api/health
```

## 8. Menjalankan frontend web

```bash
cd Frontend_SIG
npm install
npm run dev
```

Alamat API dapat diubah melalui ikon roda gigi di aplikasi.

- Android Emulator: `http://10.0.2.2:8000/api`
- HP fisik: gunakan IP LAN komputer, misalnya `http://192.168.1.10:8000/api`

Komputer dan HP harus berada pada jaringan yang sama. Firewall komputer harus mengizinkan port 8000.

## 9. Build Android

Pastikan Java, Android SDK, Gradle, dan Cordova CLI sudah tersedia. Lalu:

```bash
cd Frontend_SIG
npm install
cd cordova
npm install
cd ..
npm run build-cordova
```

File APK biasanya dihasilkan di folder build platform Android Cordova.

## 10. Skenario uji penerimaan

1. Tambahkan lokasi A dan pastikan marker muncul.
2. Tambahkan lokasi B dengan jarak sekitar 10 meter dari A; server harus menolak.
3. Tambahkan lokasi C dengan jarak lebih dari 20 meter; server harus menerima.
4. Edit nama/deskripsi/koordinat lokasi dan pastikan marker diperbarui.
5. Hapus lokasi dan pastikan marker serta pilihan rute ikut hilang.
6. Pilih lokasi awal dan tujuan yang berbeda dari database.
7. Hitung rute; garis rute, jarak, dan estimasi waktu harus tampil.
8. Matikan backend; aplikasi harus menampilkan pesan koneksi, bukan berhenti tanpa informasi.
9. Uji GPS pada perangkat Android setelah izin lokasi diberikan.

## 11. Catatan deployment

- Gunakan HTTPS untuk deployment produksi.
- Ganti `allowed_origins` CORS dari `*` menjadi origin yang benar saat sudah memiliki domain.
- Gunakan server routing sendiri atau provider yang memiliki kapasitas dan ketentuan layanan jelas untuk penggunaan produksi.
- Jangan memasukkan `.env`, `vendor`, `node_modules`, APK hasil build, atau kredensial ke repository.
- Untuk peta offline, gunakan provider atau tile server yang secara eksplisit mengizinkan prefetch/offline; jangan menggunakan server tile standar OpenStreetMap untuk bulk download.

## 12. Koreksi Revisi 2: pemisahan halaman lama dan aplikasi Framework7

Pada paket sebelumnya, route web Laravel lama masih aktif sehingga membuka `http://127.0.0.1:8000` tetap menampilkan antarmuka **Pemetaan Rute Manual & Otomatis**. Halaman tersebut memakai model `routes/nodes` dan bukan fitur CRUD `locations` hasil revisi. Kondisi ini dapat membuat pengujian salah sasaran.

Pada Revisi 2:

- route halaman peta Blade lama tidak lagi diaktifkan;
- alamat root backend hanya menampilkan status API;
- frontend Framework7 dijalankan terpisah melalui Vite;
- default alamat API pada pengujian browser otomatis memakai hostname browser dan port 8000;
- ditambahkan `PANDUAN_UJI_SKENARIO.md` dengan contoh koordinat 10 meter dan 30 meter.
