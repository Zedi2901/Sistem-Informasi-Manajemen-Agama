# Sistem Informasi Musholla — v2 (Modern)

Upgrade dari versi awal dengan **3 fitur prioritas**:

1. **Dashboard Statistik Interaktif** (Chart.js, 12 bulan, tren, donut, bar)
2. **Multi Role User** (admin · ketua · bendahara · sekretaris) + activity log + profil + ganti password
3. **Absensi Pengajian dengan QR Code** (generate per acara, scan via kamera, riwayat, integrasi dashboard)

Tetap berbasis **PHP + MySQL + Bootstrap 5**. Tidak merubah struktur folder utama; hanya **menambah** modul baru.

---

## Instalasi

1. Copy folder ini ke `htdocs/` (XAMPP) atau document root server PHP Anda.
2. Buat database & isi schema awal:
   ```
   mysql -u root < database/db_musholla.sql
   ```
3. Jalankan migrasi v2 (idempoten — aman dijalankan ulang):
   ```
   mysql -u root db_musholla < database/migration/001_upgrade.sql
   ```
4. Buka `http://localhost/sistem-informasi-musholla/`.
5. Login dengan akun seed (password semua: **admin123**):

   | Username    | Role        |
   |-------------|-------------|
   | admin       | Admin       |
   | ketua       | Ketua DKM   |
   | bendahara   | Bendahara   |
   | sekretaris  | Sekretaris  |

> Ganti password setiap akun via menu **Profil → Ganti Password** segera setelah deploy.

---

## Hak Akses (ringkasan)

| Modul          | Admin | Ketua | Bendahara | Sekretaris |
|----------------|:-----:|:-----:|:---------:|:----------:|
| Dashboard      |  ✓    |  ✓    |    ✓      |    ✓       |
| Pengurus       |  ✓    |  ✓    |           |    ✓       |
| Jadwal Imam/Adzan | ✓ |  ✓    |           |    ✓       |
| Pengajian      |  ✓    |  ✓    |           |    ✓       |
| Absensi QR     |  ✓    |  ✓    |           |    ✓       |
| Infaq          |  ✓    |  ✓    |    ✓      |            |
| Pengeluaran    |  ✓    | view  |    ✓      |            |
| Laporan        |  ✓    |  ✓    |    ✓      |            |
| Manajemen User |  ✓    |       |           |            |
| Log Aktivitas  |  ✓    |       |           |            |

Implementasi: `backend/helpers/auth_helper.php` → `has_role()`, `require_role()`, `can_see_menu()`.
Sidebar otomatis menyembunyikan menu yang tidak boleh diakses.

---

## Absensi QR Code — alur

1. Sekretaris/Admin masuk ke menu **Absensi QR** → pilih pengajian.
2. Klik **QR** → sistem generate QR berisi link publik `/frontend/scan/index.php?token=...`.
3. Tombol **PNG** untuk download, **Cetak** untuk print, **Refresh QR** untuk invalidate QR lama.
4. Jamaah scan QR pakai kamera HP → form publik muncul → isi nama & no HP → tersimpan.
5. Sistem menolak absen duplikat (unique: pengajian_id + nama + no_hp).
6. Status pengajian bisa di-toggle **open/closed** untuk menutup absensi.
7. Hasil tampil di **Riwayat Absensi** dan **Dashboard** (chart kehadiran).

Library: [`html5-qrcode`](https://github.com/mebjas/html5-qrcode) untuk scan, [`qrcode.js`](https://github.com/soldair/node-qrcode) untuk generate (client-side, tidak perlu install).

---

## Struktur Folder

```
backend/
  api/v1/dashboard_stats.php   ← API JSON utk Chart.js
  auth/                         ← login_process, logout (+ activity log)
  config/koneksi.php
  controllers/
  helpers/                      ← auth_helper.php (role), functions.php
  middleware/role.php           ← shortcut include
  models/                       ← User, Pengurus, Pengajian, Infaq,
                                   Pengeluaran, Absensi, ActivityLog, ...
database/
  db_musholla.sql               ← schema awal
  migration/001_upgrade.sql     ← upgrade v2 (idempoten)
frontend/
  assets/                       ← CSS modern + app.js
  auth/login.php
  dashboard/index.php           ← Chart.js dashboard
  users/                        ← CRUD user + activity log
  profile/                      ← profil + ganti password
  pengeluaran/                  ← CRUD pengeluaran (bendahara)
  absensi/                      ← list, qr, riwayat, toggle
  scan/index.php                ← halaman publik scan QR (no auth)
  pengurus/ jadwal_imam/ jadwal_adzan/ pengajian/ infaq/
  layouts/                      ← header, sidebar role-aware, navbar, footer
```

---

## Catatan Keamanan

- Semua form mutasi pakai **CSRF token** (`csrf_field()`, `csrf_check()`).
- Query semua memakai **prepared statement** (`mysqli` bind_param).
- Input di-sanitize (`sanitize()`) saat output, validasi panjang/jenis di server.
- Session login dicek tiap halaman (`cek_login()`); role dicek di halaman terbatas (`require_role(...)`).
- Activity log dicatat di tabel `user_activity_log` untuk audit.
- Halaman scan publik dibatasi:
  - Wajib token QR valid
  - Status acara harus `open`
  - Unique key cegah double absen
  - IP address dicatat

---

## Pengembangan Lanjutan (saran)

- Tambah multi-musholla (multi-tenant) → kolom `musholla_id` pada semua tabel.
- Notifikasi WhatsApp via API saat ada pengajian baru.
- Export laporan PDF (mPDF / dompdf).
- Push notification jadwal sholat.

Selamat memakai. Barakallahu fiikum.
