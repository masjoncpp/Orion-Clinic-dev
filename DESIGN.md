# DESIGN.md — Orion Clinic (v2, 2026-12-04)

Dokumen arah desain dan rencana perbaikan UI/UX untuk Orion Clinic,
aplikasi telemedicine CodeIgniter 4 Kelompok 1 (SKPL-01). File ini
menggantikan `DESIGN.md` versi sebelumnya di root project setelah
ditinjau. Simpan versi lama sebagai `DESIGN_lama.md` sebelum menimpa.

Cara membaca file ini:

- Bagian 1 sampai 8 adalah **arah desain**: identitas, warna,
  tipografi, komponen, dan aturan konten. Ini yang diikuti setiap
  perubahan tampilan, termasuk saat memakai antislop.
- Bagian 9 adalah **spesifikasi perbaikan per halaman**: apa yang
  diperbaiki dan ditingkatkan di tiap kelompok view.
- Bagian 10 adalah **daftar prioritas**: urutan pengerjaan beserta
  bukti verifikasinya.

Sumber isi: `DESIGN.md` project versi sebelumnya (palet terkunci dan
token kontrasnya dipertahankan), SKPL Orion Clinic final, review
UI/UX 2026-11-26 (12 temuan), checklist terverifikasi ke kode audit
(11 poin), dan laporan run Gemini sebelumnya. Item yang dilaporkan
sudah selesai pada run sebelumnya ditandai **verifikasi ulang**,
karena laporan itu belum diperiksa independen terhadap repo aktif.

## 1. Identitas dan prinsip

Karakter visual: **Clinical Warmth**. Ketegasan medis navy dipadukan
dengan kehangatan krem ruang klinik, kartu putih bersudut membulat,
dan aksen teal yang dipakai hemat. Pasien membuka aplikasi ini saat
tidak enak badan atau cemas, jadi tampilan harus tenang, rapi, dan
mudah dibaca. Kesan yang dituju adalah klinik sungguhan yang tertib.

Prinsip yang mengikat semua halaman:

1. **Keterbacaan di atas dekorasi.** Halaman fungsional (dashboard,
   tabel, form, chat, rekam medis) mengutamakan hierarki yang jelas,
   kontras WCAG AA, dan ruang bernapas.
2. **Data jujur.** Setiap angka berasal dari database nyata. Data
   simulasi wajib berlabel **Data Simulasi**. Tidak ada statistik,
   rating, atau testimoni karangan.
3. **Satu istilah per keadaan.** Label status sama persis di semua
   peran dan semua halaman, mengikuti kamus di bagian 6.3.
4. **Mobile-first untuk pasien.** Pasien kebanyakan membuka dari
   ponsel. Setiap halaman dirancang untuk lebar 390px dulu, lalu
   diperluas ke desktop.
5. **Identitas dipertahankan.** Perbaikan merapikan navy dan krem
   yang ada, bukan mengganti palet atau struktur sidebar dan konten.

Lima peran memakai antarmuka ini: Pengunjung (halaman publik),
Pasien, Dokter, Farmasi, dan Administrator.

## 2. Warna (terkunci, lolos WCAG 2.1 AA)

### 2.1 Merek dan aksi

| Token CSS | Hex | Penggunaan |
|---|---|---|
| `--orion-navy` | `#003E7E` | Aksi utama, item sidebar aktif, judul aksen |
| `--orion-navy-hover` | `#002855` | Hover dan aktif tombol primer |
| `--orion-navy-deep` | `#001A38` | Footer dan gradasi gelap terbatas |
| `--orion-navy-soft` | `#EDF4FC` | Highlight info, badge aktif, ringkasan biaya |
| `--orion-teal` | `#1BA098` | Aksen sekunder, penanda ikon merek (untuk teks putih ukuran normal tombol CTA gunakan `--orion-teal-text` `#0E6F69`, kontras 6.01:1 WCAG AA) |
| `--orion-teal-hover` | `#0B5A55` | Hover tombol CTA teal dengan teks putih (kontras 8.05:1 WCAG AA; `#14857D` hanya untuk teks besar >= 18px) |
| `--orion-teal-text` | `#0E6F69` | Teks teal kecil di atas putih atau krem |
| `--orion-teal-soft` | `#E8F7F6` | Latar kartu dan badge aksen teal |

