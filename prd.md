# Development Plan: E-Arsip Guru SDN 001 Kepenuhan

Sistem manajemen arsip digital yang dirancang khusus untuk memudahkan guru dalam menyimpan dokumen penting serta menyediakan fitur validasi keaslian dokumen berbasis QR Code.

## 1. Spesifikasi Teknis (Tech Stack)

- **Framework:** Laravel 12
- **Authentication:** Laravel Breeze (Starter Kit)
- **Frontend:** Livewire 3 + Tailwind CSS v4
- **UI Components:** Flowbite (untuk Sidebar & Modals)
- **Database:** MySQL 8.0
- **Library Utama:**
  - `simplesoftwareio/simple-qrcode`: Untuk pembuatan QR Code validation.
  - `livewire/volt`: (Opsional) Untuk komponen Livewire yang lebih ramping.

## 2. Sistem Role & Otorisasi

### Definisi Role

| Role      | Deskripsi                                    |
| :-------- | :------------------------------------------- |
| **Admin** | Pengelola utama sistem (Kepala Sekolah / TU) |
| **Guru**  | Pengguna yang mengelola arsip pribadinya      |

### Hak Akses

| Fitur                     | Admin | Guru |
| :------------------------ | :---: | :--: |
| Dashboard (statistik)     |  ✅   |  ✅  |
| Upload arsip              |  ✅   |  ✅  |
| Lihat arsip sendiri       |  ✅   |  ✅  |
| Lihat semua arsip guru    |  ✅   |  ❌  |
| Edit/Hapus arsip sendiri  |  ✅   |  ✅  |
| Edit/Hapus arsip guru     |  ✅   |  ❌  |
| Verifikasi dokumen        |  ✅   |  ❌  |
| Kelola kategori           |  ✅   |  ❌  |
| Kelola user               |  ✅   |  ❌  |
| Lihat log aktivitas       |  ✅   |  ❌  |
| Public verification (QR)  |  🌐   |  🌐  |

> **Implementasi:** Menggunakan Laravel Middleware + Policy. Guru hanya bisa mengakses arsip miliknya sendiri melalui policy `ArchivePolicy`.

## 3. Arsitektur Dashboard (Modern Sidebar)

Dashboard akan dimodifikasi dari standar Laravel Breeze menjadi _fixed sidebar layout_.

### Komponen UI:

- **Sidebar Navigation:** Sidebar permanen di sisi kiri dengan fitur _collapsible_ pada perangkat mobile.
- **Header/Top Bar:** Menampilkan breadcrumbs, fitur pencarian arsip, dan dropdown profil user.
- **Content Area:** Area utama dengan background _slate/gray-50_ untuk menonjolkan kartu dokumen.
- **Dark Mode Toggle:** Integrasi fitur mode gelap menggunakan class `dark` dari Tailwind.
- **Toast Notifications:** Feedback visual untuk setiap aksi user (success, error, warning) menggunakan Livewire events.

### Sidebar Menu

| Menu             | Icon           | Route               | Role        |
| :--------------- | :------------- | :------------------- | :---------- |
| Dashboard        | `home`         | `/dashboard`         | Admin, Guru |
| Arsip Saya       | `folder`       | `/archives`          | Admin, Guru |
| Semua Arsip      | `archive`      | `/admin/archives`    | Admin       |
| Kategori         | `tag`          | `/admin/categories`  | Admin       |
| Kelola User      | `users`        | `/admin/users`       | Admin       |
| Log Aktivitas    | `clipboard`    | `/admin/logs`        | Admin       |
| Profil           | `user`         | `/profile`           | Admin, Guru |

### Dashboard Overview Page

| Komponen                     | Admin                              | Guru                          |
| :--------------------------- | :--------------------------------- | :---------------------------- |
| Statistik Card               | Total arsip, total user, total kategori, arsip terverifikasi | Total arsip saya, per kategori, terverifikasi |
| Chart                        | Arsip per kategori (pie chart)     | Arsip per kategori            |
| Tabel Terbaru                | Arsip terbaru dari semua guru      | Arsip terbaru milik sendiri   |
| Quick Action                 | -                                  | Tombol "Upload Arsip Baru"    |

