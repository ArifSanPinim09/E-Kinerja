# Quick Start - Manual Testing e-Kinerja Guru

## Setup Awal

### 1. Persiapan Database
```bash
# Pastikan database sudah dibuat
# Update konfigurasi di .env

# Jalankan migration
php artisan migrate:fresh

# Seed Super Admin saja
php artisan db:seed --class=SuperAdminSeeder
```

### 2. Login Super Admin
```
URL: http://your-app-url/login
Email: superadmin@ekinerja.sch.id
Password: SuperAdmin123!
```

### 3. Mulai Testing Manual
Buka dan ikuti panduan lengkap di: **`docs/MANUAL-TESTING-GUIDE.md`**

## Ringkasan Flow Testing

```
TAHAP 1: Super Admin
├── Login
├── Buat Yayasan (1)
├── Buat Sekolah (1)
├── Buat Admin Sekolah (1)
└── Buat Atasan/Kepala Sekolah (1)

TAHAP 2: Admin Sekolah
├── Login
├── Buat Guru (8 orang)
├── Buat KPI (8 item, total bobot 100%)
├── Buat Periode Penilaian
├── Setup Peer Assignment (5 peers per guru)
└── Aktivasi Periode

TAHAP 3: Atasan
├── Login
└── Nilai semua Guru (8 orang)

TAHAP 4: Guru (8 orang)
├── Login masing-masing guru
├── Isi Penilaian Diri
└── Isi Penilaian Sejawat (5 peers)

TAHAP 5: Admin Sekolah
├── Login
└── Monitoring Progress

TAHAP 6: Atasan
├── Login
└── Approval Penilaian (8 guru)

TAHAP 7: Guru
├── Login
└── Lihat Hasil Penilaian

TAHAP 8: Admin Sekolah
├── Login
└── Lihat Laporan Sekolah

TAHAP 9: Super Admin
├── Login
└── Lihat Laporan Global

TAHAP 10-11: Testing Fitur Tambahan & Edge Cases
```

## Data yang Akan Diinput

### Yayasan
- Nama: Yayasan Pendidikan Harapan Bangsa
- Alamat: Jl. Pendidikan No. 123, Jakarta Selatan
- Telepon: 021-7654321
- Email: info@harapanbangsa.sch.id

### Sekolah
- Nama: SMA Harapan Bangsa 1
- NPSN: 20109876
- Alamat: Jl. Merdeka No. 45, Jakarta Selatan 12150
- Telepon: 021-7890123

### Users (selain Super Admin)
```
Admin Sekolah:
- Email: admin.sma1@harapanbangsa.sch.id
- Password: Admin123!

Atasan:
- Email: kepsek.sma1@harapanbangsa.sch.id
- Password: Kepsek123!

8 Guru:
- ahmad.hidayat@harapanbangsa.sch.id / Guru123!
- dewi.lestari@harapanbangsa.sch.id / Guru123!
- rina.wijaya@harapanbangsa.sch.id / Guru123!
- bambang.suryanto@harapanbangsa.sch.id / Guru123!
- sri.wahyuni@harapanbangsa.sch.id / Guru123!
- hendra.gunawan@harapanbangsa.sch.id / Guru123!
- fitri.handayani@harapanbangsa.sch.id / Guru123!
- agus.prasetyo@harapanbangsa.sch.id / Guru123!
```

### Periode
- Nama: Penilaian Kinerja Semester Genap 2025/2026
- Tahun Ajaran: 2025/2026
- Tanggal: 01/04/2026 - 30/04/2026

### KPI (8 item)
1. Penguasaan Materi Pembelajaran (20%)
2. Metode Pembelajaran Inovatif (15%)
3. Pengelolaan Kelas (15%)
4. Penilaian dan Evaluasi Pembelajaran (10%)
5. Kedisiplinan dan Kehadiran (15%)
6. Kerjasama Tim (10%)
7. Komunikasi dengan Siswa dan Orang Tua (10%)
8. Pengembangan Diri dan Profesionalisme (5%)

**Total: 100%**

## Estimasi Waktu

- Setup Awal (Tahap 1-2): 30-45 menit
- Penilaian (Tahap 3-4): 2-3 jam
- Monitoring & Approval (Tahap 5-6): 30 menit
- Laporan (Tahap 7-9): 30 menit
- Testing Tambahan (Tahap 10-11): 1-2 jam

**Total: 4-6 jam**

## Tips

1. Buka multiple browser/incognito untuk login sebagai user berbeda
2. Gunakan password manager untuk menyimpan kredensial
3. Catat bug/issue yang ditemukan
4. Ambil screenshot untuk dokumentasi
5. Test di berbagai browser (Chrome, Firefox, Safari)
6. Test responsive di mobile/tablet

## Troubleshooting

### Email tidak terkirim
```bash
# Check mail configuration di .env
# Gunakan mailtrap.io atau mailhog untuk testing
```

### Session expired cepat
```bash
# Update SESSION_LIFETIME di .env
SESSION_LIFETIME=120
```

### Chart tidak muncul
```bash
# Check browser console
# Pastikan Chart.js CDN loaded
```

## Dokumentasi Lengkap

- **Panduan Testing Manual**: `docs/MANUAL-TESTING-GUIDE.md`
- **Seeder Documentation**: `database/seeders/README.md`
- **Task List**: `.kiro/specs/e-kinerja-guru/tasks.md`

## Support

Jika menemukan issue atau butuh bantuan, dokumentasikan:
1. Langkah yang dilakukan
2. Expected result
3. Actual result
4. Screenshot/error message
5. Browser & device yang digunakan

---

**Selamat Testing! 🚀**