### 2.2 Permukaan dan batas

| Token CSS | Hex | Penggunaan |
|---|---|---|
| `--surface-canvas` | `#F5F1EC` | Latar utama halaman |
| `--surface-subtle` | `#EBE7E1` | Latar sekunder, chip nonaktif, hover sidebar |
| `--surface-tint` | `#F9F8F6` | Header tabel, kotak info, latar input |
| `--surface-card` | `#FFFFFF` | Kartu, sidebar desktop, header, modal |
| `--border-default` | `#D3CEC6` | Tepi input, pembatas utama |
| `--border-subtle` | `#E7E2DA` | Tepi kartu, pembatas baris |

### 2.3 Teks

| Token CSS | Hex | Penggunaan |
|---|---|---|
| `--ink-primary` | `#111111` | Judul, isi utama, nama dokter dan pasien |
| `--ink-secondary` | `#4A4A48` | Deskripsi, subjudul, isi tabel sekunder |
| `--ink-muted` | `#5C5B57` | Label metadata, keterangan waktu, placeholder |
| `--ink-on-navy` | `#FFFFFF` | Teks utama di atas navy |
| `--ink-on-navy-muted` | `#D9E7F6` | Metadata di atas navy |

Teks kecil tidak memakai abu lebih muda dari `--ink-muted`. Warna
lama `#7B7B78` dan `white/60` di atas navy sudah diganti token di
atas karena kontrasnya di bawah 4.5:1.

### 2.4 Warna semantik dan badge

| Keadaan | Latar | Teks | Tepi | Titik |
|---|---|---|---|---|
| Sukses: Lunas, Selesai, Terverifikasi, Online, Siap Diambil | `#ECFDF5` | `#166534` | `#A7F3D0` | `#16A34A` |
| Peringatan: Menunggu, Menunggu Konfirmasi, Belum Dibayar, Sedang Disiapkan | `#FFFBEB` | `#92400E` | `#FDE68A` | `#D97706` |
| Info: Dikonfirmasi, Menunggu Verifikasi, Menunggu Apotek, Perlu Disiapkan, Belum Ditebus | `#EDF4FC` | `#003E7E` | `#BFDBFE` | `#003E7E` |
| Bahaya: Gagal, Dibatalkan, Belum Verifikasi, aksi hapus | `#FEF2F2` | `#B91C1C` | `#FECACA` | `#DC2626` |
| Netral: Offline, Arsip | `#F5F1EC` | `#5C5B57` | `#D3CEC6` | `#8C8A84` |

Aturan warna: satu halaman cukup memakai navy sebagai aksen utama,
teal hanya untuk CTA landing dan penanda merek. Tidak ada gradasi
biru ungu, tidak ada glow, tidak ada warna aksen baru tanpa alasan
fungsional. Tema gelap bukan bawaan, identitas Orion Clinic adalah
tema terang krem.

## 3. Tipografi

Font utama Plus Jakarta Sans untuk seluruh antarmuka. Instrument
Serif italic hanya untuk frasa penekanan di hero landing, tidak di
halaman fungsional. JetBrains Mono dengan `tabular-nums` untuk nomor
invoice, nomor antrean, STR dan SIP, jam, dan nominal rupiah di
tabel.

| Level | Ukuran mobile ke desktop | Bobot |
|---|---|---|
| Hero Display | 36px ke 56px, line-height 1.1 | 800 |
| Page Title H1 | 18px ke 22px | 700–800 |
| Section Heading H2 | 16px ke 18px | 700 |
| Card Title | 15px | 700 |
| Body | 14px, line-height 1.6 | 400–500 |
| Small dan Meta | 12px | 500–600 |
| Table Head | 11px uppercase, tracking lebar | 700 |
| KPI Metric | 28px ke 32px, tabular-nums | 800 |

Teks isi halaman pasien minimal 14px dengan line-height 1.6, dan
paragraf panjang memakai 16px. Hierarki dibuat dari ukuran dan
bobot, bukan huruf kapital semua dan bukan warna mencolok.

## 4. Spasi, grid, dan tata letak

