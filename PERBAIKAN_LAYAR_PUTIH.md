# Perbaikan layar putih pada Framework7

## Penyebab

Pada `Frontend_SIG/src/app.f7` sebelumnya terdapat:

```javascript
export default () => $render;
```

Bentuk singkat tersebut tidak dapat dikompilasi dengan benar oleh `rollup-plugin-framework7` yang dipakai project. Hasil kompilasinya menjadi JavaScript tidak valid, sehingga browser hanya menampilkan halaman putih.

## Perbaikan

Kode diubah menjadi:

```javascript
export default () => {
  return $render;
};
```

## Cara menjalankan ulang

Tutup server frontend dengan `Ctrl+C`, lalu dari folder `Frontend_SIG` jalankan:

```bash
npm run dev
```

Buka kembali:

```text
http://127.0.0.1:5173
```

Jika halaman lama masih tersimpan di browser, tekan `Ctrl+F5`.

Backend tetap dijalankan pada terminal lain:

```bash
cd Backend_SIG
php artisan serve --host=127.0.0.1 --port=8000
```
