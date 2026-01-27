# 📚 Pena Ilmu - Sistem Informasi Peminjaman Alat Laboratorium

Aplikasi web berbasis Laravel untuk mengelola peminjaman alat laboratorium dengan sistem multi-role (Admin, Petugas, Peminjam).

---

## 📋 Daftar Isi

1. [Pengantar dan Fitur](#1-pengantar-dan-fitur)
2. [Struktur Role dan Hak Akses](#2-struktur-role-dan-hak-akses)
3. [Persiapan dan Instalasi Laravel](#3-persiapan-dan-instalasi-laravel)
4. [Instalasi Laravel Breeze](#4-instalasi-laravel-breeze)
5. [Membuat Database dan Migration](#5-membuat-database-dan-migration)
6. [Membuat Model dan Relasi](#6-membuat-model-dan-relasi)
7. [Mengatur Tampilan (Views)](#7-mengatur-tampilan-views)
8. [Membuat Controller](#8-membuat-controller)
9. [Mengatur Routes](#9-mengatur-routes)
10. [Kustomisasi Login Berdasarkan Role](#10-kustomisasi-login-berdasarkan-role)
11. [Pengaturan Sidebar Dinamis](#11-pengaturan-sidebar-dinamis)
12. [Logika Bisnis: Stok Alat](#12-logika-bisnis-stok-alat)
13. [Alur Kerja Sistem](#13-alur-kerja-sistem)

---

## 1. Pengantar dan Fitur

### Apa itu Pena Ilmu?

Pena Ilmu adalah sistem informasi berbasis web yang membantu pengelolaan peminjaman alat di laboratorium. Sistem ini dirancang untuk:

- **Mencatat** semua alat yang tersedia di laboratorium
- **Mengelola** proses peminjaman dan pengembalian alat
- **Mengontrol** stok alat secara otomatis (berkurang saat dipinjam, bertambah saat dikembalikan)
- **Membedakan** hak akses pengguna berdasarkan peran (role)

### Fitur Utama

| Fitur | Deskripsi |
|-------|-----------|
| Multi-Role | 3 level pengguna: Admin, Petugas, Peminjam |
| Manajemen Alat | CRUD data alat dengan tracking stok otomatis |
| Peminjaman Multi-Alat | Satu transaksi bisa meminjam banyak alat sekaligus |
| Sistem Persetujuan | Alur pengajuan → persetujuan → pengembalian |
| Tracking Kondisi | Catat kondisi alat saat dikembalikan (baik/rusak) |
| Denda | Pencatatan denda untuk keterlambatan atau kerusakan |

---

## 2. Struktur Role dan Hak Akses

Sistem ini memiliki 3 role dengan hak akses berbeda:

### 🔴 Admin (Full Access)
Admin memiliki akses **penuh** ke seluruh sistem.

| Menu | Akses |
|------|-------|
| Dashboard | ✅ Statistik lengkap |
| Data Users | ✅ CRUD semua pengguna |
| Data Alat | ✅ CRUD semua alat |
| Data Peminjaman | ✅ CRUD semua peminjaman |
| Data Pengembalian | ✅ CRUD semua pengembalian |

**Kegunaan:** Mengelola master data (users, alat) dan melihat semua transaksi.

### 🟡 Petugas (Verifikator)
Petugas bertugas **menyetujui atau menolak** pengajuan dari peminjam dan membuat laporan.

| Menu | Akses |
|------|-------|
| Dashboard | ✅ Statistik terbatas |
| Data Alat | ✅ Lihat semua data alat |
| Data Peminjaman | ✅ Lihat semua peminjaman |
| Data Pengembalian | ✅ Lihat semua pengembalian |
| Persetujuan | ✅ Setujui/tolak pengajuan |
| Laporan | ✅ Generate & print laporan |

**Kegunaan:** 
- Melihat data alat yang tersedia di laboratorium
- Menyetujui peminjaman (status: `diajukan` → `dipinjam`)
- Menolak peminjaman (status: `diajukan` → `ditolak`)
- Verifikasi pengembalian (status: `pengembalian` → `dikembalikan`)
- Membuat laporan peminjaman dengan filter (tanggal, alat) dan fitur print

### 🟢 Peminjam (User Biasa)
Peminjam adalah pengguna yang **mengajukan peminjaman** alat.

| Menu | Akses |
|------|-------|
| Daftar Alat | ✅ Lihat alat tersedia |
| Peminjaman Saya | ✅ Ajukan & lihat peminjaman sendiri |
| Pengembalian Saya | ✅ Ajukan pengembalian & lihat riwayat |

**Kegunaan:** Melihat alat yang tersedia, mengajukan peminjaman, dan mengajukan pengembalian.

---

## 3. Persiapan dan Instalasi Laravel

### Prasyarat

Pastikan komputer Anda sudah terinstall:
- **PHP** >= 8.2
- **Composer** (Package Manager PHP)
- **Node.js** & **NPM** (untuk compile asset)
- **Database** (MySQL/MariaDB/PostgreSQL)

### Langkah 1: Buat Project Laravel Baru

Buka terminal/command prompt, navigasi ke folder project Anda, lalu jalankan:

```bash
composer create-project laravel/laravel ukk-zahra-peminjaman-alat
```

**Penjelasan:**
- `composer create-project` = Perintah untuk membuat project baru dari template
- `laravel/laravel` = Template resmi Laravel
- `ukk-zahra-peminjaman-alat` = Nama folder project (bisa diganti sesuai keinginan)

### Langkah 2: Masuk ke Folder Project

```bash
cd ukk-zahra-peminjaman-alat
```

### Langkah 3: Konfigurasi Database

Buka file `.env` di root project, lalu sesuaikan konfigurasi database:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=db_peminjaman_alat
DB_USERNAME=root
DB_PASSWORD=
```

**Penjelasan:**
- `DB_DATABASE` = Nama database yang akan digunakan (buat dulu di phpMyAdmin/MySQL)
- `DB_USERNAME` = Username database (default: root)
- `DB_PASSWORD` = Password database (kosong jika tidak ada)

### Langkah 4: Buat Database

Buka phpMyAdmin atau MySQL CLI, lalu buat database:

```sql
CREATE DATABASE db_peminjaman_alat;
```

---

## 4. Instalasi Laravel Breeze

Laravel Breeze adalah starter kit untuk autentikasi (login, register, logout, dll).

### Langkah 1: Install Breeze via Composer

```bash
composer require laravel/breeze --dev
```

**Penjelasan:**
- `--dev` = Install sebagai development dependency

### Langkah 2: Install Breeze dengan Blade

```bash
php artisan breeze:install blade
```

**Penjelasan:**
- `blade` = Menggunakan template engine Blade (bawaan Laravel)
- Pilihan lain: `react`, `vue`, `api` (untuk SPA/API)
- kalau error waktu install breeze ini, hapus dulu folder vendor dan file composer.lock, lalu jalankan script `composer install` di terminal dan tunggu selesai, setelah itu coba lagi jalankan `composer require laravel/breeze --dev`

### Langkah 3: Install NPM Dependencies dan Compile Asset

```bash
npm install
npm run build
```

**Penjelasan:**
- `npm install` = Download semua package JavaScript yang dibutuhkan
- `npm run build` = Compile CSS dan JavaScript untuk production

### Langkah 4: Jalankan Migration Awal

```bash
php artisan migrate
```

Ini akan membuat tabel-tabel default seperti `users`, `password_reset_tokens`, dll.

---

## 5. Membuat Database dan Migration

Migration adalah cara Laravel untuk membuat dan mengelola struktur database menggunakan kode PHP.

### Mengapa Menggunakan Migration?

1. **Version Control** - Perubahan database bisa di-track dengan Git
2. **Konsistensi** - Semua developer punya struktur database yang sama
3. **Rollback** - Bisa membatalkan perubahan jika ada kesalahan

### Langkah 1: Modifikasi Migration Users

Breeze sudah membuat migration `users`, tapi kita perlu menambahkan kolom `role`, `alamat`, dan `no_hp`.

Buka file `database/migrations/0001_01_01_000000_create_users_table.php`:

```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            
            // Tambahan kolom untuk sistem peminjaman
            $table->enum('role', ['admin', 'petugas', 'peminjam'])->default('peminjam');
            $table->text('alamat')->nullable();
            $table->string('no_hp', 15)->nullable();
            
            $table->rememberToken();
            $table->timestamps();
        });

        // ... tabel lainnya (password_reset_tokens, sessions)
    }
};
```

**Penjelasan:**
- `enum('role', [...])` = Kolom yang hanya boleh diisi nilai tertentu
- `->default('peminjam')` = Jika tidak diisi, default-nya adalah 'peminjam'
- `text('alamat')` = Kolom teks panjang untuk alamat
- `string('no_hp', 15)` = String dengan maksimal 15 karakter

### Langkah 2: Buat Migration Tabel Alat

```bash
php artisan make:migration create_alats_table
```

Buka file yang baru dibuat di `database/migrations/`, lalu isi:

```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('alats', function (Blueprint $table) {
            $table->id('id_alat');                    // Primary key custom
            $table->string('nama_alat');              // Nama alat
            $table->string('kategori');               // Kategori alat
            $table->integer('jumlah_total');          // Total alat yang dimiliki
            $table->integer('jumlah_tersedia');       // Jumlah yang bisa dipinjam
            $table->enum('kondisi', ['baik', 'rusak']); // Kondisi alat
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('alats');
    }
};
```

**Penjelasan:**
- `id('id_alat')` = Primary key dengan nama custom (bukan 'id')
- `jumlah_total` = Stok total yang dimiliki lab
- `jumlah_tersedia` = Stok yang tersedia (akan berkurang saat dipinjam)

### Langkah 3: Buat Migration Tabel Peminjaman

```bash
php artisan make:migration create_peminjamans_table
```

```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('peminjamans', function (Blueprint $table) {
            $table->id('id_peminjaman');
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->date('tanggal_pinjam');
            $table->date('tanggal_kembali');
            $table->enum('status', ['diajukan', 'dipinjam', 'ditolak', 'pengembalian', 'dikembalikan', 'terlambat']);
            $table->text('alamat');
            $table->string('no_hp', 15);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('peminjamans');
    }
};
```

**Penjelasan:**
- `foreignId('user_id')` = Foreign key ke tabel users
- `->constrained('users')` = Referensi ke tabel users
- `->onDelete('cascade')` = Jika user dihapus, peminjaman juga terhapus
- `status` dengan enum = Menentukan alur status peminjaman

**Alur Status:**
```
diajukan → (setujui) → dipinjam → (ajukan kembali) → pengembalian → (verifikasi) → dikembalikan
         → (tolak)   → ditolak
```

### Langkah 4: Buat Migration Tabel Detail Peminjaman

Tabel ini untuk menyimpan **alat apa saja** yang dipinjam dalam satu transaksi.

```bash
php artisan make:migration create_detail_peminjamans_table
```

```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('detail_peminjamans', function (Blueprint $table) {
            $table->id('id_detail');
            $table->foreignId('peminjaman_id')->constrained('peminjamans', 'id_peminjaman')->onDelete('cascade');
            $table->foreignId('alat_id')->constrained('alats', 'id_alat')->onDelete('cascade');
            $table->integer('jumlah');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('detail_peminjamans');
    }
};
```

**Penjelasan:**
- Ini adalah **tabel pivot** yang menghubungkan peminjaman dengan alat
- Satu peminjaman bisa memiliki banyak detail (banyak alat)
- `jumlah` = berapa unit alat yang dipinjam

### Langkah 5: Buat Migration Tabel Pengembalian

```bash
php artisan make:migration create_pengembalians_table
```

```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengembalians', function (Blueprint $table) {
            $table->id('id_pengembalian');
            $table->foreignId('peminjaman_id')->constrained('peminjamans', 'id_peminjaman')->onDelete('cascade');
            $table->date('tanggal_dikembalikan');
            $table->enum('kondisi_kembali', ['baik', 'rusak']);
            $table->integer('denda')->default(0);
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengembalians');
    }
};
```

### Langkah 6: Jalankan Semua Migration

```bash
php artisan migrate
```

Jika ingin **reset dan migrate ulang** (menghapus semua data):

```bash
php artisan migrate:fresh
```

---

## 6. Membuat Model dan Relasi

Model adalah representasi dari tabel database dalam bentuk class PHP.

### Langkah 1: Buat Model Alat

```bash
php artisan make:model Alat
```

Buka `app/Models/Alat.php`:

```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Alat extends Model
{
    protected $table = 'alats';           // Nama tabel
    protected $primaryKey = 'id_alat';    // Primary key custom
    
    // Kolom yang boleh diisi massal (mass assignment)
    protected $fillable = ['nama_alat', 'kategori', 'jumlah_total', 'jumlah_tersedia', 'kondisi'];

    // Relasi: Satu alat bisa ada di banyak detail peminjaman
    public function detailPeminjamans()
    {
        return $this->hasMany(DetailPeminjaman::class, 'alat_id', 'id_alat');
    }
}
```

**Penjelasan:**
- `$table` = Menentukan nama tabel jika tidak sesuai konvensi Laravel
- `$primaryKey` = Menentukan primary key jika bukan 'id'
- `$fillable` = Whitelist kolom yang boleh diisi dengan `create()` atau `update()`
- `hasMany()` = Relasi one-to-many (satu alat → banyak detail)

### Langkah 2: Buat Model Peminjaman

```bash
php artisan make:model Peminjaman
```

```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Peminjaman extends Model
{
    protected $table = 'peminjamans';
    protected $primaryKey = 'id_peminjaman';
    protected $fillable = ['user_id', 'tanggal_pinjam', 'tanggal_kembali', 'status', 'alamat', 'no_hp'];

    // Relasi: Peminjaman dimiliki oleh satu user
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Relasi: Satu peminjaman punya banyak detail
    public function detailPeminjamans()
    {
        return $this->hasMany(DetailPeminjaman::class, 'peminjaman_id', 'id_peminjaman');
    }

    // Relasi: Satu peminjaman punya satu pengembalian
    public function pengembalian()
    {
        return $this->hasOne(Pengembalian::class, 'peminjaman_id', 'id_peminjaman');
    }
}
```

### Langkah 3: Buat Model DetailPeminjaman

```bash
php artisan make:model DetailPeminjaman
```

```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetailPeminjaman extends Model
{
    protected $table = 'detail_peminjamans';
    protected $primaryKey = 'id_detail';
    protected $fillable = ['peminjaman_id', 'alat_id', 'jumlah'];

    // Relasi ke peminjaman
    public function peminjaman()
    {
        return $this->belongsTo(Peminjaman::class, 'peminjaman_id', 'id_peminjaman');
    }

    // Relasi ke alat
    public function alat()
    {
        return $this->belongsTo(Alat::class, 'alat_id', 'id_alat');
    }
}
```

### Langkah 4: Buat Model Pengembalian

```bash
php artisan make:model Pengembalian
```

```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengembalian extends Model
{
    protected $table = 'pengembalians';
    protected $primaryKey = 'id_pengembalian';
    protected $fillable = ['peminjaman_id', 'tanggal_dikembalikan', 'kondisi_kembali', 'denda', 'keterangan'];

    public function peminjaman()
    {
        return $this->belongsTo(Peminjaman::class, 'peminjaman_id', 'id_peminjaman');
    }
}
```

### Langkah 5: Update Model User

Buka `app/Models/User.php` dan tambahkan:

```php
protected $fillable = [
    'name', 'email', 'password', 'role', 'alamat', 'no_hp',
];

public function peminjamans()
{
    return $this->hasMany(Peminjaman::class, 'user_id');
}
```

---

## 7. Mengatur Tampilan (Views)

### Struktur Folder Views

```
resources/views/
├── admin/
│   ├── layouts/
│   │   ├── app.blade.php      # Layout utama
│   │   ├── sidebar.blade.php  # Sidebar navigasi
│   │   └── header.blade.php   # Header/navbar
│   ├── dashboard/
│   ├── users/
│   ├── alat/
│   ├── peminjaman/
│   └── pengembalian/
├── petugas/
│   ├── index.blade.php
│   └── verifikasi_kembali.blade.php
├── peminjam/
│   ├── alat_index.blade.php
│   ├── peminjaman_index.blade.php
│   ├── peminjaman_create.blade.php
│   └── pengembalian_index.blade.php
└── auth/
    ├── login.blade.php
    └── register.blade.php
```

### Template Admin

Untuk template admin, Anda bisa menggunakan template gratis seperti:
- [Modernize Free](https://adminmart.com/product/modernize-free-bootstrap-5-admin-template/)
- [AdminLTE](https://adminlte.io/)

Letakkan file template di folder `public/template-admin/`.

### Layout Utama (app.blade.php)

```blade
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pena Ilmu - {{ $title ?? 'Dashboard' }}</title>
    <link rel="stylesheet" href="{{ asset('template-admin/src/assets/css/styles.min.css') }}" />
    <link rel="stylesheet" href="https://cdn.datatables.net/2.3.4/css/dataTables.dataTables.css" />
    @yield('css')
</head>
<body>
    <div class="page-wrapper" id="main-wrapper">
        <!-- Sidebar -->
        @include('admin.layouts.sidebar')
        
        <div class="body-wrapper">
            <!-- Header -->
            @include('admin.layouts.header')
            
            <div class="container-fluid">
                @yield('content')
            </div>
        </div>
    </div>
    
    <script src="{{ asset('template-admin/src/assets/libs/jquery/dist/jquery.min.js') }}"></script>
    <script src="{{ asset('template-admin/src/assets/libs/bootstrap/dist/js/bootstrap.bundle.min.js') }}"></script>
    <script src="https://cdn.datatables.net/2.3.4/js/dataTables.js"></script>
    <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
    
    {{-- Flash Message dengan SweetAlert --}}
    <script>
        @if (session('status'))
            swal({
                title: '{{ session('title') }}',
                text: '{{ session('message') }}',
                icon: '{{ session('status') }}',
            });
        @endif
    </script>
    
    @yield('js')
</body>
</html>
```

---

## 8. Membuat Controller

### Langkah 1: Buat Controller dengan Resource

```bash
php artisan make:controller AlatController --resource
php artisan make:controller PeminjamanController --resource
php artisan make:controller PengembalianController --resource
php artisan make:controller UserController --resource
php artisan make:controller DashboardController
php artisan make:controller PeminjamController
php artisan make:controller PetugasController
```

**Penjelasan:**
- `--resource` = Otomatis membuat method CRUD (index, create, store, show, edit, update, destroy)

### Langkah 2: Controller Alat (AlatController.php)

```php
<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Alat;

class AlatController extends Controller
{
    protected $title = 'Alat';
    protected $menu = 'alat';
    protected $directory = 'admin.alat';

    public function index()
    {
        $data['title'] = $this->title;
        $data['menu'] = $this->menu;
        $data['alats'] = Alat::latest()->get();
        return view($this->directory . '.index', $data);
    }

    public function create()
    {
        $data['title'] = $this->title;
        $data['menu'] = $this->menu;
        return view($this->directory . '.create', $data);
    }

    public function store(Request $request)
    {
        // Validasi input
        $validated = $request->validate([
            'nama_alat' => 'required|string|max:255',
            'kategori' => 'required|string|max:255',
            'jumlah_total' => 'required|integer|min:0',
            'jumlah_tersedia' => 'required|integer|min:0|lte:jumlah_total',
            'kondisi' => 'required|in:baik,rusak',
        ]);

        // Simpan ke database
        Alat::create($validated);
        
        return redirect()->route('alats.index')->with([
            'status' => 'success',
            'title' => 'Berhasil',
            'message' => 'Data alat berhasil ditambahkan.'
        ]);
    }

    public function edit(string $id)
    {
        $data['title'] = $this->title;
        $data['menu'] = $this->menu;
        $data['alat'] = Alat::findOrFail($id);
        return view($this->directory . '.edit', $data);
    }

    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'nama_alat' => 'required|string|max:255',
            'kategori' => 'required|string|max:255',
            'jumlah_total' => 'required|integer|min:0',
            'jumlah_tersedia' => 'required|integer|min:0|lte:jumlah_total',
            'kondisi' => 'required|in:baik,rusak',
        ]);

        $alat = Alat::findOrFail($id);
        $alat->update($validated);
        
        return redirect()->route('alats.index')->with([
            'status' => 'success',
            'title' => 'Berhasil',
            'message' => 'Data alat berhasil diubah.'
        ]);
    }

    public function destroy(string $id)
    {
        $alat = Alat::findOrFail($id);
        $alat->delete();
        
        return redirect()->route('alats.index')->with([
            'status' => 'success',
            'title' => 'Berhasil',
            'message' => 'Data alat berhasil dihapus.'
        ]);
    }
}
```

### Langkah 3: Controller Dashboard (DashboardController.php)

Controller ini menampilkan **statistik ringkasan** di halaman utama admin.

```php
<?php

namespace App\Http\Controllers;

use App\Models\Alat;
use App\Models\Peminjaman;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    protected $title = 'Dashboard';
    protected $menu = 'dashboard';
    protected $directory = 'admin.dashboard';

    public function index()
    {
        $data['title'] = $this->title;
        $data['menu'] = $this->menu;

        // Menghitung statistik untuk ditampilkan di dashboard
        $data['total_user'] = User::where('role', '!=', 'admin')->count();
        $data['total_item'] = Alat::count();
        $data['total_loan'] = Peminjaman::where('status', 'dipinjam')->count();

        return view($this->directory . '.index', $data);
    }
}
```

**Penjelasan:**

| Bagian | Penjelasan |
|--------|------------|
| `User::where('role', '!=', 'admin')->count()` | Menghitung user non-admin (peminjam + petugas) |
| `Alat::count()` | Menghitung total alat yang terdaftar |
| `Peminjaman::where('status', 'dipinjam')->count()` | Menghitung peminjaman aktif (sedang dipinjam) |

**Mengapa statistik ini penting?**
- Admin bisa melihat overview sistem dalam satu halaman
- Memantau berapa banyak peminjaman aktif
- Mengetahui jumlah user dan alat yang terdaftar

---

### Langkah 4: Controller User (UserController.php)

Controller ini untuk **mengelola data pengguna** (admin, petugas, peminjam).

```php
<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    protected $title = 'Users';
    protected $menu = 'users';
    protected $directory = 'admin.users';

    /**
     * INDEX - Menampilkan daftar semua user
     */
    public function index()
    {
        $data['title'] = $this->title;
        $data['menu'] = $this->menu;
        
        // latest() = urutkan berdasarkan created_at DESC (terbaru dulu)
        $data['users'] = User::latest()->get();

        return view($this->directory . '.index', $data);
    }

    /**
     * CREATE - Menampilkan form tambah user
     */
    public function create()
    {
        $data['title'] = $this->title;
        $data['menu'] = $this->menu;
        return view($this->directory . '.create', $data);
    }

    /**
     * STORE - Menyimpan user baru ke database
     */
    public function store(Request $request)
    {
        // 1. Validasi input dari form
        $validatedData = $request->validate([
            'name' => 'required|max:255',
            'email' => 'required|email|unique:users', // Email harus unik
            'password' => 'required|min:5',
            'role' => 'required',
            'alamat' => 'required',
            'no_hp' => 'required',
        ]);

        // 2. Enkripsi password sebelum disimpan
        // PENTING: Jangan pernah simpan password dalam bentuk plain text!
        $validatedData['password'] = Hash::make($validatedData['password']);

        // 3. Simpan ke database menggunakan mass assignment
        $user = User::create($validatedData);

        // 4. Redirect dengan flash message
        if ($user) {
            return redirect()->route('users.index')->with([
                'status' => 'success',
                'title' => 'Berhasil',
                'message' => 'Data Berhasil Ditambahkan!'
            ]);
        } else {
            return redirect()->route('users.index')->with([
                'status' => 'danger',
                'title' => 'Gagal',
                'message' => 'Data Gagal Ditambahkan!'
            ]);
        }
    }

    /**
     * EDIT - Menampilkan form edit user
     */
    public function edit(string $id)
    {
        $data['title'] = $this->title;
        $data['menu'] = $this->menu;
        
        // findOrFail() = cari berdasarkan ID, error 404 jika tidak ditemukan
        $data['user'] = User::findOrFail($id);

        return view($this->directory . '.edit', $data);
    }

    /**
     * UPDATE - Menyimpan perubahan data user
     */
    public function update(Request $request, string $id)
    {
        $user = User::findOrFail($id);

        // Validasi dengan pengecualian email saat ini
        // 'unique:users,email,' . $id = abaikan email user ini sendiri
        $validatedData = $request->validate([
            'name' => 'required|max:255',
            'email' => 'required|email|unique:users,email,' . $id,
            'password' => 'nullable|min:5', // Password boleh kosong saat edit
            'role' => 'required',
            'alamat' => 'required',
            'no_hp' => 'required',
        ]);

        // Siapkan data untuk update (tanpa password dulu)
        $updateData = [
            'name' => $validatedData['name'],
            'email' => $validatedData['email'],
            'role' => $validatedData['role'],
            'alamat' => $validatedData['alamat'],
            'no_hp' => $validatedData['no_hp'],
        ];

        // Jika password diisi, baru tambahkan ke data update
        // Ini agar password lama tidak ter-overwrite jika tidak diubah
        if ($request->filled('password')) {
            $updateData['password'] = Hash::make($validatedData['password']);
        }

        $user->update($updateData);

        return redirect()->route('users.index')->with([
            'status' => 'success',
            'title' => 'Berhasil',
            'message' => 'Data Berhasil Diubah!'
        ]);
    }

    /**
     * DESTROY - Menghapus user dari database
     */
    public function destroy(string $id)
    {
        $user = User::findOrFail($id);
        $user->delete();

        return redirect()->route('users.index')->with([
            'status' => 'success',
            'title' => 'Berhasil',
            'message' => 'Data Berhasil Dihapus!'
        ]);
    }
}
```

**Penjelasan Penting:**

| Konsep | Penjelasan |
|--------|------------|
| `Hash::make()` | Mengenkripsi password dengan bcrypt. **WAJIB** untuk keamanan! |
| `unique:users,email,' . $id` | Validasi unik tapi abaikan record dengan ID tertentu (diri sendiri) |
| `$request->filled('password')` | Cek apakah field password diisi (tidak kosong dan tidak null) |
| `findOrFail($id)` | Cari data, jika tidak ada otomatis return 404 error |

**Mengapa password di-update terpisah?**
```php
// Jika user tidak mengubah password, kita tidak ingin password lama ter-overwrite
// dengan string kosong atau null

if ($request->filled('password')) {
    $updateData['password'] = Hash::make($validatedData['password']);
}
```

---

### Langkah 5: Controller Peminjaman (PeminjamanController.php)

Controller ini mengelola **transaksi peminjaman** dengan fitur multi-alat (satu transaksi bisa meminjam banyak alat sekaligus).

```php
<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Peminjaman;
use App\Models\DetailPeminjaman;
use App\Models\Alat;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class PeminjamanController extends Controller
{
    protected $title = 'Peminjaman';
    protected $menu = 'peminjaman';
    protected $directory = 'admin.peminjaman';

    /**
     * INDEX - Menampilkan daftar semua peminjaman
     */
    public function index()
    {
        $data['title'] = $this->title;
        $data['menu'] = $this->menu;
        
        // with('user') = Eager Loading untuk mengambil data user sekaligus
        // Ini mencegah N+1 Query Problem
        $data['peminjamans'] = Peminjaman::with('user')->latest()->get();
        
        return view($this->directory . '.index', $data);
    }

    /**
     * CREATE - Menampilkan form tambah peminjaman
     */
    public function create()
    {
        $data['title'] = $this->title;
        $data['menu'] = $this->menu;
        
        // Hanya tampilkan user dengan role 'peminjam'
        $data['users'] = User::where('role', 'peminjam')->get();
        
        // Hanya tampilkan alat yang stoknya > 0
        $data['alats'] = Alat::where('jumlah_tersedia', '>', 0)->get();
        
        return view($this->directory . '.create', $data);
    }

    /**
     * STORE - Menyimpan peminjaman baru
     * 
     * KONSEP PENTING: Header-Detail Pattern
     * - Tabel peminjamans = Header (info umum: user, tanggal, status)
     * - Tabel detail_peminjamans = Detail (alat apa saja yang dipinjam)
     */
    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'tanggal_pinjam' => 'required|date',
            'tanggal_kembali' => 'required|date|after_or_equal:tanggal_pinjam',
            'no_hp' => 'required|string|max:15',
            'alamat' => 'required|string',
            'alat_id' => 'required|array',           // Array karena bisa pilih banyak alat
            'alat_id.*' => 'required|exists:alats,id_alat', // Setiap elemen harus valid
            'jumlah' => 'required|array',
            'jumlah.*' => 'required|integer|min:1',
        ]);

        // MULAI TRANSACTION
        // Semua operasi di dalam try akan di-rollback jika ada error
        DB::beginTransaction();
        try {
            // 1. Simpan HEADER ke tabel peminjamans
            $peminjaman = Peminjaman::create([
                'user_id' => $request->user_id,
                'tanggal_pinjam' => $request->tanggal_pinjam,
                'tanggal_kembali' => $request->tanggal_kembali,
                'status' => 'dipinjam', // Admin langsung set status dipinjam
                'no_hp' => $request->no_hp,
                'alamat' => $request->alamat,
            ]);

            // 2. Simpan DETAIL ke tabel detail_peminjamans (LOOP)
            foreach ($request->alat_id as $key => $id_alat) {
                $qty = $request->jumlah[$key];
                
                // Simpan detail peminjaman
                DetailPeminjaman::create([
                    'peminjaman_id' => $peminjaman->id_peminjaman,
                    'alat_id' => $id_alat,
                    'jumlah' => $qty,
                ]);

                // 3. KURANGI STOK alat
                // decrement() = operasi atomic untuk mengurangi nilai
                Alat::where('id_alat', $id_alat)->decrement('jumlah_tersedia', $qty);
            }

            DB::commit(); // Simpan semua perubahan
            return redirect()->route('peminjamans.index')->with([
                'status' => 'success',
                'title' => 'Berhasil',
                'message' => 'Data Berhasil Ditambahkan!'
            ]);
            
        } catch (\Exception $e) {
            DB::rollBack(); // Batalkan semua perubahan jika error
            return back()->with('error', 'Gagal menyimpan: ' . $e->getMessage());
        }
    }

    /**
     * EDIT - Menampilkan form edit peminjaman
     */
    public function edit(string $id)
    {
        $data['title'] = $this->title;
        $data['menu'] = $this->menu;
        
        // with('detailPeminjamans') = ambil detail alat yang dipinjam
        $data['peminjaman'] = Peminjaman::with('detailPeminjamans')->findOrFail($id);
        $data['users'] = User::where('role', 'peminjam')->get();
        $data['alats'] = Alat::where('jumlah_tersedia', '>', 0)->get();
        
        return view($this->directory . '.edit', $data);
    }

    /**
     * UPDATE - Mengupdate data peminjaman
     * 
     * KONSEP PENTING: Reverse-Delete-Insert Pattern
     * Karena detail bisa berubah total, kita:
     * 1. Kembalikan stok lama
     * 2. Hapus detail lama
     * 3. Insert detail baru
     * 4. Potong stok baru
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'status' => 'required|in:diajukan,dipinjam,ditolak,pengembalian,dikembalikan,terlambat',
            'tanggal_kembali' => 'required|date',
            'no_hp' => 'required|string|max:15',
            'alamat' => 'required|string',
            'alat_id' => 'required|array',
            'alat_id.*' => 'required|exists:alats,id_alat',
            'jumlah' => 'required|array',
            'jumlah.*' => 'required|integer|min:1',
        ]);

        DB::beginTransaction();
        try {
            $peminjaman = Peminjaman::findOrFail($id);

            // 1. KEMBALIKAN STOK LAMA (Reverse)
            // Ini penting agar stok tidak "hilang" saat edit
            foreach ($peminjaman->detailPeminjamans as $detail) {
                Alat::where('id_alat', $detail->alat_id)
                    ->increment('jumlah_tersedia', $detail->jumlah);
            }

            // 2. HAPUS DETAIL LAMA
            DetailPeminjaman::where('peminjaman_id', $id)->delete();

            // 3. UPDATE HEADER
            $peminjaman->update($request->only([
                'status', 'tanggal_kembali', 'alamat', 'no_hp'
            ]));

            // 4. INSERT DETAIL BARU & POTONG STOK
            foreach ($request->alat_id as $key => $id_alat) {
                $qty = $request->jumlah[$key];

                DetailPeminjaman::create([
                    'peminjaman_id' => $peminjaman->id_peminjaman,
                    'alat_id' => $id_alat,
                    'jumlah' => $qty,
                ]);

                // Validasi stok sebelum potong
                $alat = Alat::findOrFail($id_alat);
                if ($alat->jumlah_tersedia < $qty) {
                    throw new \Exception("Stok alat {$alat->nama_alat} tidak mencukupi!");
                }
                $alat->decrement('jumlah_tersedia', $qty);
            }

            DB::commit();
            return redirect()->route('peminjamans.index')->with([
                'status' => 'success',
                'title' => 'Berhasil',
                'message' => 'Data Berhasil Diperbarui!'
            ]);
            
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal update: ' . $e->getMessage());
        }
    }

    /**
     * DESTROY - Menghapus peminjaman
     * 
     * PENTING: Kembalikan stok sebelum hapus!
     */
    public function destroy(string $id)
    {
        $peminjaman = Peminjaman::findOrFail($id);
        
        // Kembalikan stok alat sebelum data dihapus
        foreach($peminjaman->detailPeminjamans as $detail) {
            Alat::where('id_alat', $detail->alat_id)
                ->increment('jumlah_tersedia', $detail->jumlah);
        }

        $peminjaman->delete(); // Cascade akan hapus detail juga
        
        return redirect()->route('peminjamans.index')->with([
            'status' => 'success',
            'title' => 'Berhasil',
            'message' => 'Data Berhasil Dihapus!'
        ]);
    }
}
```

**Penjelasan Konsep Penting:**

#### 1. Header-Detail Pattern (Master-Detail)
```
┌─────────────────────────────────────────────────────────────┐
│                    HEADER (peminjamans)                     │
├─────────────────────────────────────────────────────────────┤
│ id_peminjaman: 1                                            │
│ user_id: 5 (Budi)                                          │
│ tanggal_pinjam: 2026-01-25                                 │
│ tanggal_kembali: 2026-01-30                                │
│ status: dipinjam                                            │
└─────────────────────────────────────────────────────────────┘
                           │
                           │ 1 : N (Satu ke Banyak)
                           ▼
┌─────────────────────────────────────────────────────────────┐
│              DETAIL (detail_peminjamans)                    │
├─────────────────────────────────────────────────────────────┤
│ id_detail: 1 │ peminjaman_id: 1 │ alat_id: 1 │ jumlah: 2   │
│ id_detail: 2 │ peminjaman_id: 1 │ alat_id: 3 │ jumlah: 1   │
│ id_detail: 3 │ peminjaman_id: 1 │ alat_id: 5 │ jumlah: 3   │
└─────────────────────────────────────────────────────────────┘
```

#### 2. Mengapa Update Menggunakan Reverse-Delete-Insert?
```
SEBELUM EDIT:
Detail: Mikroskop(2), Gelas Ukur(5)

USER INGIN UBAH MENJADI:
Detail: Mikroskop(3), Tabung Reaksi(10)

PROSES:
1. Reverse  → Kembalikan stok: Mikroskop +2, Gelas Ukur +5
2. Delete   → Hapus detail lama
3. Insert   → Buat detail baru: Mikroskop(3), Tabung Reaksi(10)
4. Decrement → Kurangi stok: Mikroskop -3, Tabung Reaksi -10
```

#### 3. Eager Loading dengan with()
```php
// TANPA Eager Loading (N+1 Problem) - BURUK!
$peminjamans = Peminjaman::all();
foreach ($peminjamans as $p) {
    echo $p->user->name; // Query ke users untuk SETIAP peminjaman!
}
// Jika ada 100 peminjaman = 1 + 100 = 101 queries

// DENGAN Eager Loading - BAIK!
$peminjamans = Peminjaman::with('user')->get();
foreach ($peminjamans as $p) {
    echo $p->user->name; // Sudah di-load sebelumnya
}
// Hanya 2 queries: 1 untuk peminjamans, 1 untuk users
```

---

### Langkah 6: Controller Pengembalian (PengembalianController.php)

Controller ini mengelola **data pengembalian alat**.

```php
<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pengembalian;
use App\Models\Peminjaman;
use App\Models\Alat;
use Illuminate\Support\Facades\DB;

class PengembalianController extends Controller
{
    protected $title = 'Pengembalian';
    protected $menu = 'pengembalian';
    protected $directory = 'admin.pengembalian';

    /**
     * INDEX - Menampilkan daftar pengembalian
     */
    public function index()
    {
        $data['title'] = $this->title;
        $data['menu'] = $this->menu;
        
        // Nested Eager Loading: pengembalian → peminjaman → user
        $data['pengembalians'] = Pengembalian::with('peminjaman.user')
            ->latest()
            ->get();
            
        return view($this->directory . '.index', $data);
    }

    /**
     * CREATE - Form tambah pengembalian
     */
    public function create()
    {
        $data['title'] = $this->title;
        $data['menu'] = $this->menu;
        
        // Hanya tampilkan peminjaman yang belum dikembalikan
        // with() untuk menampilkan info user dan alat yang dipinjam
        $data['peminjamans'] = Peminjaman::with(['user', 'detailPeminjamans.alat'])
            ->where('status', '!=', 'dikembalikan')
            ->get();
            
        return view($this->directory . '.create', $data);
    }

    /**
     * STORE - Menyimpan pengembalian baru
     * 
     * PROSES:
     * 1. Simpan data pengembalian
     * 2. Update status peminjaman → 'dikembalikan'
     * 3. Kembalikan stok alat (increment)
     */
    public function store(Request $request)
    {
        $request->validate([
            'peminjaman_id' => 'required|exists:peminjamans,id_peminjaman',
            'tanggal_dikembalikan' => 'required|date',
            'kondisi_kembali' => 'required|in:baik,rusak',
            'denda' => 'required|integer|min:0',
            'keterangan' => 'nullable|string',
        ]);

        DB::beginTransaction();
        try {
            // 1. Simpan ke tabel pengembalians
            Pengembalian::create([
                'peminjaman_id' => $request->peminjaman_id,
                'tanggal_dikembalikan' => $request->tanggal_dikembalikan,
                'kondisi_kembali' => $request->kondisi_kembali,
                'denda' => $request->denda,
                'keterangan' => $request->keterangan,
            ]);

            // 2. Update status peminjaman
            $peminjaman = Peminjaman::findOrFail($request->peminjaman_id);
            $peminjaman->update(['status' => 'dikembalikan']);

            // 3. KEMBALIKAN STOK untuk setiap alat yang dipinjam
            foreach ($peminjaman->detailPeminjamans as $detail) {
                Alat::where('id_alat', $detail->alat_id)
                    ->increment('jumlah_tersedia', $detail->jumlah);
            }

            DB::commit();
            return redirect()->route('pengembalians.index')->with([
                'status' => 'success',
                'title' => 'Berhasil',
                'message' => 'Data Berhasil Disimpan!'
            ]);
            
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * EDIT - Form edit pengembalian
     */
    public function edit(string $id)
    {
        $data['title'] = $this->title;
        $data['menu'] = $this->menu;
        
        // Nested Eager Loading untuk menampilkan alat yang dipinjam
        $data['pengembalian'] = Pengembalian::with('peminjaman.detailPeminjamans.alat')
            ->findOrFail($id);
            
        return view($this->directory . '.edit', $data);
    }

    /**
     * UPDATE - Update data pengembalian
     * 
     * CATATAN: Hanya update kondisi, denda, keterangan
     * Tidak bisa ubah peminjaman_id karena sudah terikat
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'kondisi_kembali' => 'required|in:baik,rusak',
            'denda' => 'required|integer|min:0',
            'keterangan' => 'nullable|string',
        ]);

        $pengembalian = Pengembalian::findOrFail($id);
        $pengembalian->update($request->all());

        return redirect()->route('pengembalians.index')->with([
            'status' => 'success',
            'title' => 'Berhasil',
            'message' => 'Data Berhasil Diperbarui!'
        ]);
    }

    /**
     * DESTROY - Menghapus pengembalian
     * 
     * CATATAN: Di real-world, biasanya pengembalian tidak boleh dihapus
     * Ini hanya untuk keperluan admin/testing
     */
    public function destroy(string $id)
    {
        $pengembalian = Pengembalian::findOrFail($id);
        $pengembalian->delete();
        
        return redirect()->route('pengembalians.index')->with([
            'status' => 'success',
            'title' => 'Berhasil',
            'message' => 'Data Berhasil Dihapus!'
        ]);
    }
}
```

**Penjelasan Konsep:**

#### Nested Eager Loading
```php
// Mengambil pengembalian → peminjaman → user sekaligus
Pengembalian::with('peminjaman.user')->get();

// Sama dengan:
// SELECT * FROM pengembalians
// SELECT * FROM peminjamans WHERE id_peminjaman IN (...)
// SELECT * FROM users WHERE id IN (...)
```

#### Diagram Alur Store Pengembalian
```
┌──────────────────────────────────────────────────────────────┐
│                    PROSES STORE PENGEMBALIAN                 │
├──────────────────────────────────────────────────────────────┤
│                                                              │
│  1. SIMPAN PENGEMBALIAN                                      │
│     ┌────────────────────────────────────────────┐          │
│     │ pengembalians                              │          │
│     │ - peminjaman_id: 5                         │          │
│     │ - tanggal_dikembalikan: 2026-01-25         │          │
│     │ - kondisi_kembali: baik                    │          │
│     │ - denda: 0                                 │          │
│     └────────────────────────────────────────────┘          │
│                          │                                   │
│                          ▼                                   │
│  2. UPDATE STATUS PEMINJAMAN                                 │
│     ┌────────────────────────────────────────────┐          │
│     │ peminjamans (id: 5)                        │          │
│     │ status: dipinjam → dikembalikan            │          │
│     └────────────────────────────────────────────┘          │
│                          │                                   │
│                          ▼                                   │
│  3. KEMBALIKAN STOK (LOOP DETAIL)                           │
│     ┌────────────────────────────────────────────┐          │
│     │ Detail 1: Mikroskop, jumlah: 2             │          │
│     │ → Alat Mikroskop: jumlah_tersedia + 2      │          │
│     ├────────────────────────────────────────────┤          │
│     │ Detail 2: Gelas Ukur, jumlah: 5            │          │
│     │ → Alat Gelas Ukur: jumlah_tersedia + 5     │          │
│     └────────────────────────────────────────────┘          │
│                                                              │
└──────────────────────────────────────────────────────────────┘
```

---

### Langkah 7: Controller Petugas (PetugasController.php)

Controller ini adalah **inti logika bisnis** untuk persetujuan dan pengelolaan stok.

```php
<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Peminjaman;
use App\Models\Pengembalian;
use App\Models\Alat;
use Illuminate\Support\Facades\DB;

class PetugasController extends Controller
{
    public function index()
    {
        $data['title'] = 'Persetujuan Alat';
        // Ambil peminjaman yang perlu tindakan (diajukan & pengembalian)
        $data['peminjamans'] = Peminjaman::with(['user', 'detailPeminjamans.alat'])
            ->whereIn('status', ['diajukan', 'pengembalian'])
            ->latest()
            ->get();
            
        return view('petugas.index', $data);
    }

    /**
     * MENYETUJUI PEMINJAMAN
     * 
     * Logika:
     * 1. Cek stok setiap alat yang dipinjam
     * 2. Jika stok cukup, kurangi jumlah_tersedia
     * 3. Update status peminjaman menjadi 'dipinjam'
     * 
     * Mengapa pakai DB::beginTransaction()?
     * - Jika ada error di tengah proses (misal: stok alat ke-2 habis),
     *   semua perubahan dibatalkan (rollback)
     * - Menjaga integritas data
     */
    public function setujuiPeminjaman($id)
    {
        DB::beginTransaction();
        try {
            $peminjaman = Peminjaman::findOrFail($id);
            
            // Loop setiap alat yang dipinjam
            foreach ($peminjaman->detailPeminjamans as $detail) {
                $alat = Alat::findOrFail($detail->alat_id);
                
                // Cek apakah stok mencukupi
                if ($alat->jumlah_tersedia < $detail->jumlah) {
                    throw new \Exception("Stok alat {$alat->nama_alat} tidak mencukupi.");
                }
                
                // KURANGI STOK saat peminjaman disetujui
                $alat->decrement('jumlah_tersedia', $detail->jumlah);
            }

            // Update status menjadi 'dipinjam'
            $peminjaman->update(['status' => 'dipinjam']);

            DB::commit(); // Simpan semua perubahan
            return redirect()->back()->with('success', 'Peminjaman berhasil disetujui.');
            
        } catch (\Exception $e) {
            DB::rollBack(); // Batalkan semua perubahan
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    /**
     * MENOLAK PEMINJAMAN
     * 
     * Logika sederhana: hanya update status
     * Tidak ada perubahan stok karena alat belum diambil
     */
    public function tolakPeminjaman($id)
    {
        $peminjaman = Peminjaman::findOrFail($id);
        $peminjaman->update(['status' => 'ditolak']);
        return redirect()->back()->with('success', 'Peminjaman telah ditolak.');
    }

    /**
     * VERIFIKASI PENGEMBALIAN
     * 
     * Logika:
     * 1. Simpan data pengembalian (tanggal, kondisi, denda)
     * 2. TAMBAH KEMBALI stok alat (increment)
     * 3. Update status peminjaman menjadi 'dikembalikan'
     */
    public function setujuiPengembalian(Request $request, $id)
    {
        $request->validate([
            'tanggal_dikembalikan' => 'required|date',
            'kondisi_kembali' => 'required|in:baik,rusak',
            'denda' => 'required|integer|min:0',
        ]);

        DB::beginTransaction();
        try {
            $peminjaman = Peminjaman::findOrFail($id);

            // 1. Simpan ke tabel pengembalians
            Pengembalian::create([
                'peminjaman_id' => $peminjaman->id_peminjaman,
                'tanggal_dikembalikan' => $request->tanggal_dikembalikan,
                'kondisi_kembali' => $request->kondisi_kembali,
                'denda' => $request->denda,
                'keterangan' => $request->keterangan,
            ]);

            // 2. KEMBALIKAN STOK alat
            foreach ($peminjaman->detailPeminjamans as $detail) {
                Alat::where('id_alat', $detail->alat_id)
                    ->increment('jumlah_tersedia', $detail->jumlah);
            }

            // 3. Update status peminjaman
            $peminjaman->update(['status' => 'dikembalikan']);

            DB::commit();
            return redirect()->route('persetujuan.index')
                ->with('success', 'Pengembalian berhasil diverifikasi.');
                
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Gagal: ' . $e->getMessage());
        }
    }

    /**
     * FORM VERIFIKASI PENGEMBALIAN
     * 
     * Menampilkan halaman form untuk input kondisi dan denda
     */
    public function formPengembalian($id)
    {
        $data['title'] = 'Verifikasi Pengembalian';
        $data['menu'] = $this->menu;
        $data['peminjaman'] = Peminjaman::with(['user', 'detailPeminjamans.alat'])
            ->findOrFail($id);
        return view($this->directory . '.verifikasi_kembali', $data);
    }

    /**
     * LAPORAN PEMINJAMAN DAN PENGEMBALIAN
     * 
     * Fitur:
     * - Filter berdasarkan tanggal (range)
     * - Filter berdasarkan alat tertentu
     * - Bisa di-print langsung dari browser
     */
    public function laporan(Request $request)
    {
        $data['title'] = 'Laporan Peminjaman dan Pengembalian';
        $data['menu'] = $this->menu;

        // Ambil filter dari query string
        $filters = $request->only(['tanggal_mulai', 'tanggal_selesai', 'alat_id']);

        // Query dasar dengan eager loading
        $query = Peminjaman::with(['user', 'detailPeminjamans.alat', 'pengembalian']);

        // Filter tanggal mulai
        if ($request->filled('tanggal_mulai')) {
            $query->whereDate('tanggal_pinjam', '>=', $request->tanggal_mulai);
        }

        // Filter tanggal selesai
        if ($request->filled('tanggal_selesai')) {
            $query->whereDate('tanggal_pinjam', '<=', $request->tanggal_selesai);
        }

        // Filter berdasarkan alat tertentu
        if ($request->filled('alat_id')) {
            $query->whereHas('detailPeminjamans', function ($q) use ($request) {
                $q->where('alat_id', $request->alat_id);
            });
        }

        $data['peminjamans'] = $query->latest()->get();
        $data['alats'] = Alat::orderBy('nama_alat')->get(['id_alat', 'nama_alat']);
        $data['filters'] = $filters;

        return view($this->directory . '.laporan', $data);
    }
}
```

**Penjelasan Method Baru:**

#### Method `formPengembalian()`
Method ini menampilkan form untuk petugas mengisi:
- Tanggal pengembalian aktual
- Kondisi alat saat dikembalikan (baik/rusak)
- Denda jika ada kerusakan atau keterlambatan
- Keterangan tambahan

#### Method `laporan()`
Method ini untuk generate laporan dengan fitur:

| Fitur | Penjelasan |
|-------|------------|
| Filter Tanggal | Memfilter data berdasarkan range tanggal pinjam |
| Filter Alat | Memfilter peminjaman yang mengandung alat tertentu |
| Print Ready | View sudah disiapkan dengan CSS @media print |

**Teknik Query `whereHas()`:**
```php
// Filter peminjaman yang meminjam alat tertentu
$query->whereHas('detailPeminjamans', function ($q) use ($request) {
    $q->where('alat_id', $request->alat_id);
});
```

`whereHas()` digunakan untuk memfilter berdasarkan relasi. Artinya: "Ambil peminjaman yang MEMILIKI detail dengan alat_id tertentu".

---

### Langkah 7b: View Laporan (laporan.blade.php)

View laporan menggunakan CSS khusus agar bisa di-print dengan rapi:

```blade
@section('css')
<style>
    /* Sembunyikan kop surat di layar monitor */
    .print-header {
        display: none;
    }

    /* KHUSUS UNTUK PRINT */
    @media print {
        /* Atur kertas landscape agar tabel lebar muat */
        @page {
            size: landscape;
            margin: 10mm;
        }

        /* Sembunyikan semua elemen body */
        body * {
            visibility: hidden;
        }

        /* Tampilkan hanya area yang akan di-print */
        #printable-area, #printable-area * {
            visibility: visible;
        }

        /* Posisikan area print ke pojok kiri atas */
        #printable-area {
            position: absolute;
            left: 0;
            top: 0;
            width: 100%;
        }

        /* Tampilkan kop surat saat print */
        .print-header {
            display: block !important;
            text-align: center;
            border-bottom: 2px solid black;
            margin-bottom: 20px;
        }

        /* Sembunyikan filter dan tombol saat print */
        .no-print {
            display: none !important;
        }

        /* Kecilkan font tabel agar muat */
        table {
            font-size: 9pt;
        }
    }
</style>
@endsection
```

**Penjelasan CSS Print:**

| Selector | Fungsi |
|----------|--------|
| `@media print` | CSS khusus yang aktif saat print |
| `@page { size: landscape }` | Ubah orientasi kertas jadi landscape |
| `visibility: hidden` | Sembunyikan elemen (tapi tetap occupy space) |
| `#printable-area` | Area yang akan di-print |
| `.no-print` | Class untuk elemen yang disembunyikan saat print |
| `.print-header` | Kop surat yang muncul hanya saat print |

**Struktur View Laporan:**
```
┌────────────────────────────────────────────────────────────┐
│  Card Filter (class="no-print")                           │
│  ┌──────────────────────────────────────────────────────┐ │
│  │ [Tanggal Mulai] [Tanggal Selesai] [Pilih Alat]       │ │
│  │ [Terapkan Filter] [Print Laporan]                     │ │
│  └──────────────────────────────────────────────────────┘ │
└────────────────────────────────────────────────────────────┘

┌────────────────────────────────────────────────────────────┐
│  Card Laporan (id="printable-area")                       │
│  ┌──────────────────────────────────────────────────────┐ │
│  │ [KOP SURAT - Muncul saat print]                      │ │
│  │ SMK NEGERI 2 KOTA MOJOKERTO                          │ │
│  │ LAPORAN PEMINJAMAN ALAT                              │ │
│  └──────────────────────────────────────────────────────┘ │
│  ┌──────────────────────────────────────────────────────┐ │
│  │ TABEL LAPORAN                                        │ │
│  │ No | Peminjam | Alat | Pinjam | Kembali | Status    │ │
│  │ 1  | Budi     | ...  | ...    | ...     | Dipinjam  │ │
│  └──────────────────────────────────────────────────────┘ │
│  ┌──────────────────────────────────────────────────────┐ │
│  │ [TANDA TANGAN - Muncul saat print]                   │ │
│  │ Kepala Lab. RPL                                      │ │
│  └──────────────────────────────────────────────────────┘ │
└────────────────────────────────────────────────────────────┘
```

**Penjelasan Penting:**

#### Mengapa Stok Dikurangi Saat Disetujui (Bukan Saat Diajukan)?

```
Alur yang BENAR:
Diajukan (stok tetap) → Disetujui (stok BERKURANG) → Dikembalikan (stok BERTAMBAH)

Alur yang SALAH:
Diajukan (stok berkurang) → Ditolak (stok harus dikembalikan? ribet!)
```

Jika stok dikurangi saat diajukan, maka ketika ditolak, kita harus mengembalikan stok lagi. Ini menambah kompleksitas dan risiko bug.

#### Mengapa Pakai `decrement()` dan `increment()`?

```php
// Cara 1: Manual (kurang aman)
$alat->jumlah_tersedia = $alat->jumlah_tersedia - $jumlah;
$alat->save();

// Cara 2: Pakai decrement (lebih aman, atomic)
$alat->decrement('jumlah_tersedia', $jumlah);
```

`decrement()` dan `increment()` adalah operasi **atomic** yang langsung mengubah nilai di database. Ini mencegah **race condition** jika ada 2 orang menyetujui peminjaman bersamaan.

### Langkah 8: Controller Peminjam (PeminjamController.php)

Controller ini untuk user dengan role `peminjam`.

```php
<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Peminjaman;
use App\Models\DetailPeminjaman;
use App\Models\Alat;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class PeminjamController extends Controller
{
    // Melihat Daftar Alat yang Tersedia
    public function indexAlat()
    {
        $data['title'] = 'Daftar Alat';
        // Hanya tampilkan alat yang stoknya > 0
        $data['alats'] = Alat::where('jumlah_tersedia', '>', 0)->get();
        return view('peminjam.alat_index', $data);
    }

    // Melihat Peminjaman Milik User yang Login
    public function indexPeminjaman()
    {
        $data['title'] = 'Peminjaman Saya';
        // Filter berdasarkan user_id yang sedang login
        $data['peminjamans'] = Peminjaman::where('user_id', Auth::id())
            ->whereIn('status', ['diajukan', 'dipinjam', 'ditolak'])
            ->latest()
            ->get();
        return view('peminjam.peminjaman_index', $data);
    }

    // Mengajukan Peminjaman Baru
    public function storePeminjaman(Request $request)
    {
        $request->validate([
            'tanggal_pinjam' => 'required|date',
            'tanggal_kembali' => 'required|date|after_or_equal:tanggal_pinjam',
            'no_hp' => 'required|string|max:15',
            'alamat' => 'required|string',
            'alat_id' => 'required|array',
            'jumlah' => 'required|array',
        ]);

        DB::beginTransaction();
        try {
            // Status awal: 'diajukan' (menunggu persetujuan petugas)
            $peminjaman = Peminjaman::create([
                'user_id' => Auth::id(), // ID user yang login
                'tanggal_pinjam' => $request->tanggal_pinjam,
                'tanggal_kembali' => $request->tanggal_kembali,
                'status' => 'diajukan',
                'no_hp' => $request->no_hp,
                'alamat' => $request->alamat,
            ]);

            // Simpan detail alat yang dipinjam
            foreach ($request->alat_id as $key => $id_alat) {
                DetailPeminjaman::create([
                    'peminjaman_id' => $peminjaman->id_peminjaman,
                    'alat_id' => $id_alat,
                    'jumlah' => $request->jumlah[$key],
                ]);
            }

            DB::commit();
            return redirect()->route('peminjam.peminjaman.index')
                ->with('success', 'Peminjaman berhasil diajukan!');
                
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', $e->getMessage());
        }
    }

    // Mengajukan Pengembalian (ubah status ke 'pengembalian')
    public function ajukanPengembalian($id)
    {
        // Pastikan peminjaman milik user yang login
        $peminjaman = Peminjaman::where('user_id', Auth::id())->findOrFail($id);
        $peminjaman->update(['status' => 'pengembalian']);
        return back()->with('success', 'Permohonan pengembalian berhasil dikirim.');
    }
}
```

---

## 9. Mengatur Routes

Buka file `routes/web.php`:

```php
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AlatController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\PetugasController;
use App\Http\Controllers\PeminjamController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PeminjamanController;
use App\Http\Controllers\PengembalianController;

// Redirect root ke dashboard
Route::get('/', function () {
    return redirect()->route('dashboard');
});

// Semua route di bawah ini memerlukan login
Route::middleware('auth')->group(function () {

    // =====================
    // ROUTE UNTUK ADMIN
    // =====================
    Route::prefix('admin')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        
        // Resource route = otomatis buat 7 route CRUD
        Route::resource('users', UserController::class);
        Route::resource('alats', AlatController::class);
        Route::resource('peminjamans', PeminjamanController::class);
        Route::resource('pengembalians', PengembalianController::class);
    });

    // =====================
    // ROUTE UNTUK PETUGAS
    // =====================
    Route::controller(PetugasController::class)
        ->prefix('petugas')
        ->name('persetujuan.')
        ->group(function () {
            Route::get('/persetujuan', 'index')->name('index');
            Route::post('/persetujuan/{id}/setujui-pinjam', 'setujuiPeminjaman')->name('setujuiPinjam');
            Route::post('/persetujuan/{id}/tolak-pinjam', 'tolakPeminjaman')->name('tolakPinjam');
            Route::get('/persetujuan/{id}/verifikasi-kembali', 'formPengembalian')->name('formKembali');
            Route::post('/persetujuan/{id}/proses-kembali', 'setujuiPengembalian')->name('prosesKembali');
            Route::get('/laporan', 'laporan')->name('laporan'); // Route baru untuk laporan
        });

    // Route Data Alat untuk Petugas (Read Only - hanya index dan show)
    Route::prefix('petugas')->name('petugas.')->group(function () {
        Route::get('/alat', [AlatController::class, 'index'])->name('alat.index');
        Route::get('/alat/{id}', [AlatController::class, 'show'])->name('alat.show');
    });

    // =====================
    // ROUTE UNTUK PEMINJAM
    // =====================
    Route::prefix('peminjam')->name('peminjam.')->group(function () {
        Route::get('/alat', [PeminjamController::class, 'indexAlat'])->name('alat.index');
        
        Route::get('/peminjaman', [PeminjamController::class, 'indexPeminjaman'])->name('peminjaman.index');
        Route::get('/peminjaman/tambah', [PeminjamController::class, 'createPeminjaman'])->name('peminjaman.create');
        Route::post('/peminjaman/simpan', [PeminjamController::class, 'storePeminjaman'])->name('peminjaman.store');
        Route::get('/peminjaman/{id}/edit', [PeminjamController::class, 'editPeminjaman'])->name('peminjaman.edit');
        Route::put('/peminjaman/{id}/update', [PeminjamController::class, 'updatePeminjaman'])->name('peminjaman.update');
        Route::post('/peminjaman/{id}/kembalikan', [PeminjamController::class, 'ajukanPengembalian'])->name('peminjaman.kembali');

        Route::get('/pengembalian', [PeminjamController::class, 'indexPengembalian'])->name('pengembalian.index');
    });
});

require __DIR__.'/auth.php';
```

**Penjelasan:**

| Konsep | Penjelasan |
|--------|------------|
| `middleware('auth')` | Semua route di dalamnya memerlukan login |
| `prefix('admin')` | URL diawali dengan `/admin/...` |
| `name('peminjam.')` | Nama route diawali dengan `peminjam.` |
| `Route::resource()` | Otomatis buat 7 route CRUD |

---

## 10. Kustomisasi Login Berdasarkan Role

Ini adalah bagian **paling penting** untuk membedakan redirect setelah login.

### Edit AuthenticatedSessionController.php

Buka `app/Http/Controllers/Auth/AuthenticatedSessionController.php`:

```php
<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        // 1. Validasi dan autentikasi user
        $request->authenticate();

        // 2. Regenerate session untuk keamanan
        $request->session()->regenerate();

        // 3. CEK ROLE DAN REDIRECT SESUAI LEVEL
        if (Auth::user()->role == 'admin') {
            // Admin diarahkan ke dashboard
            return redirect()->route('dashboard');
            
        } elseif (Auth::user()->role == 'petugas') {
            // Petugas diarahkan ke halaman persetujuan
            return redirect()->route('persetujuan.index');
            
        } elseif (Auth::user()->role == 'peminjam') {
            // Peminjam diarahkan ke daftar alat
            return redirect()->route('peminjam.alat.index');
        }
        
        // Default fallback
        return redirect()->intended(route('dashboard'));
    }

    // ... method lainnya tetap sama
}
```

**Penjelasan:**

1. **`Auth::user()`** = Mendapatkan data user yang sedang login
2. **`Auth::user()->role`** = Mengakses kolom `role` dari user yang login
3. Berdasarkan role, user di-redirect ke halaman yang berbeda:
   - **Admin** → Dashboard (akses penuh)
   - **Petugas** → Halaman Persetujuan (tugas utamanya)
   - **Peminjam** → Daftar Alat (untuk melihat alat yang tersedia)

---

## 11. Pengaturan Sidebar Dinamis

Sidebar menampilkan **menu yang berbeda** berdasarkan role user.

### Edit sidebar.blade.php

Buka `resources/views/admin/layouts/sidebar.blade.php`:

```blade
<aside class="left-sidebar">
    <div>
        <div class="brand-logo">
            <a href="#" class="text-nowrap logo-img">
                <img src="{{ asset('template-admin/src/assets/images/logos/logo.png') }}" width="180" alt="Logo" />
            </a>
        </div>
        
        <nav class="sidebar-nav scroll-sidebar">
            <ul id="sidebarnav">
                
                {{-- ================================ --}}
                {{-- MENU UNTUK ADMIN DAN PETUGAS --}}
                {{-- ================================ --}}
                @if (Auth::user()->role != 'peminjam')
                    <li class="nav-small-cap">
                        <span class="hide-menu">Home</span>
                    </li>
                    <li class="sidebar-item">
                        <a class="sidebar-link" href="{{ route('dashboard') }}">
                            <i class="ti ti-layout-dashboard"></i>
                            <span class="hide-menu">Dashboard</span>
                        </a>
                    </li>
                @endif
                
                {{-- ================================ --}}
                {{-- MENU KHUSUS ADMIN --}}
                {{-- ================================ --}}
                @if (Auth::user()->role == 'admin')
                    <li class="nav-small-cap">
                        <span class="hide-menu">Datamaster</span>
                    </li>
                    <li class="sidebar-item">
                        <a class="sidebar-link" href="{{ route('users.index') }}">
                            <i class="ti ti-users"></i>
                            <span class="hide-menu">Data Users</span>
                        </a>
                    </li>
                    <li class="sidebar-item">
                        <a class="sidebar-link" href="{{ route('alats.index') }}">
                            <i class="ti ti-box"></i>
                            <span class="hide-menu">Data Alat</span>
                        </a>
                    </li>

                    <li class="nav-small-cap">
                        <span class="hide-menu">Transaksi</span>
                    </li>
                    <li class="sidebar-item">
                        <a class="sidebar-link" href="{{ route('peminjamans.index') }}">
                            <i class="ti ti-shopping-cart"></i>
                            <span class="hide-menu">Data Peminjaman</span>
                        </a>
                    </li>
                    <li class="sidebar-item">
                        <a class="sidebar-link" href="{{ route('pengembalians.index') }}">
                            <i class="ti ti-arrow-back-up"></i>
                            <span class="hide-menu">Data Pengembalian</span>
                        </a>
                    </li>

                {{-- ================================ --}}
                {{-- MENU KHUSUS PETUGAS --}}
                {{-- ================================ --}}
                @elseif (Auth::user()->role == 'petugas')
                    <li class="nav-small-cap">
                        <span class="hide-menu">Datamaster</span>
                    </li>
                    <li class="sidebar-item">
                        <a class="sidebar-link" href="{{ route('petugas.alat.index') }}">
                            <i class="ti ti-box"></i>
                            <span class="hide-menu">Data Alat</span>
                        </a>
                    </li>

                    <li class="nav-small-cap">
                        <span class="hide-menu">Transaksi</span>
                    </li>
                    <li class="sidebar-item">
                        <a class="sidebar-link" href="{{ route('peminjamans.index') }}">
                            <i class="ti ti-shopping-cart"></i>
                            <span class="hide-menu">Data Peminjaman</span>
                        </a>
                    </li>
                    <li class="sidebar-item">
                        <a class="sidebar-link" href="{{ route('pengembalians.index') }}">
                            <i class="ti ti-arrow-back-up"></i>
                            <span class="hide-menu">Data Pengembalian</span>
                        </a>
                    </li>
                    <li class="sidebar-item">
                        <a class="sidebar-link" href="{{ route('persetujuan.index') }}">
                            <i class="ti ti-checkbox"></i>
                            <span class="hide-menu">Persetujuan</span>
                        </a>
                    </li>
                    <li class="sidebar-item">
                        <a class="sidebar-link" href="{{ route('persetujuan.laporan') }}">
                            <i class="ti ti-file-report"></i>
                            <span class="hide-menu">Laporan</span>
                        </a>
                    </li>

                {{-- ================================ --}}
                {{-- MENU KHUSUS PEMINJAM --}}
                {{-- ================================ --}}
                @elseif (Auth::user()->role == 'peminjam')
                    <li class="nav-small-cap">
                        <span class="hide-menu">Home</span>
                    </li>
                    <li class="sidebar-item">
                        <a class="sidebar-link" href="{{ route('peminjam.alat.index') }}">
                            <i class="ti ti-box"></i>
                            <span class="hide-menu">Daftar Alat</span>
                        </a>
                    </li>

                    <li class="nav-small-cap">
                        <span class="hide-menu">Transaksi</span>
                    </li>
                    <li class="sidebar-item">
                        <a class="sidebar-link" href="{{ route('peminjam.peminjaman.index') }}">
                            <i class="ti ti-shopping-cart"></i>
                            <span class="hide-menu">Peminjaman Saya</span>
                        </a>
                    </li>
                    <li class="sidebar-item">
                        <a class="sidebar-link" href="{{ route('peminjam.pengembalian.index') }}">
                            <i class="ti ti-arrow-back-up"></i>
                            <span class="hide-menu">Pengembalian Saya</span>
                        </a>
                    </li>
                @endif
                
            </ul>
        </nav>
    </div>
</aside>
```

**Penjelasan:**

- `@if (Auth::user()->role == 'admin')` = Cek apakah user adalah admin
- Menu ditampilkan/disembunyikan berdasarkan kondisi role
- Setiap role melihat menu yang **relevan** dengan tugasnya

---

## 12. Logika Bisnis: Stok Alat

### Kapan Stok Berkurang?

```
┌─────────────────────────────────────────────────────────────┐
│                    ALUR PENGURANGAN STOK                   │
├─────────────────────────────────────────────────────────────┤
│                                                             │
│  Peminjam mengajukan  →  Status: "diajukan"                │
│         │                 Stok: TETAP                       │
│         ▼                                                   │
│  Petugas menyetujui   →  Status: "dipinjam"                │
│         │                 Stok: BERKURANG ⬇️               │
│         ▼                                                   │
│  Peminjam mengembalikan → Status: "pengembalian"            │
│         │                 Stok: TETAP                       │
│         ▼                                                   │
│  Petugas verifikasi   →  Status: "dikembalikan"            │
│                          Stok: BERTAMBAH ⬆️                 │
│                                                             │
└─────────────────────────────────────────────────────────────┘
```

### Kode untuk Mengurangi Stok (di PetugasController)

```php
// Saat menyetujui peminjaman
foreach ($peminjaman->detailPeminjamans as $detail) {
    $alat = Alat::findOrFail($detail->alat_id);
    
    // Validasi stok
    if ($alat->jumlah_tersedia < $detail->jumlah) {
        throw new \Exception("Stok tidak cukup!");
    }
    
    // Kurangi stok
    $alat->decrement('jumlah_tersedia', $detail->jumlah);
}
```

### Kode untuk Menambah Stok (di PetugasController)

```php
// Saat verifikasi pengembalian
foreach ($peminjaman->detailPeminjamans as $detail) {
    Alat::where('id_alat', $detail->alat_id)
        ->increment('jumlah_tersedia', $detail->jumlah);
}
```

---

## 13. Alur Kerja Sistem

### Diagram Alur Lengkap

```
┌──────────────────────────────────────────────────────────────────────────┐
│                          ALUR KERJA Pena Ilmu                             │
├──────────────────────────────────────────────────────────────────────────┤
│                                                                          │
│  ┌─────────────┐                                                         │
│  │   PEMINJAM  │                                                         │
│  └──────┬──────┘                                                         │
│         │                                                                │
│         ▼                                                                │
│  ┌─────────────────┐     ┌─────────────┐                                │
│  │ Lihat Daftar    │────▶│ Ajukan      │                                │
│  │ Alat Tersedia   │     │ Peminjaman  │                                │
│  └─────────────────┘     └──────┬──────┘                                │
│                                 │                                        │
│                                 ▼                                        │
│                          Status: DIAJUKAN                                │
│                                 │                                        │
│  ┌─────────────┐               │                                        │
│  │   PETUGAS   │◀──────────────┘                                        │
│  └──────┬──────┘                                                         │
│         │                                                                │
│         ▼                                                                │
│  ┌─────────────────────────────────────────┐                            │
│  │            PERSETUJUAN                  │                            │
│  │                                         │                            │
│  │   ┌──────────┐        ┌──────────┐     │                            │
│  │   │ SETUJUI  │        │  TOLAK   │     │                            │
│  │   └────┬─────┘        └────┬─────┘     │                            │
│  │        │                   │           │                            │
│  │        ▼                   ▼           │                            │
│  │   Status:             Status:          │                            │
│  │   DIPINJAM            DITOLAK          │                            │
│  │   Stok: -N            (selesai)        │                            │
│  │        │                               │                            │
│  └────────┼───────────────────────────────┘                            │
│           │                                                             │
│           ▼                                                             │
│  ┌─────────────────┐                                                    │
│  │ Peminjam ajukan │                                                    │
│  │ PENGEMBALIAN    │                                                    │
│  └────────┬────────┘                                                    │
│           │                                                             │
│           ▼                                                             │
│    Status: PENGEMBALIAN                                                 │
│           │                                                             │
│           ▼                                                             │
│  ┌─────────────────┐                                                    │
│  │ Petugas         │                                                    │
│  │ VERIFIKASI      │                                                    │
│  │ - Cek kondisi   │                                                    │
│  │ - Input denda   │                                                    │
│  └────────┬────────┘                                                    │
│           │                                                             │
│           ▼                                                             │
│    Status: DIKEMBALIKAN                                                 │
│    Stok: +N                                                             │
│                                                                          │
│           ✓ SELESAI                                                     │
│                                                                          │
└──────────────────────────────────────────────────────────────────────────┘
```

---

## 🚀 Menjalankan Aplikasi

### Development Mode

```bash
# Terminal 1: Jalankan server Laravel
php artisan serve

# Terminal 2: Compile asset (jika pakai Vite)
npm run dev
```

Akses aplikasi di: `http://localhost:8000`

### Membuat User Admin Pertama

Gunakan Tinker untuk membuat admin pertama:

```bash
php artisan tinker
```

```php
\App\Models\User::create([
    'name' => 'Administrator',
    'email' => 'admin@admin.com',
    'password' => bcrypt('password'),
    'role' => 'admin',
]);
```

---

## 📝 Catatan Tambahan

### Tips Debugging

1. **Cek error di `storage/logs/laravel.log`**
2. **Gunakan `dd($variable)` untuk debug**
3. **Cek Network tab di browser untuk melihat request**

### Security Notes

- Jangan lupa tambahkan **middleware** untuk proteksi route per-role jika diperlukan
- Validasi input di server-side selalu wajib
- Gunakan `CSRF token` di setiap form (sudah otomatis dengan `@csrf`)

---

## 📄 Lisensi

Project ini dibuat untuk keperluan UKK (Uji Kompetensi Keahlian).