Unit dasar kelipatan 4px: 4, 8, 12, 16, 20, 24, 32, 48, 64.

Desktop (768px ke atas): sidebar kiri tetap 256px berwarna putih
dengan tepi kanan `--border-default`. Lebar kontainer mengikuti
jenis halaman:

- `max-w-6xl` (1152px): Admin dan Farmasi, untuk tabel lebar.
- `max-w-5xl` (1024px): Beranda Pasien dan Dashboard Dokter.
- `max-w-2xl` (672px): form panjang, detail rekam medis, resep,
  riwayat, dan notifikasi.

Mobile (di bawah 768px, standar uji 390px): header sticky minimal
56px, navigasi bawah untuk Pasien dan Dokter, drawer untuk Admin
dan Farmasi, konten diberi ruang bawah `pb-24` agar tidak tertutup
navigasi. Tidak boleh ada gulir horizontal pada dokumen utama.
Tabel lebar dibungkus `overflow-x-auto` atau berubah menjadi daftar
kartu di layar sempit.

## 5. Radius dan bayangan

| Kategori | Radius | Bayangan |
|---|---|---|
| Kartu utama dan panel tabel | 24px | tipis, `0 1px 3px rgba(17,17,17,.04)` |
| Kartu hover | 24px | sedikit lebih dalam, nuansa navy |
| Kartu sekunder, input, tombol CTA | 16px | tombol primer memakai bayangan navy lembut |
| Tombol tabel, item nav, chip | 12px | tanpa bayangan |
| Badge, pill filter, avatar | penuh | tanpa bayangan |
| Modal dan bottom sheet | 28px atas di mobile, 24px desktop | dalam, untuk fokus |

Bayangan hanya memisahkan kartu dari latar. Tidak ada efek melayang
berlebihan dan tidak ada bayangan berwarna mencolok.

## 6. Komponen

### 6.1 Tombol

Semua elemen interaktif minimal 44px untuk target sentuh mobile,
36px untuk aksi tabel desktop dengan area klik lega. Fokus keyboard
selalu terlihat: `focus-visible:ring-2` warna navy dengan offset.

- Primer navy: latar `#003E7E`, hover `#002855`, teks putih.
- CTA landing teal: latar `#0E6F69` (`--orion-teal-text`, rasio 6.01:1 WCAG AA untuk teks normal), hover `#0B5A55` (8.05:1), teks putih.
- Outline netral: putih, tepi `--border-default`, teks tinta.
- Destruktif: latar merah muda, hover merah penuh dengan teks putih.
- Navigasi selalu `<a href>` dengan `aria-current="page"` pada
  halaman aktif, bukan tombol dengan onclick.
- Label tombol berupa kata kerja jelas: "Buat Janji Temu",
  "Tebus Obat", "Simpan", "Keluar Akun".

### 6.2 Kartu

- Kartu KPI: putih, tepi `--border-subtle`, padding 20px, angka
  tabular 28 sampai 32px. Angka KPI wajib dari database, dan label
  di bawahnya menjelaskan apa yang dihitung.
- Kartu dokter adalah komponen khas Orion Clinic. Isinya: foto atau
  inisial, nama, spesialisasi, strip status dan verifikasi STR,
  jadwal praktik per hari dalam format 24 jam WIB, dan tarif total
  yang sudah termasuk biaya admin Rp2.500. Filter spesialisasi
  hanya menampilkan spesialisasi yang punya dokter terverifikasi.
- Kartu daftar dan timeline dapat diklik penuh memakai elemen
  semantik `<a>` atau `<button>`, bukan div onclick.

### 6.3 Kamus status (istilah tunggal)

- Pembayaran: `paid` menjadi **Lunas**, `pending` menjadi
  **Menunggu**, `waiting_verification` menjadi **Menunggu
  Verifikasi**, `failed` menjadi **Gagal**.
- Jenis transaksi: `consultation` menjadi **Konsultasi**,
  `prescription` menjadi **Tebus Obat**.
- Janji temu: `unpaid` menjadi **Belum Dibayar**, `pending`
  menjadi **Menunggu Konfirmasi**, `confirmed` menjadi
  **Dikonfirmasi**, `completed` menjadi **Selesai**, `cancelled`
  menjadi **Dibatalkan**.
