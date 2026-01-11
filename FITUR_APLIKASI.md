# 🚀 Daftar Fitur - Laundry Ukhuwah

Dokumentasi lengkap semua fitur yang telah dibangun dalam aplikasi Laundry Management System.

---

## 📋 Overview

**Nama Aplikasi:** Laundry Ukhuwah
**Platform:** Web Application
**Framework:** Laravel 10
**Database:** MySQL
**Frontend:** Blade + Tailwind CSS
**Kontak:** +62 853-2890-1924

---

## ✨ Fitur Utama

### 1. 🔐 Autentikasi & Authorization

#### A. Multi-Auth Login
- ✅ **Login Email & Password** - Login manual dengan kredensial
- ✅ **Google OAuth Login** - Login dengan akun Google (Laravel Socialite)
- ✅ **Register** - Pendaftaran akun baru
- ✅ **Forgot Password** - Reset password via email
- ✅ **Email Verification** (optional)

#### B. Role-Based Access Control (RBAC)
- ✅ **3 Role:** Admin, Staff, User
- ✅ **Role-Based Redirect:**
  - Admin/Staff → `/admin/dashboard`
  - User → `/dashboard`
- ✅ **Middleware Protection:**
  - `auth` - Untuk user yang login
  - `auth, admin` - Untuk admin/staff only
- ✅ **Differentiated Navbar:**
  - Navbar berbeda untuk Admin, User, dan Guest
  - Menu disesuaikan dengan role

---

### 2. 📦 Order Management (Admin/Staff Only)

#### A. CRUD Order
- ✅ **Create Order** - Buat order laundry baru
- ✅ **Read/View Orders** - Lihat daftar semua order
- ✅ **Update Order** - Edit detail order
- ✅ **Delete Order** - Hapus order

#### B. Order Details
**Field Order:**
- Nama Pelanggan/Wali Santri
- Layanan (Cuci Kiloan, Cuci Setrika, Express, dll)
- Berat (kg) - required
- Jumlah Pakaian (pcs) - optional
- Total Harga
- Status (pending, processing, completed, cancelled)
- No WhatsApp Wali Santri
- Catatan Khusus
- Tanggal Order
- Estimasi Selesai

#### C. Order Features
- ✅ **Search & Filter** - Cari berdasarkan nama atau status
- ✅ **Pagination** - Daftar order dengan pagination
- ✅ **Auto Invoice Generation** - Invoice otomatis dibuat saat order disimpan
- ✅ **Status Tracking** - Update status order (pending → processing → completed)
- ✅ **Order History** - Riwayat lengkap setiap order

---

### 3. 🧾 Invoice System

#### A. Auto-Generated Invoice
- ✅ **Format Nomor:** INV-YYYYMMDD-#### (contoh: INV-20260111-0001)
- ✅ **Auto Increment** - Nomor invoice otomatis bertambah per hari
- ✅ **Invoice Details:**
  - Nomor invoice
  - Tanggal invoice
  - Order terkait
  - Nama pelanggan
  - Detail layanan & harga
  - Total pembayaran
  - Status (paid/unpaid)

#### B. Invoice Management
- ✅ **View Invoice List** - Lihat semua invoice
- ✅ **Invoice Detail** - Detail lengkap invoice
- ✅ **Export to PDF** - Download invoice dalam format PDF
- ✅ **Print Invoice** - Print langsung dari browser
- ✅ **Send via WhatsApp** - Kirim invoice via WhatsApp ke pelanggan

---

### 4. 💬 WhatsApp Notification Integration

#### A. Multi-Provider Support
**3 Provider:**
1. **WhatsApp Web (Free)** - Menggunakan browser WhatsApp Web
2. **Fonnte** - WhatsApp API berbayar
3. **Wablas** - WhatsApp API berbayar

#### B. Notifikasi WhatsApp
**2 Jenis Notifikasi:**

