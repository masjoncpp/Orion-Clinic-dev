# Prompt Lanjutan Gemini CLI — Sisa Temuan Terverifikasi Orion Clinic

Tempel prompt ini ke Gemini CLI di dalam folder project Orion Clinic
(`devorionclinic-ku`) sebagai LANJUTAN dari run sebelumnya
(`LAPORAN_UIUX_ORION_CLINIC.md`, 26 November 2026). Jangan ulangi 5 tahap
dan 12 temuan dari prompt pertama — kerjakan hanya item di bawah ini.
Gunakan skill yang sudah terinstall dari run pertama (ui-ux-pro-max,
frontend-design, impeccable, web-design-guidelines, webapp-testing)
sesuai tahapannya; tahap verifikasi visual (webapp-testing) tetap wajib
di akhir.

## Yang sudah selesai di run pertama (jangan dikerjakan ulang)

- 12 temuan prompt pertama (status bayar, biaya admin tampil di depan,
  password min 8, konfirmasi password, dialog konfirmasi, bahasa Indonesia,
  filter spesialisasi dinamis, alur Tebus Obat, Total Pasien dokter,
  toast chat, audit log, submit Tambah Dokter).
- `DESIGN.md` sudah ada; helper `icon_helper.php` sudah ada (konstanta
  `ORION_ADMIN_FEE = 2500`, `format_rupiah()`, dsb.); modal konfirmasi
  `orionConfirm()` sudah ada; kamus status Bahasa Indonesia sudah ada.
- Alias route `/mitra-dokter` sudah ditambahkan; angka landing sudah data
  asli database; bintang 4.8 sudah dihapus; data wellness sudah berlabel
  Data Simulasi.

## Konteks penting

- Nomor baris di bawah ini dari repo lama hasil audit (`devorionclinic`,
  commit `cca25d9`). Repo aktif (`Orion-Clinic-dev`) sudah berubah setelah
  run pertama, jadi cari kode yang setara berdasarkan nama file dan nama
  fungsi, jangan berpatokan buta pada nomor baris.
- Jalankan dengan `docker compose -f compose.orion-prod.yaml up -d`, buka
  http://localhost:8080. Akun seed: `admin@clinic.com` / `admin123`,
  `sarah@clinic.com` / `password123`, `budi@gmail.com` / `password123`.

## Item yang harus diperbaiki

### Blocker

1. **Semua dokter tampil offline setiap kali landing page dibuka**
   - `app/Controllers/Home.php:8` menjalankan
     `$db->table('doctors')->update(['status' => 'offline']);` di setiap
     kunjungan landing page.
   - Perbaikan: hapus baris itu. Status dokter hanya berubah lewat
     login/logout (`Auth.php:139`) dan toggle status dokter
     (`Doctor.php:379`).
   - Verifikasi: buka landing page, lalu cek database — status dokter
     tidak boleh berubah menjadi offline.

2. **Link mati (3 titik tersisa)**
   - `doctor/notifications` 404: `Doctor::notifications()` ada
     (`Doctor.php:606`) tapi tidak ada route di grup `doctor` di
     `Routes.php`, padahal `app/Views/doctor/dashboard.php:46` menaut ke
     sana. Tambahkan `$routes->get('notifications',
     'Doctor::notifications');` di grup doctor.
   - Sidebar "Gabung Dokter" 404: `app/Views/components/landing_sidebar.php`
     menaut ke `base_url('n-dokter')`, tapi route itu tidak ada;
     `Home::n()` me-return `view('n')` dan file `app/Views/n.php` tidak
     ada. Perbaiki linknya ke halaman mitra yang sudah ada, atau buat
     halaman + route-nya.
   - Tombol "baca semua" notifikasi pasien 404:
     `app/Views/patient/notifications.php:13` mem-post ke
     `patient/read_all_notifications`, sedangkan route yang ada adalah
     `patient/notifications/read-all` (`Routes.php:47`). Samakan action
     form ke route yang ada.
   - Verifikasi: klik setiap link/tombol di atas di browser — semuanya
     harus membuka halaman yang benar, bukan 404. Pastikan juga link
     mitra di sidebar sudah mengarah ke route `/mitra-dokter` yang
     ditambahkan di run pertama dan halamannya tampil.

