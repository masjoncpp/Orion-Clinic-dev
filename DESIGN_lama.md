# Orion Clinic — Design System (`DESIGN.md`)

> Dokumen acuan tunggal (*single source of truth*) untuk identitas visual, tipografi, komponen, terminologi, dan standar aksesibilitas **Orion Clinic**. Seluruh halaman publik (Landing, Mitra Dokter, Masuk, Daftar) serta keempat peran aplikasi (**Pasien, Dokter, Apoteker/Farmasi, Admin**) wajib mengikuti spesifikasi ini secara konsisten.

---

## 1. Filosofi & Identitas Visual

**Karakter:** *Clinical Warmth* — memadukan ketegasan medis yang menenangkan (**Navy** `#003E7E`) dengan kehangatan ruang klinik modern (**Krem Hangat** `#F5F1EC`), dipertegas aksen **Teal Medis** (`#1BA098`) dan kartu putih bersih bersudut membulat.

- **Jangan merombak identitas yang sudah ada:** pertahankan struktur `sidebar + konten` pada desktop, `bottom navigation` / drawer pada mobile, serta palet utama navy + krem.
- **Keterbacaan di atas dekorasi:** halaman fungsional (dashboard, tabel, form, chat, rekam medis) mengutamakan kejelasan hierarki, kontras teks WCAG AA, dan jarak bernapas.
- **Integritas data:** setiap metrik yang ditampilkan berasal dari database nyata. Bila fitur bersifat simulasi/contoh (seperti metrik harian Wellness tanpa perangkat wearable), wajib diberi label jelas **Data Simulasi**.
- **Jam praktik klinik:** Jam praktik klinik Senin sampai Jumat, 08.00 sampai 17.00 WIB. Jangan menulis "Tersedia 24/7" atau janji layanan di luar jam itu.

---

## 2. Palet Warna (Terkunci — Lolos WCAG 2.1 AA)

### 2.1 Warna Brand & Aksi
| Token CSS | Hex | Penggunaan | Kontras Minimum |
|---|---|---|---|
| `--orion-navy` | `#003E7E` | Aksi utama, item sidebar aktif, header hero dashboard, judul aksen | 10.6:1 di atas `#FFFFFF` |
| `--orion-navy-hover` | `#002855` | State hover/active tombol primer | 14.5:1 di atas `#FFFFFF` |
| `--orion-navy-deep` | `#001A38` | Gradasi gelap & footer berkarakter | 17.2:1 di atas `#FFFFFF` |
| `--orion-navy-soft` | `#EDF4FC` | Latar highlight info, badge aktif, ringkasan biaya | — |
| `--orion-teal` | `#1BA098` | Aksen sekunder, CTA landing page, ikon brand | — |
| `--orion-teal-hover` | `#14857D` | State hover tombol teal | 4.6:1 dgn teks putih besar/bold |
| `--orion-teal-text` | `#0E6F69` | Teks aksen teal di atas latar putih/krem (pengganti `#1BA098` untuk teks kecil) | 5.9:1 di atas `#FFFFFF` |
| `--orion-teal-soft` | `#E8F7F6` | Latar kartu/badge aksen teal | — |

### 2.2 Permukaan & Batas (Warm Cream System)
| Token CSS | Hex | Penggunaan |
|---|---|---|
| `--surface-canvas` | `#F5F1EC` | Latar belakang utama seluruh halaman aplikasi & landing |
| `--surface-subtle` | `#EBE7E1` | Latar sekunder, chip nonaktif, hover sidebar, kontainer ikon |
| `--surface-tint` | `#F9F8F6` | Header tabel, kotak info dalam kartu, input form default |
| `--surface-card` | `#FFFFFF` | Kartu utama, sidebar desktop, header sticky, modal/dialog |
| `--border-default` | `#D3CEC6` | Garis tepi input, header sticky, sidebar, pembatas utama |
| `--border-subtle` | `#E7E2DA` | Garis tepi kartu, pembatas baris dalam kartu |

### 2.3 Tipografi / Ink (Ditingkatkan ke WCAG AA)
| Token CSS | Hex | Penggunaan | Rasio di `#FFFFFF` / `#F5F1EC` |
|---|---|---|---|
| `--ink-primary` | `#111111` | Judul, isi utama, nilai penting, nama dokter/pasien | 18.8:1 / 16.5:1 |
| `--ink-secondary` | `#4A4A48` | Deskripsi, subjudul, isi tabel sekunder | 8.8:1 / 7.7:1 |
| `--ink-muted` | `#5C5B57` | Label metadata, keterangan waktu, placeholder terbaca *(menggantikan `#7B7B78` yang < 4.5:1)* | 6.7:1 / 5.9:1 |
| `--ink-on-navy` | `#FFFFFF` | Judul & teks utama di atas latar `#003E7E` | 10.6:1 |
| `--ink-on-navy-muted` | `#D9E7F6` | Subjudul & metadata di atas latar `#003E7E` *(menggantikan `white/60`)* | 8.2:1 |

