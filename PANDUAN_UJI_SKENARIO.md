# Panduan Uji Skenario SIG

## Penting: halaman backend dan frontend berbeda

- `http://127.0.0.1:8000` adalah **backend Laravel API**.
- Aplikasi yang harus diuji adalah **frontend Framework7 Core**, biasanya pada `http://127.0.0.1:5173` setelah menjalankan `npm run dev`.
- Tampilan yang benar memiliki tombol **Lokasi**, **Data**, dan **Rute**.
- Tampilan lama yang memiliki menu **Buat Rute Baru / Gambar Garis Manual / Jalur Utama / Jalur Alternatif** bukan aplikasi revisi.

## Menjalankan aplikasi

Terminal 1:

```bash
cd Backend_SIG
php artisan migrate
php artisan serve --host=127.0.0.1 --port=8000
```

Terminal 2:

```bash
cd Frontend_SIG
npm install
npm run dev
```

Buka alamat yang ditampilkan Vite, umumnya:

```text
http://127.0.0.1:5173
```

Untuk pengujian browser, alamat API harus:

```text
http://127.0.0.1:8000/api
```

## Arti skenario pengujian nomor 2

Skenario nomor 2 **bukan menggambar rute kedua**. Skenario ini menguji bahwa lokasi baru yang berjarak 20 meter atau kurang dari lokasi lama ditolak sebagai lokasi yang sama.

### Langkah uji pasti

1. Tekan **Lokasi** lalu tambahkan Lokasi A:

```text
Nama       : Lokasi A
Latitude   : -7.452810
Longitude  : 112.230530
```

2. Simpan. Lokasi A harus berhasil masuk ke database dan markernya muncul.
3. Tekan **Lokasi** lagi lalu tambahkan Lokasi B:

```text
Nama       : Lokasi B
Latitude   : -7.452720
Longitude  : 112.230530
```

Jarak A ke B sekitar **10 meter**.

### Hasil yang diharapkan

- Server mengembalikan status HTTP `422`.
- Aplikasi menampilkan pesan bahwa Lokasi B terlalu dekat dengan Lokasi A.
- Lokasi B tidak masuk ke database.
- Marker Lokasi B tidak muncul permanen pada peta.

## Skenario pembanding: lokasi lebih dari 20 meter

Tambahkan Lokasi C:

```text
Nama       : Lokasi C
Latitude   : -7.452540
Longitude  : 112.230530
```

Jarak A ke C sekitar **30 meter**, sehingga lokasi harus diterima.

## Pengujian kebutuhan rute

Setelah Lokasi A dan Lokasi C tersimpan:

1. Tekan **Rute**.
2. Pilih **Dari lokasi: Lokasi A**.
3. Pilih **Ke lokasi: Lokasi C**.
4. Tekan **Hitung jarak dan waktu**.
5. Sistem harus menampilkan garis rute, jarak, dan estimasi waktu.

Pada proses ini frontend mengirim `origin_id` dan `destination_id`. Koordinatnya dibaca backend dari tabel `locations`, bukan digambar manual oleh pengguna.