- Resep: `issued` menjadi **Belum Ditebus**, `redeemed` menjadi
  **Menunggu Apotek** di sisi pasien dan **Perlu Disiapkan** di
  farmasi, `preparing` menjadi **Sedang Disiapkan**, `ready`
  menjadi **Siap Diambil**, `completed` menjadi **Selesai**.
- Peran: `admin` Admin, `doctor` Dokter, `farmasi` Apoteker,
  `patient` Pasien. Jenis kelamin: `male` Laki-laki, `female`
  Perempuan.

Status pembayaran harus jujur: pembayaran yang baru dinyatakan
pasien berstatus **Menunggu Verifikasi** sampai admin memeriksa
bukti bayar. Label Lunas hanya untuk pembayaran yang sudah
terverifikasi.

### 6.4 Form

- Setiap input punya `<label for>` yang terhubung ke `id` input.
- Kata sandi minimal 8 karakter di backend dan semua form, dengan
  tombol tampil dan sembunyikan kata sandi ber-aria-label.
- Form pendaftaran wajib punya kolom Konfirmasi Kata Sandi.
- Pemilih jam memakai format 24 jam dengan label WIB, bukan AM/PM.
- Toggle dan checkbox memakai input semantik, switch memakai
  `role="switch"`, semuanya dengan focus ring.
- Pesan galat berbahasa Indonesia, menyebut kolomnya, dan
  menjelaskan cara memperbaikinya. Galat tampil di dekat kolom,
  bukan hanya toast.
- Tanggal lampau tidak dapat dipilih pada pemesanan. Slot yang
  sudah terisi ditandai jelas dan tidak dapat dipilih.

### 6.5 Tabel

Panel putih radius 24px dengan tepi `--border-subtle`, bar
pencarian dan filter di atas tabel. Header tabel berlatar
`--surface-tint`, teks 11px uppercase `--ink-muted`. Baris padding
`py-4 px-5`, hover `--surface-tint`, angka dan waktu tabular. Di
mobile, tabel berubah menjadi kartu per baris dengan label kolom
yang tetap terbaca.

### 6.6 Dialog, toast, dan keadaan halaman

- Aksi destruktif dan pengubah status penting (hapus anggota
  keluarga, cabut verifikasi dokter, batalkan janji, tolak
  konsultasi, verifikasi transaksi, ubah status resep) wajib
  melewati dialog konfirmasi `role="alertdialog"` yang menyebut
  nama data yang terdampak, dan tetap bekerja tanpa CDN eksternal.
- Toast hanya muncul sebagai respons aksi pengguna, berisi konteks
  dan langkah berikutnya. Toast tanpa konteks dilarang.
- Setiap halaman daftar wajib punya tiga keadaan yang dirancang:
  **kosong** dengan kalimat jujur dan ajakan bertindak, **memuat**
  dengan skeleton berbentuk sama dengan kontennya, dan **galat**
  dengan tombol coba lagi. Halaman kosong tidak diisi data contoh
  yang tampak nyata.
- Halaman detail wajib punya jalan kembali yang jelas dan status
  objek yang sedang dibuka terlihat di bagian atas.

### 6.7 Gerakan

Animasi seperlunya: transisi hover dan fokus 150 sampai 200ms,
modal masuk dengan fade dan geser halus. Tidak ada denyut atau
loop tanpa akhir, tidak ada animasi dekoratif di halaman
fungsional. Hormati `prefers-reduced-motion`.

## 7. Bahasa, waktu, dan mata uang

1. Seluruh teks antarmuka berbahasa Indonesia. Tombol keluar selalu
   **Keluar Akun**. Tidak ada Confirmed, Pending, Logout, atau
   Male/Female di tampilan.
2. Zona waktu Asia/Jakarta, format 24 jam, contoh `09:30 WIB` dan
   `26 Nov 2026, 14:05 WIB`. Nama bulan berbahasa Indonesia.
3. Jam praktik klinik **Senin sampai Jumat, 08.00 sampai 17.00
   WIB**. Jadwal per dokter mengikuti data jadwal dokter di
   database. Jangan menulis "Tersedia 24/7" atau janji layanan di
   luar jam praktik.
