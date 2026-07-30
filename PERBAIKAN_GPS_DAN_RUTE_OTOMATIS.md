# Perbaikan GPS dan Rute Otomatis — Revisi 8

## Penyebab GPS gagal

Browser memblokir Geolocation ketika aplikasi dibuka melalui alamat HTTP jaringan seperti:

```text
http://192.168.20.24:5173
```

Untuk uji GPS di browser laptop, buka aplikasi melalui:

```text
http://localhost:5173
```

atau:

```text
http://127.0.0.1:5173
```

Pastikan izin lokasi browser dan layanan lokasi Windows aktif.

Untuk pengujian pada HP Android, gunakan build Cordova/APK. Project sudah memuat `cordova-plugin-geolocation`.

## Perbaikan kode GPS

- Mendeteksi `window.isSecureContext`.
- Memberikan pesan yang jelas ketika browser dibuka melalui HTTP LAN.
- Memberikan pesan berbeda untuk izin ditolak, lokasi tidak tersedia, dan timeout.
- Menampilkan akurasi perkiraan setelah koordinat berhasil diperoleh.

## Rute otomatis

1. Pastikan minimal dua lokasi tersimpan.
2. Tekan tombol **Rute**.
3. Pilih **Dari lokasi**.
4. Pilih **Ke lokasi**.
5. Setelah pilihan kedua dipilih, sistem otomatis memanggil API routing.
6. Sheet ditutup otomatis dan garis rute langsung terlihat pada peta.
7. Jarak serta estimasi waktu muncul pada kartu hasil rute.

Tombol **Hitung ulang rute** tetap tersedia sebagai cadangan manual.
