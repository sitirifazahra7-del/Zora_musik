# Laporan Perancangan Wireframe Antarmuka Pengguna
## Sistem Manajemen Reservasi dan Penjadwalan Zora Musik

---

## 1. Tautan Desain Figma

> [!IMPORTANT]
> Silakan tempelkan atau perbarui tautan proyek Figma Anda pada bagian di bawah ini sebelum dokumen dikumpulkan/dipresentasikan.

| Keterangan | Tautan / Informasi |
| :--- | :--- |
| **Judul Desain** | Wireframe Sistem Reservasi & Penjadwalan Zora Musik |
| **Link Figma** | `[Tempel Link Figma Anda di Sini](https://www.figma.com/design/...)` |
| **Tools Desain** | Figma |
| **Versi / Status** | Wireframe (Low-to-Mid Fidelity) |

---

## 2. Ringkasan Perancangan

Perancangan *wireframe* ini menggambarkan struktur tata letak (*layout*), hirarki informasi, serta alur interaksi antara dua aktor utama dalam sistem **Zora Musik**, yaitu **Pelanggan** dan **Admin**. Seluruh rancangan dibagi ke dalam empat kelompok halaman utama:

1. **Halaman Publik & Eksplorasi Layanan** (Beranda)
2. **Alur Pemesanan Layanan 4 Langkah** (*Multi-step Booking*)
3. **Manajemen Pesanan, Pembayaran & Invoice Pelanggan**
4. **Panel Administrasi & Pelaporan Zora Admin**

---

## 3. Rincian Wireframe per Bagian

### 3.1 Beranda, Pemesanan Langkah 1, Detail Pesanan Pelanggan, & Dashboard Admin

![Wireframe Beranda, Pemesanan Langkah 1, Detail Pemesanan, dan Dashboard Admin](C:/Users/user/.gemini/antigravity/brain/a119605a-d6f0-4f5d-9a75-3f508f546b1f/.user_uploaded/media_1796041053043_6ffd651c.png)

1. **Beranda (Landing Page — Zora Musik)**
   - **Navigasi Atas**: Logo *Zora Musik*, menu `Beranda`, `Katalog`, `Jadwal`, `Tentang Kami`, serta tombol `Login` dan `Daftar`.
   - **Hero Section**: Judul *"Wujudkan Acara Impian Anda"*, deskripsi singkat platform manajemen reservasi dan penjadwalan pertunjukan musik, serta dua tombol utama (`Pesan Sekarang` dan `Lihat Katalog`).
   - **Layanan Kami**: Empat kartu kategori layanan utama (*Band*, *Akustik*, *Orgen*, dan *Sound System*).
2. **Pemesanan Layanan — Langkah 1 (Pilih Layanan)**
   - Menggunakan indikator *stepper* 4 tahap (`1. Pilih Layanan`, `2. Pilih Jadwal`, `3. Data Pemesan`, `4. Ringkasan`).
   - Pelanggan memilih **Kategori Layanan** dan **Paket Layanan**, sementara sistem langsung menampilkan **Estimasi Harga Paket** sebelum lanjut ke langkah berikutnya.
3. **Detail Pemesanan (Pelanggan)**
   - Menampilkan nomor pesanan (`#ORD-...`), status *stepper* progres pesanan (`Dibuat` → `Menunggu Bayar` → `Verifikasi` → `Dikonfirmasi` → `Diproses` → `Selesai`).
   - Memuat panel **Informasi Pesanan** (layanan, tanggal, jam mulai, durasi, lokasi, catatan), **Rincian Pembayaran** (total biaya, jenis DP 50%, status bayar, nominal tagihan, sisa tagihan), serta banner instruksi dengan tombol `Upload Bukti Bayar`.
4. **Dashboard Overview (Zora Admin)**
   - *Sidebar* navigasi Admin (`Dashboard`, `Katalog`, `Jadwal`, `Pemesanan`, `Pembayaran`, `Laporan`).
   - Tiga kartu statistik ringkas (`Total Pesanan`, `Menunggu Verifikasi`, `Selesai`) dan tabel **Pemesanan Terbaru** lengkap dengan aksi `Detail` dan `Ubah Status`.

