# 📚 PANDUAN LENGKAP STRUKTUR APLIKASI

## 🎯 STRUKTUR URL & AKSES

### 🌐 **HALAMAN PUBLIC (Tanpa Login)**

Halaman ini bisa diakses siapa saja tanpa perlu login:

```
http://localhost:8000/                  → Landing Page (Home)
http://localhost:8000/profil-usaha      → Profil Usaha Laundry
http://localhost:8000/layanan           → Daftar Layanan
http://localhost:8000/harga             → Daftar Harga
http://localhost:8000/tracking/{id}     → Track Order (Public)
```

---

### 👤 **HALAMAN USER (Login sebagai User Biasa)**

Setelah login sebagai user biasa, bisa akses:

```
http://localhost:8000/dashboard         → Dashboard User
http://localhost:8000/profile           → Edit Profile
http://localhost:8000/wallet            → Wallet/Saldo
http://localhost:8000/wallet/topup      → Top Up Saldo
http://localhost:8000/transactions      → Riwayat Transaksi
```

**Navbar User:**
- Beranda
- Dashboard
- Wallet
- Transactions
- Profile

**User TIDAK BISA akses:**
- ❌ `/admin/*` (semua halaman admin)
- ❌ `/admin/orders` (kelola order)
- ❌ `/admin/invoices` (kelola invoice)

---

### 👨‍💼 **HALAMAN ADMIN/STAFF (Login sebagai Admin atau Staff)**

Setelah login sebagai admin/staff, bisa akses:

```
http://localhost:8000/admin/dashboard        → Dashboard Admin
http://localhost:8000/admin/orders           → Data Order (List)
http://localhost:8000/admin/orders/create    → Tambah Order Baru
http://localhost:8000/admin/orders/{id}/edit → Edit Order
http://localhost:8000/admin/invoices         → Data Invoice
http://localhost:8000/admin/invoices/create  → Buat Invoice
http://localhost:8000/admin/transactions     → Kelola Transaksi
```

**Navbar Admin:**
- Beranda
- Dashboard Admin
- Data Order
- Invoice
- Transactions
- Profile

**Admin/Staff BISA akses semua halaman user juga** (wallet, profile, dll)

---

## 🔐 SISTEM LOGIN & REDIRECT

### **Alur Setelah Login:**

```
Login Sukses
   ↓
Cek Role User
   ↓
┌──────────────┬──────────────┐
│   Admin      │     User     │
│   Staff      │    Biasa     │
├──────────────┼──────────────┤
│ Redirect ke  │ Redirect ke  │
│ /admin/      │ /dashboard   │
│  dashboard   │              │
└──────────────┴──────────────┘
```

### **Login dengan Google OAuth:**

1. Klik tombol "Masuk dengan Google"
2. Pilih akun Google
3. Otomatis redirect sesuai role:
   - Admin/Staff → `/admin/dashboard`
   - User biasa → `/dashboard`

---

## 👥 PERBEDAAN ROLE

### **1. USER BIASA (role: `user`)**

**Bisa:**
- ✅ Lihat dashboard sendiri
- ✅ Edit profile
- ✅ Top up wallet
- ✅ Lihat riwayat transaksi sendiri
- ✅ Track order (jika dibuat fitur)

**Tidak Bisa:**
- ❌ Kelola order orang lain
- ❌ Buat order baru untuk orang lain
- ❌ Kirim invoice
- ❌ Approve/reject transaksi

### **2. STAFF (role: `staff`)**

**Bisa:**
- ✅ Semua yang bisa user
- ✅ **Kelola order** (CRUD)
- ✅ **Kirim nota WhatsApp**
- ✅ **Buat invoice**
- ✅ Lihat semua order

**Tidak Bisa:**
- ❌ Approve/reject transaksi (mungkin, tergantung settingan)

### **3. ADMIN (role: `admin`)**

**Bisa:**
- ✅ **SEMUA** yang bisa staff
- ✅ Approve/reject transaksi
- ✅ Kelola user
- ✅ Lihat semua data
- ✅ Full access

---

## 📱 FLOW KERJA APLIKASI

### **A. FLOW USER BIASA**

```
1. Register/Login
   ↓
2. Masuk ke Dashboard User
   ↓
3. Top Up Wallet (opsional)
   ↓
4. Lihat Riwayat Transaksi
   ↓
5. Track Order (jika punya)
```

### **B. FLOW ADMIN/STAFF (KELOLA ORDER)**

```
1. Login sebagai Admin/Staff
   ↓
2. Masuk ke Dashboard Admin
   ↓
3. Klik "Data Order" atau "Tambah Order"
   ↓
4. Isi Form Order:
   - Nama Wali Santri: [Nama]
   - No WhatsApp: [81234567890]
   - Layanan: [Cuci + Setrika]
   - Berat (kg): [2.5]
   - Jumlah Pakaian: [10 pcs]
   - Total Harga: [25000]
   - Catatan: [Opsional]
   ↓
5. Klik "Simpan Order"
   ↓
6. Order masuk ke database
   ↓
7. (Opsional) Kirim Nota WhatsApp:
   - Klik tombol "Kirim Notif Selesai"
   - Browser buka WhatsApp Web
   - Pesan sudah terformat otomatis
   - Klik "Send"
   ↓
8. Selesai! Nota terkirim ke wali santri
```

### **C. FLOW KIRIM INVOICE VIA WHATSAPP**

