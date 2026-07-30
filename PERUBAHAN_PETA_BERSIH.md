# Perubahan Revisi 7 — Peta Bersih Saat Dibuka

Perilaku aplikasi diubah agar peta selalu bersih ketika aplikasi pertama kali dibuka atau halaman di-refresh.

## Perilaku baru

- Data lokasi tetap diambil dari database.
- Data tetap tersedia pada menu **Data**.
- Data tetap tersedia pada pilihan asal dan tujuan di menu **Rute**.
- Marker tidak langsung ditampilkan saat startup/refresh.
- Garis rute dan hasil rute tidak dipulihkan saat startup/refresh.
- Pilihan asal dan tujuan dikosongkan saat startup/refresh.

## Marker akan tampil ketika

1. Pengguna menekan **Data > Lihat** pada salah satu lokasi.
2. Lokasi baru berhasil disimpan atau lokasi selesai diedit.
3. Rute otomatis berhasil dihitung; hanya marker asal dan tujuan yang ditampilkan.

## Membersihkan peta kembali

Tekan tombol **Hapus** pada kartu hasil rute atau refresh aplikasi.

File utama yang diubah:

- `Frontend_SIG/src/pages/home.f7`