### 2.4 Warna Semantik & Badge Status
| Status Semantik | Latar | Teks | Border | Indikator Dot |
|---|---|---|---|---|
| **Sukses** (`Lunas`, `Selesai`, `Terverifikasi`, `Online`, `Siap Diambil`) | `#ECFDF5` | `#166534` | `#A7F3D0` | `#16A34A` |
| **Peringatan** (`Menunggu`, `Menunggu Konfirmasi`, `Belum Dibayar`, `Sedang Disiapkan`) | `#FFFBEB` | `#92400E` | `#FDE68A` | `#D97706` |
| **Info / Aktif** (`Dikonfirmasi`, `Menunggu Apotek`, `Perlu Disiapkan`, `Belum Ditebus`) | `#EDF4FC` | `#003E7E` | `#BFDBFE` | `#003E7E` |
| **Bahaya / Batal** (`Gagal`, `Dibatalkan`, `Belum Verifikasi`, aksi hapus/cabut) | `#FEF2F2` | `#B91C1C` | `#FECACA` | `#DC2626` |
| **Netral** (`Offline`, `Arsip`) | `#F5F1EC` | `#5C5B57` | `#D3CEC6` | `#8C8A84` |

---

## 3. Tipografi & Peran Font

| Peran | Keluarga Font | Bobot | Penggunaan |
|---|---|---|---|
| **UI, Heading & Body** | `Plus Jakarta Sans` | 400, 500, 600, 700, 800 | Seluruh antarmuka, heading, navigasi, form, tabel, chat |
| **Editorial Display Accent** | `Instrument Serif` (italic) | 400 | Khusus frasa penekanan pada Hero Landing Page agar berkarakter khas, **tidak dipakai** di halaman fungsional/tabel |
| **Data & Kode Teknis** | `JetBrains Mono` + `tabular-nums` | 500, 600 | Nomor Invoice (`INV-00001`), Nomor Antrean (`Q-A101`), STR/SIP, jam (`09:30 WIB`), nominal Rupiah pada tabel/rincian |

### Skala Tipografi
| Level | Ukuran (Mobile → Desktop) | Line Height | Bobot | Tracking |
|---|---|---|---|---|
| **Hero Display** | `2.25rem` (36px) → `3.5rem` (56px) | `1.1` | 800 | `-0.025em` |
| **Page Title (H1)** | `1.125rem` (18px) → `1.375rem` (22px) | `1.25` | 700–800 | `-0.015em` |
| **Section Heading (H2)** | `1rem` (16px) → `1.125rem` (18px) | `1.3` | 700 | `-0.01em` |
| **Card Title (H3/H4)** | `0.9375rem` (15px) | `1.35` | 700 | `0` |
| **Body** | `0.875rem` (14px) | `1.6` | 400–500 | `0` |
| **Small / Meta** | `0.75rem` (12px) | `1.45` | 500–600 | `0` |
| **Overline / Table Head** | `0.6875rem` (11px) | `1.3` | 700 | `+0.06em` (uppercase) |
| **KPI Metric** | `1.75rem` (28px) → `2rem` (32px) | `1.1` | 800 | `-0.02em` (`tabular-nums`) |

---

## 4. Spasi, Grid & Tata Letak

- **Unit dasar:** kelipatan `4px` (`4, 8, 12, 16, 20, 24, 32, 48, 64`).
- **Desktop App Shell (`>= 768px`):**
  - Sidebar kiri tetap `256px` (`w-64`), latar `#FFFFFF`, batas kanan `1px solid #D3CEC6`.
  - Area konten utama `flex-1 min-w-0` dengan kontainer maksimal:
    - `max-w-6xl` (`1152px`): Admin & Farmasi (tabel lebar + KPI 4 kolom).
    - `max-w-5xl` (`1024px`): Beranda Pasien, Konsultasi Dokter, Dashboard Dokter.
    - `max-w-2xl` (`672px`): Formulir panjang, detail rekam medis, resep, riwayat, notifikasi.
