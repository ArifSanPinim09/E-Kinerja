# 📘 e-Kinerja Laravel Project

## 🚀 Cara Menjalankan Project

1. **Clone Repository**

```bash
git clone https://github.com/username/nama-project.git
cd nama-project
```

2. **Install Dependency**

```bash
composer install
npm install
npm run build
```

3. **Setup Environment**

```bash
cp .env.example .env
php artisan key:generate
```

4. **Konfigurasi Database (.env)**

```env
DB_DATABASE=e_kinerja
DB_USERNAME=root
DB_PASSWORD=
```

5. **Migrasi & Seeder**

```bash
php artisan migrate --seed
```

6. **Storage Link (Wajib untuk upload file / profile)**

```bash
php artisan storage:link
```

7. **Jalankan Server**

```bash
php artisan serve
```

Akses di: http://127.0.0.1:8000

---

## 🔐 Login Super Admin

* **Email:** [superadmin@ekinerja.sch.id](mailto:superadmin@ekinerja.sch.id)
* **Password:** SuperAdmin123!

---

## ⚠️ Catatan

* Pastikan database `e_kinerja` sudah dibuat
* Jika tampilan error (Vite), jalankan: `npm run build`
* Jika gambar tidak muncul, jalankan: `php artisan storage:link`
