# Ride Care Frontend

Frontend prototype untuk website rental mobil Ride Care menggunakan React 19, TypeScript, Vite, Tailwind CSS v4, dan React Router.

## Fitur yang tersedia pada prototype

### Customer
- Landing page dan katalog kendaraan.
- Filter nama, kategori, transmisi, dan harga harian.
- Detail kendaraan dengan tarif per jam dan per hari.
- Minimal penyewaan per jam 5 jam.
- Form checkout dan pemilihan metode Cash, Transfer, atau QRIS.
- Daftar booking, riwayat transaksi, cetak nota demo.
- Pengajuan refund (tampilan dan validasi awal).
- Chat demo dengan admin.
- Login/register tampilan demo.

### Admin
- Dashboard ringkasan.
- CRUD kendaraan dan pengaturan tarif.
- Ubah status armada.
- Manajemen booking.
- Verifikasi pembayaran.
- Daftar transaksi.
- Manajemen refund demo.
- Chat admin demo.
- Tampilan konsep fleet tracking.

## Menjalankan proyek

Pastikan Node.js versi LTS sudah terpasang.

```bash
npm install
npm run dev
```

Buka alamat lokal yang ditampilkan Vite, biasanya `http://localhost:5173`.

Untuk build:

```bash
npm run build
```

## Catatan integrasi backend

Saat ini data contoh disimpan di `localStorage` browser. Ini hanya untuk demonstrasi frontend, bukan penyimpanan transaksi produksi.

Sebelum digunakan sungguhan, hubungkan:
- Login/register ke Laravel Authentication.
- Data mobil dan booking ke Laravel REST API.
- Verifikasi pembayaran ke backend dan payment gateway.
- QRIS asli ke payment gateway.
- Chat ke WebSocket / layanan real-time.
- GPS tracking ke perangkat GPS dan API lokasi.
- Refund ke workflow backend dan proses pengembalian dana.

Jangan menggunakan tombol login demo sebagai autentikasi produksi. Role dan hak akses harus diverifikasi di backend Laravel.
