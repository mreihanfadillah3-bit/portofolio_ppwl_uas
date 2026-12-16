<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Contact;
use App\Models\Project;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin Portofolio',
                'password' => Hash::make('password123'),
                'role' => 'admin',
            ]
        );

        User::updateOrCreate(
            ['email' => 'user@example.com'],
            [
                'name' => 'Pengunjung Terdaftar',
                'password' => Hash::make('password123'),
                'role' => 'user',
            ]
        );

        $categoryNames = [
            'Web Application',
            'Mobile App',
            'REST API',
            'UI Design',
        ];

        $categories = collect($categoryNames)->map(function (string $name) {
            return Category::updateOrCreate(
                ['slug' => Str::slug($name)],
                ['name' => $name]
            );
        });

        $tagNames = [
            'Laravel',
            'PHP',
            'MySQL',
            'Tailwind CSS',
            'JavaScript',
            'Docker',
        ];

        $tags = collect($tagNames)->map(function (string $name) {
            return Tag::updateOrCreate(
                ['slug' => Str::slug($name)],
                ['name' => $name]
            );
        });

        $projectTitles = [
            'Sistem Informasi Manajemen Kos',
            'Portal Akademik Kampus Terpadu',
            'Aplikasi Kasir UMKM Berbasis Web',
            'Platform Donasi Sosial Transparan',
            'API Gateway Layanan Pengiriman',
            'Dashboard Monitoring IoT Suhu Ruangan',
            'Aplikasi Booking Lapangan Futsal',
            'Katalog Produk Kerajinan Lokal',
            'Sistem Antrean Klinik Kesehatan',
            'Landing Page Event Teknologi Kampus',
            'Aplikasi Pencatat Keuangan Pribadi',
            'Website Profil Studio Arsitektur',
            'Portal Lowongan Kerja Mahasiswa',
            'REST API Inventaris Gudang Barang',
            'Aplikasi Pemesanan Catering Harian',
            'Dashboard Analitik Penjualan Retail',
            'Sistem Peminjaman Alat Laboratorium',
            'Desain Antarmuka Aplikasi Belajar Bahasa',
            'Aplikasi Manajemen Tugas Tim Agile',
            'Website Direktori Wisata Daerah',
            'Portal Berita Komunitas Programmer',
            'Sistem Ticketing Helpdesk Kampus',
            'Aplikasi Jadwal Kuliah Pintar',
            'REST API Pembayaran Tagihan Digital',
            'Desain Sistem Komponen E-Commerce',
        ];

        foreach ($projectTitles as $index => $title) {
            $slug = Str::slug($title);
            $isPublished = $index < 21; // 21 published, 4 draft (memenuhi syarat minimal 20 item tampil)
            $isFeatured = $isPublished && $index < 6;

            $project = Project::updateOrCreate(
                ['slug' => $slug],
                [
                    'category_id' => $categories[$index % $categories->count()]->id,
                    'title' => $title,
                    'short_description' => "Ringkasan proyek {$title} yang dibangun menggunakan praktik arsitektur web modern.",
                    'description' => "Proyek {$title} dikembangkan untuk memecahkan kebutuhan nyata pengguna dengan fokus pada keandalan data, kecepatan respon, keamanan akses, dan tampilan antarmuka yang bersih.",
                    'status' => $isPublished ? 'published' : 'draft',
                    'project_date' => now()->subDays($index * 12)->format('Y-m-d'),
                    'project_url' => "https://demo.portfolio-kelompok.test/{$slug}",
                    'repository_url' => "https://github.com/portfolio-kelompok/{$slug}",
                    'thumbnail' => null,
                    'is_featured' => $isFeatured,
                ]
            );

            $randomTagIds = $tags->random(rand(2, 3))->pluck('id')->all();
            $project->tags()->sync($randomTagIds);
        }

        $contacts = [
            [
                'name' => 'Budi Santoso',
                'email' => 'budi@example.com',
                'subject' => 'Tawaran Kolaborasi Website',
                'message' => 'Halo tim, kami tertarik bekerja sama untuk pembuatan portal perusahaan.',
                'is_read' => false,
            ],
            [
                'name' => 'Siti Aminah',
                'email' => 'siti@example.com',
                'subject' => 'Pertanyaan Tentang Proyek API',
                'message' => 'Apakah dokumentasi API dari proyek inventaris tersedia untuk publik?',
                'is_read' => false,
            ],
            [
                'name' => 'Andi Wijaya',
                'email' => 'andi@example.com',
                'subject' => 'Feedback Tampilan Portofolio',
                'message' => 'Desain katalognya rapi dan mudah dicari lewat filter kategori.',
                'is_read' => true,
            ],
            [
                'name' => 'Dewi Lestari',
                'email' => 'dewi@example.com',
                'subject' => 'Konsultasi Proyek Skripsi',
                'message' => 'Boleh minta referensi struktur database yang digunakan di proyek klinik?',
                'is_read' => true,
            ],
        ];

        foreach ($contacts as $contact) {
            Contact::updateOrCreate(
                ['email' => $contact['email'], 'subject' => $contact['subject']],
                $contact
            );
        }
    }
}