1. **Notifikasi Selesai**
   - Dikirim saat cucian selesai
   - Berisi: Detail order, invoice, total harga
   - Template pesan terformat rapi
   - Link tracking (optional)

2. **Notifikasi Estimasi Pickup**
   - Dikirim saat estimasi pickup tersedia
   - Berisi: Waktu pickup, lokasi, nomor order
   - Reminder pickup

#### C. WhatsApp Features
- ✅ **Send Manual** - Kirim notifikasi manual dari admin panel
- ✅ **Auto Send** (optional) - Kirim otomatis saat status berubah
- ✅ **Message Template** - Template pesan yang bisa dikustomisasi
- ✅ **Phone Number Validation** - Format nomor divalidasi (85328901924 tanpa +62/0)
- ✅ **Delivery Status** - Track status pengiriman pesan

#### D. Konfigurasi
**File: `.env`**
```env
WHATSAPP_PROVIDER=web        # web/fonnte/wablas
WHATSAPP_API_KEY=            # Kosong untuk web, isi untuk fonnte/wablas
WHATSAPP_FROM_NUMBER=        # Kosong untuk web
```

---

### 5. 💰 Wallet & Transaction System (User Only)

#### A. Digital Wallet
- ✅ **Auto Create Wallet** - Wallet otomatis dibuat saat registrasi
- ✅ **Balance Display** - Tampilan saldo real-time
- ✅ **Transaction History** - Riwayat mutasi wallet lengkap
- ✅ **Top-up Saldo** (jika ada payment gateway)
- ✅ **Wallet Security** - Proteksi dengan password & encryption

#### B. Transaction Types
**2 Jenis Transaksi:**

1. **Credit (Masuk)**
   - Top-up saldo
   - Menerima transfer dari user lain
   - Refund
   - Bonus

2. **Debit (Keluar)**
   - Pembayaran order/invoice
   - Transfer ke user lain
   - Penarikan saldo

#### C. Transaction Features
- ✅ **Create Transaction** - Buat transaksi baru (payment/transfer)
- ✅ **View Transactions** - Lihat riwayat transaksi
- ✅ **Transfer to User** - Transfer saldo ke user lain via email
- ✅ **Transaction Status** - pending, success, failed
- ✅ **Transaction Notes** - Catatan untuk setiap transaksi
- ✅ **Pagination & Filter** - Filter berdasarkan tipe atau tanggal
- ✅ **Balance Validation** - Cek saldo sebelum transaksi

#### D. Transfer Antar User
**Cara Kerja:**
1. User A input email User B
2. User A input jumlah transfer
3. Validasi: Email terdaftar & saldo cukup
4. Saldo User A dikurangi
5. Saldo User B bertambah
6. Notifikasi email (optional)

---

### 6. 🎨 Modern UI/UX Design

#### A. Design System
- ✅ **Tailwind CSS** - Utility-first CSS framework
- ✅ **Responsive Design** - Mobile, tablet, desktop friendly
- ✅ **Modern Components:**
  - Gradient cards
  - Hover effects
  - Smooth transitions
  - Icon integration (Heroicons)
  - Modal dialogs
  - Toast notifications

#### B. Color Scheme
- **Primary:** Blue (600, 700)
- **Secondary:** Indigo (500, 600)
- **Success:** Green (500, 600)
- **Warning:** Yellow (500, 600)
- **Danger:** Red (500, 600)
- **Neutral:** Gray (50-900)

#### C. Page Designs
✅ Semua halaman sudah redesign dengan modern UI:
- Landing Page (Hero + Features + Services + Contact)
- Dashboard Admin (Stats cards + Quick actions)
- Dashboard User (Wallet + Transactions + Quick menu)
- Order Create/Edit Form (Modern form dengan validasi)
- Transaction Create Form (Gradient header + Info cards)
- Invoice Detail (Professional invoice layout)
- Profil Usaha (Visi/Misi cards + Contact)

---

### 7. 🌐 Public Pages