---

### 3.2 Alur Pemesanan — Langkah 2 (Pilih Jadwal) & Langkah 3 (Data Pemesan)

![Wireframe Pemesanan Langkah 2 dan Langkah 3](C:/Users/user/.gemini/antigravity/brain/a119605a-d6f0-4f5d-9a75-3f508f546b1f/.user_uploaded/media_1796041061460_63b9da0c.png)

1. **Langkah 2 — Pilih Jadwal**
   - **Kalender Ketersediaan**: Menampilkan tanggal dalam bulan berjalan beserta status slot harian dengan kode warna (*Penuh / Maks 2*, *Sisa 1 Slot*, dan *Tersedia*).
   - **Detail Acara**: Form pengisian `Waktu Mulai Acara`, `Jumlah Jam (Durasi)`, dan `Lokasi Acara`, dilengkapi tombol navigasi `Kembali` dan `Selanjutnya`.
2. **Langkah 3 — Data Pemesan**
   - **Form Identitas & Acara**: Input `Nama Lengkap`, `Nomor WhatsApp`, `Email`, `Nama Acara (Opsional)`, dan `Catatan Tambahan (Opsional)` untuk kebutuhan teknis pertunjukan.

---

### 3.3 Alur Pemesanan — Langkah 4 (Ringkasan) & Upload Pembayaran Pelanggan

![Wireframe Pemesanan Langkah 4 dan Upload Pembayaran](C:/Users/user/.gemini/antigravity/brain/a119605a-d6f0-4f5d-9a75-3f508f546b1f/.user_uploaded/media_1796041067637_4eaf6ad2.png)

1. **Langkah 4 — Ringkasan & Konfirmasi Pembayaran**
   - **Ringkasan Pesanan**: Menampilkan rekap akhir layanan, tanggal, waktu & durasi, lokasi acara, atas nama pemesan, dan total biaya.
   - **Pilih Jenis Pembayaran**: Pilihan antara **Bayar DP (Down Payment) 50%** atau **Bayar Lunas (100%)** disertai nominal yang harus dibayar saat itu dan tombol `Konfirmasi Pesanan`.
2. **Upload Pembayaran (Pelanggan)**
   - **Banner Status**: Menunjukkan tagihan aktif (`Status: Menunggu Pembayaran (Tagihan DP)`).
   - **Instruksi Transfer**: Menampilkan rekening tujuan (`Bank BNI`, `A.n. Hesky Wizora`, nomor rekening, nomor pesanan, dan total tagihan).
   - **Konfirmasi Pembayaran**: Area unggah bukti transfer (*drag & drop* format `JPG/PNG/PDF`) dan tombol `Kirim Bukti Pembayaran`.

---

### 3.4 Halaman Invoice Pelanggan

![Wireframe Invoice Zora Musik](C:/Users/user/.gemini/antigravity/brain/a119605a-d6f0-4f5d-9a75-3f508f546b1f/.user_uploaded/media_1796041077000_a49fb4ec.png)

- **Header Invoice**: Identitas **ZORA MUSIK**, alamat & nomor WhatsApp, tombol `Cetak Invoice` dan `Download PDF`, serta badge status pembayaran (`LUNAS`).
- **Informasi Tagihan**: Data pelanggan (`Ditagihkan Kepada`), `Nomor Invoice`, `Tanggal Invoice`, dan `ID Pesanan`.
- **Rincian Biaya**: Tabel deskripsi paket layanan, kuantitas, total harga, potongan **Pembayaran DP (50%)**, **Pelunasan (50%)**, sisa total (`Rp 0`), serta catatan resmi dan tanda tangan *Zora Musik*.

---

### 3.5 Upload Bukti Lanjutan & Daftar Bukti Pembayaran (Admin)