4. Rupiah ditulis `Rp50.000` tanpa spasi, pemisah ribuan titik,
   memakai `format_rupiah()`. Biaya admin Rp2.500 tampil transparan
   sejak kartu dokter, di rincian pembayaran, dan di invoice, dan
   total yang disimpan adalah fee ditambah biaya admin sebagai satu
   nilai.
5. Harga obat berasal dari satu sumber harga di database atau
   konstanta, bukan angka tetap yang dihitung ulang di view.

## 8. Aksesibilitas (WCAG 2.1 AA)

- Kontras teks normal minimal 4.5:1, teks besar dan komponen UI
  minimal 3:1.
- Fokus keyboard terlihat pada semua elemen interaktif.
- Navigasi memakai `<a href>` dengan `aria-current`, aksi memakai
  `<button>`.
- Tombol ikon wajib ber-aria-label bahasa Indonesia, ikon dekoratif
  `aria-hidden="true"`.
- Modal mendukung Escape, klik backdrop, `role="dialog"` dan
  `aria-modal="true"`, dan fokus kembali ke pemicunya saat ditutup.
- Target sentuh minimal 44x44px dengan jarak aman antar tombol.
- Informasi tidak disampaikan hanya lewat warna. Badge status
  selalu punya teks, bukan hanya titik berwarna.

## 9. Spesifikasi perbaikan per halaman

View project saat ini: 46 file. Kelompoknya: publik (landing,
mitra), auth (2), pasien (13), dokter (9), farmasi (1), admin (8),
layouts (1), dan components (3).

### 9.1 Publik: landing dan mitra

- Hero memakai satu frasa penekanan Instrument Serif dan CTA teal
  menuju daftar dokter. Di bawah hero langsung tampil kartu dokter
  asli dari database, bukan tangkapan layar dashboard fiktif.
- Klaim layanan sesuai jam praktik Senin–Jumat 08.00–17.00 WIB.
  Hapus klaim 24/7, statistik karangan, rating seragam, lencana
  promosi, dan logo mitra yang tidak nyata.
- Status online dokter di landing mengikuti data sebenarnya dan
  tidak berubah karena halaman dibuka. **Verifikasi ulang** item
  blocker Home.php:8.
- Semua tautan navigasi membuka halaman yang benar, termasuk
  Gabung Dokter menuju halaman mitra. **Verifikasi ulang** tiga
  titik link mati.
- Improvisasi: bagian "cara kerja" memakai langkah nyata alur
  pasien (cari dokter, buat janji, bayar, konsultasi, tebus obat)
  dengan nomor langkah dan teks singkat, bukan tiga kartu generik.

### 9.2 Auth: masuk dan daftar

- Form masuk dan daftar memakai kartu putih di tengah latar krem,
  logo dan nama klinik di atas, satu kolom di mobile.
- Aturan kata sandi minimal 8 karakter sama di semua form, ada
  konfirmasi kata sandi saat daftar, dan pesan galat per kolom.
- Improvisasi: indikator kekuatan kata sandi sederhana dan tautan
  lupa kata sandi yang berfungsi. Halaman lupa kata sandi mengikuti
  pola form yang sama.

### 9.3 Pasien: beranda dan daftar dokter

- Beranda menampilkan janji temu terdekat, status pembayaran yang
  menunggu tindakan, dan resep yang belum ditebus sebagai kartu
  tindakan, bukan sekadar angka ringkasan.
- Kartu dokter menampilkan tarif total termasuk biaya admin sejak
  awal. Filter spesialisasi hanya berisi spesialisasi yang punya
  dokter terverifikasi.
- Improvisasi: penanda langkah pemesanan (pilih dokter, pilih
  jadwal, bayar) yang terlihat selama alur booking, dan pemilih
  slot berbentuk grid jam 24 jam WIB dengan slot terisi nonaktif.

### 9.4 Pasien: pembayaran, invoice, dan riwayat

- Rincian pembayaran memisahkan biaya konsultasi, biaya admin
  Rp2.500, dan total, dengan total yang sama persis di kartu
  dokter, halaman pembayaran, invoice, dan riwayat.