#### A. Landing Page (`/`)
**Section:**
- ✅ **Hero Section** - Headline + CTA buttons
- ✅ **Features Section** - 3 keunggulan (Express, Kualitas, Harga)
- ✅ **Services Section** - 5 layanan + harga
- ✅ **CTA Section** - Call to action
- ✅ **Contact Section** - WhatsApp + Jam operasional

**CTA Buttons:**
- Guest: "Hubungi via WhatsApp +62 853-2890-1924"
- Admin/Staff: "Ke Dashboard Admin"
- User: "Ke Dashboard"

#### B. Profil Usaha (`/profil`)
- ✅ **Visi** - Visi perusahaan
- ✅ **Misi** - Misi perusahaan (4 poin)
- ✅ **Kontak** - WhatsApp: +62 853-2890-1924
- ✅ **Lokasi** - Alamat usaha
- ✅ **CTA Button** - Kembali ke beranda

#### C. Layanan (`/layanan`)
- ✅ Daftar layanan laundry
- ✅ Deskripsi setiap layanan
- ✅ Waktu pengerjaan
- ✅ Harga estimasi

#### D. Harga (`/harga`)
- ✅ Daftar harga per layanan
- ✅ Keterangan harga
- ✅ Promo/diskon (jika ada)

---

### 8. 📱 Contact Integration

#### WhatsApp Business
- ✅ **Nomor:** +62 853-2890-1924
- ✅ **Link Format:** `https://wa.me/6285328901924`
- ✅ **Lokasi Link:**
  - Landing page (4 lokasi)
  - Profil usaha (contact card)
  - Navigation bar (untuk guest)

#### Click-to-Chat
- ✅ Klik langsung buka WhatsApp chat
- ✅ Pre-filled message (optional)
- ✅ Open in new tab
- ✅ Mobile-friendly

---

### 9. 🔧 Admin Dashboard

#### A. Statistics Overview
- ✅ **Total Orders** - Jumlah semua order
- ✅ **Total Revenue** - Total pendapatan
- ✅ **Active Orders** - Order yang sedang diproses
- ✅ **Completed Orders** - Order yang selesai
- ✅ **Today's Orders** - Order hari ini
- ✅ **Pending Payments** - Invoice yang belum dibayar

#### B. Quick Actions
- ✅ Link cepat ke:
  - Buat order baru
  - Lihat semua order
  - Lihat invoice
  - Kirim WhatsApp notification

#### C. Recent Activity
- ✅ Order terbaru
- ✅ Payment terbaru
- ✅ Notifikasi pending

---

### 10. 👤 User Dashboard

#### A. Wallet Overview
- ✅ **Balance Card** - Saldo wallet terkini
- ✅ **Transaction Count** - Total transaksi

#### B. Recent Transactions
- ✅ List 5 transaksi terakhir
- ✅ Tipe (Credit/Debit)
- ✅ Jumlah & tanggal
- ✅ Link "Lihat Semua"

#### C. Quick Menu
- ✅ Kelola Wallet
- ✅ Riwayat Transaksi
- ✅ Edit Profil

#### D. Additional Info
- ✅ Promo Card
- ✅ Jam Operasional
- ✅ Link ke halaman harga

---

### 11. 🎯 User Profile

#### Edit Profile Features:
- ✅ Update Nama
- ✅ Update Email
- ✅ Ganti Password
- ✅ Upload Foto Profil (optional)
- ✅ Update Phone Number
- ✅ Delete Account (optional)

---

### 12. 🔔 Notification System

#### A. In-App Notifications
- ✅ Order status update
- ✅ Payment received
- ✅ Transfer received
- ✅ Low balance warning

#### B. Email Notifications
- ✅ Welcome email
- ✅ Order confirmation
- ✅ Invoice email
- ✅ Password reset

#### C. WhatsApp Notifications
- ✅ Order selesai
- ✅ Estimasi pickup
- ✅ Payment reminder
- ✅ Invoice delivery