![Wireframe Upload Bukti dan Daftar Bukti Pembayaran Admin](C:/Users/user/.gemini/antigravity/brain/a119605a-d6f0-4f5d-9a75-3f508f546b1f/.user_uploaded/media_1796041093151_21a9003d.png)

1. **Upload Bukti Pembayaran (Pelunasan / Unggah Ulang)**
   - Memungkinkan pelanggan memilih jenis pembayaran (`DP` atau `Pelunasan`) dan mengunggah ulang bukti transfer jika terjadi penolakan atau saat tahap pelunasan.
2. **Bukti Pembayaran (Admin)**
   - Menyediakan kolom pencarian (`Cari pesanan/pelanggan`) dan filter `Status`.
   - Tabel daftar bukti pembayaran (`ID Pesanan`, `Pelanggan`, `Jenis`, `Status`) untuk memudahkan Admin memeriksa transaksi yang menunggu verifikasi.

---

### 3.6 Detail Verifikasi Bukti Pembayaran & Daftar Pemesanan (Admin)

![Wireframe Detail Bukti Pembayaran dan Daftar Pemesanan Admin](C:/Users/user/.gemini/antigravity/brain/a119605a-d6f0-4f5d-9a75-3f508f546b1f/.user_uploaded/media_1796041104416_b2cdada1.png)

1. **Detail Bukti Pembayaran (Admin)**
   - Menampilkan pratinjau gambar bukti transfer beserta detail nominal, tanggal, dan bank pengirim.
   - Dilengkapi tombol keputusan verifikasi: **Valid** (menyetujui pembayaran) dan **Tolak** (menolak bukti agar pelanggan mengunggah ulang).
2. **Daftar Pemesanan (Admin)**
   - Dilengkapi pencarian pesanan, filter `Status`, tabel daftar pesanan (`ID`, `Pelanggan`, `Paket`, `Status`, `Aksi`), serta panel pratinjau cepat detail pesanan di bagian bawah.

---

### 3.7 Data Pelanggan & Laporan Rekap (Admin)

![Wireframe Data Pelanggan dan Laporan Rekap Admin](C:/Users/user/.gemini/antigravity/brain/a119605a-d6f0-4f5d-9a75-3f508f546b1f/.user_uploaded/media_1796041111431_d84ae4f0.png)

1. **Data Pelanggan (Admin)**
   - Kolom pencarian pelanggan (`Cari nama/email`) dan tabel berisi nama, kontak, jumlah pesanan, serta tombol `Lihat` untuk meninjau riwayat pesanan pelanggan.
2. **Laporan & Rekap (Admin)**
   - Filter **Periode**, kartu ringkasan **Total Pesanan** dan **Pendapatan**, serta visualisasi grafik batang horizontal **Rekap Paket** untuk melihat paket layanan paling diminati.

---

## 4. Kesimpulan Pemetaan Wireframe terhadap Kebutuhan Sistem

| No | Halaman Wireframe | Aktor | Fungsi Utama |
| :-: | :--- | :--- | :--- |
| 1 | Beranda | Publik / Pelanggan | Informasi layanan, katalog kategori, dan akses masuk/daftar |
| 2 | Pemesanan Layanan (4 Langkah) | Pelanggan | Pemilihan paket, cek slot kalender, input data acara, dan pilihan DP/Lunas |
| 3 | Detail Pemesanan & Upload Pembayaran | Pelanggan | Pelacakan status pesanan, instruksi transfer, dan unggah bukti bayar |
| 4 | Invoice | Pelanggan | Bukti tagihan resmi dengan opsi cetak dan unduh PDF |
| 5 | Dashboard & Daftar Pemesanan | Admin | Monitoring KPI pesanan, filter status, dan pembaruan status pesanan |
| 6 | Bukti Pembayaran & Verifikasi | Admin | Pemeriksaan daftar bukti transfer dan validasi (`Valid` / `Tolak`) |
| 7 | Data Pelanggan & Laporan Rekap | Admin | Pengelolaan data pelanggan serta rekapitulasi pendapatan dan paket |
