# Deploy SIG agar dapat dipakai dari mana saja

## Arsitektur akhir

```text
Aplikasi Android Framework7/Cordova
            |
            | HTTPS + internet
            v
Laravel API di Railway
            |
            v
MySQL Railway

Laravel juga meneruskan permintaan rute ke server OSRM.
```

Setelah selesai, laptop hanya dipakai untuk mengembangkan atau membangun APK. Saat aplikasi digunakan, laptop tidak perlu menyala dan HP tidak perlu berada pada Wi-Fi yang sama.

## A. Upload project ke GitHub

1. Buat repository GitHub baru.
2. Upload seluruh folder project ini.
3. Railway akan memakai folder `Backend_SIG` sebagai root backend.

Jangan upload file `.env` yang berisi rahasia. Gunakan `.env.example` saja.

## B. Buat backend dan MySQL di Railway

1. Buat **Empty Project** di Railway.
2. Tambahkan service **MySQL**.
3. Tambahkan service dari repository GitHub yang berisi project SIG.
4. Pada service backend, buka **Settings → Root Directory** dan isi:

```text
/Backend_SIG
```

5. Pada **Pre-Deploy Command**, isi:

```bash
chmod +x ./railway/init-app.sh && sh ./railway/init-app.sh
```

6. Pada **Healthcheck Path**, isi:

```text
/api/health
```

## C. Variabel backend Railway

Buka tab **Variables** pada service backend, lalu isi:

```env
APP_NAME=SIG API
APP_ENV=production
APP_DEBUG=false
APP_KEY=PASTE_HASIL_PHP_ARTISAN_KEY_GENERATE_SHOW
APP_URL=https://${{RAILWAY_PUBLIC_DOMAIN}}
APP_LOCALE=id
APP_FALLBACK_LOCALE=id
LOG_CHANNEL=stderr
LOG_LEVEL=warning

DB_CONNECTION=mysql
DB_URL=${{MySQL.MYSQL_URL}}

SESSION_DRIVER=database
CACHE_STORE=database
QUEUE_CONNECTION=database

SIG_API_KEY=BUAT_KUNCI_ACAK_PANJANG
ROUTING_BASE_URL=https://router.project-osrm.org
ROUTING_TIMEOUT=20
```

Untuk mendapatkan `APP_KEY`, jalankan di komputer pada folder `Backend_SIG`:

```bash
php artisan key:generate --show
```

Untuk membuat `SIG_API_KEY`, gunakan string acak panjang, misalnya minimal 32 karakter. Nilai ini harus sama dengan `VITE_SIG_API_KEY` pada frontend.

## D. Buat domain HTTPS publik

Pada service backend:

1. Buka **Settings → Networking**.
2. Tekan **Generate Domain**.
3. Railway memberikan domain, contohnya:

```text
https://sig-api-production.up.railway.app
```

4. Uji di browser:

```text
https://sig-api-production.up.railway.app/api/health
```

Respons yang benar berisi:

```json
{
  "status": "ok",
  "service": "SIG API",
  "database": "connected"
}
```

## E. Hubungkan APK ke API publik

Di folder `Frontend_SIG`, salin:

```text
.env.production.example
```

menjadi:

```text
.env.production
```

Lalu isi:

```env
VITE_API_BASE_URL=https://sig-api-production.up.railway.app/api
VITE_SIG_API_KEY=ISI_SAMA_DENGAN_SIG_API_KEY_DI_RAILWAY
```

Gunakan domain Railway milik sendiri, bukan contoh di atas.

## F. Build APK Android

```bash
cd Frontend_SIG
npm install
npm run build-android
```

APK debug biasanya berada di:

```text
Frontend_SIG/cordova/platforms/android/app/build/outputs/apk/debug/app-debug.apk
```

Untuk release:

```bash
npm run build-android-release
```

APK release masih perlu ditandatangani menggunakan keystore sebelum dibagikan melalui Play Store.

## G. Pengujian dari jaringan lain

1. Instal APK pada HP.
2. Matikan Wi-Fi HP dan gunakan data seluler.
3. Buka aplikasi.
4. Tes tambah lokasi, tampilkan data, dan hitung rute.
5. Matikan laptop sepenuhnya. Aplikasi harus tetap dapat melakukan CRUD dan routing selama Railway dan internet aktif.

## Perbedaan dengan Google Maps

Project ini dapat dibuat independen dari laptop, tetapi belum identik dengan Google Maps. Fitur yang sudah tersedia:

- GPS perangkat;
- peta online;
- CRUD lokasi tersentralisasi;
- validasi lokasi 20 meter;
- rute otomatis;
- jarak dan estimasi waktu.

Fitur lanjutan yang belum tersedia:

- pencarian semua alamat/tempat di dunia;
- navigasi belokan demi belokan;
- pelacakan posisi bergerak secara real-time;
- lalu lintas langsung;
- rute alternatif yang kompleks;
- peta dan routing offline.

## Catatan routing

`router.project-osrm.org` adalah server demo. Untuk tugas kuliah dan pengujian ringan masih dapat dipakai. Untuk aplikasi dengan banyak pengguna, gunakan provider routing komersial atau host OSRM sendiri.