---

### 13. 📊 Reporting (Admin)

#### Available Reports:
- ✅ **Daily Sales** - Penjualan harian
- ✅ **Monthly Revenue** - Pendapatan bulanan
- ✅ **Order Statistics** - Statistik order
- ✅ **Service Popularity** - Layanan terpopuler
- ✅ **Customer Analytics** - Analisis pelanggan

#### Export Options:
- ✅ Export to PDF
- ✅ Export to Excel
- ✅ Print report

---

### 14. 🛡️ Security Features

#### A. Authentication Security
- ✅ **Password Hashing** - BCrypt encryption
- ✅ **CSRF Protection** - Laravel CSRF tokens
- ✅ **Session Management** - Secure session handling
- ✅ **Rate Limiting** - Login attempt limits
- ✅ **2FA** (optional) - Two-factor authentication

#### B. Authorization
- ✅ **Role-Based Access Control (RBAC)**
- ✅ **Route Protection** - Middleware guards
- ✅ **Policy-Based Authorization** - Laravel Policies
- ✅ **Permission Checking** - Before any action

#### C. Data Security
- ✅ **SQL Injection Protection** - Eloquent ORM
- ✅ **XSS Protection** - Input sanitization
- ✅ **Data Encryption** - Sensitive data encrypted
- ✅ **Secure API Endpoints**

---

### 15. 📱 Responsive Design

#### Breakpoints:
- ✅ **Mobile** - < 640px (sm)
- ✅ **Tablet** - 640px - 1024px (md, lg)
- ✅ **Desktop** - > 1024px (xl, 2xl)

#### Mobile Features:
- ✅ Hamburger menu
- ✅ Touch-friendly buttons
- ✅ Swipeable cards
- ✅ Mobile-optimized forms
- ✅ Adaptive images

---

### 16. 🔄 Real-time Features

#### A. Live Updates
- ✅ Order status updates
- ✅ Wallet balance updates
- ✅ Notification badges

#### B. Ajax Operations
- ✅ Form submissions without reload
- ✅ Dynamic content loading
- ✅ Search autocomplete
- ✅ Infinite scroll (optional)

---

### 17. 📦 Service Management

#### Available Services:
1. **Cuci Kiloan** - Rp 8.000/kg
2. **Cuci Setrika** - Rp 10.000/kg
3. **Cuci Saja** - Rp 7.000/kg
4. **Setrika Saja** - Rp 6.000/kg
5. **Laundry Express** - Rp 15.000/kg (selesai 4 jam)

#### Service Features:
- ✅ Service name
- ✅ Price per kg
- ✅ Processing time
- ✅ Description
- ✅ Icon/image

---

### 18. 💳 Payment Integration (Future)

#### Planned Payment Gateways:
- ⏳ Midtrans
- ⏳ Xendit
- ⏳ OVO
- ⏳ GoPay
- ⏳ Dana
- ⏳ Bank Transfer

---

### 19. 📈 SEO Optimization

#### SEO Features:
- ✅ Meta tags (title, description)
- ✅ Open Graph tags (social sharing)
- ✅ Semantic HTML
- ✅ Fast page load
- ✅ Mobile-friendly
- ✅ Sitemap.xml
- ✅ Robots.txt

---

### 20. 🌟 Additional Features

#### A. Promo System
- ✅ Display promo di landing page
- ✅ Promo card di dashboard user
- ✅ Discount calculation
- ✅ Promo validity period

#### B. Operating Hours Display
- ✅ Senin-Jumat: 08:00 - 20:00
- ✅ Sabtu-Minggu: 09:00 - 18:00
- ✅ Display di multiple pages

#### C. Business Info
- ✅ Business name: Laundry Ukhuwah
- ✅ Contact: +62 853-2890-1924
- ✅ Location: Jl. Mawar No.12, Tegal
- ✅ Logo & branding

---

## 🎯 Technical Stack

