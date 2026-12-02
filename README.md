# Implementasi Laravel 13 untuk Pembuatan Aplikasi Hello World

Nama: Muhammad Abid Baihaqi Al Faridzi

NRP: 5025241133

Prodi: Teknik Informatika

Mata Kuliah: Pemrograman Berbasis Kerangka Kerja

Kelas: D

---

## Program Hello World Laravel

Program ini merupakan aplikasi web sederhana yang dibuat dengan **PHP** dan **Laravel 13**. Aplikasi menampilkan pesan Hello World beserta nama dan NRP mahasiswa, serta menyediakan halaman sapaan berdasarkan nama dalam URL menggunakan route, controller, dan view Blade.

Komponen yang digunakan:

- **Route** untuk menentukan alamat halaman dan controller yang menangani permintaan.
- **Controller** untuk menyiapkan data yang dikirim ke view.
- **Blade view** untuk menampilkan data dalam bentuk HTML.
- **CSS** untuk mengatur tampilan halaman.

Alur permintaan halaman:

```text
Browser → Route /hello → HelloController@index → View hello → Browser
Browser → Route /hello/{name} → HelloController@greet → View greeting → Browser
```

---

## Setup Project Directory

Pada Ubuntu (Linux), instal PHP, Composer, dan ekstensi yang diperlukan:

```bash
sudo apt update
sudo apt install -y php-cli php-common php-curl php-mbstring php-xml php-sqlite3 php-zip composer unzip
```

Periksa versi PHP dan Composer:

```bash
php -v
composer --version
```

Laravel 13 pada proyek ini memerlukan PHP 8.3 atau lebih baru. Untuk membuat proyek baru dengan Composer:

```bash
composer create-project laravel/laravel intro-laravel "^13.0"
cd intro-laravel
php artisan --version
```

Perintah `create-project` mengunduh Laravel beserta dependensinya. Perintah tersebut hanya digunakan saat membuat proyek baru; untuk proyek yang sudah tersedia, ikuti bagian **How to Run**.

Struktur file utama yang digunakan:

```text
intro-laravel/
├── app/Http/Controllers/
│   └── HelloController.php
├── assets/
│   ├── greeting.png
│   ├── hello.png
│   └── welcome.png
├── resources/views/
│   ├── greeting.blade.php
│   ├── hello.blade.php
│   └── welcome.blade.php
├── routes/
│   └── web.php
├── tests/Feature/
│   └── HelloTest.php
├── artisan
├── composer.json
└── README.md
```

---

## Konfigurasi Route `routes/web.php`

```php
<?php

use App\Http\Controllers\HelloController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/hello', [HelloController::class, 'index']);

Route::get('/hello/{name}', [HelloController::class, 'greet']);
```

Route `/` menampilkan halaman bawaan Laravel. Route `/hello` mengarahkan permintaan HTTP GET ke method `index()` pada `HelloController`. Route `/hello/{name}` meneruskan parameter `name` ke method `greet()` untuk menampilkan sapaan sesuai nama pada URL.

---

## Membuat Controller `HelloController.php`

Controller dibuat dengan perintah Artisan:

```bash
php artisan make:controller HelloController
```

File `app/Http/Controllers/HelloController.php` berisi:

```php
<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class HelloController extends Controller
{
    public function index(): View
    {
        $data = [
            'Title' => 'Hello World',
            'Message' => 'Hello World!',
            'Name' => 'Muhammad Abid Baihaqi Al Faridzi',
            'NRP' => '5025241133',
        ];

        return view('hello', $data);
    }

    public function greet(string $name): View
    {
        return view('greeting', ['name' => $name]);
    }
}
```

Method `index()` menyiapkan judul, pesan, nama, dan NRP dalam array `$data`. Fungsi `view('hello', $data)` meneruskan data tersebut ke file `resources/views/hello.blade.php`. Method `greet()` menerima nama dari URL dan mengirimkannya ke view `greeting`.

---

## Membuat View `hello.blade.php`

File `resources/views/hello.blade.php` menggunakan Blade untuk menampilkan variabel yang dikirim oleh controller:

```blade
<title>{{ $Title }}</title>

<main class="container">
    <h1>{{ $Message }}</h1>
    <p>{{ $Name }}</p>
    <p>{{ $NRP }}</p>
</main>
```

Sintaks `{{ ... }}` menampilkan nilai variabel dengan escaping HTML. View juga menggunakan CSS untuk mengatur warna, jarak, dan wadah konten.

---

## Membuat View `greeting.blade.php`

File `resources/views/greeting.blade.php` menampilkan nama yang diterima dari controller:

```blade
<main>
    <h1>Hello, {{ $name }}!</h1>
</main>
```

Blade melakukan escaping HTML pada `{{ $name }}` sehingga karakter khusus ditampilkan sebagai teks.

---

## How to Run (In Ubuntu)

Masuk ke direktori proyek dan instal dependensi jika belum tersedia:

```bash
cd intro-laravel
composer install
```

Jika file `.env` belum ada, buat dari contoh dan buat application key:

```bash
cp .env.example .env
php artisan key:generate
```

Jalankan perintah tersebut hanya ketika menyiapkan proyek baru; jangan menimpa `.env` atau mengganti key pada proyek yang sudah dikonfigurasi.

Jalankan server pengembangan:

```bash
php artisan serve
```

Buka alamat berikut di browser:

- `http://127.0.0.1:8000` untuk halaman bawaan Laravel.
- `http://127.0.0.1:8000/hello` untuk halaman Hello World.
- `http://127.0.0.1:8000/hello/Abid` untuk halaman sapaan; ganti `Abid` dengan nama lain.

Untuk melihat daftar route, jalankan perintah berikut pada terminal lain di direktori proyek:

```bash
php artisan route:list
```

Tekan `Ctrl+C` pada terminal server untuk menghentikannya.

---

## Pengujian Otomatis

Pengujian menggunakan PHPUnit dan tersedia di `tests/Feature/HelloTest.php`. Karena pengujian mengirim permintaan HTTP dan memeriksa hasil route, controller, dan view secara bersama, pengujian ini termasuk **feature test** Laravel.

Tiga skenario yang diuji adalah:

1. Halaman `/hello` mengembalikan respons berhasil dan menampilkan pesan serta identitas mahasiswa.
2. Halaman `/hello/Abid` mengembalikan respons berhasil dan menampilkan `Hello, Abid!`.
3. Input yang mengandung tag HTML pada parameter nama di-escape dan tidak ditampilkan sebagai tag `<script>` aktif.

Jalankan seluruh suite dari direktori proyek:

```bash
php artisan test
```

Untuk menjalankan hanya pengujian Hello World dan sapaan:

```bash
php artisan test --filter=HelloTest
```

Hasil pengujian saat penambahan endpoint: **5 tes lulus dengan 11 assertion**, termasuk tes bawaan proyek. Hasil dapat berubah jika isi suite diperbarui.

---

## Program Documentation

### 1. Halaman Awal Laravel

![Halaman awal Laravel](assets/welcome.png)

### 2. Halaman Hello World

![Halaman Hello World dengan nama dan NRP](assets/hello.png)

### 3. Halaman Sapaan Berdasarkan Nama

Contoh akses `/hello/Abid`:

![Halaman sapaan Hello, Abid!](assets/greeting.png)