3. **Booking menerima tanggal lampau dan jadwal ganda**
   - `app/Controllers/Patient.php:96-176` (`bookAppointment`): hanya
     memeriksa hari dan jam praktik dokter; tidak ada cek tanggal < hari
     ini dan tidak ada cek janji temu yang sudah ada di tanggal + slot
     yang sama — langsung `insert`.
   - Perbaikan: tolak `appointment_date < date('Y-m-d')`, cek bentrok
     sebelum insert, dan di date picker nonaktifkan tanggal lampau +
     tandai slot yang sudah terisi.
   - Verifikasi: coba booking tanggal kemarin (harus ditolak) dan booking
     dua kali di slot yang sama (yang kedua harus ditolak).

4. **Biaya admin Rp2.500 tampil tapi belum tentu tersimpan**
   - `bookAppointment` menyimpan payment hanya sebesar consultation fee
     (`Patient.php:169-176`), padahal `payment.php:62`,
     `payments.php:63`, dan `invoice.php:91` menampilkan `amount + 2500`.
     Run pertama sudah menampilkan total di depan dan menyelaraskan query
     `total_revenue`, tapi penyimpanannya belum jelas.
   - Perbaikan: periksa dulu apa yang disimpan `bookAppointment`; kalau
     hanya consultation fee, ubah supaya menyimpan total (fee + 2.500)
     sebagai satu nilai, supaya invoice, riwayat pembayaran, dan dashboard
     admin semuanya membaca dari nilai yang tersimpan — bukan menghitung
     ulang di view.
   - Verifikasi: buat booking baru, lalu cek nilai payment di database
     dan di invoice — harus sama dengan total yang ditampilkan.

5. **Harga obat Rp15.000 per unit di-hardcode di tiga tempat**
   - `app/Controllers/Patient.php:405` dan `:566`, plus
     `app/Views/patient/invoice.php:67`.
   - Perbaikan: satu sumber harga — ikuti pola konstanta yang sudah ada
     (`ORION_ADMIN_FEE` di `icon_helper.php`): buat konstanta harga obat
     atau kolom harga di tabel obat, lalu pakai di ketiga tempat itu.
   - Verifikasi: ubah harga di satu tempat saja, lalu cek total harga
     obat di resep dan invoice ikut berubah.

6. **Status pembayaran harus jujur sampai ada verifikasi**
   - Pembayaran saat ini dinyatakan lunas oleh pasien sendiri tanpa
     verifikasi bukti bayar.
   - Perbaikan: periksa dulu alurnya — kalau pembayaran baru yang
     dinyatakan pasien langsung berstatus "Lunas", ubah jadi "Menunggu
     Verifikasi" sampai admin memeriksa bukti bayar dan mengubah
     statusnya. Samakan label ini di sisi pasien dan admin.
   - Verifikasi: lakukan pembayaran baru sebagai pasien — statusnya harus
     "Menunggu Verifikasi", bukan "Lunas".

7. **Klaim "Tersedia 24/7" bertentangan dengan jadwal praktik**
   - Landing page mengklaim tersedia 24/7, padahal jadwal dokter hanya
     Senin–Jumat 08.00–16.00. Laporan run pertama tidak menyebut klaim ini.
   - Perbaikan: ubah klaimnya agar sesuai jadwal praktik yang sebenarnya.

8. **Menu riwayat medis: pastikan berisi data asli, atau hapus menunya**
   - Periksa apakah menu Riwayat Kesehatan / rekam medis sekarang
     menampilkan data asli dari tabel `medical_records`. Kalau tabel itu
     masih tidak pernah ditulis, sambungkan jalur penulisannya dari
     konsultasi/resep, atau hapus menunya supaya pasien tidak menemukan
     halaman kosong.

### Performa dan kebersihan (kerjakan setelah blocker selesai)

9. **Tailwind masih via CDN** — compile jadi CSS lokal untuk produksi,
    supaya tampilan tidak bergantung internet dan loading awal lebih cepat.

10. **Template NiceAdmin (62 file) tidak pernah dipakai** — hapus dari
    repo supaya tidak ada dua gaya desain yang tercampur. Pastikan tidak
    ada view yang mereferensikannya sebelum menghapus.

## Aturan

- Ikuti `DESIGN.md` dan helper yang sudah ada (navy + krem, teks Bahasa
  Indonesia, format 24 jam WIB, `format_rupiah()`).
- Setelah tiap item, laporkan apa yang diubah dan file apa saja yang
  disentuh, plus bukti uji end-to-end-nya di browser (desktop dan mobile
  390px).
- Jalankan `php -l` pada file PHP yang diubah; 0 error sebelum selesai.
- Jangan push ke GitHub tanpa perintah.
