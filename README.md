> **Revisi 3:** Memperbaiki layar putih pada frontend Framework7 akibat bentuk ekspor komponen `app.f7` yang tidak kompatibel dengan compiler project. Lihat `PERBAIKAN_LAYAR_PUTIH.md`.

# UAS SIG Revisi 2

> **Cara membuka:** `127.0.0.1:8000` hanya backend API. Jalankan `npm run dev` pada `Frontend_SIG` dan buka alamat Vite (umumnya `127.0.0.1:5173`). Lihat `PANDUAN_UJI_SKENARIO.md`.

Versi revisi aplikasi SIG berbasis **Framework7 Core + Cordova Android** dengan backend **Laravel REST API**.

Fitur utama:

- CRUD lokasi dan marker peta.
- Validasi lokasi berdekatan dalam radius 20 meter.
- Pemilihan asal dan tujuan dari database.
- Routing, jarak, dan estimasi waktu.
- Pengaturan alamat backend dari aplikasi.

Baca `ANALISIS_DAN_PERUBAHAN.md` untuk analisis, daftar perubahan, dan langkah menjalankan project.
## Revisi 8 — GPS dan rute otomatis

- GPS browser mendeteksi secure context dan memberikan petunjuk penggunaan localhost/HTTPS.
- Pesan error GPS dibuat lebih informatif.
- Rute langsung dihitung setelah asal dan tujuan dipilih.
- Sheet rute tertutup otomatis agar garis rute langsung terlihat.

Baca `PERBAIKAN_GPS_DAN_RUTE_OTOMATIS.md` untuk panduan pengujian.
