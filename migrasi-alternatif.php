<?php require_once('includes/init.php'); ?>
<?php cek_login($role = array(1)); ?>

<?php
$sudah_migrasi = false;
$hasil_migrasi = array();
$error_migrasi = '';

// Cek apakah kolom id_periode SUDAH ada di tabel alternatif (migrasi sudah pernah dijalankan)
$cek_kolom = mysqli_query($koneksi, "SHOW COLUMNS FROM alternatif LIKE 'id_periode'");
if($cek_kolom && mysqli_num_rows($cek_kolom) > 0) {
	$sudah_migrasi = true;
}

if(isset($_POST['jalankan_migrasi']) && !$sudah_migrasi) {

	// 1. Tambah kolom id_periode (nullable dulu, supaya bisa diisi utk data lama sebelum dikunci NOT NULL)
	mysqli_query($koneksi, "ALTER TABLE alternatif ADD COLUMN id_periode INT NULL AFTER id_alternatif");

	// 2. Ambil semua periode, urut dari yang PALING PERTAMA dibuat
	$daftar_periode = array();
	$qp = mysqli_query($koneksi, "SELECT id_periode FROM periode ORDER BY id_periode ASC");
	if($qp) {
		while($p = mysqli_fetch_array($qp)) {
			$daftar_periode[] = $p['id_periode'];
		}
	}

	if(empty($daftar_periode)) {
		$error_migrasi = 'Tidak ditemukan data periode sama sekali. Migrasi dibatalkan - buat periode terlebih dahulu lewat menu Data Periode.';
	} else {
		$periode_pertama = $daftar_periode[0];

		// 3. Data alternatif yang sudah ada (daftar bersama selama ini) -> jadi milik periode PERTAMA
		mysqli_query($koneksi, "UPDATE alternatif SET id_periode = '$periode_pertama' WHERE id_periode IS NULL");

		// 4. Simpan data alternatif "asli" (kini milik periode pertama) sebagai acuan penyalinan
		$alternatif_asli = array();
		$qa = mysqli_query($koneksi, "SELECT * FROM alternatif WHERE id_periode = '$periode_pertama'");
		if($qa) {
			while($a = mysqli_fetch_array($qa)) {
				$alternatif_asli[] = $a;
			}
		}

		$hasil_migrasi[] = count($alternatif_asli) . ' data Alternatif (pegawai) dijadikan milik periode pertama.';

		// 5. Untuk SETIAP periode LAIN (selain periode pertama): duplikasi alternatif,
		//    lalu petakan ulang Data Penilaian & Hasil periode itu ke salinan barunya -
		//    supaya tidak ada data yang hilang dan tidak saling tertukar antar periode.
		foreach($daftar_periode as $id_periode) {
			if($id_periode == $periode_pertama) {
				continue;
			}

			$jml_disalin = 0;
			foreach($alternatif_asli as $alt) {
				$nama_esc = mysqli_real_escape_string($koneksi, $alt['nama']);
				$ins = mysqli_query($koneksi, "INSERT INTO alternatif (id_periode, nama) VALUES ('$id_periode', '$nama_esc')");
				if(!$ins) {
					continue;
				}
				$id_baru = mysqli_insert_id($koneksi);
				$id_lama = $alt['id_alternatif'];

				// Petakan ulang Penilaian & Hasil periode INI (bukan periode lain) dari id lama ke id baru
				mysqli_query($koneksi, "UPDATE penilaian SET id_alternatif = '$id_baru' WHERE id_periode = '$id_periode' AND id_alternatif = '$id_lama'");
				mysqli_query($koneksi, "UPDATE hasil SET id_alternatif = '$id_baru' WHERE id_periode = '$id_periode' AND id_alternatif = '$id_lama'");
				$jml_disalin++;
			}
			$hasil_migrasi[] = $jml_disalin . ' data Alternatif disalin ke periode lain, Data Penilaian & Hasil pada periode itu berhasil dipetakan ulang.';
		}

		// 6. Finalisasi kolom: kunci jadi NOT NULL + tambah index
		mysqli_query($koneksi, "ALTER TABLE alternatif MODIFY id_periode INT NOT NULL");
		mysqli_query($koneksi, "ALTER TABLE alternatif ADD KEY id_periode (id_periode)");

		$sudah_migrasi = true;
		$hasil_migrasi[] = 'Migrasi selesai. Sekarang Data Alternatif sudah terpisah per periode.';
	}
}

$page = "Migrasi Alternatif";
require_once('template/header.php');
?>

<div class="d-sm-flex align-items-center justify-content-between mb-4">
	<h1 class="h3 mb-0 text-gray-800"><i class="fas fa-fw fa-users-cog"></i> Migrasi Data Alternatif per Periode</h1>
</div>

<?php if($sudah_migrasi && empty($hasil_migrasi)): ?>
	<div class="alert alert-info">
		Migrasi ini sudah pernah dijalankan sebelumnya (tabel <code>alternatif</code> sudah punya kolom
		<code>id_periode</code>). Tidak perlu dijalankan lagi.
		Silakan langsung ke menu <a href="list-alternatif.php">Data Alternatif</a>.
	</div>
<?php elseif(!empty($hasil_migrasi)): ?>
	<div class="alert alert-success">
		<b><i class="fa fa-check-circle mr-1"></i> Migrasi berhasil!</b>
		<ul class="mb-0 mt-2">
			<?php foreach($hasil_migrasi as $h): ?>
				<li><?= $h ?></li>
			<?php endforeach; ?>
		</ul>
	</div>
	<a href="list-alternatif.php" class="btn btn-success"><i class="fa fa-arrow-right"></i> Lanjut ke Data Alternatif</a>
<?php elseif($error_migrasi): ?>
	<div class="alert alert-danger"><?= $error_migrasi ?></div>
<?php else: ?>
	<div class="alert alert-warning">
		<b><i class="fa fa-exclamation-triangle mr-1"></i> PENTING - baca dulu sebelum lanjut:</b>
		<p class="mt-2 mb-2">
			Migrasi ini akan mengubah Data Alternatif (pegawai) dari <b>satu daftar bersama untuk semua
			periode</b> menjadi <b>daftar terpisah per periode</b> (persis seperti Data Kriteria). Setelah
			migrasi ini:
		</p>
		<ul>
			<li>Setiap periode yang sudah ada akan mendapat salinan Data Alternatif-nya sendiri.</li>
			<li>Data Penilaian & Hasil yang sudah ada otomatis dipetakan ulang ke salinan yang sesuai -
				<b>tidak ada data yang hilang</b>.</li>
			<li>Mengubah/menghapus Data Alternatif di satu periode <b>tidak akan lagi</b> mempengaruhi
				periode lain.</li>
			<li>Proses ini <b>hanya perlu dijalankan SEKALI</b>. Kalau sudah pernah jalan, sistem otomatis
				menolak menjalankannya lagi.</li>
			<li><b>Backup database dulu</b> lewat phpMyAdmin (Export) sebelum lanjut, untuk jaga-jaga.</li>
		</ul>
	</div>
	<form method="post" onsubmit="return confirm('Sudah backup database? Proses ini akan langsung mengubah struktur & data. Lanjutkan?');">
		<button type="submit" name="jalankan_migrasi" class="btn btn-danger">
			<i class="fa fa-database mr-1"></i> Jalankan Migrasi Sekarang
		</button>
	</form>
<?php endif; ?>

<?php
require_once('template/footer.php');
?>
