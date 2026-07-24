# Cold-n-Coder — Sistem Informasi Inventaris Barang

Aplikasi web manajemen inventaris untuk bisnis, dibangun sebagai proyek Ujian Akhir Semester mata kuliah Pemrograman Web Lanjut. Aplikasi ini membantu mencatat data produk, memantau pergerakan stok masuk/keluar, serta menghasilkan laporan inventori secara otomatis.

**Nama:** Daniel El Hakim
**NIM:** 230170190

---

## Fitur Utama

- **Autentikasi**: Login & Register dengan verifikasi email (Laravel Breeze)
- **CRUD Barang & Kategori**: kelola data barang lengkap dengan sistem keamanan relasi kategori
- **Manajemen Stok Otomatis**: pencatatan barang masuk/keluar yang otomatis menambah/memotong stok utama
- **Role & Hak Akses**: Admin (akses penuh) dan User/Karyawan (akses transaksi/stok saja)
- **Dashboard Analitik**: ringkasan total barang, peringatan stok menipis (<10), dan jumlah transaksi hari ini
- **Export Laporan**: pencetakan laporan data inventaris dalam format PDF (Eksklusif Admin)
- **REST API**: endpoint untuk mengambil data barang dan data login dalam format JSON, teruji di Postman
- **Responsive Design**: tampilan menyesuaikan desktop maupun mobile secara otomatis

---

## Teknologi yang Digunakan

- Laravel 11 (PHP 8.x)
- Laravel Breeze (Autentikasi)
- MySQL
- Tailwind CSS
- barryvdh/laravel-dompdf (Export PDF)
- Laragon / XAMPP (local development environment)

---

## Cara Instalasi & Menjalankan

### Prasyarat
- PHP >= 8.1
- Composer
- Node.js & NPM
- MySQL

### Langkah instalasi

1. Clone repository
git clone https://github.com/FROSTyni/Cold-n-Coder.git
cd Cold-n-Coder

2. Install dependency PHP & JavaScript
composer install
npm install

3. Salin file environment
cp .env.example .env
php artisan key:generate

4. Buat database MySQL (contoh: cold_n_coder_db), lalu sesuaikan .env
DB_DATABASE=cold_n_coder_db
DB_USERNAME=root
DB_PASSWORD=
Serta atur MAIL_MAILER untuk SMTP Gmail (App Password), jika ingin mengetest fitur verifikasi via Gmail.(membutuhkan App Password dari google) saya sarankan cukup gunakan email demo yang sudah di verifikasi.

5. Jalankan migrasi 
php artisan migrate

6. Compile asset frontend
npm run build

7. Jalankan server
php artisan serve

Buka http://localhost:8000 di browser.

---

## Akun Demo

| Role | Email | Password |
|---|---|---|
| Admin | coldncoderadmin@gmail.com | sihitam2901 |
| User | leins2901@gmail.com | sihitam2901 |

---

## Dokumentasi Screenshot

### 1. Autentikasi

**Halaman Login & Register**
<img width="1920" height="1020" alt="image" src="https://github.com/user-attachments/assets/0211c964-b921-4154-8894-b63381a6d0ca" />
<img width="1920" height="1020" alt="image" src="https://github.com/user-attachments/assets/e23a7ae6-d058-4e6b-ba27-bf53816fb1be" />


**Verifikasi Email**
<img width="1920" height="1020" alt="image" src="https://github.com/user-attachments/assets/f43e6fea-6104-474c-bd57-57436794aac9" />

### 2. Dashboard Real-Time
**Admin**
<img width="1920" height="1020" alt="image" src="https://github.com/user-attachments/assets/431033ae-d2ed-4ad1-83bb-67b351f103dd" />
**User**
<img width="1920" height="1020" alt="image" src="https://github.com/user-attachments/assets/4f5b4ca1-9ade-456c-8a78-38eea6a66bac" />

### 3. CRUD Barang & Kategori

**Daftar Kategori**
<img width="1920" height="1020" alt="image" src="https://github.com/user-attachments/assets/09e2be19-e74d-456b-8d08-5a0c6c506bc0" />

**Daftar & Edit Barang**
**Admin**
<img width="1920" height="1020" alt="image" src="https://github.com/user-attachments/assets/5ba67463-b6ca-40c9-be56-fe3289e7f620" />
**User**
<img width="1920" height="1020" alt="image" src="https://github.com/user-attachments/assets/72900573-b977-4f6b-ba94-c82d401dd4ba" />

### 4. Manajemen Transaksi (Stok)

**Input Barang Masuk/Keluar & Riwayat**
**Admin**
<img width="1920" height="1020" alt="image" src="https://github.com/user-attachments/assets/e2c83b54-ccb9-4dbf-ad3a-d1450b647880" />
**User**
<img width="1920" height="1020" alt="image" src="https://github.com/user-attachments/assets/ad7a46ce-f031-4ecb-b35f-9f979f31f672" />

### 5. Kelola Pengguna (User Management)
<img width="1920" height="1020" alt="image" src="https://github.com/user-attachments/assets/a959a2a6-df99-486f-8cfa-4f1fbf2118fa" />

### 6. REST API — Pengujian Postman

