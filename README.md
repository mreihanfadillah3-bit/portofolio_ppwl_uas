# Portofolio Kelompok — Katalog Karya Digital

Aplikasi katalog portofolio berbasis Laravel 13 untuk menampilkan karya tim, pencarian & filter lanjutan, panel admin CRUD, galeri gambar, queue notifikasi pesan masuk, REST API, serta deployment Docker Compose.

## Domain & Fitur Kelompok
- **Tema Domain:** Portofolio Karya Digital
- **Field Khusus Domain (tabel `projects`):** `project_url` dan `project_date`
- **2 Fitur Tambahan Kelompok:**
  1. **Filter Rentang Tanggal** (`date_from` sampai `date_to` berdasarkan `project_date` di `/items`)
  2. **Halaman Statistik Admin** (`/post/statistics` — ringkasan status item, jumlah item per kategori & tag, serta statistik pesan masuk)

## Instalasi Lokal
```bash
git clone https://github.com/mreihanfadillah3-bit/portofolio_ppwl_uas.git
cd portofolio_ppwl_uas
composer install
npm install && npm run build
cp .env.example .env
php artisan key:generate
php artisan storage:link
php artisan migrate:fresh --seed
```
Lalu jalankan server lokal dan queue worker di dua terminal terpisah:
```bash
php artisan serve
php artisan queue:work
```

## Akun Contoh
- **Admin:** `admin@example.com` / `password123`
- **User Biasa:** `user@example.com` / `password123`

## Daftar Endpoint REST API
- `GET /api/items` — Daftar proyek berstatus `published` (mendukung `?category=` dan `?featured=1`)
- `GET /api/items/{slug}` — Detail satu proyek `published`
- `GET /api/categories` — Daftar kategori beserta jumlah proyek `published`
- `GET /api/tags` — Daftar seluruh tag

## Deployment Docker Compose
Pastikan `.env` sudah ada (minimal memiliki `APP_KEY`), lalu jalankan:
```bash
docker compose up -d --build
docker compose exec -u www-data app php artisan migrate:fresh --seed --force
docker compose exec -u www-data app php artisan optimize
```
Aplikasi berjalan dalam mode `production` (`APP_ENV=production`, `APP_DEBUG=false`) dengan 3 service (`app`, `queue`, `db` MariaDB) dan dapat diakses di `http://localhost:8080`.

## Diagram ERD
```mermaid
erDiagram
    CATEGORIES ||--o{ PROJECTS : "memiliki"
    PROJECTS ||--o{ PROJECT_IMAGES : "punya_galeri"
    PROJECTS }o--o{ TAGS : "project_tag"

    USERS {
        bigint id PK
        string name
        string email
        enum role
    }
    CATEGORIES {
        bigint id PK
        string name
        string slug
    }
    TAGS {
        bigint id PK
        string name
        string slug
    }
    PROJECTS {
        bigint id PK
        bigint category_id FK
        string title
        string slug
        string short_description
        text description
        enum status
        date project_date
        string project_url
        string repository_url
        string thumbnail
        boolean is_featured
    }
    PROJECT_IMAGES {
        bigint id PK
        bigint project_id FK
        string image
        string caption
        int sort_order
    }
    CONTACTS {
        bigint id PK
        string name
        string email
        string subject
        text message
        boolean is_read
    }
```

## Video UAS
- Video demo kelompok: https://youtu.be/bAmew9AmcsQ
- Video bedah kode Reihan: https://youtu.be/QMBfavSDvig
- Video bedah kode Farrel: https://youtu.be/eaPp9Zlaijk?si=9-GKN-C0v4ptZ1Lv
- Video bedah kode Esqi: https://www.youtube.com/watch?v=bAmew9AmcsQ

## Pembagian Kerja
| Anggota | NIM | Fitur yang dikerjakan | File utama |
| ------- | --- | --------------------- | ---------- |
| Muhammad Reihan Fadillah | 25/556528/SV/25950 | Halaman publik, search/filter/sorting, filter rentang tanggal, cache publik | `PortfolioController`, `PortfolioCache`, `views/portofolio/*` |
| Farrel Raditya | 25/557571/SV/26195 | Dashboard 5 card, CRUD item, thumbnail/gallery, CRUD kategori + invalidation, statistik admin | `DashboardController`, `ProjectController`, `CategoryController`, `StatisticsController`, `views/post/*` |
| Hammaam Muhammad Shidqii W. | 25/563968/SV/26781 | REST API + Resource + Rate limit, form kontak + queue/failed job, admin contacts, feature tests, Docker | `ProjectApiController`, `CategoryApiController`, `TagApiController`, `ProjectResource`, `ContactController`, `SendContactNotification`, `tests/Feature/*`, `docker-compose.yml` |