- Status pembayaran baru adalah Menunggu Verifikasi sampai admin
  memeriksa bukti bayar, dengan penjelasan langkah berikutnya.
- Invoice siap cetak: kop klinik, nomor invoice tabular, rincian,
  status, dan tombol Cetak Laporan yang berfungsi.
- Riwayat medis hanya tampil bila datanya nyata dari
  `medical_records`. Bila belum ada datanya, menu disembunyikan
  atau halaman kosongnya menjelaskan bahwa riwayat muncul setelah
  konsultasi selesai. **Verifikasi ulang** jalur penulisan rekam
  medis.

### 9.5 Pasien: konsultasi, chat, resep, notifikasi, profil

- Halaman konsultasi menunjukkan status janji, dokter, jadwal, dan
  tombol masuk chat yang aktif hanya pada waktunya.
- Chat: gelembung pesan dibedakan jelas antara pasien dan dokter,
  waktu 24 jam WIB, keadaan kosong yang menjelaskan konsultasi
  dimulai oleh dokter, dan toast hanya setelah aksi pengguna.
- Resep menampilkan status dengan kamus tunggal dan tombol Tebus
  Obat yang benar-benar membuat antrean farmasi. Setelah ditebus,
  status berubah menjadi Menunggu Apotek.
- Notifikasi: tombol baca semua berfungsi, notifikasi belum dibaca
  dibedakan tanpa hanya mengandalkan warna.
- Profil dan anggota keluarga: hapus anggota keluarga melewati
  dialog konfirmasi yang menyebut namanya.
- Wellness: metrik tanpa perangkat wearable berlabel Data
  Simulasi, atau disembunyikan sampai datanya nyata.

### 9.6 Dokter: dashboard, jadwal, konsultasi, resep

- Dashboard menampilkan janji hari ini dan antrean menunggu
  keputusan. Angka Total Pasien dihitung dari janji yang
  sebenarnya, bukan nol padahal ada janji Dikonfirmasi.
- Toggle status online memakai switch semantik dan statusnya
  tersimpan, tidak ter-reset oleh kunjungan halaman lain.
- Jadwal praktik ditampilkan per hari dalam format 24 jam WIB dan
  dapat diubah tanpa tumpang tindih.
- Terima dan tolak janji melewati konfirmasi. Resep hanya dapat
  dibuat dari konsultasi aktif, obat dipilih dari data obat dengan
  harga dari database.
- Notifikasi dokter membuka halaman yang benar. **Verifikasi
  ulang** route doctor/notifications.

### 9.7 Farmasi: antrean resep

- Antrean menampilkan resep yang sama dengan resep aktif di sisi
  pasien. Resep yang ditebus pasien langsung muncul sebagai Perlu
  Disiapkan.
- Papan antrean dikelompokkan per status: Perlu Disiapkan, Sedang
  Disiapkan, Siap Diambil. Setiap kartu menunjukkan nomor antrean
  tabular, nama pasien, obat, dan waktu masuk.
- Perubahan status melewati konfirmasi dan langsung tercermin di
  sisi pasien.

### 9.8 Admin: dashboard, dokter, transaksi, audit log

- Dashboard menampilkan ringkasan dari data sebenarnya: janji hari
  ini, pembayaran Menunggu Verifikasi, dokter menunggu verifikasi.
  Setiap angka dapat diklik menuju daftar terkaitnya.
- Verifikasi dokter menjadi antrean kerja: dokumen STR dan SIP
  terlihat, keputusan setujui dan cabut melewati konfirmasi.
  Form Tambah Dokter harus berhasil submit end-to-end.
  **Verifikasi ulang** dengan log error live bila masih gagal.
- Transaksi: admin memeriksa bukti bayar dan mengubah status dari
  Menunggu Verifikasi menjadi Lunas atau Gagal, dengan alasan yang
  tercatat.
- Audit log hanya mencatat aksi yang mengubah data dan punya
  filter per pengguna, jenis aksi, dan tanggal.

### 9.9 Layout dan komponen bersama

- Sidebar desktop dan navigasi bawah mobile memakai label dan
  urutan menu yang sama per peran, dengan penanda halaman aktif.
- Header sticky memuat judul halaman, notifikasi, dan menu akun
  dengan Keluar Akun.
