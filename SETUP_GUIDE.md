# SmartFlood - Sistem Monitoring dan Peringatan Dini Banjir

Aplikasi web Laravel untuk sistem monitoring banjir berbasis IoT di Kabupaten Bandung.

## 📋 Fitur Utama

- **Autentikasi & Role Management**: Login/Register dengan role Admin dan User
- **CRUD Lokasi Sensor**: Admin dapat mengelola lokasi sensor banjir
- **CRUD Laporan Banjir**: User dan Admin dapat membuat dan mengelola laporan dengan upload file
- **Dashboard**: Dashboard berbeda untuk Admin dan User
- **RESTful API**: API lengkap untuk integrasi dengan aplikasi lain
- **Responsive Design**: UI modern dan responsif dengan Bootstrap 5

## 🚀 Setup & Instalasi

### 1. Clone Repository
```bash
cd c:\Users\alghi\Herd\smartflood
```

### 2. Install Dependencies
```bash
composer install
npm install
```

### 3. Setup Environment
```bash
cp .env.example .env
```

Edit file `.env` dan konfigurasi database:
```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=smartflood
DB_USERNAME=root
DB_PASSWORD=
```

### 4. Generate Application Key
```bash
php artisan key:generate
```

### 5. Buat Database
Buat database MySQL bernama `smartflood`:
```sql
CREATE DATABASE smartflood;
```

### 6. Run Migrations
```bash
php artisan migrate
```

### 7. Seed Database (Buat akun admin dan user)
```bash
php artisan db:seed --class=UserSeeder
```

### 8. Create Storage Link
```bash
php artisan storage:link
```

### 9. Jalankan Server
```bash
php artisan serve
```

Akses aplikasi di: `http://localhost:8000`

## 👥 Akun Contoh

| Role | Email | Password |
|------|-------|----------|
| Admin | admin@smartflood.com | password |
| User | user@smartflood.com | password |

## 📁 Struktur Project

```
smartflood/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Auth/LoginController.php
│   │   │   ├── Auth/RegisterController.php
│   │   │   ├── DashboardController.php
│   │   │   ├── LokasiSensorController.php
│   │   │   ├── LaporanController.php
│   │   │   └── Api/
│   │   │       ├── AuthController.php
│   │   │       └── LaporanApiController.php
│   │   └── Middleware/IsAdmin.php
│   ├── Models/
│   │   ├── User.php
│   │   ├── LokasiSensor.php
│   │   └── Laporan.php
│   └── Policies/LaporanPolicy.php
├── resources/
│   ├── views/
│   │   ├── layouts/main.blade.php
│   │   ├── partials/navbar.blade.php
│   │   ├── auth/login.blade.php
│   │   ├── auth/register.blade.php
│   │   ├── dashboard/admin.blade.php
│   │   ├── dashboard/user.blade.php
│   │   ├── lokasi/
│   │   │   ├── index.blade.php
│   │   │   ├── create.blade.php
│   │   │   └── edit.blade.php
│   │   └── laporan/
│   │       ├── index.blade.php
│   │       ├── create.blade.php
│   │       ├── edit.blade.php
│   │       └── show.blade.php
├── routes/
│   ├── web.php
│   └── api.php
└── database/
    └── migrations/
```

## 🔑 Role & Permission

### Admin
- ✅ Akses semua menu
- ✅ Mengelola lokasi sensor (Create, Read, Update, Delete)
- ✅ Melihat semua laporan
- ✅ Menghapus laporan user

### User
- ✅ Akses dashboard
- ✅ Membuat laporan
- ✅ Melihat laporan milik sendiri
- ✅ Mengedit laporan milik sendiri
- ✅ Menghapus laporan milik sendiri
- ❌ Tidak bisa akses lokasi sensor

## 🔗 API Endpoints

### Authentication

#### Login
```
POST /api/auth/login
Content-Type: application/json

{
  "email": "admin@smartflood.com",
  "password": "password"
}
```

#### Register
```
POST /api/auth/register
Content-Type: application/json

{
  "name": "Nama User",
  "email": "user@example.com",
  "password": "password",
  "password_confirmation": "password"
}
```

#### Logout
```
POST /api/auth/logout
Authorization: Bearer {TOKEN}
```

### Laporan

#### Get All Laporan
```
GET /api/laporan
Authorization: Bearer {TOKEN}
```

#### Create Laporan
```
POST /api/laporan
Authorization: Bearer {TOKEN}
Content-Type: multipart/form-data

{
  "lokasi_sensor_id": 1,
  "ketinggian_air": 150,
  "status_risiko": "tinggi",
  "deskripsi": "Deskripsi laporan",
  "foto_bukti": <file>
}
```

#### Get Laporan Detail
```
GET /api/laporan/{id}
Authorization: Bearer {TOKEN}
```

#### Update Laporan
```
PUT /api/laporan/{id}
Authorization: Bearer {TOKEN}
Content-Type: multipart/form-data

{
  "lokasi_sensor_id": 1,
  "ketinggian_air": 150,
  "status_risiko": "tinggi",
  "deskripsi": "Deskripsi laporan",
  "foto_bukti": <file> (optional)
}
```

#### Delete Laporan
```
DELETE /api/laporan/{id}
Authorization: Bearer {TOKEN}
```

## 📊 Database Schema

### Users Table
- id
- name
- email
- password
- role (admin/user)
- created_at
- updated_at

### Lokasi Sensors Table
- id
- nama_lokasi
- kecamatan
- deskripsi
- created_at
- updated_at

### Laporans Table
- id
- user_id (FK)
- lokasi_sensor_id (FK)
- ketinggian_air
- status_risiko (rendah/sedang/tinggi/kritis)
- deskripsi
- foto_bukti
- created_at
- updated_at

## 🛠 Teknologi

- **Laravel 10**: Framework PHP
- **MySQL**: Database
- **Bootstrap 5**: CSS Framework
- **Font Awesome**: Icons
- **Sanctum**: API Authentication

## 📝 Catatan

- File upload disimpan di: `storage/app/public/laporan/`
- Pastikan folder `storage` memiliki write permission
- Gunakan `php artisan storage:link` untuk membuat symbolic link

## 🐛 Troubleshooting

### Error: Migration table tidak ditemukan
```bash
php artisan migrate:fresh
php artisan db:seed --class=UserSeeder
```

### Error: File tidak bisa diupload
```bash
# Set permission folder storage
chmod -R 775 storage/
php artisan storage:link
```

### Error: Token invalid pada API
- Pastikan token diambil dari response login
- Pastikan token dikirim di header `Authorization: Bearer {TOKEN}`
- Token akan expire sesuai setting

## 📞 Support

Untuk pertanyaan lebih lanjut, hubungi tim development SmartFlood Bandung.

---

**© 2025 Smart City Bandung. All rights reserved.**