```
1. Admin buka halaman Orders
   ↓
2. Cari order yang sudah selesai
   ↓
3. Klik tombol hijau "Kirim Notif Selesai"
   ↓
4. Browser otomatis buka WhatsApp Web
   ↓
5. Pesan nota sudah terformat:
   ━━━━━━━━━━━━━━━━━━━━━━━━━━━
   *INVOICE LAUNDRY UKHUWAH*

   Invoice: INV-20260110-0001
   Tanggal: 10 Jan 2026

   *Detail Pelanggan:*
   Nama: Bapak Ahmad

   *Detail Order:*
   Layanan: Cuci + Setrika
   Berat: 2.5 kg
   Jumlah: 10 pcs

   *Rincian Biaya:*
   Subtotal: Rp 25.000
   Total: Rp 25.000

   Terima kasih! 🙏
   ━━━━━━━━━━━━━━━━━━━━━━━━━━━
   ↓
6. Tinggal klik tombol "Send"
   ↓
7. Nota terkirim ke WhatsApp wali santri!
```

---

## ⚙️ SETUP WHATSAPP

### **Q: Apakah WHATSAPP_API_KEY dan WHATSAPP_FROM_NUMBER harus diisi?**

**JAWABAN:**

Tergantung provider yang kamu pilih:

### **OPSI 1: WhatsApp Web (GRATIS) ⭐ RECOMMENDED**

```env
WHATSAPP_PROVIDER=web
WHATSAPP_API_KEY=              ← KOSONGKAN!
WHATSAPP_FROM_NUMBER=          ← KOSONGKAN!
```

**Cara Kerja:**
- Klik "Kirim Notif" → Browser buka WhatsApp Web
- Pesan sudah terformat otomatis
- Tinggal klik "Send"
- **100% GRATIS, TIDAK PERLU API!**

### **OPSI 2: Fonnte API (OTOMATIS PENUH - BERBAYAR)**

```env
WHATSAPP_PROVIDER=fonnte
WHATSAPP_API_KEY=your_token_here    ← ISI TOKEN FONNTE!
WHATSAPP_FROM_NUMBER=               ← KOSONGKAN (tidak perlu)
```

**Cara Kerja:**
- Klik "Kirim Notif" → Langsung terkirim otomatis
- Tidak perlu buka WhatsApp Web
- Full automation

**Harga:** Mulai ~Rp 50.000/bulan

### **OPSI 3: Wablas API (ALTERNATIF - BERBAYAR)**

```env
WHATSAPP_PROVIDER=wablas
WHATSAPP_API_KEY=your_token_here    ← ISI TOKEN WABLAS!
WHATSAPP_FROM_NUMBER=               ← KOSONGKAN (tidak perlu)
```

**Kesimpulan:**
- **Untuk pemula → Pakai `web` (gratis!)**
- **Untuk bisnis besar → Pakai `fonnte` atau `wablas` (otomatis penuh)**

---

## 🚨 TROUBLESHOOTING

### **1. Saya login tapi masuk ke halaman yang salah**

**Penyebab:** Redirect tidak sesuai role

**Solusi:**
1. Logout
2. Clear cache browser (Ctrl + Shift + Delete)
3. Login lagi
4. Admin/Staff → masuk ke `/admin/dashboard`
5. User biasa → masuk ke `/dashboard`

### **2. User bisa akses halaman admin**

**Penyebab:** Middleware tidak berfungsi

**Solusi:**
1. Cek file `app/Http/Kernel.php`
2. Pastikan middleware `admin` ada
3. Jalankan: `php artisan optimize:clear`

### **3. Halaman profil kosong**

**Penyebab:** Menggunakan Breeze default

**Solusi:**
- Buka `/profile`
- Halaman edit profile Breeze akan muncul
- Jika masih kosong, cek `ProfileController.php`

### **4. Nota WhatsApp tidak terkirim**

**Penyebab:** Nomor WA salah format

**Solusi:**
- Format yang benar: `85328901924`
- **JANGAN** pakai: `+62`, `0`, spasi, atau `-`

### **5. Tombol "Kirim Notif" tidak ada**

**Penyebab:** View belum di-update

**Solusi:**
1. Pastikan file `/resources/views/orders/index.blade.php` sudah ter-update
2. Refresh halaman dengan Ctrl + F5
3. Clear cache: `php artisan view:clear`

---

## 📊 DATABASE ROLE

Pastikan user di database punya role yang benar:

```sql
-- Cek role user
SELECT id, name, email, role FROM users;

-- Set user sebagai admin
UPDATE users SET role = 'admin' WHERE email = 'admin@example.com';

-- Set user sebagai staff
UPDATE users SET role = 'staff' WHERE email = 'staff@example.com';

-- Set user sebagai user biasa
UPDATE users SET role = 'user' WHERE email = 'user@example.com';
```

**Role yang valid:**
- `admin` → Full access
- `staff` → Kelola order & invoice
- `user` → User biasa

---

## 📞 KONTAK SUPPORT

Jika ada masalah:
1. Baca file `SETUP_WHATSAPP_INVOICE.md`
2. Baca file ini (`PANDUAN_STRUKTUR_APLIKASI.md`)
3. Cek log error: `storage/logs/laravel.log`
4. Clear cache: `php artisan optimize:clear`

---

## ✅ CHECKLIST SETUP APLIKASI

- [ ] Database sudah migrate
- [ ] User admin sudah dibuat (role: `admin`)
- [ ] `.env` sudah diisi (minimal `WHATSAPP_PROVIDER=web`)
- [ ] Test login sebagai admin → masuk ke `/admin/dashboard`
- [ ] Test login sebagai user → masuk ke `/dashboard`
- [ ] Test buat order dari admin
- [ ] Test kirim nota WhatsApp
- [ ] Semua halaman bisa diakses

---

**Sistem siap digunakan! 🎉**

Jika masih ada pertanyaan, tanya aja ya! 😊
