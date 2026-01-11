# 📊 Flow Admin vs User - Laundry Ukhuwah

Dokumentasi lengkap tentang alur dan fitur yang dapat diakses oleh Admin/Staff dan User biasa.

---

## 🔐 Role & Access Control

### Role yang Tersedia:
1. **Admin** - Akses penuh ke semua fitur
2. **Staff** - Akses sama dengan Admin (untuk operasional)
3. **User** - Akses terbatas untuk fitur pelanggan

---

## 👨‍💼 ADMIN / STAFF - Flow & Fitur

### 1️⃣ Login
- Login menggunakan email & password atau Google OAuth
- Setelah login, diarahkan ke `/admin/dashboard`

### 2️⃣ Dashboard Admin (`/admin/dashboard`)
**Fitur:**
- Statistik ringkasan:
  - Total Order
  - Total Pendapatan
  - Order Aktif
  - Order Selesai
- Grafik pendapatan (jika ada)
- Quick actions ke halaman order dan invoice

### 3️⃣ Kelola Order (`/admin/orders`)

#### **Lihat Daftar Order** (`/admin/orders`)
- Tabel semua order dengan informasi:
  - Nama Pelanggan / Wali Santri
  - Layanan (Cuci Kiloan, Express, dll)
  - Berat (kg) & Jumlah Pakaian
  - Total Harga
  - Status (pending, processing, completed)
  - Nomor WhatsApp
  - Catatan
- Filter berdasarkan status
- Search berdasarkan nama pelanggan
- Pagination

#### **Buat Order Baru** (`/admin/orders/create`)
**Form Input:**
- ✅ Nama Wali Santri (required)
- ✅ No WhatsApp Wali Santri (format: 85328901924 tanpa +62 atau 0)
- ✅ Layanan (dropdown: Cuci Kiloan, Cuci Setrika, Express, dll)
- ✅ Berat (kg) - required
- ✅ Jumlah Pakaian (pcs) - optional
- ✅ Total Harga (auto calculate atau manual)
- ✅ Catatan Khusus - optional

