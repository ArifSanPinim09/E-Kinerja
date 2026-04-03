# Database Seeders

## Available Seeders

### 1. SuperAdminSeeder
Seeder untuk membuat akun Super Admin saja. Digunakan untuk manual testing.

**Akun yang dibuat:**
```
Email: superadmin@ekinerja.sch.id
Password: SuperAdmin123!
Role: Super Admin
```

**Cara menjalankan:**
```bash
php artisan db:seed --class=SuperAdminSeeder
```

Atau uncomment di `DatabaseSeeder.php`:
```php
$this->call([
    SuperAdminSeeder::class,
]);
```

Kemudian jalankan:
```bash
php artisan db:seed
```

### 2. CompleteDataSeeder
Seeder lengkap dengan semua data (Yayasan, Sekolah, Users, KPI, Periode, dll). Digunakan untuk development/demo.

**Cara menjalankan:**
```bash
php artisan db:seed --class=CompleteDataSeeder
```

Atau uncomment di `DatabaseSeeder.php`:
```php
$this->call([
    CompleteDataSeeder::class,
]);
```

## Workflow untuk Manual Testing

1. **Fresh Migration**
   ```bash
   php artisan migrate:fresh
   ```

2. **Seed Super Admin Only**
   ```bash
   php artisan db:seed --class=SuperAdminSeeder
   ```

3. **Login sebagai Super Admin**
   - Email: `superadmin@ekinerja.sch.id`
   - Password: `SuperAdmin123!`

4. **Ikuti Panduan Manual Testing**
   - Buka file: `docs/MANUAL-TESTING-GUIDE.md`
   - Ikuti tahap 1-11 untuk testing lengkap

## Workflow untuk Development/Demo

1. **Fresh Migration dengan Complete Data**
   ```bash
   php artisan migrate:fresh --seed
   ```
   
   Atau:
   ```bash
   php artisan migrate:fresh
   php artisan db:seed --class=CompleteDataSeeder
   ```

2. **Login dengan berbagai akun yang sudah dibuat**

## Reset Database

Untuk reset database dan mulai dari awal:

```bash
# Reset dan seed Super Admin saja
php artisan migrate:fresh
php artisan db:seed --class=SuperAdminSeeder

# Atau reset dan seed semua data
php artisan migrate:fresh --seed
```

## Notes

- Pastikan database sudah dibuat sebelum menjalankan migration
- Pastikan konfigurasi database di `.env` sudah benar
- Password default untuk semua akun menggunakan bcrypt hashing
- Untuk production, jangan lupa ganti password default
