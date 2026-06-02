# PANDUAN PENGUJIAN SELENIUM & CARA RESTORE
## REST API LARAVEL • OS WINDOWS NATIVE

Dokumen ini berisi panduan lengkap **dari awal sampai akhir** tentang cara menyiapkan environment, mengeksekusi pengujian otomatis Selenium menggunakan PHPUnit secara **Native Windows**, serta langkah-langkah **mengembalikan (restore) sistem** ke keadaan semula setelah pengujian selesai.

---

## 📋 DAFTAR ISI
1. [Persiapan & Pengujian Native Windows](#1-persiapan--pengujian-native-windows)
2. [Alur Skenario Pengujian yang Berjalan](#2-alur-skenario-pengujian-yang-berjalan)
3. [Cara Mengembalikan Keadaan Semula (Restore / Clean Up)](#3-cara-mengembalikan-keadaan-semula-restore--clean-up)
4. [Penyelesaian Masalah (Troubleshooting)](#4-penyelesaian-masalah-troubleshooting)

---

## 1. PERSIAPAN & PENGUJIAN NATIVE WINDOWS

Pengujian ini dijalankan secara langsung dan cepat di sistem operasi Windows host Anda tanpa setup virtualisasi Docker/WSL. Anda disarankan membuka **3 tab Terminal atau PowerShell** terpisah di Windows.

### 🚀 LANGKAH 1: Siapkan Database SQLite Testing
Buka **Terminal / PowerShell (Tab 1)** di Windows Anda pada direktori proyek `blog-api`, lalu jalankan migrasi database SQLite terisolasi:
```powershell
# 1. Bersihkan config cache agar env testing terdeteksi bersih
php artisan config:clear

# 2. Jalankan migrasi khusus environment testing
$env:APP_ENV="testing"
php artisan migrate:fresh --force
```

### 🚀 LANGKAH 2: Jalankan Laravel Dev Server (Testing Mode)
Tetap di **Tab 1**, jalankan server pengembangan Laravel lokal pada port `8000` dengan memaksakan environment `testing` agar Laravel terhubung ke database SQLite testing:
```powershell
$env:APP_ENV="testing"
php artisan serve
```
> [!NOTE]  
> Biarkan terminal ini tetap terbuka dan berjalan selama proses pengujian.

### 🚀 LANGKAH 3: Jalankan ChromeDriver Lokal Windows
Buka **Terminal / PowerShell Kedua (Tab 2)**, lalu aktifkan ChromeDriver yang sesuai dengan versi browser Chrome Anda (contoh menggunakan versi 148):
```powershell
npx chromedriver@148.0.0 --port=4444
```
*(Pastikan port diatur pada `4444`)*

### 🚀 LANGKAH 4: Eksekusi Automated Test Suite
Buka **Terminal / PowerShell Ketiga (Tab 3)**, lalu jalankan suite pengujian Selenium menggunakan PHPUnit:
```powershell
vendor/bin/phpunit -c phpunit.selenium.xml
```

---

## 2. ALUR SKENARIO PENGUJIAN YANG BERJALAN

Saat tes berjalan, Anda akan menyaksikan otomasi penuh berkecepatan tinggi yang stabil dan presisi:
1. **Membuka Halaman**: Browser membuka konsol QA `/qa/api-client`.
2. **Registrasi Akun Baru**: Mengisi nama, email acak, password secara cepat, lalu klik daftarkan. Layar otomatis bergulung mulus ke feed postingan artikel.
3. **Validasi Input 422**: Mengklik posting artikel kosong. Terminal log mencatat error, modal dialog glassmorphic kustom "Validasi Gagal" muncul, lalu ditutup otomatis dengan mengeklik button "MENGERTI".
4. **Membuat Post Sukses**: Mengisi formulir postingan, memposting, dan layar bergulung otomatis menyoroti artikel baru yang terbit di feed.
5. **Mengedit Post Inline**: Mengklik tombol Edit, layar otomatis terpusat di form edit inline, memperbarui judul, mengklik Simpan, dan layar scroll kembali ke kartu artikel terupdate.
6. **Menulis Komentar Baru**: Mengklik Komentar, bergeser otomatis ke drawer komentar, menulis komentar, dan daftar komentar ter-scroll otomatis ke komentar terbawah.
7. **Menghapus Komentar**: Mengklik tombol hapus komentar, modal konfirmasi kustom muncul, menyetujuinya, dan komentar hilang dari daftar.
8. **Menghapus Post Artikel**: Mengklik hapus artikel, modal konfirmasi kustom muncul, menyetujuinya, dan artikel hilang dari feed.
9. **Logout & Countdown**: Mengklik logout, status sesi kembali ke Guest, halaman menggulung layar fokus penuh kembali ke Terminal Log, mencetak hitung mundur 5 detik secara dinamis, dan menutup Chrome pengujian secara bersih.

---

## 3. CARA MENGEMBALIKAN KEADAAN SEMULA (RESTORE / CLEAN UP)

Setelah pengujian selesai, bersihkan seluruh sisa testing agar sistem kembali ke keadaan development biasa:

### 🧹 LANGKAH 1: Matikan Dev Server & ChromeDriver
* Tekan tombol **`Ctrl + C`** pada terminal serve Laravel (Tab 1) untuk mematikan server pengujian.
* Tekan tombol **`Ctrl + C`** pada terminal ChromeDriver (Tab 2) untuk menghentikannya.

### 🧹 LANGKAH 2: Hapus File Database SQLite Testing
Hapus database pengujian sementara agar tidak memenuhi penyimpanan lokal. Hapus file `database/testing.sqlite` atau file database SQLite testing yang baru ter-generate di folder database.

### 🧹 LANGKAH 3: Kembalikan Laravel ke Mode Development Utama (MySQL)
Untuk kembali melakukan coding biasa menggunakan database MySQL default Anda:
1. Jalankan serve Laravel biasa di terminal tanpa variabel environment testing:
   ```bash
   php artisan serve
   ```
2. Sistem Anda sekarang telah **pulih 100%** ke konfigurasi database MySQL awal. Anda dapat mengakses `/qa/api-client` secara manual di browser lokal via `http://localhost:8000/qa/api-client` dan itu akan dilayani oleh database MySQL lokal Anda.

---

## 4. PENYELESAIAN MASALAH (TROUBLESHOOTING)

### 🔴 Masalah 1: "Validasi Gagal" modal dialog tidak hilang saat testing
* **Solusi**: Pastikan Anda menggunakan versi pengujian terbaru di `HomepageTest.php`. Robot Selenium sekarang diinstruksikan untuk mengeklik `#btn-confirm-ok` secara otomatis di akhir Skenario 3 untuk melepaskan fokus/blocking modal.

### 🔴 Masalah 2: ElementNotInteractableException saat mengisi form artikel
* **Penyebab**: Modal kustom masih dalam proses transisi penutupan, atau Debugbar Laravel menghalangi selector tombol.
* **Solusi**: Pengujian kami telah dilengkapi dengan *Explicit Waits* dan *JavaScript Executor clicks* (`executeScript("arguments[0].click();")`) yang menjamin kestabilan interaksi tombol terlepas dari adanya Debugbar atau transisi visual modal.