- **Mobile App Shell (`< 768px`, standar uji `390px`):**
  - Header sticky `min-h-[56px]`, padding horizontal `px-4`.
  - Bottom Navigation (`#bottom-nav`) untuk Pasien & Dokter, serta navigasi cepat/drawer untuk Admin & Farmasi; konten selalu diberi ruang bawah `pb-24` agar tidak tertutup navigasi.
  - Tidak boleh ada *horizontal scroll* pada dokumen utama (`overflow-x-hidden`); tabel lebar dibungkus container `overflow-x-auto` atau menggunakan kartu mobile.

---

## 5. Radius & Bayangan (Elevation)

| Kategori | Radius | Bayangan |
|---|---|---|
| **Kartu Utama & Panel Tabel** | `rounded-[24px]` (`24px`) | `0 1px 3px rgba(17, 17, 17, 0.04), 0 6px 16px -4px rgba(0, 62, 126, 0.05)` |
| **Kartu Hover** | `rounded-[24px]` | `0 14px 28px -8px rgba(0, 62, 126, 0.12), 0 4px 10px -2px rgba(17, 17, 17, 0.05)` |
| **Kartu Sekunder, Input, Tombol CTA** | `rounded-[16px]` (`16px`) | Tombol primer: `0 6px 16px -4px rgba(0, 62, 126, 0.32)` |
| **Tombol Tabel, Item Nav Sidebar, Chip** | `rounded-[12px]` (`12px`) | `none` / `0 2px 8px rgba(0, 62, 126, 0.2)` saat aktif |
| **Badge Status, Pill Filter, Avatar** | `rounded-full` (`9999px`) | `none` |
| **Modal / Bottom Sheet** | `rounded-t-[28px] sm:rounded-[24px]` | `0 24px 48px -12px rgba(0, 26, 56, 0.25)` |

---

## 6. Pustaka Komponen Standar

### 6.1 Tombol (*Buttons*)
Semua elemen interaktif wajib memiliki tinggi minimal **`44px`** (mobile touch target) atau minimal `36px` pada aksi tabel desktop dengan area klik lega, serta `focus-visible:ring-2 focus-visible:ring-[#003E7E] focus-visible:ring-offset-2`.
- **Primer (Navy):** `bg-[#003E7E] hover:bg-[#002855] text-white font-bold rounded-[16px]`
- **Sekunder CTA Landing (Teal):** `bg-[#1BA098] hover:bg-[#14857D] text-white font-bold rounded-[16px]`
- **Outline / Netral:** `bg-[#FFFFFF] hover:bg-[#EBE7E1] text-[#111111] border border-[#D3CEC6] font-semibold rounded-[16px]`
- **Destruktif:** `bg-[#FEF2F2] hover:bg-[#DC2626] text-[#B91C1C] hover:text-white border border-[#FECACA] font-bold rounded-[12px]`
- **Tautan Navigasi:** selalu gunakan `<a href="...">` (bukan `<button onclick="...">`) dengan `aria-current="page"` pada halaman aktif.

### 6.2 Kartu (*Cards*)
- **Kartu Stat / KPI:** latar `#FFFFFF`, border `1px solid #E7E2DA`, padding `20px`, aksen garis tipis atau ikon lembut, angka `tabular-nums` ukuran `28px–32px`.
- **Kartu Dokter (Signature Component):** menonjolkan identitas kredensial klinis (strip status & verifikasi STR, nama + spesialisasi, jadwal praktik terstruktur per hari dalam format 24 jam WIB, dan **transparansi tarif total termasuk biaya admin Rp2.500** secara langsung di kartu).
- **Kartu Daftar / Timeline:** klik penuh menggunakan elemen semantik (`<a href>` atau `<button>`), tidak menggunakan `<div onclick>`.

### 6.3 Badge Status (Kamus Istilah Tunggal)
Seluruh role wajib memakai label Bahasa Indonesia yang sama persis:

- **Status Pembayaran:**
  - `paid` → **`Lunas`** (Sukses)
  - `pending` → **`Menunggu`** (Peringatan)
  - `failed` → **`Gagal`** (Bahaya)
- **Tipe Transaksi:**
  - `consultation` → **`Konsultasi`**
  - `prescription` → **`Tebus Obat`**
- **Status Janji Konsultasi:**
  - `unpaid` → **`Belum Dibayar`** (Peringatan)
  - `pending` → **`Menunggu Konfirmasi`** (Peringatan)
  - `confirmed` → **`Dikonfirmasi`** (Info/Aktif)
  - `completed` → **`Selesai`** (Sukses)
  - `cancelled` → **`Dibatalkan`** (Bahaya)