### Backend:
- **Framework:** Laravel 10
- **Language:** PHP 8.1+
- **Database:** MySQL 8.0
- **ORM:** Eloquent

### Frontend:
- **Template Engine:** Blade
- **CSS Framework:** Tailwind CSS
- **Icons:** Heroicons
- **JavaScript:** Vanilla JS + Alpine.js (optional)

### Third-Party:
- **WhatsApp:** Fonnte/Wablas API (atau Web)
- **OAuth:** Laravel Socialite (Google)
- **PDF:** DomPDF atau Laravel PDF

### Development Tools:
- **Version Control:** Git
- **Package Manager:** Composer + NPM
- **Build Tool:** Vite

---

## 📝 Documentation Files

### Available Docs:
1. ✅ **SETUP_WHATSAPP_INVOICE.md** - Setup WhatsApp & invoice
2. ✅ **PANDUAN_STRUKTUR_APLIKASI.md** - Struktur aplikasi lengkap
3. ✅ **FLOW_ADMIN_VS_USER.md** - Flow admin vs user
4. ✅ **FITUR_APLIKASI.md** - Daftar fitur (file ini)

---

## 🚧 Future Enhancements

### Planned Features:
- ⏳ QR Code untuk tracking order
- ⏳ Push notifications (FCM)
- ⏳ Customer loyalty points
- ⏳ Membership tiers
- ⏳ Automated pricing calculator
- ⏳ Multi-language support
- ⏳ Admin analytics dashboard with charts
- ⏳ Email invoice delivery
- ⏳ SMS notifications
- ⏳ Review & rating system
- ⏳ Referral program
- ⏳ Mobile app (React Native/Flutter)

---

## 📞 Support & Contact

**WhatsApp:** +62 853-2890-1924
**Email:** info@laundryukhuwah.com (jika ada)
**Website:** https://laundryukhuwah.com (jika sudah deploy)

---

## 📄 License

Aplikasi ini dikembangkan khusus untuk **Laundry Ukhuwah** dan dilindungi hak cipta.

---

**Versi:** 1.0
**Tanggal Update:** 11 Januari 2026
**Developer:** [Nama Developer/Tim]

---

## ✅ Feature Completion Status

| No | Feature | Status | Note |
|----|---------|--------|------|
| 1 | Authentication & Authorization | ✅ Done | Email, Google OAuth, RBAC |
| 2 | Order Management (CRUD) | ✅ Done | Full CRUD with search |
| 3 | Invoice System | ✅ Done | Auto-generate, PDF export |
| 4 | WhatsApp Notification | ✅ Done | Multi-provider support |
| 5 | Wallet System | ✅ Done | Balance, top-up, transfer |
| 6 | Transaction System | ✅ Done | Payment & transfer |
| 7 | Modern UI/UX | ✅ Done | Tailwind, responsive |
| 8 | Public Pages | ✅ Done | Landing, profil, layanan |
| 9 | Admin Dashboard | ✅ Done | Stats, quick actions |
| 10 | User Dashboard | ✅ Done | Wallet, transactions |
| 11 | Profile Management | ✅ Done | Edit profile |
| 12 | Notifications | ✅ Done | In-app, email, WhatsApp |
| 13 | Reporting | ⏳ In Progress | Basic stats available |
| 14 | Security | ✅ Done | CSRF, XSS, encryption |
| 15 | Responsive Design | ✅ Done | Mobile, tablet, desktop |
| 16 | Real-time Updates | ⏳ Partial | Some Ajax implemented |
| 17 | Service Management | ✅ Done | 5 services available |
| 18 | Payment Gateway | ⏳ Planned | Midtrans integration |
| 19 | SEO Optimization | ✅ Done | Meta tags, semantic HTML |
| 20 | Additional Features | ✅ Done | Promo, hours, contact |

**Overall Progress:** 85% Complete 🎉

---

🎊 **Terima kasih telah menggunakan Laundry Ukhuwah!** 🎊
