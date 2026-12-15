# Rasa Sehat — Katering & Langganan Diet

Aplikasi web Laravel untuk mengelola paket menu diet mingguan, nilai kalori, alergen, dan pengiriman katering. Nama pada daftar tugas: **Lutfia Wardhani** (nomor urut 07). 

## Identitas

- Nama: Lutfia Wardhani
- NPM: **2025606601051**
- Kelas: **STI B**
- Tema: Sistem Manajemen Katering & Langganan Diet
- Repository yang disarankan: `pbo-laravel-07-katering`

## Teknologi

- PHP 8.2.12 (XAMPP)
- Laravel 12.77.0
- SQLite untuk demo lokal; Laravel 12 mendukung [MySQL 5.7+](https://laravel.com/php/docs/12.x/database)
- MariaDB 10.4.32 pada XAMPP yang digunakan (kompatibel dengan MySQL)
- Blade, Eloquent ORM, PHPUnit

## Fitur

- Registrasi, login, logout, serta role `admin` dan `user`.
- Dashboard statistik paket, jadwal antar, catatan alergi, dan omzet lunas untuk admin.
- CRUD lengkap untuk paket diet, item menu, profil alergi, dan jadwal pengiriman.
- Validasi form, kepemilikan data, pencarian nama paket, dan filter jenis diet.
- Laporan admin: rekap invoice per bulan, nilai lunas/belum lunas, dan komposisi paket.
- Pembeda: sistem mencocokkan alergi pelanggan dengan alergen setiap menu dan memberi peringatan di dashboard; aturan kalori paket keto dan seimbang dihitung dengan perilaku domain yang berbeda.
- Seeder berisi akun demo dan contoh paket, menu, alergi, invoice, dan pengiriman.

## Menjalankan secara lokal

Pastikan PHP, Composer, dan ekstensi `pdo_sqlite` aktif.

```bash
composer install
copy .env.example .env
php artisan key:generate
```

Buat file `database/database.sqlite`, pastikan `.env` memakai `DB_CONNECTION=sqlite`, lalu jalankan:

```bash
php artisan migrate --seed
php artisan serve
```

Buka `http://127.0.0.1:8000`.

### Akun demo

- Admin: `admin@rasasehat.test` / `password`
- Pelanggan: `pelanggan@rasasehat.test` / `password`

Ganti sandi demo sebelum dipakai pada server yang dapat diakses publik.

## Pemetaan 14 materi PBO

| Materi | Implementasi |
|---|---|
| 1. Pengenalan PBO & Laravel | Struktur Laravel 12, routing di `routes/web.php`, konfigurasi database Laravel. |
| 2. Class & Object | `app/Domain/MealPlan.php`, `KetoDietPlan.php`, `BalancedMealPlan.php`, serta service dan model Eloquent. |
| 3. Property & Method | State paket diet, `dailyCalories()`, `summary()`, dan method service. |
| 4. Constructor & Destructor | `MealPlan::__construct()` menginisialisasi nama, kalori, dan durasi; `__destruct()` menjadi lifecycle hook untuk latihan PBO. |
| 5. Encapsulation | Property `protected` pada domain; getter/setter nama dan durasi. |
| 6. Inheritance | `KetoDietPlan` dan `BalancedMealPlan` memperluas `MealPlan`. |
| 7. Polymorphism | Kedua child class mengoverride `dailyCalories()` dan `summary()`. |
| 8. Abstraction | `MealPlan` abstract, tidak dapat diinstansiasi langsung. |
| 9. Interface | `NutritionCalculableInterface` diterapkan oleh `MealPlan`. |
| 10. Static, Final, Trait | Child class `final`; `DashboardController` memakai trait `FormatsRupiah` untuk formatter rupiah statis. |
| 11. Exception handling | `InvalidMealPlanException` dipakai pada aturan kalori di `MealPlanService`, lalu ditangani controller. |
| 12. Relasi objek/database | Model `User`, `MealPlanRecord`, `MenuItem`, `AllergyProfile`, `Delivery`, `Invoice`; relasi Eloquent dan migrations. |
| 13. MVC & Service Layer | Route → controller → `MealPlanService`/domain → model → Blade. Middleware `role` tersedia untuk pembatasan admin. |
| 14. Testing & publikasi | Feature test di `tests/Feature`; screenshot dashboard dan laporan ada di `docs/screenshots/`; video demo masih perlu ditambahkan. |

## Database

Tabel: `users`, `meal_plan_records`, `menu_items`, `allergy_profiles`, `deliveries`, `invoices` (ditambah tabel bawaan Laravel). Relasi utama: user memiliki banyak paket/alergi/pengiriman/invoice; paket memiliki banyak menu/pengiriman/invoice.

### MySQL melalui XAMPP (opsional)

Buat database kosong bernama `rasa_sehat` melalui phpMyAdmin. Di `.env`, ubah koneksi menjadi `DB_CONNECTION=mysql`, isi `DB_HOST=127.0.0.1`, `DB_PORT=3306`, `DB_DATABASE=rasa_sehat`, `DB_USERNAME=root`, dan `DB_PASSWORD=` sesuai konfigurasi MySQL lokal. Jalankan `php artisan config:clear`, lalu `php artisan migrate --seed`. Untuk demo saat ini SQLite tetap menjadi pilihan bawaan.

## Screenshot aplikasi

### Dashboard admin

![Dashboard admin Rasa Sehat](docs/screenshots/dashboard.png)

### Laporan

![Laporan katering Rasa Sehat](docs/screenshots/reports.png)

Video demo YouTube masih perlu ditambahkan setelah disiapkan.

## Demo dan publikasi

- Video YouTube 15–20 menit: **tambahkan tautan setelah merekam demo dengan kamera aktif**.
- Repository publik: [sistem-manajemen-katering-diet](https://github.com/lutfiawardhani4-svg/sistem-manajemen-katering-diet).
- Lanjutkan riwayat commit bertahap untuk progres praktikum berikutnya.

> Berkas Excel mencantumkan Lutfia Wardhani pada nomor 07 (tema katering), sedangkan baris nomor 37 adalah mahasiswa lain dengan tema peminjaman ruang kampus. Proyek ini mengikuti kecocokan nama mahasiswa pada daftar.
