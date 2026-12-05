# Update APERTA: Dukungan Multi-Periode (Bulan & Tahun)

Update ini menjawab revisi penguji: aplikasi APERTA sekarang bisa dipakai untuk
menentukan pegawai terbaik setiap bulan & tahun, tidak hanya bulan Mei.

## 1. Cara Pasang / Migrasi

1. **Backup dulu** database `spk_topsis_pegawai` yang sekarang (export via
   phpMyAdmin > Export).
2. Buka phpMyAdmin > pilih database `spk_topsis_pegawai` > tab **SQL**.
3. Tempel & jalankan isi file **`migrasi-periode.sql`** (ada di folder ini).
   Ini akan:
   - Membuat tabel baru `periode`.
   - Menambah kolom `id_periode` ke tabel `kriteria`, `penilaian`, `hasil`.
   - Menjadikan data yang sudah ada sekarang sebagai **"Periode #1: Mei 2026"**
     secara otomatis (tidak ada data yang hilang).
4. Timpa (replace) semua file `.php` lama di folder project dengan file dari
   update ini (`list-periode.php`, `ganti-periode.php`, dan file-file yang
   sudah direvisi: `list-kriteria.php`, `tambah-kriteria.php`,
   `list-sub-kriteria.php`, `list-penilaian.php`, `perhitungan.php`,
   `hasil.php`, `cetak.php`, `dashboard.php`, `includes/functions.php`,
   `template/header.php`).

## 2. Cara Pakai (untuk mulai bulan baru, misal Juni)

1. Login sebagai admin.
2. Klik menu **Data Periode** (sidebar) atau ikon kalender di pojok kanan
   atas.
3. Klik **Tambah Periode**, pilih Bulan & Tahun (misal Juni 2026), centang
   **"Salin Data Kriteria & Sub Kriteria dari periode lain"**, lalu pilih
   dari dropdown periode mana yang mau disalin (otomatis terpilih periode
   yang paling baru & sudah punya kriteria).
4. Periode baru otomatis jadi **periode aktif**. Semua menu (Data Kriteria,
   Data Sub Kriteria, Data Penilaian, Perhitungan, Hasil, Cetak) sekarang
   bekerja di periode ini.
5. Kalau ada kriteria tambahan khusus bulan itu, tinggal tambah manual lewat
   menu **Data Kriteria** seperti biasa.
6. Isi **Data Penilaian** untuk bulan itu, lalu jalankan **Perhitungan**.
7. Lihat rangking di **Hasil**, atau cetak lewat **Cetak Laporan**.

## 3. Periode Aktif Global vs Tampilan Pribadi Sementara

Ada 2 level "periode aktif":

- **Periode aktif GLOBAL/RESMI** - diset lewat tombol **"Jadikan Aktif"** di
  halaman Data Periode (atau otomatis ke periode itu saat baru dibuat).
  Ini yang jadi bawaan (default) untuk **semua orang** (admin & user
  manapun), dan **tetap tersimpan** walau logout/login ulang atau ganti
  perangkat. Kalau baru login dan belum pernah ganti tampilan pribadi,
  yang muncul adalah periode aktif global ini.
- **Tampilan pribadi sementara** - kalau kamu klik pemilih periode (ikon
  kalender) di pojok kanan atas navbar, itu cuma mengubah apa yang **kamu**
  lihat saat ini saja (untuk lihat-lihat rekap bulan lain), tidak
  mempengaruhi orang lain, dan otomatis kembali ke periode aktif global
  begitu kamu logout/login lagi.

**Catatan untuk user (bukan admin):** ganti tampilan pribadi HANYA bisa
lewat pemilih di pojok kanan atas. Menu "Data Periode" (termasuk tombol
"Jadikan Aktif") khusus untuk admin.

## 3b. Hapus Periode (Admin)