**Aksi Setelah Buat:**
- Order tersimpan
- Invoice otomatis dibuat (format: INV-YYYYMMDD-####)
- *(Opsional)* Kirim notifikasi WhatsApp otomatis ke wali santri

#### **Edit Order** (`/admin/orders/{id}/edit`)
- Update semua field order
- Update status order
- Simpan perubahan

#### **Hapus Order** (`/admin/orders/{id}`)
- Konfirmasi hapus
- Data order dihapus permanent

#### **Kirim Notifikasi WhatsApp**
**2 Jenis Notifikasi:**

1. **Notifikasi Selesai** (`/admin/orders/{id}/notify-done`)
   - Kirim pesan WhatsApp: "Cucian Anda sudah selesai!"
   - Berisi detail order & invoice
   - Format nomor: 85328901924 (tanpa +62/0)

2. **Notifikasi Estimasi Pickup** (`/admin/orders/{id}/notify-pickup`)
   - Kirim pesan WhatsApp: "Estimasi pickup cucian Anda"
   - Berisi waktu & lokasi pickup
   - Format nomor: 85328901924 (tanpa +62/0)

### 4️⃣ Kelola Invoice (`/admin/invoices`)

#### **Lihat Daftar Invoice** (`/admin/invoices`)
- Tabel semua invoice dengan info:
  - Nomor Invoice (INV-YYYYMMDD-####)
  - Order terkait
  - Tanggal invoice
  - Total
  - Status (paid/unpaid)
- Export invoice ke PDF
- Print invoice

#### **Detail Invoice** (`/admin/invoices/{id}`)
- Tampilan invoice lengkap
- Informasi:
  - Nomor invoice
  - Tanggal
  - Nama pelanggan
  - Detail order (layanan, berat, jumlah)
  - Total harga
  - Catatan
- Download PDF
- Print
- Kirim via WhatsApp

### 5️⃣ Navbar Admin
**Menu yang Terlihat:**
- 🏠 Beranda (ke halaman landing)
- 📊 Dashboard Admin
- 📦 Data Order
- 🧾 Invoice
- 👤 Profil (dropdown)
- 🚪 Logout (dropdown)

### 6️⃣ Fitur Lainnya
- Edit profil admin (`/profile/edit`)
- Logout

---

## 👤 USER (Pelanggan) - Flow & Fitur

### 1️⃣ Halaman Landing (`/`)
**Pengunjung belum login dapat:**
- Lihat informasi laundry (hero section)
- Lihat layanan & harga
- Lihat profil usaha
- **Hubungi via WhatsApp: +62 853-2890-1924** (tombol CTA)
- Login / Register

**Jika sudah login:**
- Tombol "Ke Dashboard" (bukan hubungi WhatsApp)

### 2️⃣ Registrasi (`/register`)
**2 Cara:**
1. **Email & Password** - Form registrasi manual
2. **Google OAuth** - Login dengan akun Google

**Data yang Disimpan:**
- Nama
- Email
- Password (jika manual)
- Role: otomatis "user"
- Wallet: otomatis dibuat dengan balance Rp 0

### 3️⃣ Login (`/login`)
- Login dengan email & password atau Google
- Setelah login, diarahkan ke `/dashboard`

### 4️⃣ Dashboard User (`/dashboard`)
**Fitur:**
- 💰 **Card Saldo Wallet** - Menampilkan saldo terkini
- 📊 **Card Total Transaksi** - Jumlah transaksi yang pernah dilakukan
- 📜 **Transaksi Terbaru** - List 5 transaksi terakhir dengan:
  - Tipe (Masuk/Keluar)
  - Tanggal & waktu
  - Jumlah (Rp)
  - Deskripsi
- 🎯 **Menu Cepat:**
  - Kelola Wallet
  - Riwayat Transaksi
  - Edit Profil
- 🎉 **Promo Card** - Info promo terbaru
- ⏰ **Jam Operasional**

### 5️⃣ Kelola Wallet (`/wallet`)
**Fitur:**
- Lihat saldo wallet terkini
- Top up saldo (jika ada fitur payment gateway)
- Riwayat mutasi wallet

**Penjelasan:**
- Wallet digunakan untuk pembayaran order laundry
- Saldo dapat ditambah melalui top-up
- Saldo dapat ditransfer ke user lain

### 6️⃣ Riwayat Transaksi (`/transactions`)
**Fitur:**
- Lihat semua transaksi wallet:
  - **Credit** (Masuk): Top-up, terima transfer
  - **Debit** (Keluar): Pembayaran order, kirim transfer
- Detail setiap transaksi:
  - Waktu
  - Tipe (Masuk/Keluar)
  - Jumlah
  - Status (pending, success, failed)
  - Catatan
- Pagination
- Filter berdasarkan tipe atau tanggal

### 7️⃣ Buat Transaksi (`/transactions/create`)
**2 Jenis Transaksi:**

#### **A. Pembayaran (Payment)**
- Bayar invoice/order laundry
- Saldo wallet dikurangi
- Status order berubah ke "paid"

#### **B. Transfer ke Pengguna Lain**
**Cara Transfer:**
- Pilih "Transfer"
- Input **email penerima**
- Input jumlah transfer
- Tambah catatan (opsional)
- Saldo pengirim dikurangi
- Saldo penerima bertambah

**Validasi:**
- Email penerima harus terdaftar
- Saldo pengirim harus cukup
- Minimum transfer: Rp 1.000

### 8️⃣ Edit Profil (`/profile/edit`)
**Fitur:**
- Update nama
- Update email
- Ganti password
- Update foto profil (jika ada)

### 9️⃣ Navbar User
**Menu yang Terlihat:**
- 🏠 Beranda (ke halaman landing)
- 📊 Dashboard
- 💰 Wallet
- 📜 Transaksi
- 👤 Profil (dropdown)
- 🚪 Logout (dropdown)

---

## 🌐 GUEST (Belum Login) - Flow & Fitur

### Halaman yang Dapat Diakses:
1. **Beranda** (`/`) - Landing page dengan info laundry
2. **Profil Usaha** (`/profil`) - Visi, misi, kontak
3. **Layanan** (`/layanan`) - Daftar layanan laundry
4. **Harga** (`/harga`) - Daftar harga per layanan
5. **Login** (`/login`)
6. **Register** (`/register`)

### Navbar Guest
**Menu yang Terlihat:**
- 🏠 Beranda
- 📖 Profil Usaha
- 🧺 Layanan
- 💵 Harga
- 🔑 Login
- ✍️ Register

### Tombol Utama:
- **Hubungi via WhatsApp: +62 853-2890-1924** (di berbagai section)

---

## 🔄 Role-Based Redirect

### Setelah Login:
```php
if (user->role == 'admin' || user->role == 'staff') {
    redirect('/admin/dashboard');
} else {
    redirect('/dashboard');
}
```

### URL Structure:
- **Public**: `/`, `/profil`, `/layanan`, `/harga`
- **User**: `/dashboard`, `/wallet`, `/transactions`, `/profile/edit`
- **Admin**: `/admin/dashboard`, `/admin/orders`, `/admin/invoices`

---

## 📞 Kontak WhatsApp

### Nomor: **+62 853-2890-1924**

**Lokasi di Website:**
1. Halaman Landing - Hero section (tombol utama)
2. Halaman Landing - Services section (CTA card)
3. Halaman Landing - CTA section
4. Halaman Landing - Contact section
5. Halaman Profil Usaha - Contact card

**Format Link:**
```html
<a href="https://wa.me/6285328901924" target="_blank">
    Chat WhatsApp
</a>
```

**Format Nomor untuk Notifikasi Order:**
- Input di form: `85328901924` (tanpa +62 atau 0)
- Sistem akan menambahkan prefix `62` otomatis

---

## 🎯 Use Case Examples

### Use Case 1: Admin Buat Order Baru
1. Admin login → `/admin/dashboard`
2. Klik "Data Order" → `/admin/orders`
3. Klik "Tambah Order" → `/admin/orders/create`
4. Isi form:
   - Nama: "Budi Santoso"
   - WhatsApp: "85328901924"
   - Layanan: "Cuci Kiloan"
   - Berat: 3 kg
   - Jumlah: 10 pcs
   - Harga: Rp 24.000
   - Catatan: "Jangan pakai pewangi"
5. Klik "Simpan"
6. Order tersimpan, invoice dibuat: INV-20260111-0001
7. Klik "Kirim Notif Selesai" → WhatsApp terkirim ke +62 853-2890-1924

### Use Case 2: User Transfer Saldo
1. User login → `/dashboard`
2. Klik "Riwayat Transaksi" → `/transactions`
3. Klik "Buat Transaksi" → `/transactions/create`
4. Pilih "Transfer ke Pengguna Lain"
5. Input email penerima: "friend@example.com"
6. Input jumlah: Rp 50.000
7. Catatan: "Buat bayar makan"
8. Klik "Proses Transaksi"
9. Saldo user berkurang Rp 50.000
10. Saldo friend@example.com bertambah Rp 50.000

### Use Case 3: Guest Lihat Layanan & Hubungi
1. Buka website → `/`
2. Klik "Profil Usaha" → `/profil`
3. Lihat visi, misi, kontak
4. Klik tombol "Hubungi via WhatsApp"
5. Otomatis buka WhatsApp chat dengan +62 853-2890-1924

---

## 🛡️ Security & Access Control

### Middleware Protection:
```php
// User routes
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', ...);
    Route::get('/wallet', ...);
    Route::get('/transactions', ...);
});

// Admin routes
Route::middleware(['auth', 'admin'])->prefix('admin')->group(function () {
    Route::get('/dashboard', ...);
    Route::resource('orders', OrderController::class);
    Route::resource('invoices', InvoiceController::class);
});
```

### Access Rules:
- ✅ Admin/Staff dapat akses semua route `/admin/*`
- ✅ User hanya dapat akses route `/dashboard`, `/wallet`, `/transactions`
- ✅ Guest hanya dapat akses public pages
- ❌ User tidak bisa akses `/admin/*` (akan redirect atau 403)
- ❌ Admin tidak perlu akses `/wallet` atau `/transactions` (fokus ke order management)

---

## 💡 Tips Penggunaan

### Untuk Admin:
- Gunakan WhatsApp notification untuk update status ke pelanggan
- Pastikan nomor WhatsApp diisi dengan format benar (tanpa +62 atau 0)
- Invoice otomatis dibuat saat order disimpan
- Bisa edit atau hapus order kapan saja

### Untuk User:
- Top-up wallet sebelum transaksi
- Cek saldo wallet di dashboard
- Transfer ke user lain dengan email mereka
- Lihat riwayat transaksi lengkap di menu Transaksi

### Untuk Guest:
- Hubungi via WhatsApp untuk informasi lebih lanjut
- Daftar/login untuk menggunakan fitur wallet & transaksi
- Lihat harga & layanan di halaman publik

---

**Dibuat pada:** 11 Januari 2026
**Versi:** 1.0
**Kontak:** +62 853-2890-1924
