# Garuda-Hub (Laravel)

Refactor sistem lelang proyek IT dari PHP native ke Laravel
dengan arsitektur MVC dan Eloquent ORM.

## Cara menjalankan

1. Nyalakan MySQL (misalnya lewat Laragon), lalu buat database:
   mysql -u root -e "CREATE DATABASE garuda_hub;"
2. Masuk ke folder project:
   cd garuda-hub-laravel
3. Pasang dependensi:
   composer install
4. Salin file pengaturan:
   copy .env.example .env
5. Atur database di .env:
   DB_CONNECTION=mysql
   DB_DATABASE=garuda_hub
   DB_USERNAME=root
   DB_PASSWORD=
6. Buat kunci aplikasi:
   php artisan key:generate
7. Buat tabel dan isi data contoh:
   php artisan migrate:fresh --seed
8. Jalankan server:
   php artisan serve
9. Buka http://localhost:8000

## Akun contoh (password: password123)

- Klien: budi@example.com
- Developer: dewi@example.com
- Developer: eko@example.com

## Fitur

- Daftar dan login dengan peran klien atau developer
- CRUD proyek (klien)
- Pengajuan dan penarikan penawaran (developer)
- Klien memilih pemenang lelang