Di halaman **Data Periode**, setiap baris punya tombol hapus (ikon tong
sampah merah). Menghapus periode akan ikut menghapus SEMUA data Kriteria,
Sub Kriteria, Penilaian, dan Hasil pada periode itu — akan ada konfirmasi
sebelum benar-benar terhapus, dan periode terakhir yang tersisa tidak bisa
dihapus (sistem akan menolak otomatis).

## 3c. Data Alternatif (Pegawai) Sekarang Per Periode

**PENTING - langkah wajib sebelum pakai:** Data Alternatif sekarang terpisah
per periode (persis seperti Data Kriteria), supaya mengubah/menghapus data
pegawai di satu periode tidak mempengaruhi periode lain. Karena ini
mengubah struktur data yang sudah ada, kamu **wajib jalankan migrasi sekali**
lewat menu **Data Alternatif** (akan otomatis muncul banner kuning kalau
belum dimigrasikan), atau langsung buka halaman **`migrasi-alternatif.php`**.

Migrasi ini otomatis:
- Menjadikan Data Alternatif yang sudah ada sekarang milik periode paling
  pertama (Mei 2026).
- Kalau kamu sudah pernah membuat periode lain sebelumnya (misal Juni),
  Data Alternatif akan **disalin** ke periode itu, dan seluruh Data
  Penilaian & Hasil yang sudah ada di periode itu otomatis **dipetakan
  ulang** ke salinannya - tidak ada data yang hilang atau tertukar.
- Proses ini hanya bisa dijalankan **sekali** - kalau dicoba lagi, sistem
  otomatis menolak.
- **Backup database dulu** via phpMyAdmin (Export) sebelum menjalankan ini,
  untuk jaga-jaga.

Setelah migrasi, saat **Tambah Periode** dengan opsi "Salin" dicentang,
Data Alternatif ikut tersalin bersama Kriteria & Sub Kriteria dari periode
yang dipilih.

## 4. Apa yang TIDAK berubah

- Rumus/logika perhitungan TOPSIS tidak diubah sama sekali.
- Struktur login, hak akses admin/user tidak berubah.

## 5. File yang Ditambahkan / Diubah

**Baru:**
- `migrasi-periode.sql`
- `list-periode.php`
- `ganti-periode.php`
- `hapus-periode.php`
- `migrasi-alternatif.php` (migrasi Data Alternatif jadi per-periode - jalankan sekali)

**Diubah:**
- `includes/functions.php` (termasuk kolom `status_aktif` di tabel `periode`
  - dibuat otomatis sendiri, tidak perlu migrasi manual)
- `includes/konek-db.php` (perbaikan bug spasi tersisa yang bisa memicu
  error "headers already sent")
- `assets/css/custom-theme.css` (perbaikan tampilan di layar HP)
- `template/header.php` (dropdown periode ringkas di layar kecil,
  perbaikan tampilan HP)
- `list-kriteria.php`, `tambah-kriteria.php`
- `list-sub-kriteria.php`
- `list-alternatif.php`, `tambah-alternatif.php`
- `list-penilaian.php`
- `perhitungan.php`
- `hasil.php`
- `cetak.php` (juga perbaikan jumlah alternatif yang sempat kejumlah dari
  semua periode, bukan periode aktif saja; tampilan lebih rapi di HP)
- `dashboard.php`
- `edit-user.php` (username sekarang bisa diedit, sebelumnya terkunci)
- `edit-alternatif.php`, `hapus-alternatif.php`, `hapus-kriteria.php`,
  `hapus-sub-kriteria.php`, `hapus-user.php`, `tambah-user.php`
  (perbaikan bug "headers already sent" yang sama seperti di atas -
  ternyata ada di beberapa halaman tambah/edit/hapus lainnya juga)

Semua perubahan sudah diuji dengan menjalankan seluruh alur (buat periode →
salin kriteria → isi penilaian → hitung TOPSIS → lihat hasil → cetak) di
database uji, termasuk memastikan data periode lama tidak pernah tersentuh
saat memproses periode baru, dan diuji ulang dengan sql_mode MySQL yang
ketat (default) untuk memastikan tidak rapuh di server manapun.
