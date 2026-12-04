## Langkah 0 — branch dan baseline (terminal, sebelum membuka agy)

```
cd ~/path/ke/devorionclinic-ku
git status --porcelain | wc -l
git add -A
git commit -m "checkpoint sebelum antislop"
git switch -c antislop-ui
```

Catat baseline tes sebelum perubahan apa pun, supaya kerusakan baru
bisa dibedakan dari kerusakan lama:

```
docker compose -f compose.orion-prod.yaml up -d
docker compose exec app vendor/bin/phpunit 2>&1 | tail -5
```

Simpan hasil baseline itu. Angka lulus dan gagalnya adalah patokan:
setelah tiap tahap, tes yang tadinya lulus tidak boleh jadi gagal.

Tambahkan satu aturan yang belum ada di `DESIGN.md` project:

```
- Jam praktik klinik Senin sampai Jumat, 08.00 sampai 17.00 WIB.
  Jangan menulis "Tersedia 24/7" atau janji layanan di luar jam itu.
```

## Langkah 1 — buka agy, pasang pagar, verifikasi

```
agy
```

Ketik `/skills` untuk memastikan skill antislop muncul, lalu tempel
pagar ini sebagai pesan pertama sesi:

```
Kamu bekerja di project CodeIgniter 4 Orion Clinic. Ikuti DESIGN.md
di root project sebagai arah desain dan antislop mode after sebagai
filter. Pagar wajib: kamu hanya boleh mengubah file di app/Views/,
aset tampilan di public/, dan DESIGN.md. Dilarang mengubah
app/Controllers/, app/Models/, app/Config/, app/Database/, file
.env, dan file compose, kecuali aku menyetujui secara eksplisit di
chat ini. Dilarang push ke GitHub. Setiap tahap: beri daftar temuan
bernomor dulu, tunggu persetujuanku, baru ubah file, lalu tutup
dengan laporan Delivery Gate PASS/FAIL dan daftar file yang diubah.
```

## Langkah 2 — audit per tahap (satu prompt per tahap)

### Tahap A — halaman publik

```
/antislop-ui audit app/Views/landing.php dan app/Views/mitra.php
mengikuti DESIGN.md, mode after. Sertakan antislop-copywriting untuk
teks dan antislop-layoutmobile untuk ponsel. Daftar temuan bernomor
dulu, jangan ubah file sebelum aku menyetujui.
```

### Tahap B — autentikasi

```
/antislop-ui audit app/Views/auth/ mengikuti DESIGN.md, mode after.
Sertakan antislop-human: label form, fokus keyboard, kontras, pesan
galat bahasa Indonesia. Daftar temuan dulu.
```

### Tahap C — pasien

```
/antislop-ui audit app/Views/patient/ mengikuti DESIGN.md, mode
after. Prioritas: home, payment, payments, invoice, prescription.
Periksa konsistensi badge status, biaya admin Rp2.500 tampil sejak
daftar dokter, keadaan kosong yang jujur, dan antislop-layoutmobile.
Daftar temuan bernomor per file, tunggu persetujuanku.
```

### Tahap D — dokter, farmasi, admin

```
/antislop-ui audit app/Views/doctor/, app/Views/pharmacy/, dan
app/Views/admin/ mengikuti DESIGN.md, mode after. Angka ringkasan
dashboard harus dari data sebenarnya, tabel terbaca di layar sempit,
aksi merusak melewati dialog konfirmasi. Daftar temuan dulu.
```

### Tahap E — komentar kode (terakhir, opsional)

```
/antislop-code periksa komentar di file yang diubah pada tahap A
sampai D. Hapus komentar yang mengulang isi kode, pertahankan yang
menjelaskan alasan. Tunjukkan daftarnya dulu.
```

## Langkah 3 — verifikasi dan commit tiap tahap

Setelah agy selesai mengubah satu tahap, periksa sendiri sebelum
commit:

```
git diff --stat
docker compose exec app vendor/bin/phpunit 2>&1 | tail -5
```

Bandingkan hasil tes dengan baseline Langkah 0. Buka
http://localhost:8080, masuk tiap peran, periksa halaman yang diubah
di desktop dan lebar 390px. Bila bersih:

```
git add -A
git commit -m "antislop tahap A: halaman publik"
```

Bila ada yang rusak, batalkan tahap itu tanpa menyentuh tahap lain:

```
git restore .
```

Setelah semua tahap selesai dan kamu puas, gabungkan branch-nya:

```
git switch main
git merge antislop-ui
```