- Tailwind dikompilasi menjadi CSS lokal untuk produksi agar
  tampilan tidak bergantung CDN. **Perlu persetujuan** karena
  menyentuh proses build.
- Template NiceAdmin yang tidak dipakai dibersihkan setelah
  dipastikan tidak ada view yang mereferensikannya. **Perlu
  persetujuan** karena menghapus file repo.

## 10. Daftar prioritas pengerjaan

Urutan mengikuti dampak ke pengguna. Setiap item selesai bila bukti
verifikasinya terpenuhi di browser desktop dan mobile 390px.

### P0 — kebenaran data dan alur (perbaiki dulu)

1. Status dokter tidak berubah karena landing dibuka.
   Bukti: buka landing, status di database tidak berubah.
2. Semua tautan navigasi membuka halaman yang benar.
   Bukti: klik Gabung Dokter, notifikasi dokter, dan baca semua
   notifikasi pasien, tidak ada 404.
3. Booking menolak tanggal lampau dan slot ganda, slot terisi
   terlihat di pemilih jadwal. Bukti: booking kemarin ditolak,
   booking kedua di slot sama ditolak.
4. Total pembayaran tersimpan sebagai satu nilai dan sama di
   kartu dokter, pembayaran, invoice, dan riwayat.
   Bukti: booking baru, nilai di database sama dengan tampilan.
5. Harga obat dari satu sumber. Bukti: ubah harga di satu tempat,
   total di resep dan invoice ikut berubah.
6. Pembayaran baru berstatus Menunggu Verifikasi.
   Bukti: bayar sebagai pasien, status bukan Lunas sebelum admin
   memeriksa.
7. Klaim 24/7 diganti jam praktik Senin–Jumat 08.00–17.00 WIB.
8. Riwayat medis berisi data asli atau menunya disembunyikan.

### P1 — konsistensi dan keterbacaan

9. Kamus status tunggal diterapkan di semua badge dan tabel.
10. Biaya admin Rp2.500 tampil sejak kartu dokter.
11. Kata sandi minimal 8 karakter dan konfirmasi kata sandi di
    semua form.
12. Dialog konfirmasi pada semua aksi destruktif.
13. Toast hanya setelah aksi pengguna, dengan konteks.
14. Dashboard dokter dan admin menghitung angka dari data
    sebenarnya.
15. Audit log hanya mencatat aksi pengubah data, dengan filter.
16. Keadaan kosong, memuat, dan galat dirancang di semua halaman
    daftar.

### P2 — improvisasi pengalaman

17. Penanda langkah pada alur booking dan grid slot jam.
18. Kartu tindakan di beranda pasien untuk janji terdekat,
    pembayaran menunggu, dan resep belum ditebus.
19. Papan antrean farmasi per status dengan nomor antrean.
20. Antrean verifikasi dokter dan transaksi di admin yang dapat
    diklik dari angka dashboard.
21. Invoice siap cetak dan tombol Cetak Laporan berfungsi.
22. Tailwind terkompilasi lokal dan template NiceAdmin
    dibersihkan, setelah persetujuan.

### Di luar cakupan file ini

Perbaikan keamanan audit C1 sampai C5 (kredensial, IDOR, unggahan,
CSRF, Tambah Dokter 500) dan rotasi password dikerjakan sebagai
pekerjaan keamanan terpisah. File desain ini tidak mengubah logika
backend. Perubahan tampilan yang membutuhkan perubahan controller,
model, route, atau migrasi wajib disetujui eksplisit sebelum
dikerjakan, dan dicatat sebagai item P0 dengan bukti verifikasinya.

## 11. Keputusan yang masih perlu persetujuan tim

- Foto dokter asli atau inisial berwarna navy bila foto belum ada.
- Ilustrasi hero landing: foto klinik atau ilustrasi khusus.
  Selama belum diputuskan, hero memakai teks dan kartu dokter asli.
- Aksen teal dipertahankan sebagai CTA landing, atau landing
  memakai navy penuh. Usul file ini: teal dipertahankan hemat.
- Nasib menu Wellness: dipertahankan berlabel Data Simulasi, atau
  disembunyikan sampai ada data nyata.