## 4. Fitur Utama

### A. Manajemen Arsip Pribadi

- **Upload Dokumen:**
  - Format yang didukung: `PDF`, `JPG`, `JPEG`, `PNG`
  - Maksimal ukuran file: **10 MB**
  - Penyimpanan: Laravel Storage disk `local` (folder `storage/app/private/archives/{user_id}/`)
  - Validasi duplikasi berdasarkan hash file
- **Preview Dokumen:**
  - PDF: menggunakan `<iframe>` embedded viewer
  - Image: menggunakan `<img>` dengan lightbox zoom
- **Download Dokumen:** Fitur download file asli dengan middleware authorization.
- **Kategorisasi:** Filter berdasarkan kategori (SK, Ijazah, Sertifikat Pelatihan, Surat Tugas, Lainnya).
- **Pencarian & Filter:**
  - Search by: judul dokumen, nomor dokumen
  - Filter by: kategori, status verifikasi, rentang tanggal upload
  - Sort by: terbaru, terlama, judul A-Z, judul Z-A
  - Pagination: 10 / 25 / 50 per halaman
  - Implementasi: Livewire real-time search dengan debounce 300ms.

### B. QR Code Validation (Integrasi Instansi)

- Setiap dokumen yang diunggah akan mendapatkan **Unique Security Hash** (`SHA-256` dari file content + timestamp + user_id).
- QR Code **di-generate otomatis saat upload**, berisi URL: `{APP_URL}/verify/{hash}`.
- QR Code disimpan sebagai file image di `storage/app/public/qrcodes/`.

#### Halaman Public Verification (`/verify/{hash}`)

Halaman publik **tanpa login** yang menampilkan:

| Field              | Deskripsi                          |
| :----------------- | :--------------------------------- |
| Status             | ✅ Terverifikasi / ⏳ Menunggu Verifikasi / ❌ Tidak Ditemukan |
| Nama Guru          | Nama lengkap pemilik dokumen       |
| NIP                | Nomor Induk Pegawai                |
| Judul Dokumen      | Judul arsip                        |
| No. Dokumen        | Nomor surat/dokumen                |
| Kategori           | Jenis dokumen                      |
| Tanggal Terbit     | Tanggal terbit dokumen             |
| Diverifikasi oleh  | Nama admin yang memverifikasi      |
| Tanggal Verifikasi | Timestamp verifikasi               |

> **Catatan:** Jika dokumen telah dihapus (soft delete), halaman menampilkan pesan "Dokumen tidak ditemukan atau telah dihapus".

### C. Verifikasi Dokumen (Admin Only)

- Admin dapat memverifikasi keaslian dokumen yang diupload guru.
- Status verifikasi: `pending` (default saat upload) → `verified` (setelah admin approve).
- Field yang terupdate saat verifikasi: `is_verified`, `verified_by`, `verified_at`.

### D. Activity Logging

- Setiap aksi penting dicatat secara otomatis:
  - Upload arsip, Edit arsip, Hapus arsip
  - Verifikasi dokumen
  - Download dokumen
  - Login / Logout
- Log mencatat: user, aksi, target, IP address, timestamp.
- Hanya dapat dilihat oleh Admin melalui menu "Log Aktivitas".

### E. Keamanan & Aksesibilitas

- **High-Contrast Mode:** Toggle untuk menunjang inklusivitas aksesibilitas bagi guru.
- **File Protection:** File arsip disimpan di `storage/app/private/` (tidak bisa diakses langsung via URL).
- **Soft Deletes:** Arsip yang dihapus tidak langsung hilang dari database, bisa di-restore jika diperlukan.

### F. UX & Error Handling

- **Toast Notification:** Feedback success/error untuk setiap aksi (Livewire dispatch browser event).
- **Loading States:** Spinner/skeleton saat upload file dan fetch data.
- **Konfirmasi Dialog:** Modal konfirmasi sebelum hapus arsip atau user.
- **Empty States:** Ilustrasi dan pesan panduan saat belum ada data (arsip kosong, kategori kosong).
- **Form Validation:** Validasi real-time pada form input menggunakan Livewire.

