# Implementasi Fitur Laundry - Staff, Billing & WhatsApp

## Fitur yang Ditambahkan

### 1. Sistem Staff Management
- Role-based authentication (admin, staff, user)
- Staff dapat ditugaskan ke pesanan
- Field tambahan untuk user: `whatsapp`, `google_id`, `role`

### 2. Detail Pesanan Laundry yang Lengkap
Field tambahan pada tabel `orders`:
- `jumlah_pakaian` - Jumlah pakaian yang dicuci
- `whatsapp` - Nomor WhatsApp pelanggan
- `catatan` - Catatan tambahan untuk pesanan
- `staff_id` - Staff yang menangani pesanan
- `invoice_number` - Nomor invoice terkait

### 3. Sistem Billing/Invoice
Tabel `invoices` dengan field:
- `invoice_number` - Nomor invoice otomatis (format: INV-YYYYMMDD-0001)
- `order_id` - Relasi ke pesanan
- `customer_id` - Relasi ke customer
- `customer_name` - Nama customer
- `customer_whatsapp` - Nomor WhatsApp untuk notifikasi
- `subtotal` - Subtotal harga
- `discount` - Diskon
- `tax` - Pajak
- `total` - Total akhir
- `status` - Status invoice (pending, paid, cancelled)
- `whatsapp_sent` - Status pengiriman WhatsApp
- `whatsapp_sent_at` - Waktu pengiriman WhatsApp

### 4. Integrasi WhatsApp
Service WhatsApp yang support multiple provider:
- **Web** (default) - Menggunakan wa.me links
- **Fonnte** - API Fonnte untuk pengiriman otomatis
- **Wablas** - API Wablas untuk pengiriman otomatis

Fitur:
- Kirim invoice otomatis ke WhatsApp
- Notifikasi status pesanan
- Format pesan profesional dengan detail lengkap

### 5. Login dengan Google
- OAuth 2.0 integration menggunakan Laravel Socialite
- Auto-register user baru via Google
- Link akun existing dengan Google ID

## Cara Setup

### 1. Install Dependencies
```bash
composer install
npm install
```

### 2. Konfigurasi Environment
Copy `.env.example` ke `.env` dan isi:

```env
# Database
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=laundry_db
DB_USERNAME=root
DB_PASSWORD=

# Google OAuth
GOOGLE_CLIENT_ID=your-google-client-id
GOOGLE_CLIENT_SECRET=your-google-client-secret
GOOGLE_REDIRECT_URL=http://localhost:8000/auth/google/callback

# WhatsApp Integration
WHATSAPP_PROVIDER=web
WHATSAPP_API_KEY=your-api-key
WHATSAPP_FROM_NUMBER=
```

### 3. Generate Application Key
```bash
php artisan key:generate
```

### 4. Jalankan Migrasi
```bash
php artisan migrate
```

### 5. Jalankan Aplikasi
```bash
php artisan serve
```

## Google OAuth Setup

