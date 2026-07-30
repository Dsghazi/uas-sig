# Perubahan Cloud Ready

- Default API Android tidak lagi diarahkan ke `10.0.2.2` atau IP LAN laptop.
- Build produksi membaca `VITE_API_BASE_URL` dari `.env.production`.
- URL produksi diwajibkan menggunakan HTTPS.
- Ditambahkan `VITE_SIG_API_KEY` dan header `X-SIG-API-Key`.
- Backend memiliki middleware API key opsional untuk melindungi CRUD publik.
- Endpoint health sekarang ikut memeriksa koneksi database.
- Cordova hanya mengizinkan koneksi HTTPS dan cleartext HTTP dinonaktifkan.
- Ditambahkan skrip migration/optimization untuk Railway.
- Ditambahkan perintah build Android debug dan release.