## 5. Struktur Database (Schema)

### Tabel `users`

| Field       | Tipe          | Keterangan                    |
| :---------- | :------------ | :---------------------------- |
| id          | BIGINT (PK)   | Auto increment                |
| name        | VARCHAR(255)  | Nama lengkap                  |
| nip         | VARCHAR(20)   | Nomor Induk Pegawai (unique)  |
| email       | VARCHAR(255)  | Email (unique)                |
| password    | VARCHAR(255)  | Hashed password               |
| role        | ENUM          | `admin`, `guru`               |
| jabatan     | VARCHAR(100)  | Jabatan (Guru Kelas, dll)     |
| phone       | VARCHAR(20)   | Nomor telepon (nullable)      |
| avatar      | VARCHAR(255)  | Path foto profil (nullable)   |
| is_active   | BOOLEAN       | Status aktif, default `true`  |
| timestamps  | TIMESTAMP     | created_at, updated_at        |

### Tabel `categories`

| Field       | Tipe          | Keterangan                    |
| :---------- | :------------ | :---------------------------- |
| id          | BIGINT (PK)   | Auto increment                |
| name        | VARCHAR(100)  | Nama kategori                 |
| slug        | VARCHAR(100)  | Slug URL-friendly (unique)    |
| description | TEXT          | Deskripsi kategori (nullable) |
| icon        | VARCHAR(50)   | Nama icon (nullable)          |
| sort_order  | INT           | Urutan tampil, default `0`    |
| timestamps  | TIMESTAMP     | created_at, updated_at        |

### Tabel `archives`

| Field            | Tipe          | Keterangan                              |
| :--------------- | :------------ | :-------------------------------------- |
| id               | BIGINT (PK)   | Auto increment                          |
| user_id          | BIGINT (FK)   | Relasi ke `users.id`                    |
| category_id      | BIGINT (FK)   | Relasi ke `categories.id`              |
| title            | VARCHAR(255)  | Judul dokumen                           |
| document_number  | VARCHAR(100)  | Nomor surat/dokumen (nullable)          |
| description      | TEXT          | Deskripsi dokumen (nullable)            |
| file_path        | VARCHAR(500)  | Path file di storage                    |
| file_name        | VARCHAR(255)  | Nama file asli saat upload              |
| file_size        | BIGINT        | Ukuran file dalam bytes                 |
| file_type        | VARCHAR(10)   | Ekstensi file (pdf, jpg, png)           |
| issue_date       | DATE          | Tanggal terbit dokumen (nullable)       |
| expiry_date      | DATE          | Tanggal kadaluarsa (nullable)           |
| validation_hash  | VARCHAR(64)   | SHA-256 hash untuk QR (unique)          |
| qr_code_path     | VARCHAR(500)  | Path file QR Code (nullable)            |
| is_verified      | BOOLEAN       | Status verifikasi, default `false`      |
| verified_by      | BIGINT (FK)   | User ID admin yang verifikasi (nullable)|
| verified_at      | TIMESTAMP     | Waktu verifikasi (nullable)             |
| status           | ENUM          | `active`, `archived`                    |
| timestamps       | TIMESTAMP     | created_at, updated_at                  |
| deleted_at       | TIMESTAMP     | Soft delete (nullable)                  |

### Tabel `activity_logs`

| Field       | Tipe          | Keterangan                              |
| :---------- | :------------ | :-------------------------------------- |
| id          | BIGINT (PK)   | Auto increment                          |
| user_id     | BIGINT (FK)   | Relasi ke `users.id`                    |
| archive_id  | BIGINT (FK)   | Relasi ke `archives.id` (nullable)      |
| action      | VARCHAR(50)   | Aksi: upload, edit, delete, verify, download, login, logout |
| description | TEXT          | Detail aksi (nullable)                  |
| ip_address  | VARCHAR(45)   | IP address user                         |
| user_agent  | VARCHAR(500)  | Browser user agent                      |
| timestamps  | TIMESTAMP     | created_at                              |

### Tabel `settings`