**GET Data Barang (JSON)**
<img width="1920" height="1020" alt="image" src="https://github.com/user-attachments/assets/a278813a-0031-4b52-8d4f-f07d14364418" />

**POST Data Login (JSON)**
<img width="1920" height="1020" alt="image" src="https://github.com/user-attachments/assets/f6875752-2427-4f6a-95b4-b130b101f6ab" />

### 7. Responsive Design

**Tampilan Desktop & Mobile**
<img width="1920" height="1020" alt="image" src="https://github.com/user-attachments/assets/34e11e90-e9c1-46b8-bdf2-af90e30a6f1a" />
<img width="1920" height="1020" alt="image" src="https://github.com/user-attachments/assets/6f934fc4-3df7-4ee3-92db-4c48e523b710" />

### 8. Export Laporan

**Hasil Export PDF**
<img width="1917" height="1017" alt="image" src="https://github.com/user-attachments/assets/e564cccf-01d4-48cf-9636-374a3acc6b45" />

---

## Struktur Role & Hak Akses

| Fitur | Admin | User |
|---|---|---|
| Dashboard | Ya | Ya |
| Manajemen Transaksi (Stok) | Ya | Ya |
| CRUD Barang | Ya | Tidak |
| CRUD Kategori | Ya | Tidak |
| Kelola Pengguna (Ubah Role) | Ya | Tidak |
| Export Laporan PDF | Ya | Tidak |

---

## Catatan

## 🛠️ Troubleshooting (Penyelesaian Masalah)

Jika Anda mengalami kendala saat pertama kali menjalankan aplikasi inventaris ini di komputer lokal, berikut adalah beberapa solusi cepat untuk masalah yang paling sering terjadi:

**1. Tampilan Web Berantakan / Gaya Tailwind CSS Tidak Memuat**
Jika halaman terlihat berantakan, polos, atau fitur *Dark Mode* tidak berfungsi, kemungkinan besar *server* Vite untuk Tailwind belum berjalan. Buka jendela terminal baru di proyek Anda, lalu jalankan:
> `npm install` (Jika baru pertama kali melakukan *clone*)
> `npm run dev`
*(Catatan: Biarkan terminal yang menjalankan `npm run dev` ini tetap terbuka dan menyala selama Anda membuka aplikasi).*

**2. Tautan Verifikasi Email / Lupa Password Tidak Terkirim**
Secara bawaan, Laravel membutuhkan *server* email untuk mengirim tautan. Jika Anda menjalankan aplikasi ini di *localhost*, Anda memiliki tiga opsi penyelesaian:
*   **Opsi A (Tanpa Kirim Email Asli):** Ubah pengaturan di fail `.env` menjadi `MAIL_MAILER=log`. Tautan verifikasi tidak akan dikirim ke email, melainkan akan dicetak di dalam fail `storage/logs/laravel.log`.
*   **Opsi B (Gunakan SMTP Gmail Asli):** Jika Anda ingin mengirim email sungguhan, Anda harus menggunakan **Google App Password**. Atur fail `.env` Anda seperti ini:
    ```env
    MAIL_MAILER=smtp
    MAIL_HOST=smtp.gmail.com
    MAIL_PORT=587 
    MAIL_USERNAME=email_anda@gmail.com
    MAIL_PASSWORD=16_digit_app_password_anda_tanpa_spasi
    MAIL_ENCRYPTION=tls
    MAIL_FROM_ADDRESS=email_anda@gmail.com
    ```
    *(Jika Port `587` diblokir oleh provider internet (ISP), ubah menjadi `MAIL_PORT=465` dan `MAIL_ENCRYPTION=ssl`).*
    Setelah mengubah `.env`, wajib jalankan terminal: `php artisan config:clear`
*   **Opsi C (Solusi Blokir ISP Agresif dengan Cloudflare WARP):** Jika Anda sudah mengikuti Opsi B namun proses pengiriman email lambat (lalu *timeout* / *error*), kemungkinan besar ISP Anda memblokir lalu lintas SMTP secara paksa. Unduh dan aktifkan aplikasi **Cloudflare WARP (1.1.1.1)** di komputer Anda. Ini akan mengenkripsi jaringan lokal Anda dan terbukti sangat ampuh menembus pemblokiran *port* saat pengembangan lokal.

**3. Error Database "Base table or view not found"**
Jika Anda mendapatkan *error* merah ini saat mencoba *login* atau membuka halaman, itu artinya tabel *database* Anda masih kosong. Pastikan Anda sudah membuat *database* yang namanya sesuai dengan `DB_DATABASE` di fail `.env`, lalu jalankan:
> `php artisan migrate`

**4. Tampilan Halaman Tidak Berubah Setelah Kode Diedit**
Sistem *cache* bawaan Laravel sering kali menahan tampilan (HTML/Blade) versi lama untuk mempercepat pemuatan web. Untuk memaksa Laravel membaca ulang kode terbaru Anda, jalankan perintah ini di terminal:
> `php artisan view:clear`

Proyek ini dibuat secara khusus untuk memenuhi Tugas Akhir / UAS mata kuliah Pemrograman Web Lanjut.