- **Status Resep Obat:**
  - `issued` → **`Belum Ditebus`** (Info/Aktif)
  - `redeemed` → **`Menunggu Apotek`** / **`Perlu Disiapkan`** (di Farmasi) (Info/Aktif)
  - `preparing` → **`Sedang Disiapkan`** (Peringatan)
  - `ready` → **`Siap Diambil`** (Sukses)
  - `completed` → **`Selesai`** (Netral/Sukses)
- **Role Pengguna:**
  - `admin` → **`Admin`** | `doctor` → **`Dokter`** | `farmasi` → **`Apoteker`** | `patient` → **`Pasien`**
- **Jenis Kelamin:**
  - `male` → **`Laki-laki`** | `female` → **`Perempuan`**

### 6.4 Formulir & Kontrol Input
- Setiap input wajib memiliki `<label for="...">` yang terhubung dengan `id="..."`.
- Kata sandi di seluruh aplikasi (backend + semua form) minimal **8 karakter** (`minlength="8"`), dengan tombol tampil/sembunyikan kata sandi ber-`aria-label`.
- Form pendaftaran akun wajib memiliki kolom **Konfirmasi Kata Sandi**.
- Kontrol pemilihan jam menggunakan format **24 jam WIB** (`<select>` 24 jam + label `WIB`) agar tidak memunculkan AM/PM pada browser berbahasa Inggris.
- Toggle & checkbox wajib menggunakan elemen semantik `<input type="checkbox">` (dengan `role="switch"` untuk sakelar status) beserta focus ring `peer-focus-visible:ring-2`.

### 6.5 Tabel Data
- Pembungkus kartu putih `rounded-[24px] border border-[#E7E2DA] overflow-hidden`, dilengkapi bar pencarian/filter di atas tabel.
- Header tabel: `bg-[#F9F8F6] text-[11px] font-bold uppercase tracking-wider text-[#5C5B57] border-b border-[#E7E2DA]`.
- Baris: padding `py-4 px-5`, hover `hover:bg-[#F9F8F6]`, angka dan waktu memakai `tabular-nums`.

### 6.6 Dialog Konfirmasi & Notifikasi Toast
- Semua aksi destruktif atau pengubah status penting (**Hapus Anggota Keluarga, Cabut Verifikasi Dokter, Batalkan Janji, Tolak Konsultasi, Verifikasi Transaksi, Perbarui Status Resep**) wajib menampilkan dialog konfirmasi aksesibel (`role="alertdialog" aria-modal="true"`) yang tetap bekerja walau CDN eksternal tidak tersedia.
- Toast hanya muncul sebagai respons atas aksi pengguna yang baru terjadi, dengan pesan yang menjelaskan konteks dan langkah berikutnya.

---

## 7. Konvensi Bahasa, Waktu & Mata Uang

1. **Bahasa:** 100% Bahasa Indonesia yang konsisten (tombol keluar selalu **`Keluar Akun`**, tidak ada `Logout`, `Confirmed`, `Pending`, `Male/Female`, atau `All rights reserved`).
2. **Waktu & Zona Waktu:** Zona waktu aplikasi `Asia/Jakarta` (**WIB**), format **24 jam** (`09:30 WIB`, `26 Nov 2026, 14:05 WIB`), nama bulan dalam Bahasa Indonesia.
3. **Mata Uang:** Format Rupiah konsisten **`Rp50.000`** (tanpa spasi setelah `Rp`, pemisah ribuan titik). Biaya admin konsultasi **`Rp2.500`** ditampilkan transparan sejak kartu dokter hingga halaman pembayaran dan invoice.

---

## 8. Daftar Periksa Aksesibilitas (WCAG 2.1 AA)

- [x] Kontras teks normal >= `4.5:1`, teks besar & komponen UI >= `3:1`.
- [x] Fokus keyboard terlihat jelas (`:focus-visible`) pada tombol, tautan, input, select, checkbox, dan switch.
- [x] Navigasi menggunakan `<a href>` dengan `aria-current="page"`; aksi memakai `<button type="button|submit">`.
- [x] Tombol ikon wajib memiliki `aria-label` berbahasa Indonesia yang deskriptif; ikon dekoratif diberi `aria-hidden="true"`.
- [x] Modal mendukung tombol `Escape`, penutupan via backdrop, dan atribut `role="dialog" aria-modal="true"`.
- [x] Mendukung `@media (prefers-reduced-motion: reduce)` untuk menonaktifkan animasi berlebih.
- [x] Target sentuh layar mobile minimal `44×44px` dengan jarak aman antar tombol.