| Field | Tipe         | Keterangan                          |
| :---- | :----------- | :---------------------------------- |
| id    | BIGINT (PK)  | Auto increment                      |
| key   | VARCHAR(100) | Key setting (unique)                |
| value | TEXT         | Value setting                       |
| timestamps | TIMESTAMP | created_at, updated_at            |

### Relasi Antar Tabel

```
users (1) ──── (N) archives
categories (1) ──── (N) archives
users (1) ──── (N) activity_logs
archives (1) ──── (N) activity_logs
users (1) ──── (N) archives.verified_by
```

## 6. Roadmap Implementasi

### Minggu 1: Inisialisasi & UI Dasar

1. Install Laravel 12 & Laravel Breeze (Livewire stack).
2. Setup Tailwind CSS v4 & Flowbite.
3. Modifikasi `layouts/app.blade.php` → Flowbite Sidebar layout.
4. Konfigurasi Dark Mode & High-Contrast Mode toggle.
5. Migrasi database lengkap (semua tabel).
6. Seeder untuk kategori default (SK, Ijazah, Sertifikat Pelatihan, Surat Tugas, Lainnya).
7. Seeder untuk admin default.

### Minggu 2: Core Backend & CRUD

1. Eloquent Model & Relationship (User, Category, Archive, ActivityLog).
2. Middleware authorization & `ArchivePolicy`.
3. Livewire component: CRUD Arsip (create, read, update, delete).
4. File upload dengan validasi (tipe, ukuran, duplikasi).
5. Preview dokumen (PDF & Image viewer).
6. Download dokumen dengan authorization.
7. Search, filter, sort, pagination (Livewire).
8. Dashboard overview page (statistik, chart, tabel terbaru).
9. Toast notifications & loading states.

### Minggu 3: QR Code, Validasi & User Management

1. Integrasi `simple-qrcode` — generate QR saat upload.
2. Halaman publik `/verify/{hash}` untuk verifikasi dokumen.
3. Fitur verifikasi dokumen oleh admin (approve/reject).
4. Activity logging (otomatis pada setiap aksi penting).
5. Halaman log aktivitas (admin only).
6. User management — CRUD user oleh admin.
7. Testing QR Code scanning via smartphone.

### Minggu 4: Polish, Testing & Deploy

1. Empty states & konfirmasi dialog.
2. Form validation & error handling menyeluruh.
3. Optimasi performa query (eager loading, indexing).
4. Responsive testing (mobile, tablet, desktop).
5. Security review (file access, authorization, XSS, CSRF).
6. Deployment ke server sekolah/hosting.
7. Dokumentasi penggunaan untuk guru.

## 7. Kategori Default (Seeder)

| Nama                | Slug                 |
| :------------------ | :------------------- |
| Surat Keputusan     | `surat-keputusan`    |
| Ijazah              | `ijazah`             |
| Sertifikat Pelatihan| `sertifikat-pelatihan`|
| Surat Tugas         | `surat-tugas`        |
| Lainnya             | `lainnya`            |

## 8. Contoh Struktur Folder

```
app/
├── Http/
│   ├── Middleware/
│   │   └── EnsureUserIsAdmin.php
│   └── Controllers/
│       └── VerificationController.php      # Public QR verification
├── Livewire/
│   ├── Dashboard.php
│   ├── Archives/
│   │   ├── ArchiveList.php
│   │   ├── ArchiveCreate.php
│   │   └── ArchiveEdit.php
│   └── Admin/
│       ├── UserManagement.php
│       ├── CategoryManagement.php
│       ├── AllArchives.php
│       └── ActivityLogs.php
├── Models/
│   ├── User.php
│   ├── Category.php
│   ├── Archive.php
│   └── ActivityLog.php
├── Policies/
│   └── ArchivePolicy.php
└── Services/
    ├── QrCodeService.php
    └── ActivityLogService.php

resources/views/
├── layouts/
│   └── app.blade.php                       # Sidebar layout
├── livewire/
│   ├── dashboard.blade.php
│   ├── archives/
│   └── admin/
├── components/
│   ├── sidebar.blade.php
│   ├── toast.blade.php
│   └── empty-state.blade.php
└── verify.blade.php                        # Public verification page

database/
├── migrations/
│   ├── create_users_table.php
│   ├── create_categories_table.php
│   ├── create_archives_table.php
│   ├── create_activity_logs_table.php
│   └── create_settings_table.php
└── seeders/
    ├── CategorySeeder.php
    └── AdminSeeder.php
```