1. Buka [Google Cloud Console](https://console.cloud.google.com/)
2. Buat project baru atau pilih project yang ada
3. Aktifkan Google+ API
4. Buat OAuth 2.0 credentials:
   - Application type: Web application
   - Authorized redirect URIs: `http://localhost:8000/auth/google/callback`
5. Copy Client ID dan Client Secret ke `.env`

## WhatsApp Integration Setup

### Option 1: Web (Default)
Tidak perlu setup tambahan. Sistem akan generate link wa.me yang bisa dibuka manual.

### Option 2: Fonnte
1. Daftar di [fonnte.com](https://fonnte.com)
2. Dapatkan API key
3. Set di `.env`:
```env
WHATSAPP_PROVIDER=fonnte
WHATSAPP_API_KEY=your-fonnte-api-key
```

### Option 3: Wablas
1. Daftar di [wablas.com](https://wablas.com)
2. Dapatkan API key
3. Set di `.env`:
```env
WHATSAPP_PROVIDER=wablas
WHATSAPP_API_KEY=your-wablas-api-key
```

## Struktur Database

### Tabel Baru/Diupdate:

**orders** (updated):
```
- invoice_number (nullable)
- staff_id (foreign key to users)
- whatsapp (nullable)
- jumlah_pakaian (nullable)
- catatan (nullable)
```

**users** (updated):
```
- whatsapp (nullable)
- google_id (nullable, unique)
- role (default: 'user')
```

**invoices** (new):
```
- id
- invoice_number (unique)
- order_id (foreign key)
- customer_id (nullable, foreign key)
- customer_name
- customer_whatsapp
- subtotal
- discount
- tax
- total
- status (enum: pending, paid, cancelled)
- paid_at (nullable)
- notes (nullable)
- whatsapp_sent (boolean)
- whatsapp_sent_at (nullable)
- timestamps
```

## Routes Baru

### Google OAuth
- `GET /auth/google` - Redirect ke Google login
- `GET /auth/google/callback` - Callback dari Google

### Invoice Management
- `GET /invoices` - List semua invoice
- `GET /invoices/create` - Form create invoice
- `POST /invoices` - Store invoice baru
- `GET /invoices/{id}` - Detail invoice
- `GET /invoices/{id}/edit` - Form edit invoice
- `PUT /invoices/{id}` - Update invoice
- `DELETE /invoices/{id}` - Hapus invoice
- `POST /invoices/{id}/send-whatsapp` - Kirim invoice via WhatsApp
- `GET /invoices/{id}/pdf` - Download invoice PDF

## Models & Controllers

### Models:
- `User` - Updated dengan relasi orders dan helper methods
- `Order` - Updated dengan relasi staff dan invoice
- `Invoice` - Baru, untuk sistem billing
- `Customer` - Existing

### Controllers:
- `InvoiceController` - CRUD invoice + WhatsApp integration
- `Auth\GoogleController` - Google OAuth handler

### Services:
- `WhatsAppService` - Service untuk kirim notifikasi WhatsApp

## Cara Penggunaan

### 1. Login dengan Google
Klik tombol "Login with Google" di halaman login.

### 2. Membuat Pesanan dengan Detail Lengkap
Saat membuat pesanan baru, isi:
- Nama pelanggan
- Nomor WhatsApp
- Layanan
- Berat (kg)
- Jumlah pakaian
- Staff yang menangani
- Catatan (opsional)

### 3. Generate Invoice
1. Dari halaman detail order, klik "Buat Invoice"
2. Sistem otomatis generate nomor invoice
3. Isi detail billing (subtotal, discount, tax)
4. Centang "Kirim via WhatsApp" untuk kirim otomatis
5. Save invoice

### 4. Kirim Notifikasi WhatsApp
- Dari halaman invoice, klik "Kirim WhatsApp"
- Pesan akan dikirim dengan format profesional berisi detail invoice

## Tips

1. **Staff Management**: Assign user sebagai staff dengan set `role='staff'` di database
2. **Invoice Number**: Otomatis generate dengan format `INV-YYYYMMDD-####`
3. **WhatsApp Format**: Nomor otomatis diformat ke format internasional (62xxx)
4. **Multi-provider**: Ganti provider WhatsApp kapan saja dengan ubah `WHATSAPP_PROVIDER` di `.env`

## Troubleshooting

### Migration Error
Jika ada error saat migrate, pastikan:
- Database sudah dibuat
- Konfigurasi DB di `.env` sudah benar
- Jalankan `php artisan config:clear` dan coba lagi

### WhatsApp Tidak Terkirim
- Pastikan nomor WhatsApp dalam format yang benar
- Check API key jika menggunakan Fonnte/Wablas
- Check log di `storage/logs/laravel.log`

### Google Login Error
- Pastikan redirect URL di Google Console sama dengan di `.env`
- Pastikan Google+ API sudah diaktifkan
- Check apakah Client ID dan Secret sudah benar

## Keamanan

1. Jangan commit file `.env` ke repository
2. Simpan API keys dengan aman
3. Gunakan HTTPS untuk production
4. Implementasikan rate limiting untuk API endpoints

## Next Steps (Opsional)

1. Buat views untuk invoice (index, create, edit, show)
2. Tambahkan PDF generation untuk invoice
3. Implementasi notification system
4. Tambahkan dashboard analytics
5. Export data ke Excel/CSV

---

Developed by Claude AI Assistant
