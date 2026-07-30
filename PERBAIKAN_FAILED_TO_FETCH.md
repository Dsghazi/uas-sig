# Perbaikan `Failed to fetch`

## Diagnosis dari video

Backend Laravel sudah hidup dan endpoint berikut dapat dibuka:

```text
http://192.168.20.24:8000/api/health
```

Jika endpoint tersebut menampilkan JSON `status: ok`, berarti:

- Laravel aktif;
- route `/api/health` aktif;
- IP LAN dan port 8000 dapat dijangkau;
- firewall bukan penyebab utama.

`0.0.0.0` hanya dipakai pada perintah server agar Laravel mendengarkan semua interface. Alamat tersebut tidak dibuka di browser.

## Penyebab kegagalan pada revisi sebelumnya

1. Browser membuka frontend pada port 5173 dan backend pada port 8000. Keduanya merupakan origin berbeda, sehingga request dapat diblokir oleh CORS.
2. Tombol **Tes koneksi** menguji alamat lama yang sudah tersimpan, bukan selalu alamat yang baru diketik pada kolom.
3. Request GET sebelumnya selalu mengirim `Content-Type: application/json`, sehingga browser dapat mengirim preflight `OPTIONS` yang sebenarnya tidak diperlukan.

## Perubahan pada revisi 4

- Browser/Vite menggunakan base URL relatif `/api`.
- Vite mem-proxy `/api` ke `http://127.0.0.1:8000`.
- Middleware `ApiCors` ditambahkan pada Laravel untuk browser dan Android.
- Request GET tidak lagi mengirim `Content-Type` yang tidak diperlukan.
- Tombol **Tes koneksi** langsung menguji nilai yang sedang berada dalam kolom dan sekaligus menyimpannya.
- Penyimpanan alamat API memakai key versi baru agar alamat salah dari revisi sebelumnya tidak digunakan lagi.

## Cara menjalankan untuk browser

Terminal backend:

```bash
cd Backend_SIG
php artisan optimize:clear
php artisan migrate
php artisan serve --host=0.0.0.0 --port=8000
```

Terminal frontend:

```bash
cd Frontend_SIG
npm install
npm run dev
```

Buka:

```text
http://127.0.0.1:5173
```

atau alamat Network yang tampil dari Vite.

Pada pengaturan aplikasi isi:

```text
/api
```

Lalu tekan **Tes koneksi**. Hasil yang diharapkan:

```text
Koneksi berhasil
SIG API: ok
```

## Alamat untuk Android

Android Emulator:

```text
http://10.0.2.2:8000/api
```

HP fisik pada jaringan Wi-Fi yang sama:

```text
http://192.168.20.24:8000/api
```

IP harus disesuaikan dengan hasil `ipconfig` pada komputer.