## 9. Contoh Struktur Sidebar (Blade/Tailwind)

```html
<aside
  id="logo-sidebar"
  class="fixed top-0 left-0 z-40 w-64 h-screen pt-20 transition-transform -translate-x-full bg-white border-r border-gray-200 sm:translate-x-0 dark:bg-gray-800 dark:border-gray-700"
>
  <div class="h-full px-3 pb-4 overflow-y-auto bg-white dark:bg-gray-800">
    <ul class="space-y-2 font-medium">
      <li>
        <a
          href="{{ route('dashboard') }}"
          class="flex items-center p-2 text-gray-900 rounded-lg dark:text-white hover:bg-gray-100 dark:hover:bg-gray-700 group {{ request()->routeIs('dashboard') ? 'bg-gray-100 dark:bg-gray-700' : '' }}"
        >
          <svg class="w-5 h-5 text-gray-500 transition duration-75 dark:text-gray-400 group-hover:text-gray-900 dark:group-hover:text-white" fill="currentColor" viewBox="0 0 20 20">...</svg>
          <span class="ml-3">Dashboard</span>
        </a>
      </li>
      <li>
        <a
          href="{{ route('archives.index') }}"
          class="flex items-center p-2 text-gray-900 rounded-lg dark:text-white hover:bg-gray-100 dark:hover:bg-gray-700 group {{ request()->routeIs('archives.*') ? 'bg-gray-100 dark:bg-gray-700' : '' }}"
        >
          <svg class="w-5 h-5 text-gray-500 transition duration-75 dark:text-gray-400 group-hover:text-gray-900 dark:group-hover:text-white" fill="currentColor" viewBox="0 0 20 20">...</svg>
          <span class="ml-3">Arsip Saya</span>
        </a>
      </li>

      {{-- Admin Only Menu --}}
      @if(auth()->user()->role === 'admin')
      <li class="pt-4 mt-4 border-t border-gray-200 dark:border-gray-700">
        <span class="px-2 text-xs font-semibold text-gray-400 uppercase">Admin</span>
      </li>
      <li>
        <a href="{{ route('admin.archives') }}" class="flex items-center p-2 text-gray-900 rounded-lg dark:text-white hover:bg-gray-100 dark:hover:bg-gray-700 group">
          <svg class="w-5 h-5 text-gray-500" fill="currentColor" viewBox="0 0 20 20">...</svg>
          <span class="ml-3">Semua Arsip</span>
        </a>
      </li>
      <li>
        <a href="{{ route('admin.categories') }}" class="flex items-center p-2 text-gray-900 rounded-lg dark:text-white hover:bg-gray-100 dark:hover:bg-gray-700 group">
          <svg class="w-5 h-5 text-gray-500" fill="currentColor" viewBox="0 0 20 20">...</svg>
          <span class="ml-3">Kategori</span>
        </a>
      </li>
      <li>
        <a href="{{ route('admin.users') }}" class="flex items-center p-2 text-gray-900 rounded-lg dark:text-white hover:bg-gray-100 dark:hover:bg-gray-700 group">
          <svg class="w-5 h-5 text-gray-500" fill="currentColor" viewBox="0 0 20 20">...</svg>
          <span class="ml-3">Kelola User</span>
        </a>
      </li>
      <li>
        <a href="{{ route('admin.logs') }}" class="flex items-center p-2 text-gray-900 rounded-lg dark:text-white hover:bg-gray-100 dark:hover:bg-gray-700 group">
          <svg class="w-5 h-5 text-gray-500" fill="currentColor" viewBox="0 0 20 20">...</svg>
          <span class="ml-3">Log Aktivitas</span>
        </a>
      </li>
      @endif
    </ul>
  </div>
</aside>
```
