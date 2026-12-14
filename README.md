# EcoPulse — Sistem Pelaporan & Pemulihan Lingkungan Perkotaan (SDG 11)

![PHP 8.x](https://img.shields.io/badge/PHP-8.x-777BB4?logo=php&logoColor=white)
![Laravel](https://img.shields.io/badge/Laravel-13.x-FF2D20?logo=laravel&logoColor=white)
![MySQL/PostgreSQL](https://img.shields.io/badge/Database-MySQL%20%2F%20PostgreSQL-4479A1?logo=mysql&logoColor=white)
![Bootstrap 5](https://img.shields.io/badge/Bootstrap-5-7952B3?logo=bootstrap&logoColor=white)

Dokumentasi Proyek Akhir Semester **Pengembangan Aplikasi Web Full Stack Berbasis Laravel**.

EcoPulse adalah sistem siklus tertutup (*closed-loop workflow*) untuk mengelola laporan insiden lingkungan perkotaan, penugasan petugas, dan audit pemulihan Ruang Terbuka Hijau (RTH). Satu alur menghubungkan pemetaan zona, pelaporan warga, tindak lanjut lapangan, serta pencatatan dampak.

## Latar Belakang & Keselarasan SDG 11

Penanganan tumpukan sampah liar dan sumbatan drainase di kawasan perkotaan dapat terlambat ketika laporan, penugasan, dan tindak lanjut lapangan tersebar. Tanpa catatan hasil dan bukti pasca-penanganan, transparansi pemeliharaan fasilitas publik dan RTH juga terbatas. EcoPulse menyediakan alur pencatatan yang menghubungkan insiden dengan penanganan dan audit hasilnya.

Aplikasi ini selaras dengan **SDG 11 — Sustainable Cities and Communities**:

- **Target 11.6:** mendukung upaya mengurangi dampak lingkungan perkotaan per kapita melalui pencatatan laporan, kategori insiden, serta berat limbah yang benar-benar tertangani.
- **Target 11.7:** mendukung pemantauan dan pemeliharaan ruang publik yang aman dan layak melalui data kondisi zona serta luas area yang dicatat pulih.

## Business Value (Nilai Bisnis & Dampak Terukur)

Dashboard menghitung ulang agregat ketika dimuat; aplikasi tidak mengirim pembaruan *push* secara langsung.

1. **Efisiensi Anggaran Operasional:** selisih jumlah `allocated_budget` pada tugas berstatus selesai dengan jumlah `actual_cost` pada log pemulihan. Nilai negatif berarti biaya aktual melampaui alokasi.
2. **Kepatuhan Service Level Agreement (SLA):** persentase log dengan `is_sla_met = true` dari seluruh log. SLA terpenuhi jika `completed_at` tidak melewati `sla_deadline`. Jika belum ada log, implementasi dashboard menampilkan 100%.
3. **Akumulasi Limbah Tertangani:** jumlah `actual_waste_collected_kg` dari seluruh log pemulihan, dalam **kg**.
4. **Pemulihan Aset RTH:** jumlah `restored_area_m2` dari seluruh log pemulihan, dalam **m²**.

## Business Model Canvas (BMC)

Rancangan berikut bersifat konseptual untuk implementasi pemerintah kota/Dinas Lingkungan Hidup/pengelola kawasan; modul transaksi pendapatan tidak tersedia di aplikasi.

| Blok BMC | Rancangan EcoPulse |
|---|---|
| *Customer Segments* | Pemerintah kota, Dinas Lingkungan Hidup, pengelola fasilitas/kawasan, serta warga sebagai pelapor dan penerima manfaat. |
| *Value Propositions* | Alur insiden sampai audit yang terpusat; metrik biaya, SLA, limbah tertangani, dan luas area pulih yang dapat ditelusuri. |
| *Channels* | Aplikasi web EcoPulse untuk operator dan pengguna terautentikasi; sosialisasi melalui kanal layanan resmi pemerintah kota. |
| *Customer Relationships* | Pelaporan dan tindak lanjut tiket yang tercatat, dashboard kinerja, serta koordinasi antara operator dan petugas. |
| *Revenue Streams* | Model pengadaan/operasional layanan pemerintah, misalnya pembiayaan APBD atau kontrak implementasi dan dukungan; bukan pembayaran di dalam aplikasi. |
| *Key Resources* | Aplikasi dan basis data, data zona, petugas lapangan, perangkat dokumentasi, serta infrastruktur penyimpanan foto. |
| *Key Activities* | Memetakan zona, menerima dan mengelola laporan, menerbitkan penugasan, memantau SLA, memverifikasi pemulihan, dan melaporkan dampak. |
| *Key Partnerships* | Pemerintah kota/DLH, pengelola RTH dan fasilitas, petugas kebersihan, komunitas/warga, serta penyedia infrastruktur teknologi. |
| *Cost Structure* | Pengembangan dan pemeliharaan aplikasi, hosting dan penyimpanan bukti foto, pelatihan operator, serta biaya operasional penanganan lapangan. |

## Fitur Utama Sistem

- **Dashboard Dampak & Analitik Real-Time:** menampilkan KPI limbah tertangani, luas area pulih, kepatuhan SLA, dan selisih anggaran. Angka dihitung saat dashboard diminta, bukan melalui pembaruan langsung tanpa muat ulang.
- **Manajemen Master Zona & Fasilitas RTH (`eco_zones`):** mencatat kode, kecamatan, lokasi, luas, kondisi, dan jenis fasilitas (`rth_taman`, `tps3r`, `drainase`, `biopori`). Penghapusan ditolak jika zona masih memiliki laporan `pending` atau `assigned`.
- **Pelaporan Insiden & Auto-Ticketing (`environmental_reports`):** tiket dibuat otomatis dengan pola `ECO-YYYYMMDD-XXXX`; foto awal opsional. Severity `critical` mengubah kondisi zona menjadi `kritis`; severity `high` mengubah kondisi `baik` menjadi `perlu_perawatan`.
- **Penugasan Petugas & Penetapan SLA (`cleanup_tasks`):** mencatat petugas, pemberi tugas, tenggat, anggaran, dan catatan peralatan. Pembuatan tugas mengubah status laporan menjadi `assigned`. Sistem tidak memiliki tabel atau pengelolaan armada kendaraan.
- **Audit Pemulihan & Galeri Before–After (`restoration_logs`):** foto sesudah opsional; log menyimpan berat, luas pulih, biaya, dan hasil SLA. Waktu penyelesaian dibandingkan dengan tenggat secara otomatis. Tugas menjadi `completed` dan laporan `resolved`; zona kembali `baik` hanya jika tidak ada laporan aktif berkeparahan `high` atau `critical` lainnya. Halaman detail laporan menampilkan foto before/after jika tersedia.

Peran yang tersedia pada data pengguna adalah `admin`, `warga`, `koordinator`, dan `petugas`. Rute aplikasi mewajibkan autentikasi, tetapi belum menerapkan pembatasan akses berbasis peran.

## Alur Kerja Sistem (End-to-End MVP Workflow)

1. **Pemetaan zona (`eco_zones`):** admin mencatat zona, fasilitas, lokasi, luas, dan kondisi.
2. **Pelaporan warga (`environmental_reports`):** laporan menghubungkan insiden ke zona, menghasilkan tiket, dan dapat memperbarui status kondisi zona berdasarkan severity.
3. **Penugasan (`cleanup_tasks`):** koordinator memilih laporan yang belum ditugaskan, petugas, tenggat SLA, anggaran, dan catatan peralatan; laporan berubah menjadi `assigned`.
4. **Audit pemulihan (`restoration_logs`):** petugas/auditor mencatat bukti serta hasil aktual; sistem menghitung SLA, mengubah status tugas/laporan, dan memperbarui agregat dampak.

## Arsitektur Database & ERD

![ERD EcoPulse SDG 11](docs/erd-ecopulse.png)

Relasi Eloquent: `User` memiliki banyak laporan (`environmentalReports`), tugas sebagai petugas (`assignedTasks`), dan log yang diverifikasi (`verifiedLogs`). `EcoZone` memiliki banyak laporan (`reports`). `EnvironmentalReport` terhubung ke pelapor dan zona (`reporter`, `ecoZone`) serta memiliki satu tugas (`cleanupTask`). `CleanupTask` terhubung ke laporan, petugas, dan pemberi tugas (`report`, `officer`, `assigner`) serta memiliki satu log (`restorationLog`). `RestorationLog` terhubung ke tugas dan verifikator (`cleanupTask`, `verifier`). Kolom `report_id` dan `task_id` unik, sehingga relasi lanjutan pada masing-masing parent maksimal satu.

Nilai enum utama: peran `admin`, `warga`, `koordinator`, `petugas`; jenis fasilitas `rth_taman`, `tps3r`, `drainase`, `biopori`; kondisi zona `baik`, `perlu_perawatan`, `kritis`; kategori insiden `sampah_liar`, `drainase_tersumbat`, `kerusakan_rth`, `pencemaran_air`; severity `low`, `medium`, `high`, `critical`; status laporan `pending`, `assigned`, `resolved`, `rejected`; status tugas `scheduled`, `on_site`, `completed`.

## Matriks Pembagian Tugas Tim (4 Anggota)

| Anggota dan peran | Nama | NIM | Tabel | Cabang |
|---|---|---|---|---|
| Anggota 1 — Ketua Kelompok / Admin Zona | Khoirun Roifah | `2513020058` | `eco_zones` | `feature/eco-zones` |
| Anggota 2 — Warga Pelapor | Anggi Mahardika Dwi Utami | `2513020070` | `environmental_reports` | `feature/environmental-reports` |
| Anggota 3 — Koordinator Lapangan | Anisa Alifia Nur Rahma Izzatti | `2513020075` | `cleanup_tasks` | `feature/cleanup-tasks` |
| Anggota 4 — Petugas & Auditor | Maulinda Putri Tufah | `2513020061` | `restoration_logs` | `feature/restoration-logs` |

## Ringkasan Pengujian MVP (UAT & Skenario End-to-End)

Tabel berikut merangkum hasil pengujian fungsional (*User Acceptance Testing*) alur siklus tertutup aplikasi EcoPulse secara *end-to-end* pada lingkungan pengembangan lokal.

| ID Uji | Skenario Pengujian | Hasil yang Diharapkan | Status |
|---|---|---|---|
| UAT-01 | Buat zona baru, lalu coba hapus zona yang memiliki laporan aktif. | Zona tersimpan; penghapusan ditolak selama ada laporan `pending` atau `assigned`. | Lulus (Passed) |
| UAT-02 | Kirim laporan dengan severity `critical` pada zona yang dipilih. | Tiket otomatis terbentuk dan kondisi zona berubah menjadi `kritis`. | Lulus (Passed) |
| UAT-03 | Tugaskan laporan pending kepada petugas dengan tenggat SLA valid dan uji tenggat yang sudah lewat. | Tugas tersimpan dan laporan menjadi `assigned`; tenggat lampau ditolak saat pembuatan. | Lulus (Passed) |
| UAT-04 | Simpan log dengan waktu selesai sebelum/pada tenggat dan sesudah tenggat. | `is_sla_met` sesuai perbandingan waktu; tugas/laporan menjadi selesai; selisih anggaran dan biaya aktual tercatat pada dashboard. | Lulus (Passed) |
| UAT-05 | Simpan foto before dan after, lalu buka detail laporan. | Foto yang tersedia tampil pada galeri before-after; masing-masing foto tetap opsional. | Lulus (Passed) |
| UAT-06 | Bandingkan dashboard dengan data beberapa log pemulihan dan tugas selesai. | KPI limbah, luas pulih, persentase SLA, dan selisih anggaran sama dengan agregat data tersimpan. | Lulus (Passed) |

## Panduan Instalasi & Menjalankan Proyek Secara Lokal

Prasyarat: PHP **8.3 atau lebih baru**, Composer, dan database MySQL/PostgreSQL (atau SQLite sesuai konfigurasi lokal). Bootstrap 5.3.3 dimuat dari CDN.

```powershell
# Ganti URL_REPOSITORI dan FOLDER_PROYEK dengan nilai proyek.
git clone URL_REPOSITORI
Set-Location FOLDER_PROYEK
composer install
Copy-Item .env.example .env
```

Konfigurasikan koneksi database pada `.env`. Contoh MySQL:

```dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=ecopulse
DB_USERNAME=root
DB_PASSWORD=
```

Untuk PostgreSQL gunakan `DB_CONNECTION=pgsql`, port (umumnya `5432`), nama database, username, dan password yang sesuai. `.env.example` menggunakan SQLite sebagai default awal.

```powershell
php artisan key:generate
php artisan storage:link
php artisan migrate:fresh --seed
php artisan serve
```

Aplikasi dapat diakses melalui `http://127.0.0.1:8000`.

> **Catatan kondisi kode saat ini:** setup database bersih belum dapat dijalankan berhasil pada checkout ini. Migrasi `026_12_01_000004_create_restoration_logs_table.php` diurutkan sebelum migrasi `cleanup_tasks`, sehingga tabel target foreign key belum tersedia. Selain itu, `DatabaseSeeder` memanggil `EnvironmentalReportSeeder` dan `RestorationLogSeeder`, tetapi kelas tersebut belum tersedia di `database/seeders/`. Perbaiki urutan/nama migrasi dan lengkapi seeder sebelum menjalankan setup. `migrate:fresh` menghapus semua tabel pada database yang dikonfigurasi; jangan jalankan pada database berisi data penting.

## Akun Demo & Pengujian

`DatabaseSeeder.php` mendefinisikan akun dengan kata sandi default `password`:

| Email | Peran |
|---|---|
| `admin@ecopulse.id` | Admin zona (`admin`) |
| `warga@ecopulse.id` | Warga pelapor (`warga`) |
| `koordinator@ecopulse.id` | Koordinator lapangan (`koordinator`) |
| `petugas@ecopulse.id` | Petugas lapangan (`petugas`) |

Akun dibuat sebelum seeder lanjutan yang saat ini belum tersedia dipanggil. Setelah kendala migrasi dan seeder diperbaiki, jalankan tes otomatis dengan `php artisan test`.

## Standar Git Workflow Kelompok

- `main` adalah cabang produksi dan hanya menerima perubahan stabil.
- `develop` adalah cabang integrasi dan pengujian bersama.
- Kembangkan pekerjaan pada cabang `feature/*`, sesuai pembagian tugas tim.
- Gunakan awalan commit `feat:`, `fix:`, `style:`, atau `docs:` sesuai jenis perubahan.
- Ajukan *Pull Request* ke `develop` atau `main` sesuai tahap; wajib lakukan *code review* silang antaranggota sebelum penggabungan.

---

## Dokumentasi Framework Laravel

<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [Eloquent ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework.

In addition, [Laracasts](https://laracasts.com) contains thousands of video tutorials on a range of topics including modern PHP, Laravel, and testing.

You can also watch bite-sized lessons with real-world projects on [Laravel Learn](https://laravel.com/learn), where you will be guided through building a Laravel application from scratch while learning PHP fundamentals.

## Agentic Development

Laravel's predictable structure and conventions make it ideal for AI coding agents like Claude Code, Cursor, and GitHub Copilot. Install [Laravel Boost](https://laravel.com/docs/ai) to supercharge your AI workflow:

```bash
composer require laravel/boost --dev

php artisan boost:install
```

Boost provides your agent 15+ tools and skills that help agents build code while following best practices.

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In addition, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
