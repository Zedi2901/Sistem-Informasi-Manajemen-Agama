# SIMA — Sistem Informasi Manajemen Agama (Laravel 11 + Bootstrap 5)

Admin panel internal untuk masjid / musholla / majelis / lembaga dakwah.

## Stack
- Laravel 11 (PHP 8.2+) · MySQL · Bootstrap 5 + Bootstrap Icons · DataTables · SweetAlert2 · Chart.js · DomPDF · Laravel Excel

## Quick Start
```bash
composer install
cp .env.example .env
php artisan key:generate
# edit .env -> DB_DATABASE / DB_USERNAME / DB_PASSWORD
php artisan migrate --seed
php artisan storage:link
php artisan serve
```
Buka http://localhost:8000

### Akun Demo (password: `password`)
| Role | Email |
|---|---|
| Super Admin | superadmin@sima.test |
| Admin Kegiatan | kegiatan@sima.test |
| Admin Keuangan | keuangan@sima.test |
| Admin Inventaris | inventaris@sima.test |
| Admin Media | media@sima.test |
| Pimpinan | pimpinan@sima.test |

## Fitur
Authentication (login/logout/forgot/reset/remember-me, activity log) · Multi-role (6 role) · Middleware `role:` · Dashboard statistik + chart · CRUD Kegiatan / Pengumuman / Keuangan / Inventaris / Media / Kategori · Manajemen User & Role + Permissions · Activity Log · Laporan Export PDF & Excel · SweetAlert + Toast · DataTables · Validasi server-side · CSRF · Hashed password · Upload tervalidasi · Custom 403/404/500.

## Struktur Folder
```
app/
  Http/Controllers/        # Dashboard, CRUD, Auth, Laporan
  Http/Middleware/         # RoleMiddleware, LogActivity
  Models/                  # User, Role, Permission, Kegiatan, Pengumuman, Keuangan, Inventaris, Media, Kategori, ActivityLog, Notification
bootstrap/app.php          # Middleware alias & exception (Laravel 11)
database/migrations/       # 10 migrasi (users, roles, kategori, kegiatan, pengumuman, keuangan, inventaris, media, activity_logs, notifications)
database/seeders/          # DatabaseSeeder lengkap (roles, users, kategori, sample data)
resources/views/           # layouts/app, partials/sidebar+navbar, semua modul + auth + errors + laporan PDF
routes/web.php             # Route grouping per role
```

## Diagram Sistem

### Use Case
```mermaid
flowchart LR
  SA((Super Admin))
  AK((Admin Kegiatan))
  AKu((Admin Keuangan))
  AI((Admin Inventaris))
  AM((Admin Media))
  P((Pimpinan))
  SA --- U1[Manajemen User & Role]
  SA --- U2[Lihat Activity Log]
  AK --- U3[CRUD Kegiatan]
  AM --- U4[CRUD Pengumuman & Media]
  AKu --- U5[CRUD Keuangan]
  AI --- U6[CRUD Inventaris]
  P --- U7[Lihat Laporan]
  SA --- U7
```

### Activity Diagram (Login)
```mermaid
flowchart TD
  A([Mulai]) --> B[Isi email & password]
  B --> C{Valid?}
  C -- ya --> D[Set session]
  D --> E[Catat ActivityLog LOGIN]
  E --> F[Redirect Dashboard]
  C -- tidak --> G[Tampilkan error] --> B
```

### Sequence (Tambah Kegiatan)
```mermaid
sequenceDiagram
  participant U as Admin
  participant B as Browser
  participant R as Route
  participant C as KegiatanController
  participant DB as MySQL
  U->>B: Submit form
  B->>R: POST /kegiatan
  R->>C: store(Request)
  C->>C: validate()
  C->>DB: INSERT kegiatans
  DB-->>C: id
  C->>DB: INSERT activity_logs
  C-->>B: redirect + flash success
  B-->>U: SweetAlert toast
```

### ERD
```mermaid
erDiagram
  USERS ||--o{ ROLE_USER : has
  ROLES ||--o{ ROLE_USER : has
  ROLES ||--o{ PERMISSION_ROLE : has
  PERMISSIONS ||--o{ PERMISSION_ROLE : has
  USERS ||--o{ ACTIVITY_LOGS : creates
  USERS ||--o{ KEGIATANS : creates
  KATEGORIS ||--o{ KEGIATANS : categorizes
  KATEGORIS ||--o{ PENGUMUMEN : categorizes
  KATEGORIS ||--o{ KEUANGANS : categorizes
  KATEGORIS ||--o{ INVENTARIS : categorizes
  KATEGORIS ||--o{ MEDIAS : categorizes
```

### Flowchart Sistem
```mermaid
flowchart LR
  L[Login] --> D[Dashboard]
  D --> K[Kegiatan]
  D --> P[Pengumuman]
  D --> Ku[Keuangan]
  D --> I[Inventaris]
  D --> M[Media]
  D --> Lp[Laporan PDF/Excel]
  D --> S[Setting: User/Role/Log]
```

## Keamanan
- CSRF token di semua form · Password hashing (bcrypt) · Middleware `auth` + `role:` · Validasi server-side · Upload dibatasi MIME + size · Session DB · SQL injection terlindung Eloquent.

## Optimasi
`php artisan config:cache && php artisan route:cache && php artisan view:cache`
Eager loading (`with()`) sudah dipakai di seluruh index controller untuk mencegah N+1.

## Lisensi
MIT
