# 📱 Panduan Setup WhatsApp & Invoice System

Sistem ini sudah dilengkapi dengan fitur otomatis kirim nota/invoice via WhatsApp ke wali santri.

## ✅ Fitur Yang Sudah Ada

1. ✅ **Form Order Lengkap** dengan field:
   - Nama Pelanggan/Wali Santri
   - No WhatsApp Wali Santri
   - Layanan (Cuci Kering, Cuci Setrika, dll)
   - Berat (kg) ⭐
   - Jumlah Pakaian (pcs) ⭐
   - Total Harga
   - Status & Tahap Proses
   - Catatan

2. ✅ **Sistem Invoice** dengan:
   - Auto-generate nomor invoice (Format: INV-YYYYMMDD-####)
   - Tracking status (pending, paid, cancelled)
   - Download PDF
   - Kirim via WhatsApp

3. ✅ **WhatsApp Integration** mendukung 3 provider:
   - **Web** (wa.me) - GRATIS, tanpa API
   - **Fonnte** - Berbayar, profesional
   - **Wablas** - Berbayar, alternatif

---

## 🚀 Cara Setup WhatsApp

### Opsi 1: WhatsApp Web (GRATIS & MUDAH) ⭐ RECOMMENDED

Ini cara paling mudah tanpa perlu API key!

1. **Edit file `.env`:**
```env
WHATSAPP_PROVIDER=web
WHATSAPP_API_KEY=
WHATSAPP_FROM_NUMBER=
```

2. **Cara kerja:**
   - Saat kirim invoice, akan membuka WhatsApp Web
   - Pesan sudah otomatis terformat
   - Tinggal klik Send

**Kelebihan:**
- ✅ 100% GRATIS
- ✅ Tidak perlu API key
- ✅ Setup 1 menit
- ✅ Bisa pakai WhatsApp pribadi

**Kekurangan:**
- ⚠️ Harus buka WhatsApp Web manual
- ⚠️ Tidak sepenuhnya otomatis

---

### Opsi 2: Fonnte API (OTOMATIS PENUH)

Untuk kirim otomatis tanpa interaksi manual.

1. **Daftar Fonnte:**
   - Buka https://fonnte.com
   - Daftar akun
   - Beli paket (mulai dari ~Rp 50.000/bulan)
   - Dapatkan API Token

2. **Edit file `.env`:**
```env
WHATSAPP_PROVIDER=fonnte
WHATSAPP_API_KEY=your_fonnte_token_here
WHATSAPP_FROM_NUMBER=
```

3. **Cara kerja:**
   - Invoice otomatis terkirim via API
   - Tidak perlu buka WhatsApp
   - Full automation

**Kelebihan:**
- ✅ Otomatis 100%
- ✅ Reliable & cepat
- ✅ Support media (gambar, PDF)

**Kekurangan:**
- ❌ Berbayar (mulai Rp 50k/bulan)
- ❌ Perlu setup API

---

### Opsi 3: Wablas API (ALTERNATIF)

Sama seperti Fonnte, tapi provider berbeda.

1. **Daftar Wablas:**
   - Buka https://wablas.com
   - Daftar akun
   - Beli paket
   - Dapatkan API Token

2. **Edit file `.env`:**
```env
WHATSAPP_PROVIDER=wablas
WHATSAPP_API_KEY=your_wablas_token_here
WHATSAPP_FROM_NUMBER=
```

---

## 📝 Cara Menggunakan Sistem

### 1. Membuat Order Baru

1. Login sebagai Admin/Staff
2. Buka **Menu Orders** → **Tambah Order**
3. Isi form:
   ```
   Nama Wali Santri: Bapak Ahmad
   No WhatsApp: 81234567890  (tanpa +62 atau 0)
   Layanan: Cuci + Setrika
   Berat (kg): 2.5
   Jumlah Pakaian: 15
   Total Harga: 25000
   Catatan: Pisahkan pakaian putih
   ```
4. Klik **Simpan Order**

### 2. Mengirim Invoice via WhatsApp

Ada 2 cara:

#### Cara A: Dari Halaman Order
1. Buka **Orders** → Klik tombol **Kirim Notif Selesai**
2. Sistem otomatis kirim pesan WhatsApp

#### Cara B: Buat Invoice Manual
1. Buka **Menu Invoices** → **Buat Invoice**
2. Pilih Order yang ingin dibuatkan invoice
3. Isi detail invoice
4. Centang **"Kirim ke WhatsApp"**
5. Klik **Simpan**

### 3. Format Pesan WhatsApp

Pesan yang dikirim otomatis terformat seperti ini:

```
*INVOICE LAUNDRY UKHUWAH*

Invoice: INV-20260110-0001
Tanggal: 10 Jan 2026

*Detail Pelanggan:*
Nama: Bapak Ahmad

*Detail Order:*
Layanan: Cuci + Setrika
Berat: 2.5 kg
Jumlah: 15 pcs

*Rincian Biaya:*
Subtotal: Rp 25.000
Diskon: Rp 0
Pajak: Rp 0
──────────────────
Total: Rp 25.000

Status Pembayaran: Pending

Terima kasih telah menggunakan layanan Laundry Ukhuwah! 🙏
```

---

## 🔧 Testing Setup WhatsApp

### Test dengan WhatsApp Web (Provider: web)

1. Set di `.env`:
```env
WHATSAPP_PROVIDER=web
```

2. Buat order dengan No WhatsApp yang valid

3. Klik tombol **Kirim Notif Selesai**

4. Browser akan buka tab baru WhatsApp Web dengan pesan sudah siap

5. Tinggal klik **Send**

### Test dengan Fonnte/Wablas

1. Pastikan API Key sudah diisi di `.env`

2. Buat order dan kirim invoice

3. Cek WhatsApp penerima, pesan akan otomatis masuk

---

## ⚙️ Konfigurasi Lengkap `.env`

```env
# ===== WHATSAPP CONFIGURATION =====

# Pilih provider: web | fonnte | wablas
WHATSAPP_PROVIDER=web

# API Key (kosongkan jika pakai 'web')
WHATSAPP_API_KEY=

# Nomor pengirim (kosongkan jika pakai 'web')
WHATSAPP_FROM_NUMBER=
```

---

## 📊 Cara Melihat Invoice

### Sebagai Admin/Staff:
1. Login ke dashboard
2. Buka **Menu Invoices**
3. Lihat semua invoice yang pernah dibuat
4. Bisa filter by status (pending, paid, cancelled)

### Fitur Invoice:
- ✅ Auto-generate nomor (INV-YYYYMMDD-####)
- ✅ Tracking pembayaran (pending/paid/cancelled)
- ✅ Download PDF
- ✅ Kirim via WhatsApp
- ✅ History kirim WhatsApp

---

## 🎯 Tips & Best Practices

1. **Format Nomor WhatsApp:**
   - ✅ Benar: `81234567890`
   - ❌ Salah: `+6281234567890`
   - ❌ Salah: `081234567890`

2. **Untuk Pemula:**
   - Mulai dengan WhatsApp Web (provider: `web`)
   - Upgrade ke Fonnte/Wablas jika butuh otomasi penuh

3. **Testing:**
   - Test dulu dengan nomor WhatsApp sendiri
   - Pastikan pesan terformat dengan baik

4. **Backup:**
   - Invoice tersimpan di database
   - Bisa download PDF kapan saja

---

## ❓ Troubleshooting

### Pesan WhatsApp Tidak Terkirim

**Problem:** Klik "Kirim WhatsApp" tapi tidak ada yang terjadi

**Solusi:**
1. Cek `.env` → Pastikan `WHATSAPP_PROVIDER` terisi
2. Cek nomor WhatsApp → Harus format: `81234567890`
3. Jika pakai Fonnte/Wablas → Cek API Key valid
4. Cek internet connection

### Format Nomor Salah

**Problem:** Nomor WhatsApp tidak valid

**Solusi:**
- Hapus `+62` atau `0` di depan
- Contoh: `081234567890` → `81234567890`

### Invoice Tidak Muncul

**Problem:** Setelah buat invoice tidak muncul

**Solusi:**
1. Refresh halaman
2. Cek di menu **Invoices**
3. Pastikan order sudah tersimpan

---

## 📞 Support

Jika ada masalah atau pertanyaan:
1. Cek file ini dulu
2. Cek database: tabel `invoices` dan `orders`
3. Cek log error di `storage/logs/laravel.log`

---

**Selamat menggunakan sistem Invoice & WhatsApp! 🎉**

Dibuat dengan ❤️ untuk Laundry Ukhuwah
