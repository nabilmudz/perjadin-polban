# 🏛️ Aplikasi Web Perjadin Polban

Aplikasi berbasis **Laravel** untuk mengelola sistem *Perjalanan Dinas* di Politeknik Negeri Bandung (Polban).  
Dibangun menggunakan **Laravel 10** dan **PHP 8.2**.

---

## ⚙️ Kebutuhan Sistem

Sebelum memulai, pastikan sudah menginstal:

- PHP **>= 8.2**
- Composer **>= 2.x**
- XAMPP (atau stack lain dengan Apache + MySQL)
- Node.js & npm
- Git

---

## 🚀 Langkah Instalasi

### 1. Clone Repositori
```bash
git clone https://github.com/your-username/perjadin-polban.git
cd perjadin-polban
```

### 2. Instal Dependensi PHP
```bash
composer install
```

Jika muncul error tentang ekstensi PHP (misalnya `ext-gd` hilang),  
buka file `php.ini` di folder `xampp/php/` dan pastikan baris berikut tidak dikomentari:
```
extension=gd
extension=fileinfo
extension=openssl
extension=pdo_mysql
```

Ubah
;extension=gd
menjadi
extension=gd

Setelah itu restart Apache (XAMPP) sebelum melanjutkan.

---

### 3. Instal Dependensi JavaScript
```bash
npm install
```

Opsional untuk membangun aset frontend:
```bash
npm run dev
```

---

### 4. Generate App Key

```bash
php artisan key:generate
```

---

### 5. Migrasi Database
```bash
php artisan migrate
```

Opsional (isi data awal user atau role):
```bash
php artisan db:seed
```

---

### 6. Jalankan Server Development
```bash
php artisan serve
```

Buka di browser:
```
http://127.0.0.1:8000
```

---

## 👥 Daftar Role Default
| Role | Deskripsi |
|------|------------|
| `pengusul` | Pengusul Perjalanan |
| `pelaksana` | Pelaksana Kegiatan |
| `bku` | Badan Keuangan Umum |
| `wadir_1` - `wadir_4` | Wakil Direktur I–IV |
| `direktur` | Direktur |
| `sekdir` | Sekretaris Direktur |
| `admin` | Administrator |

---

## 🧩 Perintah Umum

| Perintah | Fungsi |
|-----------|---------|
| `php artisan migrate:fresh --seed` | Reset & isi ulang database |
| `npm run dev` | Jalankan Vite dev server |
| `php artisan serve` | Jalankan server lokal |
| `php artisan tinker` | Mode interaktif untuk testing |

---


## 🪪 Lisensi
Proyek ini dibuat untuk keperluan akademik dan internal Politeknik Negeri Bandung (Polban).

---

Dibuat dengan ☕ dan semangat lembur malam.