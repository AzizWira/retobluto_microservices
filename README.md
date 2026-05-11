# Retobluto Microservices dengan Komunikasi Asinkron (Laravel Queue + Redis + Docker)

Project ini merupakan implementasi sistem booking lapangan **Retobluto** berbasis **microservices**. Pada UTS sebelumnya, sistem sudah dipisahkan menjadi 4 service utama, yaitu Auth Service, Member Service, Field Service, dan Booking Service. Pada pengembangan ini, seluruh service dijalankan menggunakan **Docker Compose** dan ditambahkan komunikasi asinkron menggunakan **Laravel Queue + Redis**.

Project ini tidak menggunakan RabbitMQ, melainkan menggunakan Redis sebagai queue backend untuk memproses job asynchronous pada Booking Service.

---

## Daftar Isi

* [Struktur Folder](#struktur-folder)
* [Teknologi yang Digunakan](#teknologi-yang-digunakan)
* [Dependency Penting](#dependency-penting)
* [Empat Service Utama](#empat-service-utama)
* [Docker Container dan Port](#docker-container-dan-port)
* [Struktur Database](#struktur-database)
* [Daftar Endpoint API](#daftar-endpoint-api)
* [Format Response Standar](#format-response-standar)
* [Alur Komunikasi Sinkron](#alur-komunikasi-sinkron)
* [Alur Komunikasi Asinkron](#alur-komunikasi-asinkron)
* [Redis Queue dan Booking Queue Worker](#redis-queue-dan-booking-queue-worker)
* [Docker Network](#docker-network)
* [Dockerfile](#dockerfile)
* [Docker Compose](#docker-compose)
* [Session dan Token](#session-dan-token)
* [Migration dan Seeder](#migration-dan-seeder)
* [Cara Menjalankan](#cara-menjalankan)
* [Cara Menghentikan](#cara-menghentikan)
* [Cara Testing Asynchronous Queue](#cara-testing-asynchronous-queue)
* [Troubleshooting](#troubleshooting)
* [Kesimpulan](#kesimpulan)

---

## Struktur Folder

```text
retobluto_microservices/
├── iae_auth_service/          ← Service autentikasi dan JWT token
├── iae_member_service/        ← Service manajemen member
├── iae_field_service/         ← Service manajemen lapangan
├── iae_booking_service/       ← Service booking, UI utama, dan queue worker
├── docker-compose.yml         ← Konfigurasi semua container
├── start-all.bat              ← Script untuk menjalankan semua service
├── remove-all.bat             ← Script untuk menghentikan semua service
├── README.md                  ← Dokumentasi project
└── note.txt                   ← Informasi kelompok dan link pengumpulan
```

---

## Teknologi yang Digunakan

| Teknologi              | Fungsi                                         |
| ---------------------- | ---------------------------------------------- |
| **Laravel**            | Framework utama untuk setiap service           |
| **PHP 8.3**            | Runtime PHP di dalam container                 |
| **MySQL 8.0**          | Database untuk masing-masing service           |
| **Docker**             | Kontainerisasi setiap service                  |
| **Docker Compose**     | Menjalankan seluruh container secara bersamaan |
| **Redis**              | Queue backend untuk Laravel Queue              |
| **Laravel Queue**      | Menjalankan proses asynchronous                |
| **phpMyAdmin**         | Mengelola database melalui browser             |
| **JWT Authentication** | Autentikasi token dari Auth Service            |
| **Composer**           | Dependency manager untuk Laravel               |

---

## Dependency Penting

Semua service Laravel menggunakan dependency utama seperti:

| Package             | Fungsi                                     |
| ------------------- | ------------------------------------------ |
| `laravel/framework` | Core Laravel framework                     |
| `guzzlehttp/guzzle` | HTTP client untuk komunikasi antar-service |
| `predis/predis`     | Redis client untuk Laravel Queue           |
| `tymon/jwt-auth`    | JWT authentication pada Auth Service       |

Khusus untuk komunikasi asynchronous, Booking Service menggunakan:

| Komponen               | Fungsi                                         |
| ---------------------- | ---------------------------------------------- |
| `laravel queue`        | Fitur queue bawaan Laravel                     |
| `redis`                | Queue backend                                  |
| `predis/predis`        | Client Redis untuk Laravel                     |
| `booking_queue_worker` | Container worker yang memproses job dari Redis |

---

## Empat Service Utama

### 1. Auth Service

Auth Service bertanggung jawab untuk proses autentikasi.

Fungsi utama:

* Login admin
* Logout admin
* Membuat JWT token
* Memvalidasi token
* Menjadi pusat autentikasi untuk service lain

Port:

```text
http://localhost:8001
```

Database:

```text
iae_auth_service
```

Container:

```text
iae_auth_service_app
iae_auth_service_db
```

---

### 2. Member Service

Member Service bertanggung jawab untuk mengelola data member.

Fungsi utama:

* Menampilkan data member
* Menambahkan member
* Melihat detail member
* Mengubah data member
* Menghapus member
* Memvalidasi token ke Auth Service melalui middleware

Port:

```text
http://localhost:8002
```

Database:

```text
iae_member_service
```

Container:

```text
iae_member_service_app
iae_member_service_db
```

---

### 3. Field Service

Field Service bertanggung jawab untuk mengelola data lapangan.

Fungsi utama:

* Menampilkan data lapangan
* Menambahkan lapangan
* Melihat detail lapangan
* Mengubah data lapangan
* Menghapus lapangan
* Menyediakan data lapangan untuk Booking Service
* Memvalidasi token ke Auth Service melalui middleware

Port:

```text
http://localhost:8003
```

Database:

```text
iae_field_service
```

Container:

```text
iae_field_service_app
iae_field_service_db
```

---

### 4. Booking Service

Booking Service bertanggung jawab untuk proses booking dan menjadi UI utama sistem.

Fungsi utama:

* Login UI
* Dashboard
* Mengambil data member dari Member Service
* Mengambil data lapangan dari Field Service
* Membuat booking
* Mengecek jadwal bentrok
* Membatalkan booking
* Menyelesaikan booking
* Menghapus booking
* Mengirim job asynchronous ke Redis Queue

Port:

```text
http://localhost:8004
```

Database:

```text
iae_booking_service
```

Container:

```text
iae_booking_service_app
iae_booking_service_db
iae_booking_queue_worker
```

---

## Docker Container dan Port

### Auth Service

| Nama Container         | Fungsi               | Port        |
| ---------------------- | -------------------- | ----------- |
| `iae_auth_service_app` | Laravel Auth Service | `8001:8000` |
| `iae_auth_service_db`  | MySQL Auth Database  | `3307:3306` |

---

### Member Service

| Nama Container           | Fungsi                 | Port        |
| ------------------------ | ---------------------- | ----------- |
| `iae_member_service_app` | Laravel Member Service | `8002:8000` |
| `iae_member_service_db`  | MySQL Member Database  | `3308:3306` |

---

### Field Service

| Nama Container          | Fungsi                | Port        |
| ----------------------- | --------------------- | ----------- |
| `iae_field_service_app` | Laravel Field Service | `8003:8000` |
| `iae_field_service_db`  | MySQL Field Database  | `3309:3306` |

---

### Booking Service

| Nama Container             | Fungsi                               | Port        |
| -------------------------- | ------------------------------------ | ----------- |
| `iae_booking_service_app`  | Laravel Booking Service dan UI utama | `8004:8000` |
| `iae_booking_service_db`   | MySQL Booking Database               | `3310:3306` |
| `iae_booking_queue_worker` | Worker Laravel Queue                 | Internal    |

---

### Redis

| Nama Container | Image          | Port        |
| -------------- | -------------- | ----------- |
| `iae_redis`    | `redis:alpine` | `6379:6379` |

---

### phpMyAdmin

| Nama Container   | Image                   | Port      |
| ---------------- | ----------------------- | --------- |
| `iae_phpmyadmin` | `phpmyadmin/phpmyadmin` | `8080:80` |

---

## Struktur Database

Setiap service memiliki database sendiri. Ini mengikuti prinsip microservices, yaitu setiap service memiliki data dan tanggung jawab masing-masing.

| Service         | Database              | Container                |
| --------------- | --------------------- | ------------------------ |
| Auth Service    | `iae_auth_service`    | `iae_auth_service_db`    |
| Member Service  | `iae_member_service`  | `iae_member_service_db`  |
| Field Service   | `iae_field_service`   | `iae_field_service_db`   |
| Booking Service | `iae_booking_service` | `iae_booking_service_db` |

---

### Auth Service

Database:

```text
iae_auth_service
```

Fungsi:

* Menyimpan data user/admin
* Digunakan untuk login dan validasi token

Contoh tabel:

```text
users
sessions
cache
jobs
```

---

### Member Service

Database:

```text
iae_member_service
```

Fungsi:

* Menyimpan data member

Contoh tabel:

```text
members
```

Kolom umum:

| Kolom        | Keterangan       |
| ------------ | ---------------- |
| `id`         | ID member        |
| `name`       | Nama member      |
| `email`      | Email member     |
| `phone`      | Nomor telepon    |
| `address`    | Alamat           |
| `created_at` | Waktu dibuat     |
| `updated_at` | Waktu diperbarui |

---

### Field Service

Database:

```text
iae_field_service
```

Fungsi:

* Menyimpan data lapangan

Contoh tabel:

```text
fields
```

Kolom umum:

| Kolom            | Keterangan       |
| ---------------- | ---------------- |
| `id`             | ID lapangan      |
| `name`           | Nama lapangan    |
| `type`           | Jenis lapangan   |
| `price_per_hour` | Harga per jam    |
| `location`       | Lokasi lapangan  |
| `status`         | Status lapangan  |
| `created_at`     | Waktu dibuat     |
| `updated_at`     | Waktu diperbarui |

---

### Booking Service

Database:

```text
iae_booking_service
```

Fungsi:

* Menyimpan data booking
* Menyimpan session UI jika menggunakan `SESSION_DRIVER=database`

Contoh tabel:

```text
bookings
sessions
```

Kolom umum tabel `bookings`:

| Kolom            | Keterangan                     |
| ---------------- | ------------------------------ |
| `id`             | ID booking                     |
| `member_id`      | ID member dari Member Service  |
| `member_name`    | Nama member saat booking       |
| `field_id`       | ID lapangan dari Field Service |
| `field_name`     | Nama lapangan saat booking     |
| `field_type`     | Jenis lapangan                 |
| `booking_date`   | Tanggal booking                |
| `start_time`     | Jam mulai                      |
| `end_time`       | Jam selesai                    |
| `duration`       | Durasi booking                 |
| `price_per_hour` | Harga per jam                  |
| `total_price`    | Total harga                    |
| `status`         | Status booking                 |
| `created_at`     | Waktu dibuat                   |
| `updated_at`     | Waktu diperbarui               |

---

## Daftar Endpoint API

### Auth Service — Base URL

```text
http://localhost:8001/api
```

| Method | Endpoint          | Deskripsi                               |
| ------ | ----------------- | --------------------------------------- |
| POST   | `/login`          | Login dan mendapatkan token             |
| POST   | `/logout`         | Logout                                  |
| POST   | `/validate-token` | Validasi token                          |
| GET    | `/me`             | Mengambil data user login jika tersedia |

Contoh login:

```bash
curl -X POST http://localhost:8001/api/login \
  -H "Content-Type: application/json" \
  -d '{
    "email": "admin@gmail.com",
    "password": "password"
  }'
```

---

### Member Service — Base URL

```text
http://localhost:8002/api
```

| Method | Endpoint        | Deskripsi               |
| ------ | --------------- | ----------------------- |
| GET    | `/members`      | Mengambil semua member  |
| POST   | `/members`      | Membuat member baru     |
| GET    | `/members/{id}` | Mengambil detail member |
| PUT    | `/members/{id}` | Mengubah data member    |
| DELETE | `/members/{id}` | Menghapus member        |

Contoh mengambil data member:

```bash
curl -X GET http://localhost:8002/api/members \
  -H "Authorization: Bearer TOKEN_KAMU"
```

Contoh membuat member:

```bash
curl -X POST http://localhost:8002/api/members \
  -H "Authorization: Bearer TOKEN_KAMU" \
  -H "Content-Type: application/json" \
  -d '{
    "name": "Budi Santoso",
    "email": "budi@gmail.com",
    "phone": "081234567890",
    "address": "Surabaya"
  }'
```

---

### Field Service — Base URL

```text
http://localhost:8003/api
```

| Method | Endpoint       | Deskripsi                 |
| ------ | -------------- | ------------------------- |
| GET    | `/fields`      | Mengambil semua lapangan  |
| POST   | `/fields`      | Membuat lapangan baru     |
| GET    | `/fields/{id}` | Mengambil detail lapangan |
| PUT    | `/fields/{id}` | Mengubah data lapangan    |
| DELETE | `/fields/{id}` | Menghapus lapangan        |

Contoh membuat lapangan:

```bash
curl -X POST http://localhost:8003/api/fields \
  -H "Authorization: Bearer TOKEN_KAMU" \
  -H "Content-Type: application/json" \
  -d '{
    "name": "Lapangan Futsal A",
    "type": "futsal",
    "price_per_hour": 100000,
    "location": "Surabaya",
    "status": "available"
  }'
```

---

### Booking Service — Base URL

```text
http://localhost:8004/api
```

| Method | Endpoint                       | Deskripsi                              |
| ------ | ------------------------------ | -------------------------------------- |
| GET    | `/bookings`                    | Mengambil semua booking                |
| POST   | `/bookings`                    | Membuat booking baru                   |
| GET    | `/bookings/{id}`               | Mengambil detail booking               |
| PUT    | `/bookings/{id}`               | Mengubah data booking                  |
| DELETE | `/bookings/{id}`               | Menghapus booking                      |
| POST   | `/bookings/{id}/cancel`        | Membatalkan booking                    |
| POST   | `/bookings/{id}/finish`        | Menyelesaikan booking                  |
| GET    | `/bookings/member/{member_id}` | Mengambil booking berdasarkan member   |
| GET    | `/bookings/field/{field_id}`   | Mengambil booking berdasarkan lapangan |
| GET    | `/bookings/date/{date}`        | Mengambil booking berdasarkan tanggal  |

Contoh membuat booking:

```bash
curl -X POST http://localhost:8004/api/bookings \
  -H "Authorization: Bearer TOKEN_KAMU" \
  -H "Content-Type: application/json" \
  -d '{
    "member_id": 1,
    "field_id": 1,
    "booking_date": "2026-05-15",
    "start_time": "00:00",
    "end_time": "01:00"
  }'
```

---

## Format Response Standar

Sebagian besar endpoint API menggunakan format response seperti berikut:

```json
{
  "success": true,
  "message": "Pesan response",
  "data": {}
}
```

Contoh response berhasil:

```json
{
  "success": true,
  "message": "Booking berhasil dibuat",
  "data": {
    "id": 13,
    "member_id": 1,
    "member_name": "Budi Santoso",
    "field_id": 1,
    "field_name": "Lapangan Futsal A",
    "field_type": "futsal",
    "booking_date": "2026-05-15",
    "start_time": "00:00",
    "end_time": "01:00",
    "duration": 1,
    "price_per_hour": 100000,
    "total_price": 100000,
    "status": "booked"
  }
}
```

Contoh response gagal:

```json
{
  "success": false,
  "message": "Token tidak ditemukan"
}
```

Contoh response validasi gagal:

```json
{
  "success": false,
  "message": "Validasi gagal",
  "errors": {
    "booking_date": [
      "The booking date field is required."
    ]
  }
}
```

---

## Alur Komunikasi Sinkron

Komunikasi sinkron adalah komunikasi yang dilakukan langsung dan harus menunggu response dari service lain.

Pada project ini, contoh komunikasi sinkron terjadi ketika Booking Service membuat booking.

Alurnya:

```text
User membuat booking
        ↓
Booking Service menerima request
        ↓
Booking Service meminta data member ke Member Service
        ↓
Booking Service meminta data lapangan ke Field Service
        ↓
Booking Service mengecek validasi jadwal
        ↓
Booking Service menyimpan data booking
        ↓
Response dikembalikan ke user
```

Contoh code:

```php
$memberResponse = Http::withToken($token)
    ->get(env('MEMBER_SERVICE_URL') . '/api/members/' . $validated['member_id']);

$fieldResponse = Http::withToken($token)
    ->get(env('FIELD_SERVICE_URL') . '/api/fields/' . $validated['field_id']);
```

Komunikasi ini bersifat sinkron karena Booking Service harus menunggu response dari Member Service dan Field Service sebelum booking dibuat.

---

## Alur Komunikasi Asinkron

Komunikasi asinkron adalah komunikasi yang tidak harus selesai saat request utama berjalan.

Pada project ini, komunikasi asinkron diterapkan saat booking berhasil dibuat.

Alurnya:

```text
User membuat booking
        ↓
Booking Service menyimpan booking ke database
        ↓
Booking Service mengirim job ke Redis Queue
        ↓
Response booking berhasil dikembalikan ke user
        ↓
Queue Worker memproses job di background
        ↓
Log async muncul
```

Code dispatch job:

```php
$booking = Booking::create([
    'member_id' => $member['id'],
    'member_name' => $member['name'],
    'field_id' => $field['id'],
    'field_name' => $field['name'],
    'field_type' => $field['type'],
    'booking_date' => $validated['booking_date'],
    'start_time' => $validated['start_time'],
    'end_time' => $validated['end_time'],
    'duration' => $duration,
    'price_per_hour' => $field['price_per_hour'],
    'total_price' => $duration * $field['price_per_hour'],
    'status' => 'booked',
]);

ProcessBookingCreated::dispatch($booking->id);
```

Job yang dijalankan:

```text
iae_booking_service/app/Jobs/ProcessBookingCreated.php
```

Isi utama job:

```php
class ProcessBookingCreated implements ShouldQueue
{
    public function handle(): void
    {
        $booking = Booking::find($this->bookingId);

        $message = 'ASYNC BOOKING CREATED: Booking berhasil diproses oleh Redis Queue. Booking ID: ' . $booking->id;

        Log::info($message);
        echo $message . PHP_EOL;
    }
}
```

---

## Redis Queue dan Booking Queue Worker

Project ini menggunakan Redis sebagai queue backend.

Ketika Booking Service menjalankan:

```php
ProcessBookingCreated::dispatch($booking->id);
```

job akan masuk ke Redis Queue.

Lalu container berikut akan memproses job:

```text
iae_booking_queue_worker
```

Worker dijalankan dengan command:

```bash
php artisan queue:work redis --tries=3 --timeout=90
```

Penjelasan command:

| Command                        | Fungsi                                               |
| ------------------------------ | ---------------------------------------------------- |
| `php artisan queue:work redis` | Menjalankan queue worker menggunakan Redis           |
| `--tries=3`                    | Jika job gagal, dicoba ulang maksimal 3 kali         |
| `--timeout=90`                 | Job dianggap gagal jika berjalan lebih dari 90 detik |

Contoh log ketika job berhasil diproses:

```text
App\Jobs\ProcessBookingCreated ........ RUNNING
local.INFO: ASYNC BOOKING CREATED: Booking berhasil diproses oleh Redis Queue. Booking ID: 13
App\Jobs\ProcessBookingCreated ........ DONE
```

---

## Docker Network

Semua container terhubung ke network yang sama:

```text
iae_network
```

Network ini memungkinkan antar-container saling berkomunikasi menggunakan nama service internal Docker.

Contoh hostname internal:

| Service          | Hostname Internal |
| ---------------- | ----------------- |
| Auth Service     | `auth_service`    |
| Member Service   | `member_service`  |
| Field Service    | `field_service`   |
| Booking Service  | `booking_service` |
| Redis            | `redis`           |
| Auth Database    | `auth_db`         |
| Member Database  | `member_db`       |
| Field Database   | `field_db`        |
| Booking Database | `booking_db`      |

Contoh konfigurasi `.env` Booking Service:

```env
AUTH_SERVICE_URL=http://auth_service:8000
MEMBER_SERVICE_URL=http://member_service:8000
FIELD_SERVICE_URL=http://field_service:8000
```

Di dalam Docker, tidak menggunakan `localhost` untuk memanggil service lain. Alasannya, `localhost` di dalam container berarti container itu sendiri. Karena itu antar-service harus memakai nama service seperti `member_service`, `field_service`, dan `auth_service`.

---

## Dockerfile

Setiap service memiliki Dockerfile untuk membuat image Laravel.

Contoh Dockerfile:

```dockerfile
FROM php:8.3-cli

WORKDIR /var/www/html

RUN apt-get update && apt-get install -y \
    git \
    unzip \
    zip \
    curl \
    libzip-dev \
    libpng-dev \
    libonig-dev \
    libxml2-dev \
    && docker-php-ext-install pdo pdo_mysql mbstring zip exif pcntl bcmath gd

COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

COPY . .

RUN composer install

RUN chmod -R 775 storage bootstrap/cache || true

EXPOSE 8000

CMD php artisan serve --host=0.0.0.0 --port=8000
```

Penjelasan:

| Baris                    | Fungsi                                 |
| ------------------------ | -------------------------------------- |
| `FROM php:8.3-cli`       | Menggunakan PHP 8.3 sebagai base image |
| `WORKDIR /var/www/html`  | Menentukan folder kerja di container   |
| `apt-get install`        | Menginstall dependency Linux           |
| `docker-php-ext-install` | Menginstall extension PHP              |
| `COPY --from=composer`   | Menyalin Composer ke container         |
| `COPY . .`               | Menyalin source code Laravel           |
| `RUN composer install`   | Menginstall dependency Laravel         |
| `chmod -R 775`           | Mengatur permission storage dan cache  |
| `EXPOSE 8000`            | Menandai port internal container       |
| `CMD php artisan serve`  | Menjalankan Laravel server             |

Fungsi utama Dockerfile adalah membuat environment Laravel yang konsisten. Dengan Dockerfile, project tidak bergantung pada versi PHP yang terinstall di laptop masing-masing anggota.

---

## Docker Compose

File `docker-compose.yml` digunakan untuk menjalankan semua container dalam satu perintah.

Service yang dijalankan:

```text
auth_service
member_service
field_service
booking_service
booking_queue_worker
auth_db
member_db
field_db
booking_db
redis
phpmyadmin
```

Fungsi utama `docker-compose.yml`:

* Menentukan service apa saja yang dijalankan.
* Menentukan Dockerfile atau image yang digunakan.
* Menentukan nama container.
* Menentukan port setiap service.
* Menentukan volume database.
* Menentukan dependency antar-container.
* Menentukan network agar container bisa saling berkomunikasi.
* Menjalankan Redis dan queue worker.

Contoh bagian Booking Service:

```yaml
booking_service:
  build:
    context: ./iae_booking_service
  container_name: iae_booking_service_app
  restart: always
  ports:
    - "8004:8000"
  volumes:
    - ./iae_booking_service:/var/www/html
  depends_on:
    - booking_db
    - redis
    - auth_service
    - member_service
    - field_service
  networks:
    - iae_network
```

Contoh bagian queue worker:

```yaml
booking_queue_worker:
  build:
    context: ./iae_booking_service
  container_name: iae_booking_queue_worker
  restart: always
  volumes:
    - ./iae_booking_service:/var/www/html
  depends_on:
    - booking_service
    - booking_db
    - redis
  command: php artisan queue:work redis --tries=3 --timeout=90
  networks:
    - iae_network
```

---

## Session dan Token

Token JWT dibuat oleh Auth Service saat user berhasil login.

Token kemudian disimpan di session Laravel pada Booking Service.

File:

```text
iae_booking_service/app/Http/Controllers/Web/AuthPageController.php
```

Code penyimpanan token:

```php
session([
    'token' => $accessToken,
    'admin' => $response->json('admin'),
]);
```

Token digunakan oleh controller lain untuk request ke service lain:

```php
Http::withToken(session('token'))
    ->get(env('MEMBER_SERVICE_URL') . '/api/members');
```

Jika `SESSION_DRIVER=database`, session disimpan di tabel:

```text
iae_booking_service.sessions
```

Browser hanya menyimpan cookie session seperti:

```text
laravel_session
```

Isi token tidak disimpan langsung di browser, tetapi disimpan di server-side session Laravel.

---

## Middleware Validasi Token

Member Service, Field Service, dan Booking Service memiliki middleware untuk memvalidasi token ke Auth Service.

Contoh middleware:

```php
class CheckAuthService
{
    public function handle(Request $request, Closure $next)
    {
        $token = $request->bearerToken();

        if (!$token) {
            return response()->json([
                'success' => false,
                'message' => 'Token tidak ditemukan',
            ], 401);
        }

        try {
            $authServiceUrl = rtrim(env('AUTH_SERVICE_URL'), '/');

            $response = Http::timeout(5)
                ->connectTimeout(3)
                ->withToken($token)
                ->post($authServiceUrl . '/api/validate-token');

            if ($response->status() === 401 || $response->status() === 403) {
                return response()->json([
                    'success' => false,
                    'message' => 'Token tidak valid atau sudah expired',
                ], 401);
            }

            if (!$response->successful()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Gagal memvalidasi token ke Auth Service',
                    'status' => $response->status(),
                ], 503);
            }

            if ($response->json('valid') !== true) {
                return response()->json([
                    'success' => false,
                    'message' => 'Token tidak valid',
                ], 401);
            }

            return $next($request);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Auth Service tidak dapat dihubungi',
                'error' => $e->getMessage(),
            ], 503);
        }
    }
}
```

Middleware ini memastikan endpoint yang membutuhkan token hanya dapat diakses jika token valid.

---

## Migration dan Seeder

Project menggunakan migration untuk membuat struktur tabel dan seeder untuk mengisi data awal.

Auth Service hanya menjalankan migration karena tidak memiliki seeder:

```powershell
docker exec iae_auth_service_app php artisan migrate:fresh --force
```

Member Service menjalankan migration dan seeder:

```powershell
docker exec iae_member_service_app php artisan migrate:fresh --seed --force
```

Field Service menjalankan migration dan seeder:

```powershell
docker exec iae_field_service_app php artisan migrate:fresh --seed --force
```

Booking Service menjalankan migration dan seeder:

```powershell
docker exec iae_booking_service_app php artisan migrate:fresh --seed --force
```

Catatan:

```text
migrate:fresh akan menghapus semua tabel lama.
--seed akan mengisi ulang data awal dari seeder.
```

---

## Cara Menjalankan

Pastikan Docker Desktop sudah terinstall dan berjalan.

Masuk ke folder utama:

```powershell
cd retobluto_microservices
```

Jalankan semua service:

```powershell
.\start-all.bat
```

Atau secara manual:

```powershell
docker compose up -d --build
```

Cek container:

```powershell
docker ps
```

Container yang harus berjalan:

```text
iae_auth_service_app
iae_member_service_app
iae_field_service_app
iae_booking_service_app
iae_booking_queue_worker
iae_redis
iae_phpmyadmin
iae_auth_service_db
iae_member_service_db
iae_field_service_db
iae_booking_service_db
```

---

## Isi start-all.bat

File `start-all.bat` digunakan untuk menjalankan semua service dan melakukan reset database.

Contoh isi:

```bat
@echo off
echo ==========================================
echo   STARTING RETOBLUTO MICROSERVICES
echo ==========================================
echo.

echo [1/7] Starting Docker containers...
docker compose up -d --build

echo.
echo [2/7] Waiting for containers to initialize...
timeout /t 15 /nobreak > nul

echo.
echo [3/7] Clearing Laravel config cache...

docker exec iae_auth_service_app php artisan config:clear
docker exec iae_member_service_app php artisan config:clear
docker exec iae_field_service_app php artisan config:clear
docker exec iae_booking_service_app php artisan config:clear

echo.
echo [4/7] Clearing Laravel application cache...

docker exec iae_auth_service_app php artisan cache:clear
docker exec iae_member_service_app php artisan cache:clear
docker exec iae_field_service_app php artisan cache:clear
docker exec iae_booking_service_app php artisan cache:clear

echo.
echo [5/7] Resetting databases and running migrations...

echo Resetting Auth Service database WITHOUT seeder...
docker exec iae_auth_service_app php artisan migrate:fresh --force

echo Resetting Member Service database WITH seeder...
docker exec iae_member_service_app php artisan migrate:fresh --seed --force

echo Resetting Field Service database WITH seeder...
docker exec iae_field_service_app php artisan migrate:fresh --seed --force

echo Resetting Booking Service database WITH seeder...
docker exec iae_booking_service_app php artisan migrate:fresh --seed --force

echo.
echo [6/7] Restarting Booking Queue Worker...

docker start iae_booking_queue_worker > nul 2>&1
docker restart iae_booking_queue_worker > nul 2>&1

echo.
echo [7/7] Showing container status...

docker ps

echo.
echo ==========================================
echo   RETOBLUTO MICROSERVICES STARTED
echo ==========================================
echo.
echo Auth Service      : http://localhost:8001
echo Member Service    : http://localhost:8002
echo Field Service     : http://localhost:8003
echo Booking Service   : http://localhost:8004
echo phpMyAdmin        : http://localhost:8080
echo Redis             : localhost:6379
echo Queue Worker      : iae_booking_queue_worker
echo.
pause
```

---

## Cara Menghentikan

Untuk menghentikan semua service:

```powershell
.\remove-all.bat
```

Atau secara manual:

```powershell
docker compose down
```

Command tersebut tidak menghapus volume database.

Jika ingin menghapus semua data database:

```powershell
docker compose down -v
```

---

## Isi remove-all.bat

File `remove-all.bat` digunakan untuk menghentikan semua container.

Contoh isi:

```bat
@echo off
echo ==========================================
echo   STOPPING RETOBLUTO MICROSERVICES
echo ==========================================
echo.

echo [1/2] Stopping and removing containers...
docker compose down

echo.
echo [2/2] Checking remaining containers...
docker ps

echo.
echo ==========================================
echo   RETOBLUTO MICROSERVICES STOPPED
echo ==========================================
echo.
echo Database volumes are NOT deleted.
echo Data inside MySQL volume is still stored,
echo but it will be reset again when start-all.bat runs
echo because start-all.bat uses migrate:fresh.
echo.
echo If you want to delete database volumes completely,
echo run manually:
echo docker compose down -v
echo.
pause
```

---

## Akses Service

| Service         | URL                     |
| --------------- | ----------------------- |
| Auth Service    | `http://localhost:8001` |
| Member Service  | `http://localhost:8002` |
| Field Service   | `http://localhost:8003` |
| Booking Service | `http://localhost:8004` |
| phpMyAdmin      | `http://localhost:8080` |

---

## Akses phpMyAdmin

Buka:

```text
http://localhost:8080
```

Login menggunakan salah satu server berikut.

### Auth Database

```text
Server   : auth_db
Username : root
Password : root
Database : iae_auth_service
```

### Member Database

```text
Server   : member_db
Username : root
Password : root
Database : iae_member_service
```

### Field Database

```text
Server   : field_db
Username : root
Password : root
Database : iae_field_service
```

### Booking Database

```text
Server   : booking_db
Username : root
Password : root
Database : iae_booking_service
```

---

## Cara Testing Asynchronous Queue

### 1. Pastikan Worker Berjalan

Cek container:

```powershell
docker ps
```

Pastikan ada container:

```text
iae_booking_queue_worker
```

### 2. Buka Log Worker

Gunakan:

```powershell
docker logs -f iae_booking_queue_worker
```

Atau melalui Docker Desktop:

```text
Docker Desktop
→ Containers
→ iae_booking_queue_worker
→ Logs
```

### 3. Buat Booking Baru dari UI

Buka:

```text
http://localhost:8004
```

Login, lalu buat booking baru.

Contoh data:

```text
Member      : pilih member
Lapangan    : pilih lapangan
Tanggal     : 2026-05-15
Jam mulai   : 00:00
Jam selesai : 01:00
```

### 4. Cek Log Async

Jika berhasil, akan muncul log seperti:

```text
App\Jobs\ProcessBookingCreated ........ RUNNING
local.INFO: ASYNC BOOKING CREATED: Booking berhasil diproses oleh Redis Queue. Booking ID: 13
App\Jobs\ProcessBookingCreated ........ DONE
```

Log tersebut membuktikan bahwa Laravel Queue dan Redis berjalan dengan benar.

---

## Contoh Body Raw Postman Booking

Endpoint:

```text
POST http://localhost:8004/api/bookings
```

Headers:

```text
Accept: application/json
Content-Type: application/json
Authorization: Bearer TOKEN_KAMU
```

Body 1:

```json
{
  "member_id": 1,
  "field_id": 1,
  "booking_date": "2026-05-15",
  "start_time": "00:00",
  "end_time": "01:00"
}
```

Body 2:

```json
{
  "member_id": 1,
  "field_id": 1,
  "booking_date": "2026-05-15",
  "start_time": "02:00",
  "end_time": "03:00"
}
```

Body 3:

```json
{
  "member_id": 1,
  "field_id": 1,
  "booking_date": "2026-05-15",
  "start_time": "04:00",
  "end_time": "05:00"
}
```

---

## Perbedaan Sinkron dan Asinkron pada Project Ini

### Sinkron

Proses yang harus langsung selesai sebelum response diberikan ke user:

```text
Validasi input
Cek data member
Cek data lapangan
Cek jadwal bentrok
Simpan booking
Tampilkan pesan booking berhasil
```

Bagian ini tetap sinkron karena user membutuhkan kepastian apakah booking berhasil atau gagal.

### Asinkron

Proses yang tidak wajib selesai saat request utama berjalan:

```text
Mencatat event booking
Mengirim notifikasi
Generate invoice
Sinkronisasi data tambahan
Audit log
```

Pada project ini, proses async didemokan melalui job:

```text
ProcessBookingCreated
```

Job tersebut diproses oleh:

```text
iae_booking_queue_worker
```

---

## Troubleshooting

### Docker Tidak Dikenali

Jika muncul:

```text
docker is not recognized
```

Pastikan Docker Desktop sudah terinstall dan berjalan.

Cek:

```powershell
docker --version
docker compose version
```

---

### Container Tidak Berjalan

Cek semua container:

```powershell
docker ps -a
```

Cek log container:

```powershell
docker logs nama_container
```

Contoh:

```powershell
docker logs iae_booking_service_app
```

---

### Database Tidak Tersambung

Pastikan `.env` menggunakan host database Docker.

Contoh Booking Service:

```env
DB_CONNECTION=mysql
DB_HOST=booking_db
DB_PORT=3306
DB_DATABASE=iae_booking_service
DB_USERNAME=root
DB_PASSWORD=root
```

Jangan gunakan:

```env
DB_HOST=127.0.0.1
```

di dalam container.

---

### Service Lain Tidak Bisa Diakses

Pastikan URL antar-service memakai nama service Docker.

Contoh:

```env
AUTH_SERVICE_URL=http://auth_service:8000
MEMBER_SERVICE_URL=http://member_service:8000
FIELD_SERVICE_URL=http://field_service:8000
```

Jangan gunakan:

```env
AUTH_SERVICE_URL=http://localhost:8000
```

karena `localhost` di dalam container berarti container itu sendiri.

---

### Queue Worker Tidak Memproses Job

Cek apakah worker berjalan:

```powershell
docker ps
```

Pastikan ada:

```text
iae_booking_queue_worker
```

Cek log worker:

```powershell
docker logs iae_booking_queue_worker
```

Restart worker:

```powershell
docker restart iae_booking_queue_worker
```

---

### Redis Error

Pastikan `.env` Booking Service:

```env
QUEUE_CONNECTION=redis
REDIS_CLIENT=predis
REDIS_HOST=redis
REDIS_PASSWORD=null
REDIS_PORT=6379
```

Pastikan Predis sudah terinstall:

```powershell
docker exec -it iae_booking_service_app composer require predis/predis
```

---

### Token Tidak Valid atau Expired

Jika token expired atau invalid, sistem akan menghapus session dan redirect ke login.

Cek konfigurasi JWT TTL di Auth Service:

```env
JWT_TTL=1440
```

Jika ingin test token cepat expired:

```env
JWT_TTL=1
```

Setelah mengubah `.env`, jalankan:

```powershell
docker exec -it iae_auth_service_app php artisan config:clear
docker restart iae_auth_service_app
```

Lalu login ulang.

---

### cURL Error 28 Timeout

Jika muncul error:

```text
cURL error 28: Operation timed out
```

Artinya service tujuan terlalu lama merespons.

Solusi:

```text
1. Restart service yang lambat.
2. Cek log service tujuan.
3. Pastikan AUTH_SERVICE_URL, MEMBER_SERVICE_URL, dan FIELD_SERVICE_URL benar.
4. Hindari spam request saat demo.
5. Naikkan timeout request jika diperlukan.
```

Restart service:

```powershell
docker restart iae_auth_service_app
docker restart iae_member_service_app
docker restart iae_field_service_app
docker restart iae_booking_service_app
docker restart iae_booking_queue_worker
```

---

## Kesimpulan

Project Retobluto menggunakan arsitektur microservices dengan 4 service utama:

```text
Auth Service
Member Service
Field Service
Booking Service
```

Setiap service memiliki tanggung jawab sendiri, berjalan di container Docker yang berbeda, dan memiliki database masing-masing.

Project ini juga menggunakan Docker Compose untuk menjalankan seluruh service, database, Redis, phpMyAdmin, dan queue worker dalam satu perintah.

Komunikasi antar-service dilakukan secara sinkron menggunakan HTTP API. Contohnya, Booking Service mengambil data member dari Member Service dan data lapangan dari Field Service.

Komunikasi asinkron diterapkan menggunakan Laravel Queue dan Redis. Ketika booking berhasil dibuat, Booking Service mengirim job `ProcessBookingCreated` ke Redis Queue. Job tersebut kemudian diproses oleh `iae_booking_queue_worker` secara background.

Dengan implementasi ini, project Retobluto telah menerapkan:

```text
Microservices
Docker
Docker Compose
Database per service
HTTP API antar-service
Laravel Queue
Redis Queue
Asynchronous processing
```

Project ini tidak menggunakan RabbitMQ, tetapi menggunakan Redis sebagai queue backend karena lebih sederhana dan sudah terintegrasi dengan Laravel Queue.
